<?php

/**
* 
*/
class Potential_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_user($userID, $classID){
		$query = $this->db->query("SELECT * FROM `user_potential` WHERE `userID`=".$this->db->escape($userID)." AND classID = ".$this->db->escape($classID));
		$res = $query->result();
		$data = array();
		foreach ($res as $row) {
			$data[$row->kompetensiID] = $row;
		}
		return $data;
	}

	public function add($data){
		$this->db->insert("user_potential",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("potentialID",$req);
		$this->db->update("user_potential");
	}

	public function delete($req){
		$this->db->where("potentialID",$req);
		$this->db->delete("user_potential");
	}

	public function delete_by_user($userID, $classID){
		$this->db->where("userID",$userID);
		$this->db->where("classID",$classID);
		$this->db->delete("user_potential");
	}
}