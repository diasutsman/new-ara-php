<?php
require_once "Custom_CI_Controller.php";

class Screenshot extends Custom_CI_Controller
{
    function __construct()
    {
        parent::__construct(null);
        $this->load->helper("form");
        $this->load->helper("url");
    }

    private function require_admin($isImageRequest = false)
    {
        if (empty($this->session->userdata("username")) || empty($this->session->userdata("userID"))) {
            if ($isImageRequest) {
                http_response_code(403);
                exit('Forbidden');
            }
            redirect(site_url("Login"));
            exit;
        }

        // Strict Access Control: Only Admin can view/access captured screenshots (Peserta/User cannot view)
        if ($this->session->userdata("position") != POSITION_ADMIN) {
            if ($isImageRequest) {
                http_response_code(403);
                exit('Forbidden: Hanya Admin yang memiliki hak akses hasil screenshot.');
            }
            redirect(site_url("Home"));
            exit;
        }
    }

    /**
     * Collect sanitized GET filters for /Screenshot and /Screenshot/download_zip.
     */
    private function collect_filters()
    {
        $rawResponseID = trim((string)$this->input->get('responseID'));
        if ($rawResponseID === '') {
            $rawResponseID = trim((string)$this->input->get('r'));
        }

        $filters = array(
            'userID'     => trim((string)$this->input->get('userID')),
            'classID'    => trim((string)$this->input->get('classID')),
            'examID'     => trim((string)$this->input->get('examID')),
            'stage'      => strtolower(trim((string)$this->input->get('stage'))),
            'responseID' => ($rawResponseID !== '' && ctype_digit($rawResponseID)) ? $rawResponseID : '',
        );

        $queryParams = array();
        if ($filters['userID'] !== '') $queryParams['userID'] = $filters['userID'];
        if ($filters['classID'] !== '') $queryParams['classID'] = $filters['classID'];
        if ($filters['examID'] !== '') $queryParams['examID'] = $filters['examID'];
        if ($filters['stage'] !== '') $queryParams['stage'] = $filters['stage'];
        if ($filters['responseID'] !== '') $queryParams['responseID'] = $filters['responseID'];

        return array(
            'filters'      => $filters,
            'export_query' => http_build_query($queryParams),
        );
    }

    /**
     * Scan uploads/screenshot/, resolve response/user/exam/room metadata, and apply active filters.
     * Shared by index() and download_zip() so UI counts and ZIP exports always match 100%.
     */
    private function load_screenshot_dataset($filters)
    {
        // Scan ./uploads/screenshot for all screenshot_{responseID}_{stage}_{timestamp}.png files
        $dir = FCPATH . "uploads/screenshot";
        $rawFiles = is_dir($dir) ? glob($dir . "/screenshot_*.png") : array();
        $parsedItems = array();
        $responseIDs = array();

        if (is_array($rawFiles)) {
            foreach ($rawFiles as $fullPath) {
                if (!is_file($fullPath) || !is_readable($fullPath)) {
                    continue;
                }
                $base = basename($fullPath);
                if (preg_match('/^screenshot_(\d+)_(?:(awal|tengah)_)?(\d+)\.png$/i', $base, $m)) {
                    $rid = (int)$m[1];
                    $stageKey = !empty($m[2]) ? strtolower($m[2]) : 'lainnya';
                    $ts = (int)$m[3];
                    if ($ts <= 0) {
                        $ts = @filemtime($fullPath) ?: time();
                    }
                    $responseIDs[$rid] = $rid;
                    $parsedItems[] = (object)array(
                        'file_name'    => $base,
                        'disk_path'    => $fullPath,
                        'file_url'     => base_url('Screenshot/image?file=' . urlencode($base)),
                        'download_url' => base_url('Screenshot/image?file=' . urlencode($base) . '&dl=1'),
                        'file_size'    => @filesize($fullPath) ?: 0,
                        'responseID'   => $rid,
                        'stage'        => $stageKey,
                        'stage_label'  => ($stageKey === 'awal')
                            ? 'Screenshot Awal (1/2)'
                            : (($stageKey === 'tengah') ? 'Screenshot Pertengahan (2/2)' : 'Screenshot Ujian'),
                        'timestamp'    => $ts,
                        'created_at'   => date('Y-m-d H:i:s', $ts),
                    );
                }
            }
        }

        // Resolve response metadata from classroom_exam_response + user_web + classroom_exam + classroom
        $responseMap = array();
        if (!empty($responseIDs)) {
            $rows = $this->db->select('r.responseID, r.examID, r.userID, r.responseDt, u.username, u.employee_name, u.classID AS user_classID, e.examTitle, e.classID, c.classNm, uc.classNm AS user_classNm')
                ->from('classroom_exam_response r')
                ->join('user_web u', 'u.userID = r.userID', 'left')
                ->join('classroom_exam e', 'e.examID = r.examID', 'left')
                ->join('classroom c', 'c.classID = e.classID', 'left')
                ->join('classroom uc', 'uc.classID = u.classID', 'left')
                ->where_in('r.responseID', array_values($responseIDs))
                ->get()
                ->result();
            foreach ($rows as $row) {
                $responseMap[(int)$row->responseID] = $row;
            }
        }

        $screenshots = array();
        $pesertaMap = array();
        $classMap = array();
        $examMap = array();
        $sessionGroups = array();
        $roomGroups = array();

        foreach ($parsedItems as $item) {
            $meta = isset($responseMap[$item->responseID]) ? $responseMap[$item->responseID] : null;
            if (!$meta) {
                continue;
            }

            $resolvedClassID = !empty($meta->classID) ? (string)$meta->classID : (!empty($meta->user_classID) ? (string)$meta->user_classID : '');
            $resolvedClassNm = !empty($meta->classNm)
                ? (string)$meta->classNm
                : (!empty($meta->user_classNm) ? (string)$meta->user_classNm : ($resolvedClassID !== '' ? ('Room #' . $resolvedClassID) : 'Tanpa Room'));

            $item->userID        = (string)$meta->userID;
            $item->username      = (string)($meta->username ?: $meta->userID);
            $item->employee_name = (string)($meta->employee_name ?: $item->username);
            $item->examID        = (string)$meta->examID;
            $item->examTitle     = (string)($meta->examTitle ?: ('Exam #' . $meta->examID));
            $item->classID       = $resolvedClassID;
            $item->classNm       = $resolvedClassNm;
            $item->responseDt    = $meta->responseDt;

            // Populate unfiltered filter-dropdown option maps with counts
            if (!isset($pesertaMap[$item->userID])) {
                $pesertaMap[$item->userID] = (object)array(
                    'userID'           => $item->userID,
                    'username'         => $item->username,
                    'employee_name'    => $item->employee_name,
                    'screenshot_count' => 0,
                );
            }
            $pesertaMap[$item->userID]->screenshot_count++;

            if ($item->classID !== '') {
                if (!isset($classMap[$item->classID])) {
                    $classMap[$item->classID] = (object)array(
                        'classID'          => $item->classID,
                        'classNm'          => $item->classNm,
                        'screenshot_count' => 0,
                        'user_ids'         => array(),
                    );
                }
                $classMap[$item->classID]->screenshot_count++;
                $classMap[$item->classID]->user_ids[$item->userID] = true;
            }

            if ($item->examID !== '') {
                if (!isset($examMap[$item->examID])) {
                    $examMap[$item->examID] = (object)array(
                        'examID'           => $item->examID,
                        'examTitle'        => $item->examTitle,
                        'classNm'          => $item->classNm,
                        'screenshot_count' => 0,
                    );
                }
                $examMap[$item->examID]->screenshot_count++;
            }

            // Apply active filters
            if (!empty($filters['userID']) && (string)$item->userID !== (string)$filters['userID']) {
                continue;
            }
            if (!empty($filters['classID']) && (string)$item->classID !== (string)$filters['classID']) {
                continue;
            }
            if (!empty($filters['examID']) && (string)$item->examID !== (string)$filters['examID']) {
                continue;
            }
            if (!empty($filters['stage']) && (string)$item->stage !== (string)$filters['stage']) {
                continue;
            }
            if (!empty($filters['responseID']) && (string)$item->responseID !== (string)$filters['responseID']) {
                continue;
            }

            $screenshots[] = $item;

            if (!isset($sessionGroups[$item->responseID])) {
                $sessionGroups[$item->responseID] = (object)array(
                    'responseID'    => $item->responseID,
                    'userID'        => $item->userID,
                    'username'      => $item->username,
                    'employee_name' => $item->employee_name,
                    'examID'        => $item->examID,
                    'examTitle'     => $item->examTitle,
                    'classID'       => $item->classID,
                    'classNm'       => $item->classNm,
                    'responseDt'    => $item->responseDt,
                    'awal'          => null,
                    'tengah'        => null,
                    'items'         => array(),
                );
            }
            $sessionGroups[$item->responseID]->items[] = $item;
            if ($item->stage === 'awal') {
                $sessionGroups[$item->responseID]->awal = $item;
            } elseif ($item->stage === 'tengah') {
                $sessionGroups[$item->responseID]->tengah = $item;
            }

            // Aggregate per-room summary (respects active filters)
            $roomKey = ($item->classID !== '') ? $item->classID : '0';
            if (!isset($roomGroups[$roomKey])) {
                $roomGroups[$roomKey] = (object)array(
                    'classID'           => $item->classID,
                    'classNm'           => $item->classNm,
                    'user_ids'          => array(),
                    'session_ids'       => array(),
                    'total_users'       => 0,
                    'total_sessions'    => 0,
                    'total_screenshots' => 0,
                    'awal_count'        => 0,
                    'tengah_count'      => 0,
                    'last_timestamp'    => 0,
                );
            }
            $rg = $roomGroups[$roomKey];
            $rg->user_ids[$item->userID] = true;
            $rg->session_ids[$item->responseID] = true;
            $rg->total_users = count($rg->user_ids);
            $rg->total_sessions = count($rg->session_ids);
            $rg->total_screenshots++;
            if ($item->stage === 'awal') {
                $rg->awal_count++;
            } elseif ($item->stage === 'tengah') {
                $rg->tengah_count++;
            }
            if ($item->timestamp > $rg->last_timestamp) {
                $rg->last_timestamp = $item->timestamp;
            }
        }

        usort($screenshots, function ($a, $b) {
            return $b->timestamp <=> $a->timestamp;
        });

        krsort($sessionGroups);

        $roomGroupList = array_values($roomGroups);
        usort($roomGroupList, function ($a, $b) {
            if ($a->last_timestamp !== $b->last_timestamp) {
                return $b->last_timestamp <=> $a->last_timestamp;
            }
            return strcasecmp($a->classNm, $b->classNm);
        });

        $pesertaList = array_values($pesertaMap);
        usort($pesertaList, function ($a, $b) {
            return strcasecmp($a->employee_name, $b->employee_name);
        });

        $classroomList = array_values($classMap);
        foreach ($classroomList as $cl) {
            $cl->user_count = count($cl->user_ids);
        }
        usort($classroomList, function ($a, $b) {
            if ($a->screenshot_count !== $b->screenshot_count) {
                return $b->screenshot_count <=> $a->screenshot_count;
            }
            return strcasecmp($a->classNm, $b->classNm);
        });

        $examList = array_values($examMap);
        usort($examList, function ($a, $b) {
            return strcasecmp($a->examTitle, $b->examTitle);
        });

        // Resolve selected class name (even when 0 screenshots matched current sub-filters)
        $selectedClassName = '';
        if (!empty($filters['classID'])) {
            if (isset($classMap[$filters['classID']])) {
                $selectedClassName = $classMap[$filters['classID']]->classNm;
            } else {
                $clRow = $this->db->select('classNm')
                    ->from('classroom')
                    ->where('classID', (int)$filters['classID'])
                    ->limit(1)
                    ->get()
                    ->row();
                if ($clRow && !empty($clRow->classNm)) {
                    $selectedClassName = (string)$clRow->classNm;
                }
            }
        }

        return array(
            'screenshots'         => $screenshots,
            'session_groups'      => array_values($sessionGroups),
            'room_groups'         => $roomGroupList,
            'peserta_list'        => $pesertaList,
            'classrooms'          => $classroomList,
            'exams'               => $examList,
            'selected_class_name' => $selectedClassName,
        );
    }

    public function index()
    {
        $this->require_admin(false);

        $loggedUserID = (string)$this->session->userdata("userID");
        $ctx = $this->collect_filters();
        $filters = $ctx['filters'];
        $dataset = $this->load_screenshot_dataset($filters);

        $requestedView = trim((string)$this->input->get('view'));
        if (!in_array($requestedView, array('gallery', 'rooms', 'table'), true)) {
            $requestedView = 'gallery';
        }

        $data = array(
            'is_admin'            => true,
            'logged_user_id'      => $loggedUserID,
            'filters'             => $filters,
            'export_query'        => $ctx['export_query'],
            'requested_view'      => $requestedView,
            'selected_class_name' => $dataset['selected_class_name'],
            'screenshots'         => $dataset['screenshots'],
            'session_groups'      => $dataset['session_groups'],
            'room_groups'         => $dataset['room_groups'],
            'peserta_list'        => $dataset['peserta_list'],
            'classrooms'          => $dataset['classrooms'],
            'exams'               => $dataset['exams'],
        );

        $this->load->view("Screenshot_view", $data);
    }

    /**
     * Download exam screenshots as a ZIP archive grouped into folders per user
     * (and per room -> per user when downloading across multiple rooms).
     *
     * IMPORTANT (DO NOT OVERWRITE - see .agents/skills/ara-proctoring-zip-export/SKILL.md):
     * Strictly Admin-only. Supports classID (per room), userID, examID, stage, and responseID filters,
     * with automatic ZipArchive + pure-PHP CI_Zip fallback via Ara_zip_builder.
     *
     * URL: Screenshot/download_zip?[classID=...&userID=...&examID=...&stage=...&responseID=...]
     */
    public function download_zip()
    {
        $this->require_admin(true);
        $this->load->library('ara_zip_builder');

        $ctx = $this->collect_filters();
        $filters = $ctx['filters'];
        $dataset = $this->load_screenshot_dataset($filters);
        $items = $dataset['screenshots'];

        // Sort deterministically by Room -> User -> Exam -> Timestamp for tidy ZIP ordering
        usort($items, function ($a, $b) {
            $cmpRoom = strcasecmp((string)$a->classNm, (string)$b->classNm);
            if ($cmpRoom !== 0) return $cmpRoom;
            $cmpUser = strcasecmp((string)$a->employee_name, (string)$b->employee_name);
            if ($cmpUser !== 0) return $cmpUser;
            $cmpUid = strcmp((string)$a->userID, (string)$b->userID);
            if ($cmpUid !== 0) return $cmpUid;
            return $a->timestamp <=> $b->timestamp;
        });

        $hasClassFilter    = ($filters['classID'] !== '');
        $hasUserFilter     = ($filters['userID'] !== '');
        $hasResponseFilter = ($filters['responseID'] !== '');

        // When downloading all rooms (no classID, no userID, no responseID), nest as {RoomFolder}/{UserFolder}/...
        // When downloading a specific room (classID set), place {UserFolder}/... directly at ZIP root!
        $includeRoomFolder = (!$hasClassFilter && !$hasUserFilter && !$hasResponseFilter);

        // Detect room-name collisions across distinct classIDs
        $roomNameIds = array();
        foreach ($items as $it) {
            $normRoom = strtolower($this->ara_zip_builder->sanitize_segment($it->classNm, 'Tanpa_Room', 65));
            $roomNameIds[$normRoom][$it->classID] = true;
        }

        // Build archive download filename
        $tsSuffix = date('Ymd_His');
        if ($hasResponseFilter) {
            $firstUser = !empty($items) ? $items[0]->username : 'sesi';
            $zipBase = 'Screenshot_Sesi_' . $filters['responseID'] . '_' . $this->ara_zip_builder->sanitize_token($firstUser, 'user', 30) . '_' . $tsSuffix;
        } elseif ($hasClassFilter && !$hasUserFilter) {
            $roomLabel = $dataset['selected_class_name'] !== ''
                ? $dataset['selected_class_name']
                : (!empty($items) ? $items[0]->classNm : ('Room_' . $filters['classID']));
            $zipBase = 'Screenshot_Room_' . $this->ara_zip_builder->sanitize_token($roomLabel, 'Room_' . $filters['classID'], 45) . '_' . $tsSuffix;
        } elseif ($hasUserFilter) {
            $uLabel = !empty($items) ? $items[0]->username : $filters['userID'];
            $zipBase = 'Screenshot_User_' . $this->ara_zip_builder->sanitize_token($uLabel, 'User_' . $filters['userID'], 40) . '_' . $tsSuffix;
        } else {
            $zipBase = 'Screenshot_Semua_Room_' . $tsSuffix;
        }

        // Build UTF-8 CSV manifest + disk file list
        $csvFp = fopen('php://temp', 'r+');
        fwrite($csvFp, "\xEF\xBB\xBF");
        fputcsv($csvFp, array(
            'No',
            'Assessment Room',
            'User ID',
            'Username',
            'Nama Peserta',
            'Nama Exam',
            'Sesi (Response ID)',
            'Tahap Screenshot',
            'Waktu Pengambilan',
            'Nama File Asli',
            'Path File di ZIP',
        ));

        $diskFiles = array();
        $usedEntries = array();
        $allowedRoot = realpath(FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'screenshot');
        $no = 0;

        foreach ($items as $it) {
            $no++;
            $diskPath = $it->disk_path;
            $realDisk = realpath($diskPath);
            if ($allowedRoot === false || $realDisk === false || strpos($realDisk, $allowedRoot) !== 0) {
                continue;
            }
            if (!is_file($realDisk) || !is_readable($realDisk)) {
                continue;
            }

            $userFolder = $this->ara_zip_builder->build_user_folder($it->employee_name, $it->username, $it->userID);
            if ($includeRoomFolder) {
                $normRoom = strtolower($this->ara_zip_builder->sanitize_segment($it->classNm, 'Tanpa_Room', 65));
                $disambig = isset($roomNameIds[$normRoom]) && count($roomNameIds[$normRoom]) > 1;
                $roomFolder = $this->ara_zip_builder->build_room_folder($it->classNm, $it->classID, $disambig);
                $folderPrefix = $roomFolder . '/' . $userFolder;
            } else {
                $folderPrefix = $userFolder;
            }

            $safeExam = $this->ara_zip_builder->sanitize_token($it->examTitle, 'Exam', 35);
            $safeStage = $this->ara_zip_builder->sanitize_token($it->stage, 'ss', 15);
            $tsStr = date('Ymd_His', (int)$it->timestamp);
            $baseFileName = sprintf('%s_%s_%s_sesi%d', $safeExam, $safeStage, $tsStr, (int)$it->responseID);
            $entryPath = $folderPrefix . '/' . $baseFileName . '.png';

            $dupCounter = 2;
            while (isset($usedEntries[strtolower($entryPath)])) {
                $entryPath = $folderPrefix . '/' . $baseFileName . '_' . $dupCounter . '.png';
                $dupCounter++;
            }
            $usedEntries[strtolower($entryPath)] = true;

            $diskFiles[] = array(
                'disk'  => $realDisk,
                'entry' => $entryPath,
            );

            fputcsv($csvFp, array(
                $no,
                $it->classNm,
                $it->userID,
                $it->username,
                $it->employee_name,
                $it->examTitle,
                $it->responseID,
                $it->stage_label,
                $it->created_at,
                $it->file_name,
                $entryPath,
            ));
        }

        rewind($csvFp);
        $csvContent = stream_get_contents($csvFp);
        fclose($csvFp);

        $stringEntries = array(
            'Rekap_Screenshot.csv' => $csvContent,
        );

        if (empty($diskFiles)) {
            $stringEntries['INFO_SCREENSHOT.txt'] = "Rekap Screenshot Ujian ARA Online Assessment\r\n" .
                "Waktu Unduh: " . date('d M Y H:i:s') . " WIB\r\n" .
                "Total File Screenshot: 0\r\n" .
                "Catatan: Tidak ditemukan file screenshot untuk filter yang dipilih.\r\n";
        }

        $this->ara_zip_builder->stream_zip(
            $zipBase,
            $diskFiles,
            $stringEntries,
            FCPATH . 'uploads/screenshot/tmp'
        );
    }

    /**
     * Secure Admin-only image streaming from uploads/screenshot/
     */
    public function image()
    {
        $this->require_admin(true);

        $file = basename((string)$this->input->get('file'));
        $isDownload = ((string)$this->input->get('dl') === '1');

        if (!preg_match('/^screenshot_\d+_(?:(?:awal|tengah)_)?\d+\.png$/i', $file)) {
            http_response_code(404);
            exit('Not Found');
        }

        $path = FCPATH . 'uploads/screenshot/' . $file;
        if (!is_file($path)) {
            http_response_code(404);
            exit('Not Found');
        }

        header('Content-Type: image/png');
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: private, max-age=3600');
        if ($isDownload) {
            header('Content-Disposition: attachment; filename="' . $file . '"');
        } else {
            header('Content-Disposition: inline; filename="' . $file . '"');
        }
        readfile($path);
        exit;
    }

    public function delete()
    {
        $this->require_admin(false);

        $file = basename((string)$this->input->get('file'));
        if (preg_match('/^screenshot_\d+_(?:(?:awal|tengah)_)?\d+\.png$/i', $file)) {
            $path = FCPATH . 'uploads/screenshot/' . $file;
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('Screenshot');
        redirect($ref);
    }
}
