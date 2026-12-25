<?php

/**
* 
*/
class Seq_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function add_seq($data) {
		$this->db->insert("classroom_exam_response_seq", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function add_detail_seq($data) {
		$this->db->insert("classroom_exam_response_detail_seq", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}
}