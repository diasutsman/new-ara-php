<?php

/**
* 
*/
class Mbti_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `mbti_dictionary` 
									WHERE mbtiID=".$this->db->escape($req));
		return $query->result();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT * FROM `mbti_dictionary`");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `mbti_dictionary`");
		return $query->row();
	}

	public function add($data){
		$this->db->insert("mbti_dictionary",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("mbtiID",$req);
		$this->db->update("mbti_dictionary");
	}

	public function delete($req){
		$this->db->where("mbtiID",$req);
		$this->db->delete("mbti_dictionary");
	}

}