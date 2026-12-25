<?php

class Corp_Model extends CI_Model{

  static $GUEST_TYPE = 5;
	function __construct() { 
    parent::__construct(); 
    $this->load->database();
  } 

  public function getRequestNum($sts) {
    $query = $this->db->select("COUNT(1) AS Jumlah")
                      ->from("requests_activate")
                      ->where("stats LIKE ".$this->db->escape($sts))
                      ->get();
    if ($query->row()->Jumlah == '') {
      return 0;
    }
    else{
      return $query->row()->Jumlah;
    }
  }

  function get_member_count($m){
      if($m=="day")
      {
           $str="last_update BETWEEN '".date('Y-m-d')." 00:00:00' and NOW()";
      }
      else if($m=="month")
      {
           $str="month(last_update) = '".date('m')."' ";
      }
      else{
           $str="year(last_update) = '".date('Y')."' ";
      }
      $query = $this->db->select("count(userID) AS total")
                        ->from("users")
                        ->where ($str)
                        ->get();
      if ($query->row()->total == '') {
        return 0;
      } else {
        return $query->row()->total;
      }
  }

  function get_monthly($m, $sd, $ed){
    if ($m == 'day') {
        $query = "SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc FROM (
                    SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS jml from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))."
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS apv from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS rjc from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   }
   elseif ($m == 'month') {
        $query="SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc FROM (
                    SELECT DATE_FORMAT(request_date, '%Y-%m') AS trdate, COUNT(*) AS jml from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))."
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m') AS trdate, COUNT(*) AS apv from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m') AS trdate, COUNT(*) AS rjc from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   }
   elseif ($m == 'year'){
        $query = "SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc FROM (
                    SELECT DATE_FORMAT(request_date, '%Y') AS trdate, COUNT(*) AS jml from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))."
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y') AS trdate, COUNT(*) AS apv from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y') AS trdate, COUNT(*) AS rjc from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   } else {
    $query = "SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc  FROM (
                    SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS jml from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))."
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS apv from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS rjc from `requests_activate` WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   }
    $query = $this->db->query($query);
    $total = array();
    $apv = array();
    $rjc = array();
    $timestamp = array();
    $res = $query->result();
    foreach ($res as $obj) {
        array_push($total, $obj->jml);
        array_push($apv, $obj->apv);
        array_push($rjc, $obj->rjc);
        array_push($timestamp, $obj->trdate);
    }
    $data = array("total" => $total, "apv" => $apv, "rjc" => $rjc, "time" => $timestamp);
    return $data;

  }

  public function get_year_time_stamp($m){
    if ($m=="day") {
      $string="SELECT lt.Day as date FROM ltdays lt LEFT JOIN (select * from `project` WHERE finish = 1 AND year(startDt) = '".date('Y')."' AND month(startDt) = '6') tor on lt.ID =day(tor.startDt) GROUP BY lt.Day ORDER BY lt.ID";
    }
    elseif ($m=="month") {

    }
    else{
      $string="SELECT year(startDt) as date FROM `project` GROUP BY date ORDER BY date";
    }
    $query = $this->db->query($string);

    $data = array();
    $res = $query->result();

    foreach ($res as $key) {
      array_push($data, $key->date);
    }

      //var_dump($data);

    return $data;
  }

   public function get_progress_perso(){
    $query = $this->db->query("SELECT p.requestID, u.employee_name, p.request_title, p.request_date, p.request_no, p.jml_mesin
                               FROM `requests_activate` AS p 
                               JOIN user_web AS u ON u.userID = p.userID
                               WHERE p.stats = 'P'");
    return $query->result();
  }

  public function get_progress_requests() {
     $query = $this->db->query("SELECT p.requestID, u.employee_name, p.request_title, p.request_date
                               FROM `requests_activate` AS p 
                               JOIN user_web AS u ON u.userID = p.userID
                               WHERE p.stats = 'P'");
    return $query->result();
  }


   public function getRequestNumByPengguna($id_pengguna, $sts, $sd, $ed) {
    $query = $this->db->query("SELECT COUNT(r.requestID) AS jml_request FROM `cert_type` AS ct 
                                LEFT JOIN user_web AS u ON ct.typeID = u.typeID 
                                LEFT JOIN requests_activate AS r ON u.userID = r.userID 
                                WHERE request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND ct.active = 1 AND stats LIKE ".$this->db->escape($sts)." AND ct.typeID = '$id_pengguna'");
    if ($query->row()->jml_request == '') {
      return 0;
    }
    else{
      return $query->row()->jml_request;
    }
  }

   public function get_all_requests_pengguna($id, $sd, $ed){
    $query = $this->db->query("SELECT r.requestID, COALESCE(ct.typeNm,'-') AS businessNm, r.request_title, r.request_date, r.request_no, r.jml_mesin, r.stats
                               FROM  requests_activate AS r  
                               JOIN user_web AS u ON u.userID = r.userID
                               JOIN `cert_type` AS ct ON ct.typeID = u.typeID                            
                               WHERE request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND ct.typeID = '$id'");
    return $query->result();
  }

  function get_monthly_detail($m, $sd, $ed, $id){
    if ($m == 'day') {
        $query = "SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc FROM (
                    SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS jml from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND ct.typeID = '$id'
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS apv from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS rjc from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   }
   elseif ($m == 'month') {
        $query="SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc FROM (
                    SELECT DATE_FORMAT(request_date, '%Y-%m') AS trdate, COUNT(*) AS jml from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND ct.typeID = '$id'
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m') AS trdate, COUNT(*) AS apv from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m') AS trdate, COUNT(*) AS rjc from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   }
   elseif ($m == 'year'){
        $query = "SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc FROM (
                    SELECT DATE_FORMAT(request_date, '%Y') AS trdate, COUNT(*) AS jml from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND ct.typeID = '$id'
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y') AS trdate, COUNT(*) AS apv from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y') AS trdate, COUNT(*) AS rjc from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   } else {
    $query = "SELECT a.trdate, jml, COALESCE(apv,0) AS apv, COALESCE(rjc,0) AS rjc  FROM (
                    SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS jml from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                    AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND ct.typeID = '$id'
                    GROUP BY trdate
                    ORDER BY trdate ASC
                  ) AS a LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS apv from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'A' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS b ON a.trdate = b.trdate
                  LEFT JOIN (
                      SELECT DATE_FORMAT(request_date, '%Y-%m-%d') AS trdate, COUNT(*) AS rjc from `requests` AS r JOIN user_web AS u ON r.userID = u.userID JOIN cert_type AS ct ON u.typeID = ct.typeID  WHERE  request_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." 
                      AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))." AND stats = 'R' AND ct.typeID = '$id'
                      GROUP BY trdate
                      ORDER BY trdate ASC
                  ) AS c ON a.trdate = c.trdate";
   }
    $query = $this->db->query($query);
    $total = array();
    $apv = array();
    $rjc = array();
    $timestamp = array();
    $res = $query->result();
    foreach ($res as $obj) {
        array_push($total, $obj->jml);
        array_push($apv, $obj->apv);
        array_push($rjc, $obj->rjc);
        array_push($timestamp, $obj->trdate);
    }
    $data = array("total" => $total, "apv" => $apv, "rjc" => $rjc, "time" => $timestamp);
    return $data;

  }
}