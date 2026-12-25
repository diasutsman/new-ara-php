<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Dictionary extends Custom_CI_Controller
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
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$cateList = $this->Dictionary_category_model->get_all_type();
		if ($this->input->post("action")==null) {
			$req = (sizeof($cateList) > 0) ? $cateList[0]->categoryID : "";	
		}
		else{
			$req = $this->input->post("action");
		}

		$data = array();
		$data["temp"] = $req;
		$data['type'] = $this->Dictionary_category_model->get_all_type();
		$data['view_type'] = $this->Dictionary_model->get_dict_by_category($req);
		$data['view_parent'] = $this->Dictionary_model->get_all_type();

		$this->load->view("Dictionary_view",$data);
	}

	public function add_dictionary_view(){
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		$data=array();
		$data['view_type'] = $this->Dictionary_category_model->get_all_type();
		$data['view_product'] = $this->Dictionary_model->get_all_type();

		$this->load->view("Add_dictionary_view",$data);
	}

	public function add_type(){
		$this->load->model("Dictionary_model");

		$msg="";
		$ParentDictID = $this->input->post("ParentDictID");
		$categoryDict = $this->input->post("categoryDict");
		$overal_res = $this->input->post("overal_res");
		$deskripsiNm = $this->input->post("deskripsiNm");
		$deskripsiNm2 = $this->input->post("deskripsiNm2");
		$active = $this->input->post("active");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			'ParentDictID' => $ParentDictID,
			'categoryID' => $categoryDict,
			'overall_res' => $overal_res,
			'description1' => $deskripsiNm,
			'description2' => $deskripsiNm2,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Dictionary_model->add($data);
		redirect(site_url("Dictionary"));

	}

	public function update(){
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["viewProduct"] = $this->Dictionary_model->get_type_by_id($req);
		$data['view_type'] = $this->Dictionary_category_model->get_all_type();
		$data['view_parent'] = $this->Dictionary_model->get_all_type();

		$this->load->view("Add_dictionary_view",$data);
	}

	public function update_type(){
		$this->load->model("Dictionary_model");
		$dictionaryTypeID = $this->input->post("dictionaryTypeID");
		$categoryDict = $this->input->post("categoryDict");
		$overal_res = $this->input->post("overal_res");
		$deskripsiNm = $this->input->post("deskripsiNm");
		$deskripsiNm2 = $this->input->post("deskripsiNm2");
		$active = $this->input->post("active");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			'categoryID' => $categoryDict,
			'overall_res' => $overal_res,
			'description1' => $deskripsiNm,
			'description2' => $deskripsiNm2,
			'active' => (isset($active)) ? $active : 0,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Dictionary_model->update($dictionaryTypeID,$data);
		redirect(site_url("Dictionary"));
	}

	public function delete(){
		$this->load->model("Dictionary_model");
		$typeCode = $this->input->get("typeCode");

		$this->Dictionary_model->delete($typeCode);
		redirect(site_url("Dictionary"));
	}

	// dictionary category

	public function dictionary_category(){
		$this->load->model("Dictionary_category_model");
		if ($this->input->post("action")==null) {
			$req = "";	
		}
		else{
			$req = $this->input->post("action");
		}
		$data = array();
		$data["temp"] = $req;
		$data['view_type'] = $this->Dictionary_category_model->get_all_type();

		$this->load->view("Dictionary_category_view",$data);
	}

	public function add_category_view(){
		$this->load->model("Dictionary_category_model");
		$this->load->model("Exam_category_model");

		$data=array();
		// $data['view_type'] = $this->Exam_category_model->get_all_type();

		$this->load->view("Add_dictionary_category_view",$data);
	}

	public function add_category(){
		$this->load->model("Dictionary_category_model");

		$msg="";
		$categoryExam = $this->input->post("categoryExam");
		$categoryNm = $this->input->post("categoryNm");
		$deskripsiNm = $this->input->post("deskripsiNm");
		$dates = date("Y-m-d h:i:s");

		$data = array(
			// 'exam_categoryID' => $categoryExam,
			'categoryNm' => $categoryNm,
			'description' =>  $deskripsiNm,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Dictionary_category_model->add($data);
		redirect(site_url("Dictionary/dictionary_category"));

	}

	public function updateCategory(){
		$this->load->model("Dictionary_category_model");
		$this->load->model("Exam_category_model");
		$data = array();

		$req = $this->input->get("typeCode");
		$data["req"] = $req;
		$data["viewProduct"] = $this->Dictionary_category_model->get_type_by_id($req);
		// $data['view_type'] = $this->Exam_category_model->get_all_type();

		$this->load->view("Add_dictionary_category_view",$data);
	}

	public function update_category_type(){
		$this->load->model("Dictionary_category_model");
		$dictionaryTypeID = $this->input->post("dictionaryTypeID");
		$categoryExam = $this->input->post("categoryExam");
		$categoryNm = $this->input->post("categoryNm");
		$deskripsiNm = $this->input->post("deskripsiNm");
		$dates = date("Y-m-d h:i:s");


		$data = array(
			// 'exam_categoryID' => $categoryExam,
			'categoryNm' => $categoryNm,
			'description' => $deskripsiNm,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);
		$this->Dictionary_category_model->update($dictionaryTypeID,$data);
		redirect(site_url("Dictionary/dictionary_category"));
	}

	public function deleteCategory(){
		$this->load->model("Dictionary_category_model");
		$typeCode = $this->input->get("typeCode");

		$this->Dictionary_category_model->delete($typeCode);
		redirect(site_url("Dictionary/dictionary_category"));
	}


}