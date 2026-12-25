<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Rule extends Custom_CI_Controller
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

		$this->load->model("Rule_model");
		if ($this->input->post("action")==null) {
			$req = "";	
		}
		else{
			$req = $this->input->post("action");
		}
		$data = array();
		$data["temp"] = $req;
		$data['view_type'] = $this->Rule_model->get_all_type();

		$this->load->view("Rule_view",$data);
	}

	public function add_type_view(){
		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
		
		$this->load->model("Rule_model");

		$data=array();

		$this->load->view("Add_rule_view",$data);
	}

	public function add_type(){
		$this->load->model("Rule_model");

		$msg="";
		$ruleNm = $this->input->post("ruleNm");
		$description = $this->input->post("description");
		$active = $this->input->post("active");

		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		$data = array(
			'ruleNm' => $ruleNm,
			'description' => $description,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $userID
		);

		if(!empty($_FILES['fileAttachment']['name'])){
			// Jika gambar ada
			$exts = explode(".", $_FILES['fileAttachment']['name']);
			$config['upload_path'] = './uploads/rule/';
			$config['allowed_types'] = '*';
			$config['max_size'] = '4096';
			$config['overwrite']=true;	
			$config['file_name'] = md5(time().uniqid()).".".$exts[1];	

			$this->load->library('upload', $config);					
			$this->upload->do_upload('fileAttachment');

			$file = $this->upload->data();
			$data["rulePath"] = $config['file_name'];		
		}

		$this->Rule_model->add($data);
		redirect(site_url("Rule"));

	}

	public function update(){
		$this->load->model("Rule_model");
		$data = array();

		$req = $this->input->get("ruleID");
		$data["req"] = $req;
		$data["viewProduct"] = $this->Rule_model->get_type_by_id($req);

		$this->load->view("Add_rule_view",$data);
	}

	public function update_type(){
		$this->load->model("Rule_model");
		$ruleID = $this->input->post("ruleID");
		$ruleNm = $this->input->post("ruleNm");
		$description = $this->input->post("description");
		$active = $this->input->post("active");
		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		// Save old PKS
		$data = array(
			'ruleNm' => $ruleNm,
			'description' => $description,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $userID
		);

		if(!empty($_FILES['fileAttachment']['name'])){
			// Jika gambar ada
			$exts = explode(".", $_FILES['fileAttachment']['name']);
			$config['upload_path'] = './uploads/rule/';
			$config['allowed_types'] = '*';
			$config['max_size'] = '4096';
			$config['overwrite']=true;	
			$config['file_name'] = md5(time().uniqid()).".".$exts[1];	

			$this->load->library('upload', $config);					
			$this->upload->do_upload('fileAttachment');

			$file = $this->upload->data();
			$data["rulePath"] = $config['file_name'];		
		}

		$this->Rule_model->update($ruleID,$data);
		redirect(site_url("Rule"));
	}

	public function delete(){
		$this->load->model("Rule_model");
		$ruleID = $this->input->get("ruleID");

		$this->Rule_model->delete($ruleID);
		redirect(site_url("Rule"));
	}

}