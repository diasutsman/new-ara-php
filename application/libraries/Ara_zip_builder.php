<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shared ZIP Archive Builder & Cross-OS Folder/Filename Sanitizer for ARA Online Assessment.
 *
 * IMPORTANT (DO NOT OVERWRITE - see .agents/skills/ara-proctoring-zip-export/SKILL.md):
 * Supports both PHP's native ZipArchive (when ext-zip is enabled) and CodeIgniter's pure-PHP
 * CI_Zip fallback (when ext-zip is disabled, e.g. local XAMPP), guaranteeing valid nested
 * Room/User folders across Windows Explorer, macOS Finder, and Linux unzip.
 */
class Ara_zip_builder
{
    /** @var CI_Controller */
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    /**
     * Sanitize a human-readable ZIP folder name segment so it is safe on Windows, macOS, and Linux.
     * Strips forbidden path characters (\/:*?"<>|), control chars, and trailing dots/spaces.
     */
    public function sanitize_segment($text, $fallback = 'Unknown', $maxLen = 60)
    {
        $str = trim((string)$text);
        if ($str === '') {
            return $fallback;
        }

        // Replace path separators and Windows-forbidden characters with spaces/underscores
        $str = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $str);
        $str = preg_replace('/[\\\\\/:\*\?"<>\|]+/', '-', $str);
        $str = preg_replace('/\s+/', ' ', $str);
        // Strip leading/trailing dots, spaces, hyphens, underscores (Windows forbids trailing dots/spaces)
        $str = trim($str, " \t\n\r\0\x0B.-_");

        if ($str === '' || $str === '.' || $str === '..') {
            return $fallback;
        }

        // Guard against Windows reserved device names (CON, PRN, AUX, NUL, COM1-9, LPT1-9)
        if (preg_match('/^(CON|PRN|AUX|NUL|COM[1-9]|LPT[1-9])$/i', $str)) {
            $str = '_' . $str;
        }

        if ($maxLen > 0 && strlen($str) > $maxLen) {
            $str = rtrim(substr($str, 0, $maxLen), " .-_\t");
        }

        return ($str !== '') ? $str : $fallback;
    }

    /**
     * Sanitize a strict ASCII token for filenames (ZIP download names, image filenames).
     */
    public function sanitize_token($text, $fallback = 'item', $maxLen = 45)
    {
        $str = preg_replace('/[^a-zA-Z0-9_-]+/', '_', trim((string)$text));
        $str = preg_replace('/_+/', '_', (string)$str);
        $str = trim((string)$str, '_-');

        if ($str === '') {
            return $fallback;
        }

        if ($maxLen > 0 && strlen($str) > $maxLen) {
            $str = rtrim(substr($str, 0, $maxLen), '_-');
        }

        return ($str !== '') ? $str : $fallback;
    }

    /**
     * Build a unique, human-readable per-user folder name: "Nama Peserta (username)".
     * Always appends username (or userID) so participants with identical display names never collide.
     */
    public function build_user_folder($employeeName, $username, $userID)
    {
        $safeUid = $this->sanitize_token((string)$userID, 'unknown', 24);
        $safeUname = $this->sanitize_segment((string)$username, '', 30);
        $safeName = $this->sanitize_segment((string)$employeeName, '', 55);

        if ($safeName !== '' && $safeUname !== '' && strcasecmp($safeName, $safeUname) !== 0) {
            return $this->sanitize_segment($safeName . ' (' . $safeUname . ')', 'User_' . $safeUid, 85);
        }

        if ($safeName !== '') {
            return $this->sanitize_segment($safeName . ' (ID_' . $safeUid . ')', 'User_' . $safeUid, 85);
        }

        if ($safeUname !== '') {
            return $this->sanitize_segment($safeUname, 'User_' . $safeUid, 85);
        }

        return 'User_' . $safeUid;
    }

    /**
     * Build a clean, human-readable per-room folder name.
     * Optionally disambiguates with Room ID if multiple distinct rooms share the same name.
     */
    public function build_room_folder($classNm, $classID = null, $disambiguate = false)
    {
        $cidStr = ($classID !== null && (string)$classID !== '' && (int)$classID > 0) ? (string)(int)$classID : '';
        $fallback = ($cidStr !== '') ? ('Room_' . $cidStr) : 'Tanpa_Room';
        $safeRoom = $this->sanitize_segment((string)$classNm, $fallback, 65);

        if ($disambiguate && $cidStr !== '') {
            return $this->sanitize_segment($safeRoom . ' (Room_' . $cidStr . ')', $fallback, 80);
        }

        return $safeRoom;
    }

    /**
     * Collect all unique parent directory paths (in shallow-to-deep sorted order)
     * from file entries and explicit directories so CI_Zip registers every nested folder cleanly.
     */
    public function collect_parent_dirs($entryPaths, $explicitDirs = array())
    {
        $dirs = array();

        $registerPath = function ($dirPath) use (&$dirs) {
            $normalized = trim(str_replace('\\', '/', (string)$dirPath), '/');
            if ($normalized === '' || $normalized === '.') {
                return;
            }
            $parts = explode('/', $normalized);
            $accum = '';
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part === '' || $part === '.' || $part === '..') {
                    continue;
                }
                $accum = ($accum === '') ? $part : ($accum . '/' . $part);
                $dirs[$accum . '/'] = true;
            }
        };

        foreach ($explicitDirs as $d) {
            $registerPath($d);
        }

        foreach ($entryPaths as $p) {
            $norm = str_replace('\\', '/', (string)$p);
            $dir = dirname($norm);
            if ($dir !== '' && $dir !== '.' && $dir !== '/') {
                $registerPath($dir);
            }
        }

        $result = array_keys($dirs);
        usort($result, function ($a, $b) {
            $depthA = substr_count($a, '/');
            $depthB = substr_count($b, '/');
            if ($depthA !== $depthB) {
                return $depthA <=> $depthB;
            }
            return strcmp($a, $b);
        });

        return $result;
    }

    /**
     * Build a ZIP archive from disk files + in-memory strings and stream it to the browser.
     *
     * @param string $downloadFilename Base filename (with or without .zip)
     * @param array  $diskFiles        Array of ['disk' => '/abs/path', 'entry' => 'Folder/file.png']
     * @param array  $stringEntries    Map of ['entry/path.csv' => 'content bytes']
     * @param string $tempDir          Directory for temporary ZipArchive file (auto-cleaned)
     * @param array  $explicitDirs     Optional extra folder paths to include even if empty
     */
    public function stream_zip($downloadFilename, $diskFiles = array(), $stringEntries = array(), $tempDir = '', $explicitDirs = array())
    {
        @set_time_limit(180);
        @ini_set('memory_limit', '512M');

        $cleanName = preg_replace('/\.zip$/i', '', basename((string)$downloadFilename));
        $cleanName = $this->sanitize_token($cleanName, 'ARA_Archive_' . date('Ymd_His'), 110);
        $finalZipFilename = $cleanName . '.zip';

        $allEntryPaths = array();
        $normalizedDiskFiles = array();
        foreach ($diskFiles as $item) {
            if (empty($item['disk']) || empty($item['entry'])) {
                continue;
            }
            if (!is_file($item['disk']) || !is_readable($item['disk'])) {
                continue;
            }
            $entry = ltrim(str_replace('\\', '/', (string)$item['entry']), '/');
            if ($entry === '' || strpos($entry, '..') !== false) {
                continue;
            }
            $normalizedDiskFiles[] = array(
                'disk'  => $item['disk'],
                'entry' => $entry,
            );
            $allEntryPaths[] = $entry;
        }

        $normalizedStrings = array();
        foreach ($stringEntries as $entryPath => $content) {
            $entry = ltrim(str_replace('\\', '/', (string)$entryPath), '/');
            if ($entry === '' || strpos($entry, '..') !== false) {
                continue;
            }
            $normalizedStrings[$entry] = (string)$content;
            $allEntryPaths[] = $entry;
        }

        $parentDirs = $this->collect_parent_dirs($allEntryPaths, $explicitDirs);

        if (class_exists('ZipArchive')) {
            if ($tempDir === '') {
                $tempDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'tmp_zip';
            }
            if (!is_dir($tempDir)) {
                @mkdir($tempDir, 0755, true);
            }
            $tempZipPath = rtrim($tempDir, '/\\') . DIRECTORY_SEPARATOR . $cleanName . '_' . substr(md5(uniqid('', true)), 0, 8) . '.zip';

            $zip = new ZipArchive();
            if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                http_response_code(500);
                exit('Gagal membuat arsip ZIP.');
            }

            foreach ($parentDirs as $dirPath) {
                $zip->addEmptyDir(rtrim($dirPath, '/'));
            }
            foreach ($normalizedDiskFiles as $item) {
                $zip->addFile($item['disk'], $item['entry']);
            }
            foreach ($normalizedStrings as $entryPath => $content) {
                $zip->addFromString($entryPath, $content);
            }
            $zip->close();

            while (ob_get_level() > 0) {
                @ob_end_clean();
            }

            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $finalZipFilename . '"');
            header('Content-Length: ' . filesize($tempZipPath));
            header('Cache-Control: no-store, no-cache, must-revalidate');
            header('Pragma: public');
            readfile($tempZipPath);
            @unlink($tempZipPath);
            exit;
        }

        // Pure-PHP fallback via CodeIgniter CI_Zip (works when ext-zip is disabled, e.g. local XAMPP)
        $this->CI->load->library('zip');
        $this->CI->zip->clear_data();
        $this->CI->zip->compression_level = 1; // Fast compression for already-compressed PNG/JPEG images

        foreach ($parentDirs as $dirPath) {
            $this->CI->zip->add_dir($dirPath);
        }
        foreach ($normalizedDiskFiles as $item) {
            $bytes = @file_get_contents($item['disk']);
            if ($bytes !== false) {
                $this->CI->zip->add_data($item['entry'], $bytes);
            }
        }
        foreach ($normalizedStrings as $entryPath => $content) {
            $this->CI->zip->add_data($entryPath, $content);
        }

        $zipBinary = $this->CI->zip->get_zip();
        $this->CI->zip->clear_data();

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $finalZipFilename . '"');
        header('Content-Length: ' . strlen($zipBinary));
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: public');
        echo $zipBinary;
        exit;
    }
}
