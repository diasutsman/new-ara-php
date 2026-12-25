<?php

/**
* 
*/
class Question_category_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_exam($req){
		$query = $this->db->query("SELECT * FROM `classroom_question_category` WHERE `examID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `classroom_question_category` WHERE `categoryID`=".$this->db->escape($req));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `classroom_question_category` AS f JOIN user_web as u on f.userID = u.userID");
		return $query->result();
	}

	public function get_active_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `classroom_question_category` AS f JOIN user_web as u on f.userID = u.userID WHERE f.active = 1");
		return $query->result();
	}

	public function get_type(){
		$query = $this->db->query("SELECT * FROM `classroom_question_category` WHERE active = 1");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("classroom_question_category",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("categoryID",$req);
		$this->db->update("classroom_question_category");
	}

	public function delete($req){
		$this->db->where("categoryID",$req);
		$this->db->delete("classroom_question_category");
	}
}