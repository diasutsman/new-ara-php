<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Exam extends Custom_CI_Controller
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

		$userID = $this->session->userdata("userID");
		$data['view_certif'] = $this->Classroom_model->get_all_classroom();

		$this->load->view("Classroom_view",$data);
	}

	public function View()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Question_type_model");
		$this->load->model("Question_category_model");
		$data = array();

		$req = $this->input->get("d");
		$data["req"] = $req;
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data["detail"] = $this->Exam_model->get_all_exam_questions($req);
		$data["type"] = $this->Question_type_model->get_type();
		$data["category"] = $this->Question_category_model->get_type_by_exam($req);
		$this->load->view("Exam_detail_view", $data);
	}

	public function Test()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$data = array();

		$req = $this->input->get("d");
		$userID = $this->session->userdata("userID");
		$data["req"] = $req;
		$data["user"] = $this->User_model->get_all_user_id($userID);
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data["exams"] = $this->Exam_model->get_all_step_exams($data["request"]->classID, $userID);
		$data["detail"] = $this->Exam_model->get_test_questions($req);
		$data['taken'] = $this->Response_model->get_response($req, $userID);

		if (sizeof($data['detail']) > 0)
			$this->load->view("Test_assessment_view", $data);
		else
			redirect(site_url("Exam/Take?d=".$req));
	}

	public function check_test()
	{
		// Load Models
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$this->load->model("Exam_model");

		// Get Parameter
		$examID = $this->input->post("examID");
		$json = $this->input->post("json");
		$responseList = json_decode($json, false);
		$quests = $this->Exam_model->get_test_questions($examID);
		$exam = $this->Exam_model->get_classroom_exam_by_id($examID);

		// Submit Response
		// $data = array("examID" => $examID,
		// 			  "responseDt" => date('Y-m-d H:i'),
		// 			  "userID" => $this->session->userdata("userID"),
		// 			  "last_update" => date('Y-m-d H:i'));
		// $responseID = $this->Response_model->add_response($data);
		$detail = array();
		$sub = array();
		$result = array();

		foreach ($quests as $q) {
			$detail[$q->questionID] = array();
			$sub[$q->questionID] = array();
		} 

		foreach ($responseList as $resp) {
			if (!isset($detail[$resp->questionID])) {
				$detail[$resp->questionID] = array();
				$sub[$resp->questionID] = array();
			}
			array_push($detail[$resp->questionID], $resp->answers);
			array_push($sub[$resp->questionID], $resp->answerID);
			// $result[$resp->questionID] = array("flag" => 0, "ans" => array());
		 	// $detail = array("responseID" => $responseID,
		 	// 				"questionID" => $resp->questionID,
		 	// 				"questionTypeID" => $resp->questionTypeID,
		 	// 				"answers" => $resp->answers,
		 	// 				"last_update" => date('Y-m-d H:i'),
		 	// 				"answerID" => ($resp->questionTypeID == 1) ? $resp->answers : null);
		 	// $this->Response_model->add_detail_response($detail);
		} 

		$question = $this->Answer_model->get_question_by_id($q->questionID);
		foreach ($detail as $key => $value) {
			
			if ($exam->shortAnswer == 1) {
				$right = $this->Answer_model->get_right_answer_by_question_val2($key);

				$rightAns = $right["ans"];
				$rightSeq = $right["seq"];
				$rightVal = $right["val"];
				$seq = 0;
				if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
				{
					$flag = true;
					$k = 0;
					foreach ($detail[$key] as $ans)
					{
						for ($i = 0; $i < sizeof($rightAns); $i++)
						{
							if ($rightAns[$i] == $sub[$key][$k] && $rightVal[$i] != $ans) {
								$flag = false;
								break;
							}
						}
						$k++;
					}
				} else 
					$flag = false;

				$result[$key] = array("flag" => ($flag ? 1 : 0), "countSeq" => $question->countSeq, "seq" => $rightSeq, "ans" => $rightAns, "val" => $rightVal);
			} else  {
			 	$right = $this->Answer_model->get_right_answer_by_question2($key);

				$rightAns = $right["ans"];
				$rightSeq = $right["seq"];
				$seq = 0;
				if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
				{
					$flag = true;
					foreach ($detail[$key] as $ans)
					{
						if (!in_array($ans, $rightAns)) {
							$flag = false;
							break;
						}
					}
				} else 
					$flag = false;

				$result[$key] = array("flag" => ($flag ? 1 : 0), "countSeq" => $question->countSeq, "seq" => $rightSeq, "ans" => $rightAns, "val" => null);
			}
		}
		echo json_encode($result);
	}

	public function submit_score()
	{
		$this->load->model("Response_model");

		$req = $this->input->post("d");
		$score = $this->input->post("score");

		$dataToUpdate = array("score" => $score);
		$this->Response_model->update_classroom_exam_response_detail($req, $dataToUpdate);

		echo 0;
	}

	public function submit_score_head()
	{
		$this->load->model("Response_model");

		$req = $this->input->post("d");
		$score = $this->input->post("score");

		$dataToUpdate = array("score" => $score);
		$this->Response_model->update_classroom_exam_response($req, $dataToUpdate);

		echo 0;
	}

	// Perform Autoload
	public function loadFromAutosave($responseID, $json, $jsonSeq, $jsonAnsSeq)
	{
		// Load Models
		$this->load->model("Response_model");
		$this->load->model("Seq_model");
		$this->load->model("Exam_model");

		$responseList = json_decode($json, false);
		$seqList = json_decode($jsonSeq, false);
		$ansList = json_decode($jsonAnsSeq, false);
		
		if ($json != null && $json != "") 
		{
			foreach ($responseList as $resp) {
				$filename = "";
				if ($resp->questionTypeID == 5 && $resp->answers != "") {
					$filename = time() . '_' . bin2hex(random_bytes(5)) . '.' . $resp->reasons;
					$this->base64_to_file($resp->answers, "./uploads/answer/".$filename);
					$resp->answers = $filename;
				} else if ($resp->questionTypeID == 5 && $resp->answers == "") {
					$resp->answers = $resp->temp;
					$resp->reasons = $resp->temp2;
				}
			 	$detail = array("responseID" => $responseID,
			 					"questionID" => $resp->questionID,
			 					"questionTypeID" => $resp->questionTypeID,
			 					"answers" => $resp->answers,
			 					"reasons" =>  $resp->reasons,
			 					"nama" => $resp->nama,
			 					"tanggal" => $resp->tanggal,
			 					"respon" => $resp->respon,
			 					"last_update" => date('Y-m-d H:i'),
			 					"answerID" => ($resp->answerID != "") ? $resp->answerID : null);
			 	$this->Response_model->add_detail_response($detail);
			} 
		}

		// Submit Sequence
		if ($jsonSeq != null && $jsonSeq != "") 
		{
			foreach ($seqList as $seq) {
				$seqArr = array("responseID" => $responseID,
								"questionID" => $seq->questionID,
								"seq" => $seq->seq,
								"last_update" => date('Y-m-d H:i'));
				$this->Seq_model->add_seq($seqArr);
			}
		}

		if ($jsonAnsSeq != null && $jsonAnsSeq != "") 
		{
			foreach ($ansList as $ans) {
				$ansArr = array("responseID" => $responseID,
								"questionID" => $ans->questionID,
								"answerID" => $ans->answerID,
								"seq" => $ans->seq,
								"last_update" => date('Y-m-d H:i'));
				$this->Seq_model->add_detail_seq($ansArr);
			}
		}
		
	}

	public function upload_screen_chunk()
	{
	    $sessionID  = $this->input->post('session_id');
	    $chunkIndex = (int)$this->input->post('chunk_index');
	    $userID     = $this->input->post('userID');
	    $examID     = $this->input->post('examID');
	    $classID    = $this->input->post('classID');

	    $dir = FCPATH . 'uploads/recordings/tmp/' . $sessionID . '/';

	    if (!is_dir($dir)) {
	        mkdir($dir, 0777, true);
	    }

	    $filename = 'chunk_' . str_pad($chunkIndex, 6, '0', STR_PAD_LEFT) . '.webm';

	    move_uploaded_file($_FILES['video']['tmp_name'], $dir . $filename);

	    $existing = $this->db
	        ->where('session_id', $sessionID)
	        ->get('assessment_recording_session')
	        ->row();

	    if (!$existing) {
	        $this->db->insert('assessment_recording_session', [
	            'session_id'  => $sessionID,
	            'userID'      => $userID,
	            'examID'      => $examID,
	            'classID'     => $classID,
	            'status'      => 'recording',
	            'folder_path' => 'uploads/recordings/tmp/' . $sessionID . '/',
	            'created_at'  => date('Y-m-d H:i:s')
	        ]);
	    }

	    $this->db->where('session_id', $sessionID);
	    $this->db->update('assessment_recording_session', [
	        'chunk_count' => $chunkIndex + 1
	    ]);

	    echo json_encode(['status' => true]);
	}

	public function finalize_screen_recording()
	{
	    $sessionID = $this->input->post('session_id');

	    $tmpDir = FCPATH . 'uploads/recordings/tmp/' . $sessionID . '/';

	    $chunks = glob($tmpDir . 'chunk_*.webm');
	    sort($chunks, SORT_NATURAL);

	    $this->db->where('session_id', $sessionID);
	    $this->db->update('assessment_recording_session', [
	        'status'      => 'completed',
	        'chunk_count' => count($chunks),
	        'finished_at' => date('Y-m-d H:i:s')
	    ]);

	    echo json_encode([
	        'status' => true,
	        'message' => 'Recording finalized tanpa merge.',
	        'session_id' => $sessionID,
	        'chunk_count' => count($chunks)
	    ]);
	}

	public function get_recording_chunks()
	{
	    $userID  = $this->input->post('userID');
	    $examID  = $this->input->post('examID');
	    $classID = $this->input->post('classID');

	    $session = $this->db->query("
	        SELECT *
	        FROM assessment_recording_session
	        WHERE userID = ?
	          AND examID = ?
	          AND classID = ?
	        ORDER BY created_at DESC
	        LIMIT 1
	    ", [$userID, $examID, $classID])->row();

	    if (!$session) {
	        echo json_encode([
	            'status' => false,
	            'message' => 'Recording tidak ditemukan.',
	            'chunks' => []
	        ]);
	        return;
	    }

	    $folder = FCPATH . $session->folder_path;
	    $files = glob($folder . 'chunk_*.webm');

	    sort($files, SORT_NATURAL);

	    $chunks = [];

	    foreach ($files as $file) {
	        $chunks[] = base_url($session->folder_path . basename($file));
	    }

	    echo json_encode([
	        'status' => true,
	        'session_id' => $session->session_id,
	        'chunk_count' => count($chunks),
	        'chunks' => $chunks
	    ]);
	}

	public function Take()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Question_category_model");
		$data = array();

		$req = $this->input->get("d");
		$pass = $this->input->get("pass");
		$userID = $this->session->userdata("userID");
		$data["req"] = $req;
		$data["pass"] = $pass;
		$data["user"] = $this->User_model->get_all_user_id($userID);
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data['taken'] = $this->Response_model->get_response($req, $userID);
		$data["exams"] = $this->Exam_model->get_all_step_exams($data["request"]->classID, $userID);

		$data['autosave'] = $this->Response_model->get_autosave($req, $userID);

		if ($data['autosave'] != null) {
			// if ($data['autosave']->responseText != null && $data['autosave']->responseText != "") {
			// 	$this->loadFromAutosave($data["autosave"]->responseID, $data['autosave']->responseText, $data['autosave']->seqText, $data['autosave']->ansSeqText);
			// }

			$data['answers'] = $this->Response_model->get_autosave_detail2($req, $data["autosave"]->responseID, $userID);
			$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $data["autosave"]->responseID);
		} else {
			$data["detail"] = $this->Exam_model->get_exam_questions($req);
		}
		$this->load->model("Violation_model");
		$data["category"] = $this->Question_category_model->get_type_by_exam($req);
		$data["violation_count"] = $this->Violation_model->count_user_violations($userID, $req);
		$data["total_user_violations"] = $this->Violation_model->count_user_violations($userID);

		$this->load->view("Take_assessment_view", $data);
	}

	public function Result()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$this->load->model("Question_category_model");
		$data = array();

		$req = $this->input->get("d");
		$responseID = $this->input->get("r");
		$userID = $this->input->get("u");
		$data["req"] = $req;
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		
		$data["user"] = $this->User_model->get_all_user_id($userID);
		$data['taken'] = $this->Response_model->get_response($req, $userID);
		// if ($data['taken']->responseText != null && $data['taken']->responseText != "") {
		// 	$this->loadFromAutosave($data["taken"]->responseID, $data['taken']->responseText, $data['taken']->seqText, $data['taken']->ansSeqText);
		// }
		$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);
		if ($data["request"]->shortAnswer == 1) 
			$data['answers'] = $this->Response_model->get_response_detail_val($req, $responseID, $userID);
		else
			$data['answers'] = $this->Response_model->get_response_detail_new($req, $responseID, $userID);
			// $data['answers'] = $this->Response_model->get_response_detail($req, $responseID, $userID);
		$data['report'] = $this->Response_model->get_report($responseID);
		$data["category"] = $this->Question_category_model->get_type_by_exam($req);

		$detail = array();
		$result = array();
		if ($data["request"]->checkable == 1)
		{
			$responseList = $this->Response_model->get_response_detail2_new($req, $responseID, $userID);

			foreach ($data['detail'] as $q) {
				$detail[$q->questionID] = array();
			} 

			foreach ($responseList as $resp) {
				if (!isset($detail[$resp->questionID])) {
					$detail[$resp->questionID] = array();
				}
				array_push($detail[$resp->questionID], $resp->answers);
			}
			
			foreach ($detail as $key => $value) {
				
				$rightAns = $this->Answer_model->get_right_answer_by_question($key);
				
				if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
				{
					$flag = true;
					foreach ($detail[$key] as $ans)
					{
						if (!in_array($ans, $rightAns)) {
							$flag = false;
							break;
						}
					}
				} else 
					$flag = false;

				$result[$key] = array("flag" => ($flag ? 1 : 0), "ans" => $rightAns);
			}
		}

		$data['result'] = json_encode($result);
		$folderPath = "./uploads/video";
		$searchText = "video_".$responseID."_";
		$files = glob($folderPath . '/*');
		$video = 0;
		foreach ($files as $r) {
			if (is_file($r)) {
				// Check if the file contains the search text
				if (strpos($r, $searchText) !== false) {
					$video++;
				}
			}
		}

		$screenshot = 0;
		$screenshot_files = array();
		if ($this->session->userdata("position") == POSITION_ADMIN) {
			$folderPath = "./uploads/screenshot";
			$searchText = "screenshot_".$responseID."_";
			$files = is_dir($folderPath) ? glob($folderPath . '/*') : array();
			if (is_array($files)) {
				foreach ($files as $r) {
					if (is_file($r)) {
						if (strpos(basename($r), $searchText) !== false) {
							$screenshot++;
							$screenshot_files[] = basename($r);
						}
					}
				}
			}
			sort($screenshot_files);
		}
		$data["video"] = $video;
		$data["screenshot"] = $screenshot;
		$data["screenshot_files"] = $screenshot_files;

		$this->load->view("Assessment_result_view", $data);
	}

	public function Cetak()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$data = array();

		$req = $this->input->get("d");
		$responseID = $this->input->get("r");
		$userID = $this->input->get("u");
		$data["req"] = $req;
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);
		$data["user"] = $this->User_model->get_all_user_id($userID);
		$data['taken'] = $this->Response_model->get_response($req, $userID);

		if ($data["request"]->shortAnswer == 1) 
			$data['answers'] = $this->Response_model->get_response_detail_val($req, $responseID, $userID);
		else
			$data['answers'] = $this->Response_model->get_response_detail_new($req, $responseID, $userID);
			// $data['answers'] = $this->Response_model->get_response_detail($req, $responseID, $userID);
		$data['report'] = $this->Response_model->get_report($responseID);

		$detail = array();
		$result = array();
		if ($data["request"]->checkable == 1)
		{
			$responseList = $this->Response_model->get_response_detail2($req, $responseID, $userID);

			foreach ($data['detail'] as $q) {
				$detail[$q->questionID] = array();
			} 

			foreach ($responseList as $resp) {
				if (!isset($detail[$resp->questionID])) {
					$detail[$resp->questionID] = array();
				}
				array_push($detail[$resp->questionID], $resp->answers);
			}
			
			foreach ($detail as $key => $value) {
				
				$rightAns = $this->Answer_model->get_right_answer_by_question($key);
				
				if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
				{
					$flag = true;
					foreach ($detail[$key] as $ans)
					{
						if (!in_array($ans, $rightAns)) {
							$flag = false;
							break;
						}
					}
				} else 
					$flag = false;

				$result[$key] = array("flag" => ($flag ? 1 : 0), "ans" => $rightAns);
			}
		}

		$data['result'] = json_encode($result);

		$this->load->view("Print_result_view", $data);
	}

	public function Preview()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$data = array();

		$req = $this->input->get("d");
		$responseID = $this->input->get("r");
		$userID = $this->input->get("u");
		$data["req"] = $req;
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);
		$data['taken'] = $this->Response_model->get_response($req, $userID);
		$data['answers'] = $this->Response_model->get_response_detail($req, $responseID, $userID);
		$data['report'] = $this->Response_model->get_report($responseID);

		$responseList = $this->Response_model->get_response_detail2($req, $responseID, $userID);
		$detail = array();
		$result = array();

		foreach ($data['detail'] as $q) {
			$detail[$q->questionID] = array();
		} 

		foreach ($responseList as $resp) {
			if (!isset($detail[$resp->questionID])) {
				$detail[$resp->questionID] = array();
			}
			array_push($detail[$resp->questionID], $resp->answers);
		}
		
		foreach ($detail as $key => $value) {
			
			$rightAns = $this->Answer_model->get_right_answer_by_question($key);
			
			if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
			{
				$flag = true;
				foreach ($detail[$key] as $ans)
				{
					if (!in_array($ans, $rightAns)) {
						$flag = false;
						break;
					}
				}
			} else 
				$flag = false;

			$result[$key] = array("flag" => ($flag ? 1 : 0), "ans" => $rightAns);
		}

		$data['result'] = json_encode($result);

		$this->load->view("Preview_result_view", $data);
	}

	public function CetakAns()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$data = array();

		$req = $this->input->get("d");
		$responseID = $this->input->get("r");
		$userID = $this->input->get("u");
		$data["req"] = $req;
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);
		$data['taken'] = $this->Response_model->get_response($req, $userID);

		if ($data["request"]->shortAnswer == 1) 
			$data['answers'] = $this->Response_model->get_response_detail_val($req, $responseID, $userID);
		else
			$data['answers'] = $this->Response_model->get_response_detail($req, $responseID, $userID);
		$data['report'] = $this->Response_model->get_report($responseID);

		$detail = array();
		$result = array();
		if ($data["request"]->checkable == 1)
		{
			$responseList = $this->Response_model->get_response_detail2($req, $responseID, $userID);
			foreach ($data['detail'] as $q) {
				$detail[$q->questionID] = array();
			} 

			foreach ($responseList as $resp) {
				if (!isset($detail[$resp->questionID])) {
					$detail[$resp->questionID] = array();
				}
				array_push($detail[$resp->questionID], $resp->answers);
			}
			
			foreach ($detail as $key => $value) {
				
				$rightAns = $this->Answer_model->get_right_answer_by_question($key);
				
				if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
				{
					$flag = true;
					foreach ($detail[$key] as $ans)
					{
						if (!in_array($ans, $rightAns)) {
							$flag = false;
							break;
						}
					}
				} else 
					$flag = false;

				$result[$key] = array("flag" => ($flag ? 1 : 0), "ans" => $rightAns);
			}
		}

		$data['result'] = json_encode($result);

		$this->load->view("Print_answer_view", $data);
	}

	public function view_response()
	{
		$this->load->model("Response_model");

		$examID = $this->input->post("examID");
		$userID = $this->session->userdata("userID");

		$response = $this->Response_model->get_all_response_list($examID);
		
		echo json_encode($response);
	}

	public function view_response2()
	{
		$this->load->model("Response_model");

		$examID = $this->input->post("examID");
		$userID = $this->session->userdata("userID");

		$response = $this->Response_model->get_all_response_list2($examID);
		
		echo json_encode($response);
	}

	public function view_response3()
	{
		$this->load->model("Response_model");

		$classID = $this->input->post("classID");
		$userID = $this->session->userdata("userID");

		$response = $this->Response_model->get_all_response_list3($classID);
		
		echo json_encode($response);
	}

	public function view_users()
	{
		$this->load->model("Response_model");

		$examID = $this->input->post("examID");

		$users = $this->Response_model->get_peserta_by_exam($examID);
		
		echo json_encode($users);
	}

	public function view_users_list()
	{
		$this->load->model("User_model");

		$classID = $this->input->post("classID");

		$users = $this->User_model->get_all_peserta_enroll2($classID);
		
		echo json_encode($users);
	}

	public function view_progress()
	{
		$this->load->model("Response_model");

		$examID = $this->input->post("examID");

		$users = $this->Response_model->get_progress_by_exam_peserta($examID);
		
		echo json_encode($users);
	}

	public function view_response_user()
	{
		$this->load->model("Response_model");

		$userID = $this->input->post("userID");

		$response = $this->Response_model->get_all_response_list_user($userID);
		
		echo json_encode($response);
	}

	public function view_response_user2()
	{
		$this->load->model("Response_model");

		$userID = $this->input->post("userID");

		$response = $this->Response_model->get_all_response_list_user2($userID);
		
		echo json_encode($response);
	}

	public function view_open_response_user()
	{
		$this->load->model("Response_model");

		$userID = $this->input->post("userID");

		$response = $this->Response_model->get_open_response_list_user($userID);
		
		echo json_encode($response);
	}

	public function view_autosave_user()
	{
		$this->load->model("Response_model");

		$userID = $this->input->post("userID");

		$response = $this->Response_model->get_all_autosave_list_user($userID);
		
		echo json_encode($response);
	}

	public function view_report_user()
	{
		$this->load->model("Response_model");

		$userID = $this->input->post("userID");

		$response = $this->Response_model->get_report_list($userID);
		
		echo json_encode($response);
	}

	public function check_exam($req, $responseID, $userID, &$correct)
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");

		$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);
		$data['taken'] = $this->Response_model->get_response($req, $userID);
		$data['answers'] = $this->Response_model->get_response_detail($req, $responseID, $userID);
		$data['report'] = $this->Response_model->get_report($responseID);

		$responseList = $this->Response_model->get_response_detail2($req, $responseID, $userID);
		$detail = array();
		$result = array();
		$correct = 0;
		foreach ($data['detail'] as $q) {
			$detail[$q->questionID] = array();
		} 

		foreach ($responseList as $resp) {
			if (!isset($detail[$resp->questionID])) {
				$detail[$resp->questionID] = array();
			}
			array_push($detail[$resp->questionID], $resp->answers);
		}
		
		foreach ($detail as $key => $value) {
			
			$rightAns = $this->Answer_model->get_right_answer_by_question($key);
			
			if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
			{
				$flag = true;
				foreach ($detail[$key] as $ans)
				{
					if (!in_array($ans, $rightAns)) {
						$flag = false;
						break;
					}
				}
			} else 
				$flag = false;

			$result[$key] = array("flag" => ($flag ? 1 : 0), "ans" => $rightAns);
			if ($flag) $correct++;
		}

		return $result;
	}

	public function Achieve()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$data = array();

		$categoryID = $this->input->get("c");
		$userID = $this->input->get("u");
		$user = $this->User_model->get_all_user_id($userID);
		$responseList = $this->Response_model->get_latest_group_response($userID, $categoryID);
		$category = $this->Exam_category_model->get_real_one_type_by_id($categoryID);
		if ($category->dict_categoryID != null) {
			$dictionary = $this->Dictionary_model->get_dict_by_category($category->dict_categoryID);
			$dict_cate = $this->Dictionary_category_model->get_one_by_id($category->dict_categoryID);
		}

		$examList = array();
		$correct = 0;
		foreach ($responseList as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct);
			$o = (object) array("examTitle" => $r->examTitle, 
								"correct" => $correct,
								"wrong" => sizeof($ex) - $correct,
								"total" => sizeof($ex));
			array_push($examList, $o);
		}
		$data["user"] = $user;
		$data['category'] = $category;
		$data['dict_cate'] = $dict_cate;
		$data['examList'] = $examList;
		$data['dictionary'] = $dictionary;

		// print_r($examList);

		$this->load->view("Assessment_report_view", $data);
	}

	public function Report()
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$data = array();

		$req = $this->input->get("d");
		$userID = $this->session->userdata("userID");
		$data["req"] = $req;
		$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
		$data["detail"] = $this->Exam_model->get_exam_questions($req);
		$data['taken'] = $this->Response_model->get_response($req, $userID);
		$this->load->view("Take_assessment_view", $data);
	}

	public function edit_view(){
		$this->load->model("Question_model");

		$req = $this->input->post("id");
		$data = $this->Question_model->get_question_by_id($req);
		$data->answers = $this->Question_model->get_answer_by_questions($req);

		echo json_encode($data);
	}

	public function save()
	{
		$this->load->model("Question_model");
		$this->load->model("Answer_model");

		// Get Parameter
		$examID = $this->input->post("examID");
		$categoryID = $this->input->post("categoryID");
		$questionText = $this->input->post("questionText");
		$questionCaption = $this->input->post("questionCaption");
		$questionTypeID = $this->input->post("questionTypeID");
		$questionSeq = $this->input->post("questionSeq");
		$checkable = $this->input->post("checkable");
		$shuffleAnswer = $this->input->post("shuffleAnswer");
		$countSeq = $this->input->post("countSeq");
		$multipleAnswer = $this->input->post("multipleAnswer");
		$isNumeric = $this->input->post("isNumeric");
		$isVertical = $this->input->post("isVertical");
		// $maxTries = $this->input->post("maxTries");
		$active = $this->input->post("active");
		$answers = $this->input->post("answers");

		$data  = array( "examID" => $examID,
						"categoryID" => ($categoryID == -1) ? null : $categoryID,
						"questionText" => $questionText,
						"questionCaption" => $questionCaption,
						"questionTypeID" => $questionTypeID,
						"questionSeq" => $questionSeq,
						"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
						"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
						"isNumeric" => (!isset($isNumeric)) ? 0 : $isNumeric,
						"isVertical" => (!isset($isVertical)) ? 0 : $isVertical,
						"countSeq" => (!isset($countSeq)) ? 0 : $countSeq,
						"active" => (!isset($active)) ? 0 : $active,
						// "maxTries" => $maxTries,
						"last_update" => date('Y-m-d H:i'));
		// print_r($data);
		$questionID = $this->Question_model->add_question_bank($data);
		$this->Answer_model->clear_answers($questionID);
		$jsonAnswers = json_decode($answers, true);
		foreach ($jsonAnswers as $ans) {
			$ans["questionID"] = $questionID;
			$this->Answer_model->add_answer($ans);
		}

		echo 0;
	}

	public function update() {
		$this->load->model("Question_model");
		$this->load->model("Answer_model");

		$ID = $this->input->post("questionID");
		$examID = $this->input->post("examID");
		$categoryID = $this->input->post("categoryID");
		$questionText = $this->input->post("questionText");
		$questionCaption = $this->input->post("questionCaption");
		$questionTypeID = $this->input->post("questionTypeID");
		$questionSeq = $this->input->post("questionSeq");
		$shuffleAnswer = $this->input->post("shuffleAnswer");
		$countSeq = $this->input->post("countSeq");
		$multipleAnswer = $this->input->post("multipleAnswer");
		$isNumeric = $this->input->post("isNumeric");
		$minVal = $this->input->post("minVal");
		$maxVal = $this->input->post("maxVal");
		$isVertical = $this->input->post("isVertical");
		// $maxTries = $this->input->post("maxTries");
		$active = $this->input->post("active");
		$answers = $this->input->post("answers");

		$dates = date("Y-m-d h:i:s");

		$data  = array( "examID" => $examID,
						"categoryID" => ($categoryID == -1) ? null : $categoryID,
						"questionText" => $questionText,
						"questionCaption" => $questionCaption,
						"questionTypeID" => $questionTypeID,
						"questionSeq" => $questionSeq,
						"minVal" => $minVal,
						"maxVal" => $maxVal,
						"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
						"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
						"isNumeric" => (!isset($isNumeric)) ? 0 : $isNumeric,
						"isVertical" => (!isset($isVertical)) ? 0 : $isVertical,
						"countSeq" => (!isset($countSeq)) ? 0 : $countSeq,
						"active" => (!isset($active)) ? 0 : $active,
						// "maxTries" => $maxTries,
						"last_update" => date('Y-m-d H:i'));

		$this->Question_model->update_question_bank($ID,$data);

		$this->Answer_model->clear_answers($ID);
		$jsonAnswers = json_decode($answers, true);
		foreach ($jsonAnswers as $ans) {
			$ans["questionID"] = $ID;
			$this->Answer_model->add_answer($ans);
		}

		echo 0;
	}

	public function delete()
	{
		// Initialize Variable
		$this->load->model("Question_model");

		// Get Parameter
		$questionID = $this->input->post("id");

		// Remove
		$this->Question_model->remove_question($questionID);
		echo 0;
	}

	public function base64_to_file($base64_string, $output_file)
	{
		// $file = fopen($output_file, "wb");
		// echo $base64_string;
		$base_to_php = explode(',', $base64_string);
	    $data = base64_decode($base_to_php[1]);

	    file_put_contents($output_file,$data);
	    // fwrite($file, base64_decode($data));
	    // fclose($file);

	    // return $output_file;
	}

	public function submit()
	{
		// Load Models
		$this->load->model("Response_model");
		$this->load->model("Seq_model");
		$this->load->model("Exam_model");

		// Get Parameter
		$responseID = $this->input->post("responseID");
		$examID = $this->input->post("examID");
		$elapsed = $this->input->post("elapsed");
		$json = $this->input->post("json");
		// $jsonSeq = $this->input->post("jsonSeq");
		// $jsonAnsSeq = $this->input->post("jsonAnsSeq");
		$responseList = json_decode($json, false);
		// $seqList = json_decode($jsonSeq, false);
		// $ansList = json_decode($jsonAnsSeq, false);
		$userID = $this->session->userdata("userID");

		// Update Data
		$data = array("elapsed" => $elapsed,
					  "autosave" => null);
		$this->Response_model->update_classroom_exam_response($responseID, $data);


		// Clear Autosave
		$this->Response_model->clear_response($responseID);

		// Submit Response
		// $data = array("examID" => $examID,
		// 			  "responseDt" => date('Y-m-d H:i'),
		// 			  "elapsed" => $elapsed, 
		// 			  "autosave" => "1",
		// 			  "userID" => $this->session->userdata("userID"),
		// 			  "responseText" => $json,
		// 			  "seqText" => $jsonSeq,
		// 			  "ansSeqText" => $ansSeqText,
		// 			  "last_update" => date('Y-m-d H:i'));
		// $responseID = $this->Response_model->add_response($data);
		foreach ($responseList as $resp) {
			$filename = "";
			if ($resp->questionTypeID == 5 && $resp->answers != "") {
				$filename = time() . '_' . bin2hex(random_bytes(5)) . '.' . $resp->reasons;
				$this->base64_to_file($resp->answers, "./uploads/answer/".$filename);
				$resp->answers = $filename;
			} else if ($resp->questionTypeID == 5 && $resp->answers == "") {
				$resp->answers = $resp->temp;
				$resp->reasons = $resp->temp2;
			}
		 	$detail = array("responseID" => $responseID,
		 					"questionID" => $resp->questionID,
		 					"questionTypeID" => $resp->questionTypeID,
		 					"answers" => $resp->answers,
		 					"reasons" =>  $resp->reasons,
		 					"nama" => $resp->nama,
		 					"tanggal" => $resp->tanggal,
		 					"respon" => $resp->respon,
		 					"last_update" => date('Y-m-d H:i'),
		 					"answerID" => ($resp->answerID != "") ? $resp->answerID : null);
		 	$this->Response_model->add_detail_response($detail);
		} 

		// // Submit Sequence
		// foreach ($seqList as $seq) {
		// 	$seqArr = array("responseID" => $responseID,
		// 					"questionID" => $seq->questionID,
		// 					"seq" => $seq->seq,
		// 					"last_update" => date('Y-m-d H:i'));
		// 	$this->Seq_model->add_seq($seqArr);
		// }

		// foreach ($ansList as $ans) {
		// 	$ansArr = array("responseID" => $responseID,
		// 					"questionID" => $ans->questionID,
		// 					"answerID" => $ans->answerID,
		// 					"seq" => $ans->seq,
		// 					"last_update" => date('Y-m-d H:i'));
		// 	$this->Seq_model->add_detail_seq($ansArr);
		// }

		// Get Next Exam ID
		$exam = $this->Exam_model->get_next_exam($examID, $userID);
		$response = array();
		if ($exam != null) {
			$response = array("id" => $exam->examID,
							  "jml_test" => $exam->jml_test);
		}
		else {
			$response = array("id" => -1,
							  "jml_test" => 0);
		}
		echo json_encode($response);
	}

	public function get_curr_exam()
	{
		$this->load->model("Exam_model");
		
		// Get Parameter
		$examID = $this->input->post("examID");
		$userID = $this->session->userdata("userID");
		$position = $this->session->userdata("position");

		$response = array();
		if ($position != "Admin")
		{
			$exam = $this->Exam_model->get_curr_exam($examID, $userID);
			if ($exam != null) {
				$response = array("id" => $exam->examID,
								  "jml_test" => $exam->jml_test);
			}
			else {
				$response = array("id" => -1,
								  "jml_test" => 0);
			}
		} else {
			$response = array("id" => -1,
							  "jml_test" => 0);
		}
		echo json_encode($response);
	}

	public function remove_response()
	{
		// Load Models
		$this->load->model("Response_model");

		// Get Parameter
		$responseID = $this->input->post("responseID");

		$this->Response_model->remove_response($responseID);

		echo 0;
	}

	public function reset_response()
	{
		// Load Models
		$this->load->model("Response_model");

		// Get Parameter
		$responseID = $this->input->post("responseID");
		$elapsed = $this->input->post("elapsed"); 

		$this->Response_model->reset_response($responseID, $elapsed);

		echo 0;
	}

	public function initialsave()
	{
		// Load Models
		$this->load->model("Response_model");
		$this->load->model("Seq_model");
		$this->load->model("Exam_model");

		// Get Parameter
		$examID = $this->input->post("examID");
		$elapsed = $this->input->post("elapsed");
		$json = $this->input->post("json");
		$jsonSeq = $this->input->post("jsonSeq");
		$jsonAnsSeq = $this->input->post("jsonAnsSeq");
		$responseList = json_decode($json, false);
		$seqList = json_decode($jsonSeq, false);
		$ansList = json_decode($jsonAnsSeq, false);
		$userID = $this->session->userdata("userID");
		$position = $this->session->userdata("position");
		$flagEnabled = true;

		if ($position != "Admin")
		{
			$exam = $this->Exam_model->get_curr_exam($examID, $userID);
			if ($exam != null)
				$flagEnabled = ($exam->examID == $examID) ? true : false;
		}

		if (!$this->Response_model->check_autosave($examID, $userID) && $flagEnabled)
		{
			// Submit Response
			$data = array("examID" => $examID,
						  "responseDt" => date('Y-m-d H:i:s'),
						  "elapsed" => $elapsed, 
						  "autosave" => "1",
						  "userID" => $this->session->userdata("userID"),
						  "last_update" => date('Y-m-d H:i:s'));
			$responseID = $this->Response_model->add_response($data);
			foreach ($responseList as $resp) {
				$filename = "";
				if ($resp->questionTypeID == 5 && $resp->answers != "") {
					$filename = time() . '_' . bin2hex(random_bytes(5)) . '.' . $resp->reasons;
					$this->base64_to_file($resp->answers, "./uploads/answer/".$filename);
					$resp->answers = $filename;
				} else if ($resp->questionTypeID == 5 && $resp->answers == "") {
					$resp->answers = $resp->temp;
					$resp->reasons = $resp->temp2;
				}
			 	$detail = array("responseID" => $responseID,
			 					"questionID" => $resp->questionID,
			 					"questionTypeID" => $resp->questionTypeID,
			 					"answers" => $resp->answers,
			 					"reasons" =>  $resp->reasons,
			 					"nama" => $resp->nama,
			 					"tanggal" => $resp->tanggal,
			 					"respon" => $resp->respon,
			 					"last_update" => date('Y-m-d H:i:s'),
			 					"answerID" => ($resp->answerID != "") ? $resp->answerID : null);
			 	$this->Response_model->add_detail_response($detail);
			} 

			// Submit Sequence
			foreach ($seqList as $seq) {
				$seqArr = array("responseID" => $responseID,
								"questionID" => $seq->questionID,
								"seq" => $seq->seq,
								"last_update" => date('Y-m-d H:i'));
				$this->Seq_model->add_seq($seqArr);
			}

			foreach ($ansList as $ans) {
				$ansArr = array("responseID" => $responseID,
								"questionID" => $ans->questionID,
								"answerID" => $ans->answerID,
								"seq" => $ans->seq,
								"last_update" => date('Y-m-d H:i'));
				$this->Seq_model->add_detail_seq($ansArr);
			}
			echo $responseID;
		}
		else
			echo -1;
	}

	public function autosave_time()
	{
		// Load Models
		$this->load->model("Response_model");
		$this->load->model("Exam_model");

		// Get Parameter
		$responseID = $this->input->post("responseID");
		$examID = $this->input->post("examID");
		$elapsed = $this->input->post("elapsed");
		$userID = $this->session->userdata("userID");
		$position = $this->session->userdata("position");

		// Update Elapsed
		$objResponse = $this->Response_model->get_response_by_id($responseID);
		if ($objResponse != null)
		{
			if ($objResponse->timerDisabled != 1) {
				$data = array("elapsed" => $elapsed);
				$this->Response_model->update_classroom_exam_response($responseID, $data);
			}

			if ($position != "Admin")
			{
				$exam = $this->Exam_model->get_curr_exam($examID, $userID);
				$exam2 = $this->Exam_model->get_classroom_exam_by_id($examID);
				if ($exam != null) {
					$response = array("id" => $exam->examID,
									  "jml_test" => $exam->jml_test,
									  "proceed" => $exam2->proceed,
									  "timerDisabled" => $objResponse->timerDisabled);
				}
				else {
					$response = array("id" => -1,
									  "jml_test" => 0,
									  "proceed" => $exam2->proceed,
									  "timerDisabled" => $objResponse->timerDisabled);
				}
				echo json_encode($response);
			} else  {
				$exam2 = $this->Exam_model->get_classroom_exam_by_id($examID);
				$response = array("id" => -1,
								  "jml_test" => 0,
								  "proceed" => $exam2->proceed,
								  "timerDisabled" => $objResponse->timerDisabled);
				echo json_encode($response);
			}
		} else {
			$exam2 = $this->Exam_model->get_classroom_exam_by_id($examID);
			$response = array("id" => -2,
							  "jml_test" => 0,
							  "proceed" => $exam2->proceed,
							  "timerDisabled" => 1);
			echo json_encode($response);
		}

	}

	public function autosave_screenshot() {
		// Load Models
		$this->load->model("Response_model");

		// Get Parameter
		$responseID = preg_replace('/[^0-9]/', '', (string)$this->input->post("responseID"));
		$stage = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$this->input->post("stage"));
		$image = $this->input->post("image");

		if (!empty($responseID) && !empty($image)) {
			$dir = FCPATH . "uploads/screenshot";
			if (!is_dir($dir)) {
				mkdir($dir, 0777, true);
			}
			if (!is_file($dir . "/.htaccess")) {
				@file_put_contents($dir . "/.htaccess", "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order deny,allow\n    Deny from all\n</IfModule>\n");
			}
			if (!is_file($dir . "/index.html")) {
				@file_put_contents($dir . "/index.html", "<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body>Directory access is forbidden.</body></html>");
			}

			$stagePrefix = !empty($stage) ? ($stage . "_") : "";
			$fileName2 = "screenshot_" . $responseID . "_" . $stagePrefix . time() . ".png";

			$imgs = $image;
			$imgs = preg_replace('#^data:image/\w+;base64,#i', '', $imgs);
			$imgs = str_replace(' ', '+', $imgs);
			$data = base64_decode($imgs);

			if ($data !== false && strlen($data) > 0) {
				file_put_contents($dir . "/" . $fileName2, $data);
				$recordType = ($stage === 'tengah') ? 'Screenshot_Tengah' : 'Screenshot_Awal';
				$this->Response_model->add_records_response(array(
					"responseID"  => $responseID,
					"record_type" => $recordType,
					"file_path"   => $fileName2,
					"last_update" => date("Y-m-d H:i:s")
				));
				header('Content-Type: application/json');
				echo json_encode(array(
					"status" => true,
					"responseID" => $responseID,
					"stage" => $stage,
					"file" => $fileName2
				));
				return;
			}
		}

		header('Content-Type: application/json');
		echo json_encode(array("status" => false));
	}

	public function autosave_video() {
		// Load Models
		$this->load->model("Response_model");

		// Get Parameter
		$responseID = $this->input->post("responseID");
		$fileName = "video_".$responseID."_".time().".webm";

		// print_r($_FILES["video"]);
	    
	    move_uploaded_file($_FILES["video"]["tmp_name"], "./uploads/video/".$fileName);

	    // // Save Screenshot to Database
	    // $dataToInsert = array("responseID" => $responseID,
					// 		  "record_type" => "Video",
					// 		  "file_path" => $fileName,
					// 		  "last_update" => date("Y-m-d H:i:s"));
	    // $this->Response_model->add_records_response($dataToInsert);

	    echo "";
	}

	public function autosave()
	{
		// Load Models
		$this->load->model("Response_model");
		$this->load->model("Seq_model");
		$this->load->model("Exam_model");

		// Get Parameter
		$responseID = $this->input->post("responseID");
		$questionID = $this->input->post("questionID");
		$examID = $this->input->post("examID");
		$elapsed = $this->input->post("elapsed");
		$json = $this->input->post("json");
		$jsonSeq = $this->input->post("jsonSeq");
		$jsonAnsSeq = $this->input->post("jsonAnsSeq");
		$responseList = json_decode($json, false);
		$seqList = json_decode($jsonSeq, false);
		$ansList = json_decode($jsonAnsSeq, false);
		$userID = $this->session->userdata("userID");

		// Clear Autosave
		// $this->Response_model->clear_autosave($examID, $userID);

		// Submit Response
		// $data = array("examID" => $examID,
		// 			  "responseDt" => date('Y-m-d H:i'),
		// 			  "elapsed" => $elapsed, 
		// 			  "autosave" => "1",
		// 			  "userID" => $this->session->userdata("userID"),
		// 			  "responseText" => $json,
		// 			  "seqText" => $jsonSeq,
		// 			  "ansSeqText" => $jsonAnsSeq,
		// 			  "last_update" => date('Y-m-d H:i'));
		// $responseID = $this->Response_model->add_response($data);
		$response = array();
		if ($this->Response_model->get_response_by_id($responseID) != null)
		{
			// Update Elapsed
			$data = array("elapsed" => $elapsed);
			$this->Response_model->update_classroom_exam_response($responseID, $data);

			if ($questionID != -1)
			{
				// Clear Response Detail
				$this->Response_model->clear_response_question($responseID, $questionID);

				foreach ($responseList as $resp) {
					$filename = "";
					if ($resp->questionTypeID == 5 && $resp->answers != "") {
						$filename = time() . '_' . bin2hex(random_bytes(5)) . '.' . $resp->reasons;
						$this->base64_to_file($resp->answers, "./uploads/answer/".$filename);
						$resp->answers = $filename;
					} else if ($resp->questionTypeID == 5 && $resp->answers == "") {
						$resp->answers = $resp->temp;
						$resp->reasons = $resp->temp2;
					}
				 	$detail = array("responseID" => $responseID,
				 					"questionID" => $resp->questionID,
				 					"questionTypeID" => $resp->questionTypeID,
				 					"answers" => $resp->answers,
				 					"reasons" =>  $resp->reasons,
				 					"nama" => $resp->nama,
				 					"tanggal" => $resp->tanggal,
				 					"respon" => $resp->respon,
				 					"last_update" => date('Y-m-d H:i'),
				 					"answerID" => ($resp->answerID != "") ? $resp->answerID : null);
				 	$this->Response_model->add_detail_response($detail);
				} 

				// Submit Sequence
				// foreach ($seqList as $seq) {
				// 	$seqArr = array("responseID" => $responseID,
				// 					"questionID" => $seq->questionID,
				// 					"seq" => $seq->seq,
				// 					"last_update" => date('Y-m-d H:i'));
				// 	$this->Seq_model->add_seq($seqArr);
				// }

				// foreach ($ansList as $ans) {
				// 	$ansArr = array("responseID" => $responseID,
				// 					"questionID" => $ans->questionID,
				// 					"answerID" => $ans->answerID,
				// 					"seq" => $ans->seq,
				// 					"last_update" => date('Y-m-d H:i'));
				// 	$this->Seq_model->add_detail_seq($ansArr);
				// }
			}
			$response = array("id" => -1,
							  "test" => 0);
			echo json_encode($response);
		} else {
			$position = $this->session->userdata("position");

			if ($position != "Admin")
			{
				$exam = $this->Exam_model->get_curr_exam($examID, $userID);
				
				if ($exam != null) {
					$response = array("id" => $exam->examID,
									  "jml_test" => $exam->jml_test);
				}
				else {
					$response = array("id" => -1,
									  "jml_test" => 0);
				}
				echo json_encode($response);
			} else  {
				$response = array("id" => -1,
								  "jml_test" => 0);
				echo json_encode($response);
			}
		}
	}

	public function submitsave()
	{
		// Load Models
		$this->load->model("Response_model");
		$this->load->model("Seq_model");
		$this->load->model("Exam_model");

		// Get Parameter
		$responseID = $this->input->post("responseID");
		$examID = $this->input->post("examID");
		$elapsed = $this->input->post("elapsed");
		$json = $this->input->post("json");
		// $jsonSeq = $this->input->post("jsonSeq");
		// $jsonAnsSeq = $this->input->post("jsonAnsSeq");
		$responseList = json_decode($json, false);
		// $seqList = json_decode($jsonSeq, false);
		// $ansList = json_decode($jsonAnsSeq, false);
		$userID = $this->session->userdata("userID");

		// Update Data
		$data = array("elapsed" => $elapsed);
		$this->Response_model->update_classroom_exam_response($responseID, $data);


		// Clear Autosave
		$this->Response_model->clear_response($responseID);

		// Submit Response
		// $data = array("examID" => $examID,
		// 			  "responseDt" => date('Y-m-d H:i'),
		// 			  "elapsed" => $elapsed, 
		// 			  "autosave" => "1",
		// 			  "userID" => $this->session->userdata("userID"),
		// 			  "responseText" => $json,
		// 			  "seqText" => $jsonSeq,
		// 			  "ansSeqText" => $ansSeqText,
		// 			  "last_update" => date('Y-m-d H:i'));
		// $responseID = $this->Response_model->add_response($data);
		foreach ($responseList as $resp) {
			$filename = "";
			if ($resp->questionTypeID == 5 && $resp->answers != "") {
				$filename = time() . '_' . bin2hex(random_bytes(5)) . '.' . $resp->reasons;
				$this->base64_to_file($resp->answers, "./uploads/answer/".$filename);
				$resp->answers = $filename;
			} else if ($resp->questionTypeID == 5 && $resp->answers == "") {
				$resp->answers = $resp->temp;
				$resp->reasons = $resp->temp2;
			}
		 	$detail = array("responseID" => $responseID,
		 					"questionID" => $resp->questionID,
		 					"questionTypeID" => $resp->questionTypeID,
		 					"answers" => $resp->answers,
		 					"reasons" =>  $resp->reasons,
		 					"nama" => $resp->nama,
		 					"tanggal" => $resp->tanggal,
		 					"respon" => $resp->respon,
		 					"last_update" => date('Y-m-d H:i'),
		 					"answerID" => ($resp->answerID != "") ? $resp->answerID : null);
		 	$this->Response_model->add_detail_response($detail);
		} 

		// // Submit Sequence
		// foreach ($seqList as $seq) {
		// 	$seqArr = array("responseID" => $responseID,
		// 					"questionID" => $seq->questionID,
		// 					"seq" => $seq->seq,
		// 					"last_update" => date('Y-m-d H:i'));
		// 	$this->Seq_model->add_seq($seqArr);
		// }

		// foreach ($ansList as $ans) {
		// 	$ansArr = array("responseID" => $responseID,
		// 					"questionID" => $ans->questionID,
		// 					"answerID" => $ans->answerID,
		// 					"seq" => $ans->seq,
		// 					"last_update" => date('Y-m-d H:i'));
		// 	$this->Seq_model->add_detail_seq($ansArr);
		// }

		// Get Next Exam ID
		echo 0;
	}

	public function Finish()
	{
		$this->load->view("Finish_view");
	}

	// Category
	public function edit_cate(){
		$this->load->model("Question_category_model");

		$req = $this->input->post("id");
		$data = $this->Question_category_model->get_one_type_by_id($req);

		echo json_encode($data);
	}

	public function save_cate()
	{
		$this->load->model("Question_category_model");

		// Get Parameter
		$examID = $this->input->post("examID");
		$categoryNm = $this->input->post("categoryNm");
		$description = $this->input->post("description");
		$validate_papi = $this->input->post("validate_papi");
		$active = $this->input->post("active");

		$data  = array( "examID" => $examID,
						"categoryNm" => $categoryNm,
						"description" => $description,
						"validate_papi" => (!isset($validate_papi)) ? 0 : $validate_papi,
						"active" => (!isset($active)) ? 0 : $active,
						"last_update" => date('Y-m-d H:i'),
						"userID" => $this->session->userdata("userID"));
		$this->Question_category_model->add($data);

		echo 0;
	}

	public function update_cate() {
		$this->load->model("Question_category_model");

		$ID = $this->input->post("categoryID");
		$examID = $this->input->post("examID");
		$categoryNm = $this->input->post("categoryNm");
		$description = $this->input->post("description");
		$validate_papi = $this->input->post("validate_papi");
		$active = $this->input->post("active");

		$data  = array( "examID" => $examID,
						"categoryNm" => $categoryNm,
						"description" => $description,
						"validate_papi" => (!isset($validate_papi)) ? 0 : $validate_papi,
						"active" => (!isset($active)) ? 0 : $active,
						"last_update" => date('Y-m-d H:i'),
						"userID" => $this->session->userdata("userID"));
		$this->Question_category_model->update($ID,$data);

		echo 0;
	}

	public function delete_cate()
	{
		// Initialize Variable
		$this->load->model("Question_category_model");

		// Get Parameter
		$categoryID = $this->input->post("id");

		// Remove
		$this->Question_category_model->delete($categoryID);
		echo 0;
	}

	public function upload() 
    {
		$this->load->model("Question_model");
		$this->load->model("Answer_model");
		$this->load->library("PHPExcel/Classes/PHPExcel");

		// Get Parameter
		$examID = $this->input->post("examID");
		$type = $this->input->post("type");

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
				if ($type == "mmpi")
				{
					$questionText = trim($sheet->getCell("A".$row)->getValue());
					$questionCaption = $sheet->getCell("B".$row)->getValue();
					$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
					$questionSeq = trim($sheet->getCell("D".$row)->getValue());
					$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
					$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
					$active = trim($sheet->getCell("G".$row)->getValue());

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => $questionText,
									"questionCaption" => $questionCaption,
									"questionTypeID" => $questionTypeID,
									"questionSeq" => $questionSeq,
									"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
									"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
									"active" => (!isset($active)) ? 0 : $active,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => "Setuju",
								  "isRightAnswer" => 0,
								  "scoreVal" => "(+)");
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => "Tidak Setuju",
								  "isRightAnswer" => 0,
								  "scoreVal" => "(-)");
					$this->Answer_model->add_answer($ans2);
				} else if ($type == "answer") {
					$answerText1 = trim($sheet->getCell("C".$row)->getValue());
					$scoreVal1 = $sheet->getCell("B".$row)->getValue();

					$answerText2 = trim($sheet->getCell("C".($row+1))->getValue());
					$scoreVal2 = $sheet->getCell("B".($row+1))->getValue();

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => "-",
									"questionCaption" => "",
									"questionTypeID" => 1,
									"questionSeq" => floor($row / 2),
									"shuffleAnswer" => 0,
									"multipleAnswer" => 0,
									"active" => 1,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => $answerText1,
								  "isRightAnswer" => 0,
								  "scoreVal" => $scoreVal1);
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => $answerText2,
								  "isRightAnswer" => 0,
								  "scoreVal" => $scoreVal2);
					$this->Answer_model->add_answer($ans2);
					$row++;
				} else if ($type == "lmkm") {
					$questionText = trim($sheet->getCell("A".$row)->getValue());
					$questionCaption = $sheet->getCell("B".$row)->getValue();
					$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
					$questionSeq = trim($sheet->getCell("D".$row)->getValue());
					$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
					$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
					$active = trim($sheet->getCell("G".$row)->getValue());

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => $questionText,
									"questionCaption" => $questionCaption,
									"questionTypeID" => $questionTypeID,
									"questionSeq" => $questionSeq,
									"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
									"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
									"active" => (!isset($active)) ? 0 : $active,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => "Lebih Menggambarkan",
								  "isRightAnswer" => 0,
								  "scoreVal" => "LM");
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => "Kurang Menggambarkan",
								  "isRightAnswer" => 0,
								  "scoreVal" => "KM");
					$this->Answer_model->add_answer($ans2);
				} else if ($type == "survey") {
					$questionText = trim($sheet->getCell("A".$row)->getValue());
					$questionCaption = $sheet->getCell("B".$row)->getValue();
					$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
					$questionSeq = trim($sheet->getCell("D".$row)->getValue());
					$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
					$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
					$active = trim($sheet->getCell("G".$row)->getValue());

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => $questionText,
									"questionCaption" => $questionCaption,
									"questionTypeID" => $questionTypeID,
									"questionSeq" => $questionSeq,
									"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
									"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
									"active" => (!isset($active)) ? 0 : $active,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => "Sangat Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "VG");
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => "Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "G");
					$this->Answer_model->add_answer($ans2);

					$ans3 = array("questionID" => $questionID,
								  "answerText" => "Cukup Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "M");
					$this->Answer_model->add_answer($ans3);

					$ans4 = array("questionID" => $questionID,
								  "answerText" => "Sedikit Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "S");
					$this->Answer_model->add_answer($ans4);

					$ans5 = array("questionID" => $questionID,
								  "answerText" => "Sangat Sedikit Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "VS");
					$this->Answer_model->add_answer($ans5);
				} else if ($type == "listen") {
					$questionText = trim($sheet->getCell("A".$row)->getValue());
					$questionCaption = $sheet->getCell("B".$row)->getValue();
					$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
					$questionSeq = trim($sheet->getCell("D".$row)->getValue());
					$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
					$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
					$active = trim($sheet->getCell("G".$row)->getValue());

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => $questionText,
									"questionCaption" => $questionCaption,
									"questionTypeID" => $questionTypeID,
									"questionSeq" => $questionSeq,
									"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
									"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
									"active" => (!isset($active)) ? 0 : $active,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => "Sangat Sering",
								  "isRightAnswer" => 0,
								  "scoreVal" => "AA");
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => "Cukup Sering",
								  "isRightAnswer" => 0,
								  "scoreVal" => "MT");
					$this->Answer_model->add_answer($ans2);

					$ans3 = array("questionID" => $questionID,
								  "answerText" => "Sering",
								  "isRightAnswer" => 0,
								  "scoreVal" => "ST");
					$this->Answer_model->add_answer($ans3);

					$ans4 = array("questionID" => $questionID,
								  "answerText" => "Kurang Sering",
								  "isRightAnswer" => 0,
								  "scoreVal" => "OC");
					$this->Answer_model->add_answer($ans4);

					$ans5 = array("questionID" => $questionID,
								  "answerText" => "Tidak Pernah",
								  "isRightAnswer" => 0,
								  "scoreVal" => "AN");
					$this->Answer_model->add_answer($ans5);
				} else if ($type == "nego") {
					$questionText = trim($sheet->getCell("A".$row)->getValue());
					$questionCaption = $sheet->getCell("B".$row)->getValue();
					$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
					$questionSeq = trim($sheet->getCell("D".$row)->getValue());
					$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
					$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
					$active = trim($sheet->getCell("G".$row)->getValue());

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => $questionText,
									"questionCaption" => $questionCaption,
									"questionTypeID" => $questionTypeID,
									"questionSeq" => $questionSeq,
									"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
									"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
									"active" => (!isset($active)) ? 0 : $active,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => "Sangat sesuai dengan karakter anda",
								  "isRightAnswer" => 0,
								  "scoreVal" => "CC");
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => "Sesuai dengan karakter anda",
								  "isRightAnswer" => 0,
								  "scoreVal" => "C");
					$this->Answer_model->add_answer($ans2);

					$ans3 = array("questionID" => $questionID,
								  "answerText" => "Sedikit sesuai dengan karakter anda",
								  "isRightAnswer" => 0,
								  "scoreVal" => "SC");
					$this->Answer_model->add_answer($ans3);

					$ans4 = array("questionID" => $questionID,
								  "answerText" => "Netral",
								  "isRightAnswer" => 0,
								  "scoreVal" => "NN");
					$this->Answer_model->add_answer($ans4);

					$ans5 = array("questionID" => $questionID,
								  "answerText" => "Sedikit tidak sesuai dengan karakter anda",
								  "isRightAnswer" => 0,
								  "scoreVal" => "SU");
					$this->Answer_model->add_answer($ans5);

					$ans6 = array("questionID" => $questionID,
								  "answerText" => "Tidak sesuai dengan karakter anda",
								  "isRightAnswer" => 0,
								  "scoreVal" => "U");
					$this->Answer_model->add_answer($ans6);

					$ans7 = array("questionID" => $questionID,
								  "answerText" => "Sangat tidak sesuai dengan karakter anda",
								  "isRightAnswer" => 0,
								  "scoreVal" => "CU");
					$this->Answer_model->add_answer($ans7);
				} else if ($type == "team") {
					$questionText = trim($sheet->getCell("A".$row)->getValue());
					$questionCaption = $sheet->getCell("B".$row)->getValue();
					$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
					$questionSeq = trim($sheet->getCell("D".$row)->getValue());
					$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
					$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
					$active = trim($sheet->getCell("G".$row)->getValue());

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => $questionText,
									"questionCaption" => $questionCaption,
									"questionTypeID" => $questionTypeID,
									"questionSeq" => $questionSeq,
									"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
									"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
									"active" => (!isset($active)) ? 0 : $active,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => "Sangat Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "AT");
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => "Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "MT");
					$this->Answer_model->add_answer($ans2);

					$ans3 = array("questionID" => $questionID,
								  "answerText" => "Cukup Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "ST");
					$this->Answer_model->add_answer($ans3);

					$ans4 = array("questionID" => $questionID,
								  "answerText" => "Kurang Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "MU");
					$this->Answer_model->add_answer($ans4);

					$ans5 = array("questionID" => $questionID,
								  "answerText" => "Tidak Sesuai",
								  "isRightAnswer" => 0,
								  "scoreVal" => "AU");
					$this->Answer_model->add_answer($ans5);
				} else if ($type == "prinsip") {
					$questionText = trim($sheet->getCell("A".$row)->getValue());
					$questionCaption = $sheet->getCell("B".$row)->getValue();
					$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
					$questionSeq = trim($sheet->getCell("D".$row)->getValue());
					$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
					$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
					$active = trim($sheet->getCell("G".$row)->getValue());

					$data  = array( "examID" => $examID,
									"categoryID" => null,
									"questionText" => $questionText,
									"questionCaption" => $questionCaption,
									"questionTypeID" => $questionTypeID,
									"questionSeq" => $questionSeq,
									"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
									"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
									"active" => (!isset($active)) ? 0 : $active,
									// "maxTries" => $maxTries,
									"last_update" => date('Y-m-d H:i'));

					$questionID = $this->Question_model->add_question_bank($data);
					$this->Answer_model->clear_answers($questionID);

					$ans1 = array("questionID" => $questionID,
								  "answerText" => "Pada Semua Situasi",
								  "isRightAnswer" => 0,
								  "scoreVal" => "5");
					$this->Answer_model->add_answer($ans1);

					$ans2 = array("questionID" => $questionID,
								  "answerText" => "Pada Sebagian Besar Situasi",
								  "isRightAnswer" => 0,
								  "scoreVal" => "4");
					$this->Answer_model->add_answer($ans2);

					$ans3 = array("questionID" => $questionID,
								  "answerText" => "Kadang-kadang",
								  "isRightAnswer" => 0,
								  "scoreVal" => "3");
					$this->Answer_model->add_answer($ans3);

					$ans4 = array("questionID" => $questionID,
								  "answerText" => "Jarang",
								  "isRightAnswer" => 0,
								  "scoreVal" => "2");
					$this->Answer_model->add_answer($ans4);

					$ans5 = array("questionID" => $questionID,
								  "answerText" => "Tidak Pada Semua Situasi",
								  "isRightAnswer" => 0,
								  "scoreVal" => "1");
					$this->Answer_model->add_answer($ans5);
				} else if ($type == "tpa") {
					if (trim($sheet->getCell("A".$row)->getValue()) != "")
					{
						$questionText = trim($sheet->getCell("A".$row)->getValue());
						$questionCaption = $sheet->getCell("B".$row)->getValue();
						$categoryID = trim($sheet->getCell("C".$row)->getValue());
						$questionSeq = trim($sheet->getCell("D".$row)->getValue());
						$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
						$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
						$isVertical = trim($sheet->getCell("G".$row)->getValue());
						$active = trim($sheet->getCell("H".$row)->getValue());
						$answer_a = trim($sheet->getCell("I".$row)->getValue());
						$answer_b = trim($sheet->getCell("J".$row)->getValue());
						$answer_c = trim($sheet->getCell("K".$row)->getValue());
						$answer_d = trim($sheet->getCell("L".$row)->getValue());
						$answer_e = trim($sheet->getCell("M".$row)->getValue());
						$answer_f = trim($sheet->getCell("N".$row)->getValue());
						$answer_val = trim($sheet->getCell("O".$row)->getValue());
						$score_a = trim($sheet->getCell("P".$row)->getValue());
						$score_b = trim($sheet->getCell("Q".$row)->getValue());
						$score_c = trim($sheet->getCell("R".$row)->getValue());
						$score_d = trim($sheet->getCell("S".$row)->getValue());
						$score_e = trim($sheet->getCell("T".$row)->getValue());
						$score_f = trim($sheet->getCell("U".$row)->getValue());

						$data  = array( "examID" => $examID,
										"categoryID" => $categoryID,
										"questionText" => $questionText,
										"questionCaption" => $questionCaption,
										"questionTypeID" => 1, // $questionTypeID,
										"questionSeq" => $questionSeq,
										"isVertical" => (!isset($isVertical)) ? 0 : $isVertical,
										"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
										"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
										"active" => (!isset($active)) ? 0 : $active,
										// "maxTries" => $maxTries,
										"last_update" => date('Y-m-d H:i'));

						$questionID = $this->Question_model->add_question_bank($data);
						$this->Answer_model->clear_answers($questionID);

						if ($answer_a != "")
						{
							$ans1 = array("questionID" => $questionID,
										  "answerText" => $answer_a,
										  "isRightAnswer" => ($answer_val == "A") ? 1 : 0,
										  "scoreInt" => ($score_a != "") ? $score_a : 0,
										  "scoreVal" => "A");
							$this->Answer_model->add_answer($ans1);
						}

						if ($answer_b != "")
						{
							$ans2 = array("questionID" => $questionID,
										  "answerText" => $answer_b,
										  "isRightAnswer" => ($answer_val == "B") ? 1 : 0,
										  "scoreInt" => ($score_b != "") ? $score_b : 0,
										  "scoreVal" => "B");
							$this->Answer_model->add_answer($ans2);
						}

						if ($answer_c != "")
						{
							$ans3 = array("questionID" => $questionID,
										  "answerText" => $answer_c,
										  "isRightAnswer" => ($answer_val == "C") ? 1 : 0,
										  "scoreInt" => ($score_c != "") ? $score_c : 0,
										  "scoreVal" => "C");
							$this->Answer_model->add_answer($ans3);
						}

						if ($answer_d != "")
						{
							$ans4 = array("questionID" => $questionID,
										  "answerText" => $answer_d,
										  "isRightAnswer" => ($answer_val == "D") ? 1 : 0,
										  "scoreInt" => ($score_d != "") ? $score_d : 0,
										  "scoreVal" => "D");
							$this->Answer_model->add_answer($ans4);
						}

						if ($answer_e != "")
						{
							$ans5 = array("questionID" => $questionID,
										  "answerText" => $answer_e,
										  "isRightAnswer" => ($answer_val == "E") ? 1 : 0,
										  "scoreInt" => ($score_e != "") ? $score_e : 0,
										  "scoreVal" => "E");
							$this->Answer_model->add_answer($ans5);
						}

						if ($answer_f != "")
						{
							$ans6 = array("questionID" => $questionID,
										  "answerText" => $answer_f,
										  "isRightAnswer" => ($answer_val == "F") ? 1 : 0,
										  "scoreInt" => ($score_f != "") ? $score_f : 0,
										  "scoreVal" => "F");
							$this->Answer_model->add_answer($ans6);
						}
					}
				} else if ($type == "deret") {
					if (trim($sheet->getCell("A".$row)->getValue()) != "")
					{
						$questionText = trim($sheet->getCell("A".$row)->getValue());
						$questionCaption = $sheet->getCell("B".$row)->getValue();
						$questionTypeID = trim($sheet->getCell("C".$row)->getValue());
						$questionSeq = trim($sheet->getCell("D".$row)->getValue());
						$shuffleAnswer = trim($sheet->getCell("E".$row)->getValue());
						$multipleAnswer = trim($sheet->getCell("F".$row)->getValue());
						$active = trim($sheet->getCell("G".$row)->getValue());
						$answer_a = trim($sheet->getCell("H".$row)->getValue());
						$answer_b = trim($sheet->getCell("I".$row)->getValue());
						$answer_c = trim($sheet->getCell("J".$row)->getValue());
						$answer_d = trim($sheet->getCell("K".$row)->getValue());
						$answer_e = trim($sheet->getCell("L".$row)->getValue());
						$answer_val = trim($sheet->getCell("M".$row)->getValue());
						$answers = explode(",", $answer_val);

						$data  = array( "examID" => $examID,
										"categoryID" => null,
										"questionText" => $questionText,
										"questionCaption" => $questionCaption,
										"questionTypeID" => $questionTypeID,
										"questionSeq" => $questionSeq,
										"shuffleAnswer" =>(!isset($shuffleAnswer)) ? 0 : $shuffleAnswer,
										"multipleAnswer" => (!isset($multipleAnswer)) ? 0 : $multipleAnswer,
										"active" => (!isset($active)) ? 0 : $active,
										// "maxTries" => $maxTries,
										"last_update" => date('Y-m-d H:i'));

						$questionID = $this->Question_model->add_question_bank($data);
						$this->Answer_model->clear_answers($questionID);

						if ($answer_a != "")
						{
							$ans1 = array("questionID" => $questionID,
										  "answerText" => $answer_a,
										  "isRightAnswer" => (in_array($answer_a, $answers)) ? 1 : 0,
										  "scoreVal" => $answer_a,
										  "seq" => 1);
							$this->Answer_model->add_answer($ans1);
						}

						if ($answer_b != "")
						{
							$ans2 = array("questionID" => $questionID,
										  "answerText" => $answer_b,
										  "isRightAnswer" => (in_array($answer_b, $answers)) ? 1 : 0,
										  "scoreVal" => $answer_b,
										  "seq" => 2);
							$this->Answer_model->add_answer($ans2);
						}

						if ($answer_c != "")
						{
							$ans3 = array("questionID" => $questionID,
										  "answerText" => $answer_c,
										  "isRightAnswer" => (in_array($answer_c, $answers)) ? 1 : 0,
										  "scoreVal" => $answer_c,
										  "seq" => 3);
							$this->Answer_model->add_answer($ans3);
						}

						if ($answer_d != "")
						{
							$ans4 = array("questionID" => $questionID,
										  "answerText" => $answer_d,
										  "isRightAnswer" => (in_array($answer_d, $answers)) ? 1 : 0,
										  "scoreVal" => $answer_d,
										  "seq" => 4);
							$this->Answer_model->add_answer($ans4);
						}

						if ($answer_e != "")
						{
							$ans5 = array("questionID" => $questionID,
										  "answerText" => $answer_e,
										  "isRightAnswer" => (in_array($answer_e, $answers)) ? 1 : 0,
										  "scoreVal" => $answer_e,
										  "seq" => 5);
							$this->Answer_model->add_answer($ans5);
						}
					}
				}

			}
			// echo $success;
			redirect(site_url("Exam/View?d=".$examID));
		}		
	}

	public function ExportScreenshot()
	{
		if (empty($this->session->userdata("username")) || $this->session->userdata("position") != POSITION_ADMIN) {
			http_response_code(403);
			exit('Forbidden: Hanya Admin yang memiliki hak akses ekspor screenshot.');
		}
		$this->load->model("Response_model");
		$this->load->library("ara_zip_builder");

		// Get Parameter
		$responseID = (int)$this->input->get("r");
		if ($responseID <= 0) {
			http_response_code(400);
			exit('Parameter sesi (responseID) tidak valid.');
		}

		$response = $this->Response_model->get_one_response_by_id($responseID);
		$empName = ($response && !empty($response->employee_name)) ? (string)$response->employee_name : ('Peserta_' . $responseID);
		$username = ($response && !empty($response->username)) ? (string)$response->username : '';
		$userID = ($response && !empty($response->userID)) ? (string)$response->userID : (string)$responseID;
		if ($username === '' && $response && !empty($response->userID)) {
			$uRow = $this->db->select('username, employee_name')
				->from('user_web')
				->where('userID', $response->userID)
				->limit(1)
				->get()
				->row();
			if ($uRow) {
				if (!empty($uRow->username)) {
					$username = (string)$uRow->username;
				}
				if ($empName === ('Peserta_' . $responseID) && !empty($uRow->employee_name)) {
					$empName = (string)$uRow->employee_name;
				}
			}
		}
		$userFolder = $this->ara_zip_builder->build_user_folder($empName, $username, $userID);

		$folderPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'screenshot';
		$searchPrefix = 'screenshot_' . $responseID . '_';
		$files = is_dir($folderPath) ? glob($folderPath . DIRECTORY_SEPARATOR . $searchPrefix . '*.png') : array();

		$diskFiles = array();
		if (is_array($files)) {
			sort($files);
			foreach ($files as $diskPath) {
				if (is_file($diskPath) && is_readable($diskPath)) {
					$diskFiles[] = array(
						'disk'  => $diskPath,
						'entry' => $userFolder . '/' . basename($diskPath),
					);
				}
			}
		}

		$stringEntries = array();
		if (empty($diskFiles)) {
			$stringEntries[$userFolder . '/INFO_SCREENSHOT.txt'] = "Tidak ditemukan file screenshot untuk Sesi #" . $responseID . ".\r\n";
		}

		$zipBase = 'Screenshot_Sesi_' . $responseID . '_' . $this->ara_zip_builder->sanitize_token($username ?: $empName, 'peserta', 30) . '_' . date('Ymd_His');
		$this->ara_zip_builder->stream_zip(
			$zipBase,
			$diskFiles,
			$stringEntries,
			FCPATH . 'uploads/screenshot/tmp',
			array($userFolder)
		);
	}

	public function ExportVideo()
	{
		$this->load->model("Response_model");

		// Get Parameter
		$responseID = $this->input->get("r");
		$response = $this->Response_model->get_one_response_by_id($responseID);
		
		// // print_r($response);
		// Create Directory
		$zipnm = "zip_".$responseID."_".time();
		if (!is_dir("./uploads/".$zipnm))
		{
			mkdir("./uploads/".$zipnm, 0777, true);
			if (!is_dir("./uploads/".$zipnm."/".$response->employee_name))
			{
				mkdir("./uploads/".$zipnm."/".$response->employee_name, 0777, true);
			}
		}
		

		// $responses = $this->Response_model->get_all_attachment_response2($classID);
		$folderPath = "./uploads/video";
		$searchText = "video_".$responseID."_";
		$files = glob($folderPath . '/*');
		copy("./uploads/answer/empty.txt", "./uploads/".$zipnm."/empty.txt");
		
		foreach ($files as $r) {
			if (is_file($r)) {
				// Check if the file contains the search text
				if (strpos($r, $searchText) !== false) {
					copy("./uploads/video/".basename($r), "./uploads/".$zipnm."/".$response->employee_name."/".basename($r));
				}
			}
		}

		// Get real path for our folder
		$rootPath = realpath('./uploads/'.$zipnm);

		// Initialize archive object
		$zip = new ZipArchive();
		$zip->open("./uploads/".$zipnm.'.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE);

		// Create recursive directory iterator
		/** @var SplFileInfo[] $files */
		$files = new RecursiveIteratorIterator(
		    new RecursiveDirectoryIterator($rootPath),
		    RecursiveIteratorIterator::LEAVES_ONLY
		);

		// if (sizeof($files) > 0)
		// {
		foreach ($files as $name => $file)
		{
		    // Skip directories (they would be added automatically)
		    if (!$file->isDir())
		    {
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

		redirect("./uploads/".$zipnm.".zip");
	}

	public function log_violation()
	{
		$this->load->model("Violation_model");

		$rawBody = file_get_contents('php://input');
		$jsonBody = array();
		if (!empty($rawBody)) {
			$decoded = json_decode($rawBody, true);
			if (is_array($decoded)) {
				$jsonBody = $decoded;
			}
		}

		$getParam = function ($key, $default = null) use ($jsonBody) {
			$val = $this->input->post($key);
			if ($val !== null && $val !== '') {
				return $val;
			}
			if (isset($jsonBody[$key]) && $jsonBody[$key] !== '') {
				return $jsonBody[$key];
			}
			return $default;
		};

		$userID = $this->session->userdata("userID") ?: $getParam('userID', '');
		if (empty($userID)) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array(
				'status' => 'error',
				'message' => 'User belum login'
			)));
			return;
		}

		$cooldown = (int)$getParam('cooldown', 10);
		if ($cooldown < 2) $cooldown = 2;

		$payload = array(
			'userID'          => $userID,
			'username'        => $this->session->userdata("username") ?: $getParam('username', null),
			'employee_name'   => $this->session->userdata("name") ?: $getParam('employee_name', null),
			'classID'         => $getParam('classID', null),
			'examID'          => $getParam('examID', null),
			'responseID'      => $getParam('responseID', null),
			'violation_type'  => $getParam('violation_type', $getParam('type', 'unknown')),
			'violation_label' => $getParam('violation_label', $getParam('label', null)),
			'description'     => $getParam('description', $getParam('message', null)),
			'source'          => $getParam('source', 'web'),
			'platform'        => $getParam('platform', isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : null),
			'ip_address'      => $this->input->ip_address(),
		);

		$res = $this->Violation_model->add_violation($payload, $cooldown);

		$this->output->set_content_type('application/json')->set_output(json_encode(array_merge(array('status' => 'ok'), $res)));
	}
}