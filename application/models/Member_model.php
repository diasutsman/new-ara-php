<?php

/**
* 
*/
class Member_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_all_account(){
		$query = $this->db->query("SELECT u.userID, u.empID, u.username, u.nama, u.roleID, r.roleNm, 
									CASE e.gender
									WHEN 'L' THEN 'Pria'
									WHEN 'P' THEN 'Wanita'
									END AS gender, 
									e.email, e.nohp, 
									CASE 
									WHEN u.active = 1 THEN 'Active'
									ELSE 'Not Active'
									END AS active, u.active as activeVal from users as u
									JOIN employee AS e ON u.empID = e.empID
									JOIN role AS r ON u.roleID = r.roleID");
		return $query->result();
	}

	public function update($data,$userID){
		$data1 = array("username" => $data["username"],
					   "nama" => $data["nama"],
					   "roleID" => $data["roleID"],
					   "active" => $data["active"]);
		$data2 = array("empNm" => $data["nama"],
					   "address" => $data["address"],
					   "gender" => $data["gender"],
					   "nohp" => $data["nohp"],
					   "email" => $data["email"]);
		// Update First User
		$this->db->set($data1);
		$this->db->where("userID",$userID);
		$this->db->update("users");

		// Get Employee ID
		$query = $this->db->query("SELECT empID FROM users WHERE userID=".$this->db->escape($userID));
		$empID = $query->row()->empID;

		// Update Employee
		$this->db->set($data2);
		$this->db->where("empID",$empID);
		$this->db->update("employee");
	}

	public function updatePass($data,$userID){
		// Update First User
		$this->db->set($data);
		$this->db->where("userID",$userID);
		$this->db->update("users");
	}

	public function get_account_update($data){
		$query = $this->db->query("SELECT u.userID, u.empID, u.username, u.nama, u.roleID, r.roleNm, COALESCE(e.address,'-') AS address, e.gender, e.email, e.nohp, 
									CASE 
									WHEN u.active = 1 THEN 'Active'
									ELSE 'Not Active'
									END AS active, u.active, u.fcmToken as activeVal from users as u
									JOIN employee AS e ON u.empID = e.empID
									JOIN role AS r ON u.roleID = r.roleID WHERE u.userID =".$this->db->escape($data));
		return $query->result();
	}

	public function get_account_row($data){
		$query = $this->db->query("SELECT u.userID, u.empID, u.username, u.nama, u.roleID, r.roleNm, COALESCE(e.address,'-') AS address, e.gender, e.email, e.nohp, 
									CASE 
									WHEN u.active = 1 THEN 'Active'
									ELSE 'Not Active'
									END AS active, u.active, u.fcmToken as activeVal, fcmToken from users as u
									JOIN employee AS e ON u.empID = e.empID
									JOIN role AS r ON u.roleID = r.roleID WHERE u.userID =".$this->db->escape($data));
		return $query->row();
	}

	public function delete_member($userID) {
		// Delete User
		$this->db->where("userID", $userID);
		$this->db->delete("users");

		// Get Employee ID
		$query = $this->db->query("SELECT empID FROM users WHERE userID = ".$this->db->escape($userID));
		$empID = $query->row()->empID;

		// Delete Employee
		$this->db->where("empID", $empID);
		$this->db->delete("employee");
	}

	public function add($data){
		
		$data2 = array("empNm" => $data["nama"],
					   "address" => $data["address"],
					   "gender" => $data["gender"],
					   "nohp" => $data["nohp"],
					   "email" => $data["email"]);
		
		// Insert Data
		$this->db->insert('employee', $data2);

		// Get EmployeeID 
		$query = $this->db->query("SELECT MAX(empID) AS empID FROM employee");
		$empID = $query->row()->empID;

		$data1 = array("username" => $data["username"],
						"pwd" => $data["pwd"],
					   "nama" => $data["nama"],
					   "roleID" => $data["roleID"],
					   "active" => $data["active"],
					   "empID" => $empID);
		$this->db->insert('users',$data1);

	}
}