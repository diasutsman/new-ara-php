<?php

/**
* 
*/
class Perso_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_all_request($userID, $stats) {
		$sql = "SELECT p.*, COUNT(c.requestID) AS jml FROM perso_requests AS p
				LEFT JOIN perso_card AS c ON p.requestID = c.requestID
				WHERE p.stats LIKE ".$this->db->escape($stats)." AND userID=".$this->db->escape($userID)."
				GROUP BY p.requestID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report($userID, $stats, $sd, $ed) {
		$sql = "SELECT p.*, COUNT(c.requestID) AS jml, bt.businessNm FROM perso_requests AS p
				LEFT JOIN perso_card AS c ON p.requestID = c.requestID
				JOIN user_web AS u ON p.userID = u.userID
				LEFT JOIN business_type AS bt ON u.businessID = bt.businessID
				WHERE p.stats LIKE ".$this->db->escape($stats)." AND u.businessID LIKE ".$this->db->escape($userID)." AND p.request_date BETWEEN ".$this->db->escape(date('Y-m-d',strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d',strtotime($ed)))."
				GROUP BY p.requestID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_report_card($businessID)
	{
		$query = $this->db->query("SELECT p.*, pc.*, bt.businessNm FROM perso_card AS pc 
					JOIN perso_requests AS p ON p.requestID = pc.requestID 
					JOIN user_web AS u ON p.userID = u.userID
					LEFT JOIN business_type AS bt ON u.businessID = bt.businessID
					WHERE u.businessID LIKE ".$this->db->escape($businessID)." ORDER BY no_identitas ASC");
		return $query->result();
	}

	public function get_report_card2($businessID, $typeNm)
	{
		$query = $this->db->query("SELECT p.*, pc.*, bt.businessNm FROM perso_card AS pc 
					JOIN perso_requests AS p ON p.requestID = pc.requestID 
					JOIN user_web AS u ON p.userID = u.userID
					LEFT JOIN business_type AS bt ON u.businessID = bt.businessID
					WHERE u.businessID LIKE ".$this->db->escape($businessID)." AND pc.lembagaNm = ".$this->db->escape($typeNm)." ORDER BY no_identitas ASC");
		return $query->result();
	}

	public function get_all_process($userID, $stats) {
		$sql = "SELECT p.*, COUNT(c.requestID) AS jml FROM perso_requests AS p
				LEFT JOIN perso_card AS c ON p.requestID = c.requestID
				WHERE COALESCE(perso_stats,'P') LIKE ".$this->db->escape($stats)." AND p.stats IN ('A','D') AND userID=".$this->db->escape($userID)."
				GROUP BY p.requestID";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_text_request($requestID) {
		$query = $this->db->query("SELECT d.detailID, d.requestID, d.activateID, d.qty, COALESCE(d.rcv_qty,0) AS rcv_qty, d.machineID, mt.machineNm, d.remarks, r.request_no, r.request_date, r.request_title, r.businessID, bt.nama_kepala, bt.jabatan, bt.address, ct.typeNm, ct.dukcapil, r.ket, bt.businessNm, u.employee_name FROM perso_detail AS d 
				JOIN requests AS r ON d.activateID = r.requestID
				JOIN business_type AS bt ON r.businessID = bt.businessID
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN cert_type AS ct ON u.typeID = ct.typeID
				LEFT JOIN machine_type AS mt ON d.machineID = mt.machineID
				WHERE d.requestID = ".$this->db->escape($requestID));
		$result = $query->result();
		$html = "";
		$i = 0;
		foreach ($result as $row) {
			$html .= "Nomor : 02/SP-SAM/BSB-PP/I/2019 tanggal 3 Januari 2019 ";
			$i++;
		}
	}

	public function get_max_estim() {
		$sql = "SELECT MAX(estimated_end) AS estim_end FROM perso_requests";
		$query = $this->db->query($sql);
		$row = $query->row();
		return ($row != null) ? $row->estim_end : "";
	}

	public function remove_request($reqID)
	{
		$sql = "DELETE FROM perso_requests WHERE requestID=".$this->db->escape($reqID);
		$query = $this->db->query($sql);

		return $query;
	}

	public function get_sub_request($id) {
		$sql = "SELECT d.detailID, d.requestID, d.activateID, d.qty, COALESCE(d.rcv_qty,0) AS rcv_qty, d.machineID, mt.machineNm, d.remarks, r.request_no, r.request_date, r.request_title, r.businessID, r.ket, bt.businessNm, u.employee_name, ct.dukcapil, ct.typeID, ct.typeNm FROM perso_detail AS d 
				JOIN requests AS r ON d.activateID = r.requestID
				JOIN business_type AS bt ON r.businessID = bt.businessID
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN machine_type AS mt ON d.machineID = mt.machineID
				LEFT JOIN cert_type AS ct ON u.typeID = ct.typeID
				WHERE d.requestID = ".$this->db->escape($id);
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function check_exists($lembagaNm, $identitas)
	{
		$this->db->where("lembagaNm", $lembagaNm);
		$this->db->where("no_identitas", $identitas);
		$data = $this->db->get("perso_card");
		$rowD = $data->row();
		return ($rowD != null) ? true : false;
	}

	public function get_request_by_id($reqID)
	{
		$this->db->where("requestID", $reqID);
		$data = $this->db->get("perso_requests");
		$rowD = $data->row();
		return $rowD;
	}

	public function get_detail_request_by_id($reqID)
	{
		$data = $this->db->query("SELECT p.*, bt.businessNm, bt.province FROM perso_requests AS p JOIN user_web AS u ON p.userID = u.userID 
								 LEFT JOIN business_type AS bt ON u.businessID = bt.businessID
								 WHERE p.requestID = ".$this->db->escape($reqID));
		$rowD = $data->row();
		return $rowD;
	}

	public function get_detail_by_id($detID)
	{
		$data = $this->db->query("SELECT d.detailID, d.requestID, d.activateID, d.qty, COALESCE(d.rcv_qty,0) AS rcv_qty, d.machineID, mt.machineNm, d.remarks, r.request_no, r.request_date, r.request_title, r.businessID, bt.nama_kepala, bt.jabatan, bt.address, ct.typeNm, ct.dukcapil, r.ket, bt.businessNm, u.employee_name FROM perso_detail AS d 
				JOIN requests AS r ON d.activateID = r.requestID
				JOIN business_type AS bt ON r.businessID = bt.businessID
				JOIN user_web AS u ON r.userID = u.userID
				LEFT JOIN cert_type AS ct ON u.typeID = ct.typeID
				LEFT JOIN machine_type AS mt ON d.machineID = mt.machineID
				WHERE d.detailID = ".$this->db->escape($detID));
		$rowD = $data->row();
		return $rowD;
	}

	public function get_card_by_request($reqID)
	{
		$this->db->where("requestID", $reqID);
		$data = $this->db->get("perso_card");
		return $data->result();
	}

	public function approve_request($reqID, $data) {
		$this->db->where("requestID", $reqID);
		$this->db->update("perso_requests", $data);
	}

	public function add_request($data) {
		$this->db->insert("perso_requests", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function update_request($reqID, $data)
	{
		$this->db->where("requestID", $reqID);
		$this->db->update("perso_requests", $data);
	}

	public function add_sub($data) {
		$this->db->insert("perso_detail", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function add_card($data) {
		$this->db->insert("perso_card", $data);
		$insert_id = $this->db->insert_id();
		return  $insert_id;
	}

	public function delete_sub($reqID)
	{
		$this->db->where("requestID", $reqID);
		$this->db->delete("perso_detail");
	}

	public function delete_card($reqID)
	{
		$this->db->where("requestID", $reqID);
		$this->db->delete("perso_card");
	}

	public function update_card($cardID, $data)
	{
		$this->db->where("card_id", $cardID);
		$this->db->update("perso_card", $data);
	}

	public function update_detail($detailID, $data)
	{
		$this->db->where("detailID", $detailID);
		$this->db->update("perso_detail", $data);
	}

	public function get_lembaga($requestID)
	{
		$query = $this->db->query("SELECT DISTINCT lembagaNm FROM perso_card WHERE requestID = ".$this->db->escape($requestID));
		return $query->result();
	}

	public function get_data_card($requestID)
	{
		$query = $this->db->query("SELECT * FROM perso_card WHERE requestID = ".$this->db->escape($requestID)." ORDER BY lembagaNm ASC");
		return $query->result();
	}

	public function get_num_card($requestID)
	{
		$query = $this->db->query("SELECT * FROM perso_card WHERE requestID = ".$this->db->escape($requestID)." ORDER BY lembagaNm ASC");
		return $query->result();
	}
}