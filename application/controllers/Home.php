<?php
require_once 'Custom_CI_Controller.php';

class Home extends Custom_CI_Controller{

    // Harus sama dengan FACE_MATCH_THRESHOLD di Profile_view.php (face-api, dipakai saat AI ragu).
    const FACE_MATCH_THRESHOLD = 0.70;

	function __construct() { 
         parent::__construct();
    }

    public function logout(){
		$this->session->unset_userdata("username");
		redirect(site_url("Login"));
    }

  //   public function index() {
  //   	$this->load->model("Corp_Model");
  //   	$data = array();
  //   	if($this->input->get("t") == null){
  //   		$m="day";
  //   	}
  //   	else{
  //   		$m=$this->input->get("t");
  //   	}
  //       if ($this->input->get("sd")==null) {
  //           $sd = date('Y-m-d', strtotime("-12 months"));     
  //       }
  //       else{
  //           $sd = $this->input->get("sd");
  //       }

  //       if ($this->input->get("ed")==null) {
  //           $ed = date('Y-m-d');  
  //       }
  //       else{
  //           $ed = $this->input->get("ed");
  //       }
  //       $data["param"] = $m;
  //   	$data["cert_count"] = $this->Corp_Model->getRequestNum('%');
  //       $data["cert_new"] = $this->Corp_Model->getRequestNum('N');
  //       $data["cert_pending"] = $this->Corp_Model->getRequestNum('P');
  //       $data["cert_apv"] = $this->Corp_Model->getRequestNum('A');
  //       $data["cert_rejected"] = $this->Corp_Model->getRequestNum('R');
  // //       $data["w_transaction_all"] = $this->Corp_Model->get_timely_project_value($m,ALL_PROJECT);
  // //       $data["w_transaction_sum"] = $this->Corp_Model->get_timely_project_value($m,FINISH);

  // //   	$data["transaction_all"] = $this->Corp_Model->get_project_value(ALL_PROJECT);
  // //   	$data["transaction_sum"] = $this->Corp_Model->get_project_value(FINISH);
  // //   	$data["invoice_paid_sum"] = $this->Corp_Model->get_paid_invoice($m);
  // //   	$data["expense_reimb_sum"] = $this->Corp_Model->get_expense_reimb($m);
  // //   	$data["member_count"] = $this->Corp_Model->get_member_count($m);
  // //   	$data["param"] = $m;

  // //   	$data["transaction_all"] = $this->Corp_Model->get_project_value(ALL_PROJECT);
  // //   	$data["transaction_limit"] = ($data["transaction_all"] == 0) ? 1 : $data["transaction_all"];
  // //   	$data["transaction_pending"] = $this->Corp_Model->get_project_value(NOT_FINISH);
  //   	$tr = $this->Corp_Model->get_monthly($m, $sd, $ed);
		// $data["monthly_trans"] = json_encode($tr["total"], JSON_NUMERIC_CHECK);
  //   	$data["apv"] = json_encode($tr["apv"],JSON_NUMERIC_CHECK);
  //       $data["rjc"] = json_encode($tr["rjc"],JSON_NUMERIC_CHECK);
  //       $data['timeStamp']=json_encode($tr["time"]);
  //       $data["sd"] = $sd;
  //       $data["ed"] = $ed;
  // //   	$data["total_cost"] = $this->Corp_Model->get_transaction_cost($m);

  // //   	$data["project"] = json_encode($this->Corp_Model->get_all_project(),JSON_NUMERIC_CHECK);
  //   	$data["unfinish_certif"] = $this->Corp_Model->get_progress_perso();
  //   	$data["group"] = $this->Corp_Model->get_progress_requests();

  //       if ($this->session->userdata("position") == POSITION_ADMIN) {
  //       	$this->load->view("Index", $data);
  //       } else {
  //           $this->load->view("Home_view", $data);
  //       }
  //   } 

    public function index()
    {
      if ($this->session->userdata("position") != POSITION_PESERTA) {
          $this->load->model("Classroom_model");
          $this->load->model("User_model");

          $userID = $this->session->userdata("userID");
          $data['classrooms'] = $this->Classroom_model->get_active_classroom_data();
          $data['total_classroom'] = count($data['classrooms']);
          $data['view_user'] = $this->User_model->get_all_req_user(1);
          $data['total_users'] = count($data['view_user']);

          $this->load->view("Home_view", $data);
      }
      else
          redirect("home/profile");
    }

    public function changepass(){
    	$this->load->view("Change_pass_view");
    }

    public function submitpass() {
        $this->load->model("User_model");

        // Get Parameter
        $userID = $this->session->userdata("userID");
        $oldpass = $this->input->post("oldpass");
        $newpass = $this->input->post("newpass");
        $confirm = $this->input->post("confirm");

        $data = array();
        $err = "";
        $user = $this->User_model->get_all_user_id($userID);
        if ($oldpass == "") {
            $err = "Old password must be filled !";
        } else if ($newpass == "") {
            $err = "New password must be filled !";
        } else if ($confirm == "") {
            $err = "Confirmation must be filled !";
        } else if ($this->encryption->decrypt($user->password) != $oldpass) {
            $err = "Old password does not match!";
        } else if ($newpass != $confirm) {
            $err = "New password and confirmation do not match";
        } else {
            $col = array("password" => $this->encryption->encrypt($newpass));
            $this->User_model->update($col, $userID);
            $err = "Password has been changed successfully !";
        }
        if ($err != "") {
            $data["err"] = $err;
            $this->load->view("Change_pass_view", $data);
        }
    }

    public function get_info_project()
    {
    	$this->load->model("Project_model");

		// Get Parameter
		$projectID = $this->input->post("id");
		//$cost = $this->Corp_Model->get_branch_cost("POSID");


		$rev = $this->Project_model->getProjectById($projectID);
		//$hpp = $this->Corp_Model->get_branch_cost($POSID);
    	echo json_encode($rev[0],JSON_NUMERIC_CHECK);
    }

    public function profile() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $userID = $this->session->userdata("userID");

        // Get Data
        $data["user"] = $this->User_model->get_all_user_by_id($userID);

        // Pencocokan wajah: face-api (default) atau OpenAI jika openai_face_enabled = TRUE.
        $this->load->library("openai_ktp");
        $data["face_ai_enabled"] = $this->openai_ktp->face_enabled();

        $this->load->view("Profile_view", $data);
    }

    public function edit_profile() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $userID = $this->session->userdata("userID");

        // Get Data
        $data["user"] = $this->User_model->get_all_user_by_id($userID);

        $this->load->view("Profile_edit_view", $data);
    }

    // public function save_profile() {
    //     // Get Model
    //     $this->load->model("User_model");

    //     // Get Parameter
    //     $name = $this->input->post("name");
    //     $birthDt = $this->input->post("birthDt");
    //     $nip = $this->input->post("nip");
    //     $gender = $this->input->post("gender");
    //     $jabatan = $this->input->post("jabatan");
    //     $unker = $this->input->post("unker");

    //     $data = array("employee_name" => $name,
    //                   "birthDt" => ($birthDt == "") ? null : $birthDt,
    //                   "nip" => $nip,
    //                   "gender" => $gender,
    //                   "jabatan" => $jabatan,
    //                   "unker" => $unker);

    //     // Save data to Database
    //     $userID = $this->session->userdata("userID");
    //     $this->User_model->update($data, $userID);


    //     redirect(base_url()."home/profile");
    // }

    public function save_profile() {
      $userID = $this->session->userdata("userID");

      $name    = trim($this->input->post("name"));
      $birthDt = trim($this->input->post("birthDt"));
      $nip     = trim($this->input->post("nip"));
      $gender  = trim($this->input->post("gender"));
      $jabatan = trim($this->input->post("jabatan"));
      $unker   = trim($this->input->post("unker"));
      $dynamic_fields = $this->input->post('dynamic_fields');

      if (!is_array($dynamic_fields)) {
          $dynamic_fields = [];
      }

      $data_update = array(
          "employee_name" => $name,
          "birthDt"       => ($birthDt == "" || $birthDt == null) ? null : date('Y-m-d', strtotime($birthDt)),
          "nip"           => $nip,
          "gender"        => $gender,
          "jabatan"       => $jabatan,
          "unker"         => $unker,
          'dynamic_fields_value'  => json_encode($dynamic_fields),
          "last_update"   => date("Y-m-d H:i:s")
      );

      if (!empty($_FILES["photo"]["name"])) {

          $config["upload_path"]   = "./uploads/";
          $config["allowed_types"] = "jpg|jpeg|png|webp";
          $config["max_size"]      = 2048;
          $config["encrypt_name"]  = TRUE;

          $this->load->library("upload", $config);

          if (!$this->upload->do_upload("photo")) {
              $this->session->set_flashdata("err", $this->upload->display_errors("", ""));
              redirect(base_url() . "home/profile");
              return;
          }

          $upload_data = $this->upload->data();
          $new_photo = $upload_data["file_name"];

          $old_user = $this->db
              ->where("userID", $userID)
              ->get("user_web")
              ->row();

          if ($old_user && $old_user->photo != "" && file_exists("./uploads/" . $old_user->photo)) {
              unlink("./uploads/" . $old_user->photo);
          }

          $data_update["photo"] = $new_photo;
      }

      $this->db->where("userID", $userID);
      $this->db->update("user_web", $data_update);

      $this->session->set_flashdata("success", "Profile berhasil diperbarui.");
      redirect(base_url() . "home/profile");
  }

  public function save_profile_ajax() {
      $userID = $this->session->userdata("userID");
      if (!$userID) {
          echo json_encode(["status" => "error", "message" => "Sesi berakhir. Silakan login kembali."]);
          return;
      }

      $name    = trim($this->input->post("name"));
      $birthDt = trim($this->input->post("birthDt"));
      $nip     = trim($this->input->post("nip"));
      $gender  = trim($this->input->post("gender"));
      $jabatan = trim($this->input->post("jabatan"));
      $unker   = trim($this->input->post("unker"));
      $dynamic_fields = $this->input->post('dynamic_fields');

      if (!is_array($dynamic_fields)) {
          $dynamic_fields = [];
      }

      $data_update = array(
          "employee_name"        => $name,
          "birthDt"              => ($birthDt == "" || $birthDt == null) ? null : date('Y-m-d', strtotime($birthDt)),
          "nip"                  => $nip,
          "gender"               => $gender,
          "jabatan"              => $jabatan,
          "unker"                => $unker,
          'dynamic_fields_value' => json_encode($dynamic_fields),
          "last_update"          => date("Y-m-d H:i:s")
      );

      $this->db->where("userID", $userID);
      $this->db->update("user_web", $data_update);

      echo json_encode([
          "status"  => "success",
          "message" => "Data profil berhasil disimpan otomatis.",
          "data"    => [
              "nip"  => $nip,
              "name" => $name
          ]
      ]);
  }

    /**
     * Baca NIK dari foto KTP memakai OpenAI vision (server-side).
     * Response:
     *  - {status:'ok', nik, is_ktp, confidence, note, model, elapsed_ms}
     *  - {status:'fallback', reason:'disabled'|'rate_limited'|'error'} => browser pakai Tesseract
     *  - {status:'error', message} => input tidak valid / sesi habis
     */
    public function ocr_ktp_ai() {
        $userID = $this->session->userdata("userID");
        if (!$userID) {
            return $this->_json(["status" => "error", "message" => "Sesi login Anda telah berakhir. Silakan login kembali."]);
        }

        $data_url = (string) $this->input->post("ktp_image");
        if (strlen($data_url) > 8 * 1024 * 1024) {
            return $this->_json(["status" => "error", "message" => "Ukuran foto KTP terlalu besar."]);
        }
        if (!preg_match('#^data:(image/(?:jpeg|png|webp));base64,#', $data_url, $m)) {
            return $this->_json(["status" => "error", "message" => "Format foto KTP tidak valid."]);
        }
        $mime = $m[1];
        $binary = base64_decode(substr($data_url, strpos($data_url, ",") + 1), true);
        if (!$binary || !@getimagesizefromstring($binary)) {
            return $this->_json(["status" => "error", "message" => "File foto KTP rusak atau bukan gambar."]);
        }

        // Upload baru membatalkan hasil pembacaan sebelumnya (termasuk hasil pencocokan wajah).
        $this->_clear_kyc_ai_tmp();
        $this->session->unset_userdata("kyc_ai");
        $this->_clear_kyc_face_tmp();
        $this->session->unset_userdata("kyc_face");

        $this->load->library("openai_ktp");
        if (!$this->openai_ktp->is_enabled()) {
            $this->session->set_userdata("kyc_ai", ["status" => "fallback", "reason" => "disabled", "at" => time()]);
            return $this->_json(["status" => "fallback", "reason" => "disabled"]);
        }

        // Rate limit per peserta (session).
        $now = time();
        $window = $this->openai_ktp->rate_window();
        $calls = array_values(array_filter(
            (array) $this->session->userdata("kyc_ai_calls"),
            function ($t) use ($now, $window) { return is_numeric($t) && $t > $now - $window; }
        ));
        if (count($calls) >= $this->openai_ktp->rate_limit()) {
            $this->session->set_userdata("kyc_ai", ["status" => "fallback", "reason" => "rate_limited", "at" => $now]);
            return $this->_json([
                "status"  => "fallback",
                "reason"  => "rate_limited",
                "message" => "Batas pembacaan AI tercapai. Sistem memakai OCR lokal."
            ]);
        }
        $calls[] = $now;
        $this->session->set_userdata("kyc_ai_calls", $calls);

        $res = $this->openai_ktp->read_nik($binary, $mime);

        if (!$res["ok"]) {
            log_message("error", "[ocr_ktp_ai] user " . $userID . ": " . $res["error"]);
            $this->session->set_userdata("kyc_ai", ["status" => "fallback", "reason" => "error", "at" => $now]);
            return $this->_json([
                "status"  => "fallback",
                "reason"  => "error",
                "message" => (ENVIRONMENT === "development") ? $res["error"] : "Layanan AI sedang tidak tersedia."
            ]);
        }

        // Simpan foto yang benar-benar dibaca AI; file inilah yang nanti disimpan sebagai foto KTP.
        $ext = ($mime === "image/png") ? "png" : (($mime === "image/webp") ? "webp" : "jpg");
        $tmp_name = "ktp_ai_" . $userID . "_" . $now . "_" . uniqid() . "." . $ext;
        $saved = @file_put_contents($this->_kyc_tmp_dir() . $tmp_name, $binary) !== false;

        $this->session->set_userdata("kyc_ai", [
            "status"     => "ok",
            "nik"        => $res["nik"],
            "is_ktp"     => $res["is_ktp"],
            "confidence" => $res["confidence"],
            "note"       => $res["note"] ?? "",
            "elapsed_ms" => $res["elapsed_ms"] ?? null,
            "file"       => $saved ? $tmp_name : null,
            "at"         => $now
        ]);

        $out = [
            "status"     => "ok",
            "nik"        => $res["nik"],
            "is_ktp"     => $res["is_ktp"],
            "confidence" => $res["confidence"],
            "note"       => $res["note"],
            "model"      => $res["model"],
            "elapsed_ms" => $res["elapsed_ms"]
        ];
        if (ENVIRONMENT === "development") {
            $out["debug"] = $res["raw"];
        }
        return $this->_json($out);
    }

    private function _json($data) {
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data);
        return null;
    }

    private function _kyc_tmp_dir() {
        $dir = "./uploads/ktp/tmp/";
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        if (!file_exists($dir . ".htaccess")) {
            @file_put_contents($dir . ".htaccess", "Require all denied\n");
        }
        return $dir;
    }

    private function _clear_kyc_ai_tmp() {
        $ai = $this->session->userdata("kyc_ai");
        if (is_array($ai) && !empty($ai["file"])) {
            $path = $this->_kyc_tmp_dir() . basename($ai["file"]);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    private function _selfie_tmp_dir() {
        $dir = "./uploads/selfie/tmp/";
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        if (!file_exists($dir . ".htaccess")) {
            @file_put_contents($dir . ".htaccess", "Require all denied\n");
        }
        return $dir;
    }

    private function _clear_kyc_face_tmp() {
        $face = $this->session->userdata("kyc_face");
        if (is_array($face) && !empty($face["file"])) {
            $path = $this->_selfie_tmp_dir() . basename($face["file"]);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    /**
     * Decode data URL gambar (jpeg/png/webp) => ['binary' => ..., 'mime' => ...] atau null.
     */
    private function _decode_image_data_url($data_url) {
        $data_url = (string) $data_url;
        if ($data_url === "" || strlen($data_url) > 8 * 1024 * 1024) {
            return null;
        }
        if (!preg_match('#^data:(image/(?:jpeg|png|webp));base64,#', $data_url, $m)) {
            return null;
        }
        $binary = base64_decode(substr($data_url, strpos($data_url, ",") + 1), true);
        if (!$binary || !@getimagesizefromstring($binary)) {
            return null;
        }
        return ["binary" => $binary, "mime" => $m[1]];
    }

    /**
     * Cocokkan wajah foto KTP vs selfie memakai OpenAI vision (server-side) + cek keaslian selfie.
     * Response:
     *  - {status:'ok', decision:'match'|'mismatch'|'uncertain'|'not_live'|'no_face', ...}
     *  - {status:'fallback', reason:'disabled'|'rate_limited'|'error'} => browser pakai face-api
     *  - {status:'error', message} => input tidak valid / sesi habis
     */
    public function face_match_ai() {
        $userID = $this->session->userdata("userID");
        if (!$userID) {
            return $this->_json(["status" => "error", "message" => "Sesi login Anda telah berakhir. Silakan login kembali."]);
        }

        $selfie = $this->_decode_image_data_url($this->input->post("selfie_image"));
        if (!$selfie) {
            return $this->_json(["status" => "error", "message" => "Foto selfie tidak valid. Silakan ambil foto ulang."]);
        }

        // Utamakan foto KTP yang dibaca AI untuk NIK (file inilah yang nanti disimpan).
        $ktp = null;
        $kyc_ai = $this->session->userdata("kyc_ai");
        if (is_array($kyc_ai) && !empty($kyc_ai["file"])) {
            $ktp_path = $this->_kyc_tmp_dir() . basename($kyc_ai["file"]);
            if (is_file($ktp_path)) {
                $ktp_bin = file_get_contents($ktp_path);
                $info = @getimagesizefromstring($ktp_bin);
                if ($info) {
                    $ktp = ["binary" => $ktp_bin, "mime" => $info["mime"]];
                }
            }
        }
        if (!$ktp) {
            $ktp = $this->_decode_image_data_url($this->input->post("ktp_image"));
        }
        if (!$ktp) {
            return $this->_json(["status" => "error", "message" => "Foto KTP tidak ditemukan. Silakan upload ulang foto KTP pada Langkah 2."]);
        }

        $this->_clear_kyc_face_tmp();
        $this->session->unset_userdata("kyc_face");

        $this->load->library("openai_ktp");
        if (!$this->openai_ktp->face_enabled()) {
            return $this->_json(["status" => "fallback", "reason" => "disabled"]);
        }

        // Rate limit pencocokan wajah (terpisah dari pembacaan NIK).
        $now = time();
        $window = $this->openai_ktp->rate_window();
        $calls = array_values(array_filter(
            (array) $this->session->userdata("kyc_face_calls"),
            function ($t) use ($now, $window) { return is_numeric($t) && $t > $now - $window; }
        ));
        if (count($calls) >= $this->openai_ktp->face_rate_limit()) {
            $this->session->set_userdata("kyc_face", ["status" => "fallback", "reason" => "rate_limited", "at" => $now]);
            return $this->_json([
                "status"  => "fallback",
                "reason"  => "rate_limited",
                "message" => "Batas pencocokan wajah AI tercapai. Sistem memakai pencocokan lokal."
            ]);
        }
        $calls[] = $now;
        $this->session->set_userdata("kyc_face_calls", $calls);

        $res = $this->openai_ktp->compare_faces($ktp["binary"], $ktp["mime"], $selfie["binary"], $selfie["mime"]);

        if (!$res["ok"]) {
            log_message("error", "[face_match_ai] user " . $userID . ": " . $res["error"]);
            $this->session->set_userdata("kyc_face", ["status" => "fallback", "reason" => "error", "at" => $now]);
            return $this->_json([
                "status"  => "fallback",
                "reason"  => "error",
                "message" => (ENVIRONMENT === "development") ? $res["error"] : "Layanan AI sedang tidak tersedia."
            ]);
        }

        // Simpan selfie yang benar-benar dinilai AI; file inilah yang nanti disimpan sebagai foto selfie.
        $ext = ($selfie["mime"] === "image/png") ? "png" : (($selfie["mime"] === "image/webp") ? "webp" : "jpg");
        $tmp_name = "selfie_ai_" . $userID . "_" . $now . "_" . uniqid() . "." . $ext;
        $saved = @file_put_contents($this->_selfie_tmp_dir() . $tmp_name, $selfie["binary"]) !== false;

        $this->session->set_userdata("kyc_face", [
            "status"              => "ok",
            "decision"            => $res["decision"],
            "same_person"         => $res["same_person"],
            "confidence"          => $res["confidence"],
            "live"                => $res["selfie_is_live"],
            "selfie_is_live"      => $res["selfie_is_live"],
            "ktp_has_face"        => $res["ktp_has_face"] ?? true,
            "selfie_has_one_face" => $res["selfie_has_one_face"] ?? true,
            "reason"              => $res["reason"] ?? "",
            "model"               => $res["model"] ?? "",
            "elapsed_ms"          => $res["elapsed_ms"] ?? null,
            "file"                => $saved ? $tmp_name : null,
            "at"                  => $now
        ]);

        $out = [
            "status"              => "ok",
            "decision"            => $res["decision"],
            "same_person"         => $res["same_person"],
            "confidence"          => $res["confidence"],
            "selfie_is_live"      => $res["selfie_is_live"],
            "ktp_has_face"        => $res["ktp_has_face"],
            "selfie_has_one_face" => $res["selfie_has_one_face"],
            "reason"              => $res["reason"],
            "model"               => $res["model"],
            "elapsed_ms"          => $res["elapsed_ms"]
        ];
        if (ENVIRONMENT === "development") {
            $out["debug"] = $res["raw"];
        }
        return $this->_json($out);
    }

    private function _ensure_kyc_meta_column() {
        static $checked = false;
        if ($checked) return;
        $checked = true;
        if (!$this->db->field_exists("kyc_meta", "user_web")) {
            @$this->db->query("ALTER TABLE user_web ADD COLUMN kyc_meta TEXT NULL");
        }
    }

    private function _apply_kyc_status_columns(&$data, $status) {
        if ($this->db->field_exists("face_status", "user_web")) {
            $data["face_status"] = $status;
        }
        if ($this->db->field_exists("ace_status", "user_web")) {
            $data["ace_status"] = $status;
        }
        if ($this->db->field_exists("nik_match_status", "user_web")) {
            $data["nik_match_status"] = $status;
        }
        if ($this->db->field_exists("ik_match_status", "user_web")) {
            $data["ik_match_status"] = $status;
        }
    }

    public function save_kyc_verification() {
        $userID = $this->session->userdata("userID");
        if (!$userID) {
            echo json_encode([
                "status" => "error",
                "message" => "Sesi login Anda telah berakhir. Silakan login kembali."
            ]);
            return;
        }

        $this->_ensure_kyc_meta_column();

        $nip = trim($this->input->post("nik"));
        $ocr_nik = trim($this->input->post("ocr_nik"));
        $kyc_score = $this->input->post("kyc_score");
        $ktp_base64 = $this->input->post("ktp_image");
        $selfie_base64 = $this->input->post("selfie_image");
        $raw_kyc_meta = $this->input->post("kyc_meta");
        $client_meta = [];
        if (!empty($raw_kyc_meta) && is_string($raw_kyc_meta)) {
            $decoded_meta = json_decode($raw_kyc_meta, true);
            if (is_array($decoded_meta)) {
                $client_meta = $decoded_meta;
            }
        }

        $old_user = $this->db
            ->where("userID", $userID)
            ->get("user_web")
            ->row();

        $has_new_ktp = !empty($_FILES["ktp_file"]["name"]) || (!empty($ktp_base64) && strpos($ktp_base64, "data:image") === 0);
        $has_new_selfie = !empty($_FILES["selfie_file"]["name"]) || (!empty($selfie_base64) && strpos($selfie_base64, "data:image") === 0);

        // Jika user sudah terverifikasi sebelumnya dan tidak mengupload foto baru, jangan buat gagal
        if ($old_user && $old_user->ktp_status === 'verified' && !empty($old_user->ktp_path) && !empty($old_user->selfie_path) && !$has_new_ktp && !$has_new_selfie) {
            echo json_encode([
                "status" => "success",
                "message" => "Data validasi identitas Anda sudah terverifikasi sebelumnya.",
                "data" => [
                    "ktp_path" => $old_user->ktp_path,
                    "selfie_path" => $old_user->selfie_path,
                    "nik" => $old_user->nip,
                    "ocr_nik" => $old_user->ktp_ocr_nik,
                    "kyc_score" => $old_user->kyc_score,
                    "verified_at" => $old_user->kyc_verified_at
                ]
            ]);
            return;
        }

        if (empty($nip) || strlen(preg_replace('/\\D/', '', $nip)) < 16) {
            echo json_encode([
                "status" => "error",
                "message" => "NIK 16 digit wajib diisi dengan benar."
            ]);
            return;
        }

        // Jika OpenAI aktif, NIK KTP diambil dari hasil pembacaan server (session),
        // bukan dari ocr_nik kiriman browser.
        $nip_digits = preg_replace('/\D/', '', $nip);
        $ai_ktp_file = null;
        $this->load->library("openai_ktp");
        if ($this->openai_ktp->is_enabled()) {
            $kyc_ai = $this->session->userdata("kyc_ai");
            $ai_error = null;
            if (empty($kyc_ai) || !is_array($kyc_ai)) {
                if ($old_user && $old_user->ktp_status === 'verified' && !empty($old_user->ktp_path) && !$has_new_ktp) {
                    // Pakai KTP yang sudah terverifikasi sebelumnya
                } else {
                    $ai_error = "Hasil pembacaan foto KTP tidak ditemukan. Silakan upload ulang foto KTP pada Langkah 2.";
                }
            } else if (($kyc_ai["status"] ?? "") === "ok") {
                if (empty($kyc_ai["is_ktp"])) {
                    $ai_error = "Foto yang diupload tidak terdeteksi sebagai KTP. Silakan upload foto sisi depan KTP.";
                } else if (empty($kyc_ai["nik"])) {
                    $ai_error = "NIK pada foto KTP tidak terbaca jelas. Silakan upload foto KTP yang lebih terang dan tajam.";
                } else if ($kyc_ai["nik"] !== $nip_digits) {
                    $ai_error = "NIK yang Anda isi (" . $nip_digits . ") tidak sama dengan NIK terbaca dari KTP (" . $kyc_ai["nik"] . ").";
                } else {
                    $ocr_nik = $kyc_ai["nik"];
                    if (!empty($kyc_ai["file"])) {
                        $tmp_path = $this->_kyc_tmp_dir() . basename($kyc_ai["file"]);
                        if (is_file($tmp_path)) {
                            $ai_ktp_file = $tmp_path;
                        }
                    }
                }
            }
            // status 'fallback' (AI error / rate limit) => perilaku lama (Tesseract di browser).

            if ($ai_error) {
                echo json_encode(["status" => "error", "message" => $ai_error]);
                return;
            }
        }

        // Jika pencocokan wajah OpenAI aktif (openai_face_enabled), keputusan wajah diambil dari session kyc_face.
        // Default (nonaktif) => face-api di browser seperti sebelumnya.
        $ai_selfie_file = null;
        if ($this->openai_ktp->face_enabled()) {
            $kyc_face = $this->session->userdata("kyc_face");
            $face_error = null;
            if (empty($kyc_face) || !is_array($kyc_face)) {
                $face_error = "Hasil pencocokan wajah tidak ditemukan. Silakan klik Verifikasi Sekarang lagi.";
            } else if (($kyc_face["status"] ?? "") === "ok") {
                switch ($kyc_face["decision"] ?? "") {
                    case "match":
                        break;
                    case "uncertain":
                        // AI ragu => face-api (jarak dari browser) yang menentukan.
                        if (!is_numeric($kyc_score) || floatval($kyc_score) >= self::FACE_MATCH_THRESHOLD) {
                            $face_error = "Wajah selfie belum cukup mirip dengan foto KTP. Silakan ambil selfie ulang dengan pencahayaan yang baik.";
                        }
                        break;
                    case "not_live":
                        $face_error = "Selfie terdeteksi bukan foto langsung (foto dari layar, foto cetak, atau foto dokumen). Silakan ambil selfie ulang langsung dari kamera.";
                        break;
                    case "no_face":
                        $face_error = "Wajah pada selfie tidak terdeteksi dengan jelas. Silakan ambil selfie ulang.";
                        break;
                    case "mismatch":
                        $face_error = "Wajah pada selfie tidak sesuai dengan foto KTP. Silakan ambil selfie ulang atau upload foto KTP yang lebih jelas.";
                        break;
                    default:
                        $face_error = "Hasil pencocokan wajah tidak valid. Silakan klik Verifikasi Sekarang lagi.";
                }
                if (!$face_error && !empty($kyc_face["file"])) {
                    $tmp_selfie = $this->_selfie_tmp_dir() . basename($kyc_face["file"]);
                    if (is_file($tmp_selfie)) {
                        $ai_selfie_file = $tmp_selfie;
                    }
                }
            }
            // status 'fallback' (AI mati / rate limit / error) => perilaku lama (face-api di browser).

            if ($face_error) {
                echo json_encode(["status" => "error", "message" => $face_error]);
                return;
            }
        }

        // Prepare folders
        $ktp_dir = "./uploads/ktp/";
        $selfie_dir = "./uploads/selfie/";
        if (!is_dir($ktp_dir)) {
            @mkdir($ktp_dir, 0777, true);
        }
        if (!is_dir($selfie_dir)) {
            @mkdir($selfie_dir, 0777, true);
        }

        $old_user = $this->db
            ->where("userID", $userID)
            ->get("user_web")
            ->row();

        $kyc_ai_sess = $this->session->userdata("kyc_ai");
        $kyc_face_sess = $this->session->userdata("kyc_face");

        $final_ocr_nik = !empty($ocr_nik) ? $ocr_nik : $nip;
        $has_ai_face = is_array($kyc_face_sess) && ($kyc_face_sess["status"] ?? "") === "ok" && ($kyc_face_sess["decision"] ?? "") === "match";
        $has_ai_ocr = is_array($kyc_ai_sess) && ($kyc_ai_sess["status"] ?? "") === "ok";

        $ocr_source = $client_meta["ocr_source"] ?? ($has_ai_ocr ? "openai" : "tesseract");
        $face_source = $client_meta["face_source"] ?? ($has_ai_face ? "openai" : "faceapi");
        $score_num = ($kyc_score !== "" && $kyc_score !== null && is_numeric($kyc_score)) ? floatval($kyc_score) : null;

        $meta_to_save = array_merge([
            "mode"                => "auto",
            "ocr_source"          => $ocr_source,
            "ocr_nik"             => $final_ocr_nik,
            "ocr_confidence"      => $client_meta["ocr_confidence"] ?? ($has_ai_ocr ? ($kyc_ai_sess["confidence"] ?? "high") : "high"),
            "ocr_elapsed_ms"      => $client_meta["ocr_elapsed_ms"] ?? ($has_ai_ocr ? ($kyc_ai_sess["elapsed_ms"] ?? null) : null),
            "ocr_note"            => $client_meta["ocr_note"] ?? ($has_ai_ocr ? ($kyc_ai_sess["note"] ?? "") : ""),
            "check_nik_text"      => $client_meta["check_nik_text"] ?? "NIK memiliki 16 digit.",
            "check_ocr_text"      => $client_meta["check_ocr_text"] ?? ($ocr_source === "openai" ? "NIK input sama dengan hasil pembacaan AI." : "NIK input sama dengan hasil OCR."),
            "check_ktp_face_text" => $client_meta["check_ktp_face_text"] ?? ($face_source === "openai" ? "Wajah pada foto KTP terlihat jelas (AI)." : "Wajah KTP terdeteksi dan descriptor tersedia."),
            "check_selfie_text"   => $client_meta["check_selfie_text"] ?? ($face_source === "openai" ? "Selfie live dengan satu wajah (AI)." : "Wajah pada foto kamera berhasil diproses."),
            "result_nik_input"    => $nip,
            "result_nik_ocr"      => $final_ocr_nik,
            "result_distance"     => $client_meta["result_distance"] ?? ($score_num !== null ? number_format($score_num, 4, ".", "") : ($face_source === "openai" ? "AI" : "-")),
            "result_face_match"   => $client_meta["result_face_match"] ?? ($face_source === "openai" ? "MATCH (AI)" : "MATCH (face-api)"),
            "face_source"         => $face_source,
            "face_ok"             => true,
            "face_decision"       => $client_meta["face_decision"] ?? ($has_ai_face ? ($kyc_face_sess["decision"] ?? "match") : "match"),
            "face_live"           => $client_meta["face_live"] ?? ($has_ai_face ? (bool)($kyc_face_sess["selfie_is_live"] ?? true) : true),
            "face_confidence"     => $client_meta["face_confidence"] ?? ($has_ai_face ? ($kyc_face_sess["confidence"] ?? "high") : "high"),
            "face_reason"         => $client_meta["face_reason"] ?? ($has_ai_face ? ($kyc_face_sess["reason"] ?? "") : "Wajah dicocokkan menggunakan face-api di browser."),
            "final_title"         => $client_meta["final_title"] ?? "VERIFIKASI BERHASIL",
            "final_message"       => $client_meta["final_message"] ?? ("Identitas NIK dan foto wajah sesuai dengan data pada foto KTP. Data validasi telah tersimpan ke sistem. NIK: " . $final_ocr_nik . ". " . ($face_source === "openai" ? "Wajah dicocokkan oleh AI." : ($score_num !== null ? "Face distance: " . number_format($score_num, 4, ".", "") . "." : "")) . " Anda dapat langsung melanjutkan ke ujian.")
        ], $client_meta);

        $data_update = array(
            "nip"              => $nip,
            "ktp_ocr_nik"      => $final_ocr_nik,
            "ktp_status"       => "verified",
            "kyc_score"        => $score_num,
            "kyc_verified_at"  => date("Y-m-d H:i:s"),
            "kyc_error"        => null,
            "kyc_meta"         => json_encode($meta_to_save, JSON_UNESCAPED_UNICODE),
            "last_update"      => date("Y-m-d H:i:s")
        );
        $this->_apply_kyc_status_columns($data_update, "verified");

        // 1. Process KTP image (foto yang dibaca AI, file upload, atau base64)
        if ($ai_ktp_file) {
            $ext = strtolower(pathinfo($ai_ktp_file, PATHINFO_EXTENSION)) ?: "jpg";
            $ktp_filename = "ktp_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
            if (@rename($ai_ktp_file, $ktp_dir . $ktp_filename)) {
                if ($old_user && !empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
                    @unlink("./uploads/" . $old_user->ktp_path);
                }
                $data_update["ktp_path"] = "ktp/" . $ktp_filename;
            }
        } else if (!empty($_FILES["ktp_file"]["name"])) {
            $ext = strtolower(pathinfo($_FILES["ktp_file"]["name"], PATHINFO_EXTENSION));
            if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
                $ext = "jpg";
            }
            $ktp_filename = "ktp_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
            if (move_uploaded_file($_FILES["ktp_file"]["tmp_name"], $ktp_dir . $ktp_filename)) {
                if ($old_user && !empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
                    @unlink("./uploads/" . $old_user->ktp_path);
                }
                $data_update["ktp_path"] = "ktp/" . $ktp_filename;
            }
        } else if (!empty($ktp_base64) && strpos($ktp_base64, "data:image") === 0) {
            $ktp_parts = explode(",", $ktp_base64);
            $decoded_ktp = base64_decode($ktp_parts[1] ?? "");
            if ($decoded_ktp) {
                $ktp_filename = "ktp_user_" . $userID . "_" . time() . "_" . uniqid() . ".jpg";
                if (file_put_contents($ktp_dir . $ktp_filename, $decoded_ktp)) {
                    if ($old_user && !empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
                        @unlink("./uploads/" . $old_user->ktp_path);
                    }
                    $data_update["ktp_path"] = "ktp/" . $ktp_filename;
                }
            }
        }

        // 2. Process Selfie image (selfie yang dinilai AI, file upload, atau base64)
        if ($ai_selfie_file) {
            $ext = strtolower(pathinfo($ai_selfie_file, PATHINFO_EXTENSION)) ?: "jpg";
            $selfie_filename = "selfie_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
            if (@rename($ai_selfie_file, $selfie_dir . $selfie_filename)) {
                if ($old_user && !empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
                    @unlink("./uploads/" . $old_user->selfie_path);
                }
                $data_update["selfie_path"] = "selfie/" . $selfie_filename;
            }
        } else if (!empty($_FILES["selfie_file"]["name"])) {
            $ext = strtolower(pathinfo($_FILES["selfie_file"]["name"], PATHINFO_EXTENSION));
            if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
                $ext = "jpg";
            }
            $selfie_filename = "selfie_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
            if (move_uploaded_file($_FILES["selfie_file"]["tmp_name"], $selfie_dir . $selfie_filename)) {
                if ($old_user && !empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
                    @unlink("./uploads/" . $old_user->selfie_path);
                }
                $data_update["selfie_path"] = "selfie/" . $selfie_filename;
            }
        } else if (!empty($selfie_base64) && strpos($selfie_base64, "data:image") === 0) {
            $selfie_parts = explode(",", $selfie_base64);
            $decoded_selfie = base64_decode($selfie_parts[1] ?? "");
            if ($decoded_selfie) {
                $selfie_filename = "selfie_user_" . $userID . "_" . time() . "_" . uniqid() . ".jpg";
                if (file_put_contents($selfie_dir . $selfie_filename, $decoded_selfie)) {
                    if ($old_user && !empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
                        @unlink("./uploads/" . $old_user->selfie_path);
                    }
                    $data_update["selfie_path"] = "selfie/" . $selfie_filename;
                }
            }
        }

        $this->db->where("userID", $userID);
        $this->db->update("user_web", $data_update);

        $this->session->unset_userdata("kyc_ai");
        $this->session->unset_userdata("kyc_face");

        $saved_ktp_path = $data_update["ktp_path"] ?? ($old_user ? $old_user->ktp_path : "");
        $saved_selfie_path = $data_update["selfie_path"] ?? ($old_user ? $old_user->selfie_path : "");

        echo json_encode([
            "status" => "success",
            "message" => "Data validasi identitas, foto KTP, dan foto selfie berhasil disimpan ke sistem.",
            "data" => [
                "ktp_path" => $saved_ktp_path,
                "selfie_path" => $saved_selfie_path,
                "ktp_url" => !empty($saved_ktp_path) ? base_url() . "uploads/" . $saved_ktp_path : "",
                "selfie_url" => !empty($saved_selfie_path) ? base_url() . "uploads/" . $saved_selfie_path : "",
                "nik" => $data_update["nip"],
                "ocr_nik" => $data_update["ktp_ocr_nik"],
                "kyc_score" => $data_update["kyc_score"],
                "kyc_meta" => $meta_to_save,
                "verified_at" => $data_update["kyc_verified_at"]
            ]
        ]);
    }

    /**
     * Luluskan verifikasi identitas secara manual untuk kasus KTP usang / pudar / rusak
     * yang tidak dapat terbaca sempurna oleh OCR / deteksi wajah AI.
     */
    public function save_kyc_manual_override() {
        $userID = $this->session->userdata("userID");
        if (!$userID) {
            echo json_encode([
                "status" => "error",
                "message" => "Sesi login Anda telah berakhir. Silakan login kembali."
            ]);
            return;
        }

        $nip = trim($this->input->post("nik"));
        $reason = trim($this->input->post("reason"));
        if (empty($reason)) {
            $reason = "KTP fisik usang/pudar";
        }
        $ktp_base64 = $this->input->post("ktp_image");
        $selfie_base64 = $this->input->post("selfie_image");

        if (empty($nip) || strlen(preg_replace('/\D/', '', $nip)) < 16) {
            echo json_encode([
                "status" => "error",
                "message" => "NIK 16 digit wajib diisi dengan benar sesuai data KTP."
            ]);
            return;
        }

        $ktp_dir = "./uploads/ktp/";
        $selfie_dir = "./uploads/selfie/";
        if (!is_dir($ktp_dir)) {
            @mkdir($ktp_dir, 0777, true);
        }
        if (!is_dir($selfie_dir)) {
            @mkdir($selfie_dir, 0777, true);
        }

        $this->_ensure_kyc_meta_column();

        $old_user = $this->db
            ->where("userID", $userID)
            ->get("user_web")
            ->row();

        $manual_meta = [
            "mode"                => "manual",
            "ocr_source"          => "manual",
            "ocr_nik"             => $nip,
            "ocr_confidence"      => "high",
            "ocr_elapsed_ms"      => null,
            "ocr_note"            => "Disetujui secara manual (" . $reason . ").",
            "check_nik_text"      => "NIK 16 digit terkonfirmasi.",
            "check_ocr_text"      => "Disetujui manual (KTP usang).",
            "check_ktp_face_text" => "Disetujui manual (KTP usang).",
            "check_selfie_text"   => "Foto selfie wajah live tersimpan.",
            "result_nik_input"    => $nip,
            "result_nik_ocr"      => $nip,
            "result_distance"     => "Manual",
            "result_face_match"   => "MANUAL (KTP USANG)",
            "face_source"         => "manual",
            "face_ok"             => true,
            "face_decision"       => "match",
            "face_live"           => true,
            "face_confidence"     => "high",
            "face_reason"         => "Identitas diluluskan secara manual karena kondisi fisik KTP usang/pudar. Foto KTP dan foto selfie wajah telah disimpan sebagai arsip pengawas ujian.",
            "final_title"         => "VERIFIKASI BERHASIL (MANUAL / KTP USANG)",
            "final_message"       => "Identitas berhasil diluluskan secara manual karena kondisi fisik KTP usang/pudar. Foto KTP dan foto selfie wajah Anda telah tersimpan ke sistem untuk arsip pengawas ujian. Anda dapat langsung melanjutkan ke ujian assessment."
        ];

        $data_update = array(
            "nip"              => $nip,
            "ktp_ocr_nik"      => $nip,
            "ktp_status"       => "verified",
            "kyc_score"        => 0.0,
            "kyc_verified_at"  => date("Y-m-d H:i:s"),
            "kyc_error"        => "Verifikasi manual (" . $reason . ")",
            "kyc_meta"         => json_encode($manual_meta, JSON_UNESCAPED_UNICODE),
            "last_update"      => date("Y-m-d H:i:s")
        );
        $this->_apply_kyc_status_columns($data_update, "verified");

        // 1. Simpan foto KTP
        $ktp_saved = false;
        $kyc_ai = $this->session->userdata("kyc_ai");
        if (!empty($kyc_ai["file"])) {
            $tmp_path = $this->_kyc_tmp_dir() . basename($kyc_ai["file"]);
            if (is_file($tmp_path)) {
                $ext = strtolower(pathinfo($tmp_path, PATHINFO_EXTENSION)) ?: "jpg";
                $ktp_filename = "ktp_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
                if (@rename($tmp_path, $ktp_dir . $ktp_filename)) {
                    if ($old_user && !empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
                        @unlink("./uploads/" . $old_user->ktp_path);
                    }
                    $data_update["ktp_path"] = "ktp/" . $ktp_filename;
                    $ktp_saved = true;
                }
            }
        }

        if (!$ktp_saved && !empty($_FILES["ktp_file"]["name"])) {
            $ext = strtolower(pathinfo($_FILES["ktp_file"]["name"], PATHINFO_EXTENSION));
            if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
                $ext = "jpg";
            }
            $ktp_filename = "ktp_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
            if (move_uploaded_file($_FILES["ktp_file"]["tmp_name"], $ktp_dir . $ktp_filename)) {
                if ($old_user && !empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
                    @unlink("./uploads/" . $old_user->ktp_path);
                }
                $data_update["ktp_path"] = "ktp/" . $ktp_filename;
                $ktp_saved = true;
            }
        } else if (!$ktp_saved && !empty($ktp_base64) && strpos($ktp_base64, "data:image") === 0) {
            $ktp_parts = explode(",", $ktp_base64);
            $decoded_ktp = base64_decode($ktp_parts[1] ?? "");
            if ($decoded_ktp) {
                $ktp_filename = "ktp_user_" . $userID . "_" . time() . "_" . uniqid() . ".jpg";
                if (file_put_contents($ktp_dir . $ktp_filename, $decoded_ktp)) {
                    if ($old_user && !empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
                        @unlink("./uploads/" . $old_user->ktp_path);
                    }
                    $data_update["ktp_path"] = "ktp/" . $ktp_filename;
                    $ktp_saved = true;
                }
            }
        } else if (!$ktp_saved && $old_user && !empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
            $data_update["ktp_path"] = $old_user->ktp_path;
            $ktp_saved = true;
        }

        // 2. Simpan foto selfie
        $selfie_saved = false;
        $kyc_face = $this->session->userdata("kyc_face");
        if (!empty($kyc_face["file"])) {
            $tmp_selfie = $this->_selfie_tmp_dir() . basename($kyc_face["file"]);
            if (is_file($tmp_selfie)) {
                $ext = strtolower(pathinfo($tmp_selfie, PATHINFO_EXTENSION)) ?: "jpg";
                $selfie_filename = "selfie_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
                if (@rename($tmp_selfie, $selfie_dir . $selfie_filename)) {
                    if ($old_user && !empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
                        @unlink("./uploads/" . $old_user->selfie_path);
                    }
                    $data_update["selfie_path"] = "selfie/" . $selfie_filename;
                    $selfie_saved = true;
                }
            }
        }

        if (!$selfie_saved && !empty($_FILES["selfie_file"]["name"])) {
            $ext = strtolower(pathinfo($_FILES["selfie_file"]["name"], PATHINFO_EXTENSION));
            if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
                $ext = "jpg";
            }
            $selfie_filename = "selfie_user_" . $userID . "_" . time() . "_" . uniqid() . "." . $ext;
            if (move_uploaded_file($_FILES["selfie_file"]["tmp_name"], $selfie_dir . $selfie_filename)) {
                if ($old_user && !empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
                    @unlink("./uploads/" . $old_user->selfie_path);
                }
                $data_update["selfie_path"] = "selfie/" . $selfie_filename;
                $selfie_saved = true;
            }
        } else if (!$selfie_saved && !empty($selfie_base64) && strpos($selfie_base64, "data:image") === 0) {
            $selfie_parts = explode(",", $selfie_base64);
            $decoded_selfie = base64_decode($selfie_parts[1] ?? "");
            if ($decoded_selfie) {
                $selfie_filename = "selfie_user_" . $userID . "_" . time() . "_" . uniqid() . ".jpg";
                if (file_put_contents($selfie_dir . $selfie_filename, $decoded_selfie)) {
                    if ($old_user && !empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
                        @unlink("./uploads/" . $old_user->selfie_path);
                    }
                    $data_update["selfie_path"] = "selfie/" . $selfie_filename;
                    $selfie_saved = true;
                }
            }
        } else if (!$selfie_saved && $old_user && !empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
            $data_update["selfie_path"] = $old_user->selfie_path;
            $selfie_saved = true;
        }

        if (!$ktp_saved) {
            echo json_encode([
                "status" => "error",
                "message" => "Foto KTP belum diunggah. Harap unggah foto KTP pada Langkah 2."
            ]);
            return;
        }

        if (!$selfie_saved) {
            echo json_encode([
                "status" => "error",
                "message" => "Foto selfie wajah belum diambil. Harap ambil foto selfie pada Langkah 3."
            ]);
            return;
        }

        $this->db->where("userID", $userID);
        $this->db->update("user_web", $data_update);

        $this->session->unset_userdata("kyc_ai");
        $this->session->unset_userdata("kyc_face");

        echo json_encode([
            "status" => "success",
            "message" => "Verifikasi berhasil diluluskan secara manual (KTP Usang). Data identitas telah tersimpan.",
            "data" => [
                "ktp_path" => $data_update["ktp_path"],
                "selfie_path" => $data_update["selfie_path"],
                "ktp_url" => !empty($data_update["ktp_path"]) ? base_url() . "uploads/" . $data_update["ktp_path"] : "",
                "selfie_url" => !empty($data_update["selfie_path"]) ? base_url() . "uploads/" . $data_update["selfie_path"] : "",
                "nik" => $data_update["nip"],
                "ocr_nik" => $data_update["ktp_ocr_nik"],
                "kyc_score" => $data_update["kyc_score"],
                "kyc_meta" => $manual_meta,
                "verified_at" => $data_update["kyc_verified_at"]
            ]
        ]);
    }

    public function reset_kyc_verification() {
        $userID = $this->session->userdata("userID");
        if (!$userID) {
            echo json_encode([
                "status" => "error",
                "message" => "Sesi login Anda telah berakhir."
            ]);
            return;
        }

        $this->_ensure_kyc_meta_column();

        $old_user = $this->db
            ->where("userID", $userID)
            ->get("user_web")
            ->row();

        if ($old_user) {
            if (!empty($old_user->ktp_path) && file_exists("./uploads/" . $old_user->ktp_path)) {
                @unlink("./uploads/" . $old_user->ktp_path);
            }
            if (!empty($old_user->selfie_path) && file_exists("./uploads/" . $old_user->selfie_path)) {
                @unlink("./uploads/" . $old_user->selfie_path);
            }
        }

        $data_reset = array(
            "ktp_path"         => null,
            "selfie_path"      => null,
            "ktp_ocr_nik"      => null,
            "ktp_status"       => "pending",
            "kyc_score"        => null,
            "kyc_verified_at"  => null,
            "kyc_error"        => null,
            "kyc_meta"         => null,
            "last_update"      => date("Y-m-d H:i:s")
        );
        $this->_apply_kyc_status_columns($data_reset, "pending");

        $this->db->where("userID", $userID);
        $this->db->update("user_web", $data_reset);

        $this->_clear_kyc_ai_tmp();
        $this->session->unset_userdata("kyc_ai");
        $this->_clear_kyc_face_tmp();
        $this->session->unset_userdata("kyc_face");

        echo json_encode([
            "status" => "success",
            "message" => "Data validasi identitas berhasil direset. Silakan lakukan validasi kembali dari awal."
        ]);
    }

    public function get_settings()
    {
        // Get Model
        $this->load->model("Settings_model");

        // Get Settings
        $settings = $this->Settings_model->get_setting();

        echo json_encode($settings);
    }

    public function save_settings()
    {
        // Get Model
        $this->load->model("Settings_model");

        // Get Parameter
        $no_hp = $this->input->post("no_hp");

        // Update Data
        $dataToInsert = array("no_hp" => $no_hp, "last_update" => date('Y-m-d H:i'));
        $this->Settings_model->update($dataToInsert);

        echo 0;
    }
}