<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Log extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	public function index(){
		$this->load->model("Activate_model");
		// Get Parameter
		// $stats = $this->input->get("stats");
		// if (!isset($stats)) 
		// 	$stats = "%";

		$userID = $this->session->userdata("userID");
		if ($this->session->userdata("position") == POSITION_PENGGUNA) {
			$data['view_certif'] = $this->Activate_model->get_activate_log($userID);
		} else if ($this->session->userdata("position") == POSITION_ADMIN) {
			$data['view_certif'] = $this->Activate_model->get_activate_log_admin();
		} else if ($this->session->userdata("position") == POSITION_PRODUSEN) {
			$data['view_certif'] = $this->Activate_model->get_activate_log_produsen($userID);
		} 
		// $data['stats'] = $stats;

		$this->load->view("Log_view",$data);
	}
}