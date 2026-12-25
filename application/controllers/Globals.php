<?php
/**
* 
*/
class Globals extends My_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	public function msg() {
		$this->load->model("Blast_model");

		// Get Parameter
		$id = $this->input->get("d");

		$data = array();
		$data["req"] = $id;
		$data["viewProduct"] = $this->Blast_model->get_one_by_id($id);

		$this->load->view("Message_view",$data);
	}

	public function check_exam($req, $responseID, $userID, &$correct)
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");

		$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);

		$responseList = $this->Response_model->get_response_detail3_new($req, $responseID, $userID);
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

	public function check_exam_shortans($req, $responseID, $userID, &$correct)
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");

		$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);

		$responseList = $this->Response_model->get_response_detail5($req, $responseID, $userID);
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
			
			$rightAnsObj = $this->Answer_model->get_right_answer_by_question_val2($key);
			$rightAns = $rightAnsObj["val"];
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

	public function check_eligible_cfitgatb()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// CFIT
		$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'CFIT');

		// GATB
		$gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
		$gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
		$gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
		$gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

		if (sizeof($responseList) <= 0 && $gatb1 == null && $gatb2 == null && $gatb3 == null && $gatb4 == null)
			echo "User ini belum memiliki hasil CFIT atau GATB !";
		else
			$this->cfitgatb($userID, $classID);
	}

	public function cfitgatb($userID, $classID) {
		// error_reporting(E_ALL);
		// ini_set('display_errors', 1);
		// ini_set('display_startup_errors', 1);

		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);


		// CFIT
		$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'CFIT');
		$category = $this->Exam_category_model->get_real_one_type_by_group($classID, 'CFIT');
		if ($category->dict_categoryID != null) {
			$dictionary = $this->Dictionary_model->get_dict_by_category($category->dict_categoryID);
			$dict_cate = $this->Dictionary_category_model->get_one_by_id($category->dict_categoryID);
		}

		$cfitList = array();
		$correct = 0;
		$totalCFIT = 0;
		foreach ($responseList as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct);
			$o = (object) array("examTitle" => $r->examTitle, 
								"correct" => $correct,
								"wrong" => sizeof($ex) - $correct,
								"total" => sizeof($ex));
			array_push($cfitList, $o);
			$totalCFIT += $correct;
		}

		$obj = null;
		foreach($dictionary as $d) : 
			if ($d->overall_res == $totalCFIT) {
			  $obj = $d;
			} 
		endforeach;


		// GATB
		$gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
		$gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
		$gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
		$gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

		// GATB 1
		$correct1 = 0;
		if ($gatb1 != null)
		{
			$ex_gatb1 = $this->check_exam($gatb1->examID, $gatb1->responseID, $userID, $correct1);
			$dict_gatb1 = $this->Dictionary_model->get_dict_by_category_and_result($gatb1->dict_categoryID, $correct1);
			$rs1 = strip_tags($dict_gatb1->description1);
		}

		// GATB 2
		$correct2 = 0;
		if ($gatb2 != null)
		{
			$ex_gatb2 = $this->check_exam($gatb2->examID, $gatb2->responseID, $userID, $correct2);
			$dict_gatb2 = $this->Dictionary_model->get_dict_by_category_and_result($gatb2->dict_categoryID, $correct2);
			$rs2 = strip_tags($dict_gatb2->description1);
			$cs2 = strip_tags($dict_gatb2->description2);
		}

		// GATB 3
		$correct3 = 0;
		if ($gatb3 != null)
		{
			$ex_gatb3 = $this->check_exam($gatb3->examID, $gatb3->responseID, $userID, $correct3);
			$dict_gatb3 = $this->Dictionary_model->get_dict_by_category_and_result($gatb3->dict_categoryID, $correct3);
			$rs3 = strip_tags($dict_gatb3->description1);
			$cs3 = strip_tags($dict_gatb3->description2);
		}

		// GATB 4
		$correct4 = 0;
		if ($gatb4 != null)
		{
			$ex_gatb4 = $this->check_exam($gatb4->examID, $gatb4->responseID, $userID, $correct4);
			$dict_gatb4 = $this->Dictionary_model->get_dict_by_category_and_result($gatb4->dict_categoryID, $correct4);
			$rs4 = strip_tags($dict_gatb4->description1);
			$cs4 = strip_tags($dict_gatb4->description2);
		}


		$data['cfitList'] = $cfitList;
		$data['gatb1'] = $correct1;
		$data['gatb2'] = $correct2;
		$data['gatb3'] = $correct3;
		$data['gatb4'] = $correct4;
		$data['IQCFIT'] = (($obj != null) ? strip_tags($obj->description1) : "0");
		$data['IQGATB'] = ($gatb1 != null && $gatb2 != null && $gatb3 != null && $gatb4 != null) ? ($cs2 + $cs3 + $cs4) : 0;
		$data['flagGATB'] = ($gatb1 != null && $gatb2 != null && $gatb3 != null && $gatb4 != null) ? 1 : 0;

		$html = $this->load->view("Report_Cfitgatb_View2", $data, true);

		// echo $html;
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/CFITGATB_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "cfitgatb");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "cfitgatb",
							 "reportPath" => 'uploads/downloads/CFITGATB_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);

		echo 0;
	}

	public function get_kecerdasan_chart()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// CFIT
		$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'CFIT');

		// GATB
		$gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
		$gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
		$gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
		$gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

		if (sizeof($responseList) < 4)
			echo "User ini belum memiliki hasil test CFIT secara lengkap!";
		else if ($gatb1 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 1!";
		else if ($gatb2 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 2!";
		else if ($gatb3 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 3!";
		else if ($gatb4 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 4!";
		else
			$this->generate_chart($userID, $classID);
	}

	public function get_lsq_chart()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// PAPIKOSTICK
		$lsq = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LSQ');

		if ($lsq == null)
			echo "User ini belum memiliki hasil test LSQ!";
		else
			$this->generate_chart_lsq($userID, $classID);
	}

	public function get_nsp_chart()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'NSP');

		if ($nsp == null)
			echo "User ini belum memiliki hasil test NSP!";
		else
			$this->generate_chart_nsp($userID, $classID);
	}

	public function generate_chart($userID, $classID)
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);
		$data['userID'] = $userID;
		$data['classID'] = $classID;


		// CFIT
		$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'CFIT');
		$category = $this->Exam_category_model->get_real_one_type_by_group($classID, 'CFIT');
		if ($category->dict_categoryID != null) {
			$dictionary = $this->Dictionary_model->get_dict_by_category($category->dict_categoryID);
			$dict_cate = $this->Dictionary_category_model->get_one_by_id($category->dict_categoryID);
		}
		// $graph = $this->Response_model->get_int_chart($classID, $userID);
		// $data['chart_data'] = $graph->chart_data;

		$cfitList = array();
		$correct = 0;
		$totalCFIT = 0;
		foreach ($responseList as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct);
			$o = (object) array("examTitle" => $r->examTitle, 
								"correct" => $correct,
								"wrong" => sizeof($ex) - $correct,
								"total" => sizeof($ex));
			array_push($cfitList, $o);
			$totalCFIT += $correct;
		}

		$obj = null;
		foreach($dictionary as $d) : 
			if ($d->overall_res == $totalCFIT) {
			  $obj = $d;
			} 
		endforeach;


		// GATB
		$gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
		$gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
		$gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
		$gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

		// GATB 1
		$correct1 = 0;
		$ex_gatb1 = $this->check_exam($gatb1->examID, $gatb1->responseID, $userID, $correct1);
		$dict_gatb1 = $this->Dictionary_model->get_dict_by_category_and_result($gatb1->dict_categoryID, $correct1);
		$rs1 = strip_tags($dict_gatb1->description1);

		// GATB 2
		$correct2 = 0;
		$ex_gatb2 = $this->check_exam($gatb2->examID, $gatb2->responseID, $userID, $correct2);
		$dict_gatb2 = $this->Dictionary_model->get_dict_by_category_and_result($gatb2->dict_categoryID, $correct2);
		$rs2 = strip_tags($dict_gatb2->description1);
		$cs2 = strip_tags($dict_gatb2->description2);

		// GATB 3
		$correct3 = 0;
		$ex_gatb3 = $this->check_exam($gatb3->examID, $gatb3->responseID, $userID, $correct3);
		$dict_gatb3 = $this->Dictionary_model->get_dict_by_category_and_result($gatb3->dict_categoryID, $correct3);
		$rs3 = strip_tags($dict_gatb3->description1);
		$cs3 = strip_tags($dict_gatb3->description2);

		// GATB 4
		$correct4 = 0;
		$ex_gatb4 = $this->check_exam($gatb4->examID, $gatb4->responseID, $userID, $correct4);
		$dict_gatb4 = $this->Dictionary_model->get_dict_by_category_and_result($gatb4->dict_categoryID, $correct4);
		$rs4 = strip_tags($dict_gatb4->description1);
		$cs4 = strip_tags($dict_gatb4->description2);


		$data['IQCFIT'] = (($obj != null) ? strip_tags($obj->description1) : "");
		$data['IQGATB'] = $cs2 + $cs3 + $cs4;


		// Konversi ke Skala 1 - 5
		$skala_CFIT = 0;
		$skala_GATB = 0;
		if ($data['IQCFIT'] >= 140)
			$skala_CFIT = 5;
		else if ($data['IQCFIT'] >= 120 && $data['IQCFIT'] <= 139)
			$skala_CFIT = 4;
		else if ($data['IQCFIT'] >= 90 && $data['IQCFIT'] <= 119)
			$skala_CFIT = 3;
		else if ($data['IQCFIT'] >= 80 && $data['IQCFIT'] <= 89)
			$skala_CFIT = 2;
		else if ($data['IQCFIT'] >= 0 && $data['IQCFIT'] <= 79)
			$skala_CFIT = 1;


		if ($data['IQGATB'] >= 140)
			$skala_GATB = 5;
		else if ($data['IQGATB'] >= 121 && $data['IQGATB'] <= 139)
			$skala_GATB = 4;
		else if ($data['IQGATB'] >= 101 && $data['IQGATB'] <= 120)
			$skala_GATB = 3;
		else if ($data['IQGATB'] >= 91 && $data['IQGATB'] <= 100)
			$skala_GATB = 2;
		else if ($data['IQGATB'] >= 0 && $data['IQGATB'] <= 90)
			$skala_GATB = 1;

		// CFIT 1
		$skala_CFIT1 = 0;
		if ($cfitList[0]->correct >= 10)
			$skala_CFIT1 = 5;
		else if ($cfitList[0]->correct >= 8 && $cfitList[0]->correct <= 9)
			$skala_CFIT1 = 4;
		else if ($cfitList[0]->correct >= 6 && $cfitList[0]->correct <= 7)
			$skala_CFIT1 = 3;
		else if ($cfitList[0]->correct >= 4 && $cfitList[0]->correct <= 5)
			$skala_CFIT1 = 2;
		else if ($cfitList[0]->correct >= 0 && $cfitList[0]->correct <= 3)
			$skala_CFIT1 = 1;

		// CFIT 2
		$skala_CFIT2 = 0;
		if ($cfitList[1]->correct >= 10)
			$skala_CFIT2 = 5;
		else if ($cfitList[1]->correct >= 8 && $cfitList[1]->correct <= 9)
			$skala_CFIT2 = 4;
		else if ($cfitList[1]->correct >= 6 && $cfitList[1]->correct <= 7)
			$skala_CFIT2 = 3;
		else if ($cfitList[1]->correct >= 4 && $cfitList[1]->correct <= 5)
			$skala_CFIT2 = 2;
		else if ($cfitList[1]->correct >= 0 && $cfitList[1]->correct <= 3)
			$skala_CFIT2 = 1;


		// CFIT 2
		$skala_CFIT3 = 0;
		if ($cfitList[2]->correct >= 10)
			$skala_CFIT3 = 5;
		else if ($cfitList[2]->correct >= 8 && $cfitList[2]->correct <= 9)
			$skala_CFIT3 = 4;
		else if ($cfitList[2]->correct >= 6 && $cfitList[2]->correct <= 7)
			$skala_CFIT3 = 3;
		else if ($cfitList[2]->correct >= 4 && $cfitList[2]->correct <= 5)
			$skala_CFIT3 = 2;
		else if ($cfitList[2]->correct >= 0 && $cfitList[2]->correct <= 3)
			$skala_CFIT3 = 1;


		// CFIT 4
		$skala_CFIT4 = 0;
		if ($cfitList[3]->correct >= 10)
			$skala_CFIT4 = 5;
		else if ($cfitList[3]->correct >= 8 && $cfitList[3]->correct <= 9)
			$skala_CFIT4 = 4;
		else if ($cfitList[3]->correct >= 6 && $cfitList[3]->correct <= 7)
			$skala_CFIT4 = 3;
		else if ($cfitList[3]->correct >= 3 && $cfitList[3]->correct <= 5)
			$skala_CFIT4 = 2;
		else if ($cfitList[3]->correct >= 0 && $cfitList[3]->correct <= 2)
			$skala_CFIT4 = 1;


		// GATB 4
		$skala_GATB1 = 0;
		if ($correct1 >= 15)
			$skala_GATB1 = 5;
		else if ($correct1 >= 12 && $correct1 <= 14)
			$skala_GATB1 = 4;
		else if ($correct1 >= 10 && $correct1 <= 11)
			$skala_GATB1 = 3;
		else if ($correct1 >= 8 && $correct1 <= 9)
			$skala_GATB1 = 2;
		else if ($correct1 >= 0 && $correct1 <= 7)
			$skala_GATB1 = 1;


		// GATB 4
		$skala_GATB4 = 0;
		if ($correct4 >= 15)
			$skala_GATB4 = 5;
		else if ($correct4 >= 12 && $correct4 <= 14)
			$skala_GATB4 = 4;
		else if ($correct4 >= 10 && $correct4 <= 11)
			$skala_GATB4 = 3;
		else if ($correct4 >= 8 && $correct4 <= 9)
			$skala_GATB4 = 2;
		else if ($correct4 >= 0 && $correct4 <= 7)
			$skala_GATB4 = 1;


		// GATB 3
		$skala_GATB3 = 0;
		if ($correct3 >= 34)
			$skala_GATB3 = 5;
		else if ($correct3 >= 28 && $correct3 <= 33)
			$skala_GATB3 = 4;
		else if ($correct3 >= 21 && $correct3 <= 27)
			$skala_GATB3 = 3;
		else if ($correct3 >= 15 && $correct3 <= 20)
			$skala_GATB3 = 2;
		else if ($correct3 >= 0 && $correct3 <= 14)
			$skala_GATB3 = 1;

		// GATB 3
		$skala_GATB2 = 0;
		if ($correct2 >= 26)
			$skala_GATB2 = 5;
		else if ($correct2 >= 21 && $correct3 <= 25)
			$skala_GATB2 = 4;
		else if ($correct2 >= 16 && $correct3 <= 20)
			$skala_GATB2 = 3;
		else if ($correct2 >= 11 && $correct3 <= 15)
			$skala_GATB2 = 2;
		else if ($correct2 >= 0 && $correct3 <= 10)
			$skala_GATB2 = 1;


		$data['kecerdasan_umum'] = ceil(($skala_CFIT + $skala_GATB) / 2);
		$data['berpikir_konseptual'] = ceil(($skala_GATB2 + $skala_CFIT2 + $skala_CFIT4) / 3);
		$data['berpikir_analisa'] = ceil(($skala_CFIT1 + $skala_CFIT3) / 2);
		$data['berpikir_sintesa'] = $skala_CFIT2;
		$data['berpikir_logis'] = $skala_CFIT4;
		$data['berpikir_kritis'] = $skala_CFIT4;
		$data['penalaran_numerik'] = ceil(($skala_GATB1 + $skala_GATB4) / 2);
		$data['daya_konsentrasi'] = $skala_GATB4;
		$data['penalaran_verbal'] = $skala_GATB3;


		$curl = curl_init();

		$dataChart = "[".$data['kecerdasan_umum'].",".$data['berpikir_konseptual'].",".$data['berpikir_analisa'].",".$data['berpikir_sintesa'].",".$data['berpikir_logis'].",".$data['berpikir_kritis'].",".$data['penalaran_numerik'].",".$data['daya_konsentrasi'].",".$data['penalaran_verbal']."]";

		$json = '{"colors":["#7cb5ec","#434348","#90ed7d","#f7a35c","#8085e9","#f15c80","#e4d354","#2b908f","#f45b5b","#91e8e1"],"symbols":["circle","diamond","square","triangle","triangle-down"],"lang":{"loading":"Loading...","months":["January","February","March","April","May","June","July","August","September","October","November","December"],"shortMonths":["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],"weekdays":["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],"decimalPoint":".","numericSymbols":["k","M","G","T","P","E"],"resetZoom":"Reset zoom","resetZoomTitle":"Reset zoom level 1:1","thousandsSep":" ","accessibility":{"defaultChartTitle":"Chart","chartContainerLabel":"{title}. Highcharts interactive chart.","svgContainerLabel":"Interactive chart","drillUpButton":"{buttonText}","credits":"Chart credits: {creditsStr}","thousandsSep":",","svgContainerTitle":"","graphicContainerLabel":"","screenReaderSection":{"beforeRegionLabel":"Chart screen reader information.","afterRegionLabel":"","annotations":{"heading":"Chart annotations summary","descriptionSinglePoint":"{annotationText}. Related to {annotationPoint}","descriptionMultiplePoints":"{annotationText}. Related to {annotationPoint}{ Also related to, #each(additionalAnnotationPoints)}","descriptionNoPoints":"{annotationText}"},"endOfChartMarker":"End of interactive chart."},"sonification":{"playAsSoundButtonText":"Play as sound, {chartTitle}","playAsSoundClickAnnouncement":"Play"},"legend":{"legendLabel":"Toggle series visibility","legendItem":"Toggle visibility of {itemName}"},"zoom":{"mapZoomIn":"Zoom chart","mapZoomOut":"Zoom out chart","resetZoomButton":"Reset zoom"},"rangeSelector":{"minInputLabel":"Select start date.","maxInputLabel":"Select end date.","buttonText":"Select range {buttonText}"},"table":{"viewAsDataTableButtonText":"View as data table, {chartTitle}","tableSummary":"Table representation of chart."},"announceNewData":{"newDataAnnounce":"Updated data for chart {chartTitle}","newSeriesAnnounceSingle":"New data series: {seriesDesc}","newPointAnnounceSingle":"New data point: {pointDesc}","newSeriesAnnounceMultiple":"New data series in chart {chartTitle}: {seriesDesc}","newPointAnnounceMultiple":"New data point in chart {chartTitle}: {pointDesc}"},"seriesTypeDescriptions":{"boxplot":"Box plot charts are typically used to display groups of statistical data. Each data point in the chart can have up to 5 values: minimum, lower quartile, median, upper quartile, and maximum.","arearange":"Arearange charts are line charts displaying a range between a lower and higher value for each point.","areasplinerange":"These charts are line charts displaying a range between a lower and higher value for each point.","bubble":"Bubble charts are scatter charts where each data point also has a size value.","columnrange":"Columnrange charts are column charts displaying a range between a lower and higher value for each point.","errorbar":"Errorbar series are used to display the variability of the data.","funnel":"Funnel charts are used to display reduction of data in stages.","pyramid":"Pyramid charts consist of a single pyramid with item heights corresponding to each point value.","waterfall":"A waterfall chart is a column chart where each column contributes towards a total end value."},"chartTypes":{"emptyChart":"Empty chart","mapTypeDescription":"Map of {mapTitle} with {numSeries} data series.","unknownMap":"Map of unspecified region with {numSeries} data series.","combinationChart":"Combination chart with {numSeries} data series.","defaultSingle":"Chart with {numPoints} data {#plural(numPoints, points, point)}.","defaultMultiple":"Chart with {numSeries} data series.","splineSingle":"Line chart with {numPoints} data {#plural(numPoints, points, point)}.","splineMultiple":"Line chart with {numSeries} lines.","lineSingle":"Line chart with {numPoints} data {#plural(numPoints, points, point)}.","lineMultiple":"Line chart with {numSeries} lines.","columnSingle":"Bar chart with {numPoints} {#plural(numPoints, bars, bar)}.","columnMultiple":"Bar chart with {numSeries} data series.","barSingle":"Bar chart with {numPoints} {#plural(numPoints, bars, bar)}.","barMultiple":"Bar chart with {numSeries} data series.","pieSingle":"Pie chart with {numPoints} {#plural(numPoints, slices, slice)}.","pieMultiple":"Pie chart with {numSeries} pies.","scatterSingle":"Scatter chart with {numPoints} {#plural(numPoints, points, point)}.","scatterMultiple":"Scatter chart with {numSeries} data series.","boxplotSingle":"Boxplot with {numPoints} {#plural(numPoints, boxes, box)}.","boxplotMultiple":"Boxplot with {numSeries} data series.","bubbleSingle":"Bubble chart with {numPoints} {#plural(numPoints, bubbles, bubble)}.","bubbleMultiple":"Bubble chart with {numSeries} data series."},"axis":{"xAxisDescriptionSingular":"The chart has 1 X axis displaying {names[0]}. {ranges[0]}","xAxisDescriptionPlural":"The chart has {numAxes} X axes displaying {#each(names, -1) }and {names[-1]}.","yAxisDescriptionSingular":"The chart has 1 Y axis displaying {names[0]}. {ranges[0]}","yAxisDescriptionPlural":"The chart has {numAxes} Y axes displaying {#each(names, -1) }and {names[-1]}.","timeRangeDays":"Range: {range} days.","timeRangeHours":"Range: {range} hours.","timeRangeMinutes":"Range: {range} minutes.","timeRangeSeconds":"Range: {range} seconds.","rangeFromTo":"Range: {rangeFrom} to {rangeTo}.","rangeCategories":"Range: {numCategories} categories."},"exporting":{"chartMenuLabel":"Chart menu","menuButtonLabel":"View chart menu","exportRegionLabel":"Chart menu"},"series":{"summary":{"default":"{name}, series {ix} of {numSeries} with {numPoints} data {#plural(numPoints, points, point)}.","defaultCombination":"{name}, series {ix} of {numSeries} with {numPoints} data {#plural(numPoints, points, point)}.","line":"{name}, line {ix} of {numSeries} with {numPoints} data {#plural(numPoints, points, point)}.","lineCombination":"{name}, series {ix} of {numSeries}. Line with {numPoints} data {#plural(numPoints, points, point)}.","spline":"{name}, line {ix} of {numSeries} with {numPoints} data {#plural(numPoints, points, point)}.","splineCombination":"{name}, series {ix} of {numSeries}. Line with {numPoints} data {#plural(numPoints, points, point)}.","column":"{name}, bar series {ix} of {numSeries} with {numPoints} {#plural(numPoints, bars, bar)}.","columnCombination":"{name}, series {ix} of {numSeries}. Bar series with {numPoints} {#plural(numPoints, bars, bar)}.","bar":"{name}, bar series {ix} of {numSeries} with {numPoints} {#plural(numPoints, bars, bar)}.","barCombination":"{name}, series {ix} of {numSeries}. Bar series with {numPoints} {#plural(numPoints, bars, bar)}.","pie":"{name}, pie {ix} of {numSeries} with {numPoints} {#plural(numPoints, slices, slice)}.","pieCombination":"{name}, series {ix} of {numSeries}. Pie with {numPoints} {#plural(numPoints, slices, slice)}.","scatter":"{name}, scatter plot {ix} of {numSeries} with {numPoints} {#plural(numPoints, points, point)}.","scatterCombination":"{name}, series {ix} of {numSeries}, scatter plot with {numPoints} {#plural(numPoints, points, point)}.","boxplot":"{name}, boxplot {ix} of {numSeries} with {numPoints} {#plural(numPoints, boxes, box)}.","boxplotCombination":"{name}, series {ix} of {numSeries}. Boxplot with {numPoints} {#plural(numPoints, boxes, box)}.","bubble":"{name}, bubble series {ix} of {numSeries} with {numPoints} {#plural(numPoints, bubbles, bubble)}.","bubbleCombination":"{name}, series {ix} of {numSeries}. Bubble series with {numPoints} {#plural(numPoints, bubbles, bubble)}.","map":"{name}, map {ix} of {numSeries} with {numPoints} {#plural(numPoints, areas, area)}.","mapCombination":"{name}, series {ix} of {numSeries}. Map with {numPoints} {#plural(numPoints, areas, area)}.","mapline":"{name}, line {ix} of {numSeries} with {numPoints} data {#plural(numPoints, points, point)}.","maplineCombination":"{name}, series {ix} of {numSeries}. Line with {numPoints} data {#plural(numPoints, points, point)}.","mapbubble":"{name}, bubble series {ix} of {numSeries} with {numPoints} {#plural(numPoints, bubbles, bubble)}.","mapbubbleCombination":"{name}, series {ix} of {numSeries}. Bubble series with {numPoints} {#plural(numPoints, bubbles, bubble)}."},"description":"{description}","xAxisDescription":"X axis, {name}","yAxisDescription":"Y axis, {name}","nullPointValue":"No value","pointAnnotationsDescription":"{Annotation: #each(annotations). }"}}},"global":{},"time":{"timezoneOffset":0,"useUTC":true},"chart":{"styledMode":false,"borderRadius":0,"colorCount":10,"defaultSeriesType":"line","ignoreHiddenSeries":true,"spacing":[10,10,15,10],"resetZoomButton":{"theme":{"zIndex":6},"position":{"align":"right","x":-10,"y":10}},"width":null,"height":null,"borderColor":"#335cad","backgroundColor":"#ffffff","plotBorderColor":"#cccccc","polar":true,"type":"line","zoomType":null},"title":{"style":{"color":"#333333","fontSize":"18px","fill":"#333333","width":"336px"},"text":"","align":"center","margin":15,"widthAdjust":-44,"x":-80},"subtitle":{"style":{"color":"#666666","fill":"#666666","width":"336px"},"text":"","align":"center","widthAdjust":-44},"caption":{"style":{"color":"#666666","fill":"#666666","width":"380px"},"margin":15,"text":"","align":"left","verticalAlign":"bottom"},"plotOptions":{"line":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}}},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"bottom","x":0,"y":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":true,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x"},"area":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}}},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"bottom","x":0,"y":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x","threshold":0},"spline":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}}},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"bottom","x":0,"y":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":true,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x"},"areaspline":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}}},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"bottom","x":0,"y":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x","threshold":0},"column":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":null},"cropThreshold":50,"opacity":1,"pointRange":null,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":false,"brightness":0.1},"select":{"animation":{"duration":0},"color":"#cccccc","borderColor":"#000000"},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"x","borderRadius":0,"groupPadding":0.2,"pointPadding":0.1,"minPointLength":0,"startFromThreshold":true,"threshold":0,"borderColor":"#ffffff"},"bar":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":null},"cropThreshold":50,"opacity":1,"pointRange":null,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":false,"brightness":0.1},"select":{"animation":{"duration":0},"color":"#cccccc","borderColor":"#000000"},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"x","borderRadius":0,"groupPadding":0.2,"pointPadding":0.1,"minPointLength":0,"startFromThreshold":true,"threshold":0,"borderColor":"#ffffff"},"scatter":{"lineWidth":0,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}},"enabled":true},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"bottom","x":0,"y":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":true,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"xy","jitter":{"x":0,"y":0}},"pie":{"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"bottom","x":0,"y":0,"allowOverlap":true,"connectorPadding":5,"connectorShape":"fixedOffset","crookDistance":"70%","distance":30,"enabled":true,"softConnector":true},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":true,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25},"brightness":0.1},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"x","center":[null,null],"clip":false,"colorByPoint":true,"ignoreHiddenPoint":true,"inactiveOtherPoints":true,"legendType":"point","size":null,"showInLegend":false,"slicedOffset":10,"borderColor":"#ffffff","borderWidth":1},"arearange":{"lineWidth":1,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}}},"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":0,"xLow":0,"xHigh":0,"yLow":0,"yHigh":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x","threshold":null,"trackByArea":true},"areasplinerange":{"lineWidth":1,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}}},"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":0,"xLow":0,"xHigh":0,"yLow":0,"yHigh":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x","threshold":null,"trackByArea":true},"columnrange":{"lineWidth":1,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":0,"xLow":0,"xHigh":0,"yLow":0,"yHigh":0},"cropThreshold":300,"opacity":1,"pointRange":null,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":false,"brightness":0.1},"select":{"animation":{"duration":0},"color":"#cccccc","borderColor":"#000000"},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x","threshold":null,"trackByArea":true,"borderRadius":0,"groupPadding":0.2,"pointPadding":0.1,"minPointLength":0,"startFromThreshold":true,"borderColor":"#ffffff"},"columnpyramid":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":null},"cropThreshold":50,"opacity":1,"pointRange":null,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":false,"brightness":0.1},"select":{"animation":{"duration":0},"color":"#cccccc","borderColor":"#000000"},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"x","borderRadius":0,"groupPadding":0.2,"pointPadding":0.1,"minPointLength":0,"startFromThreshold":true,"threshold":0,"borderColor":"#ffffff"},"gauge":{"lineWidth":2,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}}},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"top","x":0,"y":15,"borderColor":"#cccccc","borderRadius":3,"borderWidth":1,"crop":false,"defer":false,"enabled":true,"zIndex":2},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":true,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":1000,"findNearestPointBy":"x","dial":{},"pivot":{},"showInLegend":false},"boxplot":{"lineWidth":1,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":null},"cropThreshold":50,"opacity":1,"pointRange":null,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":false,"brightness":0.1},"select":{"animation":{"duration":0},"color":"#cccccc","borderColor":"#000000"},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"x","borderRadius":0,"groupPadding":0.2,"pointPadding":0.1,"minPointLength":0,"startFromThreshold":true,"threshold":null,"borderColor":"#ffffff","whiskerLength":"50%","fillColor":"#ffffff","medianWidth":2,"whiskerWidth":2},"errorbar":{"lineWidth":1,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":null},"cropThreshold":50,"opacity":1,"pointRange":null,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":false,"brightness":0.1},"select":{"animation":{"duration":0},"color":"#cccccc","borderColor":"#000000"},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"x","borderRadius":0,"groupPadding":0.2,"pointPadding":0.1,"minPointLength":0,"startFromThreshold":true,"threshold":null,"borderColor":"#ffffff","whiskerLength":"50%","fillColor":"#ffffff","medianWidth":2,"whiskerWidth":null,"color":"#000000","grouping":false,"linkedTo":":previous"},"waterfall":{"lineWidth":1,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":null,"point":{"events":{}},"dataLabels":{"align":null,"padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":null,"x":0,"y":null,"inside":true},"cropThreshold":50,"opacity":1,"pointRange":null,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":0,"marker":{},"halo":false,"brightness":0.1},"select":{"animation":{"duration":0},"color":"#cccccc","borderColor":"#000000"},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"x","borderRadius":0,"groupPadding":0.2,"pointPadding":0.1,"minPointLength":0,"startFromThreshold":true,"threshold":0,"borderColor":"#333333","lineColor":"#333333","dashStyle":"Dot"},"polygon":{"lineWidth":0,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":"#ffffff","lineWidth":0,"radius":4,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":false,"radiusPlus":2,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}},"enabled":false},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"bottom","x":0,"y":0},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":true,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":10,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":false,"turboThreshold":1000,"findNearestPointBy":"xy","jitter":{"x":0,"y":0},"trackByArea":true},"bubble":{"lineWidth":0,"allowPointSelect":false,"crisp":true,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":null,"lineWidth":1,"radius":null,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":0,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}},"enabled":true,"fillOpacity":0.5,"symbol":"circle"},"point":{"events":{}},"dataLabels":{"align":"center","padding":5,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast"},"verticalAlign":"middle","x":0,"y":0,"inside":true},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":5,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":0,"findNearestPointBy":"xy","jitter":{"x":0,"y":0},"animationLimit":250,"minSize":8,"maxSize":"20%","zThreshold":0,"zoneAxis":"z"},"packedbubble":{"lineWidth":0,"allowPointSelect":false,"crisp":false,"showCheckbox":false,"animation":{"duration":1000},"events":{},"marker":{"enabledThreshold":2,"lineColor":null,"lineWidth":1,"radius":null,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"enabled":true,"radiusPlus":0,"lineWidthPlus":1},"select":{"fillColor":"#cccccc","lineColor":"#000000","lineWidth":2}},"enabled":true,"fillOpacity":0.5,"symbol":"circle"},"point":{"events":{}},"dataLabels":{"align":"center","padding":0,"style":{"fontSize":"11px","fontWeight":"bold","color":"contrast","textOutline":"1px contrast","transition":"opacity 2000ms"},"verticalAlign":"middle","x":0,"y":0,"inside":true,"parentNodeTextPath":{"enabled":true}},"cropThreshold":300,"opacity":1,"pointRange":0,"softThreshold":false,"states":{"normal":{"animation":true},"hover":{"animation":{"duration":50},"lineWidthPlus":1,"marker":{},"halo":{"size":5,"opacity":0.25}},"select":{"animation":{"duration":0}},"inactive":{"animation":{"duration":50},"opacity":0.2}},"stickyTracking":true,"turboThreshold":0,"findNearestPointBy":"xy","jitter":{"x":0,"y":0},"animationLimit":250,"minSize":"10%","maxSize":"50%","zThreshold":0,"zoneAxis":"y","sizeBy":"area","draggable":true,"useSimulation":true,"layoutAlgorithm":{"initialPositions":"circle","initialPositionRadius":20,"bubblePadding":5,"parentNodeLimit":false,"seriesInteraction":true,"dragBetweenSeries":false,"parentNodeOptions":{"maxIterations":400,"gravitationalConstant":0.03,"maxSpeed":50,"initialPositionRadius":100,"seriesInteraction":true,"marker":{"fillColor":null,"fillOpacity":1,"lineWidth":1,"lineColor":null,"symbol":"circle"}},"enableSimulation":true,"type":"packedbubble","integration":"packedbubble","maxIterations":1000,"splitSeries":false,"maxSpeed":5,"gravitationalConstant":0.01,"friction":-0.981}}},"labels":{"style":{"position":"absolute","color":"#333333"}},"legend":{"enabled":true,"align":"center","alignColumns":true,"layout":"horizontal","borderColor":"#999999","borderRadius":0,"navigation":{"activeColor":"#003399","inactiveColor":"#cccccc"},"itemStyle":{"color":"#333333","cursor":"pointer","fontSize":"12px","fontWeight":"bold","textOverflow":"ellipsis"},"itemHoverStyle":{"color":"#000000"},"itemHiddenStyle":{"color":"#cccccc"},"shadow":false,"itemCheckboxStyle":{"position":"absolute","width":"13px","height":"13px"},"squareSymbol":true,"symbolPadding":5,"verticalAlign":"bottom","x":0,"y":0,"title":{"style":{"fontWeight":"bold"}},"bubbleLegend":{"borderWidth":2,"connectorDistance":60,"connectorWidth":1,"enabled":false,"labels":{"allowOverlap":false,"format":"","align":"right","style":{"fontSize":10},"x":0,"y":0},"maxSize":60,"minSize":10,"legendIndex":0,"ranges":{},"sizeBy":"area","sizeByAbsoluteValue":false,"zIndex":1,"zThreshold":0},"accessibility":{"enabled":true,"keyboardNavigation":{"enabled":true}}},"loading":{"labelStyle":{"fontWeight":"bold","position":"relative","top":"45%"},"style":{"position":"absolute","backgroundColor":"#ffffff","opacity":0.5,"textAlign":"center"}},"tooltip":{"enabled":true,"animation":true,"borderRadius":3,"dateTimeLabelFormats":{"millisecond":"%A, %b %e, %H:%M:%S.%L","second":"%A, %b %e, %H:%M:%S","minute":"%A, %b %e, %H:%M","hour":"%A, %b %e, %H:%M","day":"%A, %b %e, %Y","week":"Week from %A, %b %e, %Y","month":"%B %Y","year":"%Y"},"footerFormat":"","padding":8,"snap":10,"headerFormat":"<span style=\"font-size: 10px\">{point.key}</span><br/>","pointFormat":"<span style=\"color:{series.color}\">{series.name}: <b>{point.y:,.0f}</b><br/>","backgroundColor":"rgba(247,247,247,0.85)","borderWidth":1,"shadow":true,"style":{"color":"#333333","cursor":"default","fontSize":"12px","whiteSpace":"nowrap"},"shared":true,"userOptions":{"shared":true,"pointFormat":"<span style=\"color:{series.color}\">{series.name}: <b>{point.y:,.0f}</b><br/>"}},"credits":{"enabled":true,"href":"https://www.highcharts.com?credits","position":{"align":"right","x":-10,"verticalAlign":"bottom","y":-5},"style":{"cursor":"pointer","color":"#999999","fontSize":"9px","fill":"#999999"},"text":"Highcharts.com"},"accessibility":{"enabled":true,"screenReaderSection":{"beforeChartFormat":"<h5>{chartTitle}</h5><div>{typeDescription}</div><div>{chartSubtitle}</div><div>{chartLongdesc}</div><div>{playAsSoundButton}</div><div>{viewTableButton}</div><div>{xAxisDescription}</div><div>{yAxisDescription}</div><div>{annotationsTitle}{annotationsList}</div>","afterChartFormat":"{endOfChartMarker}","axisRangeDateFormat":"%Y-%m-%d %H:%M:%S"},"series":{"describeSingleSeries":false,"pointDescriptionEnabledThreshold":200},"point":{"valueDescriptionFormat":"{index}. {xDescription}{separator}{value}."},"landmarkVerbosity":"all","linkedDescription":"*[data-highcharts-chart=\"{index}\"] + .highcharts-description","keyboardNavigation":{"enabled":true,"focusBorder":{"enabled":true,"hideBrowserFocusOutline":true,"style":{"color":"#335cad","lineWidth":2,"borderRadius":3},"margin":2},"order":["series","zoom","rangeSelector","legend","chartMenu"],"wrapAround":true,"seriesNavigation":{"skipNullPoints":true,"pointNavigationEnabledThreshold":false}},"announceNewData":{"enabled":false,"minAnnounceInterval":5000,"interruptUser":false},"highContrastTheme":{"chart":{"backgroundColor":"window"},"title":{"style":{"color":"windowText"}},"subtitle":{"style":{"color":"windowText"}},"colorAxis":{"minColor":"windowText","maxColor":"windowText","stops":[]},"colors":["windowText"],"xAxis":{"gridLineColor":"windowText","labels":{"style":{"color":"windowText"}},"lineColor":"windowText","minorGridLineColor":"windowText","tickColor":"windowText","title":{"style":{"color":"windowText"}}},"yAxis":{"gridLineColor":"windowText","labels":{"style":{"color":"windowText"}},"lineColor":"windowText","minorGridLineColor":"windowText","tickColor":"windowText","title":{"style":{"color":"windowText"}}},"tooltip":{"backgroundColor":"window","borderColor":"windowText","style":{"color":"windowText"}},"plotOptions":{"series":{"lineColor":"windowText","fillColor":"window","borderColor":"windowText","edgeColor":"windowText","borderWidth":1,"dataLabels":{"connectorColor":"windowText","color":"windowText","style":{"color":"windowText","textOutline":"none"}},"marker":{"lineColor":"windowText","fillColor":"windowText"}},"pie":{"color":"window","colors":["window"],"borderColor":"windowText","borderWidth":1},"boxplot":{"fillColor":"window"},"candlestick":{"lineColor":"windowText","fillColor":"window"},"errorbar":{"fillColor":"window"}},"legend":{"backgroundColor":"window","itemStyle":{"color":"windowText"},"itemHoverStyle":{"color":"windowText"},"itemHiddenStyle":{"color":"#555"},"title":{"style":{"color":"windowText"}}},"credits":{"style":{"color":"windowText"}},"labels":{"style":{"color":"windowText"}},"drilldown":{"activeAxisLabelStyle":{"color":"windowText"},"activeDataLabelStyle":{"color":"windowText"}},"navigation":{"buttonOptions":{"symbolStroke":"windowText","theme":{"fill":"window"}}},"rangeSelector":{"buttonTheme":{"fill":"window","stroke":"windowText","style":{"color":"windowText"},"states":{"hover":{"fill":"window","stroke":"windowText","style":{"color":"windowText"}},"select":{"fill":"#444","stroke":"windowText","style":{"color":"windowText"}}}},"inputBoxBorderColor":"windowText","inputStyle":{"backgroundColor":"window","color":"windowText"},"labelStyle":{"color":"windowText"}},"navigator":{"handles":{"backgroundColor":"window","borderColor":"windowText"},"outlineColor":"windowText","maskFill":"transparent","series":{"color":"windowText","lineColor":"windowText"},"xAxis":{"gridLineColor":"windowText"}},"scrollbar":{"barBackgroundColor":"#444","barBorderColor":"windowText","buttonArrowColor":"windowText","buttonBackgroundColor":"window","buttonBorderColor":"windowText","rifleColor":"windowText","trackBackgroundColor":"window","trackBorderColor":"windowText"}}},"exporting":{"accessibility":{"enabled":true}},"pane":{"size":"70%"},"xAxis":[{"categories":["Kecerdasan Umum","Berpikir Konseptual","Berpikir Analisa","Berpikir Sintesa","Kemampuan Berpikir Logis","Berpikir Kritis","Penalaran Numerik","Daya Konsentrasi","Penalaran Verbal"],"tickmarkPlacement":"on","lineWidth":0,"index":0,"isX":true,"events":{}}],"yAxis":[{"gridLineInterpolation":"polygon","lineWidth":0,"min":0,"index":0,"events":{}}],"series":[{"name":"Grafik Kecerdasan","type":"area","data":'.$dataChart.',"pointPlacement":"on"}],"responsive":{"rules":[{"condition":{"maxWidth":500},"chartOptions":{"legend":{"align":"center","verticalAlign":"bottom","layout":"horizontal"},"pane":{"size":"70%"}},"_id":"highcharts-f38igbt-12"}]}}';
		$arr = [
		    'type' => "png",
		    'width' => 500,
		    'infile' => json_decode($json)
		];
		$data = json_encode($arr);
		$curlProcess = curl_init();
		curl_setopt( $curlProcess, CURLOPT_URL, 'https://export.highcharts.com/' );
		curl_setopt(
		    $curlProcess,
		    CURLOPT_HTTPHEADER,
		    array(
		        'Content-Type: application/json',
		        'Content-Length: ' . strlen( $data ), 'Accept: application/json'
		    )
		);
		curl_setopt( $curlProcess, CURLOPT_HEADER, 0 );
		curl_setopt( $curlProcess, CURLOPT_TIMEOUT, 30 );
		curl_setopt( $curlProcess, CURLOPT_POST, 1 );
		curl_setopt($curlProcess, CURLOPT_REFERER, "https://highcharts.com");
		curl_setopt($curlProcess, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36");
		curl_setopt( $curlProcess, CURLOPT_POSTFIELDS, $data );
		curl_setopt( $curlProcess, CURLOPT_RETURNTRANSFER, TRUE );

		$bytes = curl_exec( $curlProcess );
		curl_close( $curlProcess );

		// file_put_contents("chart.$type", $content);
		// curl_setopt_array($curl, array(
		//   CURLOPT_URL => "https://export.highcharts.com/",
		//   CURLOPT_RETURNTRANSFER => true,
		//   CURLOPT_ENCODING => "",
		//   CURLOPT_MAXREDIRS => 10,
		//   CURLOPT_TIMEOUT => 0,
		//   CURLOPT_FOLLOWLOCATION => true,
		//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		//   CURLOPT_CUSTOMREQUEST => "POST",
		//   CURLOPT_POSTFIELDS => "content=options&options=".$json."&type=image/png&width=1000px&scale=1&constr=Chart&async=true",
		//   CURLOPT_HTTPHEADER => array(
		//     "Content-Type: application/x-www-form-urlencoded",
		//     "Cookie: __cfduid=dc6542408be4871f5d5cb815f87964ca71601279801"
		//   ),
		// ));

		// $response = curl_exec($curl);

		// echo $response;

		// curl_close($curl);

		// $curl = curl_init();

		// curl_setopt_array($curl, array(
		//   CURLOPT_URL => 'https://export.highcharts.com/'.$response,
		//   CURLOPT_RETURNTRANSFER => true,
		//   CURLOPT_ENCODING => "",
		//   CURLOPT_MAXREDIRS => 10,
		//   CURLOPT_TIMEOUT => 0,
		//   CURLOPT_FOLLOWLOCATION => true,
		//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		//   CURLOPT_CUSTOMREQUEST => "GET",
		//   CURLOPT_HTTPHEADER => array(
		//     "Content-Type: application/x-www-form-urlencoded",
		//     "Cookie: __cfduid=dc6542408be4871f5d5cb815f87964ca71601279801"
		//   ),
		// ));

		// $bytes = curl_exec($curl);

		// curl_close($curl);

		// $this->session->set_userdata("chart", 'https://export.highcharts.com/'.$response);	
		echo $bytes;
		// $bytes = file_get_contents('https://export.highcharts.com/'.$response);
		file_put_contents('uploads/downloads/chart.png', $bytes);
	}

	public function generate_chart_lsq($userID, $classID)
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// PAPIKOSTICK
		$lsq = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LSQ');

		$reports = $this->Response_model->get_report($lsq->responseID);
		$details = array();
		foreach ($reports as $value) {
			$details[$value->scoreVal] = $value->jmlScore;
		}
		
		$details['ACTIVIST'] = !isset($details['ACTIVIST']) ? 0 : $details['ACTIVIST'];
		$details['REFLECTOR'] = !isset($details['REFLECTOR']) ? 0 : $details['REFLECTOR'];
		$details['THEORIST'] = !isset($details['THEORIST']) ? 0 : $details['THEORIST'];
		$details['PRAGMATIST'] = !isset($details['PRAGMATIST']) ? 0 : $details['PRAGMATIST'];


		$curl = curl_init();

		$dataChart = "[".$details['ACTIVIST'].",".$details['REFLECTOR'].",".$details['THEORIST'].",".$details['PRAGMATIST']."]";

		$json = '{
				  "chart": {
				    "polar": true,
				    "type": "line"
				  },
				  "title": {
				    "text": "",
				    "x": -80
				  },
				  "pane": {
				    "size": "80%"
				  },
				  "xAxis": {
				    "categories": ["Activist", "Reflector", "Pragmatist", "Theorist"],
				    "tickmarkPlacement": "on",
				    "lineWidth": 0
				  },
				  "yAxis": {
				    "gridLineInterpolation": "polygon",
				    "lineWidth": 0,
				    "min": 0
				  },
				  "tooltip": {
				    "shared": true,
				    "pointFormat": "<span style=\"color:{series.color}\">{series.name}: <b>{point.y:,.0f}</b><br/>"
				  },
				  "legend": {
				    "align": "center",
				    "verticalAlign": "bottom",
				    "x": 0,
				    "y": 0
				  },
				  "series": [
				    {
				      "name": "Grafik Kecerdasan",
				      "type": "area",
				      "data": '.$dataChart.',
				      "pointPlacement": "on"
				    }
				  ],
				  "responsive": {
				    "rules": [
				      {
				        "condition": {
				          "maxWidth": 500
				        },
				        "chartOptions": {
				          "legend": {
				            "align": "center",
				            "verticalAlign": "bottom",
				            "layout": "horizontal"
				          },
				          "pane": {
				            "size": "70%"
				          }
				        }
				      }
				    ]
				  }
				}';
		$arr = [
		    'type' => "png",
		    'width' => 500,
		    'infile' => json_decode($json)
		];
		$data = json_encode($arr);
		$curlProcess = curl_init();
		curl_setopt( $curlProcess, CURLOPT_URL, 'https://export.highcharts.com/' );
		curl_setopt(
		    $curlProcess,
		    CURLOPT_HTTPHEADER,
		    array(
		        'Content-Type: application/json',
		        'Content-Length: ' . strlen( $data ), 'Accept: application/json'
		    )
		);
		curl_setopt( $curlProcess, CURLOPT_HEADER, 0 );
		curl_setopt( $curlProcess, CURLOPT_TIMEOUT, 30 );
		curl_setopt( $curlProcess, CURLOPT_POST, 1 );
		curl_setopt($curlProcess, CURLOPT_REFERER, "https://highcharts.com");
		curl_setopt($curlProcess, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36");
		curl_setopt( $curlProcess, CURLOPT_POSTFIELDS, $data );
		curl_setopt( $curlProcess, CURLOPT_RETURNTRANSFER, TRUE );

		$bytes = curl_exec( $curlProcess );
		curl_close( $curlProcess );

		// file_put_contents("chart.$type", $content);
		// curl_setopt_array($curl, array(
		//   CURLOPT_URL => "https://export.highcharts.com/",
		//   CURLOPT_RETURNTRANSFER => true,
		//   CURLOPT_ENCODING => "",
		//   CURLOPT_MAXREDIRS => 10,
		//   CURLOPT_TIMEOUT => 0,
		//   CURLOPT_FOLLOWLOCATION => true,
		//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		//   CURLOPT_CUSTOMREQUEST => "POST",
		//   CURLOPT_POSTFIELDS => "content=options&options=".$json."&type=image/png&width=1000px&scale=1&constr=Chart&async=true",
		//   CURLOPT_HTTPHEADER => array(
		//     "Content-Type: application/x-www-form-urlencoded",
		//     "Cookie: __cfduid=dc6542408be4871f5d5cb815f87964ca71601279801"
		//   ),
		// ));

		// $response = curl_exec($curl);

		// echo $response;

		// curl_close($curl);

		// $curl = curl_init();

		// curl_setopt_array($curl, array(
		//   CURLOPT_URL => 'https://export.highcharts.com/'.$response,
		//   CURLOPT_RETURNTRANSFER => true,
		//   CURLOPT_ENCODING => "",
		//   CURLOPT_MAXREDIRS => 10,
		//   CURLOPT_TIMEOUT => 0,
		//   CURLOPT_FOLLOWLOCATION => true,
		//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		//   CURLOPT_CUSTOMREQUEST => "GET",
		//   CURLOPT_HTTPHEADER => array(
		//     "Content-Type: application/x-www-form-urlencoded",
		//     "Cookie: __cfduid=dc6542408be4871f5d5cb815f87964ca71601279801"
		//   ),
		// ));

		// $bytes = curl_exec($curl);

		// curl_close($curl);

		// $this->session->set_userdata("chart", 'https://export.highcharts.com/'.$response);	
		echo $bytes;
		// $bytes = file_get_contents('https://export.highcharts.com/'.$response);
		file_put_contents('uploads/downloads/chart_lsq.png', $bytes);
	}

	public function generate_chart_nsp($userID, $classID)
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'NSP');
		$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);

		$childs = array();
		foreach ($categories as $category) {
			
			$reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
			$total = 0;
			foreach ($reports as $rpt) {
				$val = 0;
				switch ($rpt->scoreVal) {
					case 'CU': $val = 1;break;
					case 'U': $val = 2;break;
					case 'SU': $val = 3;break;
					case 'NN': $val = 4;break;
					case 'SC': $val = 5;break;
					case 'C': $val = 6;break;
					case 'CC': $val = 7;break;
				}
				$total += ($val * $rpt->jmlScore);
			}
			$childs[$category->categoryNm] = $total;
		}
		$skor = $childs;

		$curl = curl_init();
		$json = '{
				  "title": {
				    "text": "",
				    "align": "left"
				  },
				  "yAxis": {
				    "title": {
				      "text": ""
				    },
				    "min": 0,
				    "max": 42
				  },
				  "xAxis": {
				    "categories": ["N1, Defeat", "N2, Collaborate", "N3, Accomodate", "N4, Withdraw", "N5, Compromise"]
				  },
				  "plotOptions": {
				    "series": {
				      "label": {
				        "connectorAllowed": false
				      }
				    },
				    "line": {
				      "dataLabels": {
				        "enabled": true,
				        "style": {
				          "textOutline": "1px contrast",
				          "fontWeight": "bold"
				        }
				      }
				    }
				  },
				  "series": [
				    {
				      "name": "",
				      "data": ['.$skor["Defeat"].','.$skor["Collaborate"].','.$skor["Accommodate"].','.$skor["Withdraw"].','.$skor["Compromise"].']
				    }
				  ],
				  "responsive": {
				    "rules": [
				      {
				        "condition": {
				          "maxWidth": 500
				        },
				        "chartOptions": {
				          "legend": {
				            "layout": "horizontal",
				            "align": "center",
				            "verticalAlign": "bottom"
				          }
				        }
				      }
				    ]
				  }
				}';
		$arr = [
		    'type' => "png",
		    'width' => 500,
		    'infile' => json_decode($json)
		];
		$data = json_encode($arr);
		$curlProcess = curl_init();
		curl_setopt( $curlProcess, CURLOPT_URL, 'https://export.highcharts.com/' );
		curl_setopt(
		    $curlProcess,
		    CURLOPT_HTTPHEADER,
		    array(
		        'Content-Type: application/json',
		        'Content-Length: ' . strlen( $data ), 'Accept: application/json'
		    )
		);
		curl_setopt( $curlProcess, CURLOPT_HEADER, 0 );
		curl_setopt( $curlProcess, CURLOPT_TIMEOUT, 30 );
		curl_setopt( $curlProcess, CURLOPT_POST, 1 );
		curl_setopt($curlProcess, CURLOPT_REFERER, "https://highcharts.com");
		curl_setopt($curlProcess, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36");
		curl_setopt( $curlProcess, CURLOPT_POSTFIELDS, $data );
		curl_setopt( $curlProcess, CURLOPT_RETURNTRANSFER, TRUE );

		$bytes = curl_exec( $curlProcess );
		curl_close( $curlProcess );

		// file_put_contents("chart.$type", $content);
		// curl_setopt_array($curl, array(
		//   CURLOPT_URL => "https://export.highcharts.com/",
		//   CURLOPT_RETURNTRANSFER => true,
		//   CURLOPT_ENCODING => "",
		//   CURLOPT_MAXREDIRS => 10,
		//   CURLOPT_TIMEOUT => 0,
		//   CURLOPT_FOLLOWLOCATION => true,
		//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		//   CURLOPT_CUSTOMREQUEST => "POST",
		//   CURLOPT_POSTFIELDS => "content=options&options=".$json."&type=image/png&width=1000px&scale=1&constr=Chart&async=true",
		//   CURLOPT_HTTPHEADER => array(
		//     "Content-Type: application/x-www-form-urlencoded",
		//     "Cookie: __cfduid=dc6542408be4871f5d5cb815f87964ca71601279801"
		//   ),
		// ));

		// $response = curl_exec($curl);

		// echo $response;

		// curl_close($curl);

		// $curl = curl_init();

		// curl_setopt_array($curl, array(
		//   CURLOPT_URL => 'https://export.highcharts.com/'.$response,
		//   CURLOPT_RETURNTRANSFER => true,
		//   CURLOPT_ENCODING => "",
		//   CURLOPT_MAXREDIRS => 10,
		//   CURLOPT_TIMEOUT => 0,
		//   CURLOPT_FOLLOWLOCATION => true,
		//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		//   CURLOPT_CUSTOMREQUEST => "GET",
		//   CURLOPT_HTTPHEADER => array(
		//     "Content-Type: application/x-www-form-urlencoded",
		//     "Cookie: __cfduid=dc6542408be4871f5d5cb815f87964ca71601279801"
		//   ),
		// ));

		// $bytes = curl_exec($curl);

		// curl_close($curl);

		// $this->session->set_userdata("chart", 'https://export.highcharts.com/'.$response);	
		echo $bytes;
		// $bytes = file_get_contents('https://export.highcharts.com/'.$response);
		file_put_contents('uploads/downloads/chart_nsp.png', $bytes);
	}

	public function check_eligible_kecerdasan()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// CFIT
		$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'CFIT');

		// GATB
		$gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
		$gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
		$gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
		$gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

		if (sizeof($responseList) < 4)
			echo "User ini belum memiliki hasil test CFIT secara lengkap!";
		else if ($gatb1 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 1!";
		else if ($gatb2 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 2!";
		else if ($gatb3 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 3!";
		else if ($gatb4 == null)
			echo "User ini belum memiliki hasil test GATB Sub-test 4!";
		else
			$this->kecerdasan($userID, $classID);
	}

	public function kecerdasan($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);
		$data['userID'] = $userID;
		$data['classID'] = $classID;


		// CFIT
		$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'CFIT');
		$category = $this->Exam_category_model->get_real_one_type_by_group($classID, 'CFIT');
		if ($category->dict_categoryID != null) {
			$dictionary = $this->Dictionary_model->get_dict_by_category($category->dict_categoryID);
			$dict_cate = $this->Dictionary_category_model->get_one_by_id($category->dict_categoryID);
		}
		// $graph = $this->Response_model->get_int_chart($classID, $userID);
		// $data['chart_data'] = $graph->chart_data;

		$cfitList = array();
		$correct = 0;
		$totalCFIT = 0;
		foreach ($responseList as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct);
			$o = (object) array("examTitle" => $r->examTitle, 
								"correct" => $correct,
								"wrong" => sizeof($ex) - $correct,
								"total" => sizeof($ex));
			array_push($cfitList, $o);
			$totalCFIT += $correct;
		}

		$obj = null;
		foreach($dictionary as $d) : 
			if ($d->overall_res == $totalCFIT) {
			  $obj = $d;
			} 
		endforeach;


		// GATB
		$gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
		$gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
		$gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
		$gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

		// GATB 1
		$correct1 = 0;
		$ex_gatb1 = $this->check_exam($gatb1->examID, $gatb1->responseID, $userID, $correct1);
		$dict_gatb1 = $this->Dictionary_model->get_dict_by_category_and_result($gatb1->dict_categoryID, $correct1);
		$rs1 = strip_tags($dict_gatb1->description1);

		// GATB 2
		$correct2 = 0;
		$ex_gatb2 = $this->check_exam($gatb2->examID, $gatb2->responseID, $userID, $correct2);
		$dict_gatb2 = $this->Dictionary_model->get_dict_by_category_and_result($gatb2->dict_categoryID, $correct2);
		$rs2 = strip_tags($dict_gatb2->description1);
		$cs2 = strip_tags($dict_gatb2->description2);

		// GATB 3
		$correct3 = 0;
		$ex_gatb3 = $this->check_exam($gatb3->examID, $gatb3->responseID, $userID, $correct3);
		$dict_gatb3 = $this->Dictionary_model->get_dict_by_category_and_result($gatb3->dict_categoryID, $correct3);
		$rs3 = strip_tags($dict_gatb3->description1);
		$cs3 = strip_tags($dict_gatb3->description2);

		// GATB 4
		$correct4 = 0;
		$ex_gatb4 = $this->check_exam($gatb4->examID, $gatb4->responseID, $userID, $correct4);
		$dict_gatb4 = $this->Dictionary_model->get_dict_by_category_and_result($gatb4->dict_categoryID, $correct4);
		$rs4 = strip_tags($dict_gatb4->description1);
		$cs4 = strip_tags($dict_gatb4->description2);


		$data['IQCFIT'] = (($obj != null) ? strip_tags($obj->description1) : "");
		$data['IQGATB'] = $cs2 + $cs3 + $cs4;


		// Konversi ke Skala 1 - 5
		$skala_CFIT = 0;
		$skala_GATB = 0;
		if ($data['IQCFIT'] >= 140)
			$skala_CFIT = 5;
		else if ($data['IQCFIT'] >= 120 && $data['IQCFIT'] <= 139)
			$skala_CFIT = 4;
		else if ($data['IQCFIT'] >= 90 && $data['IQCFIT'] <= 119)
			$skala_CFIT = 3;
		else if ($data['IQCFIT'] >= 80 && $data['IQCFIT'] <= 89)
			$skala_CFIT = 2;
		else if ($data['IQCFIT'] >= 0 && $data['IQCFIT'] <= 79)
			$skala_CFIT = 1;


		if ($data['IQGATB'] >= 140)
			$skala_GATB = 5;
		else if ($data['IQGATB'] >= 121 && $data['IQGATB'] <= 139)
			$skala_GATB = 4;
		else if ($data['IQGATB'] >= 101 && $data['IQGATB'] <= 120)
			$skala_GATB = 3;
		else if ($data['IQGATB'] >= 91 && $data['IQGATB'] <= 100)
			$skala_GATB = 2;
		else if ($data['IQGATB'] >= 0 && $data['IQGATB'] <= 90)
			$skala_GATB = 1;

		// CFIT 1
		$skala_CFIT1 = 0;
		if ($cfitList[0]->correct >= 10)
			$skala_CFIT1 = 5;
		else if ($cfitList[0]->correct >= 8 && $cfitList[0]->correct <= 9)
			$skala_CFIT1 = 4;
		else if ($cfitList[0]->correct >= 6 && $cfitList[0]->correct <= 7)
			$skala_CFIT1 = 3;
		else if ($cfitList[0]->correct >= 4 && $cfitList[0]->correct <= 5)
			$skala_CFIT1 = 2;
		else if ($cfitList[0]->correct >= 0 && $cfitList[0]->correct <= 3)
			$skala_CFIT1 = 1;

		// CFIT 2
		$skala_CFIT2 = 0;
		if ($cfitList[1]->correct >= 10)
			$skala_CFIT2 = 5;
		else if ($cfitList[1]->correct >= 8 && $cfitList[1]->correct <= 9)
			$skala_CFIT2 = 4;
		else if ($cfitList[1]->correct >= 6 && $cfitList[1]->correct <= 7)
			$skala_CFIT2 = 3;
		else if ($cfitList[1]->correct >= 4 && $cfitList[1]->correct <= 5)
			$skala_CFIT2 = 2;
		else if ($cfitList[1]->correct >= 0 && $cfitList[1]->correct <= 3)
			$skala_CFIT2 = 1;


		// CFIT 2
		$skala_CFIT3 = 0;
		if ($cfitList[2]->correct >= 10)
			$skala_CFIT3 = 5;
		else if ($cfitList[2]->correct >= 8 && $cfitList[2]->correct <= 9)
			$skala_CFIT3 = 4;
		else if ($cfitList[2]->correct >= 6 && $cfitList[2]->correct <= 7)
			$skala_CFIT3 = 3;
		else if ($cfitList[2]->correct >= 4 && $cfitList[2]->correct <= 5)
			$skala_CFIT3 = 2;
		else if ($cfitList[2]->correct >= 0 && $cfitList[2]->correct <= 3)
			$skala_CFIT3 = 1;


		// CFIT 4
		$skala_CFIT4 = 0;
		if ($cfitList[3]->correct >= 10)
			$skala_CFIT4 = 5;
		else if ($cfitList[3]->correct >= 8 && $cfitList[3]->correct <= 9)
			$skala_CFIT4 = 4;
		else if ($cfitList[3]->correct >= 6 && $cfitList[3]->correct <= 7)
			$skala_CFIT4 = 3;
		else if ($cfitList[3]->correct >= 3 && $cfitList[3]->correct <= 5)
			$skala_CFIT4 = 2;
		else if ($cfitList[3]->correct >= 0 && $cfitList[3]->correct <= 2)
			$skala_CFIT4 = 1;


		// GATB 4
		$skala_GATB1 = 0;
		if ($correct1 >= 15)
			$skala_GATB1 = 5;
		else if ($correct1 >= 12 && $correct1 <= 14)
			$skala_GATB1 = 4;
		else if ($correct1 >= 10 && $correct1 <= 11)
			$skala_GATB1 = 3;
		else if ($correct1 >= 8 && $correct1 <= 9)
			$skala_GATB1 = 2;
		else if ($correct1 >= 0 && $correct1 <= 7)
			$skala_GATB1 = 1;


		// GATB 4
		$skala_GATB4 = 0;
		if ($correct4 >= 15)
			$skala_GATB4 = 5;
		else if ($correct4 >= 12 && $correct4 <= 14)
			$skala_GATB4 = 4;
		else if ($correct4 >= 10 && $correct4 <= 11)
			$skala_GATB4 = 3;
		else if ($correct4 >= 8 && $correct4 <= 9)
			$skala_GATB4 = 2;
		else if ($correct4 >= 0 && $correct4 <= 7)
			$skala_GATB4 = 1;


		// GATB 3
		$skala_GATB3 = 0;
		if ($correct3 >= 34)
			$skala_GATB3 = 5;
		else if ($correct3 >= 28 && $correct3 <= 33)
			$skala_GATB3 = 4;
		else if ($correct3 >= 21 && $correct3 <= 27)
			$skala_GATB3 = 3;
		else if ($correct3 >= 15 && $correct3 <= 20)
			$skala_GATB3 = 2;
		else if ($correct3 >= 0 && $correct3 <= 14)
			$skala_GATB3 = 1;

		// GATB 3
		$skala_GATB2 = 0;
		if ($correct2 >= 26)
			$skala_GATB2 = 5;
		else if ($correct2 >= 21 && $correct3 <= 25)
			$skala_GATB2 = 4;
		else if ($correct2 >= 16 && $correct3 <= 20)
			$skala_GATB2 = 3;
		else if ($correct2 >= 11 && $correct3 <= 15)
			$skala_GATB2 = 2;
		else if ($correct2 >= 0 && $correct3 <= 10)
			$skala_GATB2 = 1;


		$data['kecerdasan_umum'] = ceil(($skala_CFIT + $skala_GATB) / 2);
		$data['berpikir_konseptual'] = ceil(($skala_GATB2 + $skala_CFIT2 + $skala_CFIT4) / 3);
		$data['berpikir_analisa'] = ceil(($skala_CFIT1 + $skala_CFIT3) / 2);
		$data['berpikir_sintesa'] = $skala_CFIT2;
		$data['berpikir_logis'] = $skala_CFIT4;
		$data['berpikir_kritis'] = $skala_CFIT4;
		$data['penalaran_numerik'] = ceil(($skala_GATB1 + $skala_GATB4) / 2);
		$data['daya_konsentrasi'] = $skala_GATB4;
		$data['penalaran_verbal'] = $skala_GATB3;


		$data['chart_data'] = $this->session->userdata("chart");
		//  $this->session->unset_userdata("chart");
		// $data['chart_data'] = "";


		$kecerdasan_umum_text = array("Ia memiliki potensi kecerdasan yang berada di bawah rata-rata. Potensi kecerdasan yang terbatas dapat menghambat keberhasilannya menyelesaikan tugas. Kemampuannya dalam menyelesaikan persoalan terbatas pada persoalan yang bersifat sederhana.", 
					   "Ia memiliki potensi kecerdasan yang berada sedikit di bawah rata-rata.  Secara umum, untuk tugas-tugas yang bersifat praktis, ia masih mampu memahaminya.  Namun, Ia dapat mengalami kendala ketika dihadapkan pada situasi yang membutuhkan penalaran kompleks.",
					   "Dengan taraf kecerdasan yang tergolong rata-rata, secara umum, Ia cukup mampu untuk memahami permasalahan  dan mencari solusi yang tepat.",
					   "Ia  memiliki potensi kecerdasan yang berada di atas rata-rata.  Dengan potensi kecerdasan ini, ia mampu memberikan solusi ketika dihadapkan pada permasalahan yang kompleks.",
					   "Kapasitas kecerdasannya pada taraf jauh di atas rata-rata.  Ia mampu memahami dan menyelesaikan persoalan yang kompleks dan membutuhkan kemampuan abstraksi yang tinggi.");

		$berpikir_konseptual_text = array("Ia kurang mampu mengaitkan informasi. Ia memiliki keterbatasan dalam memahami pola-pola dalam persoalan. Keterbatasan ini dapat menghambatnya untuk memahami masalah secara utuh.",
										  "Ia mampu mengidentifikasi informasi sederhana, menggunakan pemahaman atas situasi/informasi yang sejenis di masa lalu dan menggunakannya untuk memahami situasi kerja saat ini.",
										  "Ia mampu memecahkan masalah dengan menggunakan teori dan kerangka kerja yang sudah dipelajari, kemudian, merancang penjelasan yang mudah dimengerti.",
										  "Ia dapat menyederhanakan ide-ide kompleks/abstrak menjadi jelas dan dapat dimengerti. Ia mampu mengidentifikasikan pola, kejanggalan pada sistim atau proses kerja yang kompleks.",
										  "Ia mampu merumuskan beberapa informasi dan mengkaitkan dengan berbagai sumber data. Ia mampu mengembangkan konsep baru untuk mempercepat penyelesaian masalah dengan menggunakan informasi yang telah dimilikinya.");
		$berpikir_analisa_text = array("Ia  kurang mampu mengidentifikasi atau menguraikan aspek-aspek yang ada pada permasalahan yang dihadapi.",
										  "Kemampuannya dalam menganalisa persoalan masih sebatas menguraikan hubungan sebab dari permasalahan yang sederhana.",
										  "Kemampuannya dalam menganalisa persoalan masih sebatas menguraikan hubungan sebab dari permasalahan yang sederhana.",
										  "Ia mampu menguraikan aspek permasalahan yang kompleks dan melihat hubungan antar aspek.",
										  "Ia mampu mengidentifikasi aspek-aspek permasalahan dan hubungan kompleks antara aspek-aspek permasalahan tersebut.");
		$berpikir_sintesa_text = array("Ia kurang mampu menyusun informasi berdasarkan persamaan atau perbedaan yang ada untuk dapat menyelesaikan persoalan yang dihadapi.",
										  "Kemampuannya dalam menyusun atau mengkategorikan informasi atau data terbatas pada hubungan yang sederhana.",
										  "ia mampu menyusun atau mengkategorikan informasi atau data sehingga dapat menyelesaikan persoalan yang dihadapi.",
										  "Ia mampu mengintegrasikan informasi-informasi atau data-data sehingga ia mendapatkan pemahaman baru dari informasi atau data yang dimilikinya.",
										  "Ia mampu mengintegrasikan data dan informasi serta melihat hubungan abstrak dari informasi atau data yang dimiliki untuk dapat menyelesaikan persoalan yang dihadapi.");
		$berpikir_logis_text = array("Ia kurang mampu mengidentifikasi keterkaitan informasi-informasi dalam persoalan yang dihadapi.",
										  "Mampu mengidentifikasi keterkaitan informasi-informasi dalam persoalan yang dihadapi dengan logika sederhana.",
										  "Mampu mengidentifikasi keterkaitan informasi-informasi secara logis dan menguraikan berdasarkan data dan fakta yang ada.",
										  "Ia mampu merumuskan keterkaitan beberapa informasi yang kompleks dan mengambil solusi yang logis.",
										  "Ia mampu merumuskan keterkaitan beberapa informasi yang kompleks dari berbagai sumber data untuk  memahami hubungan kompleks dan mengambil solusi untuk menyelesaikan permasalahan yang dihadapi.");
		$berpikir_kritis_text = array("Ia kurang mampu melakukan evaluasi yang sistematis terhadap suatu pemikiran.",
										  "Kemampuannya dalam melakukan evaluasi sistematis terhadap suatu pemikiran terbatas pada evaluasi sederhana.",
										  "Ia cukup mampu melakukan evaluasi yang sistematis terhadap suatu pemikiran.",
										  "Ia mampu melakukan evaluasi secara sistematis terhadap suatu pemikiran yang kompleks. ",
										  "Ia mampu melakukan evaluasi secara sistematis terhadap suatu pemikiran yang kompleks dan dan memberikan suatu pemikiran yang baru.");
		$penalaran_numerik_text = array("Ia kurang mampu menyelesaikan persoalan yang berkaitan dengan angka dan perhitungan.",
										  "Kemampuannya untuk menyelesaikan persoalan yang terkait angka dan perhitungan masih sebatas perhitungan sederhana.",
										  "Ia cukup mampu menyelesaikan persoalan yang berkaitan dengan angka dan hitungan.",
										  "Ia mampu memahami dan menyelesaikan persoalan yang melibatkan angka dan perhitungan dengan baik.",
										  "Ia mampu memahami dan menyelesaikan persoalan yang melibatkan angka dan perhitungan yang kompleks dengan baik.");
		$daya_konsentrasi_text = array("Perhatian atau fokus pikirannya mudah teralihkan.",
										  "ia kurang dapat memusatkan perhatian dan fokus perhatiannya untuk dapat menyelesaikan persoalan yang dihadapi.",
										  "Ia dapat memusatkan perhatian dan fokus perhatiannya untuk dapat menyelesaikan persoalan yang dihadapi.",
										  "Ia mampu memusatkan perhatian dan pikirannya pada persoalan yang dihadapi serta tidak mudah teralihkan.",
										  "Ia mampu memusatkan perhatiannya dan fokus pikiran pada persoalan yang dihadapi dalam rentang waktu lama dan tidak mudah teralihkan.");
		$penalaran_verbal_text = array("Perbendaharaan kosa-katanya terbatas. Dengan kemampuan verbal yang terbatas menghambatnya untuk mengemukakan ide-ide / pemikiran.",
										  "Kemampuan verbalnya masih memerlukan peningkatan. Ia dapat terhambat untuk menangkap inti pernyataan dan mengemukakan pemikiran atau ide-idenya.",
										  "Ia memiliki kemampuan penalaran verbal yang cukup memadai.  Ia dapat menangkap inti suatu pernyataan dan mengemukakan ide-ide dan pemikiran dengan cukup baik.",
										  "Ia memiliki kemampuan penalaran verbal yang cukup memadai.  Ia dapat menangkap inti suatu pernyataan dan mengemukakan ide-ide dan pemikiran dengan cukup baik.",
										  "Dengan penalaran verbal yang baik, ia mampu memahami dan mengemukakan pemikiran yang kompleks  dengan baik.");
		
		$data['kecerdasan_umum_text'] = $kecerdasan_umum_text[$data['kecerdasan_umum'] - 1];
		$data['berpikir_konseptual_text'] = $berpikir_konseptual_text[$data['berpikir_konseptual'] - 1];
		$data['berpikir_analisa_text'] = $berpikir_analisa_text[$data['berpikir_analisa'] - 1];
		$data['berpikir_sintesa_text'] = $berpikir_sintesa_text[$data['berpikir_sintesa'] - 1];
		$data['berpikir_logis_text'] = $berpikir_logis_text[$data['berpikir_logis'] - 1];
		$data['berpikir_kritis_text'] = $berpikir_kritis_text[$data['berpikir_kritis'] - 1];
		$data['penalaran_numerik_text'] = $penalaran_numerik_text[$data['penalaran_numerik'] - 1];
		$data['daya_konsentrasi_text'] = $daya_konsentrasi_text[$data['daya_konsentrasi'] - 1];
		$data['penalaran_verbal_text'] = $penalaran_verbal_text[$data['penalaran_verbal'] - 1];
		
		// $this->load->view("Report_Kecerdasan_View", $data);
		$html = $this->load->view("Report_Kecerdasan_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/Kecerdasan_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "kecerdasan");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "kecerdasan",
							 "reportPath" => 'uploads/downloads/Kecerdasan_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);

		echo 0;
	}

	// public function save_graph()
	// {
	// 	$this->load->model("Response_model");

	// 	// Get Parameter
	// 	$classID = $this->input->get("classID");
	// 	$userID = $this->input->get("userID");
	// 	$data = $this->input->get("data");

	// 	$this->Response_model->clear_int_chart($classID, $userID);
	// 	$dataInt = array("classID" => $classID,
	// 					 "userID" => $userID,
	// 					 "chart_data" => $data,
	// 					 "last_update" => date('Y-m-d H:i'));
	// 	$this->Response_model->add_int_chart($dataInt);
	// }

	public function check_eligible_mbti()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// PAPIKOSTICK
		$mbti = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'MBTI');

		if ($mbti == null)
			echo "User ini belum memiliki hasil test MBTI!";
		else
			$this->mbti($userID, $classID);
	}

	public function mbti($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// MBTI
		$mbti = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'MBTI');

		$reports = $this->Response_model->get_report($mbti->responseID);
		$details = array();
		foreach ($reports as $value) {
			$details[$value->scoreVal] = $value->jmlScore;
		}
		$details['E'] = !isset($details['E']) ? 0 : $details['E'];
		$details['I'] = !isset($details['I']) ? 0 : $details['I'];
		$details['N'] = !isset($details['N']) ? 0 : $details['N'];
		$details['S'] = !isset($details['S']) ? 0 : $details['S'];
		$details['T'] = !isset($details['T']) ? 0 : $details['T'];
		$details['F'] = !isset($details['F']) ? 0 : $details['F'];
		$details['P'] = !isset($details['P']) ? 0 : $details['P'];
		$details['J'] = !isset($details['J']) ? 0 : $details['J'];

		$data['report'] = $details;

		$traits = "";
		$traits .= (($details['E'] >= $details['I']) ? "E" : "I");
		$traits .= (($details['N'] >= $details['S']) ? "N" : "S");
		$traits .= (($details['T'] >= $details['F']) ? "T" : "F");
		$traits .= (($details['P'] >= $details['J']) ? "P" : "J");

		$data["mbti"] = $this->Dictionary_model->get_mbti_by_code($traits);

		$html = $this->load->view("Report_Mbti_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/MBTI_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "mbti");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "mbti",
							 "reportPath" => 'uploads/downloads/MBTI_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);

		echo 0;
	}

	public function check_eligible_tls() {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// TLS
		$tls = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TLS');
		if ($tls == null)
			echo "User ini belum memiliki hasil test TLS!";
		else 
			$this->tls($userID, $classID);
	}

	public function tls($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// TLS
		$tls = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TLS');
		$categories = $this->Question_category_model->get_type_by_exam($tls->examID);

		$childs = array();
		foreach ($categories as $category) {
			
			$reports = $this->Response_model->get_report_category($tls->responseID, $category->categoryID);
			$total = 0;
			foreach ($reports as $rpt) {
				$val = 0;
				switch ($rpt->scoreVal) {
					case 'VS': $val = 1;break;
					case 'S': $val = 2;break;
					case 'M': $val = 3;break;
					case 'G': $val = 4;break;
					case 'VG': $val = 5;break;
				}
				$total += ($val * $rpt->jmlScore);
			}
			$childs[$category->categoryNm] = $total;
		}
		$data["skor"] = $childs;

		$communication = "";
		$thinking_skills = "";
		$administration = "";
		$influence_skills = "";
		$interpersonal_skills = "";
		$change_management = "";

		if ($childs["Communication"] <= 6)
			$communication = "Kurang Sekali";
		else if ($childs["Communication"] >= 7 && $childs["Communication"] <= 10)
			$communication = "Kurang";
		else if ($childs["Communication"] >= 11 && $childs["Communication"] <= 16)
			$communication = "Cukup";
		else if ($childs["Communication"] >= 17 && $childs["Communication"] <= 23)
			$communication = "Baik";
		else if ($childs["Communication"] >= 24)
			$communication = "Baik Sekali";

		if ($childs["Thinking Skills"] <= 7)
			$thinking_skills = "Kurang Sekali";
		else if ($childs["Thinking Skills"] >= 8 && $childs["Thinking Skills"] <= 13)
			$thinking_skills = "Kurang";
		else if ($childs["Thinking Skills"] >= 14 && $childs["Thinking Skills"] <= 19)
			$thinking_skills = "Cukup";
		else if ($childs["Thinking Skills"] >= 20 && $childs["Thinking Skills"] <= 25)
			$thinking_skills = "Baik";
		else if ($childs["Thinking Skills"] >= 26)
			$thinking_skills = "Baik Sekali";


		if ($childs["Administration"] <= 8)
			$administration = "Kurang Sekali";
		else if ($childs["Administration"] >= 9 && $childs["Administration"] <= 14)
			$administration = "Kurang";
		else if ($childs["Administration"] >= 15 && $childs["Administration"] <= 20)
			$administration = "Cukup";
		else if ($childs["Administration"] >= 21 && $childs["Administration"] <= 26)
			$administration = "Baik";
		else if ($childs["Administration"] >= 27)
			$administration = "Baik Sekali";


		if ($childs["Influence Skills"] <= 9)
			$influence_skills = "Kurang Sekali";
		else if ($childs["Influence Skills"] >= 10 && $childs["Influence Skills"] <= 15)
			$influence_skills = "Kurang";
		else if ($childs["Influence Skills"] >= 16 && $childs["Influence Skills"] <= 21)
			$influence_skills = "Cukup";
		else if ($childs["Influence Skills"] >= 22 && $childs["Influence Skills"] <= 27)
			$influence_skills = "Baik";
		else if ($childs["Influence Skills"] >= 28)
			$influence_skills = "Baik Sekali";


		if ($childs["Interpersonal Skills"] <= 10)
			$interpersonal_skills = "Kurang Sekali";
		else if ($childs["Interpersonal Skills"] >= 11 && $childs["Interpersonal Skills"] <= 16)
			$interpersonal_skills = "Kurang";
		else if ($childs["Interpersonal Skills"] >= 17 && $childs["Interpersonal Skills"] <= 22)
			$interpersonal_skills = "Cukup";
		else if ($childs["Interpersonal Skills"] >= 23 && $childs["Interpersonal Skills"] <= 28)
			$interpersonal_skills = "Baik";
		else if ($childs["Interpersonal Skills"] >= 29)
			$interpersonal_skills = "Baik Sekali";

		if ($childs["Change Management"] <= 11)
			$change_management = "Kurang Sekali";
		else if ($childs["Change Management"] >= 12 && $childs["Change Management"] <= 17)
			$change_management = "Kurang";
		else if ($childs["Change Management"] >= 18 && $childs["Change Management"] <= 23)
			$change_management = "Cukup";
		else if ($childs["Change Management"] >= 24 && $childs["Change Management"] <= 29)
			$change_management = "Baik";
		else if ($childs["Change Management"] >= 30)
			$change_management = "Baik Sekali";

		$data['communication'] = $communication;
		$data['thinking_skills'] = $thinking_skills;
		$data['administration'] = $administration;
		$data['influence_skills'] = $influence_skills;
		$data['interpersonal_skills'] = $interpersonal_skills;
		$data['change_management'] = $change_management;

		$data['desc_communication'] = $this->Dictionary_model->get_tls_by_code_and_level("Communication", $communication);
		$data['desc_thinking_skills'] = $this->Dictionary_model->get_tls_by_code_and_level("Thinking Skills", $thinking_skills);
		$data['desc_administration'] = $this->Dictionary_model->get_tls_by_code_and_level("Administration", $administration);
		$data['desc_influence_skills'] = $this->Dictionary_model->get_tls_by_code_and_level("Influence Skills", $influence_skills);
		$data['desc_interpersonal_skills'] = $this->Dictionary_model->get_tls_by_code_and_level("Interpersonal Skills", $interpersonal_skills);
		$data['desc_change_management'] = $this->Dictionary_model->get_tls_by_code_and_level("Change Management", $change_management);


		$html = $this->load->view("Report_Tls_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/TLS_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "tls");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "tls",
							 "reportPath" => 'uploads/downloads/TLS_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);

		echo 0;
	}

	public function check_eligible_lsq()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// PAPIKOSTICK
		$lsq = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LSQ');

		if ($lsq == null)
			echo "User ini belum memiliki hasil test LSQ!";
		else
			$this->lsq($userID, $classID);
	}

	public function lsq($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// PAPIKOSTICK
		$lsq = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LSQ');

		$reports = $this->Response_model->get_report($lsq->responseID);
		$details = array();
		foreach ($reports as $value) {
			$details[$value->scoreVal] = $value->jmlScore;
		}
		
		$details['ACTIVIST'] = !isset($details['ACTIVIST']) ? 0 : $details['ACTIVIST'];
		$details['REFLECTOR'] = !isset($details['REFLECTOR']) ? 0 : $details['REFLECTOR'];
		$details['THEORIST'] = !isset($details['THEORIST']) ? 0 : $details['THEORIST'];
		$details['PRAGMATIST'] = !isset($details['PRAGMATIST']) ? 0 : $details['PRAGMATIST'];
		$data['report'] = $details;

		// PEMETAAN
		$ranks = array();
		$sangat_kuat = array();
		$kuat = array();
		$sedang = array();
		$lemah = array();
		$sangat_lemah = array();
		if ($details['ACTIVIST'] >= 13) {
			$ACTIVIST = "Sangat Kuat";
			$ranks["ACTIVIST"] = 1;
			array_push($sangat_kuat, "Activist");
		} else if ($details['ACTIVIST'] >= 9 && $details['ACTIVIST'] <= 12) {
			$ACTIVIST = "Kuat";
			$ranks["ACTIVIST"] = 2;
			array_push($kuat, "Activist");
		}
		else if ($details['ACTIVIST'] >= 6 && $details['ACTIVIST'] <= 8) {
			$ACTIVIST = "Sedang";
			$ranks["ACTIVIST"] = 3;
			array_push($sedang, "Activist");
		}
		else if ($details['ACTIVIST'] >= 4 && $details['ACTIVIST'] <= 5) {
			$ACTIVIST = "Lemah";
			$ranks["ACTIVIST"] = 4;
			array_push($lemah, "Activist");
		}
		else if ($details['ACTIVIST'] >= 0 && $details['ACTIVIST'] <= 3) {
			$ACTIVIST = "Sangat Lemah";
			$ranks["ACTIVIST"] = 5;
			array_push($sangat_lemah, "Activist");
		}


		if ($details['REFLECTOR'] >= 18) {
			$REFLECTOR = "Sangat Kuat";
			$ranks["REFLECTOR"] = 1;
			array_push($sangat_kuat, "Reflector");
		}
		else if ($details['REFLECTOR'] >= 16 && $details['REFLECTOR'] <= 17) {
			$REFLECTOR = "Kuat";
			$ranks["REFLECTOR"] = 2;
			array_push($kuat, "Reflector");
		}
		else if ($details['REFLECTOR'] >= 12 && $details['REFLECTOR'] <= 15) {
			$REFLECTOR = "Sedang";
			$ranks["REFLECTOR"] = 3;
			array_push($sedang, "Reflector");
		}
		else if ($details['REFLECTOR'] >= 9 && $details['REFLECTOR'] <= 11) {
			$REFLECTOR = "Lemah";
			$ranks["REFLECTOR"] = 4;
			array_push($lemah, "Reflector");
		}
		else if ($details['REFLECTOR'] >= 0 && $details['REFLECTOR'] <= 8) {
			$REFLECTOR = "Sangat Lemah";
			$ranks["REFLECTOR"] = 5;
			array_push($sangat_lemah, "Reflector");
		}


		if ($details['THEORIST'] >= 17) {
			$THEORIST = "Sangat Kuat";
			$ranks["THEORIST"] = 1;
			array_push($sangat_kuat, "Theorist");
		}
		else if ($details['THEORIST'] >= 15 && $details['THEORIST'] <= 16) {
			$THEORIST = "Kuat";
			$ranks["THEORIST"] = 2;
			array_push($kuat, "Theorist");
		}
		else if ($details['THEORIST'] >= 12 && $details['THEORIST'] <= 14) {
			$THEORIST = "Sedang";
			$ranks["THEORIST"] = 3;
			array_push($sedang, "Theorist");
		}
		else if ($details['THEORIST'] >= 10 && $details['THEORIST'] <= 11) {
			$THEORIST = "Lemah";
			$ranks["THEORIST"] = 4;
			array_push($lemah, "Theorist");
		}
		else if ($details['THEORIST'] >= 0 && $details['THEORIST'] <= 9) {
			$THEORIST = "Sangat Lemah";
			$ranks["THEORIST"] = 5;
			array_push($sangat_lemah, "Theorist");
		}


		if ($details['PRAGMATIST'] >= 16) {
			$PRAGMATIST = "Sangat Kuat";
			$ranks["PRAGMATIST"] = 1;
			array_push($sangat_kuat, "Pragmatist");
		}
		else if ($details['PRAGMATIST'] >= 15 && $details['PRAGMATIST'] <= 15){
			$PRAGMATIST = "Kuat";
			$ranks["PRAGMATIST"] = 2;
			array_push($kuat, "Pragmatist");
		}
		else if ($details['PRAGMATIST'] >= 12 && $details['PRAGMATIST'] <= 14) {
			$PRAGMATIST = "Sedang";
			$ranks["PRAGMATIST"] = 3;
			array_push($sedang, "Pragmatist");
		}
		else if ($details['PRAGMATIST'] >= 9 && $details['PRAGMATIST'] <= 11) {
			$PRAGMATIST = "Lemah";
			$ranks["PRAGMATIST"] = 4;
			array_push($lemah, "Pragmatist");
		}
		else if ($details['PRAGMATIST'] >= 0 && $details['PRAGMATIST'] <= 8) {
			$PRAGMATIST = "Sangat Lemah";
			$ranks["PRAGMATIST"] = 5;
			array_push($sangat_lemah, "Pragmatist");
		}

		$data['sangat_kuat'] = $sangat_kuat;
		$data['kuat'] = $kuat;
		$data['sedang'] = $sedang;
		$data['lemah'] = $lemah;
		$data['sangat_lemah'] = $sangat_lemah;


		$data['activist'] = $ACTIVIST;
		$data['reflector'] = $REFLECTOR;
		$data['theorist'] = $THEORIST;
		$data['pragmatist'] = $PRAGMATIST;

		if (sizeof($sangat_kuat) + sizeof($kuat) > 0) {
			$min = 9999;
			$first = "";
			$second = "";
			foreach ($ranks as $key => $value) {
				if ($value < $min) {
					$min = $value;
					$first = $key;
				}
			}
			$ranks[$first] = 9999;
			$data['first'] = $first;
			$data['firstTrait'] = $this->Dictionary_model->get_lsq_by_code($first);
		}
		if (sizeof($sangat_kuat) + sizeof($kuat) > 1) {
			$min = 9999;
			foreach ($ranks as $key => $value) {
				if ($value < $min) {
					$min = $value;
					$second = $key;
				}
			}
			$ranks[$second] = 9999;
			$data['second'] = $second;
			$data['secondTrait'] = $this->Dictionary_model->get_lsq_by_code($second);
		}
		if (sizeof($sangat_kuat) + sizeof($kuat) > 2) {
			$min = 9999;
			foreach ($ranks as $key => $value) {
				if ($value < $min) {
					$min = $value;
					$third = $key;
				}
			}
			$ranks[$third] = 9999;
			$data['third'] = $third;
			$data['thirdTrait'] = $this->Dictionary_model->get_lsq_by_code($second);
		}
		if (sizeof($sangat_kuat) + sizeof($kuat) > 3) {
			$min = 9999;
			foreach ($ranks as $key => $value) {
				if ($value < $min) {
					$min = $value;
					$fourth = $key;
				}
			}
			$ranks[$fourth] = 9999;
			$data['fourth'] = $fourth;
			$data['fourthTrait'] = $this->Dictionary_model->get_lsq_by_code($second);
		}


		$html = $this->load->view("Report_Lsq_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/LSQ_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "lsq");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "lsq",
							 "reportPath" => 'uploads/downloads/LSQ_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);

		echo 0;
	}

	public function check_eligible_papikostick()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// PAPIKOSTICK
		$papikostick = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'PAPIKOSTICK');

		if ($papikostick == null)
			echo "User ini belum memiliki hasil test PAPIKOSTICK!";
		else
			$this->papikostick($userID, $classID);
	}

	public function papikostick($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		// $this->load->library('pdf');

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// PAPIKOSTICK
		$papikostick = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'PAPIKOSTICK');

		$reports = $this->Response_model->get_report($papikostick->responseID);
		$details = array();
		foreach ($reports as $value) {
			$details[$value->scoreVal] = $value->jmlScore;
		}
		$data['report'] = $details;

		$html = $this->load->view("Report_Papikostick_View2", $data, true);
		// Print PDF
	    // $this->pdf->setPaper('A4', 'portrait');
	    // $this->pdf->filename = "laporan-papikostick.pdf";
	    // $this->pdf->load_view('Report_Papikostick_View', $data);


	    $mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/PAPIKOSTICK_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "papikostick");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "papikostick",
							 "reportPath" => 'uploads/downloads/PAPIKOSTICK_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);

		echo 0;
	}

	public function check_eligible_nsp()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'NSP');

		if ($nsp == null)
			echo "User ini belum memiliki hasil test NSP!";
		else
			$this->nsp($userID, $classID);
	}

	public function nsp($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'NSP');
		$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);

		$childs = array();
		foreach ($categories as $category) {
			
			$reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
			$total = 0;
			foreach ($reports as $rpt) {
				$val = 0;
				switch ($rpt->scoreVal) {
					case 'CU': $val = 1;break;
					case 'U': $val = 2;break;
					case 'SU': $val = 3;break;
					case 'NN': $val = 4;break;
					case 'SC': $val = 5;break;
					case 'C': $val = 6;break;
					case 'CC': $val = 7;break;
				}
				$total += ($val * $rpt->jmlScore);
			}
			$childs[$category->categoryNm] = $total;
		}
		$data["skor"] = $childs;
		$defeat = "";
		$accomodate = "";
		$collaborate = "";
		$withdraw = "";
		$compromise = "";
		// if ($childs["Defeat"] <= 11)
		// 	$defeat = "Very Low";
		// else if ($childs["Defeat"] >= 12 && $childs["Defeat"] <= 17)
		// 	$defeat = "Low";
		// else if ($childs["Defeat"] >= 18 && $childs["Defeat"] <= 23)
		// 	$defeat = "Average";
		// else if ($childs["Defeat"] >= 24 && $childs["Defeat"] <= 30)
		// 	$defeat = "High";
		// else if ($childs["Defeat"] >= 31)
		// 	$defeat = "Very High";

		// if ($childs["Collaborate"] <= 27)
		// 	$collaborate = "Very Low";
		// else if ($childs["Collaborate"] >= 28 && $childs["Collaborate"] <= 31)
		// 	$collaborate = "Low";
		// else if ($childs["Collaborate"] >= 32 && $childs["Collaborate"] <= 37)
		// 	$collaborate = "Average";
		// else if ($childs["Collaborate"] >= 38 && $childs["Collaborate"] <= 41)
		// 	$collaborate = "High";
		// else if ($childs["Collaborate"] >= 42)
		// 	$collaborate = "Very High";


		// if ($childs["Accommodate"] <= 22)
		// 	$accomodate = "Very Low";
		// else if ($childs["Accommodate"] >= 23 && $childs["Accommodate"] <= 28)
		// 	$accomodate = "Low";
		// else if ($childs["Accommodate"] >= 29 && $childs["Accommodate"] <= 33)
		// 	$accomodate = "Average";
		// else if ($childs["Accommodate"] >= 34 && $childs["Accommodate"] <= 38)
		// 	$accomodate = "High";
		// else if ($childs["Accommodate"] >= 39)
		// 	$accomodate = "Very High";


		// if ($childs["Withdraw"] <= 13)
		// 	$withdraw = "Very Low";
		// else if ($childs["Withdraw"] >= 14 && $childs["Withdraw"] <= 19)
		// 	$withdraw = "Low";
		// else if ($childs["Withdraw"] >= 20 && $childs["Withdraw"] <= 25)
		// 	$withdraw = "Average";
		// else if ($childs["Withdraw"] >= 26 && $childs["Withdraw"] <= 30)
		// 	$withdraw = "High";
		// else if ($childs["Withdraw"] >= 31)
		// 	$withdraw = "Very High";


		// if ($childs["Compromise"] <= 19)
		// 	$compromise = "Very Low";
		// else if ($childs["Compromise"] >= 20 && $childs["Compromise"] <= 25)
		// 	$compromise = "Low";
		// else if ($childs["Compromise"] >= 26 && $childs["Compromise"] <= 30)
		// 	$compromise = "Average";
		// else if ($childs["Compromise"] >= 31 && $childs["Compromise"] <= 36)
		// 	$compromise = "High";
		// else if ($childs["Compromise"] >= 37)
		// 	$compromise = "Very High";

		if ($childs["Defeat"] <= 16)
			$defeat = "Low";
		else if ($childs["Defeat"] >= 17 && $childs["Defeat"] <= 29)
			$defeat = "Average";
		else if ($childs["Defeat"] >= 30)
			$defeat = "High";

		if ($childs["Collaborate"] <= 20)
			$collaborate = "Low";
		else if ($childs["Collaborate"] >= 21 && $childs["Collaborate"] <= 32)
			$collaborate = "Average";
		else if ($childs["Collaborate"] >= 33)
			$collaborate = "High";


		if ($childs["Accommodate"] <= 20)
			$accomodate = "Low";
		else if ($childs["Accommodate"] >= 21 && $childs["Accommodate"] <= 31)
			$accomodate = "Average";
		else if ($childs["Accommodate"] >= 32)
			$accomodate = "High";


		if ($childs["Withdraw"] <= 18)
			$withdraw = "Low";
		else if ($childs["Withdraw"] >= 19 && $childs["Withdraw"] <= 30)
			$withdraw = "Average";
		else if ($childs["Withdraw"] >= 31)
			$withdraw = "High";


		if ($childs["Compromise"] <= 20)
			$compromise = "Low";
		else if ($childs["Compromise"] >= 21 && $childs["Compromise"] <= 31)
			$compromise = "Average";
		else if ($childs["Compromise"] >= 32)
			$compromise = "High";

		$data['defeat'] = $defeat;
		$data['collaborate'] = $collaborate;
		$data['accomodate'] = $accomodate;
		$data['withdraw'] = $withdraw;
		$data['compromise'] = $compromise;

		// $this->load->view("Report_Nsp_View", $data);
		$html = $this->load->view("Report_Nsp_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/NSP_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "nsp");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "nsp",
							 "reportPath" => 'uploads/downloads/NSP_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);

		echo 0;
	}

	public function check_eligible_ltl()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LTL');

		if ($nsp == null)
			echo "User ini belum memiliki hasil test LTL!";
		else
			$this->ltl($userID, $classID);
	}

	public function ltl($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// LTL
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LTL');
		$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);

		$childs = array();
		foreach ($categories as $category) {
			
			$reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
			$total = 0;
			foreach ($reports as $rpt) {
				$val = 0;
				switch ($rpt->scoreVal) {
					case 'AN': $val = 1;break;
					case 'OC': $val = 2;break;
					case 'ST': $val = 3;break;
					case 'MT': $val = 4;break;
					case 'AA': $val = 5;break;
				}
				$total += ($val * $rpt->jmlScore);
			}
			$childs[$category->categoryNm] = $total;
		}
		$data["skor"] = $childs;
		// $staying_focused = "";
		// $capturing_message = "";
		// $helping_speakers = "";
		// if ($childs["Staying Focused"] >= 35)
		// 	$staying_focused = "High";
		// else
		// 	$staying_focused = "Low";

		// if ($childs["Capturing the Message"] >= 35)
		// 	$capturing_message = "High";
		// else
		// 	$capturing_message = "Low";


		// if ($childs["Helping the Speakers"] >= 35)
		// 	$helping_speakers = "High";
		// else
		// 	$helping_speakers = "Low";


		$data['nilai_stayingfocused'] = $childs["Staying Focused"];
		$data['nilai_capturingthemessage'] = $childs["Capturing the Message"];
		$data['nilai_helpingthespeakers'] = $childs["Helping the Speakers"];

		$this->form_learning_to_listen2('LTL_Form',$data);

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "ltl");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "ltl",
							 "reportPath" => 'uploads/downloads/LTL_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);
	}

	public function check_eligible_taa()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TAA');

		if ($nsp == null)
			echo "User ini belum memiliki hasil test Team Accountability!";
		else
			$this->taa($userID, $classID);
	}

	public function taa($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// LTL
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TAA');
		$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);

		$childs = array();
		foreach ($categories as $category) {
			
			$reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
			$total = 0;
			foreach ($reports as $rpt) {
				$val = 0;
				switch ($rpt->scoreVal) {
					case 'AU': $val = 1;break;
					case 'MU': $val = 2;break;
					case 'ST': $val = 3;break;
					case 'MT': $val = 4;break;
					case 'AT': $val = 5;break;
				}
				$total += ($val * $rpt->jmlScore);
			}
			$childs[$category->categoryNm] = $total;
		}
		$data["skor"] = $childs;
		// $staying_focused = "";
		// $capturing_message = "";
		// $helping_speakers = "";
		// if ($childs["Staying Focused"] >= 35)
		// 	$staying_focused = "High";
		// else
		// 	$staying_focused = "Low";

		// if ($childs["Capturing the Message"] >= 35)
		// 	$capturing_message = "High";
		// else
		// 	$capturing_message = "Low";


		// if ($childs["Helping the Speakers"] >= 35)
		// 	$helping_speakers = "High";
		// else
		// 	$helping_speakers = "Low";


		$data['nilai_personalresponsibility'] = $childs["Personal Responsibility"];
		$data['nilai_accountabilitytotheteam'] = $childs["Accountability to the Team"];
		$data['nilai_accountabilitytotheorganization'] = $childs["Accountability to the Organization"];
		$data['nilai_accountabilitytocustomers'] = $childs["Accountability to Customer"];

		$this->form_team_accountability2('TAA_Form',$data);

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "taa");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "taa",
							 "reportPath" => 'uploads/downloads/TAA_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);
	}

	public function check_eligible_kepribadian()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Kepribadian');

		if ($nsp == null)
			echo "User ini belum memiliki hasil test Kepribadian Sub!";
		else
			$this->kepribadian($userID, $classID);
	}

	public function kepribadian($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");

		// // Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// TPA
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TPA');
		$reports = $this->Response_model->get_report_category3($tpa->responseID);
		$totalTPA = 0;
		foreach ($reports as $rpt) {
			$val = $rpt->jmlInt;
			$totalTPA += $val;
		}
		$data["tpa"] = $tpa;
		$data["totalTPA"] = $totalTPA;


		// Kepribadian
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Kepribadian');
		$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);
		// print_r($categories);
		$childs = array();
		foreach ($categories as $category) {
			
			$reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
			$total = 0;
			foreach ($reports as $rpt) {
				$val = $rpt->jmlInt;
				$total += $val;
			}
			$childs[$category->categoryNm] = $total;
		}
		$data["skor"] = $childs;

		// print_r($childs);
		// $staying_focused = "";
		// $capturing_message = "";
		// $helping_speakers = "";
		$result = array();
		$honesty = 0;
		$cons = 0;
		foreach ($childs as $key => $score) {

		    if ($score > 39) {
		        $result[$key] = "Baik";
		        if ($key == "Ketulusan (Sincerity)" || $key == "Keadilan (Fairness)" || $key == "Greed Avoidance" || $key == "Modesty") {
		        	$honesty += 3;
		        } else {
		        	$cons += 3;
		        }
		    } else if ($score > 29) {
		        $result[$key] = "Cukup";
		        if ($key == "Ketulusan (Sincerity)" || $key == "Keadilan (Fairness)" || $key == "Greed Avoidance" || $key == "Modesty") {
		        	$honesty += 2;
		        } else {
		        	$cons += 2;
		        }
		    } else {
		        $result[$key] = "Kurang";
		        if ($key == "Ketulusan (Sincerity)" || $key == "Keadilan (Fairness)" || $key == "Greed Avoidance" || $key == "Modesty") {
		        	$honesty += 1;
		        } else {
		        	$cons += 1;
		        }
		    }
		}
		$data["result"] = $result;
		$data["Dictionary_model"] = $this->Dictionary_model;
		// print_r($data["result"]);

		$data["honesty"] = $honesty;
		$data["cons"] = $cons;


		// $data['nilai_personalresponsibility'] = $childs["Personal Responsibility"];
		// $data['nilai_accountabilitytotheteam'] = $childs["Accountability to the Team"];
		// $data['nilai_accountabilitytotheorganization'] = $childs["Accountability to the Organization"];
		// $data['nilai_accountabilitytocustomers'] = $childs["Accountability to Customer"];

		$html = $this->load->view('Report_Kepribadian_view2',$data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/Kepribadian_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "kepribadian");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "taa",
							 "reportPath" => 'uploads/downloads/Kepribadian_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);
	}

	public function check_eligible_potensi()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// NSP
		$nsp = $this->Response_model->get_latest_group_response_by_type_latest_in($userID, $classID, "'Interpersonal','Self Awareness','Critical Thinking','GATB1','GATB2','GATB3','GATB4','Problem Solving','EQ','Learning Agility','Grit'");

		if ($nsp == null)
			echo "User ini belum memiliki hasil test Potensi!";
		else
			$this->potensi($userID, $classID);
	}

	public function potensi($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");

		// // Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// Learning Agility
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Learning Agility');
		$reports = $this->Response_model->get_report_category4($tpa->responseID);
		$totalTPA = 0;
		$dataRpt = array();
		foreach ($reports as $key => $rpt) {
			$dataRpt[$key] = $rpt;
			
			$finalLA = 0;
			// echo $key." ".$dataRpt[$key];
			$konversi = 0;
			// if ($totalTPA >= 42) {
			if ($rpt > 49) {
				$konversi = 5;
			// } else if ($totalTPA >= 33) {
			} else if ($rpt > 45) {
				$konversi = 4;
			// } else if ($totalTPA >= 19) {
			} else if ($rpt > 14) {
				$konversi = 3;
			// } else if ($totalTPA >= 9) {
			} else if ($rpt > 5) {
				$konversi = 2;
			} else {
				$konversi = 1;
			}
			$totalTPA += $konversi;
		}
		// $totalTPA = ceil($totalTPA / 5);
		$data["agility"] = $tpa;
		$finalLA = 0;
		// if ($totalTPA == 5) {
		// 	$finalLA = 5;
		// 	$uraianLA = "Peserta menunjukkan kapasitas belajar yang sangat cepat, sangat fleksibel terhadap perubahan, konsisten memanfaatkan pengalaman sebagai sumber solusi baru, serta proaktif mencari dan menggunakan umpan balik. Tingkat kesadaran diri belajar juga tinggi, sehingga peserta berpotensi kuat untuk ditempatkan pada peran-peran strategis, proyek perubahan, atau penugasan yang menuntut percepatan pengembangan kompetensi.";
		// } else 
		if ($totalTPA > 12) {
			$finalLA = 4;
			$uraianLA = "Peserta menunjukkan kapasitas belajar yang sangat cepat, sangat fleksibel terhadap perubahan, konsisten memanfaatkan pengalaman sebagai sumber solusi baru, serta proaktif mencari dan menggunakan umpan balik. Tingkat kesadaran diri belajar juga tinggi, sehingga peserta berpotensi kuat untuk ditempatkan pada peran-peran strategis, proyek perubahan, atau penugasan yang menuntut percepatan pengembangan kompetensi.";
		// } else if ($totalTPA == 3) {
		} else if ($totalTPA > 11) {
			$finalLA = 3;
			$uraianLA = "Peserta umumnya mampu belajar dan menyesuaikan diri pada tingkat tuntutan yang sedang, serta sesekali menggunakan pengalaman dan umpan balik secara efektif. Namun, pada konteks yang lebih kompleks atau berubah cepat, kemampuan belajar dan adaptasi ini belum selalu muncul secara kuat dan konsisten. Dengan intervensi pengembangan yang tepat, potensi untuk naik ke level yang lebih tinggi masih terbuka lebar.";
		// } else if ($totalTPA == 2) {
		} else { 
			$finalLA = 2;
			$uraianLA = "Peserta relatif cepat mempelajari hal baru, cukup fleksibel dalam menghadapi perubahan, serta mampu mentransfer pembelajaran dari pengalaman sebelumnya ke situasi baru. Peserta juga cenderung terbuka terhadap umpan balik dan memiliki kesadaran diri yang mendukung proses pengembangan diri. Pola ini sudah memadai untuk peran yang menuntut adaptasi dan inovasi berkelanjutan.";
		} 
		// else {
		// 	$finalLA = 1;
		// 	$uraianLA = "Peserta masih mengalami kesulitan untuk mempelajari hal baru dengan cepat, beradaptasi terhadap perubahan, serta memanfaatkan pengalaman dan umpan balik sebagai sumber pembelajaran. Pola ini berisiko menghambat kinerja pada peran yang dinamis dan menuntut pembaruan kompetensi secara berkelanjutan. Diperlukan pendampingan intensif dan program pengembangan yang terstruktur.";
		// }
		$data["finalLA"] = $finalLA;
		$data["uraianLA"] = $uraianLA;


		// Grit
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Grit');
		$reports = $this->Response_model->get_report_category4($tpa->responseID);
		$totalTPA = 0;
		$dataRpt = array();
		foreach ($reports as $key => $rpt) {
			$dataRpt[$key] = $rpt;

			// echo "Int : ".$rpt;
			
			$finalLA = 0;
			$konversi = 0;
			// if ($totalTPA >= 35) {
			if ($rpt > 39) {
				$konversi = 5;
			// } else if ($totalTPA >= 27) {
			} else if ($rpt  > 35) {
				$konversi = 4;
			// } else if ($totalTPA >= 15) {
			} else if ($rpt  > 9) {
				$konversi = 3;
			// } else if ($totalTPA >= 7) {
			} else if ($rpt  > 3) {
				$konversi = 2;
			} else {
				$konversi = 1;
			}
			$totalTPA += $konversi;
		}
		// $totalTPA = ceil($totalTPA / 5);
		$data["grit"] = $tpa;
		$finalLA = 0;

		// if ($totalTPA == 5) {
		// 	$finalLA = 5;
		// 	$uraianLA = "Grit peserta berada pada kategori Sangat Baik. Peserta memiliki ketekunan tinggi, minat stabil, komitmen jangka panjang kuat, serta kemampuan bangkit cepat dari kegagalan. Profil ini sangat ideal bagi pekerjaan yang menuntut stamina, dedikasi, dan kegigihan berkelanjutan.";
		// } else 
		if ($totalTPA > 11) {
			$finalLA = 4;
			$uraianLA = "Grit peserta berada pada kategori Baik. Peserta cukup konsisten menunjukkan usaha, komitmen jangka panjang, dan kemampuan bertahan menghadapi hambatan. Pemulihan dari kegagalan relatif cepat. Profil ini mendukung pencapaian target jangka menengah hingga panjang.";
		// } else if ($totalTPA == 3) {
		} else if ($totalTPA > 8) {
			$finalLA = 3;
			$uraianLA = "Grit peserta berada pada kategori Cukup. Peserta mampu mempertahankan usaha dan fokus pada tingkat yang memadai, serta dapat bangkit dari kegagalan pada sebagian besar situasi. Namun ketekunan jangka panjang dan konsistensi minat masih perlu diperkuat untuk mencapai performa optimal.";
		// } else if ($totalTPA == 2) {
		} else { 
			$finalLA = 2;
			$uraianLA = "Grit peserta berada pada kategori Rendah. Peserta memiliki motivasi dan komitmen yang muncul sesekali, tetapi mudah menurun ketika pekerjaan menuntut stamina atau menghadirkan tantangan. Konsistensi tujuan dan pemulihan dari kegagalan masih terbatas.";
		} 
		// else {
		// 	$finalLA = 1;
		// 	$uraianLA = "Grit peserta berada pada kategori Sangat Rendah. Peserta menunjukkan motivasi dan ketekunan yang lemah, mudah terpengaruh hambatan, dan memiliki konsistensi minat yang rendah. Pola ini berdampak pada ketidakstabilan performa serta kesulitan menyelesaikan tugas jangka panjang.";
		// }
		$data["finalGrit"] = $finalLA;
		$data["uraianGrit"] = $uraianLA;



		// GATB
		$gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
		$gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
		$gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
		$gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

		// GATB 1
		$correct1 = 0;
		if ($gatb1 != null)
		{
			$ex_gatb1 = $this->check_exam($gatb1->examID, $gatb1->responseID, $userID, $correct1);
			$dict_gatb1 = $this->Dictionary_model->get_dict_by_category_and_result($gatb1->dict_categoryID, $correct1);
			$rs1 = strip_tags($dict_gatb1->description1);
		}

		// GATB 2
		$correct2 = 0;
		if ($gatb2 != null)
		{
			$ex_gatb2 = $this->check_exam($gatb2->examID, $gatb2->responseID, $userID, $correct2);
			$dict_gatb2 = $this->Dictionary_model->get_dict_by_category_and_result($gatb2->dict_categoryID, $correct2);
			$rs2 = strip_tags($dict_gatb2->description1);
			$cs2 = strip_tags($dict_gatb2->description2);
		}

		// GATB 3
		$correct3 = 0;
		if ($gatb3 != null)
		{
			$ex_gatb3 = $this->check_exam($gatb3->examID, $gatb3->responseID, $userID, $correct3);
			$dict_gatb3 = $this->Dictionary_model->get_dict_by_category_and_result($gatb3->dict_categoryID, $correct3);
			$rs3 = strip_tags($dict_gatb3->description1);
			$cs3 = strip_tags($dict_gatb3->description2);
		}

		// GATB 4
		$correct4 = 0;
		if ($gatb4 != null)
		{
			$ex_gatb4 = $this->check_exam($gatb4->examID, $gatb4->responseID, $userID, $correct4);
			$dict_gatb4 = $this->Dictionary_model->get_dict_by_category_and_result($gatb4->dict_categoryID, $correct4);
			$rs4 = strip_tags($dict_gatb4->description1);
			$cs4 = strip_tags($dict_gatb4->description2);
		}
		$IQGATB = ($gatb1 != null && $gatb2 != null && $gatb3 != null && $gatb4 != null) ? ($cs2 + $cs3 + $cs4) : 0;
		$uraianGTB = "";
		$finalGTB = 0;
		if ($IQGATB >= 130) {
			$finalGTB = 5;
			$uraianGTB = "Potensi kecerdasan umum berada jauh di atas rata-rata, dengan kapasitas berpikir abstrak, analitis, dan sintesis yang sangat kuat. Individu dalam rentang ini umumnya mampu memproses informasi dalam jumlah besar, cepat menemukan pola, serta melihat implikasi jangka panjang dari suatu keputusan. Biasanya relatif nyaman bekerja dalam konteks yang kompleks, ambigu, dan penuh dinamika, sehingga sangat berpotensi mengemban peran strategis tingkat tinggi. Namun, efektivitas aktual tetap sangat bergantung pada kematangan emosional, kemampuan interpersonal, dan orientasi layanan publik; karena kecerdasan tinggi tanpa keseimbangan aspek lain bisa berisiko menjadi over-analytical atau kurang membumi dalam implementasi kebijakan.";
		} else if ($IQGATB >= 120) {
			$finalGTB = 4;
			$uraianGTB = "Potensi kecerdasan umum berada di atas rata-rata, dengan kemampuan yang kuat dalam memahami pola, konsep abstrak, dan hubungan sebab-akibat yang kompleks. Individu di rentang ini biasanya cepat menangkap informasi baru, mampu mengintegrasikan berbagai sumber data, dan lebih mudah menggenerasikan alternatif solusi. Mereka relatif siap untuk mengemban peran yang menuntut analisis kebijakan, pemikiran konseptual, dan perencanaan jangka menengah–panjang. Dengan dukungan pengalaman lapangan dan pengembangan kompetensi manajerial, potensi untuk mengisi peran strategis/tatap kelola ke depan cukup menjanjikan.";
		} else if ($IQGATB >= 90) {
			$finalGTB = 3;
			$uraianGTB = "Potensi kecerdasan umum berada pada kisaran rata-rata hingga rata-rata atas, yang merupakan kelompok terbesar dalam populasi kerja. Individu pada rentang ini umumnya mampu memahami instruksi kerja, menganalisis informasi, dan memecahkan masalah operasional dengan cukup baik. Kecepatan belajar terhadap konsep baru berada pada taraf yang memadai untuk sebagian besar jabatan struktural/administratif dan fungsional umum. Untuk menangani persoalan strategis yang sangat kompleks, individu mungkin tetap memerlukan waktu tambahan, diskusi, atau dukungan tim, namun secara umum mempunyai dasar kognitif yang cukup untuk berkembang melalui pengalaman dan pembelajaran terarah.";
		} else if ($IQGATB >= 70) {
			$finalGTB = 2;
			$uraianGTB = "Potensi kecerdasan berada sedikit sampai cukup di bawah rata-rata. Individu umumnya masih mampu menyelesaikan tugas-tugas rutin dan prosedural dengan baik, terutama bila diberikan instruksi yang jelas dan contoh konkrit. Namun, ketika dihadapkan pada masalah baru yang kompleks atau multi-variabel, sering membutuhkan lebih banyak waktu, dukungan, dan panduan langkah demi langkah. Dalam konteks jabatan yang menuntut analisis strategis, individu pada rentang ini biasanya perlu penguatan melalui pelatihan dan supervisi yang intensif.";
		} else {
			$finalGTB = 1;
			$uraianGTB = "Individu dengan rentang IQ ini menunjukkan potensi kecerdasan umum yang jauh di bawah rata-rata populasi kerja. Biasanya membutuhkan waktu lebih lama untuk memahami instruksi baru dan menguasai konsep yang agak kompleks. Pengambilan keputusan pada situasi yang mengandung banyak informasi atau logika berlapis seringkali memerlukan bimbingan yang dekat. Peran yang paling sesuai umumnya adalah tugas-tugas yang sangat terstruktur, berulang, dengan tuntutan analitis yang terbatas.";
		}
		$data["finalGTB"] = $finalGTB;
		$data["uraianGTB"] = $uraianGTB;


		// Interpersonal
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Interpersonal');
		$reports = $this->Response_model->get_report_category3($tpa->responseID);
		$totalTPA = 0;
		foreach ($reports as $rpt) {
			$val = $rpt->jmlInt;
			$totalTPA += $val;
		}
		$uraianGTB = "";
		$finalGTB = 0;
		// if ($totalTPA >= 70) {
		// 	$finalGTB = 5;
		// 	$uraianGTB = "Potensi kemampuan interpersonal sangat matang dan kuat. Individu mampu menjadi penggerak kolaborasi, mediator netral, serta figur yang menjaga kepercayaan dan harmoni organisasi. Respons komunikasinya stabil, penuh empati, dan efektif bahkan pada situasi tekanan tinggi. Kemampuan membaca dinamika sosial dan mempengaruhi pihak lain secara profesional sangat baik. Profil ini sangat mendukung peran strategis, kepemimpinan lintas-unit, dan tugas yang menuntut diplomasi tinggi.";
		// } else 
		// if ($totalTPA >= 60) {
		if ($totalTPA > 69) {
			$finalGTB = 4;
			$uraianGTB = "Potensi kemampuan interpersonal berada di atas rata-rata. Individu cenderung konsisten menunjukkan komunikasi yang empatik, mampu menjaga suasana kerja yang kondusif, serta cukup efektif memfasilitasi kolaborasi dan meredakan ketegangan. Ia relatif cakap membangun dan memelihara hubungan lintas-unit, menyampaikan pendapat dengan cara yang konstruktif, dan menjaga etika interaksi meskipun berada dalam tekanan. Profil ini mendukung peran yang menuntut koordinasi lintas-unit, pengelolaan pemangku kepentingan, maupun fungsi-fungsi fasilitatif dalam organisasi.";
		// } else if ($totalTPA >= 35) {
		} else if ($totalTPA > 59) {
			$finalGTB = 3;
			$uraianGTB = "Potensi kemampuan interpersonal berada pada tingkat yang memadai untuk sebagian besar konteks kerja normal. Individu mampu menjaga komunikasi dasar, bekerja sama dengan tim, dan memelihara hubungan kerja tanpa menimbulkan masalah signifikan. Pada situasi yang lebih kompleks, seperti konflik antar-unit atau tekanan emosional tinggi, responsnya mungkin belum selalu optimal atau konsisten. Dengan pelatihan, umpan balik rutin, dan peningkatan pengalaman koordinasi, individu berpotensi berkembang lebih jauh. Nilai ini mencerminkan standar kerja yang stabil dan dapat diandalkan.";
		// } else if ($totalTPA >= 23) {
		} else if ($totalTPA > 34) {
			$finalGTB = 2;
			$uraianGTB = "Potensi kemampuan interpersonal berada di bawah rata-rata. Individu memiliki kemampuan dasar namun sering tidak memilih tindakan yang efektif pada situasi sensitif atau penuh tekanan. Hubungan kerja dapat terjaga, tetapi rentan terhadap miskomunikasi dan dinamika tim yang kurang sehat. Kemampuan mengelola konflik dan kolaborasi masih terbatas. Masih dapat berkembang dengan coaching, umpan balik terstruktur, dan pengalaman kerja yang terarah.";
		} else {
			$finalGTB = 1;
			$uraianGTB = "Potensi kemampuan interpersonal berada pada tingkat yang sangat terbatas. Respons komunikasi cenderung kurang tepat, kurang empatik, dan sering tidak mempertimbangkan dinamika orang lain. Pada situasi konflik, individu berisiko memperburuk keadaan atau menimbulkan kesalahpahaman baru. Pengelolaan hubungan kerja kurang stabil dan tidak konsisten. Dibutuhkan supervisi dekat, pelatihan dasar komunikasi, serta pendampingan intensif.";
		}
		$data["finalInter"] = $finalGTB;
		$data["uraianInter"] = $uraianGTB;


		// Self Awareness
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Self Awareness');
		$reports = $this->Response_model->get_report_category3($tpa->responseID);
		$totalTPA = 0;
		foreach ($reports as $rpt) {
			$val = $rpt->jmlInt;
			$totalTPA += $val;
		}
		$uraianGTB = "";
		$finalGTB = 0;
		// if ($totalTPA >= 85) {
		// 	$finalGTB = 5;
		// 	$uraianGTB = "Menunjukkan kesadaran diri yang matang dan mendalam. Individu mampu mengidentifikasi kekuatan inti dan area pengembangan secara akurat, reflektif, dan konsisten. Emosi dipahami dan dikelola dengan sangat baik sehingga jarang memengaruhi keputusan secara negatif. Sangat terbuka terhadap feedback, cepat belajar dari pengalaman, dan memiliki rencana pengembangan jangka panjang yang terstruktur. Profil ini ideal untuk peran strategis dan sebagai role model dalam budaya belajar dan refleksi.";
		// } else 
		// if ($totalTPA >= 70) {
		if ($totalTPA > 84) {
			$finalGTB = 4;
			$uraianGTB = "Menunjukkan kesadaran diri yang kuat dan berkembang. Individu memahami profil dirinya dengan cukup jelas, mampu meregulasi emosi secara efektif, dan memanfaatkan feedback sebagai alat pengembangan. Ia memiliki tujuan pengembangan diri yang relevan dan menunjukkan upaya nyata untuk mencapainya. Kesadaran akan dampak perilaku terhadap rekan kerja juga relatif stabil. Sangat potensial untuk peran yang menuntut evaluasi diri, kolaborasi, dan profesionalisme tinggi.";
		// } else if ($totalTPA >= 40) {
		} else if ($totalTPA > 69) {
			$finalGTB = 3;
			$uraianGTB = "Menunjukkan tingkat kesadaran diri yang memadai untuk sebagian besar situasi kerja. Individu telah mengenali beberapa kekuatan dan kelemahan, serta mulai mampu menerima feedback secara lebih objektif. Kesadaran emosi dan dampaknya sudah ada, meski respons kadang belum stabil pada situasi kompleks atau penuh tekanan. Menyusun rencana pengembangan masih perlu ditingkatkan konsistensinya. Nilai ini menggambarkan fondasi yang baik untuk tumbuh jika didukung pelatihan dan pembiasaan refleksi profesional.";
		// } else if ($totalTPA >= 25) {
		} else if ($totalTPA > 39) {
			$finalGTB = 2;
			$uraianGTB = "Kesadaran diri berada di bawah rata-rata. Individu mengenali sebagian aspek diri, namun pemahaman masih dangkal dan belum konsisten. Sering kesulitan mengidentifikasi pola kekuatan maupun kelemahan secara objektif. Dalam menerima feedback, masih muncul resistensi atau reaksi emosional. Dengan pendampingan, coaching, dan latihan refleksi terstruktur, potensi untuk berkembang tetap terbuka.";
		} else {
			$finalGTB = 1;
			$uraianGTB = "Kesadaran diri berada di bawah rata-rata. Individu mengenali sebagian aspek diri, namun pemahaman masih dangkal dan belum konsisten. Sering kesulitan mengidentifikasi pola kekuatan maupun kelemahan secara objektif. Dalam menerima feedback, masih muncul resistensi atau reaksi emosional. Dengan pendampingan, coaching, dan latihan refleksi terstruktur, potensi untuk berkembang tetap terbuka.";
		}
		$data["finalSA"] = $finalGTB;
		$data["uraianSA"] = $uraianGTB;


		// Critical Thinking
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Critical Thinking');
		$reports = $this->Response_model->get_report_category3($tpa->responseID);
		$totalTPA = 0;
		foreach ($reports as $rpt) {
			$val = $rpt->jmlInt;
			$totalTPA += $val;
		}
		$uraianGTB = "";
		$finalGTB = 0;
		// if ($totalTPA >= 39) {
		// 	$finalGTB = 5;
		// 	$uraianGTB = "Kemampuan berpikir kritis sangat matang dan komprehensif. Mampu menangani informasi kompleks, mengidentifikasi pola tersembunyi, mengevaluasi bukti secara mendalam, serta memeriksa bias dan asumsi dengan teliti. Nyaman menghadapi ambiguitas dan menghasilkan kesimpulan yang presisi serta strategis. Sangat ideal untuk perumusan kebijakan dan analisis strategis pada level tinggi.";
		// } else 
		// if ($totalTPA >= 32) {
		if ($totalTPA > 38) {
			$finalGTB = 4;
			$uraianGTB = "Memiliki pola berpikir kritis yang kuat dan terstruktur. Konsisten mengklarifikasi informasi, menilai bukti, dan menganalisis hubungan logis sebelum mengambil keputusan. Mampu mengevaluasi kualitas sumber dan menimbang berbagai perspektif dengan lebih objektif. Profil ini mendukung peran yang membutuhkan penilaian objektif dan analisis berbasis bukti di tingkat unit/kelembagaan.";
		// } else if ($totalTPA >= 24) {
		} else if ($totalTPA > 31) {
			$finalGTB = 3;
			$uraianGTB = "Kemampuan berpikir kritis memadai untuk sebagian besar situasi kerja standar. Mampu mengklarifikasi masalah, menguraikan informasi, dan menilai bukti pada tingkat dasar–menengah. Mulai menyadari adanya asumsi dan bias, meskipun belum selalu ditelaah secara sistematis. Pengambilan keputusan umumnya cukup logis, namun situasi yang kompleks masih membutuhkan penguatan struktur analitis.";
		// } else if ($totalTPA >= 18) {
		} else if ($totalTPA > 23) {
			$finalGTB = 2;
			$uraianGTB = "Menunjukkan beberapa kemampuan dasar berpikir kritis, namun belum konsisten. Klarifikasi dan analisis sesekali dilakukan tetapi masih dangkal dan dipengaruhi persepsi pribadi. Kualitas bukti jarang dinilai secara mendalam, dan perspektif alternatif jarang dipertimbangkan. Dengan pelatihan dan pembiasaan proses analitis, kapasitas kritis masih dapat ditingkatkan.";
		} else {
			$finalGTB = 1;
			$uraianGTB = "Kemampuan berpikir kritis berada pada tingkat yang sangat terbatas. Cenderung menerima informasi tanpa verifikasi, mengandalkan asumsi, dan sulit mengidentifikasi bagian yang perlu diklarifikasi. Evaluasi bukti hampir tidak dilakukan sehingga kesimpulan sering tidak akurat atau tidak relevan. Pada tugas analitis, kinerja sangat bergantung pada arahan detail dari pihak lain.";
		}
		$data["finalCT"] = $finalGTB;
		$data["uraianCT"] = $uraianGTB;

		
		// Problem Solving
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'Problem Solving');
		$reports = $this->Response_model->get_report_category3($tpa->responseID);
		$totalTPA = 0;
		foreach ($reports as $rpt) {
			$val = $rpt->jmlInt;
			$totalTPA += $val;
		}
		$uraianGTB = "";
		$finalGTB = 0;
		// if ($totalTPA >= 39) {
		// 	$finalGTB = 5;
		// 	$uraianGTB = "Pemecahan masalah berada pada tingkat strategis dan mendalam. Mampu menangani masalah kompleks dan ambigu dengan analisis menyeluruh dan terstruktur. Solusi yang dihasilkan inovatif, berbasis data, dan disertai rencana implementasi yang lengkap dengan mitigasi risiko. Monitoring dan evaluasi dilakukan ketat sehingga menghasilkan pembelajaran jangka panjang. Sangat cocok untuk peran transformasi, redesign proses, dan pengambilan keputusan strategis organisasi.";
		// } else 
		// if ($totalTPA >= 32) {
		if ($totalTPA > 38) {
			$finalGTB = 4;
			$uraianGTB = "Kemampuan pemecahan masalah kuat dan sistematis. Mampu mendefinisikan masalah dengan akurat, melakukan analisis akar masalah, dan merancang solusi relevan yang didukung data. Rencana implementasi disusun dengan struktur yang jelas, termasuk pembagian peran, jadwal, dan risiko utama. Monitoring dan evaluasi hasil dilakukan menggunakan indikator yang tepat. Profil ini ideal untuk tugas perbaikan proses dan manajemen proyek lintas-unit.";
		} else if ($totalTPA > 31) {
			$finalGTB = 3;
			$uraianGTB = "Menunjukkan kemampuan pemecahan masalah yang memadai untuk tugas rutin dan masalah tingkat menengah. Dapat mengidentifikasi masalah utama, mengumpulkan data relevan, dan menghasilkan beberapa alternatif solusi yang logis. Rencana implementasi sudah ada meski tidak selalu detail. Monitoring dan evaluasi dilakukan, namun kedalamannya bervariasi. Dengan pelatihan metode analisis (RCA, matriks solusi), potensi naik ke level lebih tinggi cukup besar.";
		} else if ($totalTPA > 23) {
			$finalGTB = 2;
			$uraianGTB = "Kemampuan pemecahan masalah kuat dan sistematis. Mampu mendefinisikan masalah dengan akurat, melakukan analisis akar masalah, dan merancang solusi relevan yang didukung data. Rencana implementasi disusun dengan struktur yang jelas, termasuk pembagian peran, jadwal, dan risiko utama. Monitoring dan evaluasi hasil dilakukan menggunakan indikator yang tepat. Profil ini ideal untuk tugas perbaikan proses dan manajemen proyek lintas-unit.";
		} else {
			$finalGTB = 1;
			$uraianGTB = "Pemecahan masalah berada pada tingkat strategis dan mendalam. Mampu menangani masalah kompleks dan ambigu dengan analisis menyeluruh dan terstruktur. Solusi yang dihasilkan inovatif, berbasis data, dan disertai rencana implementasi yang lengkap dengan mitigasi risiko. Monitoring dan evaluasi dilakukan ketat sehingga menghasilkan pembelajaran jangka panjang. Sangat cocok untuk peran transformasi, redesign proses, dan pengambilan keputusan strategis organisasi.";
		}
		$data["finalPS"] = $finalGTB;
		$data["uraianPS"] = $uraianGTB;



		// EQ
		$tpa = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'EQ');
		$reports = $this->Response_model->get_report_category3($tpa->responseID);
		$totalTPA = 0;
		foreach ($reports as $rpt) {
			$val = $rpt->jmlInt;
			$totalTPA += $val;
		}
		$uraianGTB = "";
		$finalGTB = 0;
		// if ($totalTPA >= 39) {
		if ($totalTPA > 185) {
			$finalGTB = 5;
			$uraianGTB = "Individu memiliki kecerdasan emosional yang sangat berkembang. Regulasi emosi sangat stabil, bahkan pada situasi konflik atau tekanan tinggi. Empati tajam, mampu membaca dinamika emosional organisasi, dan menunjukkan sensitivitas lintas-budaya. Keterampilan sosial superior dan mampu memengaruhi orang lain secara positif. Motivasi intrinsik kuat, konsisten, dan berorientasi jangka panjang. Profil ini sangat ideal untuk posisi kepemimpinan, pengembangan organisasi, dan peran strategis berbasis manusia.";
		// } else if ($totalTPA >= 32) {
		} else if ($totalTPA > 170) {
			$finalGTB = 4;
			$uraianGTB = "EQ berada pada tingkat kuat dan matang. Individu konsisten mengatur emosi, mampu berpikir jernih dalam tekanan, serta menunjukkan empati mendalam kepada rekan kerja. Keterampilan sosial baik, termasuk komunikasi, negosiasi, dan menjaga hubungan lintas unit. Motivasi intrinsik kuat dan perilaku profesional terlihat stabil dalam berbagai situasi. Sangat layak untuk peran yang memerlukan kolaborasi intens, kepemimpinan tim, dan koordinasi lintas fungsi.";
		// } else if ($totalTPA >= 24) {
		} else if ($totalTPA > 130) {
			$finalGTB = 3;
			$uraianGTB = "Individu memiliki EQ yang memadai untuk sebagian besar situasi operasional. Emosi umumnya dapat dikelola, meskipun pada tekanan tinggi masih membutuhkan waktu untuk menyesuaikan diri. Empati cukup baik sehingga relasi kerja berjalan lancar. Motivasi intrinsik stabil, dan kemampuan sosial berada pada tingkat fungsional. Dengan pengembangan terarah, individu berpotensi naik ke level lebih tinggi, terutama bila dilatih menghadapi situasi kompleks dan multitugas.";
		// } else if ($totalTPA >= 18) {
		} else if ($totalTPA > 100) {
			$finalGTB = 2;
			$uraianGTB = "Profil EQ menunjukkan kapasitas dasar yang sudah mulai terbentuk, namun belum konsisten. Individu kadang mampu mengelola emosi, tetapi masih mudah terpengaruh stres dan konflik interpersonal. Empati berada pada tingkat permukaan, sehingga sering kehilangan isyarat emosional penting dari orang lain. Motivasi kerja cukup namun dapat turun ketika menghadapi tekanan. Perlu pembinaan dalam pengendalian emosi dan keterampilan sosial agar lebih efektif dalam konteks kerja publik yang kolaboratif.";
		} else {
			$finalGTB = 1;
			$uraianGTB = "Individu menunjukkan kemampuan EQ yang sangat terbatas. Pengendalian emosi cenderung reaktif dan impulsif sehingga keputusan mudah dipengaruhi tekanan situasional. Tingkat empati rendah, sering tidak memahami kebutuhan emosional rekan kerja, dan hubungan kerja berpotensi bermasalah. Motivasi intrinsik tidak stabil, mudah menyerah, dan kesulitan menjaga konsistensi performa. Dukungan pengembangan sangat dibutuhkan, termasuk coaching regulasi emosi dan komunikasi interpersonal.";
		}
		$data["finalEQ"] = $finalGTB;
		$data["uraianEQ"] = $uraianGTB;


		$html = $this->load->view('Report_potensi_view2',$data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/Potensi_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "kepribadian");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "taa",
							 "reportPath" => 'uploads/downloads/Potensi_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);
	}

	public function check_eligible_tkd()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// TKD
		$tkd1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD I');
		$tkd2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD II');
		$tkd3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD III');
		$tkd5 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD V');
		$tkd6 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD VI');
		$tkd7 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD VII');
		$tkd8 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD VIII');
		$tkd9 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD IX');
		$tkd10 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD X');

		if ($tkd1 == null || $tkd2 == null || $tkd3 == null || $tkd5 == null || $tkd6 == null || $tkd7 == null || $tkd8 == null || $tkd9 == null || $tkd10 == null)
			echo "User ini belum memiliki hasil test TKD!";
		else
			$this->tkd($userID, $classID);
	}

	public function tkd($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Rule_model");
		$this->load->model("Tkd_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");
		$this->load->library("PHPExcel/Classes/PHPExcel");

		// // Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$users = $this->User_model->get_all_user_id($userID);
		$class = $this->Classroom_model->get_classroom_by_id($classID);

		// TKD
		$tkd1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD I');
		$responses = $this->Response_model->get_response_by_id($tkd1->responseID);
		// $responseList = $this->Response_model->get_response_detail_plain2($tkd1->examID, $tkd1->responseID, $userID);

	
		// Check Score Subtes 1
		$totalTKD1 = ($responses != null) ? $responses->score : 0;
		// foreach ($responseList as $r) {
		// 	$totalTKD1 += $r->score;
		// }


		// Check Score Subtes 2
		$correct2 = 0;
		$totalTKD2 = 0;
		// $tkd2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD II');
		$responseList2 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD II');
		foreach ($responseList2 as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct2);
			$totalTKD2 += $correct2;
		}


		// Check Score Subtes 3
		$correct3 = 0;
		$totalTKD3 = 0;
		// $tkd3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD III');
		$responseList3 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD III');
		foreach ($responseList3 as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct3);
			$totalTKD3 += $correct3;
		}


		// Check Score Subtes 5
		$correct5 = 0;
		$totalTKD5 = 0;
		// $tkd5 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD V');
		$responseList5 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD V');
		foreach ($responseList5 as $r) {
			$ex = $this->check_exam_shortans($r->examID, $r->responseID, $userID, $correct5);
			$totalTKD5 += $correct5;
		}


		// Check Score Subtes 6
		$correct6 = 0;
		$totalTKD6 = 0;
		// $tkd6 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD V');
		$responseList6 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD VI');
		foreach ($responseList6 as $r) {
			$ex = $this->check_exam_shortans($r->examID, $r->responseID, $userID, $correct6);
			$totalTKD6 += $correct6;
		}

		// Check Score Subtes 7
		$correct7 = 0;
		$totalTKD7 = 0;
		// $tkd7 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD VII');
		$responseList7 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD VII');
		foreach ($responseList7 as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct7);
			$totalTKD7 += $correct7;
		}


		// Check Score Subtes 8
		$correct8 = 0;
		$totalTKD8 = 0;
		// $tkd8 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD VIII');
		$responseList8 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD VIII');
		foreach ($responseList8 as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct8);
			$totalTKD8 += $correct8;
		}


		// Check Score Subtes 9
		$correct9 = 0;
		$totalTKD9 = 0;
		// $tkd9 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD IX');
		$responseList9 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD IX');
		foreach ($responseList9 as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct9);
			$totalTKD9 += $correct9;
		}


		// Check Score Subtes 10
		$correct10 = 0;
		$totalTKD10 = 0;
		// $tkd10 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TKD X');
		$responseList10 = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'TKD X');
		foreach ($responseList10 as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct10);
			$totalTKD10 += $correct10;
		}


		// PEMETAAN
		$dict1 = $this->Tkd_model->get_type_by_value_grup($totalTKD1, "TKD I");
		$dict2 = $this->Tkd_model->get_type_by_value_grup($totalTKD2, "TKD II");
		$dict3 = $this->Tkd_model->get_type_by_value_grup($totalTKD3, "TKD III");
		$dict5 = $this->Tkd_model->get_type_by_value_grup($totalTKD5, "TKD V");
		$dict6 = $this->Tkd_model->get_type_by_value_grup($totalTKD6, "TKD VI");
		$dict7 = $this->Tkd_model->get_type_by_value_grup($totalTKD7, "TKD VII");
		$dict8 = $this->Tkd_model->get_type_by_value_grup($totalTKD8, "TKD VIII");
		$dict9 = $this->Tkd_model->get_type_by_value_grup($totalTKD9, "TKD IX");
		$dict10 = $this->Tkd_model->get_type_by_value_grup($totalTKD10, "TKD X");

		$data = array();
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);
		$data["tkd1"] = $totalTKD1;
		$data["tkd2"] = $totalTKD2;
		$data["tkd3"] = $totalTKD3;
		$data["tkd5"] = $totalTKD5;
		$data["tkd6"] = $totalTKD6;
		$data["tkd7"] = $totalTKD7;
		$data["tkd8"] = $totalTKD8;
		$data["tkd9"] = $totalTKD9;
		$data["tkd10"] = $totalTKD10;

		$data["dict1"] = $dict1;
		$data["dict2"] = $dict2;
		$data["dict3"] = $dict3;
		$data["dict5"] = $dict5;
		$data["dict6"] = $dict6;
		$data["dict7"] = $dict7;
		$data["dict8"] = $dict8;
		$data["dict9"] = $dict9;
		$data["dict10"] = $dict10;


		$html = $this->load->view("Report_Tkd_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/TKD_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "tkd");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "tkd",
							 "reportPath" => 'uploads/downloads/TKD_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);
	}


	public function check_eligible_spm()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// SPM
		$spm = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'SPM');

		if ($spm == null)
			echo "User ini belum memiliki hasil test SPM!";
		else
			$this->spm($userID, $classID);
	}

	public function spm($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Rule_model");
		$this->load->model("Spm_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Question_category_model");
		$this->load->library("PHPExcel/Classes/PHPExcel");

		// // Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$users = $this->User_model->get_all_user_id($userID);
		$class = $this->Classroom_model->get_classroom_by_id($classID);

		// Check Score SPM
		$correct = 0;
		$totalSPM = 0;
		// $spm = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'SPM');
		$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'SPM');
		foreach ($responseList as $r) {
			$ex = $this->check_exam($r->examID, $r->responseID, $userID, $correct);
			$totalSPM += $correct;
		}


		// PEMETAAN
		$dict = $this->Spm_model->get_type_by_value($totalSPM);

		$data = array();
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);
		$data["spm"] = $totalSPM;

		$data["dict"] = $dict;


		$html = $this->load->view("Report_Spm_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/SPM_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "spm");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "spm",
							 "reportPath" => 'uploads/downloads/SPM_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);
	}

	public function check_eligible_epps()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");

		// Get Parameter
		$userID = $this->input->get("userID");
		$classID = $this->input->get("classID");

		// EPPS
		$epps = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'EPPS');

		if ($epps == null)
			echo "User ini belum memiliki hasil test EPPS!";
		else
			$this->epps($userID, $classID);
	}

	public function epps($userID, $classID) {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Epps_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		// $this->load->library('pdf');

		// // Get Parameter
		// $userID = $this->input->get("userID");
		// $classID = $this->input->get("classID");

		// Get users
		$data["users"] = $this->User_model->get_all_user_id($userID);
		$data["class"] = $this->Classroom_model->get_classroom_by_id($classID);

		// EPPS
		$epps = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'EPPS');

		$reports = $this->Response_model->get_report($epps->responseID);
		$details = array();
		foreach ($reports as $value) {
			$details[$value->scoreVal] = $value->jmlScore;
		}

		$dicts = array();
		foreach ($details as $key => $value) {
			$dicts[$key] = $this->Epps_model->get_type_by_value_grup($value, $key);
		}

		$data['skor'] = $details;
		$data['dicts'] = $dicts;


		$html = $this->load->view("Report_Epps_View2", $data, true);

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML($html);
		$mpdf->Output('uploads/downloads/EPPS_'.$data["users"]->employee_name.'.pdf', 'F');

		// Insert Report Log
		$this->Response_model->clear_special_report($classID, $userID, "epps");
		$dataSpecial = array("userID" => $userID,
							 "classID" => $classID,
							 "method" => "epps",
							 "reportPath" => 'uploads/downloads/EPPS_'.$data["users"]->employee_name.'.pdf',
							 "last_update" => date('Y-m-d H:i'));
		$this->Response_model->add_special_report($dataSpecial);
	} 

	/*
	|--------------------------------------------------------------------------
	| NORMALIZE HTML FOR MPDF
	|--------------------------------------------------------------------------
	*/
	private function normalizeHtmlForMpdf($html)
	{
	    if ($html === null || trim((string)$html) === '') {
	        return '';
	    }

	    $html = (string)$html;

	    /*
	    |--------------------------------------------------------------------------
	    | REMOVE DANGEROUS / UNUSED TAGS
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace(
	        '#<script\b[^>]*>.*?</script>#is',
	        '',
	        $html
	    );

	    $html = preg_replace(
	        '#<style\b[^>]*>.*?</style>#is',
	        '',
	        $html
	    );

	    $html = preg_replace(
	        '#<iframe\b[^>]*>.*?</iframe>#is',
	        '',
	        $html
	    );

	    $html = preg_replace(
	        '#<object\b[^>]*>.*?</object>#is',
	        '',
	        $html
	    );

	    $html = preg_replace(
	        '#<embed\b[^>]*>.*?</embed>#is',
	        '',
	        $html
	    );

	    /*
	    |--------------------------------------------------------------------------
	    | REMOVE WIDTH / HEIGHT ATTRIBUTES
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace(
	        '/\s(?:width|height)\s*=\s*(["\']).*?\1/is',
	        '',
	        $html
	    );

	    /*
	    |--------------------------------------------------------------------------
	    | NORMALIZE STYLE
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace_callback(
	        '/\sstyle\s*=\s*(["\'])(.*?)\1/is',
	        function ($matches) {

	            $style = $matches[2];

	            $removeProperties = array(
	                'width',
	                'min-width',
	                'max-width',

	                'height',
	                'min-height',
	                'max-height',

	                'position',

	                'top',
	                'right',
	                'bottom',
	                'left',

	                'overflow',
	                'overflow-x',
	                'overflow-y',

	                'float',

	                'page-break-before',
	                'page-break-after',
	                'page-break-inside',

	                'break-before',
	                'break-after',
	                'break-inside'
	            );

	            foreach ($removeProperties as $property) {

	                $style = preg_replace(
	                    '/(?:^|;)\s*' .
	                    preg_quote($property, '/') .
	                    '\s*:\s*[^;]+;?/i',
	                    ';',
	                    $style
	                );
	            }

	            /*
	            |--------------------------------------------------------------------------
	            | REMOVE FLEX / GRID
	            |--------------------------------------------------------------------------
	            */
	            $style = preg_replace(
	                '/(?:^|;)\s*display\s*:\s*(?:flex|inline-flex|grid|inline-grid)\s*;?/i',
	                ';',
	                $style
	            );

	            /*
	            |--------------------------------------------------------------------------
	            | CLEAN STYLE
	            |--------------------------------------------------------------------------
	            */
	            $style = preg_replace(
	                '/;{2,}/',
	                ';',
	                $style
	            );

	            $style = trim(
	                $style,
	                " ;"
	            );

	            if ($style === '') {
	                return '';
	            }

	            return ' style="' .
	                htmlspecialchars(
	                    $style,
	                    ENT_QUOTES,
	                    'UTF-8'
	                ) .
	                '"';
	        },
	        $html
	    );

	    /*
	    |--------------------------------------------------------------------------
	    | TABLE
	    |--------------------------------------------------------------------------
	    |
	    | Jangan paksa width:100%.
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace_callback(
	        '/<table\b([^>]*)>/i',
	        function ($matches) {

	            $attrs = $matches[1];

	            /*
	             * remove width attribute
	             */
	            $attrs = preg_replace(
	                '/\swidth\s*=\s*(["\']).*?\1/is',
	                '',
	                $attrs
	            );

	            /*
	             * remove height attribute
	             */
	            $attrs = preg_replace(
	                '/\sheight\s*=\s*(["\']).*?\1/is',
	                '',
	                $attrs
	            );

	            return '<table' . $attrs . '>';
	        },
	        $html
	    );

	    /*
	    |--------------------------------------------------------------------------
	    | TD / TH
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace_callback(
	        '/<(td|th)\b([^>]*)>/i',
	        function ($matches) {

	            $tag = strtolower(
	                $matches[1]
	            );

	            $attrs =
	                $matches[2];

	            $attrs = preg_replace(
	                '/\swidth\s*=\s*(["\']).*?\1/is',
	                '',
	                $attrs
	            );

	            $attrs = preg_replace(
	                '/\sheight\s*=\s*(["\']).*?\1/is',
	                '',
	                $attrs
	            );

	            return '<' .
	                $tag .
	                $attrs .
	                '>';
	        },
	        $html
	    );

	    /*
	    |--------------------------------------------------------------------------
	    | REMOVE EMPTY HEADINGS
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace(
	        '/<h[1-6][^>]*>\s*(?:&nbsp;|\xC2\xA0|\s)*<\/h[1-6]>/i',
	        '',
	        $html
	    );

	    /*
	    |--------------------------------------------------------------------------
	    | REDUCE EMPTY PARAGRAPHS
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace(
	        '/(?:<p[^>]*>\s*(?:&nbsp;|\xC2\xA0|\s)*<\/p>\s*){3,}/i',
	        '<p>&nbsp;</p>',
	        $html
	    );

	    /*
	    |--------------------------------------------------------------------------
	    | REMOVE EXCESSIVE BR
	    |--------------------------------------------------------------------------
	    */
	    $html = preg_replace(
	        '/(?:<br\s*\/?>\s*){4,}/i',
	        '<br><br>',
	        $html
	    );

	    return $html;
	}


	/*
	|--------------------------------------------------------------------------
	| SAFE FILE NAME
	|--------------------------------------------------------------------------
	*/
	private function safePdfFilename($string)
	{
	    $string = strip_tags(
	        (string)$string
	    );

	    $string = preg_replace(
	        '/[^A-Za-z0-9_\-]/',
	        '_',
	        $string
	    );

	    $string = preg_replace(
	        '/_+/',
	        '_',
	        $string
	    );

	    return trim(
	        $string,
	        '_'
	    );
	}


	/*
	|--------------------------------------------------------------------------
	| CETAK
	|--------------------------------------------------------------------------
	*/
	public function Cetak()
	{
	    /*
	    |--------------------------------------------------------------------------
	    | MEMORY / EXECUTION
	    |--------------------------------------------------------------------------
	    */
	    ini_set(
	        'memory_limit',
	        '1024M'
	    );

	    set_time_limit(0);


	    /*
	    |--------------------------------------------------------------------------
	    | MODE DEBUG
	    |--------------------------------------------------------------------------
	    |
	    | false = generate PDF normal
	    |
	    | true = hanya generate PDF sederhana.
	    |
	    | Kalau true menghasilkan 1 halaman,
	    | berarti engine mPDF normal.
	    |--------------------------------------------------------------------------
	    */
	    $debugSimplePdf = false;


	    /*
	    |--------------------------------------------------------------------------
	    | LOAD MODEL
	    |--------------------------------------------------------------------------
	    */
	    $this->load->model(
	        "User_model"
	    );

	    $this->load->model(
	        "Exam_model"
	    );

	    $this->load->model(
	        "Response_model"
	    );

	    $this->load->model(
	        "Answer_model"
	    );


	    /*
	    |--------------------------------------------------------------------------
	    | PARAMETERS
	    |--------------------------------------------------------------------------
	    */
	    $req =
	        $this->input->get("d");

	    $responseID =
	        $this->input->get("r");

	    $userID =
	        $this->input->get("u");


	    if (
	        empty($req) ||
	        empty($responseID) ||
	        empty($userID)
	    ) {

	        show_error(
	            'Parameter cetak tidak lengkap.',
	            400
	        );

	        return;
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | USER
	    |--------------------------------------------------------------------------
	    */
	    $user =
	        $this->User_model
	            ->get_all_user_id(
	                $userID
	            );


	    if (empty($user)) {

	        show_error(
	            'User tidak ditemukan.',
	            404
	        );

	        return;
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | DATA
	    |--------------------------------------------------------------------------
	    */
	    $data = array();

	    $data["req"] =
	        $req;

	    $data["user"] =
	        $user;


	    /*
	    |--------------------------------------------------------------------------
	    | EXAM
	    |--------------------------------------------------------------------------
	    */
	    $data["request"] =
	        $this->Exam_model
	            ->get_classroom_exam_by_id(
	                $req
	            );


	    if (
	        empty(
	            $data["request"]
	        )
	    ) {

	        show_error(
	            'Data exam tidak ditemukan.',
	            404
	        );

	        return;
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | QUESTION
	    |--------------------------------------------------------------------------
	    */
	    $data["detail"] =
	        $this->Exam_model
	            ->get_exam_questions_by_response(
	                $req,
	                $responseID
	            );


	    /*
	    |--------------------------------------------------------------------------
	    | RESPONSE
	    |--------------------------------------------------------------------------
	    */
	    $data["taken"] =
	        $this->Response_model
	            ->get_response(
	                $req,
	                $userID
	            );


	    if (
	        empty(
	            $data["taken"]
	        )
	    ) {

	        show_error(
	            'Response tidak ditemukan.',
	            404
	        );

	        return;
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | ANSWERS
	    |--------------------------------------------------------------------------
	    */
	    $data["answers"] =
	        $this->Response_model
	            ->get_response_detail_new(
	                $req,
	                $responseID,
	                $userID
	            );


	    /*
	    |--------------------------------------------------------------------------
	    | REPORT
	    |--------------------------------------------------------------------------
	    */
	    $data["report"] =
	        $this->Response_model
	            ->get_report(
	                $responseID
	            );


	    /*
	    |--------------------------------------------------------------------------
	    | RESPONSE LIST
	    |--------------------------------------------------------------------------
	    */
	    $responseList =
	        $this->Response_model
	            ->get_response_detail2_new(
	                $req,
	                $responseID,
	                $userID
	            );


	    /*
	    |--------------------------------------------------------------------------
	    | PREPARE DETAIL
	    |--------------------------------------------------------------------------
	    */
	    $detail =
	        array();

	    $result =
	        array();


	    foreach (
	        (array)$data["detail"]
	        as $q
	    ) {

	        if (
	            !isset(
	                $q->questionID
	            )
	        ) {
	            continue;
	        }

	        $detail[
	            $q->questionID
	        ] = array();
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | USER RESPONSE
	    |--------------------------------------------------------------------------
	    */
	    foreach (
	        (array)$responseList
	        as $resp
	    ) {

	        if (
	            !isset(
	                $resp->questionID
	            )
	        ) {
	            continue;
	        }


	        if (
	            !isset(
	                $detail[
	                    $resp->questionID
	                ]
	            )
	        ) {

	            $detail[
	                $resp->questionID
	            ] = array();
	        }


	        $detail[
	            $resp->questionID
	        ][] =
	            isset(
	                $resp->answers
	            )
	                ? $resp->answers
	                : null;
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | CHECK RIGHT ANSWER
	    |--------------------------------------------------------------------------
	    */
	    foreach (
	        $detail
	        as $key => $value
	    ) {

	        $rightAns =
	            $this->Answer_model
	                ->get_right_answer_by_question(
	                    $key
	                );


	        if (
	            !is_array(
	                $rightAns
	            )
	        ) {

	            $rightAns =
	                array();
	        }


	        $flag = false;


	        if (
	            count(
	                $detail[$key]
	            ) > 0
	            &&
	            count(
	                $detail[$key]
	            ) ==
	            count(
	                $rightAns
	            )
	        ) {

	            $flag = true;


	            foreach (
	                $detail[$key]
	                as $ans
	            ) {

	                if (
	                    !in_array(
	                        $ans,
	                        $rightAns
	                    )
	                ) {

	                    $flag =
	                        false;

	                    break;
	                }
	            }
	        }


	        $result[$key] =
	            array(

	                "flag" =>
	                    $flag
	                        ? 1
	                        : 0,

	                "ans" =>
	                    $rightAns
	            );
	    }


	    $data["result"] =
	        json_encode(
	            $result
	        );


	    /*
	    |--------------------------------------------------------------------------
	    | NORMALIZE DESCRIPTION
	    |--------------------------------------------------------------------------
	    */
	    if (
	        isset(
	            $data["request"]
	                ->description2
	        )
	    ) {

	        $data["request"]
	            ->description2 =
	            $this->normalizeHtmlForMpdf(
	                $data["request"]
	                    ->description2
	            );
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | NORMALIZE QUESTIONS
	    |--------------------------------------------------------------------------
	    */
	    foreach (
	        $data["detail"]
	        as &$question
	    ) {

	        /*
	        |--------------------------------------------------------------------------
	        | QUESTION TEXT
	        |--------------------------------------------------------------------------
	        */
	        if (
	            isset(
	                $question
	                    ->questionText
	            )
	        ) {

	            $question
	                ->questionText =
	                $this->normalizeHtmlForMpdf(
	                    $question
	                        ->questionText
	                );
	        }


	        /*
	        |--------------------------------------------------------------------------
	        | QUESTION ANSWERS
	        |--------------------------------------------------------------------------
	        */
	        if (
	            isset(
	                $question->answers
	            )
	            &&
	            is_array(
	                $question->answers
	            )
	        ) {

	            foreach (
	                $question->answers
	                as &$answer
	            ) {

	                if (
	                    isset(
	                        $answer
	                            ->answerText
	                    )
	                ) {

	                    $answer
	                        ->answerText =
	                        $this->normalizeHtmlForMpdf(
	                            $answer
	                                ->answerText
	                        );
	                }
	            }

	            unset(
	                $answer
	            );
	        }
	    }

	    unset(
	        $question
	    );


	    /*
	    |--------------------------------------------------------------------------
	    | PDF FLAG
	    |--------------------------------------------------------------------------
	    */
	    $data["is_pdf"] =
	        true;


	    /*
	    |--------------------------------------------------------------------------
	    | RENDER VIEW
	    |--------------------------------------------------------------------------
	    */
	    $html =
	        $this->load->view(
	            "Print_result_view",
	            $data,
	            true
	        );


	    /*
	    |--------------------------------------------------------------------------
	    | DOWNLOAD DIRECTORY
	    |--------------------------------------------------------------------------
	    */
	    $downloadDir =
	        FCPATH .
	        'uploads/downloads/';


	    if (
	        !is_dir(
	            $downloadDir
	        )
	    ) {

	        if (
	            !mkdir(
	                $downloadDir,
	                0775,
	                true
	            )
	        ) {

	            show_error(
	                'Folder download tidak dapat dibuat.',
	                500
	            );

	            return;
	        }
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | MPDF TEMP
	    |--------------------------------------------------------------------------
	    */
	    $tempDir =
	        APPPATH .
	        'cache/mpdf/';


	    if (
	        !is_dir(
	            $tempDir
	        )
	    ) {

	        @mkdir(
	            $tempDir,
	            0775,
	            true
	        );
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | FILE NAME
	    |--------------------------------------------------------------------------
	    */
	    $examTitle =
	        !empty(
	            $data["taken"]
	                ->examTitle
	        )
	            ? $data["taken"]
	                ->examTitle
	            : 'assessment';


	    $employeeName =
	        !empty(
	            $user
	                ->employee_name
	        )
	            ? $user
	                ->employee_name
	            : 'peserta';


	    $examTitle =
	        $this->safePdfFilename(
	            $examTitle
	        );


	    $employeeName =
	        $this->safePdfFilename(
	            $employeeName
	        );


	    if (
	        $examTitle === ''
	    ) {

	        $examTitle =
	            'assessment';
	    }


	    if (
	        $employeeName === ''
	    ) {

	        $employeeName =
	            'peserta';
	    }


	    $filename =
	        $examTitle .
	        '_' .
	        $employeeName .
	        '.pdf';


	    $relativePath =
	        'uploads/downloads/' .
	        $filename;


	    $absolutePath =
	        FCPATH .
	        $relativePath;


	    /*
	    |--------------------------------------------------------------------------
	    | MPDF
	    |--------------------------------------------------------------------------
	    */
	    try {

	        $mpdf =
	            new \Mpdf\Mpdf(
	                array(

	                    'mode' =>
	                        'utf-8',

	                    'format' =>
	                        'A4',

	                    'orientation' =>
	                        'P',

	                    'margin_left' =>
	                        12,

	                    'margin_right' =>
	                        12,

	                    'margin_top' =>
	                        12,

	                    'margin_bottom' =>
	                        12,

	                    'margin_header' =>
	                        0,

	                    'margin_footer' =>
	                        0,

	                    'tempDir' =>
	                        $tempDir
	                )
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | META
	        |--------------------------------------------------------------------------
	        */
	        $mpdf->SetTitle(
	            $examTitle
	        );


	        $mpdf->SetAuthor(
	            defined(
	                'APP_NAME'
	            )
	                ? APP_NAME
	                : 'Assessment'
	        );


	        /*
	        |--------------------------------------------------------------------------
	        | TABLE CONFIG
	        |--------------------------------------------------------------------------
	        |
	        | PENTING:
	        |
	        | Jangan gunakan:
	        |
	        | $mpdf->simpleTables = true;
	        | $mpdf->packTableData = true;
	        |
	        |--------------------------------------------------------------------------
	        */
	        $mpdf
	            ->shrink_tables_to_fit =
	            1;


	        /*
	        |--------------------------------------------------------------------------
	        | SIMPLE DEBUG
	        |--------------------------------------------------------------------------
	        */
	        if (
	            $debugSimplePdf
	        ) {

	            $testHtml = '

	                <h1>
	                    TEST MPDF
	                </h1>

	                <p>
	                    Ini adalah test PDF sederhana.
	                </p>

	                <p>
	                    Jika hasil ini hanya 1 halaman,
	                    berarti engine mPDF normal.
	                </p>

	            ';


	            $mpdf->WriteHTML(
	                $testHtml,
	                \Mpdf\HTMLParserMode::HTML_BODY
	            );


	            $mpdf->Output(
	                $absolutePath,
	                \Mpdf\Output\Destination::FILE
	            );


	            echo base_url(
	                $relativePath
	            );

	            return;
	        }


	        /*
	        |--------------------------------------------------------------------------
	        | PDF CSS
	        |--------------------------------------------------------------------------
	        |
	        | CSS dibuat khusus untuk mPDF.
	        |
	        |--------------------------------------------------------------------------
	        */
	        $pdfCss = '

	            body {

	                font-family:
	                    Arial,
	                    Helvetica,
	                    sans-serif;

	                font-size:
	                    10pt;

	                line-height:
	                    1.35;

	                color:
	                    #253241;
	            }


	            .sheet {

	                margin:
	                    0;

	                padding:
	                    0;
	            }


	            .page-head {

	                padding-bottom:
	                    8px;

	                border-bottom:
	                    2px solid #1598d4;

	                margin-bottom:
	                    10px;
	            }


	            .page-head h1 {

	                margin:
	                    0 0 3px 0;

	                font-size:
	                    18pt;

	                color:
	                    #127bad;
	            }


	            .subtitle {

	                font-size:
	                    9pt;

	                color:
	                    #596779;
	            }


	            .section-title {

	                margin:
	                    12px 0 7px 0;

	                padding-bottom:
	                    4px;

	                font-size:
	                    12pt;

	                color:
	                    #174767;

	                border-bottom:
	                    1px solid #cbddea;
	            }


	            .meta {

	                border-collapse:
	                    collapse;

	                margin-bottom:
	                    8px;
	            }


	            .meta th,
	            .meta td {

	                padding:
	                    5px 7px;

	                border-bottom:
	                    1px solid #e5edf4;

	                text-align:
	                    left;

	                vertical-align:
	                    top;
	            }


	            .meta th {

	                background:
	                    #f5f9fc;

	                font-weight:
	                    bold;
	            }


	            .guide {

	                margin:
	                    8px 0;

	                padding:
	                    8px;

	                background:
	                    #f5f9fc;

	                border-left:
	                    3px solid #1598d4;
	            }


	            .guide-label {

	                font-weight:
	                    bold;

	                margin-bottom:
	                    4px;
	            }


	            .question {

	                margin:
	                    0 0 10px 0;

	                padding:
	                    0 0 8px 0;
	            }


	            .question-head {

	                font-weight:
	                    bold;

	                color:
	                    #134b70;

	                margin-bottom:
	                    6px;
	            }


	            .question-number {

	                font-weight:
	                    bold;
	            }


	            .question-content {

	                margin:
	                    0;

	                padding:
	                    0;
	            }


	            .question-content p,
	            .guide-content p,
	            .answer-content p {

	                margin-top:
	                    0;

	                margin-bottom:
	                    5px;
	            }


	            .question-content h1,
	            .guide-content h1 {

	                font-size:
	                    14pt;

	                margin:
	                    10px 0 5px 0;
	            }


	            .question-content h2,
	            .guide-content h2 {

	                font-size:
	                    12pt;

	                margin:
	                    9px 0 5px 0;
	            }


	            .question-content h3,
	            .guide-content h3 {

	                font-size:
	                    11pt;

	                margin:
	                    8px 0 4px 0;
	            }


	            .question-content ul,
	            .question-content ol,
	            .guide-content ul,
	            .guide-content ol {

	                margin-top:
	                    4px;

	                margin-bottom:
	                    6px;

	                padding-left:
	                    18px;
	            }


	            table {

	                border-collapse:
	                    collapse;

	                margin-top:
	                    5px;

	                margin-bottom:
	                    5px;

	                font-size:
	                    8pt;
	            }


	            table th,
	            table td {

	                border:
	                    1px solid #999999;

	                padding:
	                    3px;

	                vertical-align:
	                    top;
	            }


	            table th {

	                font-weight:
	                    bold;

	                background:
	                    #eeeeee;
	            }


	            table p {

	                margin:
	                    0;

	                padding:
	                    0;
	            }


	            .answer-label {

	                margin-top:
	                    8px;

	                margin-bottom:
	                    4px;

	                font-weight:
	                    bold;

	                color:
	                    #174767;
	            }


	            .answer-content {

	                padding:
	                    6px;

	                border:
	                    1px solid #dce6ee;

	                margin-bottom:
	                    5px;
	            }


	            .choice {

	                padding:
	                    5px;

	                margin-bottom:
	                    4px;

	                border:
	                    1px solid #dae5ed;
	            }


	            .choice.selected {

	                background:
	                    #f0f7ff;
	            }


	            .choice.correct {

	                background:
	                    #eefbf4;
	            }


	            .choice.selected.wrong {

	                background:
	                    #fff3f3;
	            }

	        ';


	        /*
	        |--------------------------------------------------------------------------
	        | WRITE CSS
	        |--------------------------------------------------------------------------
	        */
	        $mpdf->WriteHTML(
	            $pdfCss,
	            \Mpdf\HTMLParserMode::HEADER_CSS
	        );


	        /*
	        |--------------------------------------------------------------------------
	        | GET BODY ONLY
	        |--------------------------------------------------------------------------
	        */
	        if (
	            preg_match(
	                '/<body[^>]*>(.*?)<\/body>/is',
	                $html,
	                $match
	            )
	        ) {

	            $bodyHtml =
	                $match[1];

	        } else {

	            $bodyHtml =
	                $html;
	        }


	        /*
	        |--------------------------------------------------------------------------
	        | REMOVE SCRIPT
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '#<script\b[^>]*>.*?</script>#is',
	                '',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | REMOVE STYLE
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '#<style\b[^>]*>.*?</style>#is',
	                '',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | MAIN -> DIV
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '/<main\b([^>]*)>/i',
	                '<div$1>',
	                $bodyHtml
	            );


	        $bodyHtml =
	            preg_replace(
	                '/<\/main>/i',
	                '</div>',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | REMOVE WIDTH 100%
	        |--------------------------------------------------------------------------
	        |
	        | HTML final yang Albert kirim masih memiliki
	        | width:100% pada table.
	        |
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '/(?:^|;)\s*width\s*:\s*100%\s*;?/i',
	                ';',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | REMOVE BORDER COLLAPSE INLINE
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '/(?:^|;)\s*border-collapse\s*:\s*collapse\s*;?/i',
	                ';',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | REMOVE EMPTY STYLE
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '/\sstyle\s*=\s*["\']\s*;?\s*["\']/i',
	                '',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | CLEAN EMPTY PARAGRAPH
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '/(?:<p[^>]*>\s*(?:&nbsp;|\xC2\xA0|\s)*<\/p>\s*){3,}/i',
	                '<p>&nbsp;</p>',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | CLEAN BR
	        |--------------------------------------------------------------------------
	        */
	        $bodyHtml =
	            preg_replace(
	                '/(?:<br\s*\/?>\s*){4,}/i',
	                '<br><br>',
	                $bodyHtml
	            );


	        /*
	        |--------------------------------------------------------------------------
	        | SAVE DEBUG HTML
	        |--------------------------------------------------------------------------
	        |
	        | File ini adalah HTML yang BENAR-BENAR
	        | dikirim ke mPDF.
	        |
	        |--------------------------------------------------------------------------
	        */
	        file_put_contents(
	            $downloadDir .
	            'debug_body_mpdf.html',
	            $bodyHtml
	        );


	        /*
	        |--------------------------------------------------------------------------
	        | DEBUG INFO
	        |--------------------------------------------------------------------------
	        */
	        file_put_contents(
	            $downloadDir .
	            'debug_mpdf_info.txt',

	            "PHP VERSION: " .
	            PHP_VERSION .
	            PHP_EOL .

	            "HTML LENGTH: " .
	            strlen(
	                $bodyHtml
	            ) .
	            PHP_EOL .

	            "QUESTION COUNT: " .
	            count(
	                (array)$data["detail"]
	            ) .
	            PHP_EOL .

	            "TABLE COUNT: " .
	            substr_count(
	                strtolower(
	                    $bodyHtml
	                ),
	                '<table'
	            ) .
	            PHP_EOL .

	            "TR COUNT: " .
	            substr_count(
	                strtolower(
	                    $bodyHtml
	                ),
	                '<tr'
	            ) .
	            PHP_EOL
	        );


	        /*
	        |--------------------------------------------------------------------------
	        | WRITE BODY
	        |--------------------------------------------------------------------------
	        */
	        $mpdf->WriteHTML(
	            $bodyHtml,
	            \Mpdf\HTMLParserMode::HTML_BODY
	        );


	        /*
	        |--------------------------------------------------------------------------
	        | OUTPUT
	        |--------------------------------------------------------------------------
	        */
	        $mpdf->Output(
	            $absolutePath,
	            \Mpdf\Output\Destination::FILE
	        );

	    } catch (
	        \Throwable $e
	    ) {

	        /*
	        |--------------------------------------------------------------------------
	        | LOG ERROR
	        |--------------------------------------------------------------------------
	        */
	        log_message(
	            'error',

	            'MPDF ERROR: ' .
	            $e->getMessage() .
	            ' FILE: ' .
	            $e->getFile() .
	            ' LINE: ' .
	            $e->getLine()
	        );


	        show_error(

	            'Gagal membuat PDF:<br><br>' .

	            htmlspecialchars(
	                $e->getMessage(),
	                ENT_QUOTES,
	                'UTF-8'
	            ),

	            500
	        );

	        return;
	    }


	    /*
	    |--------------------------------------------------------------------------
	    | UPDATE REPORT PATH
	    |--------------------------------------------------------------------------
	    */
	    $dataResponse =
	        array(

	            "reportPath" =>
	                $relativePath
	        );


	    $this->Response_model
	        ->update_classroom_exam_response(
	            $responseID,
	            $dataResponse
	        );


	    /*
	    |--------------------------------------------------------------------------
	    | RETURN URL
	    |--------------------------------------------------------------------------
	    */
	    // echo base_url(
	    //     $relativePath
	    // );
	    echo 0;
	}


	// public function Cetak()
	// {
	// 	$this->load->model("User_model");
	// 	$this->load->model("Exam_model");
	// 	$this->load->model("Response_model");
	// 	$this->load->model("Answer_model");
	// 	$data = array();

	// 	$req = $this->input->get("d");
	// 	$responseID = $this->input->get("r");
	// 	$userID = $this->input->get("u");
	// 	$data["req"] = $req;
	// 	$user = $this->User_model->get_all_user_id($userID);
	// 	$data["request"] = $this->Exam_model->get_classroom_exam_by_id($req);
	// 	$data["detail"] = $this->Exam_model->get_exam_questions_by_response($req, $responseID);
	// 	$data['taken'] = $this->Response_model->get_response($req, $userID);
	// 	$data['answers'] = $this->Response_model->get_response_detail_new($req, $responseID, $userID);
	// 	$data['report'] = $this->Response_model->get_report($responseID);

	// 	$responseList = $this->Response_model->get_response_detail2_new($req, $responseID, $userID);
	// 	$detail = array();
	// 	$result = array();

	// 	foreach ($data['detail'] as $q) {
	// 		$detail[$q->questionID] = array();
	// 	} 

	// 	foreach ($responseList as $resp) {
	// 		if (!isset($detail[$resp->questionID])) {
	// 			$detail[$resp->questionID] = array();
	// 		}
	// 		array_push($detail[$resp->questionID], $resp->answers);
	// 	}
		
	// 	foreach ($detail as $key => $value) {
			
	// 		$rightAns = $this->Answer_model->get_right_answer_by_question($key);
			
	// 		if (sizeof($detail[$key]) > 0 && sizeof($detail[$key]) == sizeof($rightAns))
	// 		{
	// 			$flag = true;
	// 			foreach ($detail[$key] as $ans)
	// 			{
	// 				if (!in_array($ans, $rightAns)) {
	// 					$flag = false;
	// 					break;
	// 				}
	// 			}
	// 		} else 
	// 			$flag = false;

	// 		$result[$key] = array("flag" => ($flag ? 1 : 0), "ans" => $rightAns);
	// 	}

	// 	$data['result'] = json_encode($result);

	// 	$html = $this->load->view("Print_result_view", $data, true);

	// 	// echo $html;

	// 	$mpdf = new \Mpdf\Mpdf();
	// 	$mpdf->WriteHTML($html);
	// 	$mpdf->Output('uploads/downloads/'.$data['taken']->examTitle.'_'.$user->employee_name.'.pdf','F');
		

	// 	$dataResponse = array("reportPath" => 'uploads/downloads/'.$data['taken']->examTitle.'_'.$user->employee_name.'.pdf');
	// 	$this->Response_model->update_classroom_exam_response($responseID, $dataResponse);
		
	// 	echo base_url().'uploads/downloads/'.$data['taken']->examTitle.'_'.$user->employee_name.'.pdf';
	// }

	public function ExportCetak()
	{
		$this->load->model("Response_model");

		// Get Parameter
		$classID = $this->input->get("classID");

		// Create Directory
		$zipnm = "zip_".time();
		if (!is_dir("./uploads/".$zipnm))
		{
			mkdir("./uploads/".$zipnm, 0777, true);
		}
		

		$responses = $this->Response_model->get_all_report_path_list($classID);
		copy("./uploads/answer/empty.txt", "./uploads/".$zipnm."/empty.txt");
		foreach ($responses as $r) {
			if (file_exists("./".$r->reportPath)) {
				copy("./".$r->reportPath, "./uploads/".$zipnm."/".$r->examTitle."_".$r->employee_name.".pdf");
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

		echo "./uploads/".$zipnm.".zip";
	}

	public function ExportSpecial()
	{
		$this->load->model("Response_model");

		// Get Parameter
		$classID = $this->input->get("classID");

		// Create Directory
		$zipnm = "zip_".time();
		if (!is_dir("./uploads/".$zipnm))
		{
			mkdir("./uploads/".$zipnm, 0777, true);
		}
		

		$responses = $this->Response_model->get_all_special_report_path_list($classID);
		copy("./uploads/answer/empty.txt", "./uploads/".$zipnm."/empty.txt");
		foreach ($responses as $r) {
			if (file_exists("./".$r->reportPath)) {
				copy("./".$r->reportPath, "./uploads/".$zipnm."/".strtoupper($r->method)."_".$r->employee_name.".pdf");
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

		echo "./uploads/".$zipnm.".zip";
	}
}