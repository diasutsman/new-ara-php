<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Blast extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");

		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
	}

	public function index(){
		$this->load->model("Blast_model");

		$data = array();
		$data['view_blast'] = $this->Blast_model->get_all_type();

		$this->load->view("Blast_view",$data);
	}

	public function add_blast_view(){
		$this->load->model("User_model");

		$data=array();
		$data['view_users'] = $this->User_model->get_all_user();

		$this->load->view("Add_blast_view",$data);
	}

	public function add_blast(){
		$this->load->model("Blast_model");
		$this->load->model("User_model");

		$msg="";
		$title = $this->input->post("title");
		$destination = $this->input->post("destination");
		$destination_text = $this->input->post("destination_text");
		$messages = $this->input->post("messages");
		$sms = $this->input->post("sms");
		$dates = date("Y-m-d H:i:s");

		// Sending Message
		$dests = explode(",", $destination);
		foreach ($dests as $userID) {
			$user = $this->User_model->get_one_user_by_id($userID);

			$sender = "admin@ara-indonesia.com";
			$from = "Admin PT. ARA";
			$to = $user->email;
			$phone = $user->phone;
			$messages = str_replace("{self:password}", $this->encryption->decrypt($user->password), $messages);
			$messages = str_replace("{self:username}", $user->username, $messages);
			$messages = str_replace("{self:name}", $user->employee_name, $messages);
			$messages = str_replace("{self:position}", $user->Position, $messages);
			$messages = str_replace("{self:jabatan}", $user->jabatan, $messages);
			$messages = str_replace("{self:nip}", $user->nip, $messages);

			$this->send_email($sender, $from, $to, $title, $messages);

			// $this->send_sms($phone, nl2br(strip_tags($sms)));
		}

		// Save Email
		$data = array(
			'title' => $title,
			'destination' => $destination,
			'destination_text' => $destination_text,
			'messages' => $messages,
			'sms' => $sms,
			'last_update' => $dates,
			'userID' => $this->session->userdata("userID")
		);

		$this->Blast_model->add($data);
		redirect(site_url("Blast"));

	}

	public function update(){
		$this->load->model("Blast_model");
		$this->load->model("User_model");
		$data = array();

		$req = $this->input->get("typeCode");

		$data["req"] = $req;
		$data["viewProduct"] = $this->Blast_model->get_type_by_id($req);
		$data['view_users'] = $this->User_model->get_all_user();

		$this->load->view("Add_blast_view",$data);
	}

	public function upload_email() {
		$this->load->model("User_model");
		$this->load->model("Blast_model");
		$this->load->library("PHPExcel/Classes/PHPExcel");

		// Get Parameter
		// $tahun = $this->input->post("tahun");

		// Upload File
		$config["upload_path"] = "./uploads/import";
		$config["file_name"] = md5(time()).".xlsx";
		$config["allowed_types"] = "xlsx";
		$config["max_size"] = 3 * 1024;
		$this->load->library("upload", $config);


		if (!$this->upload->do_upload("fnImport")) {
			//$error = array("error" => $this->upload->display_errors());
			echo $this->upload->display_errors();
		} else {
			try{
				$reader = PHPExcel_IOFactory::createReader('Excel2007');
				$phpexcel = $reader->load($config["upload_path"]."/".$config["file_name"]);
			} catch(Zend_Exception $e) {
				echo $e->getMessage();
			}

			$sheet = $phpexcel->getSheet(0);
			$highestRow = $sheet->getHighestRow();
			$highestColumn = $sheet->getHighestColumn();
			$success = 0;
			for ($row = 2; $row <= $highestRow; $row++) 
			{
				$ID = trim($sheet->getCell("A".$row)->getValue());
				$name = $sheet->getCell("B".$row)->getValue();
				$position = trim($sheet->getCell("C".$row)->getValue());
				$waktu = trim($sheet->getCell("D".$row)->getValue());
				$email = trim($sheet->getCell("E".$row)->getValue());
				$phone = trim($sheet->getCell("G".$row)->getValue());
				$tgl = trim($sheet->getCell("H".$row)->getValue());
				$time = trim($sheet->getCell("I".$row)->getValue());
				$zoomLink = trim($sheet->getCell("J".$row)->getValue());
				$zoomPass = trim($sheet->getCell("K".$row)->getValue());
				$url_web = trim($sheet->getCell("L".$row)->getValue());
				$username = trim($sheet->getCell("M".$row)->getValue());
				$password = trim($sheet->getCell("N".$row)->getValue());
				$meetingID = trim($sheet->getCell("O".$row)->getValue());
				$dates = date("Y-m-d h:i:s");

				if ($name != "")
				{
					$sender = "admin@ara-indonesia.com";
					$from = "Admin PT. ARA";
					$to = $email;

					$title = "SURAT PEMBERITAHUAN UNTUK PESERTA LOLOS SELEKSI ADMINISTRASI";
					$messages = $this->config->item("success_notif");
					$messages = str_replace("[nama pelamar]", $name, $messages);
					$messages = str_replace("[tgl]", $tgl, $messages);
					$messages = str_replace("[time]", $time." ".$waktu, $messages);
					$messages = str_replace("[zoom_link]", $zoomLink, $messages);
					$messages = str_replace("[meeting_id]", $meetingID, $messages);
					$messages = str_replace("[meeting_pwd]", $zoomPass, $messages);
					$messages = str_replace("[url_web]", $url_web, $messages);
					$messages = str_replace("[username]", $username, $messages);
					$messages = str_replace("[password]", $password, $messages);

					$this->send_email($sender, $from, $to, $title, $messages);

					// $sms = "Sdr/i ".strtoupper($name).", Lulus Seleksi Administrasi untuk Program Magang di Rumah Rakyat.\nUntuk informasi tahapan berikutnya dapat diakses di email terdaftar.";
					$sms = "";
					// Save Email
					$data = array(
						'title' => "Upload Notif Lolos Seleksi (Email)",
						'destination' => "",
						'destination_text' => $name,
						'messages' => $messages,
						'sms' => $sms,
						'last_update' => $dates,
						'userID' => $this->session->userdata("userID")
					);

					$this->Blast_model->add($data);
				}
			}
			// echo $success;
			redirect(site_url("Blast"));
		}
	}

	public function upload_sms() {
		$this->load->model("User_model");
		$this->load->model("Blast_model");
		$this->load->library("PHPExcel/Classes/PHPExcel");

		// Get Parameter
		// $tahun = $this->input->post("tahun");

		// Upload File
		$config["upload_path"] = "./uploads/import";
		$config["file_name"] = md5(time()).".xlsx";
		$config["allowed_types"] = "xlsx";
		$config["max_size"] = 3 * 1024;
		$this->load->library("upload", $config);


		if (!$this->upload->do_upload("fnImport")) {
			//$error = array("error" => $this->upload->display_errors());
			echo $this->upload->display_errors();
		} else {
			try{
				$reader = PHPExcel_IOFactory::createReader('Excel2007');
				$phpexcel = $reader->load($config["upload_path"]."/".$config["file_name"]);
			} catch(Zend_Exception $e) {
				echo $e->getMessage();
			}

			$sheet = $phpexcel->getSheet(0);
			$highestRow = $sheet->getHighestRow();
			$highestColumn = $sheet->getHighestColumn();
			$success = 0;
			for ($row = 2; $row <= $highestRow; $row++) 
			{
				$ID = trim($sheet->getCell("A".$row)->getValue());
				$name = $sheet->getCell("B".$row)->getValue();
				$position = trim($sheet->getCell("C".$row)->getValue());
				$waktu = trim($sheet->getCell("D".$row)->getValue());
				$email = trim($sheet->getCell("E".$row)->getValue());
				$phone = trim($sheet->getCell("G".$row)->getValue());
				$tgl = trim($sheet->getCell("H".$row)->getValue());
				$time = trim($sheet->getCell("I".$row)->getValue());
				$zoomLink = trim($sheet->getCell("J".$row)->getValue());
				$zoomPass = trim($sheet->getCell("K".$row)->getValue());
				$url_web = trim($sheet->getCell("L".$row)->getValue());
				$username = trim($sheet->getCell("M".$row)->getValue());
				$password = trim($sheet->getCell("N".$row)->getValue());
				$meetingID = trim($sheet->getCell("O".$row)->getValue());
				$dates = date("Y-m-d h:i:s");

				if ($name != "")
				{
					$sender = "admin@ara-indonesia.com";
					$from = "Admin PT. ARA";
					$to = $email;

					$title = "SURAT PEMBERITAHUAN UNTUK PESERTA LOLOS SELEKSI ADMINISTRASI";
					$messages = $this->config->item("success_notif");
					$messages = str_replace("[nama pelamar]", $name, $messages);
					$messages = str_replace("[tgl]", $tgl, $messages);
					$messages = str_replace("[time]", $time." ".$waktu, $messages);
					$messages = str_replace("[zoom_link]", $zoomLink, $messages);
					$messages = str_replace("[meeting_id]", $meetingID, $messages);
					$messages = str_replace("[meeting_pwd]", $zoomPass, $messages);
					$messages = str_replace("[url_web]", $url_web, $messages);
					$messages = str_replace("[username]", $username, $messages);
					$messages = str_replace("[password]", $password, $messages);

					// $this->send_email($sender, $from, $to, $title, $messages);
					$names = explode(" ", $name);
					// $sms = "Sdr/i ".strtoupper($names[0]).", Lulus Seleksi Administrasi untuk Program Magang di Rumah Rakyat.\nUntuk informasi tahapan berikutnya dapat diakses di email terdaftar.";
					$sms = "Waktu Tes Tertulis di rekonfirmasi dilaksanakan pada ".$tgl.",\n
							Mohon maaf atas kesalahan penulisan hari di e-mail\n
							Terimakasih.\n
							\n
							Tim Pelaksana Seleksi";
					// $sms = "";
					// Save Email
					$data = array(
						'title' => "Upload Notif Lolos Seleksi (Email)",
						'destination' => "",
						'destination_text' => $name,
						'messages' => $messages,
						'phone' => $phone,
						'sms' => $sms,
						'last_update' => $dates,
						'userID' => $this->session->userdata("userID")
					);

					$this->Blast_model->add($data);
				}
			}
			// echo $success;
			redirect(site_url("Blast"));
		}
	}
}