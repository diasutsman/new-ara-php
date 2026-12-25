<?php

/**
* 
*/
class Spm_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `spm_dictionary` 
									WHERE spmID=".$this->db->escape($req));
		return $query->result();
	}

	public function get_type_by_value($value){
		$query = $this->db->query("SELECT * FROM `spm_dictionary` 
									WHERE ".$this->db->escape($value)." BETWEEN scale_min AND scale_max");
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT * FROM `spm_dictionary`");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `spm_dictionary`");
		return $query->row();
	}

	public function add($data){
		$this->db->insert("spm_dictionary",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("spmID",$req);
		$this->db->update("spm_dictionary");
	}

	public function delete($req){
		$this->db->where("spmID",$req);
		$this->db->delete("spm_dictionary");
	}

}