<?php

/**
* 
*/
class Tkd_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `tkd_dictionary` 
									WHERE tkdID=".$this->db->escape($req));
		return $query->result();
	}

	public function get_type_by_value_grup($value, $grup){
		$query = $this->db->query("SELECT * FROM `tkd_dictionary` 
									WHERE ".$this->db->escape($value)." BETWEEN subtes_min AND subtes_max AND grup = ".$this->db->escape($grup));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT * FROM `tkd_dictionary`");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `tkd_dictionary`");
		return $query->row();
	}

	public function add($data){
		$this->db->insert("tkd_dictionary",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("tkdID",$req);
		$this->db->update("tkd_dictionary");
	}

	public function delete($req){
		$this->db->where("tkdID",$req);
		$this->db->delete("tkd_dictionary");
	}

}