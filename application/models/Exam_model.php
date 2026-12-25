<?php

/**
* 
*/
class Exam_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_all_classroom_exam_by_class($classID, $userID) {
		$sql = "SELECT r.*, c.categoryNm, u.employee_name, d.durationNm, d2.durationNm AS graceDurationNm, COUNT(DISTINCT b.questionID) AS jml_soal, COUNT(e.responseID) AS jml_response 
				FROM classroom_exam AS r 
				JOIN user_web AS u ON r.userID = u.userID
				JOIN durationtype AS d ON r.durationtypeID = d.durationtypeID
				LEFT JOIN durationtype AS d2 ON r.graceDurationType = d2.durationtypeID
				LEFT JOIN classroom_exam_category AS c ON r.categoryID = c.categoryID
				LEFT JOIN classroom_exam_question_bank AS b ON r.examID = b.examID
				LEFT JOIN classroom_exam_response AS e ON r.examID = e.examID
				WHERE r.classID = ".$this->db->escape($classID)."
				GROUP BY r.examID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_next_exam($examID, $userID) {
		$exam = $this->get_classroom_exam_by_id($examID);
		$sql = "SELECT r.*, COALESCE(q.jml_test,0) AS jml_test
				FROM classroom_exam AS r 
				LEFT JOIN (
					SELECT examID, COUNT(questionID) AS jml_test FROM classroom_exam_question_bank
					WHERE multipleAnswer = 1
					GROUP BY examID
				) AS q ON r.examID = q.examID
				WHERE r.classID = ".$this->db->escape($exam->classID)." AND r.active = 1 AND 
				(r.retake = 1 OR r.retake = 0) AND r.examSeq > (
					SELECT examSeq FROM classroom_exam e
					JOIN classroom_exam_response r ON e.examID = r.examID 
					WHERE r.userID = ".$this->db->escape($userID)." AND COALESCE(autosave, 0) = 0 AND e.classID = ".$this->db->escape($exam->classID)."  AND e.active = 1
					ORDER BY examSeq DESC
					LIMIT 1
				)
				ORDER BY r.examSeq ASC";
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function get_curr_exam($examID, $userID) {
		$exam = $this->get_classroom_exam_by_id($examID);
		$sql = "SELECT r.*, COALESCE(q.jml_test,0) AS jml_test
				FROM classroom_exam AS r 
				LEFT JOIN (
					SELECT examID, COUNT(questionID) AS jml_test FROM classroom_exam_question_bank
					WHERE multipleAnswer = 1
					GROUP BY examID
				) AS q ON r.examID = q.examID
				WHERE r.classID = ".$this->db->escape($exam->classID)." AND r.active = 1 AND 
				(r.retake = 1 OR r.retake = 0) AND r.examSeq > COALESCE((
					SELECT examSeq FROM classroom_exam e
					JOIN classroom_exam_response r ON e.examID = r.examID 
					WHERE r.userID = ".$this->db->escape($userID)." AND COALESCE(autosave, 0) = 0 AND e.classID = ".$this->db->escape($exam->classID)."  AND e.active = 1
					ORDER BY examSeq DESC
					LIMIT 1
				),0)
				ORDER BY r.examSeq ASC";
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function get_test_questions($examID)
	{
		$sql = "SELECT r.*, c.categoryNm, qt.typeNm, COUNT(DISTINCT a.answerID) AS jml_right, COUNT(d.detailID) as jml_done, COALESCE(c.validate_papi,0) AS validate_papi
				FROM classroom_exam_question_bank AS r 
				JOIN question_type AS qt ON r.questionTypeID = qt.questionTypeID
				LEFT JOIN classroom_question_category AS c ON r.categoryID = c.categoryID
				LEFT JOIN classroom_exam_question_answer AS a ON r.questionID = a.questionID AND a.isRightAnswer = 1
				LEFT JOIN classroom_exam_response_detail AS d ON r.questionID = d.questionID
				WHERE r.examID = ".$this->db->escape($examID)." AND r.active = 1 AND multipleAnswer = 1
				GROUP BY r.questionID";
		$query = $this->db->query($sql);

		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$query2 = $this->db->query("SELECT * FROM classroom_exam_question_answer WHERE questionID = ".$this->db->escape($row->questionID));
			$row->answers = $query2->result();
			array_push($data, $row);
		}
		return $data;
	}

	public function get_all_exam_questions($examID)
	{
		$sql = "SELECT r.*, c.categoryNm, qt.typeNm, COUNT(a.answerID) AS jml_right, COUNT(d.detailID) as jml_done
				FROM classroom_exam_question_bank AS r 
				JOIN question_type AS qt ON r.questionTypeID = qt.questionTypeID
				LEFT JOIN classroom_question_category AS c ON r.categoryID = c.categoryID
				LEFT JOIN classroom_exam_question_answer AS a ON r.questionID = a.questionID AND a.isRightAnswer = 1
				LEFT JOIN classroom_exam_response_detail AS d ON r.questionID = d.questionID
				WHERE r.examID = ".$this->db->escape($examID)."
				GROUP BY r.questionID";
		$query = $this->db->query($sql);

		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$query2 = $this->db->query("SELECT * FROM classroom_exam_question_answer WHERE questionID = ".$this->db->escape($row->questionID));
			$row->answers = $query2->result();
			array_push($data, $row);
		}
		return $data;
	}

	public function get_all_step_exams($classID, $userID)
	{
		$sql2 = "SELECT e.*, COUNT(DISTINCT r.responseID) AS jml_user FROM classroom_exam AS e
				LEFT JOIN classroom_exam_response AS r ON e.examID = r.examID AND COALESCE(r.autosave,0) = 0 AND r.userID = ".$this->db->escape($userID)."
				WHERE active = 1 AND e.classID = ".$this->db->escape($classID)."
				GROUP BY e.examID
				ORDER BY e.examSeq ASC";
		$query2 = $this->db->query($sql2);
		$res2 = $query2->result();
		return $res2;
	}

	public function get_exam_questions($examID)
	{
		$sql = "SELECT r.*, c.categoryNm, qt.typeNm, COALESCE(c.validate_papi,0) AS validate_papi, COUNT(a.answerID) AS jml_right, 0 as jml_done
				FROM classroom_exam_question_bank AS r 
				JOIN question_type AS qt ON r.questionTypeID = qt.questionTypeID
				LEFT JOIN classroom_question_category AS c ON r.categoryID = c.categoryID
				LEFT JOIN classroom_exam_question_answer AS a ON r.questionID = a.questionID AND a.isRightAnswer = 1
				WHERE r.examID = ".$this->db->escape($examID)." AND r.active = 1 AND multipleAnswer = 0
				GROUP BY r.questionID";
		$query = $this->db->query($sql);

		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$query2 = $this->db->query("SELECT * FROM classroom_exam_question_answer WHERE questionID = ".$this->db->escape($row->questionID));
			$row->answers = $query2->result();
			array_push($data, $row);
		}
		return $data;
	}

	public function get_all_exam_questions2($examID)
	{
		$sql = "SELECT r.*, c.categoryNm, qt.typeNm, COALESCE(c.validate_papi,0) AS validate_papi, COUNT(a.answerID) AS jml_right, 0 as jml_done
				FROM classroom_exam_question_bank AS r 
				JOIN question_type AS qt ON r.questionTypeID = qt.questionTypeID
				LEFT JOIN classroom_question_category AS c ON r.categoryID = c.categoryID
				LEFT JOIN classroom_exam_question_answer AS a ON r.questionID = a.questionID AND a.isRightAnswer = 1
				LEFT JOIN classroom_exam_response_detail AS d ON r.questionID = d.questionID
				WHERE r.examID = ".$this->db->escape($examID)." AND r.active = 1 AND multipleAnswer = 0
				GROUP BY r.questionSeq";
		$query = $this->db->query($sql);

		$res = $query->result();
		return $res;
	}

	public function getAllAnswer($questionIDs) {
		$whereQuestion = ($questionIDs != "") ? "WHERE questionID IN (".$questionIDs.")" : "WHERE 0 = 1";
		$sqlAns = "SELECT * FROM classroom_exam_question_answer ".$whereQuestion;
		$queryAns = $this->db->query($sqlAns);
		$resAns = $queryAns->result();
		$data = array();
		foreach ($resAns as $rowAns) {
			if (!isset($data[$rowAns->questionID])) {
				$data[$rowAns->questionID] = array();
			}
			array_push($data[$rowAns->questionID], $rowAns);
		}
		return $data;
	}

	public function get_exam_questions_by_response($examID, $responseID)
	{
		$sql = "SELECT r.*, c.categoryNm, qt.typeNm, COALESCE(c.validate_papi,0) AS validate_papi, COUNT(DISTINCT a.answerID) AS jml_right, COUNT(DISTINCT d.detailID) as jml_done
				FROM classroom_exam_question_bank AS r 
				JOIN question_type AS qt ON r.questionTypeID = qt.questionTypeID
				LEFT JOIN classroom_question_category AS c ON r.categoryID = c.categoryID
				LEFT JOIN classroom_exam_question_answer AS a ON r.questionID = a.questionID AND a.isRightAnswer = 1
				LEFT JOIN 
				(
					SELECT rd.* FROM classroom_exam_response_detail AS rd
					JOIN classroom_exam_response AS re ON rd.responseID = re.responseID
					WHERE re.responseID = ".$this->db->escape($responseID)." AND rd.answers <> ''
				) AS d ON r.questionID = d.questionID
				WHERE r.examID = ".$this->db->escape($examID)." AND r.active = 1 AND COALESCE(r.multipleAnswer,0) = 0
				GROUP BY r.questionID";
		$query = $this->db->query($sql);
		$res = $query->result();

		$ids = array();
		foreach ($res as $row) {
			array_push($ids, "'".$row->questionID."'");
		}
		$allAns = $this->getAllAnswer(implode(",", $ids));


		$data = array();
		foreach ($res as $row) {
			// $query2 = $this->db->query("SELECT * FROM classroom_exam_question_answer WHERE questionID = ".$this->db->escape($row->questionID));
			// $row->answers = $query2->result();
			$row->answers = (isset($allAns[$row->questionID])) ? $allAns[$row->questionID] : null;
			array_push($data, $row);
		}
		return $data;
	}

	public function get_simple_exam_questions_by_response($examID, $responseID)
	{
		$sql = "SELECT DISTINCT r.questionID FROM classroom_exam_question_bank AS r 
				WHERE r.examID = ".$this->db->escape($examID)." AND r.active = 1 AND COALESCE(r.multipleAnswer,0) = 0";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function remove_exam($reqID)
	{
		$sql = "DELETE FROM classroom_exam WHERE examID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query;
	}

	public function get_classroom_exam_by_id($reqID)
	{
		$sql = "SELECT r.*, c.classNm, u.employee_name, u.username, d.durationNm, d2.durationNm AS graceDurationNm, COUNT(b.questionID) AS jml_soal, (duration * d.toSeconds) AS limit_time, (COALESCE(graceDuration,0) * COALESCE(d2.toSeconds,0)) AS limit_grace, (COALESCE(durationEach,0) * COALESCE(d3.toSeconds,0)) AS limit_pauli FROM classroom_exam AS r 
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN classroom AS c ON c.classID = r.classID
				LEFT JOIN durationtype AS d ON r.durationtypeID = d.durationtypeID
				LEFT JOIN durationtype AS d2 ON r.graceDurationType = d2.durationtypeID
				LEFT JOIN durationtype AS d3 ON r.durationEachType = d3.durationtypeID
				LEFT JOIN classroom_exam_question_bank AS b ON r.examID = b.examID
				WHERE r.examID = ".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function add_classroom_exam($data) {
		$this->db->insert("classroom_exam", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function update_classroom_exam($reqID, $data)
	{
		$this->db->where("examID", $reqID);
		$this->db->update("classroom_exam", $data);
	}

	public function add_question_category($data){
		$this->db->insert("classroom_question_category", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function add_question_bank($data) {
		$this->db->insert("classroom_exam_question_bank", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function add_answer($data) {
		$this->db->insert("classroom_exam_question_answer", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function copy_exam($examID, $classID, $userID)
	{
		$sql = "SELECT * FROM classroom_exam WHERE examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		$exam = $query->row();

		$data  = array( "categoryID" => null,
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
						"countdown" => $exam->countdown,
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
						"manualScoring" => (!isset($exam->manualScoring)) ? 0 : $exam->manualScoring,
						// "usePassword" => (!isset($usePassword)) ? 0 : $usePassword,
						// "pwd" => $pwd,
						"description" => $exam->description,
						"description2" => $exam->description2,
						"countdown" => $exam->countdown,
						"notifText" => $exam->notifText,
						"userID" => $userID,
						"last_update" => date('Y-m-d H:i'));
		$newExamID = $this->add_classroom_exam($data);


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
			$cateID = $this->add_question_category($data_c);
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
							"isNumeric" => $q->isNumeric,
							"isVertical" => $q->isVertical,
							"minVal" => $q->minVal,
							"maxVal" => $q->maxVal,
							"shuffleAnswer" =>(!isset($q->shuffleAnswer)) ? 0 : $q->shuffleAnswer,
							"multipleAnswer" => (!isset($q->multipleAnswer)) ? 0 : $q->multipleAnswer,
							"active" => (!isset($q->active)) ? 0 : $q->active,
							"last_update" => date('Y-m-d H:i'));
			$questionID = $this->add_question_bank($data_q);

			$sql3 = "SELECT * FROM classroom_exam_question_answer WHERE questionID = ".$this->db->escape($q->questionID);
			$query3 = $this->db->query($sql3);
			$answers = $query3->result();

			foreach ($answers as $a) {
				$data_a = array("questionID" => $questionID,
								"answerText" => $a->answerText,
								"isRightAnswer" => $a->isRightAnswer,
								"scoreVal" => $a->scoreVal,
								"scoreInt" => $a->scoreInt);
				$this->add_answer($data_a);
			}

		}

	}
}