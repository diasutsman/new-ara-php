<?php

/**
* 
*/
class Agrmnt_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function add_agrmnt($data) {
		$this->db->insert("classroom_agrmnt", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function update_answer($reqID, $data)
	{
		$this->db->where("agrmntID", $reqID);
		$this->db->update("classroom_agrmnt", $data);
	}

	public function clear_answers($agrmntID)
	{
		$sql = "DELETE FROM classroom_agrmnt WHERE agrmntID=".$this->db->escape($agrmntID);
		$query = $this->db->query($sql);

		return $query;
	}
}