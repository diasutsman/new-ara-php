<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Tkd extends Custom_CI_Controller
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
		$this->load->model("Tkd_model");

		$data = array();
		$data['view_type'] = $this->Tkd_model->get_all_type();

		$this->load->view("Tkd_view",$data);
	}

	public function add_tkd_view(){

		$this->load->view("Add_tkd_view");
	}

	public function add_type(){
		$this->load->model("Tkd_model");

		$msg="";
		$ss = $this->input->post("ss");
		$grup = $this->input->post("grup");
		$subtes_min = $this->input->post("subtes_min");
		$subtes_max = $this->input->post("subtes_max");
		$taraf = $this->input->post("taraf");
		$interpretasi = $this->input->post("interpretasi");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'grup' => $grup,
			'ss' => $ss,
			'subtes_min' => $subtes_min,
			'subtes_max' => $subtes_max,
			'taraf' => $taraf,
			'interpretasi' => $interpretasi,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Tkd_model->add($data);
		redirect(site_url("Tkd"));

	}

	public function update(){
		$this->load->model("Tkd_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["view_type"] = $this->Tkd_model->get_type_by_id($req);

		$this->load->view("Add_tkd_view",$data);
	}

	public function update_type(){
		$this->load->model("Tkd_model");
		$tkdID = $this->input->post("tkdID");
		$grup = $this->input->post("grup");
		$ss = $this->input->post("ss");
		$subtes_min = $this->input->post("subtes_min");
		$subtes_max = $this->input->post("subtes_max");
		$taraf = $this->input->post("taraf");
		$interpretasi = $this->input->post("interpretasi");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'grup' => $grup,
			'ss' => $ss,
			'subtes_min' => $subtes_min,
			'subtes_max' => $subtes_max,
			'taraf' => $taraf,
			'interpretasi' => $interpretasi,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Tkd_model->update($tkdID,$data);
		redirect(site_url("Tkd"));
	}

	public function delete(){
		$this->load->model("Tkd_model");
		$typeCode = $this->input->get("typeCode");

		$this->Tkd_model->delete($typeCode);
		redirect(site_url("Tkd"));
	}

}