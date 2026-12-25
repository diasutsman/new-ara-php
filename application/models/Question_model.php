<?php

/**
* 
*/
class Question_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_question_by_id($reqID)
	{
		$sql = "SELECT * FROM classroom_exam_question_bank 
				WHERE questionID = ".$this->db->escape($reqID)."
				ORDER BY questionSeq ASC";
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function get_answer_by_questions($questionID)
	{
		$sql = "SELECT r.*
				FROM classroom_exam_question_answer AS r 
				WHERE r.questionID = ".$this->db->escape($questionID)."
				ORDER BY answerID ASC";
		$query = $this->db->query($sql);

		return $query->result();
	}

	public function add_question_bank($data) {
		$this->db->insert("classroom_exam_question_bank", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function update_question_bank($reqID, $data)
	{
		$this->db->where("questionID", $reqID);
		$this->db->update("classroom_exam_question_bank", $data);
	}

	public function remove_question($reqID)
	{
		$sql = "DELETE FROM classroom_exam_question_bank WHERE questionID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query;
	}
}