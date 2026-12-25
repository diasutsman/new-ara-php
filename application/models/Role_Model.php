<?php

/**
* 
*/
class Role_Model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_role(){
		$query = $this->db->query("SELECT roleID, roleNm FROM role");
		return $query->result();
	}
}