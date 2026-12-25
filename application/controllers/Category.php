<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Category extends Custom_CI_Controller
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
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Rule_model");

		$data=array();
		$data['classID'] = $classID;
		$data['dictionary'] = $this->Dictionary_category_model->get_available_type();
		$data['rules'] = $this->Rule_model->get_active_type();
		$this->load->view("Add_view_category",$data);
	}

	public function add_type(){
		$this->load->model("Exam_category_model");

		$msg="";
		$classID = $this->input->post("classID");
		$dict_categoryID = $this->input->post("dict_categoryID");
		$ruleID = $this->input->post("ruleID");
		$categoryNm = $this->input->post("categoryNm");
		$description = $this->input->post("description");
		$typeGroup = $this->input->post("typeGroup");
		$active = $this->input->post("active");

		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		$data = array(
			'classID' => $classID,
			'categoryNm' => $categoryNm,
			'dict_categoryID' => ($dict_categoryID == "") ? null : $dict_categoryID,
			'ruleID' => ($ruleID == "") ? null : $ruleID,
			'description' => $description,
			'active' => (isset($active)) ? $active : 0,
			'typeGroup' => $typeGroup,
			'last_update' => $dates,
			'userID' => $userID
		);

		$this->Exam_category_model->add($data);
		redirect(base_url()."Classroom/view?d=".$classID."&r=cate");

	}

	public function Copy()
	{
		$this->load->model("Exam_category_model");

		// Get Parameter
		$categoryID = $this->input->get("categoryID");
		$classID = $this->input->get("classID");
		$userID = $this->session->userdata("userID");

		$this->Exam_category_model->copy_cate($categoryID, $classID, $userID);

		echo 0;
	}

	public function update(){
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Rule_model");
		$data = array();

		$req = $this->input->get("d");
		$classID = $this->input->get("classID");
		$data["req"] = $req;
		$data["classID"] = $classID;
		$data['dictionary'] = $this->Dictionary_category_model->get_available_type();
		$data['rules'] = $this->Rule_model->get_active_type();
		$data["viewProduct"] = $this->Exam_category_model->get_one_type_by_id($req);

		$this->load->view("Add_view_category",$data);
	}

	public function update_type(){
		$this->load->model("Exam_category_model");
		$categoryID = $this->input->post("categoryID");
		$dict_categoryID = $this->input->post("dict_categoryID");
		$ruleID = $this->input->post("ruleID");
		$classID = $this->input->post("classID");
		$categoryNm = $this->input->post("categoryNm");
		$description = $this->input->post("description");
		$typeGroup = $this->input->post("typeGroup");
		$active = $this->input->post("active");
		$dates = date("Y-m-d h:i:s");
		$userID = $this->session->userdata("userID");

		// Save old PKS
		$data = array(
			'categoryNm' => $categoryNm,
			'dict_categoryID' => ($dict_categoryID == "") ? null : $dict_categoryID,
			'ruleID' => ($ruleID == "") ? null : $ruleID,
			'description' => $description,
			'active' => (isset($active)) ? $active : 0,
			'typeGroup' => $typeGroup,
			'last_update' => $dates,
			'userID' => $userID
		);
		$this->Exam_category_model->update($categoryID,$data);
		redirect(base_url()."Classroom/view?d=".$classID."&r=cate");
	}

	public function delete(){
		$this->load->model("Exam_category_model");
		$classID = $this->input->get("classID");
		$categoryID = $this->input->get("categoryID");

		$this->Exam_category_model->delete($categoryID);
		redirect(base_url()."Classroom/view?d=".$classID."&r=cate");
	}

}