<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Tls extends Custom_CI_Controller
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
		$this->load->model("Tls_model");

		$data = array();
		$data['view_type'] = $this->Tls_model->get_all_type();

		$this->load->view("Tls_view",$data);
	}

	public function add_tls_view(){

		$this->load->view("Add_tls_view");
	}

	public function add_type(){
		$this->load->model("Tls_model");

		$msg="";
		$tlsCode = $this->input->post("tlsCode");
		$levels = $this->input->post("levels");
		$deskripsi = $this->input->post("deskripsi");
		$poin = $this->input->post("poin");
		$saran = $this->input->post("saran");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'tlsCode' => $tlsCode,
			'levels' => $levels,
			'deskripsi' => $deskripsi,
			'poin' => $poin,
			'saran' => $saran,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Tls_model->add($data);
		redirect(site_url("Tls"));

	}

	public function update(){
		$this->load->model("Tls_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["view_type"] = $this->Tls_model->get_type_by_id($req);

		$this->load->view("Add_tls_view",$data);
	}

	public function update_type(){
		$this->load->model("Tls_model");
		$tlsID = $this->input->post("tlsID");
		$tlsCode = $this->input->post("tlsCode");
		$levels = $this->input->post("levels");
		$deskripsi = $this->input->post("deskripsi");
		$poin = $this->input->post("poin");
		$saran = $this->input->post("saran");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'tlsCode' => $tlsCode,
			'levels' => $levels,
			'deskripsi' => $deskripsi,
			'poin' => $poin,
			'saran' => $saran,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Tls_model->update($tlsID,$data);
		redirect(site_url("Tls"));
	}

	public function delete(){
		$this->load->model("Tls_model");
		$typeCode = $this->input->get("typeCode");

		$this->Tls_model->delete($typeCode);
		redirect(site_url("Tls"));
	}

}