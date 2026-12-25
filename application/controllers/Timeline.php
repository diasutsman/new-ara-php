<?php
require_once 'Custom_CI_Controller.php';

class Timeline extends Custom_CI_Controller{

	function __construct() { 
     parent::__construct();
   }

   public function index()
   {
      $this->load->model("Classroom_model");

      $userID = $this->session->userdata("userID");
      $data['view_certif'] = $this->Classroom_model->get_active_classroom($userID);

      $this->load->view("Timelist_view", $data);
  }

   public function view()
   {
      $this->load->model("Classroom_model");
      $this->load->model("Response_model");
      $this->load->model("User_model");
      $this->load->helper("my_time_helper");

      // Get Parameter
      $classID = $this->input->get("d");

      // Get All Active Classroom
      $classrooms = $this->Classroom_model->get_all_active_classroom2_by_id($classID);
      $data['classrooms'] = $classrooms;
      $data['view_user'] = $this->User_model->get_all_peserta_enroll($classID);
      $data['response'] = $this->Response_model->get_mapped_response($classID);

      $this->load->view("Timeline_view", $data);
  }

  public function update_time()
  {
      $this->load->model("Classroom_model");
      $this->load->model("Response_model");
      $this->load->model("User_model");
      $this->load->helper("my_time_helper");

      // Get Parameter
      $classID = $this->input->get("d");

      // Get All Active Classroom
      $classrooms = $this->Classroom_model->get_all_active_classroom2_by_id($classID);
      $data['classrooms'] = $classrooms;
      $data['view_user'] = $this->User_model->get_all_peserta_enroll($classID);
      $data['response'] = $this->Response_model->get_mapped_response($classID);

      $this->load->view("includes/ajax/time_board", $data);
  }

  public function disabled_timer()
  {
      $this->load->model("Response_model");

      // Get Parameter
      $userID = $this->input->get("user");
      $examID = $this->input->get("exam");
      $val = $this->input->get("val");

      // Disabled Timer
      $data = array("timerDisabled" => $val);
      $this->Response_model->disabled_timer_response($userID, $examID, $data);

      echo 0;
  }
}