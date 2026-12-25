<?php

/**
* 
*/
class Request_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_all_request($userID, $stats) {
		$sql = "SELECT r.*, u.employee_name, bt.request_no AS no_perso FROM requests_activate AS r 
				JOIN user_web AS u ON r.userID = u.userID
				JOIN perso_requests AS bt ON r.requestID = bt.requestID
				WHERE r.stats LIKE ".$this->db->escape($stats)." AND r.userID=".$this->db->escape($userID);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_all_request_admin($stats) {
		$sql = "SELECT r.*, u.employee_name, bt.request_no AS no_perso FROM requests_activate AS r 
				JOIN user_web AS u ON r.userID = u.userID
				JOIN perso_requests AS bt ON r.requestID = bt.requestID
				WHERE r.stats LIKE ".$this->db->escape($stats);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report($userID, $stats, $sd, $ed) {
		$sql = "SELECT r.*, u.employee_name,  bt.request_no AS no_perso, ct.typeNm FROM requests_activate AS r 
				JOIN user_web AS u ON r.userID = u.userID
				JOIN perso_requests AS bt ON r.requestID = bt.requestID
				LEFT JOIN cert_type AS ct ON u.typeID = ct.typeID
				WHERE r.stats LIKE ".$this->db->escape($stats)." AND u.businessID LIKE ".$this->db->escape($userID)." AND r.request_date BETWEEN ".$this->db->escape(date('Y-m-d',strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d',strtotime($ed)));
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_all_request_stats($stats) {
		$sql = "SELECT r.*, bt.request_no AS no_perso, u.employee_name FROM requests_activate AS r JOIN perso_requests AS bt ON r.requestID = bt.requestID
				JOIN user_web AS u ON r.userID = u.userID
				WHERE r.stats LIKE ".$this->db->escape($stats);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function remove_request($reqID)
	{
		$sql = "DELETE FROM requests_activate WHERE requestID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query;
	}

	public function get_request_by_id($reqID)
	{
		$sql = "SELECT r.*, bt.request_no AS no_perso FROM requests_activate AS r JOIN perso_requests AS bt ON bt.requestID = r.perso_requestID WHERE r.requestID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query->row();
	}

	public function approve_request($reqID, $data) {
		$this->db->where("requestID", $reqID);
		$this->db->update("requests_activate", $data);
	}

	public function add_request($data) {
		$this->db->insert("requests_activate", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function update_request($reqID, $data)
	{
		$this->db->where("requestID", $reqID);
		$this->db->update("requests_activate", $data);
	}
}