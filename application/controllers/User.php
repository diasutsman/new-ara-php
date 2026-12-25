<?php
require_once "Custom_CI_Controller.php";
/**
 * 
 */
class User extends Custom_CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('form');

		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
	}

	public function index()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$data = array();

		if ($this->input->post("action") == null) {
			$req = 1;
		} else {
			$req = $this->input->post("action");
		}

		$data["req"] = $req;
		$data['contracts']=$this->db
			->where("active", 1)
		    ->order_by('nama_organisasi')
		    ->get('contract_master')
		    ->result();
		// No longer loading all users - using server-side DataTables instead
		// $data["view_user"] = $this->User_model->get_all_req_user($req);
		$data['destinations'] = $this->Classroom_model->get_all_active_classroom();

		$this->load->view("User_view", $data);
	}

	// public function resetpass_nip()
	// {
	// 	$this->load->model("User_model");
	// 	$users = $this->User_model->get_all_user();

	// 	foreach ($users as $u) {
	// 		if (is_numeric($u->username) && $u->username == '196506201992031002')
	// 		{
	// 			$password = substr($u->username, -8);
	// 			$data = array(
	// 				"password"=>sha1($password)
	// 			);

	// 			$this->User_model->update($data,$u->userID);
	// 		}
	// 	}
	// 	echo 0;
	// }			

	public function Delete()
	{
		$this->load->model("User_model");
		$req = $this->input->get("d");
		$this->User_model->delete_user($req);

		redirect(site_url("User"));
	}

	public function remove_all()
	{
		$this->load->model("User_model");
		$req = $this->input->post("d");
		$arr = explode(",", $req);
		$this->User_model->delete_user_in($arr);

		echo 0;
	}

	public function Update()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Contract_model");
		$data = array();

		$req = $this->input->get("d");
		$data["req"] = $this->input->get("d");
		$data["viewUser"] = $this->User_model->get_all_user_update($req);
		$data['class'] = $this->Classroom_model->get_all_active_classroom();
		$data['organisasi'] = $this->Contract_model->get_active_type();

		$this->load->view("Add_view_user", $data);
	}

	public function ExportFiles()
	{
		$this->load->model("Response_model");

		// Get Parameter
		$classID = $this->input->get("class");

		// Create Directory
		$zipnm = "zip_" . time();
		if (!is_dir("./uploads/" . $zipnm)) {
			mkdir("./uploads/" . $zipnm, 0777, true);
		}


		$responses = $this->Response_model->get_all_attachment_response2($classID);
		// echo sizeof($responses);
		copy("./uploads/answer/empty.txt", "./uploads/" . $zipnm . "/empty.txt");
		foreach ($responses as $r) {
			$r->employee_name = rtrim($r->employee_name, '.');
			if (!is_dir("./uploads/" . $zipnm . "/" . $r->employee_name)) {
				mkdir("./uploads/" . $zipnm . "/" . $r->employee_name, 0777, true);
			}
			if (file_exists("./uploads/answer/" . $r->answers)) {
				echo $r->employee_name . "-" . $r->answers . " <br/>";
				copy("./uploads/answer/" . $r->answers, "./uploads/" . $zipnm . "/" . $r->employee_name . "/" . $r->employee_name . "-" . $r->answers);
			}
		}

		// Get real path for our folder
		$rootPath = realpath('./uploads/' . $zipnm);

		// Initialize archive object
		$zip = new ZipArchive();
		$zip->open("./uploads/" . $zipnm . '.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE);

		// Create recursive directory iterator
		/** @var SplFileInfo[] $files */
		$files = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator($rootPath),
			RecursiveIteratorIterator::LEAVES_ONLY
		);

		// if (sizeof($files) > 0)
		// {
		foreach ($files as $name => $file) {
			// Skip directories (they would be added automatically)
			if (!$file->isDir()) {
				// Get real and relative path for current file
				$filePath = $file->getRealPath();
				$relativePath = substr($filePath, strlen($rootPath) + 1);

				// Add current file to archive
				$zip->addFile($filePath, $relativePath);
			}
		}
		// }
		// else
		// $zip->addEmptyDir('.');

		// Zip archive will be created only after closing object
		$zip->close();

		redirect("./uploads/" . $zipnm . ".zip");
	}

	public function add_user_view()
	{
		$this->load->model("Classroom_model");
		$this->load->model("Contract_model");

		// Retrieve Data
		$data = array();

		$value = $this->db->query("SELECT `userID` as value FROM `user_web` ORDER BY `userID` DESC LIMIT 1")
			->row()->value;
		$incrmt = $value++;
		$data['username'] = "peserta_" . $incrmt;
		$data['class'] = $this->Classroom_model->get_all_active_classroom();
		$data['organisasi'] = $this->Contract_model->get_active_type();

		$this->load->view("Add_view_user", $data);
	}
	public function add_user()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		//$userID = $this->input->post("userID");
		$nameUser = $this->input->post("nameUser");
		$username = $this->input->post("username");
		$password = $this->input->post("password");
		$gender = $this->input->post("gender");
		$birthDt = $this->input->post("birthDt");
		$nip = $this->input->post("nip");
		$jabatan = $this->input->post("jabatan");
		$unker = $this->input->post("unker");
		$kode_organisasi = $this->input->post("kode_organisasi");
		$classID = $this->input->post("classID");
		$superviseID = $this->input->post("superviseID");
		$email = $this->input->post("email");
		$phone = $this->input->post("phone");
		// $gender = $this->input->post("gender");
		$position = $this->input->post("position");
		$active = $this->input->post("active");
		$bypass = $this->input->post("bypass");
		// $isExpired = $this->input->post("isExpired");
		// $expiredDt = $this->input->post("expiredDt");

		$msg = "";
		if ($nameUser == "") {
			$msg = "Harap mengisi nama terlebih dahulu.";
		} elseif ($username == "") {
			$msg = "Harap mengisi username";
		} elseif ($password == "" || strlen($password) < 7) {
			$msg = "Harap mengisi password dengan panjang lebih dari 6.";
		}

		if ($msg != "") {
			$data = array("err" => $msg);

			$value = $this->db->query("SELECT `userID` as value FROM `user_web` ORDER BY `userID` DESC LIMIT 1")->row()->value;
			$incrmt = $value++;
			$data['username'] = "peserta_" . $incrmt;
			$data['class'] = $this->Classroom_model->get_all_active_classroom();
			$this->load->view("Add_view_user", $data);
		} else {

			// $incrmt += 1;

			// if (strlen($incrmt)==1) {
			// 	$incrmt = '000000'.$incrmt;
			// }
			// else if (strlen($incrmt)==2) {
			// 	$incrmt = '00000'.$incrmt;
			// }
			// else if (strlen($incrmt)==3) {
			// 	$incrmt = '0000'.$incrmt;
			// }
			// else if (strlen($incrmt)==4) {
			// 	$incrmt = '000'.$incrmt;
			// }
			// else if (strlen($incrmt)==5) {
			// 	$incrmt = '00'.$incrmt;
			// }
			// else if (strlen($incrmt)==6) {
			// 	$incrmt = '0'.$incrmt;
			// }
			// else{
			// }

			// $userID = $code.$incrmt;

			$data = array(
				"username" => $username,
				"password" => $this->encryption->encrypt($password),
				"employee_name" => $nameUser,
				"Position" => $position,
				"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
				"gender" => $gender,
				"nip" => $nip,
				"jabatan" => $jabatan,
				"unker" => $unker,
				"email" => $email,
				"phone" => $phone,
				"kode_organisasi" => $kode_organisasi,
				"classID" => $classID != "" ? $classID : null,
				"superviseID" => ($superviseID == "" || $superviseID == null) ? null : implode(",", $superviseID),
				"active" => (!isset($active)) ? 0 : $active,
				"bypass" => (!isset($bypass)) ? 0 : $bypass,
				"last_update" => date('Y-m-d H:i')
			);

			$userID = $this->User_model->add($data);

			// Enroll to Class
			if (!$this->Classroom_model->check_enroll_user_by_userID($classID, $userID)) {
				$data = array(
					"userID" => $userID,
					"classID" => $classID,
					"joinDt" => date('Y-m-d H:i'),
					"active" => 1
				);
				$this->Classroom_model->enroll_users($data);
			}

			redirect(site_url("User"));
		}
	}

	public function update_user()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$userID = $this->input->post("userID");
		$nameUser = $this->input->post("nameUser");
		$gender = $this->input->post("gender");
		$birthDt = $this->input->post("birthDt");
		$nip = $this->input->post("nip");
		$jabatan = $this->input->post("jabatan");
		$unker = $this->input->post("unker");
		$email = $this->input->post("email");
		$phone = $this->input->post("phone");
		$username = $this->input->post("username");
		$password = $this->encryption->encrypt($this->input->post("password"));
		$kode_organisasi = $this->input->post("kode_organisasi");
		$classID = $this->input->post("classID");
		$superviseID = $this->input->post("superviseID");
		// $ktpNo = $this->input->post("ktpNo");
		// $gender = $this->input->post("gender");
		$position = $this->input->post("position");
		$active = $this->input->post("active");
		$bypass = $this->input->post("bypass");
		// $isExpired = $this->input->post("isExpired");
		// $expiredDt = $this->input->post("expiredDt");

		$data = array(
			"username" => $username,
			"employee_name" => $nameUser,
			"Position" => $position,
			"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
			"gender" => $gender,
			"nip" => $nip,
			"jabatan" => $jabatan,
			"unker" => $unker,
			"email" => $email,
			"phone" => $phone,
			"kode_organisasi" => $kode_organisasi,
			"classID" => $classID != "" ? $classID : null,
			"superviseID" => ($superviseID == "" || $superviseID == null) ? null : implode(",", $superviseID),
			"active" => (!isset($active)) ? 0 : $active,
			"bypass" => (!isset($bypass)) ? 0 : $bypass,
			"last_update" => date('Y-m-d H:i')
		);

		$this->User_model->update($data, $userID);

		// Enroll to Class
		if (!$this->Classroom_model->check_enroll_user_by_userID($classID, $userID)) {
			$data = array(
				"userID" => $userID,
				"classID" => $classID,
				"joinDt" => date('Y-m-d H:i'),
				"active" => 1
			);
			$this->Classroom_model->enroll_users($data);
		}

		redirect(site_url("User"));
	}

	public function chg_pass()
	{
		$userID = $this->input->get("d");
		$data = array("userID" => $userID);
		$this->load->view("Change_pass_user", $data);
	}

	public function submitpass()
	{
		$this->load->model("User_model");

		// Get Parameter
		$userID = $this->input->post("userID");
		$newpass = $this->input->post("newpass");
		$confirm = $this->input->post("confirm");

		$data = array();
		$err = "";
		if ($newpass == "") {
			$err = "New password must be filled !";
		} else if ($confirm == "") {
			$err = "Confirmation must be filled !";
		} else if ($newpass != $confirm) {
			$err = "New password and confirmation do not match";
		} else {
			$col = array("password" => $this->encryption->encrypt($newpass));
			$this->User_model->update($col, $userID);
			redirect(site_url("User"));
		}
		if ($err != "") {
			$data["err"] = $err;
			$data["userID"] = $userID;
			$this->load->view("Change_pass_user", $data);
		}
	}

	public function upload()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->library("PHPExcel/Classes/PHPExcel");

		// Get Parameter
		// $tahun = $this->input->post("tahun");

		// Upload File
		$config["upload_path"] = "./uploads/import";
		$config["file_name"] = md5(time()) . ".xlsx";
		$config["allowed_types"] = "xlsx";
		$config["max_size"] = 3 * 1024;
		$this->load->library("upload", $config);


		if (!$this->upload->do_upload("fnImport")) {
			//$error = array("error" => $this->upload->display_errors());
			echo $this->upload->display_errors();
		} else {
			try {
				$reader = PHPExcel_IOFactory::createReader('Excel2007');
				$phpexcel = $reader->load($config["upload_path"] . "/" . $config["file_name"]);
			} catch (Zend_Exception $e) {
				echo $e->getMessage();
			}

			$sheet = $phpexcel->getSheet(0);
			$highestRow = $sheet->getHighestRow();
			$highestColumn = $sheet->getHighestColumn();
			$success = 0;
			for ($row = 2; $row <= $highestRow; $row++) {
				$username = trim($sheet->getCell("A" . $row)->getValue());
				$password = $sheet->getCell("B" . $row)->getValue();
				$nama = trim($sheet->getCell("C" . $row)->getValue());
				$position = trim($sheet->getCell("D" . $row)->getValue());
				$gender = trim($sheet->getCell("E" . $row)->getValue());
				$birthDt = trim($sheet->getCell("F" . $row)->getValue());
				$nip = trim($sheet->getCell("G" . $row)->getValue());
				$jabatan = trim($sheet->getCell("H" . $row)->getValue());
				$unker = trim($sheet->getCell("I" . $row)->getValue());
				$email = trim($sheet->getCell("J" . $row)->getValue());
				$phone = trim($sheet->getCell("K" . $row)->getValue());
				$classNm     = trim($sheet->getCell("L" . $row)->getValue()); // Assessment Room
				$organisasi  = trim($sheet->getCell("M" . $row)->getValue()); // New column
				$dates = date("Y-m-d h:i:s");

				$value = $this->db->query("SELECT `userID` as value FROM `user_web` ORDER BY `userID` DESC LIMIT 1")
					->row()->value;

				$class = null;
				$contract = null;
				$classID = null;
				$kodeOrganisasi = null;

				// Priority 1 : Assessment Room
				if ($classNm != "") {

				    $class = $this->db->query("
				        SELECT *
				        FROM classroom
				        WHERE classNm = " . $this->db->escape($classNm)
				    )->row();

				    if ($class) {
				        $classID = $class->classID;
				    }

				}
				// Priority 2 : Organisasi
				else if ($organisasi != "") {

			    $contract = $this->db->query("
			        SELECT classID, contract_no
			        FROM contract_master
			        WHERE contract_no = " . $this->db->escape($organisasi) . "
			        AND active = 1
			        LIMIT 1
			    ")->row();

			    if ($contract) {
			        $classID = $contract->classID;
			        $kodeOrganisasi = $contract->contract_no;
			    }
			}

				$incrmt = $value++;
				$username = ($username == "") ? "peserta_" . $incrmt : $username;
				$password = ($password == "") ? "12345678" : $password;
				if ($username != "") {
					$user = $this->User_model->get_user_by_username($username);
					if ($user == null) {
						$dataToInsert = array(
							"username" => $username,
							"password" => $this->encryption->encrypt($password),
							"employee_name" => $nama,
							"Position" => $position,
							"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
							"gender" => $gender,
							"nip" => $nip,
							"jabatan" => $jabatan,
							"unker" => $unker,
							"email" => $email,
							"phone" => $phone,
							"classID" => $classID,
							"kode_organisasi" => $kodeOrganisasi,
							"active" => 1,
							"last_update" => date('Y-m-d H:i')
						);
						$userID = $this->User_model->add($dataToInsert);

						// Enroll to Class
						if ($classID != null) {
						    if (!$this->Classroom_model->check_enroll_user_by_userID($classID, $userID)) {
						        $data = array(
						            "userID" => $userID,
						            "classID" => $classID,
						            "joinDt" => date('Y-m-d H:i'),
						            "active" => 1
						        );
						        $this->Classroom_model->enroll_users($data);
						    }
						}

						// $success++;
					} else {
						$data = array(
							"password" => $this->encryption->encrypt($password),
							"employee_name" => $nama,
							"Position" => $position,
							"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
							"gender" => $gender,
							"nip" => $nip,
							"jabatan" => $jabatan,
							"unker" => $unker,
							"email" => $email,
							"phone" => $phone,
							"classID" => $classID,
							"kode_organisasi" => $kodeOrganisasi,
							"last_update" => date('Y-m-d H:i')
						);

						$this->User_model->update_by_username($data, $username);

						// Enroll to Class
						if ($classID != null) {
							if (!$this->Classroom_model->check_enroll_user_by_userID($classID, $user->userID)) {
								$data = array(
									"userID" => $user->userID,
									"classID" => $classID,
									"joinDt" => date('Y-m-d H:i'),
									"active" => 1
								);
								$this->Classroom_model->enroll_users($data);
							}
						}
					}
				}
			}
			// echo $success;
			redirect(site_url("User"));
		}
	}

	public function ExportPeserta()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Contract_model");
		$this->load->library('pdf');

		// Get Parameter
		$classID = $this->input->get("class");
		$contractID = $this->input->get("contract");
		$class = $this->Classroom_model->get_classroom_by_id($classID);
		$contract = $this->Contract_model->get_one_type_by_id($contractID);

		$data = array();
		$data["view_user"] = $this->User_model->get_all_user_by_class_contract($classID, $contractID);
		$data['classNm'] = $class->classNm;

		// Print PDF
		$html = $this->load->view("Pdf_user_report", $data, true);

		$mpdf = new \Mpdf\Mpdf([
			'format'      => 'A4',
			'orientation' => 'L'
		]);
		$mpdf->WriteHTML($html);
		$mpdf->Output("laporan-peserta-" . $class->classNm . ".pdf", 'I');

		// $this->pdf->setPaper('A4', 'landscape');
		// $this->pdf->filename = "laporan-peserta-".$class->classNm.".pdf";
		// $this->pdf->load_view('Pdf_user_report', $data);
		// $this->load->view('Pdf_user_report', $data);
	}

	public function ExportAssessor()
	{
		$this->load->model("User_model");
		$this->load->library('pdf');

		$data = array();
		$data["view_user"] = $this->User_model->get_all_active_user();

		// Print PDF
		$html = $this->load->view("Pdf_assessor_report", $data, true);

		$mpdf = new \Mpdf\Mpdf([
			'format'      => 'A4',
			'orientation' => 'L'
		]);
		$mpdf->WriteHTML($html);
		$mpdf->Output("laporan-peserta-" . $class->classNm . ".pdf", 'I');

		// $this->pdf->setPaper('A4', 'portrait');
		// $this->pdf->filename = "laporan-assessor.pdf";
		// $this->pdf->load_view('Pdf_assessor_report', $data);
	}

	public function ExportAdmin()
	{
		$this->load->model("User_model");
		$this->load->library('pdf');

		$data = array();
		$data["view_user"] = $this->User_model->get_all_active_user();

		// Print PDF
		$html = $this->load->view("Pdf_admin_report", $data, true);

		$mpdf = new \Mpdf\Mpdf([
			'format'      => 'A4',
			'orientation' => 'L'
		]);
		$mpdf->WriteHTML($html);
		$mpdf->Output("laporan-peserta-" . $class->classNm . ".pdf", 'I');
		// // Print PDF
		//    $this->pdf->setPaper('A4', 'portrait');
		//    $this->pdf->filename = "laporan-admin.pdf";
		//    $this->pdf->load_view('Pdf_admin_report', $data);
	}

	public function get_users_datatable()
	{
		$this->load->model("User_model");
		$this->load->helper('url');

		// Get DataTables parameters
		$contractID = $this->input->get("contractID");
		$classID = $this->input->get("classID");
		$draw = intval($this->input->get('draw'));
		$start = intval($this->input->get('start'));
		$length = intval($this->input->get('length'));
		$search = $this->input->get('search')['value'];
		$order_column = intval($this->input->get('order')[0]['column']);
		$order_dir = $this->input->get('order')[0]['dir'];

		// Get column-specific search for Position (column 3)
		$columns = $this->input->get('columns');
		$position_filter = '';
		if (isset($columns[3]['search']['value']) && !empty($columns[3]['search']['value'])) {
			$position_filter = $columns[3]['search']['value'];
		}

		// Get data from model
		$result = $this->User_model->get_all_user_datatable($start, $length, $search, $order_column, $order_dir, $position_filter, $contractID, $classID);
		$data = $result['data'];
		$records_total = $result['records_total'];
		$records_filtered = $result['records_filtered'];

		// Format data for DataTables
		$formatted_data = array();
		foreach ($data as $index => $row) {
			$employee_name = htmlspecialchars($row->employee_name, ENT_QUOTES, 'UTF-8');
			$classNm = isset($row->classNm) ? htmlspecialchars($row->classNm, ENT_QUOTES, 'UTF-8') : '-';
			$last_update = date('Y-m-d H:i', strtotime($row->last_update));
			
			$formatted_data[] = array(
				// No. column (will be calculated by DataTables)
				'',
				'<input type="checkbox" class="cbChoose" data-id="'.$row->userID.'" />',
				// Username
				htmlspecialchars($row->username, ENT_QUOTES, 'UTF-8'),
				// Nama User
				$employee_name,
				// Position (hidden column for filtering)
				htmlspecialchars($row->Position, ENT_QUOTES, 'UTF-8'),
				// Jabatan
				htmlspecialchars($row->jabatan, ENT_QUOTES, 'UTF-8'),

				($row->nama_organisasi != "") ? $row->nama_organisasi." (".$row->contract_no.")" : "-",
				// Assessment Room
				$classNm,
				// Tanggal Masuk
				$last_update,

				// Full Data button
				'<button @click="viewUser(\'' . $row->userID . '\')" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-b from-cyan-300 to-sky-200 hover:from-cyan-400 hover:to-sky-300 transition-all">
					<svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
						<g clip-path="url(#clip0_31_712)">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M24.5624 15L25.2368 14.662V14.6587L25.2319 14.6539L25.2222 14.6344L25.1881 14.5694L25.0581 14.3354C24.8994 14.0617 24.7309 13.794 24.5527 13.5326C23.9581 12.6599 23.2747 11.8512 22.5133 11.1195C20.6836 9.36448 17.8674 7.57373 13.9999 7.57373C10.1357 7.57373 7.31794 9.36286 5.48819 11.1195C4.72681 11.8512 4.04337 12.6599 3.44881 13.5326C3.20756 13.8886 2.98412 14.2563 2.77931 14.6344L2.76956 14.6539L2.76631 14.6587V14.6604C2.76631 14.6604 2.76469 14.662 3.43906 15L2.76469 14.6604C2.71255 14.7657 2.68542 14.8816 2.68542 14.9992C2.68542 15.1167 2.71255 15.2326 2.76469 15.338L2.76306 15.3412L2.76794 15.3461L2.77769 15.3656C2.82836 15.4671 2.88256 15.5669 2.94019 15.6646C3.63991 16.8466 4.49588 17.9289 5.48494 18.8821C7.31631 20.6371 10.1324 22.4246 13.9999 22.4246C17.8658 22.4246 20.6836 20.6371 22.5149 18.8805C23.2749 18.1479 23.9577 17.3393 24.5527 16.4674C24.7805 16.1319 24.9926 15.7859 25.1881 15.4306L25.2222 15.3656L25.2319 15.3461L25.2352 15.3412V15.3396C25.2352 15.3396 25.2368 15.338 24.5624 15ZM24.5624 15L25.2368 15.3396C25.289 15.2343 25.3161 15.1183 25.3161 15.0008C25.3161 14.8833 25.289 14.7673 25.2368 14.662L24.5624 15ZM13.9024 12.504C13.2405 12.504 12.6056 12.767 12.1375 13.235C11.6694 13.7031 11.4064 14.338 11.4064 15C11.4064 15.662 11.6694 16.2968 12.1375 16.7649C12.6056 17.233 13.2405 17.496 13.9024 17.496C14.5644 17.496 15.1993 17.233 15.6674 16.7649C16.1355 16.2968 16.3984 15.662 16.3984 15C16.3984 14.338 16.1355 13.7031 15.6674 13.235C15.1993 12.767 14.5644 12.504 13.9024 12.504ZM9.90169 15C9.90169 13.9381 10.3235 12.9196 11.0744 12.1687C11.8253 11.4178 12.8438 10.996 13.9057 10.996C14.9676 10.996 15.986 11.4178 16.7369 12.1687C17.4878 12.9196 17.9097 13.9381 17.9097 15C17.9097 16.0619 17.4878 17.0803 16.7369 17.8312C15.986 18.5821 14.9676 19.004 13.9057 19.004C12.8438 19.004 11.8253 18.5821 11.0744 17.8312C10.3235 17.0803 9.90169 16.0619 9.90169 15Z" fill="white"/>
						</g>
						<defs>
						<clipPath id="clip0_31_712">
						<rect width="27" height="27" fill="white"/>
						</clipPath>
						</defs>
				</svg>

				</button>',

				$row->bypass,
				// Action column with floating viewport dropdown (escapes .ara-table-scroll-x without clipping)
				'<div class="flex items-center justify-center gap-1">
					<div x-data="{ open: false, toggle(ev) { this.open = !this.open; if (this.open) { var btn = ev.currentTarget; this.$nextTick(function() { if (window.araPositionFloatingMenu) window.araPositionFloatingMenu(btn, $refs.menu); }); } } }"
						@ara-table-scroll.window="open = false"
						@scroll.window="open = false"
						@resize.window="open = false"
						class="relative inline-block text-left">
						<button type="button" @click="toggle($event)" class="flex items-center gap-1 h-7 px-3 bg-cyan-600 rounded-md text-white text-xs font-bold hover:bg-cyan-700 transition-all">
							Manage
							<svg class="w-3.5 h-2" fill="currentColor" viewBox="0 0 14 8">
								<path d="M7 8L0 1h14z" />
							</svg>
						</button>
						<div x-ref="menu" x-show="open" @click.away="open = false" x-transition.opacity x-cloak style="display:none" class="ara-floating-dropdown-menu w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 text-left">
							<a href="' . base_url('Violation?userID=' . $row->userID) . '" class="block px-4 py-2 text-sm text-rose-600 font-semibold hover:bg-rose-50"><i class="fa fa-exclamation-triangle mr-1"></i> Log Pelanggaran</a>
							<a href="' . base_url('User/Chg_pass?d=' . $row->userID) . '" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Change Password</a>
							<a href="javascript:void(0)" data-id="' . $row->userID . '" class="btViewAutosave block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">On Progress (' . $row->jmlh_autosave . ')</a>
							<a href="javascript:void(0)" data-id="' . $row->userID . '" data-name="' . $employee_name . '" data-class="' . $row->classID . '" class="btViewSpecial block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Special Report</a>
							<a href="' . base_url('User/Update?d=' . $row->userID) . '" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Update</a>
							<a href="javascript:void(0)" onclick="confirmation(\'' . $row->userID . '\')" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Remove</a>
						</div>
					</div>
				</div>',

			);
		}

		// Return JSON response
		$output = array(
			"draw" => $draw,
			"recordsTotal" => $records_total,
			"recordsFiltered" => $records_filtered,
			"data" => $formatted_data
		);

		$this->output->set_content_type('application/json')->set_output(json_encode($output));
	}

	public function get_user_detail($userID)
	{
		$this->load->model("User_model");

		$user = $this->User_model->get_all_user_by_id($userID);

		if ($user) {
			$output = array(
				"status" => "success",
				"data" => $user
			);
		} else {
			$output = array(
				"status" => "error",
				"message" => "User not found"
			);
		}

		$this->output->set_content_type('application/json')->set_output(json_encode($output));
	}
}
