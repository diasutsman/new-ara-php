<?php

/**
* 
*/
class Answer_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_agrmnt_by_id($classID, $userID)
	{
		$sql = "SELECT * FROM classroom_agrmnt
				WHERE classID = ".$this->db->escape($classID)." AND userID = ".$this->db->escape($userID);
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function get_right_answer_by_question($reqID)
	{
		$sql = "SELECT answerID FROM classroom_exam_question_answer 
				WHERE questionID = ".$this->db->escape($reqID)." AND isRightAnswer = 1";
		$query = $this->db->query($sql);
		$res = $query->result();

		$data = array();
		foreach ($res as $row) {
			array_push($data, $row->answerID);
		}
		return $data;
	}

	public function get_right_answer_by_question2($reqID)
	{
		$sql = "SELECT answerID, seq FROM classroom_exam_question_answer 
				WHERE questionID = ".$this->db->escape($reqID)." AND isRightAnswer = 1";
		$query = $this->db->query($sql);
		$res = $query->result();

		$data = array();
		$data2 = array();
		foreach ($res as $row) {
			array_push($data, $row->answerID);
			array_push($data2, $row->seq);
		}
		return array("ans" => $data, "seq" => $data2);
	}

	public function get_right_answer_by_question_val2($reqID)
	{
		$sql = "SELECT answerID, seq, scoreVal FROM classroom_exam_question_answer 
				WHERE questionID = ".$this->db->escape($reqID)." AND isRightAnswer = 1
				ORDER BY seq ASC";
		$query = $this->db->query($sql);
		$res = $query->result();

		$data = array();
		$data2 = array();
		$data3 = array();
		foreach ($res as $row) {
			array_push($data, $row->answerID);
			array_push($data3, $row->scoreVal);
			array_push($data2, $row->seq);
		}
		return array("ans" => $data, "seq" => $data2, "val" => $data3);
	}

	public function get_answer_by_id($answerID)
	{
		$sql = "SELECT * FROM classroom_exam_question_answer 
				WHERE answerID = ".$this->db->escape($answerID);
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function get_question_by_id($questionID)
	{
		$sql = "SELECT * FROM classroom_exam_question_bank 
				WHERE questionID = ".$this->db->escape($questionID);
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function add_answer($data) {
		$this->db->insert("classroom_exam_question_answer", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function update_answer($reqID, $data)
	{
		$this->db->where("answerID", $reqID);
		$this->db->update("classroom_exam_question_answer", $data);
	}

	public function clear_answers($questionID)
	{
		$sql = "DELETE FROM classroom_exam_question_answer WHERE questionID=".$this->db->escape($questionID);
		$query = $this->db->query($sql);

		return $query;
	}
}