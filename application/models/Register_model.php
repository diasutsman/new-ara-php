<?php

/**
* 
*/
class Register_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	function add_data($data) {
		// $data2 = array("typeNm" => $data["typeNm"],
		// 			   "address" => $data["address"],
		// 			   "city" => $data["kota"],
		// 			   "province" => $data["provinsi"],
		// 			   "active" => 0,
		// 			   "last_update" => date('Y-m-d H:i'));
		
		// // Insert Data
		// $this->db->insert('cert_type', $data2);
		// $typeID = $this->db->insert_id();

		$data3 = array("userID" => $this->generateID(),
					   "username" => $data["username"],
					   "password" => $data["password"],
					   "employee_name" => $data["employee_name"],
					   "position" => "Peserta",
					   "jenis_peserta" => $data["jenis_peserta"],
					   "nama_lembaga" =>  $data["nama_lembaga"],
					   "kode_organisasi" => $data["kode_organisasi"],
					   "email" => $data["email"],
					   "kota" => $data["kota"],
					   "provinsi" => $data["provinsi"],
					   "phone" => $data["phone"],
					   "active" => 0,
					   "last_update" => date('Y-m-d H:i'));
		// Insert Data
		$this->db->insert('user_web', $data3);

	}

	public function generateID() {
		$query = $this->db->query("SELECT RIGHT(userID, 7) AS ID FROM user_web ORDER BY userID desc");
		$row = $query->row();
		if ($row != null) {
			$id = (int)$row->ID + 1;
			return "US".str_pad($id, 7, "0", STR_PAD_LEFT);
		} else {
			$id = 1;
			return "US".str_pad($id, 7, "0", STR_PAD_LEFT);
		}
	}

	public function check_username($username)
	{
		$query = $this->db->query("SELECT * FROM user_web WHERE username = ".$this->db->escape($username));
		$row = $query->row();
		return ($row != null) ? true : false;
	}
}