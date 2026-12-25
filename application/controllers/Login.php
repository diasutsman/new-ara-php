<?php
require_once "Custom_CI_Controller.php";
/**
* 
*/
class Login extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(false); 
		$this->load->helper("form");
	}

	public function index(){
		$this->load->view("Login_view");
	}

	public function register() {
		$this->load->view("Register_view");
	}

	public function confirm(){
		$this->load->model("Login_model");

		$username = $this->input->POST("username");
		$password = $this->input->post("password");
		$data = array();

		$req = $this->Login_model->check($username,$password);

		if ($req == true) {
			$user = $this->Login_model->getUserByUsername($username);
			if ($user->active == 1)
			{
				// if ($user->is_expired == 0 || (time() <= strtotime($user->expired_dt) && $user->is_expired == 1)) 
				// {
					$this->session->set_userdata("userID", $user->userID);
					$this->session->set_userdata("position", $user->Position);
					$this->session->set_userdata("username", $username);
					$this->session->set_userdata("photo", "");
					$this->session->set_userdata("name", $user->employee_name);
					// $this->session->set_userdata("businessID", $user->businessID);
					redirect(site_url("Home"));
				// } else{
				// 	$data["err"] = 'Your account has been expired.';
				// 	$this->load->view("Login_view",$data);
				// }
			} else{
				$data["err"] = 'Your account is not active.';
				$this->load->view("Login_view",$data);
			}
		}
		else{
			$data["err"] = 'Wrong username or password.';
			$this->load->view("Login_view",$data);
		}
	}

	public function check_contract()
	{
	    $contract_no = trim($this->input->post("contract_no"));

	    $this->db->where("contract_no", $contract_no);
	    $this->db->where("active", 1);

	    $this->db->select("contractID, contract_no, nama_organisasi");
	    $this->db->where("contract_no", $contract_no);
	    $this->db->where("active", 1);
	    $contract = $this->db->get("contract_master")->row();

	    if ($contract) {

	        echo json_encode(array(
	            "valid" => true,
	            "message" => "✓ ID organisasi ".$contract->nama_organisasi." ditemukan."
	        ));

	    } else {

	        echo json_encode(array(
	            "valid" => false,
	            "message" => "✕ ID organisasi tidak ditemukan."
	        ));

	    }
	}

	public function check_username() {
		$this->load->model("Register_model");

		// Get Parameter
		$username = $this->input->get("username");

		$res = $this->Register_model->check_username($username);
		if ($res)
			echo 1;
		else
			echo 0;
	}

	public function check_email_register()
	{
	    $email = trim($this->input->post("email"));

	    if ($email == "") {
	        echo json_encode(array(
	            "valid" => false,
	            "message" => "Email wajib diisi."
	        ));
	        return;
	    }

	    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	        echo json_encode(array(
	            "valid" => false,
	            "message" => "Format email tidak valid."
	        ));
	        return;
	    }

	    $cek = $this->db
	        ->where("email", $email)
	        ->get("user_web")
	        ->num_rows();

	    if ($cek > 0) {
	        echo json_encode(array(
	            "valid" => false,
	            "message" => "Email sudah digunakan."
	        ));
	        return;
	    }

	    echo json_encode(array(
	        "valid" => true,
	        "message" => "Email tersedia."
	    ));
	}

	public function save_register() {
	    $this->load->model("Register_model");

	    $jenis_peserta   = trim($this->input->post("jenis_peserta"));
	    $nama            = trim($this->input->post("nama"));
	    $username        = trim($this->input->post("username"));
	    $password        = trim($this->input->post("password"));
	    $nama_lembaga    = trim($this->input->post("nama_lembaga"));
	    $kode_organisasi = trim($this->input->post("kode_organisasi"));
	    $jabatan         = trim($this->input->post("alamat"));
	    $kota            = trim($this->input->post("kota"));
	    $provinsi        = trim($this->input->post("provinsi"));
	    $email           = trim($this->input->post("email"));
	    $notelp          = trim($this->input->post("notelp"));

	    // ==========================
	    // Generate Username
	    // ==========================
	    $base_username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nama));

	    if (strlen($base_username) > 10) {
	        $base_username = substr($base_username, 0, 10);
	    }

	    $username = $base_username;

	    while (
	        $this->db->where("username", $username)
	                 ->get("user_web")
	                 ->num_rows() > 0
	    ) {
	        $username = $base_username . rand(100,999);
	    }

	    // ==========================
	    // Generate Password Random
	    // =======s===================
	    $plain_pasword = trim(strtoupper(substr(md5(uniqid()), 0, 8)));

	    $data_insert = array(
	        "username"          => $username,
	        "password"          => $this->encryption->encrypt($plain_pasword),
	        "employee_name"     => $nama,
	        "jabatan"           => $jabatan,
	        "email"             => $email,
	        "phone"             => $notelp,
	        "jenis_peserta"     => $jenis_peserta,
	        "nama_lembaga"      => $nama_lembaga,
	        "kode_organisasi"   => $kode_organisasi,
	        "kota"              => $kota,
	        "provinsi"          => $provinsi,
	        "active"            => 0,
	        "register_status"   => "pending",
	        "last_update"       => date("Y-m-d H:i:s")
	    );

	    $this->Register_model->add_data($data_insert);


	    // Contoh variable hasil generate
		$generated_username = $username;
		$generated_password = $plain_pasword;

		// Token aktivasi, sebaiknya simpan juga ke DB
		$activation_token = md5($generated_username . time() . rand(1000, 9999));

		$activation_link = $this->config->item("site_link") .
		                   "login/activate?token=" . $activation_token;

		// Simpan token aktivasi ke user, sesuaikan nama tabel & kolom
		$this->db->where("username", $generated_username);
		$this->db->update("user_web", array(
		    "activation_token" => $activation_token,
		    "active" => 0
		));

		$logo = $this->config->item("site_link") . "dist/img/logo.png";

		$content = "
		<div style='background:#f4f6f8;padding:40px 20px;font-family:Arial,Helvetica,sans-serif;'>

		  <div style='max-width:650px;margin:auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;'>

		    <div style='background:#0ea5e9;padding:28px 30px;text-align:center;color:#ffffff;'>
		      <img src='".$logo."' style='max-height:64px;max-width:230px;margin-bottom:18px;background:#ffffff;padding:10px;border-radius:10px;' alt='Logo'>
		      <h2 style='margin:0;font-size:22px;'>Aktivasi Akun Anda</h2>
		      <p style='margin:8px 0 0;font-size:13px;opacity:.95;'>
		        Akun Anda telah berhasil dibuat. Silakan aktivasi untuk mulai menggunakan aplikasi.
		      </p>
		    </div>

		    <div style='padding:30px;color:#374151;line-height:1.7;font-size:14px;'>

		      <p>Yth. <strong>".$nama."</strong>,</p>

		      <p>
		        Berikut adalah informasi akun Anda:
		      </p>

		      <div style='background:#f8fafc;border:1px solid #e5e7eb;border-radius:12px;padding:18px;margin:22px 0;'>
		        <table width='100%' cellpadding='0' cellspacing='0' style='font-size:14px;'>
		          <tr>
		            <td width='140' style='padding:8px 0;color:#6b7280;'>Username</td>
		            <td style='padding:8px 0;'><strong>".$generated_username."</strong></td>
		          </tr>
		          <tr>
		            <td style='padding:8px 0;color:#6b7280;'>Password</td>
		            <td style='padding:8px 0;color:#dc2626;'><strong>".$generated_password."</strong></td>
		          </tr>
		        </table>
		      </div>

		      <div style='text-align:center;margin:32px 0;'>
		        <a href='".$activation_link."'
		           style='background:#0ea5e9;color:#ffffff;text-decoration:none;padding:14px 30px;border-radius:10px;font-weight:bold;display:inline-block;'>
		          AKTIVASI AKUN
		        </a>
		      </div>

		      <p style='font-size:12px;color:#6b7280;'>
		        Jika tombol tidak dapat digunakan, salin link berikut:
		      </p>

		      <p style='word-break:break-all;font-size:12px;'>
		        <a href='".$activation_link."' style='color:#0ea5e9;'>".$activation_link."</a>
		      </p>

		      <hr style='border:none;border-top:1px solid #e5e7eb;margin:28px 0;'>

		      <p style='font-size:12px;color:#6b7280;'>
		        Demi keamanan, segera ubah password setelah berhasil login.
		      </p>

		      <p>
		        Hormat Kami,<br>
		        <strong>Administrator Sistem</strong>
		      </p>

		    </div>

		    <div style='background:#f8fafc;padding:18px;text-align:center;color:#6b7280;font-size:12px;border-top:1px solid #e5e7eb;'>
		      © ".date('Y')." ".$this->config->item("fromName").". All Rights Reserved.
		    </div>

		  </div>

		</div>
		";
		$response = $this->crawlSMTP(
		    $this->config->item("smtpUrl"),
		    $this->config->item("from"),
		    $this->config->item("fromName"),
		    $email,
		    "Aktivasi Akun - " . $generated_username,
		    $content
		);

	    redirect(base_url() . "login/success");
	}

	public function activate()
	{
	    $token = trim($this->input->get("token"));

	    if ($token == "") {
	        $data["title"] = "Aktivasi Gagal";
	        $data["message"] = "Token aktivasi tidak valid.";
	        $data["status"] = "error";
	        $data["login_url"] = base_url("login");

	        $this->load->view("Activation_result_view", $data);
	        return;
	    }

	    $user = $this->db
	        ->where("activation_token", $token)
	        ->get("user_web")
	        ->row();

	    if (!$user) {
	        $data["title"] = "Aktivasi Gagal";
	        $data["message"] = "Token aktivasi tidak ditemukan atau sudah pernah digunakan.";
	        $data["status"] = "error";
	        $data["login_url"] = base_url("login");

	        $this->load->view("Activation_result_view", $data);
	        return;
	    }

	    if ((int)$user->active == 1) {
	        $data["title"] = "Akun Sudah Aktif";
	        $data["message"] = "Akun Anda sudah aktif. Silakan login menggunakan username dan password Anda.";
	        $data["status"] = "success";
	        $data["login_url"] = base_url("login");

	        $this->load->view("Activation_result_view", $data);
	        return;
	    }

	    $this->db->where("userID", $user->userID);
	    $this->db->update("user_web", array(
	        "active" => 1,
	        "register_status" => "active",
	        "activation_token" => null,
	        "last_update" => date("Y-m-d H:i:s")
	    ));

	    $data["title"] = "Aktivasi Berhasil";
	    $data["message"] = "Akun Anda berhasil diaktivasi. Silakan login untuk mulai menggunakan aplikasi.";
	    $data["status"] = "success";
	    $data["login_url"] = base_url("login");

	    $this->load->view("Activation_result_view", $data);
	}

	public function success() {
		$this->load->view("Success_view");
	}
}