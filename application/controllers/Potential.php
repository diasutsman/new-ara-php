<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Potential extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	public function index(){
		// Load Model
		$this->load->model("User_model");
		$this->load->model("Kompetensi_model");
		$this->load->model("Potential_model");

		// Get Data
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		$data["userID"] = $userID;
		$data["classID"] = $classID;
		$data["user"] = $this->User_model->get_all_user_by_id($userID);
		$data["kompetensi"] = $this->Kompetensi_model->get_type_by_class($classID);
		$data["data"] = $this->Potential_model->get_type_by_user($userID, $classID);
		// $this->load->view("Add_view_exam.php", $data);
		$this->load->view("Potential_view", $data);
	}

	public function save()
	{
		$this->load->model("Potential_model");

		// Get Parameter
		$userID = $this->input->post("userID");
		$classID = $this->input->post("classID");


		$this->Potential_model->delete_by_user($userID, $classID);
		$params = $this->input->post();
		$objList = array();
		foreach ($params as $key => $value) {
			if ($key != "userID" && $key != "classID" && $key != "sbmtBttn") {
				$index = str_replace("desc_","",str_replace("info_","",str_replace("field_","",str_replace("id_", "", $key))));
				if (!isset($objList[$index])) {
					$dataToInsert = array("kompetensiID" => $index,
										  "userID" => $userID,
										  "classID" => $classID,
										  "last_update" => date('Y-m-d H:i:s'),
										 "val" => $params["field_".$index],
										 // "info" => nl2br($params["info_".$index]),
										 "description" => (isset($params["desc_".$index]) ? nl2br($params["desc_".$index]) : "") );
					$objList[$index] = $dataToInsert;
					$this->Potential_model->add($dataToInsert);
				}
			}
			
		}

		redirect(base_url()."Classroom/view?d=".$classID);
	}
}