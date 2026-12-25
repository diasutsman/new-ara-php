<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Lsq extends Custom_CI_Controller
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
		$this->load->model("Lsq_model");

		$data = array();
		$data['view_type'] = $this->Lsq_model->get_all_type();

		$this->load->view("Lsq_view",$data);
	}

	public function add_lsq_view(){

		$this->load->view("Add_lsq_view");
	}

	public function add_type(){
		$this->load->model("Lsq_model");

		$msg="";
		$lsqCode = $this->input->post("lsqCode");
		$belajarEfektif = $this->input->post("belajarEfektif");
		$belajarKurang = $this->input->post("belajarKurang");
		$kekuatan = $this->input->post("kekuatan");
		$kelemahan = $this->input->post("kelemahan");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'lsqCode' => $lsqCode,
			'belajarEfektif' => $belajarEfektif,
			'belajarKurang' => $belajarKurang,
			'kekuatan' => $kekuatan,
			'kelemahan' => $kelemahan,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Lsq_model->add($data);
		redirect(site_url("Lsq"));

	}

	public function update(){
		$this->load->model("Lsq_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["view_type"] = $this->Lsq_model->get_type_by_id($req);

		$this->load->view("Add_lsq_view",$data);
	}

	public function update_type(){
		$this->load->model("Lsq_model");
		$lsqID = $this->input->post("lsqID");
		$lsqCode = $this->input->post("lsqCode");
		$belajarEfektif = $this->input->post("belajarEfektif");
		$belajarKurang = $this->input->post("belajarKurang");
		$kekuatan = $this->input->post("kekuatan");
		$kelemahan = $this->input->post("kelemahan");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'lsqCode' => $lsqCode,
			'belajarEfektif' => $belajarEfektif,
			'belajarKurang' => $belajarKurang,
			'kekuatan' => $kekuatan,
			'kelemahan' => $kelemahan,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Lsq_model->update($lsqID,$data);
		redirect(site_url("Lsq"));
	}

	public function delete(){
		$this->load->model("Lsq_model");
		$typeCode = $this->input->get("typeCode");

		$this->Lsq_model->delete($typeCode);
		redirect(site_url("Lsq"));
	}

}