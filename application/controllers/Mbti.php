<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Mbti extends Custom_CI_Controller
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
		$this->load->model("Mbti_model");

		$data = array();
		$data['view_type'] = $this->Mbti_model->get_all_type();

		$this->load->view("Mbti_view",$data);
	}

	public function add_mbti_view(){

		$this->load->view("Add_mbti_view");
	}

	public function add_type(){
		$this->load->model("Mbti_model");

		$msg="";
		$mbtiCode = $this->input->post("mbtiCode");
		$uraianPanjang = $this->input->post("uraianPanjang");
		$ciriUmum = $this->input->post("ciriUmum");
		$preferensi = $this->input->post("preferensi");
		$lingkungan = $this->input->post("lingkungan");
		$seimbangBila = $this->input->post("seimbangBila");
		$karir = $this->input->post("karir");
		$kontribusi = $this->input->post("kontribusi");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'mbtiCode' => $mbtiCode,
			'uraianPanjang' => $uraianPanjang,
			'ciriUmum' => $ciriUmum,
			'preferensi' => $preferensi,
			'lingkungan' => $lingkungan,
			'seimbangBila' => $seimbangBila,
			'karir' => $karir,
			'kontribusi' => $kontribusi,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Mbti_model->add($data);
		redirect(site_url("Mbti"));

	}

	public function update(){
		$this->load->model("Mbti_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["view_type"] = $this->Mbti_model->get_type_by_id($req);

		$this->load->view("Add_mbti_view",$data);
	}

	public function update_type(){
		$this->load->model("Mbti_model");
		$mbtiID = $this->input->post("mbtiID");
		$mbtiCode = $this->input->post("mbtiCode");
		$uraianPanjang = $this->input->post("uraianPanjang");
		$ciriUmum = $this->input->post("ciriUmum");
		$preferensi = $this->input->post("preferensi");
		$lingkungan = $this->input->post("lingkungan");
		$seimbangBila = $this->input->post("seimbangBila");
		$karir = $this->input->post("karir");
		$kontribusi = $this->input->post("kontribusi");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'mbtiCode' => $mbtiCode,
			'uraianPanjang' => $uraianPanjang,
			'ciriUmum' => $ciriUmum,
			'preferensi' => $preferensi,
			'lingkungan' => $lingkungan,
			'seimbangBila' => $seimbangBila,
			'karir' => $karir,
			'kontribusi' => $kontribusi,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Mbti_model->update($mbtiID,$data);
		redirect(site_url("Mbti"));
	}

	public function delete(){
		$this->load->model("Mbti_model");
		$typeCode = $this->input->get("typeCode");

		$this->Mbti_model->delete($typeCode);
		redirect(site_url("Mbti"));
	}

}