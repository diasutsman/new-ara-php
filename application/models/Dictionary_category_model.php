<?php

/**
* 
*/
class Dictionary_category_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT n.* FROM `result_dictionary_category` AS n
									WHERE n.categoryID=".$this->db->escape($req));
		return $query->result();
	}

	public function get_one_by_id($req){
		$query = $this->db->query("SELECT n.* FROM `result_dictionary_category` AS n
									WHERE n.categoryID=".$this->db->escape($req));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT n.* FROM `result_dictionary_category` AS n");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `result_dictionary_category`");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("result_dictionary_category",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("categoryID",$req);
		$this->db->update("result_dictionary_category");
	}

	public function delete($req){
		$this->db->where("categoryID",$req);
		$this->db->delete("result_dictionary_category");
	}

}