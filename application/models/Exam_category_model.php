<?php

/**
* 
*/
class Exam_category_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_class($req){
		$query = $this->db->query("SELECT c.*, d.categoryNm AS dict_categoryNm, COALESCE(r.ruleNm,'-') AS ruleNm FROM `classroom_exam_category` AS c LEFT JOIN result_dictionary_category AS d ON c.dict_categoryID = d.categoryID LEFT JOIN rule AS r ON c.ruleID = r.ruleID WHERE `classID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `classroom_exam_category` WHERE `categoryID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_real_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `classroom_exam_category` WHERE `categoryID`=".$this->db->escape($req));
		return $query->row();
	}

	public function get_real_one_type_by_group($classID, $groupType){
		$query = $this->db->query("SELECT * FROM `classroom_exam_category` WHERE classID = ".$this->db->escape($classID)." AND `typeGroup`=".$this->db->escape($groupType));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `classroom_exam_category` AS f JOIN user_web as u on f.userID = u.userID");
		return $query->result();
	}

	public function get_active_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `classroom_exam_category` AS f JOIN user_web as u on f.userID = u.userID WHERE f.active = 1");
		return $query->result();
	}

	public function get_type(){
		$query = $this->db->query("SELECT * FROM `classroom_exam_category` WHERE active = 1");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("classroom_exam_category",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("categoryID",$req);
		$this->db->update("classroom_exam_category");
	}

	public function delete($req){
		$this->db->where("categoryID",$req);
		$this->db->delete("classroom_exam_category");
	}

	public function copy_cate($categoryID, $classID, $userID)
	{
		$sql3 = "SELECT * FROM classroom_exam_category WHERE categoryID = ".$this->db->escape($categoryID);
		$query3 = $this->db->query($sql3);
		$categories = $query3->result();

		foreach ($categories as $c) {
			$data_c = array("classID" => $classID,
							"dict_categoryID" => $c->dict_categoryID,
							"categoryNm" => $c->categoryNm,
							"description" => $c->description,
							"typeGroup" => $c->typeGroup,
							"description" => $c->description,
							"active" => $c->active,
							"last_update" => date('Y-m-d H:i'),
							"userID" => $userID);
			$this->add($data_c);
		}

	}
}