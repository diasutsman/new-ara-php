<?php

/**
* 
*/
class Rule_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `rule` WHERE `ruleID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_rule_by_type($req){
		$query = $this->db->query("SELECT h.*, u.employee_name as name FROM `rule` AS h JOIN user_web AS u ON h.userID = u.userID WHERE h.`ruleID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `rule` WHERE `ruleID`=".$this->db->escape($req));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `rule` AS f JOIN user_web as u on f.userID = u.userID");
		return $query->result();
	}

	public function get_active_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `rule` AS f JOIN user_web as u on f.userID = u.userID WHERE f.active = 1");
		return $query->result();
	}

	public function get_type(){
		$query = $this->db->query("SELECT * FROM `rule` WHERE active = 1");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("rule",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("ruleID",$req);
		$this->db->update("rule");
	}

	public function delete($req){
		$this->db->where("ruleID",$req);
		$this->db->delete("rule");
	}
}