<?php

/**
* 
*/
class Dictionary_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `result_dictionary` 
									WHERE dictID=".$this->db->escape($req));
		return $query->result();
	}

	public function get_dict_by_category($categoryID){
		$query = $this->db->query("SELECT d.*, m.categoryNm FROM `result_dictionary`  as d
									LEFT JOIN `result_dictionary_category` as m on d.categoryID = m.categoryID
									WHERE d.categoryID=".$this->db->escape($categoryID));
		return $query->result();
	}

	public function get_dict_by_category_and_result($categoryID, $result){
		$query = $this->db->query("SELECT d.*, m.categoryNm FROM `result_dictionary`  as d
									LEFT JOIN `result_dictionary_category` as m on d.categoryID = m.categoryID
									WHERE d.categoryID=".$this->db->escape($categoryID)." AND d.overall_res = ".$this->db->escape($result));
		return $query->row();
	}

	public function get_dict_by_category_and_desc($categoryID, $desc, $result){
		$query = $this->db->query("SELECT d.*, m.categoryNm FROM `result_dictionary`  as d
									LEFT JOIN `result_dictionary_category` as m on d.categoryID = m.categoryID
									WHERE d.categoryID=".$this->db->escape($categoryID)." AND d.overall_res = ".$this->db->escape($result)." AND d.description1 LIKE ".$this->db->escape("%".$desc."%"));
		return $query->row();
	}

	public function get_mbti_by_code($mbtiCode){
		$query = $this->db->query("SELECT * FROM `mbti_dictionary`
									WHERE mbtiCode =".$this->db->escape($mbtiCode));
		return $query->row();
	}

	public function get_lsq_by_code($lsqCode){
		$query = $this->db->query("SELECT * FROM `lsq_dictionary`
									WHERE lsqCode =".$this->db->escape($lsqCode));
		return $query->row();
	}

	public function get_tls_by_code_and_level($tlsCode, $levels){
		$query = $this->db->query("SELECT * FROM `tls_dictionary`
									WHERE tlsCode =".$this->db->escape($tlsCode)." AND levels = ".$this->db->escape($levels));
		return $query->row();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT n.*, m.categoryNm FROM `result_dictionary` as n
									LEFT JOIN `result_dictionary_category` as m on n.categoryID = m.categoryID");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `result_dictionary`");
		return $query->row();
	}

	public function add($data){
		$this->db->insert("result_dictionary",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("dictID",$req);
		$this->db->update("result_dictionary");
	}

	public function delete($req){
		$this->db->where("dictID",$req);
		$this->db->delete("result_dictionary");
	}

}