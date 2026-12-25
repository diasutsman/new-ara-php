<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Question_type extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");

		
	}

	public function index(){
		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}

		$this->load->model("Question_type_model");
		if ($this->input->post("action")==null) {
			$req = "";	
		}
		else{
			$req = $this->input->post("action");
		}
		$data = array();
		$data["temp"] = $req;
		$data['view_type'] = $this->Question_type_model->get_all_type();

		$this->load->view("Question_type_view",$data);
	}

	public function add_type_view(){
		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
		
		$this->load->model("Question_type_model");

		$data=array();

		$this->load->view("Add_question_type_view",$data);
	}

	public function add_type(){
		$this->load->model("Question_type_model");

		$msg="";
		$typeNm = $this->input->post("typeNm");
		$description = $this->input->post("description");
		$active = $this->input->post("active");

		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		$data = array(
			'typeNm' => $typeNm,
			'description' => $description,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $userID
		);

		$this->Question_type_model->add($data);
		redirect(site_url("Question_type"));

	}

	public function update(){
		$this->load->model("Question_type_model");
		$data = array();

		$req = $this->input->get("questionTypeID");
		$data["req"] = $req;
		$data["viewProduct"] = $this->Question_type_model->get_type_by_id($req);

		$this->load->view("Add_question_type_view",$data);
	}

	public function update_type(){
		$this->load->model("Question_type_model");
		$questionTypeID = $this->input->post("questionTypeID");
		$typeNm = $this->input->post("typeNm");
		$description = $this->input->post("description");
		$active = $this->input->post("active");
		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		// Save old PKS
		$type = $this->Question_type_model->get_one_type_by_id($questionTypeID);
		$data = array(
			'typeNm' => $typeNm,
			'description' => $description,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $userID
		);
		$this->Question_type_model->update($questionTypeID,$data);
		redirect(site_url("Question_type"));
	}

	public function delete(){
		$this->load->model("Question_type_model");
		$questionTypeID = $this->input->get("questionTypeID");

		$this->Question_type_model->delete($questionTypeID);
		redirect(site_url("Question_type"));
	}

	public function view() {
		$this->load->model("Question_type_model");

		// Get Data
		$data['view_type'] = $this->Question_type_model->get_active_type();

		$this->load->view("Question_type_view",$data);
	}

}