<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Contract extends Custom_CI_Controller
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

		$this->load->model("Contract_model");
		if ($this->input->post("action")==null) {
			$req = "";	
		}
		else{
			$req = $this->input->post("action");
		}
		$data = array();
		$data["temp"] = $req;
		$data['view_type'] = $this->Contract_model->get_all_type();

		$this->load->view("Contract_view",$data);
	}

	public function add_type_view(){
		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
		
		$this->load->model("Contract_model");
		$this->load->model("Classroom_model");

		$data=array();
		$data['class'] = $this->Classroom_model->get_all_active_classroom();

		$this->load->view("Add_contract_view",$data);
	}

	public function add_type(){
		$this->load->model("Contract_model");

		$msg="";
		$contract_no = $this->input->post("contract_no");
		$startDt = $this->input->post("startDt");
		$endDt = $this->input->post("endDt");
		$nama_organisasi = $this->input->post("nama_organisasi");
		$classID = $this->input->post("classID");
		$job_desc = $this->input->post("job_desc");
		$active = $this->input->post("active");

		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		$data = array(
			'contract_no' => $contract_no,
			'startDt' => $startDt,
			'endDt' => $endDt,
			'nama_organisasi' => $nama_organisasi,
			'classID' => $classID,
			'job_desc' => $job_desc,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $userID
		);

		$this->Contract_model->add($data);
		redirect(site_url("Contract"));
	}

	public function update(){
		$this->load->model("Contract_model");
		$this->load->model("Classroom_model");
		$data = array();

		$req = $this->input->get("contractID");
		$data["req"] = $req;
		$data['class'] = $this->Classroom_model->get_all_active_classroom();
		$data["viewProduct"] = $this->Contract_model->get_one_type_by_id($req);

		$this->load->view("Add_contract_view",$data);
	}

	public function update_type(){

		$this->load->model("Contract_model");
		$contractID = $this->input->post("contractID");
		$contract_no = $this->input->post("contract_no");
		$startDt = $this->input->post("startDt");
		$endDt = $this->input->post("endDt");
		$nama_organisasi = $this->input->post("nama_organisasi");
		$classID = $this->input->post("classID");
		$job_desc = $this->input->post("job_desc");
		$active = $this->input->post("active");

		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");
		
		// Save old PKS
		$data = array(
			'contract_no' => $contract_no,
			'startDt' => $startDt,
			'endDt' => $endDt,
			'nama_organisasi' => $nama_organisasi,
			'classID' => $classID,
			'job_desc' => $job_desc,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $userID
		);
		$this->Contract_model->update($contractID,$data);
		redirect(site_url("Contract"));
	}

	public function delete(){
		$this->load->model("Contract_model");
		$contractID = $this->input->get("contractID");

		$this->Contract_model->delete($contractID);
		redirect(site_url("Contract"));
	}

}