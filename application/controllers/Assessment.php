<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Assessment extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	function validate_date($x) {
		return ($x == "" || $x == null) ? null : date('Y-m-d',strtotime($x));
	}

	public function add_request_view(){
		// Load Model
		$this->load->model("Duration_type_model");
		$this->load->model("Exam_category_model");

		// Get Data
		$classID = $this->input->get("classID");
		$userID = $this->session->userdata("userID");
		$data = array();
		$data["classID"] = $classID;
		$data["duration_type"] = $this->Duration_type_model->get_available_type();
		$data["category"] = $this->Exam_category_model->get_type_by_class($classID);

		$this->load->view("Add_view_exam.php", $data);
	}

	public function edit_request_view(){
		$this->load->model("Exam_model");
		$this->load->model("Duration_type_model");
		$this->load->model("Exam_category_model");

		$req = $this->input->get("d");
		$classID = $this->input->get("classID");
		$userID = $this->session->userdata("userID");
		$data["req"] = $req;
		$data["classID"] = $classID;
		$data["duration_type"] = $this->Duration_type_model->get_available_type();
		$data["category"] = $this->Duration_type_model->get_available_type();
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data["category"] = $this->Exam_category_model->get_type_by_class($classID);

		$this->load->view("Add_view_exam.php", $data);
	}

	public function Copy()
	{
		$this->load->model("Exam_model");

		// Get Parameter
		$examID = $this->input->get("examID");
		$classID = $this->input->get("classID");
		$userID = $this->session->userdata("userID");

		$this->Exam_model->copy_exam($examID, $classID, $userID);

		echo 0;
	}

	public function Copy_cross()
	{
		$this->load->model("Global_model");

		// Get Parameter
		$examID = $this->input->get("examID");
		$classID = $this->input->get("classID");
		$server = $this->input->get("server");
		$userID = $this->session->userdata("userID");

		$this->Global_model->copy_exam($server, $examID, $classID, $userID);

		echo 0;
	}

	public function save()
	{
		$this->load->model("Exam_model");

		// Get Parameter
		$categoryID = $this->input->post("categoryID");
		$classID = $this->input->post("classID");
		$examTitle = $this->input->post("examTitle");
		$startDt = $this->input->post("startDt");
		$endDt = $this->input->post("endDt");
		$duration = $this->input->post("duration");
		$durationTypeID = $this->input->post("durationTypeID");
		$graceDuration = $this->input->post("graceDuration");
		$graceDurationType = $this->input->post("graceDurationType");
		$durationEach = $this->input->post("durationEach");
		$durationEachType = $this->input->post("durationEachType");
		$pauliCol = $this->input->post("pauliCol");
		$pauliRow = $this->input->post("pauliRow");
		$maxAnswer = $this->input->post("maxAnswer");
		$questionShownNum = $this->input->post("questionShownNum");
		$groupItems = $this->input->post("groupItems");
		$examSeq = $this->input->post("examSeq");
		$checkable = $this->input->post("checkable");
		$exportable = $this->input->post("exportable");
		$mandatory = $this->input->post("mandatory");
		$grouping = $this->input->post("grouping");
		$showTime = $this->input->post("showTime");
		$shuffle = $this->input->post("shuffle");
		$shortAnswer = $this->input->post("shortAnswer");
		$manualScoring = $this->input->post("manualScoring");
		$isPauli = $this->input->post("isPauli");
		$retake = $this->input->post("retake");
		$linkPrevResult = $this->input->post("linkPrevResult");
		$openResult = $this->input->post("openResult");
		$showNotif = $this->input->post("showNotif");
		$active = $this->input->post("active");
		$stopGap = $this->input->post("stopGap");
		$proceed = $this->input->post("proceed");
		$recording = $this->input->post("recording");
		// $usePassword = $this->input->post("usePassword");
		// $pwd = $this->input->post("pwd");
		$description = $this->input->post("description");
		$description2 = $this->input->post("description2");
		$countdown = $this->input->post("countdown");
		$notifText = $this->input->post("notifText");

		$data  = array( "categoryID" => ($categoryID == -1) ? null : $categoryID,
						"classID" => $classID,
						"examTitle" => $examTitle,
						"examSeq" => $examSeq,
						"startDt" => ($startDt == "") ? null : date('Y-m-d H:i:s', strtotime($startDt)),
						"endDt" => ($endDt == "") ? null : date('Y-m-d H:i:s', strtotime($endDt)),
						"duration" => $duration,
						"durationTypeID" => $durationTypeID,
						"graceDuration" => $graceDuration,
						"graceDurationType" => $graceDurationType,
						"durationEach" => $durationEach,
						"durationEachType" => $durationEachType,
						"pauliCol" => $pauliCol,
						"pauliRow" => $pauliRow,
						"maxAnswer" => $maxAnswer,
						"questionShownNum" => $questionShownNum,
						"groupItems" => $groupItems,
						"checkable" => (!isset($checkable)) ? 0 : $checkable,
						"exportable" => (!isset($exportable)) ? 0 : $exportable,
						"mandatory" => (!isset($mandatory)) ? 0 : $mandatory,
						"grouping" => (!isset($grouping)) ? 0 : $grouping,
						"showTime" => (!isset($showTime)) ? 0 : $showTime,
						"shuffle" => (!isset($shuffle)) ? 0 : $shuffle,
						"shortAnswer" => (!isset($shortAnswer)) ? 0 : $shortAnswer,
						"manualScoring" => (!isset($manualScoring)) ? 0 : $manualScoring,
						"isPauli" => (!isset($isPauli)) ? 0 : $isPauli,
						"retake" => (!isset($retake)) ? 0 : $retake,
						"linkPrevResult" => (!isset($linkPrevResult)) ? 0 : $linkPrevResult,
						"openResult" => (!isset($openResult)) ? 0 : $openResult,
						"showNotif" => (!isset($showNotif)) ? 0 : $showNotif,
						"active" => (!isset($active)) ? 0 : $active,
						"stopGap" => (!isset($stopGap)) ? 0 : $stopGap,
						"proceed" => (!isset($proceed)) ? 0 : $proceed,
						// "usePassword" => (!isset($usePassword)) ? 0 : $usePassword,
						// "pwd" => $pwd,
						"description" => $description,
						"description2" => $description2,
						"countdown" => $countdown,
						"recording" => $recording,
						"notifText" => $notifText,
						"userID" => $this->session->userdata("userID"),
						"last_update" => date('Y-m-d H:i'));

		$this->Exam_model->add_classroom_exam($data);
		redirect(base_url()."Classroom/view?d=".$classID."&r=class");
	}

	public function update() {
		$this->load->model("Exam_model");

		$ID = $this->input->post("reqID");
		$categoryID = $this->input->post("categoryID");
		$classID = $this->input->post("classID");
		$examTitle = $this->input->post("examTitle");
		$examSeq = $this->input->post("examSeq");
		$startDt = $this->input->post("startDt");
		$endDt = $this->input->post("endDt");
		$duration = $this->input->post("duration");
		$durationTypeID = $this->input->post("durationTypeID");
		$graceDuration = $this->input->post("graceDuration");
		$graceDurationType = $this->input->post("graceDurationType");
		$durationEach = $this->input->post("durationEach");
		$durationEachType = $this->input->post("durationEachType");
		$pauliCol = $this->input->post("pauliCol");
		$pauliRow = $this->input->post("pauliRow");
		$maxAnswer = $this->input->post("maxAnswer");
		$questionShownNum = $this->input->post("questionShownNum");
		$groupItems = $this->input->post("groupItems");
		$checkable = $this->input->post("checkable");
		$exportable = $this->input->post("exportable");
		$mandatory = $this->input->post("mandatory");
		$shortAnswer = $this->input->post("shortAnswer");
		$manualScoring = $this->input->post("manualScoring");
		$grouping = $this->input->post("grouping");
		$showTime = $this->input->post("showTime");
		$retake = $this->input->post("retake");
		$linkPrevResult = $this->input->post("linkPrevResult");
		$openResult = $this->input->post("openResult");
		$showNotif = $this->input->post("showNotif");
		$shuffle = $this->input->post("shuffle");
		$isPauli = $this->input->post("isPauli");
		$active = $this->input->post("active");
		$stopGap = $this->input->post("stopGap");
		$proceed = $this->input->post("proceed");
		$recording = $this->input->post("recording");
		// $usePassword = $this->input->post("usePassword");
		// $pwd = $this->input->post("pwd");
		$description = $this->input->post("description");
		$description2 = $this->input->post("description2");
		$countdown = $this->input->post("countdown ");
		$notifText = $this->input->post("notifText");

		$data  = array( "categoryID" => ($categoryID == -1) ? null : $categoryID,
						"classID" => $classID,
						"examTitle" => $examTitle,
						"examSeq" => $examSeq,
						"startDt" => ($startDt == "") ? null : date('Y-m-d H:i:s', strtotime($startDt)),
						"endDt" => ($endDt == "") ? null : date('Y-m-d H:i:s', strtotime($endDt)),
						"duration" => $duration,
						"durationTypeID" => $durationTypeID,
						"graceDuration" => $graceDuration,
						"graceDurationType" => $graceDurationType,
						"durationEach" => $durationEach,
						"durationEachType" => $durationEachType,
						"pauliCol" => $pauliCol,
						"pauliRow" => $pauliRow,
						"maxAnswer" => $maxAnswer,
						"questionShownNum" => $questionShownNum,
						"groupItems" => $groupItems,
						"checkable" => (!isset($checkable)) ? 0 : $checkable,
						"exportable" => (!isset($exportable)) ? 0 : $exportable,
						"mandatory" => (!isset($mandatory)) ? 0 : $mandatory,
						"grouping" => (!isset($grouping)) ? 0 : $grouping,
						"showTime" => (!isset($showTime)) ? 0 : $showTime,
						"retake" => (!isset($retake)) ? 0 : $retake,
						"linkPrevResult" => (!isset($linkPrevResult)) ? 0 : $linkPrevResult,
						"openResult" => (!isset($openResult)) ? 0 : $openResult,
						"shuffle" => (!isset($shuffle)) ? 0 : $shuffle,
						"shortAnswer" => (!isset($shortAnswer)) ? 0 : $shortAnswer,
						"manualScoring" => (!isset($manualScoring)) ? 0 : $manualScoring,
						"isPauli" => (!isset($isPauli)) ? 0 : $isPauli,
						"showNotif" => (!isset($showNotif)) ? 0 : $showNotif,
						"active" => (!isset($active)) ? 0 : $active,
						"stopGap" => (!isset($stopGap)) ? 0 : $stopGap,
						"proceed" => (!isset($proceed)) ? 0 : $proceed,
						"recording" => (!isset($recording)) ? 0 : $recording,
						// "usePassword" => (!isset($usePassword)) ? 0 : $usePassword,
						// "pwd" => $pwd,
						"description" => $description,
						"description2" => $description2,
						"countdown" => $countdown,
						"notifText" => $notifText,
						"userID" => $this->session->userdata("userID"),
						"last_update" => date('Y-m-d H:i'));
		$this->Exam_model->update_classroom_exam($ID,$data);
		redirect(base_url()."Classroom/view?d=".$classID."&r=class");
	}

	public function unstop_gap() {
		$this->load->model("Exam_model");

		$ID = $this->input->post("examID");
		$proceed = $this->input->post("value");

		$data  = array( "proceed" => (!isset($proceed)) ? 0 : $proceed,
						"userID" => $this->session->userdata("userID"),
						"last_update" => date('Y-m-d H:i'));
		$this->Exam_model->update_classroom_exam($ID,$data);
		echo 0;
	}

	public function delete()
	{
		// Initialize Variable
		$this->load->model("Exam_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$examID = $this->input->get("examID");

		// Remove
		$this->Exam_model->remove_exam($examID);
		redirect(base_url()."Classroom/view?d=".$classID."&r=class");
	}
}