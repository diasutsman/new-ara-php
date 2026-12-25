<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Violation_model extends CI_Model
{
    private $table = 'assessment_violation_log';
    private static $tableChecked = false;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->ensure_table_exists();
    }

    public function ensure_table_exists()
    {
        if (self::$tableChecked) {
            return;
        }
        self::$tableChecked = true;

        $sql = "CREATE TABLE IF NOT EXISTS `{$this->table}` (
            `violationID` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `userID` VARCHAR(30) NOT NULL,
            `username` VARCHAR(100) DEFAULT NULL,
            `employee_name` VARCHAR(150) DEFAULT NULL,
            `classID` INT DEFAULT NULL,
            `classNm` VARCHAR(200) DEFAULT NULL,
            `examID` INT DEFAULT NULL,
            `examTitle` VARCHAR(255) DEFAULT NULL,
            `responseID` INT DEFAULT NULL,
            `violation_type` VARCHAR(60) NOT NULL,
            `violation_label` VARCHAR(150) NOT NULL,
            `description` TEXT DEFAULT NULL,
            `snapshot_image` VARCHAR(255) DEFAULT NULL,
            `source` VARCHAR(30) NOT NULL DEFAULT 'web',
            `platform` VARCHAR(120) DEFAULT NULL,
            `ip_address` VARCHAR(45) DEFAULT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`violationID`),
            KEY `idx_user` (`userID`),
            KEY `idx_class` (`classID`),
            KEY `idx_exam` (`examID`),
            KEY `idx_type` (`violation_type`),
            KEY `idx_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        $this->db->query($sql);

        // Auto-migrate column if table already exists from older version
        if ($this->db->table_exists($this->table)) {
            $fields = $this->db->list_fields($this->table);
            if (!in_array('snapshot_image', $fields)) {
                $this->db->query("ALTER TABLE `{$this->table}` ADD COLUMN `snapshot_image` VARCHAR(255) NULL AFTER `description`");
            }
        }
    }

    public static function get_default_label($type)
    {
        $map = array(
            'face_missing'             => 'Keluar Kamera / Wajah Tidak Terdeteksi',
            'multiple_faces'           => 'Terdeteksi Lebih Dari 1 Wajah di Kamera',
            'camera_disconnected'      => 'Kamera Terputus / Dimatikan',
            'camera_permission_denied' => 'Izin Kamera Ditolak / Tidak Tersedia',
            'tab_switch'               => 'Pindah Tab / Minimize Browser',
            'multiple_tab'             => 'Membuka Tab Browser Ganda',
            'app_exit'                 => 'Keluar / Minimize Aplikasi ARA',
            'unauthorized_app'         => 'Membuka Aplikasi Terlarang (ARA Desktop)',
            'split_screen'             => 'Mode Split-Screen / Multi-Window',
            'screenshot'               => 'Tangkapan Layar (Screenshot)',
            'screen_capture'           => 'Perekaman Layar / Screen Mirroring',
        );
        return isset($map[$type]) ? $map[$type] : ucfirst(str_replace('_', ' ', $type));
    }

    /**
     * Record a violation with server-side cooldown deduplication.
     */
    public function add_violation($data, $cooldown_seconds = 10)
    {
        $userID = isset($data['userID']) ? trim((string)$data['userID']) : '';
        if ($userID === '') {
            return array('inserted' => false, 'reason' => 'missing_user');
        }

        $violation_type = isset($data['violation_type']) && $data['violation_type'] !== ''
            ? trim((string)$data['violation_type'])
            : 'unknown';

        $examID = isset($data['examID']) && (int)$data['examID'] > 0 ? (int)$data['examID'] : null;
        $classID = isset($data['classID']) && (int)$data['classID'] > 0 ? (int)$data['classID'] : null;
        $responseID = isset($data['responseID']) && (int)$data['responseID'] > 0 ? (int)$data['responseID'] : null;

        // Server-side anti-spam cooldown check
        if ($cooldown_seconds > 0) {
            $cutoff = date('Y-m-d H:i:s', time() - (int)$cooldown_seconds);
            $this->db->select('violationID')
                ->from($this->table)
                ->where('userID', $userID)
                ->where('violation_type', $violation_type)
                ->where('created_at >=', $cutoff);
            if ($examID !== null) {
                $this->db->where('examID', $examID);
            }
            $recent = $this->db->order_by('violationID', 'DESC')->limit(1)->get()->row();
            if ($recent) {
                $total = $this->count_user_violations($userID, $examID);
                return array(
                    'inserted'    => false,
                    'throttled'   => true,
                    'violationID' => (int)$recent->violationID,
                    'total_count' => $total,
                );
            }
        }

        // Enrich user info from user_web if missing
        $username = isset($data['username']) ? $data['username'] : null;
        $employee_name = isset($data['employee_name']) ? $data['employee_name'] : null;

        if (empty($username) || empty($employee_name) || $classID === null) {
            $u = $this->db->select('username, employee_name, classID')
                ->from('user_web')
                ->where('userID', $userID)
                ->limit(1)
                ->get()
                ->row();
            if ($u) {
                if (empty($username)) $username = $u->username;
                if (empty($employee_name)) $employee_name = $u->employee_name;
                if ($classID === null && !empty($u->classID)) $classID = (int)$u->classID;
            }
        }

        // Enrich exam info if missing
        $examTitle = isset($data['examTitle']) ? $data['examTitle'] : null;
        if ($examID !== null && (empty($examTitle) || $classID === null)) {
            $ex = $this->db->select('examTitle, classID')
                ->from('classroom_exam')
                ->where('examID', $examID)
                ->limit(1)
                ->get()
                ->row();
            if ($ex) {
                if (empty($examTitle)) $examTitle = $ex->examTitle;
                if ($classID === null && !empty($ex->classID)) $classID = (int)$ex->classID;
            }
        }

        // Enrich classroom name if missing
        $classNm = isset($data['classNm']) ? $data['classNm'] : null;
        if ($classID !== null && empty($classNm)) {
            $cl = $this->db->select('classNm')
                ->from('classroom')
                ->where('classID', $classID)
                ->limit(1)
                ->get()
                ->row();
            if ($cl) {
                $classNm = $cl->classNm;
            }
        }

        $violation_label = !empty($data['violation_label'])
            ? $data['violation_label']
            : self::get_default_label($violation_type);

        $row = array(
            'userID'          => $userID,
            'username'        => $username,
            'employee_name'   => $employee_name,
            'classID'         => $classID,
            'classNm'         => $classNm,
            'examID'          => $examID,
            'examTitle'       => $examTitle,
            'responseID'      => $responseID,
            'violation_type'  => $violation_type,
            'violation_label' => $violation_label,
            'description'     => isset($data['description']) ? $data['description'] : null,
            'snapshot_image'  => !empty($data['snapshot_image']) ? $data['snapshot_image'] : null,
            'source'          => !empty($data['source']) ? $data['source'] : 'web',
            'platform'        => isset($data['platform']) ? substr((string)$data['platform'], 0, 120) : null,
            'ip_address'      => isset($data['ip_address']) ? $data['ip_address'] : null,
            'created_at'      => date('Y-m-d H:i:s'),
        );

        $this->db->insert($this->table, $row);
        $insert_id = (int)$this->db->insert_id();
        $total = $this->count_user_violations($userID, $examID);

        return array(
            'inserted'    => true,
            'throttled'   => false,
            'violationID' => $insert_id,
            'total_count' => $total,
        );
    }

    public function count_user_violations($userID, $examID = null)
    {
        $this->db->from($this->table)->where('userID', $userID);
        if ($examID !== null && (int)$examID > 0) {
            $this->db->where('examID', (int)$examID);
        }
        return (int)$this->db->count_all_results();
    }

    public function get_violation_by_id($violationID)
    {
        $sql = "SELECT 
                    v.*,
                    COALESCE(NULLIF(v.employee_name, ''), u.employee_name) AS resolved_name,
                    COALESCE(NULLIF(v.username, ''), u.username) AS resolved_username,
                    COALESCE(NULLIF(v.classNm, ''), c.classNm) AS resolved_classNm,
                    COALESCE(NULLIF(v.examTitle, ''), e.examTitle) AS resolved_examTitle
                FROM `{$this->table}` v
                LEFT JOIN `user_web` u ON u.userID = v.userID
                LEFT JOIN `classroom_exam` e ON e.examID = v.examID
                LEFT JOIN `classroom` c ON c.classID = COALESCE(v.classID, e.classID, u.classID)
                WHERE v.violationID = ?
                LIMIT 1";
        return $this->db->query($sql, array((int)$violationID))->row();
    }

    public function get_violations_by_user($userID, $examID = null, $limit = 300)
    {
        $filters = array('userID' => $userID);
        if ($examID !== null && (int)$examID > 0) {
            $filters['examID'] = (int)$examID;
        }
        return $this->get_violations_filtered($filters, $limit);
    }

    /**
     * Build shared SQL WHERE conditions & bound parameters for both detail logs and user summaries.
     */
    private function build_filter_sql($filters = array())
    {
        $where = array('1=1');
        $params = array();

        if (!empty($filters['userID'])) {
            $where[] = 'v.userID = ?';
            $params[] = trim((string)$filters['userID']);
        }
        if (!empty($filters['classID']) && (int)$filters['classID'] > 0) {
            $where[] = 'COALESCE(v.classID, e.classID, u.classID) = ?';
            $params[] = (int)$filters['classID'];
        }
        if (!empty($filters['examID']) && (int)$filters['examID'] > 0) {
            $where[] = 'v.examID = ?';
            $params[] = (int)$filters['examID'];
        }
        if (!empty($filters['violation_type'])) {
            $where[] = 'v.violation_type = ?';
            $params[] = trim((string)$filters['violation_type']);
        }
        if (!empty($filters['source'])) {
            $where[] = 'v.source = ?';
            $params[] = trim((string)$filters['source']);
        }
        if (isset($filters['has_photo']) && $filters['has_photo'] !== '') {
            if ($filters['has_photo'] === '1' || $filters['has_photo'] === 'yes') {
                $where[] = "(v.snapshot_image IS NOT NULL AND v.snapshot_image <> '')";
            } elseif ($filters['has_photo'] === '0' || $filters['has_photo'] === 'no') {
                $where[] = "(v.snapshot_image IS NULL OR v.snapshot_image = '')";
            }
        }
        if (!empty($filters['date_from']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($filters['date_from']))) {
            $where[] = 'v.created_at >= ?';
            $params[] = trim($filters['date_from']) . ' 00:00:00';
        }
        if (!empty($filters['date_to']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($filters['date_to']))) {
            $where[] = 'v.created_at <= ?';
            $params[] = trim($filters['date_to']) . ' 23:59:59';
        }
        if (!empty($filters['search'])) {
            $like = '%' . trim((string)$filters['search']) . '%';
            $where[] = "(
                v.employee_name LIKE ?
                OR u.employee_name LIKE ?
                OR v.username LIKE ?
                OR u.username LIKE ?
                OR v.violation_label LIKE ?
                OR v.violation_type LIKE ?
                OR v.description LIKE ?
                OR v.examTitle LIKE ?
                OR e.examTitle LIKE ?
                OR v.classNm LIKE ?
                OR c.classNm LIKE ?
            )";
            for ($i = 0; $i < 11; $i++) {
                $params[] = $like;
            }
        }

        return array(
            'where_sql' => implode(' AND ', $where),
            'params'    => $params,
        );
    }

    public function get_violations_filtered($filters = array(), $limit = 500)
    {
        $built = $this->build_filter_sql($filters);
        $limitClause = ((int)$limit > 0) ? (' LIMIT ' . (int)$limit) : '';

        $sql = "SELECT 
                    v.*,
                    COALESCE(NULLIF(v.employee_name, ''), u.employee_name) AS resolved_name,
                    COALESCE(NULLIF(v.username, ''), u.username) AS resolved_username,
                    COALESCE(v.classID, e.classID, u.classID) AS resolved_classID,
                    COALESCE(NULLIF(v.classNm, ''), c.classNm) AS resolved_classNm,
                    COALESCE(NULLIF(v.examTitle, ''), e.examTitle) AS resolved_examTitle
                FROM `{$this->table}` v
                LEFT JOIN `user_web` u ON u.userID = v.userID
                LEFT JOIN `classroom_exam` e ON e.examID = v.examID
                LEFT JOIN `classroom` c ON c.classID = COALESCE(v.classID, e.classID, u.classID)
                WHERE {$built['where_sql']}
                ORDER BY v.created_at DESC, v.violationID DESC{$limitClause}";

        return $this->db->query($sql, $built['params'])->result();
    }

    /**
     * Get per-user violation summary for Admin overview (respects all active filters).
     */
    public function get_user_violation_summary($filters = array())
    {
        $built = $this->build_filter_sql($filters);

        $sql = "SELECT 
                    v.userID,
                    COALESCE(MAX(NULLIF(v.username, '')), MAX(u.username)) AS username,
                    COALESCE(MAX(NULLIF(v.employee_name, '')), MAX(u.employee_name)) AS employee_name,
                    COALESCE(MAX(v.classID), MAX(e.classID), MAX(u.classID)) AS classID,
                    COALESCE(MAX(NULLIF(v.classNm, '')), MAX(c.classNm)) AS classNm,
                    COUNT(v.violationID) AS total_violations,
                    SUM(CASE WHEN v.snapshot_image IS NOT NULL AND v.snapshot_image <> '' THEN 1 ELSE 0 END) AS photo_count,
                    SUM(CASE WHEN v.violation_type IN ('face_missing', 'multiple_faces', 'camera_disconnected', 'camera_permission_denied') THEN 1 ELSE 0 END) AS camera_violations,
                    SUM(CASE WHEN v.violation_type IN ('app_exit', 'unauthorized_app', 'split_screen', 'screenshot', 'screen_capture') THEN 1 ELSE 0 END) AS app_violations,
                    SUM(CASE WHEN v.violation_type IN ('tab_switch', 'multiple_tab') THEN 1 ELSE 0 END) AS browser_violations,
                    MAX(v.created_at) AS last_violation_at
                FROM `{$this->table}` v
                LEFT JOIN `user_web` u ON u.userID = v.userID
                LEFT JOIN `classroom_exam` e ON e.examID = v.examID
                LEFT JOIN `classroom` c ON c.classID = COALESCE(v.classID, e.classID, u.classID)
                WHERE {$built['where_sql']}
                GROUP BY v.userID
                ORDER BY last_violation_at DESC, total_violations DESC";

        return $this->db->query($sql, $built['params'])->result();
    }

    /**
     * Fast dropdown list of participants who have violation logs (plus optional selectedUserID even if 0 logs),
     * avoiding rendering 11,000+ zero-violation users into HTML <select>.
     */
    public function get_all_peserta_with_counts($classID = null, $selectedUserID = null)
    {
        $whereClass = '';
        $params = array();
        if (!empty($classID) && (int)$classID > 0) {
            $whereClass = ' WHERE COALESCE(v.classID, e.classID, u.classID) = ? ';
            $params[] = (int)$classID;
        }

        $sql = "SELECT 
                    v.userID,
                    COALESCE(MAX(NULLIF(v.username, '')), MAX(u.username)) AS username,
                    COALESCE(MAX(NULLIF(v.employee_name, '')), MAX(u.employee_name)) AS employee_name,
                    COALESCE(MAX(v.classID), MAX(e.classID), MAX(u.classID)) AS classID,
                    COALESCE(MAX(NULLIF(v.classNm, '')), MAX(c.classNm)) AS classNm,
                    COUNT(v.violationID) AS violation_count
                FROM `{$this->table}` v
                LEFT JOIN `user_web` u ON u.userID = v.userID
                LEFT JOIN `classroom_exam` e ON e.examID = v.examID
                LEFT JOIN `classroom` c ON c.classID = COALESCE(v.classID, e.classID, u.classID)
                {$whereClass}
                GROUP BY v.userID
                ORDER BY violation_count DESC, employee_name ASC";

        $rows = $this->db->query($sql, $params)->result();

        // Ensure explicitly selected userID (e.g. from User Account -> Manage -> Log Pelanggaran) is always present in options
        if (!empty($selectedUserID)) {
            $found = false;
            foreach ($rows as $r) {
                if ((string)$r->userID === (string)$selectedUserID) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $u = $this->db->select('u.userID, u.username, u.employee_name, u.classID, c.classNm')
                    ->from('user_web u')
                    ->join('classroom c', 'c.classID = u.classID', 'left')
                    ->where('u.userID', $selectedUserID)
                    ->limit(1)
                    ->get()
                    ->row();
                if ($u) {
                    $u->violation_count = 0;
                    array_unshift($rows, $u);
                }
            }
        }

        return $rows;
    }

    /**
     * Get classrooms for filter dropdown (active classrooms + any classrooms referenced in violation logs, with counts).
     */
    public function get_violation_classrooms()
    {
        $sql = "SELECT 
                    c.classID,
                    c.classNm,
                    COALESCE(vc.violation_count, 0) AS violation_count
                FROM `classroom` c
                LEFT JOIN (
                    SELECT 
                        COALESCE(v.classID, e.classID, u.classID) AS resolved_classID,
                        COUNT(v.violationID) AS violation_count
                    FROM `{$this->table}` v
                    LEFT JOIN `user_web` u ON u.userID = v.userID
                    LEFT JOIN `classroom_exam` e ON e.examID = v.examID
                    GROUP BY COALESCE(v.classID, e.classID, u.classID)
                ) vc ON vc.resolved_classID = c.classID
                WHERE c.active = 1 OR vc.violation_count > 0
                ORDER BY COALESCE(vc.violation_count, 0) DESC, c.classNm ASC";
        return $this->db->query($sql)->result();
    }

    /**
     * Get exams for filter dropdown (scoped to classID or userID when provided).
     */
    public function get_violation_exams($classID = null, $userID = null)
    {
        $where = array('v.examID IS NOT NULL', 'v.examID > 0');
        $params = array();

        if (!empty($classID) && (int)$classID > 0) {
            $where[] = 'COALESCE(v.classID, e.classID, u.classID) = ?';
            $params[] = (int)$classID;
        }
        if (!empty($userID)) {
            $where[] = 'v.userID = ?';
            $params[] = trim((string)$userID);
        }

        $whereSql = implode(' AND ', $where);
        $sql = "SELECT 
                    v.examID,
                    COALESCE(MAX(NULLIF(v.examTitle, '')), MAX(e.examTitle), CONCAT('Exam #', v.examID)) AS examTitle,
                    COALESCE(MAX(v.classID), MAX(e.classID), MAX(u.classID)) AS classID,
                    COALESCE(MAX(NULLIF(v.classNm, '')), MAX(c.classNm)) AS classNm,
                    COUNT(v.violationID) AS violation_count
                FROM `{$this->table}` v
                LEFT JOIN `user_web` u ON u.userID = v.userID
                LEFT JOIN `classroom_exam` e ON e.examID = v.examID
                LEFT JOIN `classroom` c ON c.classID = COALESCE(v.classID, e.classID, u.classID)
                WHERE {$whereSql}
                GROUP BY v.examID
                ORDER BY violation_count DESC, examTitle ASC";

        return $this->db->query($sql, $params)->result();
    }

    public function delete_violation($violationID)
    {
        $v = $this->db->select('snapshot_image')
            ->from($this->table)
            ->where('violationID', (int)$violationID)
            ->limit(1)
            ->get()
            ->row();

        if ($v && !empty($v->snapshot_image)) {
            $filePath = FCPATH . ltrim($v->snapshot_image, '/\\');
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        return $this->db->where('violationID', (int)$violationID)->delete($this->table);
    }

    public function clear_user_violations($userID, $examID = null)
    {
        $this->db->select('snapshot_image')->from($this->table)->where('userID', $userID);
        if ($examID !== null && (int)$examID > 0) {
            $this->db->where('examID', (int)$examID);
        }
        $logs = $this->db->get()->result();

        if (!empty($logs)) {
            foreach ($logs as $log) {
                if (!empty($log->snapshot_image)) {
                    $filePath = FCPATH . ltrim($log->snapshot_image, '/\\');
                    if (file_exists($filePath) && is_file($filePath)) {
                        @unlink($filePath);
                    }
                }
            }
        }

        $this->db->where('userID', $userID);
        if ($examID !== null && (int)$examID > 0) {
            $this->db->where('examID', (int)$examID);
        }
        return $this->db->delete($this->table);
    }
}
