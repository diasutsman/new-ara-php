<?php
require_once "Custom_CI_Controller.php";

class Violation extends Custom_CI_Controller
{
    function __construct()
    {
        // Pass null so Custom_CI_Controller does not redirect logged-in users to home,
        // while also permitting unauthenticated API clients (e.g., ara_desktop) in record().
        // Web UI & download endpoints explicitly enforce authentication via $this->require_auth().
        parent::__construct(null);
        $this->load->helper("form");
        $this->load->helper("url");
        $this->load->model("Violation_model");
    }

    private function require_auth($isBinaryDownload = false)
    {
        if (empty($this->session->userdata("username")) || empty($this->session->userdata("userID"))) {
            if ($isBinaryDownload) {
                http_response_code(403);
                exit('Forbidden: Silakan login terlebih dahulu.');
            }
            redirect(site_url("Login"));
            exit;
        }
    }

    /**
     * Collect and sanitize GET filter parameters while enforcing role-based user scoping.
     */
    private function collect_request_filters()
    {
        $position = $this->session->userdata("position");
        $loggedUserID = (string)$this->session->userdata("userID");
        $isAdmin = ($position != POSITION_PESERTA);

        $rawType = trim((string)$this->input->get('type'));
        if ($rawType === '') {
            $rawType = trim((string)$this->input->get('violation_type'));
        }

        $rawSearch = trim((string)$this->input->get('q'));
        if ($rawSearch === '') {
            $rawSearch = trim((string)$this->input->get('search'));
        }

        if ($isAdmin) {
            $filters = array(
                'userID'         => trim((string)$this->input->get('userID')),
                'classID'        => trim((string)$this->input->get('classID')),
                'examID'         => trim((string)$this->input->get('examID')),
                'violation_type' => $rawType,
                'source'         => trim((string)$this->input->get('source')),
                'has_photo'      => trim((string)$this->input->get('has_photo')),
                'date_from'      => trim((string)$this->input->get('date_from')),
                'date_to'        => trim((string)$this->input->get('date_to')),
                'search'         => $rawSearch,
            );
        } else {
            $filters = array(
                'userID'         => $loggedUserID,
                'classID'        => '',
                'examID'         => trim((string)$this->input->get('examID')),
                'violation_type' => $rawType,
                'source'         => trim((string)$this->input->get('source')),
                'has_photo'      => trim((string)$this->input->get('has_photo')),
                'date_from'      => trim((string)$this->input->get('date_from')),
                'date_to'        => trim((string)$this->input->get('date_to')),
                'search'         => $rawSearch,
            );
        }

        $queryParams = array();
        if ($isAdmin && $filters['userID'] !== '') $queryParams['userID'] = $filters['userID'];
        if ($isAdmin && $filters['classID'] !== '') $queryParams['classID'] = $filters['classID'];
        if ($filters['examID'] !== '') $queryParams['examID'] = $filters['examID'];
        if ($filters['violation_type'] !== '') $queryParams['type'] = $filters['violation_type'];
        if ($filters['source'] !== '') $queryParams['source'] = $filters['source'];
        if ($filters['has_photo'] !== '') $queryParams['has_photo'] = $filters['has_photo'];
        if ($filters['date_from'] !== '') $queryParams['date_from'] = $filters['date_from'];
        if ($filters['date_to'] !== '') $queryParams['date_to'] = $filters['date_to'];
        if ($filters['search'] !== '') $queryParams['q'] = $filters['search'];

        return array(
            'is_admin'       => $isAdmin,
            'logged_user_id' => $loggedUserID,
            'filters'        => $filters,
            'export_query'   => http_build_query($queryParams),
        );
    }

    public function index()
    {
        $this->require_auth();

        $ctx = $this->collect_request_filters();
        $isAdmin = $ctx['is_admin'];
        $loggedUserID = $ctx['logged_user_id'];
        $filters = $ctx['filters'];

        $data = array();
        $data['is_admin'] = $isAdmin;
        $data['logged_user_id'] = $loggedUserID;
        $data['filters'] = $filters;
        $data['export_query'] = $ctx['export_query'];
        $data['requested_tab'] = trim((string)$this->input->get('tab'));

        if ($isAdmin) {
            $data['classrooms'] = $this->Violation_model->get_violation_classrooms();
            $data['exams'] = $this->Violation_model->get_violation_exams(
                !empty($filters['classID']) ? (int)$filters['classID'] : null,
                !empty($filters['userID']) ? $filters['userID'] : null
            );
            $data['peserta_list'] = $this->Violation_model->get_all_peserta_with_counts(
                !empty($filters['classID']) ? (int)$filters['classID'] : null,
                !empty($filters['userID']) ? $filters['userID'] : null
            );
            $data['user_summaries'] = $this->Violation_model->get_user_violation_summary($filters);
            $data['violations'] = $this->Violation_model->get_violations_filtered($filters, 1000);
        } else {
            $data['exams'] = $this->Violation_model->get_violation_exams(null, $loggedUserID);
            $data['user_summaries'] = $this->Violation_model->get_user_violation_summary(array('userID' => $loggedUserID));
            $data['violations'] = $this->Violation_model->get_violations_filtered($filters, 500);
        }

        $this->load->view("Violation_view", $data);
    }

    /**
     * AJAX JSON endpoint for dynamic table & summary filtering without full page reload.
     * URL: Violation/filter_json?[filters...]
     */
    public function filter_json()
    {
        $this->require_auth(true);

        $ctx = $this->collect_request_filters();
        $isAdmin = $ctx['is_admin'];
        $loggedUserID = $ctx['logged_user_id'];
        $filters = $ctx['filters'];
        $exportQuery = $ctx['export_query'];

        if ($isAdmin) {
            $violations = $this->Violation_model->get_violations_filtered($filters, 1000);
            $userSummaries = $this->Violation_model->get_user_violation_summary($filters);
        } else {
            $violations = $this->Violation_model->get_violations_filtered($filters, 500);
            $userSummaries = $this->Violation_model->get_user_violation_summary(array('userID' => $loggedUserID));
        }

        $camTypes = array('face_missing', 'multiple_faces', 'camera_disconnected', 'camera_permission_denied');
        $appTypes = array('app_exit', 'unauthorized_app', 'split_screen', 'screenshot', 'screen_capture');
        $cameraCount = 0;
        $photoCount = 0;
        $formattedLogs = array();

        foreach ($violations as $v) {
            $vType = (string)$v->violation_type;
            $isCam = in_array($vType, $camTypes);
            $isApp = in_array($vType, $appTypes);
            if ($isCam) {
                $cameraCount++;
            }
            $hasSnapshot = !empty($v->snapshot_image);
            if ($hasSnapshot) {
                $photoCount++;
            }

            $ts = !empty($v->created_at) ? strtotime($v->created_at) : time();
            $resolvedEmpName = !empty($v->resolved_name) ? $v->resolved_name : ($v->employee_name ?: $v->userID);
            $resolvedUname = !empty($v->resolved_username) ? $v->resolved_username : ($v->username ?: $v->userID);
            $resolvedExam = !empty($v->resolved_examTitle) ? $v->resolved_examTitle : ($v->examTitle ?: 'Sesi Assessment');
            $resolvedRoom = !empty($v->resolved_classNm) ? $v->resolved_classNm : ($v->classNm ?: '-');

            $formattedLogs[] = array(
                'violationID'    => (int)$v->violationID,
                'userID'         => (string)$v->userID,
                'employee_name'  => (string)$resolvedEmpName,
                'username'       => (string)$resolvedUname,
                'examTitle'      => (string)$resolvedExam,
                'classNm'        => (string)$resolvedRoom,
                'violation_type' => $vType,
                'violation_label'=> (string)($v->violation_label ?: $vType),
                'category'       => $isCam ? 'cam' : ($isApp ? 'app' : 'browser'),
                'source'         => (string)$v->source,
                'description'    => (string)($v->description ?: '-'),
                'date_fmt'       => date('d M Y', $ts),
                'time_fmt'       => date('H:i:s', $ts) . ' WIB',
                'datetime_fmt'   => date('d M Y H:i:s', $ts),
                'has_snapshot'   => $hasSnapshot,
                'inline_url'     => $hasSnapshot ? base_url('Violation/download_photo?id=' . (int)$v->violationID . '&inline=1') : '',
                'download_url'   => $hasSnapshot ? base_url('Violation/download_photo?id=' . (int)$v->violationID) : '',
                'delete_url'     => base_url('Violation/delete?id=' . (int)$v->violationID),
            );
        }

        $formattedUsers = array();
        if ($isAdmin && !empty($userSummaries)) {
            foreach ($userSummaries as $us) {
                $formattedUsers[] = array(
                    'userID'             => (string)$us->userID,
                    'employee_name'      => (string)($us->employee_name ?: $us->userID),
                    'username'           => (string)($us->username ?: '-'),
                    'classNm'            => (string)($us->classNm ?: '-'),
                    'camera_violations'  => (int)$us->camera_violations,
                    'other_violations'   => (int)$us->app_violations + (int)$us->browser_violations,
                    'photo_count'        => isset($us->photo_count) ? (int)$us->photo_count : 0,
                    'total_violations'   => (int)$us->total_violations,
                    'last_violation_fmt' => !empty($us->last_violation_at) ? date('d M Y H:i:s', strtotime($us->last_violation_at)) : '-',
                    'zip_url'            => base_url('Violation/download_zip?userID=' . urlencode((string)$us->userID)),
                    'pdf_url'            => base_url('Violation/export_pdf?userID=' . urlencode((string)$us->userID)),
                );
            }
        }

        $hasActiveFilter = (
            ($isAdmin && $filters['userID'] !== '') ||
            ($isAdmin && $filters['classID'] !== '') ||
            $filters['examID'] !== '' ||
            $filters['violation_type'] !== '' ||
            $filters['source'] !== '' ||
            $filters['has_photo'] !== '' ||
            $filters['date_from'] !== '' ||
            $filters['date_to'] !== '' ||
            $filters['search'] !== ''
        );

        $qsSuffix = ($exportQuery !== '') ? ('?' . $exportQuery) : '';
        $csvSuffix = ($exportQuery !== '') ? ('?format=csv&' . $exportQuery) : '?format=csv';

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status'            => 'ok',
                'is_admin'          => $isAdmin,
                'has_active_filter' => $hasActiveFilter,
                'selected_user_id'  => $isAdmin ? $filters['userID'] : '',
                'export_query'      => $exportQuery,
                'urls'              => array(
                    'zip'   => base_url('Violation/download_zip' . $qsSuffix),
                    'pdf'   => base_url('Violation/export_pdf' . $qsSuffix),
                    'excel' => base_url('Violation/export_excel' . $qsSuffix),
                    'csv'   => base_url('Violation/export_excel' . $csvSuffix),
                ),
                'stats'             => array(
                    'total_violations' => count($formattedLogs),
                    'total_users'      => count($formattedUsers),
                    'camera_count'     => $cameraCount,
                    'photo_count'      => $photoCount,
                ),
                'violations'        => $formattedLogs,
                'user_summaries'    => $formattedUsers,
            )));
    }

    /**
     * Download or stream a single violation snapshot/screenshot image securely.
     * URL: Violation/download_photo?id={violationID}[&inline=1]
     */
    public function download_photo()
    {
        $this->require_auth(true);

        $position = $this->session->userdata("position");
        $loggedUserID = (string)$this->session->userdata("userID");
        $isAdmin = ($position != POSITION_PESERTA);
        $isInline = ((string)$this->input->get('inline') === '1');

        $id = (int)$this->input->get('id');
        $row = null;
        $relPath = '';

        if ($id > 0) {
            $row = $this->Violation_model->get_violation_by_id($id);
            if (!$row) {
                http_response_code(404);
                exit('Data pelanggaran tidak ditemukan.');
            }
            if (!$isAdmin && (string)$row->userID !== $loggedUserID) {
                http_response_code(403);
                exit('Forbidden: Anda tidak memiliki akses ke bukti pelanggaran ini.');
            }
            $relPath = !empty($row->snapshot_image) ? ltrim((string)$row->snapshot_image, '/\\') : '';
        } else {
            $fileParam = basename((string)$this->input->get('file'));
            if ($fileParam !== '' && preg_match('/^violation_[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $fileParam)) {
                $relPath = 'uploads/violations/' . $fileParam;
                if (!$isAdmin) {
                    if (strpos($fileParam, 'violation_' . $loggedUserID . '_') !== 0) {
                        http_response_code(403);
                        exit('Forbidden');
                    }
                }
            }
        }

        if ($relPath === '' || strpos($relPath, '..') !== false) {
            http_response_code(404);
            exit('Bukti foto tidak tersedia untuk catatan pelanggaran ini.');
        }

        $fullPath = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $relPath);
        if (!is_file($fullPath) || !is_readable($fullPath)) {
            http_response_code(404);
            exit('File bukti foto tidak ditemukan di server.');
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mimeMap = array(
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
        );
        $mime = isset($mimeMap[$ext]) ? $mimeMap[$ext] : 'application/octet-stream';

        if ($row) {
            $cleanUser = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string)(!empty($row->resolved_username) ? $row->resolved_username : $row->userID));
            $cleanType = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string)$row->violation_type);
            $tsStr = !empty($row->created_at) ? date('Ymd_His', strtotime($row->created_at)) : date('Ymd_His');
            $downloadName = "Bukti_Pelanggaran_{$cleanUser}_{$cleanType}_{$tsStr}.{$ext}";
        } else {
            $downloadName = basename($fullPath);
        }

        if (ob_get_level()) {
            @ob_end_clean();
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($fullPath));
        header('Cache-Control: private, max-age=3600');
        header('Content-Disposition: ' . ($isInline ? 'inline' : 'attachment') . '; filename="' . $downloadName . '"');
        readfile($fullPath);
        exit;
    }

    /**
     * Download all violation screenshots/photos (plus CSV manifest) matching active filters as a ZIP archive.
     * Uses PHP's ZipArchive when available, with automatic fallback to CodeIgniter's pure-PHP CI_Zip library
     * so ZIP downloads always work even when ext-zip is not enabled in php.ini.
     * URL: Violation/download_zip?[filters...]
     */
    public function download_zip()
    {
        $this->require_auth(true);

        $ctx = $this->collect_request_filters();
        $filters = $ctx['filters'];
        $rows = $this->Violation_model->get_violations_filtered($filters, 2000);

        $zipBase = 'Bukti_Pelanggaran_ARA_' . date('Ymd_His');
        if (!empty($filters['userID'])) {
            $zipBase = 'Bukti_Pelanggaran_User_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $filters['userID']) . '_' . date('Ymd_His');
        }

        // Build CSV manifest + collect verified photo files from disk
        $csvFp = fopen('php://temp', 'r+');
        fwrite($csvFp, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
        fputcsv($csvFp, array(
            'No',
            'ID Pelanggaran',
            'Waktu Kejadian',
            'User ID',
            'Username',
            'Nama Peserta',
            'Assessment Room',
            'Tahap Ujian',
            'Jenis Pelanggaran',
            'Sumber Aplikasi',
            'Detail Keterangan',
            'File Bukti di ZIP',
            'IP Address',
        ));

        $filesToAdd = array();
        $no = 0;
        foreach ($rows as $r) {
            $no++;
            $uname = !empty($r->resolved_username) ? $r->resolved_username : ($r->username ?: $r->userID);
            $empName = !empty($r->resolved_name) ? $r->resolved_name : ($r->employee_name ?: $r->userID);
            $roomName = !empty($r->resolved_classNm) ? $r->resolved_classNm : ($r->classNm ?: '-');
            $examTitle = !empty($r->resolved_examTitle) ? $r->resolved_examTitle : ($r->examTitle ?: 'Sesi Assessment');
            $zipEntryPath = '-';

            if (!empty($r->snapshot_image)) {
                $relPath = ltrim((string)$r->snapshot_image, '/\\');
                $diskPath = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $relPath);
                if (is_file($diskPath) && is_readable($diskPath)) {
                    $ext = strtolower(pathinfo($diskPath, PATHINFO_EXTENSION)) ?: 'jpg';
                    $safeUser = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string)$uname);
                    $safeType = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string)$r->violation_type);
                    $ts = !empty($r->created_at) ? date('Ymd_His', strtotime($r->created_at)) : '00000000_000000';
                    $entryName = sprintf('Bukti_Foto_Pelanggaran/%03d_%s_%s_%s_id%d.%s', $no, $safeUser, $safeType, $ts, (int)$r->violationID, $ext);
                    $filesToAdd[] = array(
                        'disk'  => $diskPath,
                        'entry' => $entryName,
                    );
                    $zipEntryPath = $entryName;
                }
            }

            fputcsv($csvFp, array(
                $no,
                $r->violationID,
                $r->created_at,
                $r->userID,
                $uname,
                $empName,
                $roomName,
                $examTitle,
                $r->violation_label ?: $r->violation_type,
                $r->source,
                $r->description ?: '-',
                $zipEntryPath,
                $r->ip_address ?: '-',
            ));
        }

        rewind($csvFp);
        $csvContent = stream_get_contents($csvFp);
        fclose($csvFp);

        $infoTxt = "Rekap Log Pelanggaran ARA Assessment\r\n" .
            "Waktu Unduh: " . date('d M Y H:i:s') . "\r\n" .
            "Total Catatan Pelanggaran: " . count($rows) . "\r\n" .
            "Total File Foto/Screenshot: " . count($filesToAdd) . "\r\n" .
            "Catatan: Catatan pelanggaran pada filter ini tidak memiliki lampiran foto kamera, namun daftar lengkap log pelanggaran tersedia di file Rekap_Log_Pelanggaran.csv.\r\n";

        if (class_exists('ZipArchive')) {
            $tempDir = FCPATH . 'uploads/violations/tmp';
            if (!is_dir($tempDir)) {
                @mkdir($tempDir, 0755, true);
            }
            $tempZipPath = $tempDir . DIRECTORY_SEPARATOR . $zipBase . '_' . substr(md5(uniqid('', true)), 0, 6) . '.zip';

            $zip = new ZipArchive();
            if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                http_response_code(500);
                exit('Gagal membuat arsip ZIP bukti pelanggaran.');
            }
            foreach ($filesToAdd as $item) {
                $zip->addFile($item['disk'], $item['entry']);
            }
            $zip->addFromString('Rekap_Log_Pelanggaran.csv', $csvContent);
            if (empty($filesToAdd)) {
                $zip->addFromString('INFO_BUKTI_FOTO.txt', $infoTxt);
            }
            $zip->close();

            if (ob_get_level()) {
                @ob_end_clean();
            }

            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $zipBase . '.zip"');
            header('Content-Length: ' . filesize($tempZipPath));
            header('Cache-Control: no-store, no-cache, must-revalidate');
            readfile($tempZipPath);
            @unlink($tempZipPath);
            exit;
        }

        // Pure-PHP fallback via CodeIgniter CI_Zip (works on XAMPP even when ext-zip is disabled)
        $this->load->library('zip');
        $this->zip->clear_data();
        $this->zip->compression_level = 1; // Fast compression for already-compressed JPEG/PNG images
        if (!empty($filesToAdd)) {
            $this->zip->add_dir('Bukti_Foto_Pelanggaran');
            foreach ($filesToAdd as $item) {
                $fileBytes = @file_get_contents($item['disk']);
                if ($fileBytes !== false) {
                    $this->zip->add_data($item['entry'], $fileBytes);
                }
            }
        } else {
            $this->zip->add_data('INFO_BUKTI_FOTO.txt', $infoTxt);
        }
        $this->zip->add_data('Rekap_Log_Pelanggaran.csv', $csvContent);

        $zipBinary = $this->zip->get_zip();
        $this->zip->clear_data();

        if (ob_get_level()) {
            @ob_end_clean();
        }

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipBase . '.zip"');
        header('Content-Length: ' . strlen($zipBinary));
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo $zipBinary;
        exit;
    }

    /**
     * Export filtered violation logs to Excel (.xls) or CSV (.csv?format=csv).
     */
    public function export_excel()
    {
        $this->require_auth(true);

        $ctx = $this->collect_request_filters();
        $filters = $ctx['filters'];
        $rows = $this->Violation_model->get_violations_filtered($filters, 5000);
        $format = strtolower(trim((string)$this->input->get('format')));

        $fileBase = 'Log_Pelanggaran_ARA_' . date('Ymd_His');
        if (!empty($filters['userID'])) {
            $fileBase = 'Log_Pelanggaran_User_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $filters['userID']) . '_' . date('Ymd_His');
        }

        if (ob_get_level()) {
            @ob_end_clean();
        }

        if ($format === 'csv') {
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="' . $fileBase . '.csv"');
            header('Cache-Control: no-store, no-cache, must-revalidate');

            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array(
                'No',
                'ID Pelanggaran',
                'Waktu Kejadian',
                'User ID',
                'Username',
                'Nama Peserta',
                'Assessment Room',
                'Tahap Ujian',
                'Jenis Pelanggaran',
                'Sumber Aplikasi',
                'Detail Keterangan',
                'Status Bukti Foto',
                'URL Unduh Bukti Foto',
                'IP Address',
            ));

            $no = 0;
            foreach ($rows as $r) {
                $no++;
                $hasImg = !empty($r->snapshot_image);
                $dlUrl = $hasImg ? base_url('Violation/download_photo?id=' . (int)$r->violationID) : '-';
                fputcsv($out, array(
                    $no,
                    $r->violationID,
                    $r->created_at,
                    $r->userID,
                    !empty($r->resolved_username) ? $r->resolved_username : ($r->username ?: $r->userID),
                    !empty($r->resolved_name) ? $r->resolved_name : ($r->employee_name ?: $r->userID),
                    !empty($r->resolved_classNm) ? $r->resolved_classNm : ($r->classNm ?: '-'),
                    !empty($r->resolved_examTitle) ? $r->resolved_examTitle : ($r->examTitle ?: 'Sesi Assessment'),
                    $r->violation_label ?: $r->violation_type,
                    $r->source,
                    $r->description ?: '-',
                    $hasImg ? 'Ada Foto' : 'Tidak Ada',
                    $dlUrl,
                    $r->ip_address ?: '-',
                ));
            }
            fclose($out);
            exit;
        }

        // Default: Styled Excel (.xls) spreadsheet
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $fileBase . '.xls"');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        echo "\xEF\xBB\xBF";
        echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
            body { font-family: Arial, sans-serif; font-size: 11px; color: #1e293b; }
            h2 { color: #0284c7; margin-bottom: 4px; }
            .meta { color: #475569; margin-bottom: 12px; font-size: 11px; }
            table { border-collapse: collapse; width: 100%; }
            th { background-color: #0284c7; color: #ffffff; font-weight: bold; padding: 8px; border: 1px solid #cbd5e1; text-align: left; }
            td { padding: 6px 8px; border: 1px solid #cbd5e1; vertical-align: top; }
            tr:nth-child(even) td { background-color: #f8fafc; }
        </style></head><body>';
        echo '<h2>Laporan Log Pelanggaran Peserta — ARA Online Assessment</h2>';
        echo '<div class="meta">Dicetak pada: ' . date('d M Y H:i:s') . ' WIB | Total Data: ' . count($rows) . ' log pelanggaran</div>';
        echo '<table><thead><tr>
            <th>No.</th>
            <th>Waktu Kejadian</th>
            <th>User ID</th>
            <th>Nama Peserta</th>
            <th>Username</th>
            <th>Assessment Room</th>
            <th>Tahap Ujian</th>
            <th>Jenis Pelanggaran</th>
            <th>Sumber Aplikasi</th>
            <th>Detail Keterangan</th>
            <th>Bukti Foto / SS</th>
            <th>Link Unduh Bukti Foto</th>
            <th>IP Address</th>
        </tr></thead><tbody>';

        if (!empty($rows)) {
            $no = 0;
            foreach ($rows as $r) {
                $no++;
                $uname = !empty($r->resolved_username) ? $r->resolved_username : ($r->username ?: $r->userID);
                $empName = !empty($r->resolved_name) ? $r->resolved_name : ($r->employee_name ?: $r->userID);
                $roomName = !empty($r->resolved_classNm) ? $r->resolved_classNm : ($r->classNm ?: '-');
                $examTitle = !empty($r->resolved_examTitle) ? $r->resolved_examTitle : ($r->examTitle ?: 'Sesi Assessment');
                $hasImg = !empty($r->snapshot_image);
                $dlUrl = $hasImg ? base_url('Violation/download_photo?id=' . (int)$r->violationID) : '';

                echo '<tr>';
                echo '<td>' . $no . '</td>';
                echo '<td>' . htmlspecialchars((string)$r->created_at) . '</td>';
                echo '<td>' . htmlspecialchars((string)$r->userID) . '</td>';
                echo '<td>' . htmlspecialchars((string)$empName) . '</td>';
                echo '<td>' . htmlspecialchars((string)$uname) . '</td>';
                echo '<td>' . htmlspecialchars((string)$roomName) . '</td>';
                echo '<td>' . htmlspecialchars((string)$examTitle) . '</td>';
                echo '<td>' . htmlspecialchars((string)($r->violation_label ?: $r->violation_type)) . '</td>';
                echo '<td>' . htmlspecialchars((string)$r->source) . '</td>';
                echo '<td>' . htmlspecialchars((string)($r->description ?: '-')) . '</td>';
                echo '<td>' . ($hasImg ? 'Ada Bukti Foto' : '-') . '</td>';
                echo '<td>' . ($hasImg ? '<a href="' . htmlspecialchars($dlUrl) . '">Unduh Foto</a>' : '-') . '</td>';
                echo '<td>' . htmlspecialchars((string)($r->ip_address ?: '-')) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="13" align="center">Tidak ada data pelanggaran sesuai filter yang dipilih.</td></tr>';
        }
        echo '</tbody></table></body></html>';
        exit;
    }

    /**
     * Export filtered violation logs WITH embedded violation photos/screenshots into an A4 Landscape PDF.
     */
    public function export_pdf()
    {
        $this->require_auth(true);

        $ctx = $this->collect_request_filters();
        $filters = $ctx['filters'];
        $rows = $this->Violation_model->get_violations_filtered($filters, 500);

        $fileBase = 'Laporan_Pelanggaran_ARA_' . date('Ymd_His') . '.pdf';
        if (!empty($filters['userID'])) {
            $fileBase = 'Laporan_Pelanggaran_User_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $filters['userID']) . '_' . date('Ymd_His') . '.pdf';
        }

        $camCount = 0;
        $otherCount = 0;
        $photoCount = 0;
        foreach ($rows as $r) {
            if (in_array($r->violation_type, array('face_missing', 'multiple_faces', 'camera_disconnected', 'camera_permission_denied'))) {
                $camCount++;
            } else {
                $otherCount++;
            }
            if (!empty($r->snapshot_image)) {
                $photoCount++;
            }
        }

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
            body { font-family: sans-serif; font-size: 9.5pt; color: #1e293b; }
            .header { background-color: #0284c7; color: #ffffff; padding: 14px 18px; border-radius: 8px; margin-bottom: 12px; }
            .header h1 { margin: 0 0 4px 0; font-size: 15pt; }
            .header p { margin: 0; font-size: 9pt; color: #e0f2fe; }
            .stats { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
            .stats td { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 8px 10px; font-size: 9pt; font-weight: bold; width: 25%; }
            table.log-table { width: 100%; border-collapse: collapse; }
            table.log-table th { background-color: #0f172a; color: #ffffff; padding: 7px 6px; font-size: 8.5pt; border: 1px solid #334155; text-align: left; }
            table.log-table td { padding: 6px; font-size: 8.5pt; border: 1px solid #cbd5e1; vertical-align: middle; }
            .badge-cam { color: #be123c; font-weight: bold; }
            .badge-other { color: #0369a1; font-weight: bold; }
            .muted { color: #64748b; font-size: 8pt; }
        </style></head><body>';

        $html .= '<div class="header">
            <h1>Laporan Log Pelanggaran &amp; Bukti Pengawasan Peserta</h1>
            <p>PT ARA Indonesia — Dicetak pada ' . date('d M Y H:i:s') . ' WIB</p>
        </div>';

        $html .= '<table class="stats"><tr>
            <td>Total Log Pelanggaran: ' . count($rows) . '</td>
            <td>Pelanggaran Kamera/Wajah: ' . $camCount . '</td>
            <td>Pindah Tab / Aplikasi: ' . $otherCount . '</td>
            <td>Bukti Foto Tersedia: ' . $photoCount . '</td>
        </tr></table>';

        $html .= '<table class="log-table"><thead><tr>
            <th style="width:32px;text-align:center;">No</th>
            <th style="width:95px;">Waktu</th>
            <th style="width:135px;">Peserta</th>
            <th style="width:135px;">Room &amp; Ujian</th>
            <th style="width:140px;">Jenis Pelanggaran</th>
            <th style="width:70px;">Sumber</th>
            <th>Detail Keterangan</th>
            <th style="width:95px;text-align:center;">Bukti Foto / SS</th>
        </tr></thead><tbody>';

        if (!empty($rows)) {
            $no = 0;
            foreach ($rows as $r) {
                $no++;
                $uname = !empty($r->resolved_username) ? $r->resolved_username : ($r->username ?: $r->userID);
                $empName = !empty($r->resolved_name) ? $r->resolved_name : ($r->employee_name ?: $r->userID);
                $roomName = !empty($r->resolved_classNm) ? $r->resolved_classNm : ($r->classNm ?: '-');
                $examTitle = !empty($r->resolved_examTitle) ? $r->resolved_examTitle : ($r->examTitle ?: 'Sesi Assessment');
                $isCam = in_array($r->violation_type, array('face_missing', 'multiple_faces', 'camera_disconnected', 'camera_permission_denied'));

                $imgCell = '<span class="muted">-</span>';
                if (!empty($r->snapshot_image)) {
                    $relPath = ltrim((string)$r->snapshot_image, '/\\');
                    $diskPath = FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $relPath);
                    if (is_file($diskPath) && is_readable($diskPath)) {
                        $imgCell = '<img src="' . htmlspecialchars($diskPath) . '" style="width:82px;height:60px;object-fit:cover;border:1px solid #94a3b8;border-radius:4px;" />';
                    }
                }

                $html .= '<tr>
                    <td style="text-align:center;">' . $no . '</td>
                    <td>' . htmlspecialchars(date('d/m/Y H:i:s', strtotime($r->created_at))) . '</td>
                    <td><strong>' . htmlspecialchars((string)$empName) . '</strong><br><span class="muted">@' . htmlspecialchars((string)$uname) . '</span></td>
                    <td><strong>' . htmlspecialchars((string)$examTitle) . '</strong><br><span class="muted">' . htmlspecialchars((string)$roomName) . '</span></td>
                    <td class="' . ($isCam ? 'badge-cam' : 'badge-other') . '">' . htmlspecialchars((string)($r->violation_label ?: $r->violation_type)) . '</td>
                    <td>' . htmlspecialchars((string)$r->source) . '</td>
                    <td>' . htmlspecialchars((string)($r->description ?: '-')) . '</td>
                    <td style="text-align:center;">' . $imgCell . '</td>
                </tr>';
            }
        } else {
            $html .= '<tr><td colspan="8" style="text-align:center;padding:18px;">Tidak ada catatan pelanggaran untuk filter yang dipilih.</td></tr>';
        }

        $html .= '</tbody></table></body></html>';

        if (ob_get_level()) {
            @ob_end_clean();
        }

        $mpdfTempDir = FCPATH . 'uploads/violations/tmp';
        if (!is_dir($mpdfTempDir)) {
            @mkdir($mpdfTempDir, 0755, true);
        }

        $mpdf = new \Mpdf\Mpdf(array(
            'mode'        => 'utf-8',
            'format'      => 'A4-L',
            'margin_left' => 10,
            'margin_right'=> 10,
            'margin_top'  => 10,
            'margin_bottom'=> 10,
            'tempDir'     => $mpdfTempDir,
        ));
        $mpdf->SetTitle('Laporan Log Pelanggaran Assessment');
        $mpdf->WriteHTML($html);
        $mpdf->Output($fileBase, \Mpdf\Output\Destination::DOWNLOAD);
        exit;
    }

    /**
     * Endpoint to record a violation from Web (Take_assessment_view / take.js) or ARA Desktop/Mobile
     * Supports application/x-www-form-urlencoded, multipart/form-data, and application/json
     */
    public function record()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-Requested-With, Authorization');

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        $rawBody = file_get_contents('php://input');
        $jsonBody = array();
        if (!empty($rawBody)) {
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) {
                $jsonBody = $decoded;
            }
        }

        $getParam = function ($key, $default = null) use ($jsonBody) {
            $val = $this->input->post($key);
            if ($val !== null && $val !== '') {
                return $val;
            }
            if (isset($jsonBody[$key]) && $jsonBody[$key] !== '') {
                return $jsonBody[$key];
            }
            $getVal = $this->input->get($key);
            if ($getVal !== null && $getVal !== '') {
                return $getVal;
            }
            return $default;
        };

        // Resolve userID: prefer active session, fallback to explicit payload (for ara_desktop)
        $sessionUserID = $this->session->userdata("userID");
        $userID = !empty($sessionUserID) ? $sessionUserID : $getParam('userID', '');

        // If username was passed instead of userID from desktop client, resolve userID
        $username = $this->session->userdata("username") ?: $getParam('username', null);
        if (empty($userID) && !empty($username)) {
            $u = $this->db->select('userID, employee_name, classID')
                ->from('user_web')
                ->where('username', $username)
                ->limit(1)
                ->get()
                ->row();
            if ($u) {
                $userID = $u->userID;
            }
        }

        if (empty($userID)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status'  => 'error',
                    'message' => 'User belum terautentikasi / userID kosong',
                )));
            return;
        }

        $violation_type = $getParam('violation_type', $getParam('type', 'unknown'));
        $violation_label = $getParam('violation_label', $getParam('label', null));
        $description = $getParam('description', $getParam('message', null));
        $source = $getParam('source', 'web');
        $examID = $getParam('examID', null);
        $classID = $getParam('classID', null);
        $responseID = $getParam('responseID', null);
        $platform = $getParam('platform', isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : null);
        $cooldown = (int)$getParam('cooldown', 10);
        if ($cooldown < 2) $cooldown = 2;

        // Process snapshot image (Base64 data URL from camera preview / screen)
        $snapshot_raw = $getParam('snapshot_image', $getParam('image', null));
        $savedSnapshotPath = null;
        $savedFullPath = null;

        if (!empty($snapshot_raw) && is_string($snapshot_raw)) {
            if (preg_match('/^data:image\/(\w+);base64,/', $snapshot_raw, $imgTypeMatch)) {
                $rawBase64 = substr($snapshot_raw, strpos($snapshot_raw, ',') + 1);
                $ext = strtolower($imgTypeMatch[1]);
                if ($ext === 'jpeg') $ext = 'jpg';
                if (in_array($ext, array('jpg', 'png', 'webp'))) {
                    $decoded = base64_decode($rawBase64);
                    if ($decoded !== false && strlen($decoded) > 0) {
                        $targetDir = FCPATH . 'uploads/violations/';
                        if (!is_dir($targetDir)) {
                            @mkdir($targetDir, 0755, true);
                            @file_put_contents($targetDir . 'index.html', '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body>Directory access forbidden.</body></html>');
                        }
                        $cleanUser = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$userID);
                        $fileName = 'violation_' . $cleanUser . '_' . time() . '_' . substr(md5(uniqid(mt_rand(), true)), 0, 8) . '.' . $ext;
                        $savedFullPath = $targetDir . $fileName;
                        if (@file_put_contents($savedFullPath, $decoded) !== false) {
                            $savedSnapshotPath = 'uploads/violations/' . $fileName;
                        }
                    }
                }
            }
        }

        $payload = array(
            'userID'          => $userID,
            'username'        => $username,
            'employee_name'   => $this->session->userdata("name") ?: $getParam('employee_name', null),
            'classID'         => $classID,
            'examID'          => $examID,
            'responseID'      => $responseID,
            'violation_type'  => $violation_type,
            'violation_label' => $violation_label,
            'description'     => $description,
            'snapshot_image'  => $savedSnapshotPath,
            'source'          => $source,
            'platform'        => $platform,
            'ip_address'      => $this->input->ip_address(),
        );

        $res = $this->Violation_model->add_violation($payload, $cooldown);

        // If request was throttled by cooldown, remove the newly uploaded image to prevent disk clutter
        if (!empty($res['throttled']) && !empty($savedFullPath) && file_exists($savedFullPath)) {
            @unlink($savedFullPath);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array_merge(array('status' => 'ok', 'snapshot_image' => $savedSnapshotPath), $res)));
    }

    /**
     * AJAX JSON endpoint to fetch violations for a user (used in modals & Exam/Take widget)
     */
    public function user_json($targetUserID = null)
    {
        $this->require_auth();

        $position = $this->session->userdata("position");
        $loggedUserID = $this->session->userdata("userID");

        if ($position == POSITION_PESERTA || empty($targetUserID)) {
            $userID = $loggedUserID;
        } else {
            $userID = $targetUserID;
        }

        $examID = $this->input->get('examID');
        $logs = $this->Violation_model->get_violations_by_user($userID, $examID, 200);
        foreach ($logs as $item) {
            $item->download_photo_url = !empty($item->snapshot_image)
                ? base_url('Violation/download_photo?id=' . (int)$item->violationID)
                : '';
            $item->preview_photo_url = !empty($item->snapshot_image)
                ? base_url('Violation/download_photo?id=' . (int)$item->violationID . '&inline=1')
                : '';
        }
        $summary = $this->Violation_model->get_user_violation_summary(array('userID' => $userID));

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status'      => 'ok',
                'userID'      => $userID,
                'total_count' => count($logs),
                'summary'     => !empty($summary) ? $summary[0] : null,
                'data'        => $logs,
            )));
    }

    /**
     * Admin action: Delete a single violation record
     */
    public function delete()
    {
        $this->require_auth();
        if ($this->session->userdata("position") == POSITION_PESERTA) {
            show_404();
            return;
        }

        $id = (int)$this->input->post('violationID') ?: (int)$this->input->get('id');
        if ($id > 0) {
            $this->Violation_model->delete_violation($id);
        }

        if ($this->input->is_ajax_request()) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'ok')));
            return;
        }

        redirect(isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] ? $_SERVER['HTTP_REFERER'] : site_url('Violation'));
    }

    /**
     * Admin action: Clear all violation logs for a specific user
     */
    public function clear_user()
    {
        $this->require_auth();
        if ($this->session->userdata("position") == POSITION_PESERTA) {
            show_404();
            return;
        }

        $userID = trim((string)($this->input->post('userID') ?: $this->input->get('userID')));
        $examID = $this->input->post('examID') ?: $this->input->get('examID');

        if (!empty($userID)) {
            $this->Violation_model->clear_user_violations($userID, $examID);
        }

        if ($this->input->is_ajax_request()) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'ok')));
            return;
        }

        redirect(isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] ? $_SERVER['HTTP_REFERER'] : site_url('Violation?userID=' . urlencode($userID)));
    }
}
