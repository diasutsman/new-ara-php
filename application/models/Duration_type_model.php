<?php

/**
* 
*/
class Duration_type_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `durationtype` WHERE `durationTypeID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT * FROM `durationtype`");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `durationtype`");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("durationtype",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("durationTypeID",$req);
		$this->db->update("durationtype");
	}

	public function delete($req){
		$this->db->where("durationTypeID",$req);
		$this->db->delete("durationtype");
	}

}