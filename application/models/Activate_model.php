<?php

/**
* 
*/
class Activate_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_activate_log($userID){
		$query = $this->db->query("SELECT pc.no_identitas, pc.mode, c.typeNm AS pengguna, c.typeCode AS kode_pengguna, c.address, c.province, c.city, c.no_pks, c.dukcapil, ra.request_no AS activate_no, pc.manifest, pc.pcid, pr.request_no, pc.activate, b.businessCode AS kode_produsen, b.businessNm AS produsen, a.latitude, a.langitude, a.activate_date  FROM perso_card AS pc
				JOIN perso_requests AS pr ON pc.requestID = pr.requestID
				JOIN requests_activate AS ra ON pr.requestID = ra.perso_requestID
				JOIN activate AS a ON a.sam_number = pc.no_identitas AND a.token = ra.token
				JOIN user_web AS u ON pr.userID = u.userID
				JOIN business_type AS b ON u.businessID = b.businessID
				JOIN user_web AS u2 ON ra.userID = u2.userID
				JOIN cert_type AS c ON u2.typeID = c.typeID
				WHERE ra.userID = ".$this->db->escape($userID));
		return $query->result();
	}

	public function get_activate_log_produsen($userID){
		$query = $this->db->query("SELECT pc.no_identitas, pc.mode, c.typeNm AS pengguna, c.typeCode AS kode_pengguna, c.address, c.province, c.city, c.no_pks, c.dukcapil, ra.request_no AS activate_no, pc.manifest, pc.pcid, pr.request_no, pc.activate, b.businessCode AS kode_produsen, b.businessNm AS produsen, a.latitude, a.langitude, a.activate_date  FROM perso_card AS pc
				JOIN perso_requests AS pr ON pc.requestID = pr.requestID
				JOIN requests_activate AS ra ON pr.requestID = ra.perso_requestID
				JOIN activate AS a ON a.sam_number = pc.no_identitas AND a.token = ra.token
				JOIN user_web AS u ON pr.userID = u.userID
				JOIN business_type AS b ON u.businessID = b.businessID
				JOIN user_web AS u2 ON ra.userID = u2.userID
				JOIN cert_type AS c ON u2.typeID = c.typeID
				WHERE pr.userID = ".$this->db->escape($userID));
		return $query->result();
	}

	public function get_activate_log_admin(){
		$query = $this->db->query("SELECT pc.no_identitas, pc.mode, c.typeNm AS pengguna, c.typeCode AS kode_pengguna, c.address, c.province, c.city, c.no_pks, c.dukcapil, ra.request_no AS activate_no, pc.manifest, pc.pcid, pr.request_no, pc.activate, b.businessCode AS kode_produsen, b.businessNm AS produsen, a.latitude, a.langitude, a.activate_date  FROM perso_card AS pc
				JOIN perso_requests AS pr ON pc.requestID = pr.requestID
				JOIN requests_activate AS ra ON pr.requestID = ra.perso_requestID
				JOIN activate AS a ON a.sam_number = pc.no_identitas AND a.token = ra.token
				JOIN user_web AS u ON pr.userID = u.userID
				JOIN business_type AS b ON u.businessID = b.businessID
				JOIN user_web AS u2 ON ra.userID = u2.userID
				JOIN cert_type AS c ON u2.typeID = c.typeID");
		return $query->result();
	}

}