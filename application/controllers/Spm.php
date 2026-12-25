<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Spm extends Custom_CI_Controller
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
		$this->load->model("Spm_model");

		$data = array();
		$data['view_type'] = $this->Spm_model->get_all_type();

		$this->load->view("Spm_view",$data);
	}

	public function add_spm_view(){

		$this->load->view("Add_spm_view");
	}

	public function add_type(){
		$this->load->model("Spm_model");

		$msg="";
		$weight_score = $this->input->post("weight_score");
		$scale_min = $this->input->post("scale_min");
		$scale_max = $this->input->post("scale_max");
		$konversi_skor = $this->input->post("konversi_skor");
		$interpretasi_eng = $this->input->post("interpretasi_eng");
		$interpretasi_ind = $this->input->post("interpretasi_ind");
		$description_text = $this->input->post("description_text");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'weight_score' => $weight_score,
			'scale_min' => $scale_min,
			'scale_max' => $scale_max,
			'konversi_skor' => $konversi_skor,
			'interpretasi_eng' => $interpretasi_eng,
			'interpretasi_ind' => $interpretasi_ind,
			'description_text' => $description_text,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Spm_model->add($data);
		redirect(site_url("Spm"));

	}

	public function update(){
		$this->load->model("Spm_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["view_type"] = $this->Spm_model->get_type_by_id($req);

		$this->load->view("Add_spm_view",$data);
	}

	public function update_type(){
		$this->load->model("Spm_model");
		$spmID = $this->input->post("spmID");
		$weight_score = $this->input->post("weight_score");
		$scale_min = $this->input->post("scale_min");
		$scale_max = $this->input->post("scale_max");
		$konversi_skor = $this->input->post("konversi_skor");
		$interpretasi_eng = $this->input->post("interpretasi_eng");
		$interpretasi_ind = $this->input->post("interpretasi_ind");
		$description_text = $this->input->post("description_text");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'weight_score' => $weight_score,
			'scale_min' => $scale_min,
			'scale_max' => $scale_max,
			'konversi_skor' => $konversi_skor,
			'interpretasi_eng' => $interpretasi_eng,
			'interpretasi_ind' => $interpretasi_ind,
			'description_text' => $description_text,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Spm_model->update($spmID,$data);
		redirect(site_url("Spm"));
	}

	public function delete(){
		$this->load->model("Spm_model");
		$typeCode = $this->input->get("typeCode");

		$this->Spm_model->delete($typeCode);
		redirect(site_url("Spm"));
	}

}