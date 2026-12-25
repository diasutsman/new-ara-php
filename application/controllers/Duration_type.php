<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Duration_type extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");

		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
	}

	public function index(){
		$this->load->model("Duration_type_model");
		if ($this->input->post("action")==null) {
			$req = "";	
		}
		else{
			$req = $this->input->post("action");
		}
		$data = array();
		$data["temp"] = $req;
		$data['view_type'] = $this->Duration_type_model->get_all_type();

		$this->load->view("Duration_type_view",$data);
	}

	public function add_type_view(){
		$this->load->model("Duration_type_model");

		$data=array();

		$this->load->view("Add_duration_type",$data);
	}

	public function add_type(){
		$this->load->model("Duration_type_model");

		$msg="";
		$durationNm = $this->input->post("durationNm");
		$toSeconds = $this->input->post("toSeconds");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'durationNm' => $durationNm,
			'toSeconds' => $toSeconds,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Duration_type_model->add($data);
		redirect(site_url("Duration_type"));

	}

	public function update(){
		$this->load->model("Duration_type_model");
		$data = array();

		$req = $this->input->get("typeCode");
		$data["req"] = $req;
		$data["viewProduct"] = $this->Duration_type_model->get_type_by_id($req);

		$this->load->view("Add_duration_type",$data);
	}

	public function update_type(){
		$this->load->model("Duration_type_model");
		$durationTypeID = $this->input->post("durationTypeID");
		$durationNm = $this->input->post("durationNm");
		$toSeconds = $this->input->post("toSeconds");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'durationNm' => $durationNm,
			'toSeconds' => $toSeconds,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Duration_type_model->update($durationTypeID,$data);
		redirect(site_url("Duration_type"));
	}

	public function delete(){
		$this->load->model("Duration_type_model");
		$typeCode = $this->input->get("typeCode");

		$this->Duration_type_model->delete($typeCode);
		redirect(site_url("Duration_type"));
	}


}