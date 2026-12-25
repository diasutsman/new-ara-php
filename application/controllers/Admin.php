<?php
require_once "Custom_CI_Controller.php";
/**
* 
*/
class Admin extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(false); 
		$this->load->helper("form");
	}

	public function index(){
		$this->load->view("Admin_view");
	}

	public function confirm(){
		$this->load->model("Login_model");

		$username = $this->input->POST("username");
		$password = $this->input->post("password");
		$data = array();

		$req = $this->Login_model->checkNonPeserta($username,$password);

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
					$this->session->set_userdata("superviseID", $user->superviseID);
					// $this->session->set_userdata("businessID", $user->businessID);
					redirect(site_url("Home"));
				// } else{
				// 	$data["err"] = 'Your account has been expired.';
				// 	$this->load->view("Login_view",$data);
				// }
			} else{
				$data["err"] = 'Your account is not active.';
				$this->load->view("Admin_view",$data);
			}
		}
		else{
			$data["err"] = 'Wrong username or password.';
			$this->load->view("Admin_view",$data);
		}
	}

	public function register(){
		$this->load->view("Admin_register_view");
	}

	public function confirm_register(){
		$name = $this->input->post("name");
		$email = $this->input->post("email");
		$password = $this->input->post("password");
		$data = array();

		// Validation
		if (empty($name) || empty($email) || empty($password)) {
			$data["err"] = "Semua field harus diisi.";
			$this->load->view("Admin_register_view", $data);
			return;
		}

		// Check if email/username already exists
		$this->load->model("User_model");
		if ($this->User_model->check_exists($email)) {
			$data["err"] = "Email sudah terdaftar.";
			$this->load->view("Admin_register_view", $data);
			return;
		}

		// Generate userID
		$query = $this->db->query("SELECT RIGHT(userID, 7) AS ID FROM user_web ORDER BY userID DESC LIMIT 1");
		$row = $query->row();
		if ($row != null) {
			$id = (int)$row->ID + 1;
			$userID = "US" . str_pad($id, 7, "0", STR_PAD_LEFT);
		} else {
			$userID = "US0000001";
		}

		// Insert Admin User
		$this->load->library('encryption');
		$insert_data = array(
			"userID" => $userID,
			"username" => $email, // Username is used as email for login
			"password" => $this->encryption->encrypt($password),
			"employee_name" => $name,
			"Position" => POSITION_ADMIN,
			"email" => $email,
			"active" => 1,
			"last_update" => date('Y-m-d H:i')
		);

		if ($this->db->insert('user_web', $insert_data)) {
			$this->session->set_flashdata('success', 'Registrasi admin berhasil! Silakan login.');
			redirect(site_url("Admin"));
		} else {
			$data["err"] = "Gagal melakukan registrasi. Silakan coba lagi.";
			$this->load->view("Admin_register_view", $data);
		}
	}

	public function violations() {
		$qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
		redirect(site_url("Violation") . $qs);
	}
}