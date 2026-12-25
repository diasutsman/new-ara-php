<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_download extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();

        if (!$this->session->userdata('userID')) {
            redirect('login');
        }
    }

    public function index()
    {
        $data['classrooms'] = $this->db
            ->select('classID, classNm')
            ->from('classroom')
            ->where('active', 1)
            ->order_by('classNm', 'ASC')
            ->get()
            ->result();

        $this->load->view('report_download_view', $data);
    }

    public function get_regular_response()
    {
        $classID = $this->input->post('classID');

        $result = $this->db->query("
            SELECT 
                r.responseID,
                r.examID,
                r.userID,
                r.responseDt,
                r.reportPath,
                u.employee_name,
                e.examTitle
            FROM classroom_exam_response r
            INNER JOIN classroom_exam e 
                ON r.examID = e.examID
            INNER JOIN user_web u 
                ON r.userID = u.userID
            WHERE e.classID = ?
              AND u.classID = ?
              AND COALESCE(e.exportable, 0) = 1
              AND COALESCE(r.autosave,0) = 0
            ORDER BY u.employee_name ASC, e.examSeq ASC, e.examTitle ASC
        ", [$classID, $classID])->result();

        echo json_encode($result);
    }

    public function get_user_list()
    {
        $classID = $this->input->post('classID');

        $result = $this->db
            ->select('userID, employee_name')
            ->from('user_web')
            ->where('classID', $classID)
            ->where('Position', 'Peserta')
            ->order_by('employee_name', 'ASC')
            ->get()
            ->result();

        echo json_encode($result);
    }
}