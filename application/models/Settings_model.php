<?php

/**
* 
*/
class Settings_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_setting(){
		$query = $this->db->query("SELECT * FROM `settings` LIMIT 1");
		return $query->row();
	}

	public function update($data){
		$this->db->set($data);
		$this->db->where("settingID",1);
		$this->db->update("settings");
	}
}