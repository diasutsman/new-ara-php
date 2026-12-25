<?php

/**
* 
*/
class Blast_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `blast_message` 
									WHERE blastID=".$this->db->escape($req));
		return $query->result();
	}

	public function get_one_by_id($req){
		$query = $this->db->query("SELECT * FROM `blast_message` 
									WHERE blastID=".$this->db->escape($req));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT b.*, u.employee_name FROM `blast_message` as b
									LEFT JOIN `user_web` as u on b.userID = u.userID
									ORDER BY b.blastID DESC");
		return $query->result();
	}

	public function get_all_unblast_sms(){
		$query = $this->db->query("SELECT b.*, u.employee_name, COALESCE(b.phone, u.phone) AS phone FROM `blast_message` as b
									LEFT JOIN `user_web` as u on b.userID = u.userID
									WHERE COALESCE(has_sent,0) = 0 AND COALESCE(sms,'') <> ''
									ORDER BY b.blastID ASC");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `blast_message`");
		return $query->row();
	}

	public function add($data){
		$this->db->insert("blast_message",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("blastID",$req);
		$this->db->update("blast_message");
	}


	public function update_unblast($data){
		$this->db->set($data);
		$this->db->where("has_sent",0);
		$this->db->update("blast_message");
	}

	public function delete($req){
		$this->db->where("blastID",$req);
		$this->db->delete("blast_message");
	}

}