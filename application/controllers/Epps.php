<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Epps extends Custom_CI_Controller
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
		$this->load->model("Epps_model");

		$data = array();
		$data['view_type'] = $this->Epps_model->get_all_type();

		$this->load->view("Epps_view",$data);
	}

	public function add_epps_view(){

		$this->load->view("Add_epps_view");
	}

	public function add_type(){
		$this->load->model("Epps_model");

		$msg="";
		$grup = $this->input->post("grup");
		$weight_score = $this->input->post("weight_score");
		$value_min = $this->input->post("value_min");
		$value_max = $this->input->post("value_max");
		$kategori = $this->input->post("kategori");
		$keterangan = $this->input->post("keterangan");
		$description_text = $this->input->post("description_text");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'grup' => $grup,
			'weight_score' => $weight_score,
			'value_min' => $value_min,
			'value_max' => $value_max,
			'kategori' => $kategori,
			'keterangan' => $keterangan,
			'description_text' => $description_text,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Epps_model->add($data);
		redirect(site_url("Epps"));

	}

	public function update(){
		$this->load->model("Epps_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["view_type"] = $this->Epps_model->get_type_by_id($req);

		$this->load->view("Add_epps_view",$data);
	}

	public function update_type(){
		$this->load->model("Epps_model");
		$eppsID = $this->input->post("eppsID");
		$grup = $this->input->post("grup");
		$weight_score = $this->input->post("weight_score");
		$value_min = $this->input->post("value_min");
		$value_max = $this->input->post("value_max");
		$kategori = $this->input->post("kategori");
		$keterangan = $this->input->post("keterangan");
		$description_text = $this->input->post("description_text");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'grup' => $grup,
			'weight_score' => $weight_score,
			'value_min' => $value_min,
			'value_max' => $value_max,
			'kategori' => $kategori,
			'keterangan' => $keterangan,
			'description_text' => $description_text,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Epps_model->update($eppsID,$data);
		redirect(site_url("Epps"));
	}

	public function delete(){
		$this->load->model("Epps_model");
		$typeCode = $this->input->get("typeCode");

		$this->Epps_model->delete($typeCode);
		redirect(site_url("Epps"));
	}

}