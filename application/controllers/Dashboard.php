<?php
require_once 'Custom_CI_Controller.php';

class Dashboard extends Custom_CI_Controller{

	function __construct() {
         parent::__construct();
    }

    public function logout(){
		$this->session->unset_userdata("username");
		redirect(site_url("Login"));
    }

    public function index() {
        $classID = $this->input->get("class");
        if ($classID == null) {
            redirect(site_url("home"));
            return;
        }

        $this->load->model("Classroom_model");
        $this->load->model("Exam_model");
        $this->load->model("Response_model");

        $data = array();
        $data['classroom'] = $this->Classroom_model->get_classroom_by_id($classID);
        $data['users'] = $this->Classroom_model->get_enrolled_users($classID);
        $data['exams'] = $this->Exam_model->get_all_classroom_exam_by_class($classID, 0);
        $data['responses'] = $this->Response_model->get_mapped_response($classID);

        $this->load->view("Dashboard_view", $data);
    }
}
