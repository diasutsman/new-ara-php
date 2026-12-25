<?php

/**
* 
*/
class Response_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_response($examID, $userID)
	{
		$sql = "SELECT r.*, u.employee_name, u.username, e.examTitle FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND r.userID = ".$this->db->escape($userID);
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function get_response_by_id($responseID)
	{
		$sql = "SELECT * FROM classroom_exam_response
				WHERE responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function get_response_by_class($classID)
	{
		$sql = "SELECT * FROM classroom_exam_response AS r 
				JOIN classroom_exam AS e ON r.examID = e.examID
				WHERE e.classID = ".$this->db->escape($classID);
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_one_response_by_id($responseID)
	{
		$sql = "SELECT r.*, u.employee_name, c.classNm 
				FROM classroom_exam_response AS r 
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom AS c ON e.classID = c.classID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function get_mapped_response($classID) {
		$sql = "SELECT r.*, u.employee_name, e.examTitle FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE e.classID = ".$this->db->escape($classID)." ORDER BY r.responseID ASC";
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$data[$row->userID][$row->examID] = $row;
		}
		return $data;
	}

	public function get_autosave($examID, $userID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND r.userID = ".$this->db->escape($userID)." AND autosave = 1";
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function check_autosave($examID, $userID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND r.userID = ".$this->db->escape($userID)." AND autosave = 1";
		$query = $this->db->query($sql);

		return ($query->row() != null) ? true : false;
	}

	public function get_users_by_exam($examID)
	{
		$sql = "SELECT DISTINCT u.*, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
					GROUP BY userID
				) AS r3 ON u.userID = r3.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
					GROUP BY userID
				)  AS r2 ON u.userID = r2.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND COALESCE(r.autosave, 0) = 0
				GROUP BY u.userID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_peserta_by_exam($examID)
	{
		$sql = "SELECT DISTINCT u.*, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
					GROUP BY userID
				) AS r3 ON u.userID = r3.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
					GROUP BY userID
				)  AS r2 ON u.userID = r2.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND COALESCE(r.autosave, 0) = 0 AND u.active = 1 AND u.Position = 'Peserta'
				GROUP BY u.userID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_progress_by_exam($examID)
	{
		$sql = "SELECT DISTINCT u.*, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
					GROUP BY userID
				) AS r3 ON u.userID = r3.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
					GROUP BY userID
				)  AS r2 ON u.userID = r2.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND COALESCE(r.autosave, 0) = 1
				GROUP BY u.userID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_progress_by_exam_peserta($examID)
	{
		$sql = "SELECT DISTINCT u.*, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
					GROUP BY userID
				) AS r3 ON u.userID = r3.userID
				LEFT JOIN (
					SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
					GROUP BY userID
				)  AS r2 ON u.userID = r2.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND COALESCE(r.autosave, 0) = 1 AND u.active = 1 AND u.Position = 'Peserta'
				GROUP BY u.userID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_latest_group_response($userID, $categoryID)
	{
		$sql = "SELECT u.employee_name, u.username, e.examID, e.examTitle, MAX(r.responseID) AS responseID FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE e.categoryID = ".$this->db->escape($categoryID)." AND r.userID = ".$this->db->escape($userID)."
				GROUP BY u.employee_name, u.username, e.examTitle";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_latest_group_response_by_type($userID, $classID, $groupType)
	{
		$sql = "SELECT u.employee_name, u.username, e.examID, e.examTitle, MAX(r.responseID) AS responseID FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom_exam_category AS c ON e.categoryID = c.categoryID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE c.typeGroup = ".$this->db->escape($groupType)." AND e.classID = ".$this->db->escape($classID)." AND r.userID = ".$this->db->escape($userID)."
				GROUP BY u.employee_name, u.username, e.examTitle
				ORDER BY e.examSeq ASC";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_latest_group_response_by_type_latest($userID, $classID, $groupType)
	{
		$sql = "SELECT u.employee_name, u.username, e.examID, e.examTitle, MAX(r.responseID) AS responseID, e.categoryID, c.dict_categoryID, c.ruleID FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom_exam_category AS c ON e.categoryID = c.categoryID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE c.typeGroup = ".$this->db->escape($groupType)." AND e.classID = ".$this->db->escape($classID)." AND r.userID = ".$this->db->escape($userID)."
				GROUP BY u.employee_name, u.username, e.examTitle
				ORDER BY responseDt DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function get_latest_group_response_by_type_latest_in($userID, $classID, $groupType)
	{
		$sql = "SELECT u.employee_name, u.username, e.examID, e.examTitle, MAX(r.responseID) AS responseID, e.categoryID, c.dict_categoryID, c.ruleID FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom_exam_category AS c ON e.categoryID = c.categoryID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE c.typeGroup IN (".$groupType.") AND e.classID = ".$this->db->escape($classID)." AND r.userID = ".$this->db->escape($userID)."
				GROUP BY u.employee_name, u.username, e.examTitle
				ORDER BY responseDt DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function get_latest_group_response_by_type_latest_all($classID, $groupType)
	{
		$sql = "SELECT u.employee_name, u.username, r.userID, e.examID, e.examTitle, MAX(r.responseID) AS responseID, e.categoryID, c.dict_categoryID, c.ruleID FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom_exam_category AS c ON e.categoryID = c.categoryID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE c.typeGroup = ".$this->db->escape($groupType)." AND e.classID = ".$this->db->escape($classID)." 
				GROUP BY u.employee_name, u.username, e.examTitle
				ORDER BY responseDt DESC";
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$data[$row->userID] = $row;
		}
		return $data;
	}

	public function get_report_list($userID)
	{
		$sql = "SELECT DISTINCT e.categoryID, c.categoryNm, u.userID FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom_exam_category AS c ON e.categoryID = c.categoryID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.userID = ".$this->db->escape($userID);
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_response_list($examID, $userID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle FROM viewActiveResponse as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND r.userID = ".$this->db->escape($userID);
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_response_list($examID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle FROM viewActiveResponse as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND COALESCE(autosave,0) = 0";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_response_list2($examID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle, e.recording FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.examID = ".$this->db->escape($examID)." AND COALESCE(autosave,0) = 0";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_response_list3($classID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE e.classID = ".$this->db->escape($classID)." AND COALESCE(autosave,0) = 0 AND COALESCE(e.stopGap,0) = 0 AND COALESCE(exportable, 0) = 1";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_special_report_path_list($classID)
	{
		$sql = "SELECT r.*, u.employee_name FROM special_report as r
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.classID = ".$this->db->escape($classID)." AND r.reportPath IS NOT NULL";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_report_path_list($classID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE e.classID = ".$this->db->escape($classID)." AND COALESCE(autosave,0) = 0 AND COALESCE(e.stopGap,0) = 0 AND r.reportPath IS NOT NULL";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_response_list_user($userID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle, e.classID, e.recording FROM viewActiveResponse as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.userID = ".$this->db->escape($userID)." AND COALESCE(autosave,0) = 0";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_response_list_user2($userID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle, e.classID, e.recording FROM classroom_exam_response as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.userID = ".$this->db->escape($userID)." AND COALESCE(autosave,0) = 0";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_open_response_list_user($userID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle, e.recording FROM viewActiveResponse as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.userID = ".$this->db->escape($userID)." AND COALESCE(autosave,0) = 0 AND e.openResult = 1";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_autosave_list_user($userID)
	{
		$sql = "SELECT r.*, u.employee_name, e.examTitle, e.classID, e.recording FROM viewActiveResponse as r
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.userID = ".$this->db->escape($userID)." AND COALESCE(autosave,0) = 1";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function get_all_attachment_response()
	{
		$sql = "SELECT d.*, u.employee_name, c.classNm FROM classroom_exam_response_detail AS d
				JOIN classroom_exam_response AS r ON d.responseID = r.responseID
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom AS c ON e.classID = c.classID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE d.questionTypeID = 5 AND c.active = 1 AND u.active = 1 AND d.answers <> ''";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_all_attachment_response2($classID)
	{
		$sql = "SELECT d.*, u.employee_name, c.classNm FROM classroom_exam_response_detail AS d
				JOIN classroom_exam_response AS r ON d.responseID = r.responseID
				JOIN classroom_exam AS e ON r.examID = e.examID
				JOIN classroom AS c ON e.classID = c.classID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE d.questionTypeID = 5 AND c.active = 1 AND u.active = 1 AND d.answers <> '' AND e.classID=".$this->db->escape($classID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_all_response_detail_plain($examID)
	{
		$sql = "SELECT d.*, a.answerText, a.scoreVal, a.scoreInt, r.userID FROM classroom_exam_response_detail as d
				JOIN classroom_exam_response as r on r.responseID = d.responseID
				JOIN classroom_exam_question_answer AS a ON d.answerID = a.answerID
				WHERE r.examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->userID][$row->questionID]))
				$data[$row->userID][$row->questionID] = $row;
		}
		return $data;
	}

	public function get_all_response_detail_plain_array($examID)
	{
		$sql = "SELECT d.*, a.answerText, a.scoreVal, r.userID FROM classroom_exam_response_detail as d
				JOIN classroom_exam_response as r on r.responseID = d.responseID
				JOIN classroom_exam_question_answer AS a ON d.answerID = a.answerID
				WHERE r.examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->userID][$row->questionID]))
				$data[$row->userID][$row->questionID] = array();
			array_push($data[$row->userID][$row->questionID], $row);
		}
		return $data;
	}

	public function get_response_detail_plain($examID, $responseID, $userID)
	{
		$sql = "SELECT a.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.isRightAnswer, b.questionSeq FROM classroom_exam_question_answer as a
				JOIN classroom_exam_question_bank as b on a.questionID = b.questionID
				LEFT JOIN classroom_exam_response_detail as r ON (r.answerID = a.answerID OR r.answers = a.scoreVal) AND r.responseID = ".$this->db->escape($responseID)."
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->questionID]))
				$data[$row->questionID] = array();
			array_push($data[$row->questionID], $row);
		}
		return $data;
	}

	public function get_response_detail_plain2($examID, $responseID, $userID)
	{
		$sql = "SELECT a.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.scoreVal, a.isRightAnswer, b.questionSeq, r.score FROM classroom_exam_question_answer as a
				JOIN classroom_exam_question_bank as b on a.questionID = b.questionID
				LEFT JOIN classroom_exam_response_detail as r ON (r.answerID = a.answerID OR r.answers = a.scoreVal) AND r.responseID = ".$this->db->escape($responseID)."
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			$data[$row->questionSeq] = $row;
		}
		return $data;
	}

	public function get_response_detail($examID, $responseID, $userID)
	{
		$sql = "SELECT a.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.isRightAnswer, r.score, r.detailID FROM classroom_exam_question_answer as a
				JOIN classroom_exam_question_bank as b on a.questionID = b.questionID
				LEFT JOIN classroom_exam_response_detail as r ON (r.answerID = a.answerID OR r.answers = a.scoreVal) AND r.responseID = ".$this->db->escape($responseID)."
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID)."
				UNION
				SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.isRightAnswer, r.score, r.detailID FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON (r.answerID = a.answerID OR r.answers = a.scoreVal)
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->questionID]))
				$data[$row->questionID] = array();
			array_push($data[$row->questionID], $row);
		}
		// print("<pre>".print_r($data, true)."</pre>");
		return $data;
	}

	public function get_response_detail_val($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.isRightAnswer, a2.scoreVal, r.score, r.detailID FROM classroom_exam_response_detail as r
				LEFT JOIN classroom_exam_question_answer as a ON r.answers = a.scoreVal AND r.questionID = a.questionID AND r.responseID = ".$this->db->escape($responseID)."
				LEFT JOIN classroom_exam_question_answer as a2 ON r.answerID = a2.answerID  AND r.responseID = ".$this->db->escape($responseID)."
				JOIN classroom_exam_question_bank as b on r.questionID = b.questionID
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->questionID]))
				$data[$row->questionID] = array();
			array_push($data[$row->questionID], $row);
		}
		// print("<pre>".print_r($data, true)."</pre>");
		return $data;
	}

	public function get_response_detail_new($examID, $responseID, $userID)
	{
		$sql = "SELECT a.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.isRightAnswer, r.detailID FROM classroom_exam_question_answer as a
				JOIN classroom_exam_question_bank as b on a.questionID = b.questionID
				LEFT JOIN classroom_exam_response_detail as r ON r.answerID = a.answerID AND r.responseID = ".$this->db->escape($responseID)."
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID)."
				UNION
				SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.isRightAnswer, r.detailID FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON r.answerID = a.answerID
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->questionID]))
				$data[$row->questionID] = array();
			array_push($data[$row->questionID], $row);
		}
		// print("<pre>".print_r($data, true)."</pre>");
		return $data;
	}

	public function get_autosave_detail($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, a.isRightAnswer FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON (r.answerID = a.answerID OR r.answers = a.scoreVal)
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID)." AND b.autosave = 1";
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->questionID]))
				$data[$row->questionID] = array();
			array_push($data[$row->questionID], $row);
		}
		return $data;
	}

	public function get_autosave_detail2($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, r.nama, r.tanggal, r.respon, 0 AS isRightAnswer FROM classroom_exam_response_detail as r 
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID)." AND b.autosave = 1";
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();

		foreach ($res as $row) {
			if (!isset($data[$row->questionID]))
				$data[$row->questionID] = array();
			array_push($data[$row->questionID], $row);
		}
		return $data;
	}

	public function get_response_detail2($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, a.isRightAnswer FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON (r.answerID = a.answerID OR r.answers = a.scoreVal) AND r.responseID = ".$this->db->escape($responseID)."
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE b.examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_response_detail2_new($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, a.isRightAnswer FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON r.answerID = a.answerID AND r.responseID = ".$this->db->escape($responseID)."
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE b.examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_response_detail3($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, a.isRightAnswer FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON (r.answerID = a.answerID OR r.answers = a.scoreVal) 
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE r.responseID = ".$this->db->escape($responseID)." AND b.examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_response_detail3_new($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, a.isRightAnswer FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON r.answerID = a.answerID 
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE r.responseID = ".$this->db->escape($responseID)." AND b.examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_response_detail4($responseID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, a.isRightAnswer FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON r.answerID = a.answerID
				WHERE r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_response_detail5($examID, $responseID, $userID)
	{
		$sql = "SELECT r.questionID, r.responseID, r.answerID, r.answers, r.reasons, a.isRightAnswer FROM classroom_exam_response_detail as r 
				LEFT JOIN  classroom_exam_question_answer as a ON r.answers = a.scoreVal AND r.questionID = a.questionID AND r.responseID = ".$this->db->escape($responseID)."
				JOIN classroom_exam_response as b on r.responseID = b.responseID 
				WHERE b.examID = ".$this->db->escape($examID)." AND r.responseID = ".$this->db->escape($responseID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report($responseID)
	{
		$sql = "SELECT c.categoryID, COALESCE(c.categoryNm,'-') AS categoryNm, a.scoreVal, COUNT(a.scoreVal) AS jmlScore FROM classroom_exam_response_detail as r
				LEFT JOIN classroom_exam_question_answer as a ON r.answerID = a.answerID
				LEFT JOIN classroom_exam_question_bank AS b ON a.questionID = b.questionID
				LEFT JOIN classroom_question_category AS c ON b.categoryID = c.categoryID
				WHERE r.responseID = ".$this->db->escape($responseID)." AND b.questionTypeID IN (1,10)
				GROUP BY a.scoreVal";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report2($responseID)
	{
		$sql = "SELECT a.scoreVal, COUNT(a.scoreVal) AS jmlScore FROM classroom_exam_response_detail as r
				JOIN classroom_exam_question_answer as a ON r.answerID = a.answerID
				JOIN classroom_exam_question_bank AS b ON a.questionID = b.questionID
				WHERE r.responseID = ".$this->db->escape($responseID)." AND b.questionTypeID IN (1,10)
				GROUP BY a.scoreVal";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report_all($classID, $groupType)
	{
		$sql = "SELECT s.userID, c.categoryID, COALESCE(c.categoryNm,'-') AS categoryNm, a.scoreVal, COUNT(a.scoreVal) AS jmlScore FROM classroom_exam_response_detail as r
				JOIN classroom_exam_response AS s ON r.responseID = s.responseID
				JOIN classroom_exam AS e ON s.examID = e.examID
				LEFT JOIN classroom_exam_category AS ec ON e.categoryID = ec.categoryID
				LEFT JOIN classroom_exam_question_answer as a ON r.answerID = a.answerID OR r.answers = a.scoreVal
				LEFT JOIN classroom_exam_question_bank AS b ON a.questionID = b.questionID
				LEFT JOIN classroom_question_category AS c ON b.categoryID = c.categoryID
				WHERE ec.typeGroup = ".$this->db->escape($groupType)." AND e.classID = ".$this->db->escape($classID)." AND b.questionTypeID IN (1,10)
				GROUP BY s.userID, a.scoreVal";
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$data[$row->userID][$row->scoreVal] = $row;
		}
		return $data;
	}

	public function get_report_category($responseID, $categoryID)
	{
		$sql = "SELECT c.categoryID, COALESCE(c.categoryNm,'-') AS categoryNm, a.scoreVal, COUNT(a.scoreVal) AS jmlScore, SUM(a.scoreInt) AS jmlInt FROM classroom_exam_response_detail as r
				LEFT JOIN classroom_exam_question_answer as a ON r.answerID = a.answerID OR r.answers = a.scoreVal
				LEFT JOIN classroom_exam_question_bank AS b ON a.questionID = b.questionID
				LEFT JOIN classroom_question_category AS c ON b.categoryID = c.categoryID
				WHERE r.responseID = ".$this->db->escape($responseID)." AND c.categoryID = ".$this->db->escape($categoryID)." AND b.questionTypeID IN (1,10)
				GROUP BY a.scoreVal";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report_category3($responseID)
	{
		$sql = "SELECT c.categoryID, COALESCE(c.categoryNm,'-') AS categoryNm, a.scoreVal, COUNT(a.scoreVal) AS jmlScore, SUM(a.scoreInt) AS jmlInt 
				FROM classroom_exam_response_detail as r
				LEFT JOIN classroom_exam_question_answer as a ON r.answerID = a.answerID
				LEFT JOIN classroom_exam_question_bank AS b ON a.questionID = b.questionID
				LEFT JOIN classroom_question_category AS c ON b.categoryID = c.categoryID
				WHERE r.responseID = ".$this->db->escape($responseID)." AND b.questionTypeID IN (1,10)
				GROUP BY a.scoreVal";
				// echo $sql;
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report_category4($responseID)
	{
		$sql = "SELECT b.questionCaption, COUNT(a.scoreVal) AS jmlScore, SUM(a.scoreInt) AS jmlInt 
				FROM classroom_exam_response_detail as r
				LEFT JOIN classroom_exam_question_answer as a ON r.answerID = a.answerID
				LEFT JOIN classroom_exam_question_bank AS b ON a.questionID = b.questionID
				LEFT JOIN classroom_question_category AS c ON b.categoryID = c.categoryID
				WHERE r.responseID = ".$this->db->escape($responseID)." AND b.questionTypeID IN (1,10)
				GROUP BY b.questionCaption";
				// echo $sql;
		$query = $this->db->query($sql);
		$data = array();
		$res = $query->result();
		foreach ($res as $row) {
			$data[$row->questionCaption] = $row->jmlInt;
		}
		return $data;
	}

	public function get_report_category2($responseID, $categoryID)
	{
		$sql = "SELECT c.categoryID, COALESCE(c.categoryNm,'-') AS categoryNm, a.scoreVal, COUNT(a.scoreVal) AS jmlScore FROM classroom_exam_response_detail as r
				JOIN classroom_exam_question_answer as a ON r.answerID = a.answerID
				JOIN classroom_exam_question_bank AS b ON a.questionID = b.questionID
				JOIN classroom_question_category AS c ON b.categoryID = c.categoryID
				WHERE r.responseID = ".$this->db->escape($responseID)." AND c.categoryID = ".$this->db->escape($categoryID)." AND b.questionTypeID IN (1,10)
				GROUP BY a.scoreVal";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_int_chart($classID, $userID)
	{
		$sql = "SELECT * FROM int_graph
				WHERE classID = ".$this->db->escape($classID)." AND userID = ".$this->db->escape($userID);
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function add_response($data) {
		$this->db->insert("classroom_exam_response", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function add_detail_response($data) {
		$this->db->insert("classroom_exam_response_detail", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function add_records_response($data) {
		$this->db->insert("classroom_exam_response_records", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function update_classroom_exam_response($reqID, $data)
	{
		$this->db->where("responseID", $reqID);
		$this->db->update("classroom_exam_response", $data);
	}

	public function update_classroom_exam_response_detail($reqID, $data)
	{
		$this->db->where("detailID", $reqID);
		$this->db->update("classroom_exam_response_detail", $data);
	}

	public function disabled_timer_response($userID, $examID, $data)
	{
		$this->db->where("userID", $userID);
		$this->db->where("examID", $examID);
		$this->db->update("classroom_exam_response", $data);
	}

	public function clear_response($responseID)
	{
		$sql = "DELETE FROM classroom_exam_response_detail WHERE responseID=".$this->db->escape($responseID);
		$query = $this->db->query($sql);

		return $query;
	}

	public function clear_response_question($responseID, $questionID)
	{
		$sql = "DELETE FROM classroom_exam_response_detail WHERE responseID=".$this->db->escape($responseID)." AND questionID = ".$this->db->escape($questionID);
		$query = $this->db->query($sql);

		return $query;
	}

	public function reset_response($responseID, $elapsed)
	{
		$sql = "UPDATE classroom_exam_response SET autosave = 1, elapsed = '".$elapsed."' WHERE responseID=".$this->db->escape($responseID);
		$this->db->query($sql);
	}

	public function remove_response($responseID)
	{
		$sql = "DELETE FROM classroom_exam_response_detail WHERE responseID=".$this->db->escape($responseID);
		$this->db->query($sql);
		$sql = "DELETE FROM classroom_exam_response_detail_seq WHERE responseID=".$this->db->escape($responseID);
		$this->db->query($sql);
		$sql = "DELETE FROM classroom_exam_response_seq WHERE responseID=".$this->db->escape($responseID);
		$this->db->query($sql);
		$sql = "DELETE FROM classroom_exam_response WHERE responseID=".$this->db->escape($responseID);
		$this->db->query($sql);
	}

	public function clear_autosave($examID, $userID)
	{
		$sql = "DELETE FROM classroom_exam_response_detail WHERE responseID IN (
					SELECT responseID FROM classroom_exam_response
					WHERE userID = ".$this->db->escape($userID)." AND autosave = 1 AND examID = ".$this->db->escape($examID)."
				)";
		$query = $this->db->query($sql);

		$sql = "DELETE FROM classroom_exam_response_detail_seq WHERE responseID IN (
					SELECT responseID FROM classroom_exam_response
					WHERE userID = ".$this->db->escape($userID)." AND autosave = 1 AND examID = ".$this->db->escape($examID)."
				)";
		$query = $this->db->query($sql);

		$sql = "DELETE FROM classroom_exam_response_seq WHERE responseID IN (
					SELECT responseID FROM classroom_exam_response
					WHERE userID = ".$this->db->escape($userID)." AND autosave = 1 AND examID = ".$this->db->escape($examID)."
				)";
		$query = $this->db->query($sql);

		$sql = "DELETE FROM classroom_exam_response 
				WHERE userID = ".$this->db->escape($userID)." AND autosave = 1 AND examID = ".$this->db->escape($examID);
		$query = $this->db->query($sql);
	}

	public function add_special_report($data) {
		$this->db->insert("special_report", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function clear_special_report($classID, $userID, $method)
	{
		$sql = "DELETE FROM special_report WHERE classID=".$this->db->escape($classID)." AND userID = ".$this->db->escape($userID)." AND method = ".$this->db->escape($method);
		$this->db->query($sql);
	}

	public function add_int_chart($data) {
		$this->db->insert("int_graph", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function clear_int_chart($classID, $userID)
	{
		$sql = "DELETE FROM int_graph WHERE classID=".$this->db->escape($classID)." AND userID = ".$this->db->escape($userID);
		$this->db->query($sql);
	}
}