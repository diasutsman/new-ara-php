<?php

/**
* 
*/
class Question_type_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `question_type` WHERE `questionTypeID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_hist_by_type($req){
		$query = $this->db->query("SELECT h.*, u.employee_name as name FROM `question_type` AS h JOIN user_web AS u ON h.userID = u.userID WHERE h.`questionTypeID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `question_type` WHERE `questionTypeID`=".$this->db->escape($req));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `question_type` AS f JOIN user_web as u on f.userID = u.userID");
		return $query->result();
	}

	public function get_active_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `question_type` AS f JOIN user_web as u on f.userID = u.userID WHERE f.active = 1");
		return $query->result();
	}

	public function get_type(){
		$query = $this->db->query("SELECT * FROM `question_type` WHERE active = 1");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("question_type",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("questionTypeID",$req);
		$this->db->update("question_type");
	}

	public function delete($req){
		$this->db->where("questionTypeID",$req);
		$this->db->delete("question_type");
	}
}