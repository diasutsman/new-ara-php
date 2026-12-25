<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Request extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	function validate_date($x) {
		return ($x == "" || $x == null) ? null : date('Y-m-d',strtotime($x));
	}

	public function index(){
		$this->load->model("Request_model");
		// Get Parameter
		$stats = $this->input->get("stats");
		if (!isset($stats)) 
			$stats = "%";

		$userID = $this->session->userdata("userID");
		if ($this->session->userdata("position") == POSITION_PENGGUNA) {
			$data['view_certif'] = $this->Request_model->get_all_request($userID, $stats);
		} else {
			$data['view_certif'] = $this->Request_model->get_all_request_admin($stats);
		}
		$data['stats'] = $stats;

		$this->load->view("Request_view",$data);
	}

	public function View()
	{
		$this->load->model("Request_model");
		$data = array();

		$req = $this->input->get("d");
		$data["req"] = $req;
		$data["request"] = $this->Request_model->get_request_by_id($req);
		$this->load->view("Request_detail_view", $data);
	}

	public function add_request_view(){
		$this->load->model("Perso_model");

		// Get Data
		$userID = $this->session->userdata("userID");
		$data = array();
		$data["produsen"] = $this->Perso_model->get_all_request($userID,'A');

		$this->load->view("Add_view_request.php", $data);
	}

	public function edit_request_view(){
		$this->load->model("Request_model");
		$this->load->model("Perso_model");

		$req = $this->input->get("d");
		$userID = $this->session->userdata("userID");
		$data["req"] = $req;
		$data["produsen"] = $this->Perso_model->get_all_request($userID,'A');
		$data["request"] = $this->Request_model->get_request_by_id($req);

		$this->load->view("Add_view_request.php", $data);
	}

	public function save()
	{
		$this->load->model("Request_model");

		// Get Parameter
		$request_no = $this->input->post("request_no");
		$request_title = $this->input->post("request_title");
		$perso_requestID = $this->input->post("perso_requestID");
		$jml_mesin = $this->input->post("jml_mesin");
		$notes = $this->input->post("notes");		

		$data  = array( "request_no" => $request_no,
						"request_title" => $request_title,
						"perso_requestID" => $perso_requestID,
						"jml_mesin" => $jml_mesin,
						"stats" => "P",
						"ket" => $notes,
						"userID" => $this->session->userdata("userID"),
						"request_date" => date('Y-m-d H:i'));

		if(!empty($_FILES['fnFile']['name'])){
			// Jika gambar ada
			$config['upload_path'] = './uploads/request/';
			$config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
			$config['max_size'] = '4096';
			$config['file_name'] = $request_no."_".time();
			$config['overwrite']=true;						
			$this->load->library('upload', $config);	
			if ( ! $this->upload->do_upload('fnFile')){
				echo $this->upload->display_errors();
			}				
			// $this->upload->do_upload('fnFile');

			$file = $this->upload->data();
			$data["file_path"] = $file['file_name'];
		}

		$this->Request_model->add_request($data);
		redirect(site_url("Request"));
	}

	public function update() {
		$this->load->model("Request_model");

		$ID = $this->input->post("reqID");
		$request_no = $this->input->post("request_no");
		$request_title = $this->input->post("request_title");
		$perso_requestID = $this->input->post("perso_requestID");
		$jml_mesin = $this->input->post("jml_mesin");
		$notes = $this->input->post("notes");

		$dates = date("Y-m-d h:i:s");

		$data = array("request_no" => $request_no,
					"request_title" => $request_title,
					"perso_requestID" => $perso_requestID,
					"jml_mesin" => $jml_mesin,
					"userID" => $this->session->userdata("userID"),
					"ket" => $notes);

		if(!empty($_FILES['fnFile']['name'])){
			// Jika gambar ada
			$config['upload_path'] = './uploads/request/';
			$config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
			$config['file_name'] = $request_no."_".time();
			$config['max_size'] = '4096';
			$config['overwrite'] = true;						
			$this->load->library('upload', $config);					
			$this->upload->do_upload('fnFile');

			$file = $this->upload->data();
			$data["file_path"] = $file['file_name'];
		}

		$this->Request_model->update_request($ID,$data);
		redirect(site_url("Request"));
	}

	public function approve()
	{
		// Load Model
		$this->load->model("Request_model");
		$data = array();

		$req = $this->input->get("d");
		$sts = $this->input->get("sts");
		$reason = $this->input->get("reason");

		$data = array("stats" => $sts,
					  "reason" => $reason);
		
		if ($sts == 'A') {
			$data['token'] = $this->generate_random(10);
		}

		$this->Request_model->approve_request($req, $data);
		
		redirect(site_url("Request"));
	}

	public function delete()
	{
		// Initialize Variable
		$this->load->model("Request_model");

		// Get Parameter
		$requestID = $this->input->get("requestID");

		// Remove
		$this->Request_model->remove_request($requestID);
		redirect(base_url()."Request");
	}
}