<?php

/**
* 
*/
class Kompetensi_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_class($req){
		$query = $this->db->query("SELECT * FROM `kompetensi` WHERE `classID`=".$this->db->escape($req)." ORDER BY kompetensiSeq ASC");
		return $query->result();
	}

	public function get_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `kompetensi` WHERE `kompetensiID`=".$this->db->escape($req));
		return $query->result();
	}

	public function get_real_one_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `kompetensi` WHERE `kompetensiID`=".$this->db->escape($req));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `kompetensi` AS f JOIN user_web as u on f.userID = u.userID");
		return $query->result();
	}

	public function get_active_type(){
		$query = $this->db->query("SELECT f.*, u.employee_name FROM `kompetensi` AS f JOIN user_web as u on f.userID = u.userID WHERE f.active = 1");
		return $query->result();
	}

	public function get_type(){
		$query = $this->db->query("SELECT * FROM `kompetensi` WHERE active = 1");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("kompetensi",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("kompetensiID",$req);
		$this->db->update("kompetensi");
	}

	public function delete($req){
		$this->db->where("kompetensiID",$req);
		$this->db->delete("kompetensi");
	}

	public function copy_komp($kompetensiID, $classID, $userID)
	{
		$sql3 = "SELECT * FROM kompetensi WHERE kompetensiID = ".$this->db->escape($kompetensiID);
		$query3 = $this->db->query($sql3);
		$categories = $query3->result();

		foreach ($categories as $c) {
			$data_c = array("classID" => $classID,
							"kompetensiNm" => $c->kompetensiNm,
							"info" => $c->info,
							"showKet" => $c->showKet,
							"active" => $c->active,
							"last_update" => date('Y-m-d H:i'),
							"userID" => $userID);
			$this->add($data_c);
		}

	}
}