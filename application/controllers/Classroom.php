<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Classroom extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	function validate_date($x) {
		return ($x == "" || $x == null) ? null : date('Y-m-d',strtotime($x));
	}

	public function index(){
		$this->load->model("Classroom_model");

		if ($this->input->post("action")==null) {
			$req = 1;	
		} else {
			$req = $this->input->post("action");
		}

		$data["req"] = $req;
		$userID = $this->session->userdata("userID");
		if ($this->session->userdata("position") == POSITION_ADMIN) 
			$data['view_certif'] = $this->Classroom_model->get_all_req_classroom($userID, $req);
		else {
			$spv = explode(",", $this->session->userdata("superviseID"));
			$data['view_certif'] = $this->Classroom_model->get_in_active_classroom($spv);
		}

		$this->load->view("Classroom_view",$data);
	}

	private function build_dynamic_fields()
	{
	    $labels   = $this->input->post('dynamic_label');
	    $names    = $this->input->post('dynamic_name');
	    $types    = $this->input->post('dynamic_type');
	    $required = $this->input->post('dynamic_required');

	    $result = array();

	    if (!empty($labels)) {
	        foreach ($labels as $i => $label) {
	            $label = trim($label);
	            $name  = isset($names[$i]) ? trim($names[$i]) : '';
	            $type  = isset($types[$i]) ? trim($types[$i]) : 'text';

	            if ($label == '' || $name == '') {
	                continue;
	            }

	            $name = strtolower($name);
	            $name = preg_replace('/[^a-z0-9_]/', '_', $name);

	            $result[] = array(
	                'label'    => $label,
	                'name'     => $name,
	                'type'     => $type,
	                'required' => isset($required[$i]) ? 1 : 0
	            );
	        }
	    }

	    return json_encode($result);
	}

	public function View()
	{
		$this->load->model("Classroom_model");
		$this->load->model("Duration_type_model");
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Kompetensi_model");
		$data = array();

		$req = $this->input->get("d");
		$src =  $this->input->get("r");
		$userID = $this->session->userdata("userID");
		$data["req"] = $req;
		$data["src"] = $src;
		$data["request"] = $this->Classroom_model->get_classroom_by_id($req);
		$data["detail"] = $this->Classroom_model->get_enrolled_users($req);
		$data["list"] = $this->User_model->get_all_peserta_non_enroll($req);
		$data["exam"] = $this->Exam_model->get_all_classroom_exam_by_class($req, $userID);
		$data["category"] = $this->Exam_category_model->get_type_by_class($req);
		$data["kompetensi"] = $this->Kompetensi_model->get_type_by_class($req);
		$data['destinations'] = $this->Classroom_model->get_all_active_classroom();
		$this->load->view("Classroom_detail_view", $data);
	}

	public function get_classroom_server()
	{
		$this->load->model("Global_model");

		// Get Parameter
		$server = $this->input->get("server");

		$classroom = $this->Global_model->get_all_active_classroom($server);

		echo json_encode($classroom);
	}

	public function Copy()
	{
		$this->load->model("Classroom_model");

		// Get Parameter
		$classID = $this->input->get("d");
		$userID = $this->session->userdata("userID");

		$this->Classroom_model->copy_class($classID, $userID);

		redirect(base_url()."Classroom");
	}

	public function Copy_cross()
	{
		$this->load->model("Global_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$server = $this->input->get("server");
		$userID = $this->session->userdata("userID");

		$this->Global_model->copy_class($server, $classID, $userID);

		echo 0;
	}

	public function add_request_view(){

		// Get Data
		$userID = $this->session->userdata("userID");

		$this->load->view("Add_view_classroom.php");
	}

	public function edit_request_view(){
		$this->load->model("Classroom_model");

		$req = $this->input->get("d");
		$userID = $this->session->userdata("userID");
		$data["req"] = $req;
		$data["request"] = $this->Classroom_model->get_classroom_by_id($req);

		$this->load->view("Add_view_classroom.php", $data);
	}

	public function enroll_user()
	{
		// Load Model
		$this->load->model("Classroom_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$userID = $this->input->get("userID");

		// Enroll users
		$data = array("userID" => $userID,
					  "classID" => $classID,
					  "joinDt" => date('Y-m-d H:i'),
					  "active" => 1);
		$this->Classroom_model->enroll_users($data);
		redirect(base_url()."Classroom/view?d=".$classID);
	}

	public function remove_enroll()
	{
		// Load Model
		$this->load->model("Classroom_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$detailID = $this->input->get("detailID");

		// Remove Enrolled users
		$this->Classroom_model->remove_enrolled($detailID);
		redirect(base_url()."Classroom/view?d=".$classID);
	}

	public function save()
	{
		$this->load->model("Classroom_model");

		// Get Parameter
		$classNm = $this->input->post("classNm");
		$startDt = $this->input->post("startDt");
		$endDt = $this->input->post("endDt");
		$active = $this->input->post("active");
		$agreement = $this->input->post("agreement");
		$countdown = $this->input->post("countdown");
		$info = $this->input->post("info");		

		$data  = array( "classNm" => $classNm,
						"startDt" => ($startDt == "") ? null : date('Y-m-d H:i:s', strtotime($startDt)),
						"endDt" => ($endDt == "") ? null : date('Y-m-d H:i:s', strtotime($endDt)),
						"active" => (!isset($active)) ? 0 : $active,
						"agreement" => $agreement,
						"countdown" => $countdown,
						'dynamic_fields' => $this->build_dynamic_fields(),
						"info" => $info,
						"userID" => $this->session->userdata("userID"),
						"last_update" => date('Y-m-d H:i'));

		$this->Classroom_model->add_classroom($data);
		redirect(site_url("Classroom"));
	}

	public function update() {
		$this->load->model("Classroom_model");

		$ID = $this->input->post("reqID");
		$classNm = $this->input->post("classNm");
		$startDt = $this->input->post("startDt");
		$endDt = $this->input->post("endDt");
		$active = $this->input->post("active");
		$agreement = $this->input->post("agreement");
		$countdown = $this->input->post("countdown");
		$info = $this->input->post("info");	

		$dates = date("Y-m-d h:i:s");

		$data = array( "classNm" => $classNm,
						"startDt" => ($startDt == "") ? null : date('Y-m-d H:i:s', strtotime($startDt)),
						"endDt" => ($endDt == "") ? null : date('Y-m-d H:i:s', strtotime($endDt)),
						"active" => (!isset($active)) ? 0 : $active,
						"agreement" => $agreement,
						"countdown" => $countdown,
						'dynamic_fields' => $this->build_dynamic_fields(),
						"info" => $info,
						"userID" => $this->session->userdata("userID"),
						"last_update" => date('Y-m-d H:i'));

		$this->Classroom_model->update_classroom($ID,$data);
		redirect(site_url("Classroom"));
	}

	public function delete()
	{
		// Initialize Variable
		$this->load->model("Classroom_model");

		// Get Parameter
		$classID = $this->input->get("classID");

		// Remove
		$this->Classroom_model->remove_class($classID);
		redirect(base_url()."Classroom");
	}

	public function clear()
	{
		// Initialize Variable
		$this->load->model("Classroom_model");

		// Get Parameter
		$classID = $this->input->get("classID");

		// Remove
		$this->Classroom_model->clear_class($classID);
		redirect(base_url()."Classroom");
	}

	public function reset()
	{
		// Initialize Variable
		$this->load->model("Classroom_model");

		// Get Parameter
		$classID = $this->input->get("classID");

		// Remove
		$this->Classroom_model->reset_name($classID);
		redirect(base_url()."Classroom");
	}

	public function clear_recording()
	{
		// Initialize Variable
		$this->load->model("Response_model");

		// Get Parameter
		$classID = $this->input->get("classID");

		// Get Responses
		$responses = $this->Response_model->get_response_by_class($classID);

		// Remove file
		$folderPath = "./uploads/video";
		$files = glob($folderPath . '/*');
		
		foreach ($files as $r) {
			if (is_file($r)) {
				// Check if the file contains the search text
				foreach ($responses as $res) {
					$searchText = "video_".$res->responseID."_";
					if (strpos($r, $searchText) !== false) {
						unlink("./uploads/video/".basename($r));
					}
				}
				
			}
		}

		// Remove file
		$folderPath = "./uploads/screenshot";
		$files = glob($folderPath . '/*');
		
		foreach ($files as $r) {
			if (is_file($r)) {
				// Check if the file contains the search text
				foreach ($responses as $res) {
					$searchText = "screenshot_".$res->responseID."_";
					if (strpos($r, $searchText) !== false) {
						unlink("./uploads/screenshot/".basename($r));
					}
				}
				
			}
		}

		redirect(base_url()."Classroom");
	}

	public function agree()
	{
		// Initialize Variable
		$this->load->model("Agrmnt_model");

		// Get Parameter
		$classID = $this->input->post("classID");
		$userID = $this->session->userdata("userID");

		// Agree
		$data = array("classID" => $classID,
					  "userID" => $userID,
					  "agreeDt" => date('Y-m-d H:i'),
					  "last_update" => date('Y-m-d H:i'));
		$this->Agrmnt_model->add_agrmnt($data);
		echo 0;
	}

	public function get_classroom_datatable()
	{
		$this->load->model("Classroom_model");
		$this->load->helper('url');

		// Get DataTables parameters
		$draw = intval($this->input->get('draw'));
		$start = intval($this->input->get('start'));
		$length = intval($this->input->get('length'));

		// Get search value safely
		$search_param = $this->input->get('search');
		$search = isset($search_param['value']) ? $search_param['value'] : '';

		// Get order parameters safely
		$order_param = $this->input->get('order');
		if (isset($order_param[0])) {
			$order_column = intval($order_param[0]['column']);
			$order_dir = isset($order_param[0]['dir']) ? $order_param[0]['dir'] : 'ASC';
		} else {
			$order_column = 1;
			$order_dir = 'ASC';
		}

		// Get active filter from tabs
		$active_filter = $this->input->get('active_filter');
		if ($active_filter === null || $active_filter === '') {
			$active_filter = '1';
		}

		// Get data from model
		$result = $this->Classroom_model->get_all_classroom_datatable($start, $length, $search, $order_column, $order_dir, $active_filter);
		$data = $result['data'];
		$records_total = $result['records_total'];
		$records_filtered = $result['records_filtered'];

		// Format data for DataTables
		$formatted_data = array();
		foreach ($data as $row) {
			$classNm = htmlspecialchars($row->classNm, ENT_QUOTES, 'UTF-8');
			// Strip HTML tags and truncate description
			$info_raw = isset($row->info) ? strip_tags($row->info) : '-';
			$info = strlen($info_raw) > 50 ? substr($info_raw, 0, 50) . '...' : $info_raw;
			$info = htmlspecialchars($info, ENT_QUOTES, 'UTF-8');
			$startDt = isset($row->startDt) && $row->startDt ? date('d M Y H:i', strtotime($row->startDt)) : '-';
			$active = $row->active == 1 ? 'YES' : 'NO';

			// Build action dropdown
			$action_dropdown = '<div class="flex items-center gap-1">
				<div x-data="{ open: false }" class="relative">
					<button @click="open = !open" @click.outside="open = false" class="flex items-center gap-1 h-7 px-3 bg-cyan-600 rounded-md text-white text-xs font-bold hover:bg-cyan-700 transition-all">
						Manage
						<svg class="w-3.5 h-2" fill="currentColor" viewBox="0 0 14 8">
							<path d="M7 8L0 1h14z" />
						</svg>
					</button>
					<div x-show="open" x-transition x-cloak style="display:none" class="absolute right-0 mt-1 w-44 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
						<a href="' . base_url('Classroom/View?d=' . $row->classID) . '" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">View</a>
						<a href="#" class="btRecaps block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50" data-id="' . $row->classID . '" data-name="' . $classNm . '">Recaps Report</a>
						<!-- <a href="#" class="btGetAll block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50" data-id="' . $row->classID . '" data-name="' . $classNm . '">Get All Reports</a>
						<a href="#" class="btGetSpecial block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50" data-id="' . $row->classID . '" data-name="' . $classNm . '">Get All Special Reports</a> -->
						<a href="' . base_url('Classroom/edit_request_view?d=' . $row->classID) . '" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Edit</a>
						<a href="' . base_url('Classroom/Copy?d=' . $row->classID) . '" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Copy</a>
						<a href="#" class="btCrossCopyExam block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50" data-title="' . $classNm . '" data-id="' . $row->classID . '">Cross Copy</a>
						<a href="javascript:void(0)" onclick="resetName(\'' . $row->classID . '\')" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Reset User Name</a>
						<a href="javascript:void(0)" onclick="clearResponse(\'' . $row->classID . '\')" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Clear Response</a>
						<!-- <a href="javascript:void(0)" onclick="clearRecordings(\'' . $row->classID . '\')" class="block px-4 py-2 text-sm text-zinc-600 hover:bg-zinc-50">Clear Recordings</a> -->
						<a href="javascript:void(0)" onclick="confirmation(\'' . $row->classID . '\')" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Remove</a>
					</div>
				</div>
			</div>';

			$formatted_data[] = array(
				'',
				$classNm,
				$info,
				$startDt,
				$row->peserta_masuk ?? 0,
				$row->peserta_selesai ?? 0,
				$active,
				$action_dropdown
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
}