<?php

/**
* 
*/
class Classroom_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_all_classroom($userID) {
		$sql = "SELECT r.*, u.employee_name, a.agrmntID  FROM classroom AS r 
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN classroom_agrmnt AS a ON r.classID = a.classID AND a.userID = ".$this->db->escape($userID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_all_req_classroom($userID, $active) {
		$sql = "SELECT r.*, u.employee_name, a.agrmntID  FROM classroom AS r 
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN classroom_agrmnt AS a ON r.classID = a.classID AND a.userID = ".$this->db->escape($userID)."
				WHERE r.active LIKE ".$this->db->escape($active);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_enrolled_active_classroom() {
		$sql = "SELECT r.*, u.employee_name, a.agrmntID FROM classroom AS r
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN classroom_agrmnt AS a ON r.classID = a.classID
				WHERE r.active = 1";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_all_active_classroom() {
		$sql = "SELECT r.* FROM classroom AS r
				WHERE r.active = 1";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_all_active_classroom2() {
		$sql = "SELECT r.* FROM classroom AS r
				WHERE r.active = 1";
		$query = $this->db->query($sql);
		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$sql2 = "SELECT e.*, jml_user_real, jml_user FROM classroom_exam AS e
					LEFT JOIN (
						SELECT examID, COUNT(userID) AS jml_user_real FROM classroom_exam_response
						WHERE COALESCE(autosave,0) = 0
						GROUP BY examID
					) AS r ON e.examID = r.examID
					LEFT JOIN (
						SELECT examID, COUNT(userID) AS jml_user FROM classroom_exam_response
						WHERE COALESCE(autosave,0) = 1
						GROUP BY examID
					) AS r2 ON e.examID = r2.examID
					WHERE active = 1 AND e.classID = ".$this->db->escape($row->classID)."
					ORDER BY e.examSeq ASC";
			$query2 = $this->db->query($sql2);
			$res2 = $query2->result();
			$row->exams = $res2;
			array_push($data, $row);
		}
		return $query->result();
	}

	public function get_all_active_classroom2_by_id($id) {
		$sql = "SELECT r.* FROM classroom AS r
				WHERE r.classID = ".$this->db->escape($id);
		$query = $this->db->query($sql);
		$row = $query->row();

		$sql2 = "SELECT e.*, dt.durationNm, dt.toSeconds, jml_user_real, jml_user FROM classroom_exam AS e
				JOIN durationtype AS dt ON e.durationTypeID = dt.durationTypeID
				LEFT JOIN (
					SELECT examID, COUNT(r.userID) AS jml_user_real FROM classroom_exam_response AS r
					JOIN user_web AS u ON r.userID = u.userID
					WHERE COALESCE(autosave,0) = 0 AND u.Position = 'Peserta' AND u.active = 1
					GROUP BY examID
				) AS r ON e.examID = r.examID
				LEFT JOIN (
					SELECT examID, COUNT(r.userID) AS jml_user FROM classroom_exam_response AS r
					JOIN user_web AS u ON r.userID = u.userID
					WHERE COALESCE(autosave,0) = 1 AND u.Position = 'Peserta' AND u.active = 1
					GROUP BY examID
				) AS r2 ON e.examID = r2.examID
				WHERE active = 1 AND e.classID = ".$this->db->escape($row->classID)."
				ORDER BY e.examSeq ASC";
		$query2 = $this->db->query($sql2);
		$res2 = $query2->result();
		$row->exams = $res2;

		return $row;
	}

	public function get_active_classroom($userID) {
		$sql = "SELECT r.*, u.employee_name, a.agrmntID FROM classroom AS r
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN classroom_agrmnt AS a ON r.classID = a.classID AND a.userID = ".$this->db->escape($userID)."
				WHERE r.active = 1";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_in_active_classroom($spv) {
		$query =$this->db->select()
						->from("classroom")
						->where("active",1)
						->where_in("classID",$spv)
						->get();
		return $query->result();
	}

	public function get_enrolled_users($id)
	{
		$sql = "SELECT d.detailID, d.classID, d.userID, u.username, u.position, u.nip, u.jabatan, u.unker, d.joinDt, d.active, u.employee_name, d.avgGrading FROM classroom_detail AS d 
				JOIN classroom AS r ON d.classID = r.classID
				JOIN user_web AS u ON d.userID = u.userID
				WHERE d.classID = ".$this->db->escape($id);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function clear_class($reqID)
	{
		$sql = "DELETE FROM classroom_exam_response WHERE examID IN
				(SELECT examID FROM classroom_exam WHERE classID=".$this->db->escape($reqID).")";
		$query = $this->db->query($sql);

		return $query;
	}

	public function reset_name($reqID)
	{
		$sql = "UPDATE user_web SET employee_name = 'Silahkan Isi', nip = '', jabatan = '', unker = '' WHERE userID IN
				(SELECT userID FROM classroom_detail WHERE classID=".$this->db->escape($reqID).")";
		$query = $this->db->query($sql);

		return $query;
	}

	public function add_classroom_exam($data) {
		$this->db->insert("classroom_exam", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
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

	public function add_exam_cate($data){
		$this->db->insert("classroom_exam_category", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function add_kompetensi($data){
		$this->db->insert("kompetensi", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function copy_class($reqID, $userID)
	{
		$sql4 = "SELECT * FROM classroom WHERE classID = ".$this->db->escape($reqID);
		$query4 = $this->db->query($sql4);
		$class = $query4->row();
		$dataClass  = array( "classNm" => $class->classNm." (Copy)",
			"info" => $class->info,
			"agreement" => $class->agreement,
			"startDt" => ($class->startDt == "") ? null : date('Y-m-d H:i:s', strtotime($class->startDt)),
			"endDt" => ($class->endDt == "") ? null : date('Y-m-d H:i:s', strtotime($class->endDt)),
			"active" => $class->active,
			"isPrivate" => $class->isPrivate,
			"userID" => $userID,
			"last_update" => date('Y-m-d H:i'));
		$newClassID = $this->add_classroom($dataClass);


		$sql6 = "SELECT * FROM kompetensi WHERE classID = ".$this->db->escape($reqID);
		$query6 = $this->db->query($sql6);
		$competencies = $query6->result();
		foreach ($competencies as $k) {
			$data_k = array("classID" => $newClassID,
							"kompetensiNm" => $k->kompetensiNm,
							"info" => $k->info,
							"standar" => $k->standar,
							"showKet" => $k->showKet,
							"kompetensiSeq" => $k->kompetensiSeq,
							"active" => $k->active,
							"last_update" => date('Y-m-d H:i'),
							"userID" => $userID);
			$this->add_kompetensi($data_k);
		}


		$sql5 = "SELECT * FROM classroom_exam_category WHERE classID = ".$this->db->escape($reqID);
		$query5 = $this->db->query($sql5);
		$categories = $query5->result();
		$cate = array();
		foreach ($categories as $c) {
			$data_c = array("classID" => $newClassID,
							"dict_categoryID" => $c->dict_categoryID,
							"categoryNm" => $c->categoryNm,
							"description" => $c->description,
							"typeGroup" => $c->typeGroup,
							"active" => $c->active,
							"last_update" => date('Y-m-d H:i'),
							"userID" => $userID);
			$newCateID = $this->add_exam_cate($data_c);
			$cate[$c->categoryID] = $newCateID;
		}


		$sql = "SELECT * FROM classroom_exam WHERE classID = ".$this->db->escape($reqID);
		$query = $this->db->query($sql);
		$resquery = $query->result();

		foreach ($resquery as $exam) {
			$data  = array( "categoryID" => (isset($cate[$exam->categoryID])) ? $cate[$exam->categoryID] : null,
				"classID" => $newClassID,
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
				"userID" => $userID,
				"last_update" => date('Y-m-d H:i'));
			$newExamID = $this->add_classroom_exam($data);


			$sql3 = "SELECT * FROM classroom_question_category WHERE examID = ".$this->db->escape($exam->examID);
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


			$sql2 = "SELECT * FROM classroom_exam_question_bank WHERE examID = ".$this->db->escape($exam->examID);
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

	public function remove_class($reqID)
	{
		$sql = "DELETE FROM classroom WHERE classID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query;
	}

	public function get_classroom_by_id($reqID)
	{
		$sql = "SELECT r.* FROM classroom AS r WHERE r.classID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function get_classroom_by_id2($reqID)
	{
		$sql = "SELECT r.* FROM classroom AS r WHERE r.classID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function add_classroom($data) {
		$this->db->insert("classroom", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function check_enroll_user_by_userID($classID, $userID)
	{
		$sql = "SELECT r.* FROM classroom_detail AS r WHERE r.classID=".$this->db->escape($classID)." AND r.userID = ".$this->db->escape($userID);
		$query = $this->db->query($sql);

		return ($query->row() != null) ? true : false;
	}

	public function enroll_users($data) {
		$this->db->insert("classroom_detail", $data);
	}

	public function remove_enrolled($detailID) {
		$sql = "DELETE FROM classroom_detail WHERE detailID=".$this->db->escape($detailID);
		$query = $this->db->query($sql);

		return $query;
	}

	public function update_classroom($reqID, $data)
	{
		$this->db->where("classID", $reqID);
		$this->db->update("classroom", $data);
	}

	public function get_all_classroom_datatable($start, $length, $search, $order_column, $order_dir, $active_filter = '1') {
		// Build WHERE clause
		$where = "";
		$bind_params = array();

		// Handle active filter
		if ($active_filter !== '%') {
			$where .= " AND r.active = " . $this->db->escape($active_filter);
		}

		// Add global search
		if (!empty($search)) {
			$where .= " AND (r.classNm LIKE ? OR r.info LIKE ?)";
			$search_term = "%" . $search . "%";
			$bind_params = array($search_term, $search_term);
		}

		// Get total records without filter
		$total_query = "SELECT COUNT(*) as total FROM classroom AS r WHERE 1=1";
		if ($active_filter !== '%') {
			$total_query .= " AND r.active = " . $this->db->escape($active_filter);
		}
		$total_result = $this->db->query($total_query)->row();
		$records_total = $total_result->total;

		// Get total records with filter
		$filtered_query = "SELECT COUNT(*) as total FROM classroom AS r WHERE 1=1" . $where;

		if (!empty($bind_params)) {
			$filtered_result = $this->db->query($filtered_query, $bind_params);
		} else {
			$filtered_result = $this->db->query($filtered_query);
		}
		$records_filtered = $filtered_result->row()->total;

		// Build ORDER BY clause
		$columns = array('r.classID', 'r.classNm', 'r.info', 'r.startDt', 'peserta_masuk', 'peserta_selesai', 'r.active');
		$order_by = "ORDER BY ";
		if ($order_column < count($columns)) {
			$order_by .= $columns[$order_column] . " " . $order_dir;
		} else {
			$order_by .= "r.classID DESC";
		}

		// Get data with pagination - fixed the WHERE clause placement
		$where_clause = ($active_filter !== '%') ? " WHERE r.active = " . $this->db->escape($active_filter) : " WHERE 1=1";

		$data_query = "SELECT r.*,
					   COALESCE(cd.peserta_masuk, 0) AS peserta_masuk,
					   COALESCE(cd2.peserta_selesai, 0) AS peserta_selesai
					   FROM classroom AS r
					   LEFT JOIN (
						   SELECT classID, COUNT(*) AS peserta_masuk
						   FROM classroom_detail
						   GROUP BY classID
					   ) AS cd ON r.classID = cd.classID
					   LEFT JOIN (
						   SELECT ce.classID, COUNT(DISTINCT cdr.userID) AS peserta_selesai
						   FROM classroom_exam_response AS cdr
						   JOIN classroom_exam AS ce ON cdr.examID = ce.examID
						   WHERE COALESCE(cdr.autosave, 0) = 0
						   GROUP BY ce.classID
					   ) AS cd2 ON r.classID = cd2.classID";

		// Add search WHERE conditions
		if (!empty($search)) {
			$data_query .= " WHERE 1=1" . $where;
		} else {
			$data_query .= $where_clause;
		}

		$data_query .= " " . $order_by . " LIMIT ?, ?";

		$bind_params[] = intval($start);
		$bind_params[] = intval($length);

		$data_result = $this->db->query($data_query, $bind_params);
		$data = $data_result->result();

		return array(
			'data' => $data,
			'records_total' => $records_total,
			'records_filtered' => $records_filtered
		);
	}

	public function get_active_classroom_data() {
		$data_query = "SELECT r.*,
					   COALESCE(cd.peserta_masuk, 0) AS peserta_masuk,
					   COALESCE(cd2.peserta_selesai, 0) AS peserta_selesai
					   FROM classroom AS r
					   LEFT JOIN (
						   SELECT classID, COUNT(*) AS peserta_masuk
						   FROM classroom_detail
						   GROUP BY classID
					   ) AS cd ON r.classID = cd.classID
					   LEFT JOIN (
						   SELECT ce.classID, COUNT(DISTINCT cdr.userID) AS peserta_selesai
						   FROM classroom_exam_response AS cdr
						   JOIN classroom_exam AS ce ON cdr.examID = ce.examID
						   WHERE COALESCE(cdr.autosave, 0) = 0
						   GROUP BY ce.classID
					   ) AS cd2 ON r.classID = cd2.classID
					   WHERE r.active = 1";

		$data_result = $this->db->query($data_query);
		return $data_result->result();
	}
}