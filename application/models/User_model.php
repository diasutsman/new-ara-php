<?php

/**
* 
*/
class User_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_all_user(){
		$query = $this->db->query("SELECT u.*, c.classNm, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM user_web AS u 
								   LEFT JOIN classroom AS c ON u.classID = c.classID
								   LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
										GROUP BY userID
									) AS r ON u.userID = r.userID
									LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
										GROUP BY userID
									)  AS r2 ON u.userID = r2.userID
								   GROUP BY u.userID");
		return $query->result();
	}

	public function get_all_req_user($active){
		$active = ($active == "") ? "%" : $active;
		$query = $this->db->query("SELECT u.*, c.classNm, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM user_web AS u 
								   LEFT JOIN classroom AS c ON u.classID = c.classID
								   LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
										GROUP BY userID
									) AS r ON u.userID = r.userID
									LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
										GROUP BY userID
									)  AS r2 ON u.userID = r2.userID
									WHERE u.active LIKE ".$this->db->escape($active)."
								   GROUP BY u.userID");
		return $query->result();
	}

	public function get_all_user_by_class($classID){
		$query = $this->db->query("SELECT u.*, c.classNm, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM user_web AS u 
								   LEFT JOIN classroom AS c ON u.classID = c.classID
								   LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM classroom_exam_response WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
										GROUP BY userID
									) AS r ON u.userID = r.userID
									LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM classroom_exam_response WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
										GROUP BY userID
									)  AS r2 ON u.userID = r2.userID
									WHERE u.active = 1 AND u.classID = ".$this->db->escape($classID)."
								   GROUP BY u.userID");
		return $query->result();
	}

	public function get_all_user_by_class_contract($classID, $contractID){
		$classID = ($classID == "") ? "%" : $classID;
		$contractID = ($contractID == "") ? "%" : $contractID;
		$classID = ($classID == "-1") ? "" : $classID;
		$contractID = ($contractID == "-1") ? "" : $contractID;
		$query = $this->db->query("SELECT u.*, c.classNm, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM user_web AS u 
								   LEFT JOIN classroom AS c ON u.classID = c.classID
								   LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM classroom_exam_response WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
										GROUP BY userID
									) AS r ON u.userID = r.userID
									LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM classroom_exam_response WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
										GROUP BY userID
									)  AS r2 ON u.userID = r2.userID
									WHERE u.active = 1 AND COALESCE(u.classID,'') LIKE ".$this->db->escape($classID)." AND COALESCE(u.kode_organisasi,'') LIKE ".$this->db->escape($contractID)."
								   GROUP BY u.userID");
		return $query->result();
	}

	public function get_all_active_user(){
		$query = $this->db->query("SELECT u.*, c.classNm, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave FROM user_web AS u 
								   LEFT JOIN classroom AS c ON u.classID = c.classID
								   LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM classroom_exam_response WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
										GROUP BY userID
									) AS r ON u.userID = r.userID
									LEFT JOIN (
										SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM classroom_exam_response WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
										GROUP BY userID
									)  AS r2 ON u.userID = r2.userID
									WHERE u.active = 1
								   GROUP BY u.userID");
		return $query->result();
	}

	public function get_all_peserta_enroll($classID){
		$query = $this->db->query("SELECT u.* FROM user_web AS u WHERE Position = 'Peserta' AND active = 1 AND userID IN 
								  ( SELECT userID FROM classroom_detail WHERE classID = '".$classID."' )");
		return $query->result();
	}

	public function get_all_peserta_enroll2($classID){
		$query = $this->db->query("SELECT u.* FROM user_web AS u WHERE Position = 'Peserta' AND userID IN 
								  ( SELECT userID FROM classroom_detail WHERE classID = '".$classID."' )");
		return $query->result();
	}

	public function get_all_peserta_non_enroll($classID){
		$query = $this->db->query("SELECT u.* FROM user_web AS u WHERE Position = 'Peserta' AND active = 1 AND userID NOT IN 
								  ( SELECT userID FROM classroom_detail WHERE classID = '".$classID."' )");
		return $query->result();
	}

	public function get_all_user_by_id($userID){
		$query = $this->db->query("SELECT u.*, COALESCE(cm.classID, u.classID) AS classID FROM user_web as u 
								   LEFT JOIN contract_master AS cm ON u.kode_organisasi = cm.contract_no  
								   WHERE u.userID = ".$this->db->escape($userID)); 
		$row = $query->row();
		$query2 = $this->db->query("SELECT * FROM contract_master WHERE contract_no = '-'"); 
		$contract = $query2->row();
		$query = $this->db->query("SELECT u.*, cm.nama_organisasi, c.classNm, c.agreement, c.dynamic_fields, COALESCE(c.countdown,15) AS countdown, a.agrmntID, COALESCE(e.examID,-1) AS examID FROM user_web AS u
								   LEFT JOIN classroom AS c ON ".$this->db->escape( ($row->classID != "") ? $row->classID : $contract->classID)." = c.classID
								   LEFT JOIN contract_master AS cm ON u.kode_organisasi = cm.contract_no 
								   LEFT JOIN classroom_agrmnt AS a ON a.classID = c.classID AND u.userID = a.userID
								   LEFT JOIN (
								   		SELECT classID, examID
								   		FROM classroom_exam
								   		WHERE active = 1 AND (retake = 1 OR (retake = 0 AND examID NOT IN (
								   				SELECT examID FROM classroom_exam_response
								   				WHERE userID = ".$this->db->escape($userID)." AND COALESCE(autosave,0) = 0
								   			)
								   		)) AND classID = ".$this->db->escape( ($row->classID != "") ? $row->classID : $contract->classID)."
								   		ORDER BY examSeq ASC
								   		LIMIT 1
								   ) AS e ON COALESCE(u.classID,'".($row->classID != "" ? $row->classID : $contract->classID)."') = e.classID
								   WHERE u.userID = ".$this->db->escape($userID));
		return $query->row();
	}

	public function get_one_user_by_id($userID){
		$query = $this->db->query("SELECT * FROM user_web WHERE userID = ".$this->db->escape($userID)); 
		$row = $query->row();
		return $row;
	}

	public function check_exists($username){
		$query = $this->db->query("SELECT u.*, c.classNm, c.agreement, a.agrmntID, e.examID FROM user_web AS u
								   LEFT JOIN classroom AS c ON u.classID = c.classID
								   LEFT JOIN classroom_agrmnt AS a ON a.classID = c.classID
								   LEFT JOIN (
								   		SELECT classID, examID
								   		FROM classroom_exam
								   		ORDER BY examSeq ASC
								   		LIMIT 1
								   ) AS e ON u.classID = e.classID
								   WHERE u.username = ".$this->db->escape($username));
		return ($query->row() != null) ? true : false;
	}

	public function get_user_by_username($username){
		$query = $this->db->query("SELECT * FROM user_web
								   WHERE username = ".$this->db->escape($username));
		return $query->row();
	}

	function getUserByPosition($position) {
		$query = $this->db->select()
						  ->from("user_web")
						  ->where("Position", $position)
						  ->get();
		return $query->result();
	}

	public function delete_user($r){
		$this->db->where("userID",$r);
		$this->db->delete("user_web");
	}

	public function delete_user_in($r){
		$this->db->where_in("userID",$r);
		$this->db->delete("user_web");
	}

	public function add($data){
		if ($this->db->insert('user_web',$data)) {
			return $this->db->insert_id();
		}
	}

	public function get_all_user_update($data){
		$query = $this->db->query("SELECT * FROM `user_web` WHERE `userID` ='".$this->input->get("d")."'");
		return $query->result();
	}

	public function get_all_user_id($data){
		$query = $this->db->query("SELECT * FROM `user_web` WHERE `userID` =".$this->db->escape($data));
		return $query->row();
	}

	public function update($data,$ID){
		$this->db->set($data);
		$this->db->where("userID",$ID);
		$this->db->update("user_web");
	}

	public function update_by_username($data,$username){
		$this->db->set($data);
		$this->db->where("username",$username);
		$this->db->update("user_web");
	}

	public function get_all_user_datatable($start, $length, $search, $order_column, $order_dir, $position_filter = '', $contractID = '', $classID = '') {
		// Build WHERE clause for search
		$where = "";
		$bind_params = array();

		// Add position filter (column 3) - used by role tabs
		if (!empty($position_filter)) {
			$where .= " AND u.Position = " . $this->db->escape($position_filter);
		}

		if ($contractID != '' && $contractID != '-1' && $position_filter == 'Peserta') {
	        $where .= " AND u.kode_organisasi = " . $this->db->escape($contractID);
	    }

	    if ($contractID == '-1' && $position_filter == 'Peserta') {
	        $where .= " AND COALESCE(u.kode_organisasi,'') = ''";
	    }

	    if ($classID != '' && $classID != '-1' && $position_filter == 'Peserta') {
	        $where .= " AND u.classID = " . $this->db->escape($classID);
	    }

	    if ($classID == '-1' && $position_filter == 'Peserta') {
	        $where .= " AND COALESCE(u.classID,'') = ''";
	    }

		// Add global search
		if (!empty($search)) {
			$where .= " AND (u.username LIKE ? OR u.employee_name LIKE ? OR u.Position LIKE ? OR u.jabatan LIKE ? OR c.classNm LIKE ?)";
			$search_term = "%" . $search . "%";
			$bind_params = array($search_term, $search_term, $search_term, $search_term, $search_term);
		}

		// Get total records without filter
		$total_query = "SELECT COUNT(*) as total FROM user_web AS u
						LEFT JOIN classroom AS c ON u.classID = c.classID
						LEFT JOIN contract_master AS cm ON u.kode_organisasi = cm.contract_no 
						LEFT JOIN (
							SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
							GROUP BY userID
						) AS r ON u.userID = r.userID
						LEFT JOIN (
							SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
							GROUP BY userID
						) AS r2 ON u.userID = r2.userID
						WHERE u.active = 1";
		$total_result = $this->db->query($total_query)->row();
		$records_total = $total_result->total;

		// Get total records with filter
		$filtered_query = "SELECT COUNT(*) as total FROM user_web AS u
						   LEFT JOIN classroom AS c ON u.classID = c.classID 
						   LEFT JOIN contract_master AS cm ON u.kode_organisasi = cm.contract_no 
						   LEFT JOIN (
								SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
								GROUP BY userID
							) AS r ON u.userID = r.userID
							LEFT JOIN (
								SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
								GROUP BY userID
							) AS r2 ON u.userID = r2.userID
						   WHERE u.active = 1" . $where;

		if (!empty($bind_params)) {
			$filtered_result = $this->db->query($filtered_query, $bind_params);
		} else {
			$filtered_result = $this->db->query($filtered_query);
		}
		$records_filtered = $filtered_result->row()->total;

		// Build ORDER BY clause
		$columns = array('u.userID', 'u.username', 'u.employee_name', 'u.Position', 'u.jabatan', 'c.classNm', 'u.last_update');
		$order_by = "ORDER BY ";
		if ($order_column < count($columns)) {
			$order_by .= $columns[$order_column] . " " . $order_dir;
		} else {
			$order_by .= "u.userID DESC";
		}

		// Get data with pagination
		$data_query = "SELECT u.*, COALESCE(cm.nama_organisasi,'') AS nama_organisasi, cm.contract_no, c.classNm, COALESCE(jmlh_response,0) AS jmlh_response, COALESCE(jmlh_autosave,0) AS jmlh_autosave
					   FROM user_web AS u
					   LEFT JOIN contract_master AS cm ON u.kode_organisasi = cm.contract_no 
					   LEFT JOIN classroom AS c ON u.classID = c.classID
					   LEFT JOIN (
							SELECT userID, COUNT(DISTINCT responseID) AS jmlh_response FROM viewActiveResponse WHERE COALESCE(autosave,0) = 0 AND examID IS NOT NULL
							GROUP BY userID
						) AS r ON u.userID = r.userID
						LEFT JOIN (
							SELECT userID, COUNT(DISTINCT responseID) AS jmlh_autosave FROM viewActiveResponse WHERE COALESCE(autosave,0) = 1 AND examID IS NOT NULL
							GROUP BY userID
						) AS r2 ON u.userID = r2.userID
					   WHERE u.active = 1" . $where . " "
					   . $order_by . "
					   LIMIT ?, ?";

		$bind_params[] = intval($start);
		$bind_params[] = intval($length);

		$data_result = $this->db->query($data_query, $bind_params);
		$data = $data_result->result();

		return array(
			'data' => $data,
			'records_total' => $records_total,
			'records_filtered' => $records_filtered
		);
	}
}