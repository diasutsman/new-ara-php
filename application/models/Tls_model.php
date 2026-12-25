<?php

/**
* 
*/
class Tls_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_type_by_id($req){
		$query = $this->db->query("SELECT * FROM `tls_dictionary` 
									WHERE tlsID=".$this->db->escape($req));
		return $query->result();
	}

	public function get_all_type(){
		$query = $this->db->query("SELECT * FROM `tls_dictionary`");
		return $query->result();
	}

	public function get_available_type(){
		$query = $this->db->query("SELECT * FROM `tls_dictionary`");
		return $query->row();
	}

	public function add($data){
		$this->db->insert("tls_dictionary",$data);
	}

	public function update($req,$data){
		$this->db->set($data);
		$this->db->where("tlsID",$req);
		$this->db->update("tls_dictionary");
	}

	public function delete($req){
		$this->db->where("tlsID",$req);
		$this->db->delete("tls_dictionary");
	}

}