<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Openai_ktp
 *
 * Verifikasi identitas (KYC) memakai OpenAI vision (Chat Completions + Structured Outputs):
 *  - read_nik():      membaca NIK dari foto e-KTP
 *  - compare_faces(): mencocokkan wajah foto KTP dengan selfie live + cek keaslian selfie
 *
 * Dipanggil HANYA dari server sehingga API key tidak pernah terkirim ke browser.
 * Konfigurasi: application/config/openai.php (di-ignore Git).
 */
class Openai_ktp
{
    const ENDPOINT = 'https://api.openai.com/v1/chat/completions';

    protected $CI;
    protected $api_key = ''; // JANGAN isi di sini (file ini ter-commit). Isi di application/config/openai.php
    protected $model = 'gpt-4o';
    protected $timeout = 25;
    protected $rate_limit = 100000;
    protected $face_rate_limit = 100000;
    protected $rate_window = 3600;
    protected $face_enabled = false; // default: wajah dicocokkan face-api

    public function __construct()
    {
        $this->CI =& get_instance();

        // fail_gracefully = TRUE: tidak fatal jika openai.php belum dibuat.
        if ($this->CI->config->load('openai', TRUE, TRUE)) {
            $cfg = $this->CI->config->item('openai');
            if (is_array($cfg)) {
                $cfg_key = trim((string) ($cfg['openai_api_key'] ?? ''));
                if ($cfg_key !== '') {
                    $this->api_key = $cfg_key;
                }
                $this->model           = trim((string) ($cfg['openai_model'] ?? $this->model)) ?: $this->model;
                $this->timeout         = max(5, (int) ($cfg['openai_timeout'] ?? $this->timeout));
                $this->rate_limit      = max(1, (int) ($cfg['openai_rate_limit'] ?? $this->rate_limit));
                $this->face_rate_limit = max(1, (int) ($cfg['openai_face_rate_limit'] ?? $this->face_rate_limit));
                $this->rate_window     = max(60, (int) ($cfg['openai_rate_window'] ?? $this->rate_window));
                $this->face_enabled    = filter_var($cfg['openai_face_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
        }
    }

    public function is_enabled()
    {
        return $this->api_key !== '' && function_exists('curl_init');
    }

    /** Pencocokan wajah via OpenAI hanya jika key ada DAN openai_face_enabled = TRUE. */
    public function face_enabled()
    {
        return $this->face_enabled && $this->is_enabled();
    }

    public function model()
    {
        return $this->model;
    }

    public function rate_limit()
    {
        return $this->rate_limit;
    }

    public function face_rate_limit()
    {
        return $this->face_rate_limit;
    }

    public function rate_window()
    {
        return $this->rate_window;
    }

    /**
     * Baca NIK dari gambar KTP.
     *
     * @param string $image_binary Isi file gambar (JPEG/PNG/WebP).
     * @param string $mime         MIME type gambar.
     * @return array {ok, error, is_ktp, nik, confidence, note, model, elapsed_ms, raw}
     */
    public function read_nik($image_binary, $mime = 'image/jpeg')
    {
        $result = [
            'ok'         => false,
            'error'      => null,
            'is_ktp'     => false,
            'nik'        => null,
            'confidence' => 'low',
            'note'       => '',
            'model'      => $this->model,
            'elapsed_ms' => 0,
            'raw'        => null,
        ];

        $schema = [
            'type'                 => 'object',
            'additionalProperties' => false,
            'required'             => ['is_ktp', 'nik', 'confidence', 'note'],
            'properties'           => [
                'is_ktp'     => [
                    'type'        => 'boolean',
                    'description' => 'true jika gambar adalah sisi depan e-KTP Indonesia',
                ],
                'nik'        => [
                    'type'        => ['string', 'null'],
                    'description' => '16 digit NIK persis seperti tercetak, tanpa spasi; null jika tidak terbaca pasti',
                ],
                'confidence' => [
                    'type' => 'string',
                    'enum' => ['high', 'medium', 'low'],
                ],
                'note'       => [
                    'type'        => 'string',
                    'description' => 'Catatan singkat bahasa Indonesia (mis. foto buram, silau, terpotong)',
                ],
            ],
        ];

        $content = [
            ['type' => 'text', 'text' => 'Baca NIK (16 digit) dari foto KTP ini dan kembalikan JSON sesuai schema.'],
            ['type' => 'image_url', 'image_url' => ['url' => self::data_url($image_binary, $mime), 'detail' => 'high']],
        ];

        $res = $this->request($content, $this->nik_system_prompt(), 'ktp_nik', $schema, 300);
        $result['elapsed_ms'] = $res['elapsed_ms'];
        $result['raw']        = $res['raw'];
        if (!$res['ok']) {
            $result['error'] = $res['error'];
            return $result;
        }
        $parsed = $res['parsed'];

        $result['ok']         = true;
        $result['is_ktp']     = !empty($parsed['is_ktp']);
        $result['confidence'] = in_array($parsed['confidence'] ?? '', ['high', 'medium', 'low'], true)
            ? $parsed['confidence'] : 'low';
        $result['note']       = trim((string) ($parsed['note'] ?? ''));

        $nik = preg_replace('/\D/', '', (string) ($parsed['nik'] ?? ''));
        if ($result['is_ktp'] && strlen($nik) === 16) {
            $result['nik'] = $nik;
            if (!self::nik_structure_ok($nik)) {
                $result['confidence'] = 'low';
                $result['note'] = trim($result['note'] . ' Struktur NIK (tanggal/bulan lahir) tidak wajar, kemungkinan ada digit salah baca.');
            }
        } else {
            $result['nik'] = null;
        }

        return $result;
    }

    /**
     * Cocokkan wajah pada foto KTP dengan selfie live, sekaligus cek keaslian selfie.
     *
     * decision:
     *  - 'not_live'  : selfie tampak foto dari layar / cetak / dokumen        => tolak
     *  - 'no_face'   : selfie tidak berisi tepat satu wajah yang jelas        => tolak
     *  - 'mismatch'  : AI menilai orang berbeda                               => tolak
     *  - 'match'     : orang sama dengan keyakinan sedang/tinggi              => lolos
     *  - 'uncertain' : ragu / keyakinan rendah / wajah KTP tidak terlihat     => face-api menentukan
     *
     * @return array {ok, error, decision, ktp_has_face, selfie_has_one_face, selfie_is_live,
     *                same_person, confidence, reason, model, elapsed_ms, raw}
     */
    public function compare_faces($ktp_binary, $ktp_mime, $selfie_binary, $selfie_mime)
    {
        $result = [
            'ok'                  => false,
            'error'               => null,
            'decision'            => 'uncertain',
            'ktp_has_face'        => false,
            'selfie_has_one_face' => false,
            'selfie_is_live'      => false,
            'same_person'         => null,
            'confidence'          => 'low',
            'reason'              => '',
            'model'               => $this->model,
            'elapsed_ms'          => 0,
            'raw'                 => null,
        ];

        $schema = [
            'type'                 => 'object',
            'additionalProperties' => false,
            'required'             => ['ktp_has_face', 'selfie_has_one_face', 'selfie_is_live', 'same_person', 'match_confidence', 'reason'],
            'properties'           => [
                'ktp_has_face'        => ['type' => 'boolean', 'description' => 'Foto KTP memuat pas foto wajah yang terlihat'],
                'selfie_has_one_face' => ['type' => 'boolean', 'description' => 'Selfie memuat tepat satu wajah yang terlihat jelas'],
                'selfie_is_live'      => ['type' => 'boolean', 'description' => 'false jika selfie tampak foto dari layar, foto cetak, foto dokumen/KTP, atau gambar'],
                'same_person'         => ['type' => ['boolean', 'null'], 'description' => 'null jika kualitas tidak cukup untuk menilai'],
                'match_confidence'    => ['type' => 'string', 'enum' => ['high', 'medium', 'low']],
                'reason'              => ['type' => 'string', 'description' => 'Alasan singkat dalam bahasa Indonesia'],
            ],
        ];

        $content = [
            ['type' => 'text', 'text' => 'Foto KTP:'],
            ['type' => 'image_url', 'image_url' => ['url' => self::data_url($ktp_binary, $ktp_mime), 'detail' => 'high']],
            ['type' => 'text', 'text' => 'Selfie live:'],
            ['type' => 'image_url', 'image_url' => ['url' => self::data_url($selfie_binary, $selfie_mime), 'detail' => 'high']],
        ];

        $res = $this->request($content, $this->face_system_prompt(), 'kyc_face', $schema, 400);
        $result['elapsed_ms'] = $res['elapsed_ms'];
        $result['raw']        = $res['raw'];
        if (!$res['ok']) {
            $result['error'] = $res['error'];
            return $result;
        }
        $p = $res['parsed'];

        $result['ok']                  = true;
        $result['ktp_has_face']        = !empty($p['ktp_has_face']);
        $result['selfie_has_one_face'] = !empty($p['selfie_has_one_face']);
        $result['selfie_is_live']      = !empty($p['selfie_is_live']);
        $result['same_person']         = array_key_exists('same_person', $p) && is_bool($p['same_person']) ? $p['same_person'] : null;
        $result['confidence']          = in_array($p['match_confidence'] ?? '', ['high', 'medium', 'low'], true)
            ? $p['match_confidence'] : 'low';
        $result['reason']              = trim((string) ($p['reason'] ?? ''));
        $result['decision']            = self::face_decision($result);

        return $result;
    }

    /**
     * Pemetaan hasil AI ke keputusan (lihat docblock compare_faces).
     */
    public static function face_decision(array $r)
    {
        if (empty($r['selfie_is_live'])) {
            return 'not_live';
        }
        if (empty($r['selfie_has_one_face'])) {
            return 'no_face';
        }
        if (($r['same_person'] ?? null) === false) {
            return 'mismatch';
        }
        if (($r['same_person'] ?? null) === true && !empty($r['ktp_has_face'])) {
            return 'match';
        }
        return 'uncertain';
    }

    /**
     * Validasi struktur NIK: 2 digit provinsi, 2 kab/kota, 2 kecamatan,
     * 6 digit tanggal lahir (DDMMYY, DD+40 untuk perempuan), 4 digit urut.
     */
    public static function nik_structure_ok($nik)
    {
        if (!preg_match('/^\d{16}$/', $nik)) {
            return false;
        }
        $prov  = (int) substr($nik, 0, 2);
        $day   = (int) substr($nik, 6, 2);
        $month = (int) substr($nik, 8, 2);
        $seq   = (int) substr($nik, 12, 4);

        if ($prov < 11 || $prov > 99) return false;
        if (!(($day >= 1 && $day <= 31) || ($day >= 41 && $day <= 71))) return false;
        if ($month < 1 || $month > 12) return false;
        if ($seq < 1) return false;
        return true;
    }

    protected static function data_url($binary, $mime)
    {
        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    /**
     * Kirim request Chat Completions dengan json_schema strict.
     *
     * @return array {ok, error, parsed, raw, elapsed_ms}
     */
    protected function request(array $content, $system, $schema_name, array $schema, $max_tokens)
    {
        $out = ['ok' => false, 'error' => null, 'parsed' => null, 'raw' => null, 'elapsed_ms' => 0];

        if (!$this->is_enabled()) {
            $out['error'] = 'OpenAI belum dikonfigurasi.';
            return $out;
        }

        $payload = [
            'model'    => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $content],
            ],
            'response_format' => [
                'type'        => 'json_schema',
                'json_schema' => ['name' => $schema_name, 'strict' => true, 'schema' => $schema],
            ],
            'max_completion_tokens' => $max_tokens,
        ];

        // Model reasoning (o-series / gpt-5) tidak menerima temperature.
        if (!preg_match('/^(o\d|gpt-5)/i', $this->model)) {
            $payload['temperature'] = 0;
        }

        $started = microtime(true);

        $ch = curl_init(self::ENDPOINT);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->api_key,
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => $this->timeout,
        ]);

        $body      = curl_exec($ch);
        $curl_err  = curl_error($ch);
        $http_code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $out['elapsed_ms'] = (int) round((microtime(true) - $started) * 1000);

        if ($body === false || $curl_err) {
            $out['error'] = 'Gagal terhubung ke OpenAI: ' . $curl_err;
            return $out;
        }

        $json = json_decode($body, true);
        if ($http_code < 200 || $http_code >= 300) {
            $msg = $json['error']['message'] ?? ('HTTP ' . $http_code);
            $out['error'] = 'OpenAI error (' . $http_code . '): ' . $msg;
            return $out;
        }

        $message = $json['choices'][0]['message'] ?? [];
        if (!empty($message['refusal'])) {
            $out['error'] = 'OpenAI menolak memproses gambar: ' . $message['refusal'];
            return $out;
        }

        $raw = $message['content'] ?? '';
        $out['raw'] = $raw;
        $parsed = json_decode($raw, true);
        if (!is_array($parsed)) {
            $out['error'] = 'Respons OpenAI tidak valid.';
            return $out;
        }

        $out['ok'] = true;
        $out['parsed'] = $parsed;
        return $out;
    }

    protected function nik_system_prompt()
    {
        return implode("\n", [
            'Kamu adalah pembaca dokumen e-KTP (Kartu Tanda Penduduk) Indonesia.',
            'Tugas: baca nomor NIK pada baris berlabel "NIK" di bagian atas kartu (di bawah nama provinsi dan kabupaten/kota).',
            'Aturan:',
            '- NIK selalu tepat 16 digit angka. Kembalikan tanpa spasi atau tanda baca.',
            '- Salin digit PERSIS seperti tercetak. Jangan menebak, jangan melengkapi, jangan mengoreksi.',
            '- Perhatikan baik-baik digit yang mirip: 0/8/6/9, 1/7, 3/8, 5/6.',
            '- Jika ada satu digit saja yang tidak terbaca dengan pasti (buram, silau, tertutup, terpotong), isi nik = null.',
            '- is_ktp = false jika gambar bukan sisi depan e-KTP Indonesia (mis. SIM, kartu lain, layar, foto acak). Jika is_ktp = false, nik = null.',
            '- confidence: "high" jika semua digit jelas, "medium" jika terbaca tapi kualitas kurang, "low" jika ragu.',
            '- note: catatan singkat dalam bahasa Indonesia tentang kualitas foto.',
        ]);
    }

    protected function face_system_prompt()
    {
        return implode("\n", [
            'Kamu adalah asisten verifikasi identitas (KYC) yang ramah, adil, dan adaptif untuk platform ujian online ARA.',
            'Tugasmu adalah mencocokkan apakah orang pada pas foto KTP peserta sama dengan orang pada foto selfie live kamera.',
            'Konteks foto e-KTP Indonesia:',
            '- Foto KTP dicetak di kartu plastik dan seringkali diambil bertahun-tahun lalu.',
            '- KTP fisik seringkali memiliki cetakan agak buram, pudar, berhologram, pantulan plastik/silau, atau difoto dari jarak agak jauh.',
            '- JANGAN terlalu ketat atau skeptis berlebihan. Berikan toleransi wajar terhadap:',
            '  * KTP yang difoto dari jarak agak jauh (fokuslah dan amati area pas foto di bagian kanan kartu KTP).',
            '  * Foto KTP yang agak pudar, buram, bergaris hologram, atau pencahayaan kurang ideal.',
            '  * Perubahan wajar seiring waktu (penambahan usia, berat badan/pipi, gaya rambut, kumis, jenggot, kacamata, atau pemakaian hijab).',
            '  * Perbedaan sudut kamera selfie (lensa webcam/HP) vs pas foto KTP formal.',
            'Pedoman Penilaian:',
            '- same_person = true jika struktur wajah dasar dan bentuk mata/hidung/mulut secara umum wajar dan konsisten merupakan orang yang sama.',
            '- same_person = false HANYA jika kedua foto JELAS merupakan dua orang yang berbeda sama sekali (misal beda jenis kelamin, atau bentuk tulang wajah yang sangat bertolak belakang).',
            '- same_person = null hanya jika foto KTP benar-benar hitam total / tertutup total sehingga wajah sama sekali tidak terlihat.',
            '- selfie_is_live = false HANYA jika selfie jelas-jelas foto dari layar HP lain / kertas cetak / foto KTP lagi. Jika orang sungguhan di depan kamera, selfie_is_live = true.',
            '- selfie_has_one_face = true jika terlihat satu wajah peserta (walaupun ruangan agak gelap atau memakai kacamata/hijab).',
            '- match_confidence: "high" jika sangat yakin, "medium" jika wajar cocok meski KTP agak pudar/jauh, "low" jika sangat buram.',
            '- reason: alasan singkat dan jelas dalam bahasa Indonesia (contoh: "Struktur mata, hidung, dan kontur wajah konsisten antara KTP dan selfie").',
        ]);
    }
}
