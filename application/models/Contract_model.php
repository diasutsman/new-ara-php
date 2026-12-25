<?php

/**
* 
*/
class Contract_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `contract_master` WHERE `contractID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `contract_master` WHERE `contractID`=".$this->db->escape($req));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name, COALESCE(c.classNm,'-') AS classNm FROM `contract_master` AS f JOIN user_web as u on f.userID = u.userID JOIN classroom AS c ON f.classID = c.classID");
		return $query->result();
	}

	public function get_active_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `contract_master` AS f JOIN user_web as u on f.userID = u.userID WHERE f.active = 1");
		return $query->result();
	}

	public function get_type(){
		$query = $this->db->query("SELECT * FROM `contract_master` WHERE active = 1");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("contract_master",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("contractID",$req);
		$this->db->update("contract_master");
	}

	public function delete($req){
		$this->db->where("contractID",$req);
		$this->db->delete("contract_master");
	}
}