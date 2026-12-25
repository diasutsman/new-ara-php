<?php

/**
* 
*/
class Global_model extends CI_Model
{
	var $server_1, $server_2, $server_3, $server_4;
	function __construct()
	{
		parent::__construct();
		$this->server_1 = $this->load->database("server_1", true);
		$this->server_2 = $this->load->database("server_2", true);
		$this->server_3 = $this->load->database("server_3", true);
		$this->server_4 = $this->load->database("server_4", true);
		$this->server_5 = $this->load->database("server_5", true);
		$this->server_6 = $this->load->database("server_6", true);
		$this->server_7 = $this->load->database("server_7", true);
		$this->server_8 = $this->load->database("server_8", true);
		$this->server_9 = $this->load->database("server_9", true);
		/*$this->server_10 = $this->load->database("server_10", true);*/
	}

	public function get_all_active_classroom($server) {
		$sql = "SELECT r.* FROM classroom AS r
				WHERE r.active = 1";
		// echo $server;
		if ($server == "server_1")
			$query = $this->server_1->query($sql);
		else if ($server == "server_2")
			$query = $this->server_2->query($sql);
		else if ($server == "server_3")
			$query = $this->server_3->query($sql);
		else if ($server == "server_4")
			$query = $this->server_4->query($sql);
		else if ($server == "server_5")
			$query = $this->server_5->query($sql);
		else if ($server == "server_6")
			$query = $this->server_6->query($sql);
		else if ($server == "server_7")
			$query = $this->server_7->query($sql);
		else if ($server == "server_8")
			$query = $this->server_8->query($sql);
		else if ($server == "server_9")
			$query = $this->server_9->query($sql);
		else if ($server == "server_10")
			$query = $this->server_10->query($sql);
		return $query->result();
	}

	public function add_classroom($server, $data) {
		if ($server == "server_1") {
			$query = $this->server_1->insert("classroom", $data);
			$insert_id = $this->server_1->insert_id();
		} else if ($server == "server_2") {
			$query = $this->server_2->insert("classroom", $data);
			$insert_id = $this->server_2->insert_id();
		} else if ($server == "server_3") { 
			$query = $this->server_3->insert("classroom", $data);
			$insert_id = $this->server_3->insert_id();
		} else if ($server == "server_4") {
			$query = $this->server_4->insert("classroom", $data);
			$insert_id = $this->server_4->insert_id();
		} else if ($server == "server_5") {
			$query = $this->server_5->insert("classroom", $data);
			$insert_id = $this->server_5->insert_id();
		} else if ($server == "server_6") {
			$query = $this->server_6->insert("classroom", $data);
			$insert_id = $this->server_6->insert_id();
		} else if ($server == "server_7") {
			$query = $this->server_7->insert("classroom", $data);
			$insert_id = $this->server_7->insert_id();
		} else if ($server == "server_8") {
			$query = $this->server_8->insert("classroom", $data);
			$insert_id = $this->server_8->insert_id();
		} else if ($server == "server_9") {
			$query = $this->server_9->insert("classroom", $data);
			$insert_id = $this->server_9->insert_id();
		} else if ($server == "server_10") {
			$query = $this->server_10->insert("classroom", $data);
			$insert_id = $this->server_10->insert_id();
		}
		return  $insert_id;
	}

	public function add_classroom_exam($server, $data) {
		if ($server == "server_1") {
			$query = $this->server_1->insert("classroom_exam", $data);
			$insert_id = $this->server_1->insert_id();
		} else if ($server == "server_2") {
			$query = $this->server_2->insert("classroom_exam", $data);
			$insert_id = $this->server_2->insert_id();
		} else if ($server == "server_3") { 
			$query = $this->server_3->insert("classroom_exam", $data);
			$insert_id = $this->server_3->insert_id();
		} else if ($server == "server_4") {
			$query = $this->server_4->insert("classroom_exam", $data);
			$insert_id = $this->server_4->insert_id();
		} else if ($server == "server_5") {
			$query = $this->server_5->insert("classroom_exam", $data);
			$insert_id = $this->server_5->insert_id();
		} else if ($server == "server_6") {
			$query = $this->server_6->insert("classroom_exam", $data);
			$insert_id = $this->server_6->insert_id();
		} else if ($server == "server_7") {
			$query = $this->server_7->insert("classroom_exam", $data);
			$insert_id = $this->server_7->insert_id();
		} else if ($server == "server_8") {
			$query = $this->server_8->insert("classroom_exam", $data);
			$insert_id = $this->server_8->insert_id();
		} else if ($server == "server_9") {
			$query = $this->server_9->insert("classroom_exam", $data);
			$insert_id = $this->server_9->insert_id();
		} else if ($server == "server_10") {
			$query = $this->server_10->insert("classroom_exam", $data);
			$insert_id = $this->server_10->insert_id();
		}
		return  $insert_id;
	}

	public function update_classroom_exam($reqID, $data)
	{
		$this->db->where("examID", $reqID);
		$this->db->update("classroom_exam", $data);
	}

	public function add_classroom_category($server, $data){
		if ($server == "server_1") {
			$query = $this->server_1->insert("classroom_exam_category", $data);
			$insert_id = $this->server_1->insert_id();
		} else if ($server == "server_2") {
			$query = $this->server_2->insert("classroom_exam_category", $data);
			$insert_id = $this->server_2->insert_id();
		} else if ($server == "server_3") { 
			$query = $this->server_3->insert("classroom_exam_category", $data);
			$insert_id = $this->server_3->insert_id();
		} else if ($server == "server_4") {
			$query = $this->server_4->insert("classroom_exam_category", $data);
			$insert_id = $this->server_4->insert_id();
		} else if ($server == "server_5") {
			$query = $this->server_5->insert("classroom_exam_category", $data);
			$insert_id = $this->server_5->insert_id();
		} else if ($server == "server_6") {
			$query = $this->server_6->insert("classroom_exam_category", $data);
			$insert_id = $this->server_6->insert_id();
		} else if ($server == "server_7") {
			$query = $this->server_7->insert("classroom_exam_category", $data);
			$insert_id = $this->server_7->insert_id();
		} else if ($server == "server_8") {
			$query = $this->server_8->insert("classroom_exam_category", $data);
			$insert_id = $this->server_8->insert_id();
		} else if ($server == "server_9") {
			$query = $this->server_9->insert("classroom_exam_category", $data);
			$insert_id = $this->server_9->insert_id();
		} else if ($server == "server_10") {
			$query = $this->server_10->insert("classroom_exam_category", $data);
			$insert_id = $this->server_10->insert_id();
		}
		return  $insert_id;
	}
	
	public function add_question_category($server, $data){
		if ($server == "server_1") {
			$query = $this->server_1->insert("classroom_question_category", $data);
			$insert_id = $this->server_1->insert_id();
		} else if ($server == "server_2") {
			$query = $this->server_2->insert("classroom_question_category", $data);
			$insert_id = $this->server_2->insert_id();
		} else if ($server == "server_3") { 
			$query = $this->server_3->insert("classroom_question_category", $data);
			$insert_id = $this->server_3->insert_id();
		} else if ($server == "server_4") {
			$query = $this->server_4->insert("classroom_question_category", $data);
			$insert_id = $this->server_4->insert_id();
		} else if ($server == "server_5") {
			$query = $this->server_5->insert("classroom_question_category", $data);
			$insert_id = $this->server_5->insert_id();
		} else if ($server == "server_6") {
			$query = $this->server_6->insert("classroom_question_category", $data);
			$insert_id = $this->server_6->insert_id();
		} else if ($server == "server_7") {
			$query = $this->server_7->insert("classroom_question_category", $data);
			$insert_id = $this->server_7->insert_id();
		} else if ($server == "server_8") {
			$query = $this->server_8->insert("classroom_question_category", $data);
			$insert_id = $this->server_8->insert_id();
		} else if ($server == "server_9") {
			$query = $this->server_9->insert("classroom_question_category", $data);
			$insert_id = $this->server_9->insert_id();
		} else if ($server == "server_10") {
			$query = $this->server_10->insert("classroom_question_category", $data);
			$insert_id = $this->server_10->insert_id();
		}
		return  $insert_id;
	}

	public function add_question_bank($server, $data) {
		if ($server == "server_1") {
			$query = $this->server_1->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_1->insert_id();
		} else if ($server == "server_2") {
			$query = $this->server_2->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_2->insert_id();
		} else if ($server == "server_3") { 
			$query = $this->server_3->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_3->insert_id();
		} else if ($server == "server_4") {
			$query = $this->server_4->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_4->insert_id();
		} else if ($server == "server_5") {
			$query = $this->server_5->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_5->insert_id();
		} else if ($server == "server_6") {
			$query = $this->server_6->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_6->insert_id();
		} else if ($server == "server_7") {
			$query = $this->server_7->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_7->insert_id();
		} else if ($server == "server_8") {
			$query = $this->server_8->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_8->insert_id();
		} else if ($server == "server_9") {
			$query = $this->server_9->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_9->insert_id();
		} else if ($server == "server_10") {
			$query = $this->server_10->insert("classroom_exam_question_bank", $data);
			$insert_id = $this->server_10->insert_id();
		}
		return  $insert_id;
	}

	public function add_answer($server, $data) {
		if ($server == "server_1") {
			$query = $this->server_1->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_1->insert_id();
		} else if ($server == "server_2") {
			$query = $this->server_2->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_2->insert_id();
		} else if ($server == "server_3") { 
			$query = $this->server_3->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_3->insert_id();
		} else if ($server == "server_4") {
			$query = $this->server_4->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_4->insert_id();
		} else if ($server == "server_5") {
			$query = $this->server_5->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_5->insert_id();
		} else if ($server == "server_6") {
			$query = $this->server_6->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_6->insert_id();
		} else if ($server == "server_7") {
			$query = $this->server_7->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_7->insert_id();
		} else if ($server == "server_8") {
			$query = $this->server_8->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_8->insert_id();
		} else if ($server == "server_9") {
			$query = $this->server_9->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_9->insert_id();
		} else if ($server == "server_10") {
			$query = $this->server_10->insert("classroom_exam_question_answer", $data);
			$insert_id = $this->server_10->insert_id();
		}
		return  $insert_id;
	}

	public function copy_exam($server, $examID, $classID, $userID, $categoryID = null)
	{
		$sql = "SELECT * FROM classroom_exam WHERE examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		$exam = $query->row();

		$data  = array( "categoryID" => $categoryID,
						"classID" => $classID,
						"examTitle" => $exam->examTitle,
						"examSeq" => $exam->examSeq,
						"startDt" => ($exam->startDt == "") ? null : date('Y-m-d H:i:s', strtotime($exam->startDt)),
						"endDt" => ($exam->endDt == "") ? null : date('Y-m-d H:i:s', strtotime($exam->endDt)),
						"duration" => $exam->duration,
						"durationTypeID" => $exam->durationTypeID,
						"graceDuration" => $exam->graceDuration,
						"graceDurationType" => $exam->graceDurationType,
						"durationEach" => $exam->durationEach,
						"durationEachType" => $exam->durationEachType,
						"pauliCol" => $exam->pauliCol,
						"pauliRow" => $exam->pauliRow,
						"questionShownNum" => $exam->questionShownNum,
						"groupItems" => $exam->groupItems,
						"stopGap" => (!isset($exam->stopGap)) ? 0 : $exam->stopGap,
						"proceed" => (!isset($exam->proceed)) ? 0 : $exam->proceed,
						"grouping" => (!isset($exam->grouping)) ? 0 : $exam->grouping,
						"checkable" => (!isset($exam->checkable)) ? 0 : $exam->checkable,
						"isPauli" => (!isset($exam->isPauli)) ? 0 : $exam->isPauli,
						"mandatory" => (!isset($exam->mandatory)) ? 0 : $exam->mandatory,
						"showNotif" => (!isset($exam->showNotif)) ? 0 : $exam->showNotif,
						"openResult" => (!isset($exam->openResult)) ? 0 : $exam->openResult,
						"linkPrevResult" => (!isset($exam->linkPrevResult)) ? 0 : $exam->linkPrevResult,
						"redoUnfinish" => (!isset($exam->redoUnfinish)) ? 0 : $exam->redoUnfinish,
						"shuffle" => (!isset($exam->shuffle)) ? 0 : $exam->shuffle,
						"retake" => (!isset($exam->retake)) ? 0 : $exam->retake,
						"active" => (!isset($exam->active)) ? 0 : $exam->active,
						// "usePassword" => (!isset($usePassword)) ? 0 : $usePassword,
						// "pwd" => $pwd,
						"description" => $exam->description,
						"description2" => $exam->description2,
						"notifText" => $exam->notifText,
						"userID" => $userID,
						"last_update" => date('Y-m-d H:i'));
		$newExamID = $this->add_classroom_exam($server, $data);


		$sql3 = "SELECT * FROM classroom_question_category WHERE examID = ".$this->db->escape($examID);
		$query3 = $this->db->query($sql3);
		$categories = $query3->result();

		$dictCate = array();
		foreach ($categories as $c) {
			$data_c = array("examID" => $newExamID,
							"categoryNm" => $c->categoryNm,
							"description" => $c->description,
							"active" => $c->active,
							"validate_papi" => $c->validate_papi,
							"last_update" => date('Y-m-d H:i'),
							"userID" => $userID);
			$cateID = $this->add_question_category($server, $data_c);
			$dictCate[$c->categoryID] = $cateID;
		}


		$sql2 = "SELECT * FROM classroom_exam_question_bank WHERE examID = ".$this->db->escape($examID);
		$query2 = $this->db->query($sql2);
		$questions = $query2->result();

		foreach ($questions as $q) {

			// Check if Category 
			$data_q  = array( "examID" => $newExamID,
							"categoryID" => (isset($dictCate[$q->categoryID])) ? $dictCate[$q->categoryID] : null,
							"questionText" => $q->questionText,
							"questionCaption" => $q->questionCaption,
							"questionTypeID" => $q->questionTypeID,
							"questionSeq" => $q->questionSeq,
							"shuffleAnswer" =>(!isset($q->shuffleAnswer)) ? 0 : $q->shuffleAnswer,
							"multipleAnswer" => (!isset($q->multipleAnswer)) ? 0 : $q->multipleAnswer,
							"active" => (!isset($q->active)) ? 0 : $q->active,
							"last_update" => date('Y-m-d H:i'));
			$questionID = $this->add_question_bank($server, $data_q);

			$sql3 = "SELECT * FROM classroom_exam_question_answer WHERE questionID = ".$this->db->escape($q->questionID);
			$query3 = $this->db->query($sql3);
			$answers = $query3->result();

			foreach ($answers as $a) {
				$data_a = array("questionID" => $questionID,
								"answerText" => $a->answerText,
								"isRightAnswer" => $a->isRightAnswer,
								"scoreVal" => $a->scoreVal,
								"scoreInt" => $a->scoreInt);
				$this->add_answer($server, $data_a);
			}

		}

	}

	public function copy_class($server, $classID, $userID)
	{
		$sql = "SELECT * FROM classroom WHERE classID = ".$this->db->escape($classID);
		$query = $this->db->query($sql);
		$classroom = $query->row();

		$data  = array( "classNm" => $classroom->classNm,
						"info" => $classroom->info,
						"agreement" => $classroom->agreement,
						"startDt" => ($classroom->startDt == "") ? null : date('Y-m-d H:i:s', strtotime($classroom->startDt)),
						"endDt" => ($classroom->endDt == "") ? null : date('Y-m-d H:i:s', strtotime($classroom->endDt)),
						"isPrivate" => $classroom->isPrivate,
						"classImg" => $classroom->classImg,
						"active" => (!isset($classroom->active)) ? 0 : $classroom->active,
						"usePassword" => $classroom->usePassword,
						"pwd" => $classroom->pwd,
						"userID" => $userID,
						"last_update" => date('Y-m-d H:i'));
		$newClassID = $this->add_classroom($server, $data);


		$sql3 = "SELECT * FROM classroom_exam_category WHERE classID = ".$this->db->escape($classID);
		$query3 = $this->db->query($sql3);
		$categories = $query3->result();

		$dictCate = array();
		foreach ($categories as $c) {
			$data_c = array("classID" => $newClassID,
							"dict_categoryID" => $c->dict_categoryID,
							"ruleID" => $c->ruleID,
							"categoryNm" => $c->categoryNm,
							"description" => $c->description,
							"typeGroup" => $c->typeGroup,
							"active" => $c->active,
							"last_update" => date('Y-m-d H:i'),
							"userID" => $userID);
			$cateID = $this->add_classroom_category($server, $data_c);
			$dictCate[$c->categoryID] = $cateID;
		}

		$sql2 = "SELECT * FROM classroom_exam WHERE classID = ".$this->db->escape($classID);
		$query2 = $this->db->query($sql2);
		$exams = $query2->result();

		foreach ($exams as $q) {

			// Check if Category 
			$this->copy_exam($server, $q->examID, $newClassID, $userID, $dictCate[$q->categoryID]);
		}

	}
}