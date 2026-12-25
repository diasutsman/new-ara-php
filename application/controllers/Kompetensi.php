<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Kompetensi extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");		
	}

	public function add_type_view(){
		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
		
		// Get Parameter
		$classID = $this->input->get("classID");
		$this->load->model("Kompetensi_model");

		$data=array();
		$data['classID'] = $classID;
		$this->load->view("Add_view_kompetensi",$data);
	}

	public function add_type(){
		$this->load->model("Kompetensi_model");

		$msg="";
		$classID = $this->input->post("classID");
		$kompetensiNm = $this->input->post("kompetensiNm");
		$kompetensiSeq = $this->input->post("kompetensiSeq");
		$standar = $this->input->post("standar");
		$info = $this->input->post("info");
		$showKet = $this->input->post("showKet");
		$active = $this->input->post("active");

		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		$data = array(
			'classID' => $classID,
			'kompetensiNm' => $kompetensiNm,
			'kompetensiSeq' => $kompetensiSeq,
			'standar' => $standar,
			'info' => $info,
			'active' => (isset($active)) ? $active : 0,
			'showKet' => (isset($showKet)) ? $showKet : 0,
			'last_update' => $dates,
			'userID' => $userID
		);

		$this->Kompetensi_model->add($data);
		redirect(base_url()."Classroom/view?d=".$classID."&r=komp");
	}

	public function Copy()
	{
		$this->load->model("Kompetensi_model");

		// Get Parameter
		$kompetensiID = $this->input->get("kompetensiID");
		$classID = $this->input->get("classID");
		$userID = $this->session->userdata("userID");

		$this->Kompetensi_model->copy_komp($kompetensiID, $classID, $userID);

		echo 0;
	}

	public function update(){
		$this->load->model("Kompetensi_model");
		$data = array();

		$req = $this->input->get("d");
		$classID = $this->input->get("classID");
		$data["req"] = $req;
		$data["classID"] = $classID;
		$data["viewProduct"] = $this->Kompetensi_model->get_one_type_by_id($req);

		$this->load->view("Add_view_kompetensi",$data);
	}

	public function update_type(){
		$this->load->model("Kompetensi_model");
		$kompetensiID = $this->input->post("kompetensiID");
		$classID = $this->input->post("classID");
		$kompetensiNm = $this->input->post("kompetensiNm");
		$kompetensiSeq = $this->input->post("kompetensiSeq");
		$standar = $this->input->post("standar");
		$info = $this->input->post("info");
		$showKet = $this->input->post("showKet");
		$active = $this->input->post("active");
		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		// Save old PKS
		$data = array(
			'kompetensiNm' => $kompetensiNm,
			'kompetensiSeq' => $kompetensiSeq,
			'standar' => $standar,
			'info' => $info,
			'active' => (isset($active)) ? $active : 0,
			'showKet' => (isset($showKet)) ? $showKet : 0,
			'last_update' => $dates,
			'userID' => $userID
		);
		$this->Kompetensi_model->update($kompetensiID,$data);
		redirect(base_url()."Classroom/view?d=".$classID."&r=komp");
	}

	public function delete(){
		$this->load->model("Kompetensi_model");
		$classID = $this->input->get("classID");
		$kompetensiID = $this->input->get("kompetensiID");

		$this->Kompetensi_model->delete($kompetensiID);
		redirect(base_url()."Classroom/view?d=".$classID."&r=komp");
	}

}