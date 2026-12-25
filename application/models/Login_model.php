<?php

/**
* 
*/
class Login_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	function check($username,$password){
		$query =$this->db->select()
				->from("user_web")
				->where("username",$username)
				->where("Position",POSITION_PESERTA)
				->get();
		if ($query->num_rows()>0) {
			$row = $query->row();
			if ($this->encryption->decrypt($row->password) == $password)
				return true;
			else
				return false;
		}
		else{
			return false;
		}
	}

	function checkNonPeserta($username,$password){
		$query =$this->db->select()
				->from("user_web")
				->where("username",$username)
				->where_in("Position",array(POSITION_ADMIN, POSITION_ASSESSOR))
				->get();
		if ($query->num_rows()>0) {
			$row = $query->row();
			if ($this->encryption->decrypt($row->password) == $password)
				return true;
			else
				return false;
		}
		else{
			return false;
		}
	}

	function getUserByUsername($username) {
		$query = $this->db->select()
						  ->from("user_web")
						  ->where("username", $username)
						  ->get();
		return $query->row();
	}
}