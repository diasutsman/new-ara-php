<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Report extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	public function check_exam($req, $responseID, $userID, &$correct)
	{
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");

		$data["detail"] = $this->Exam_model->get_simple_exam_questions_by_response($req, $responseID);

		$responseList = $this->Response_model->get_response_detail4($responseID);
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

	public function exportCFIT() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);
		$category = $this->Exam_category_model->get_real_one_type_by_group($classID, 'CFIT');
		if ($category != null && $category->dict_categoryID != null) {
			$dictionary = $this->Dictionary_model->get_dict_by_category($category->dict_categoryID);
			$dict_cate = $this->Dictionary_category_model->get_one_by_id($category->dict_categoryID);
		}

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("CFIT");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":H".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAPITULASI CFIT");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("CFIT 1");
		$objSheet->getCell("D5")->setValue("CFIT 2");
		$objSheet->getCell("E5")->setValue("CFIT 3");
		$objSheet->getCell("F5")->setValue("CFIT 4");
		$objSheet->getCell("G5")->setValue("Total CFIT");
		$objSheet->getCell("H5")->setValue("IQ CFIT");
		$objSheet->getStyle("A1:H5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:H5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$cfit_all = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'CFIT');

		foreach ($enrolled as $user) {
			$userID = $user->userID;
			$responseList = $this->Response_model->get_latest_group_response_by_type($userID, $classID, 'CFIT');
			// $responseList = $cfit_all[$userID];
			
			if (sizeof($responseList) > 0)
			{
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

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue((isset($cfitList[0]) ? $cfitList[0]->correct : 0 ));
				$objSheet->getCell("D".$index)->setValue((isset($cfitList[1]) ? $cfitList[1]->correct : 0 ));
				$objSheet->getCell("E".$index)->setValue((isset($cfitList[2]) ? $cfitList[2]->correct : 0 ));
				$objSheet->getCell("F".$index)->setValue((isset($cfitList[3]) ? $cfitList[3]->correct : 0 ));
				$objSheet->getCell("G".$index)->setValue($totalCFIT);
				$objSheet->getCell("H".$index)->setValue(($obj != null) ? strip_tags($obj->description1) : "");
			}
		}

		$objSheet->getStyle("A5:H".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension('G')->setAutoSize(true);
		$objSheet->getColumnDimension('H')->setAutoSize(true);

		// Download Filenya		
		$filename = "cfit-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportGATB() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("GATB");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":H".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAPITULASI GATB");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("GATB 1");
		$objSheet->getCell("D5")->setValue("SS 1");
		$objSheet->getCell("E5")->setValue("GATB 2");
		$objSheet->getCell("F5")->setValue("SS 2");
		$objSheet->getCell("G5")->setValue("CS 2");
		$objSheet->getCell("H5")->setValue("GATB 3");
		$objSheet->getCell("I5")->setValue("SS 3");
		$objSheet->getCell("J5")->setValue("CS 3");
		$objSheet->getCell("K5")->setValue("GATB 4");
		$objSheet->getCell("L5")->setValue("SS 4");
		$objSheet->getCell("M5")->setValue("CS 4");
		$objSheet->getCell("N5")->setValue("IQ GATB");
		$objSheet->getStyle("A1:N5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:N5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$gatb_all1 = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'GATB 1');
		$gatb_all2 = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'GATB 2');
		$gatb_all3 = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'GATB 3');
		$gatb_all4 = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'GATB 4');

		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// GATB
			$gatb1 = (isset($gatb_all1[$userID])) ? $gatb_all1[$userID] : null;
			$gatb2 = (isset($gatb_all2[$userID])) ? $gatb_all2[$userID] : null;
			$gatb3 = (isset($gatb_all3[$userID])) ? $gatb_all3[$userID] : null;
			$gatb4 = (isset($gatb_all4[$userID])) ? $gatb_all4[$userID] : null;
			// $gatb1 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 1');
			// $gatb2 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 2');
			// $gatb3 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 3');
			// $gatb4 = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'GATB 4');

			if ($gatb1 != null && $gatb2 != null && $gatb3 != null && $gatb4 != null)
			{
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

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue($correct1);
				$objSheet->getCell("D".$index)->setValue($rs1);
				$objSheet->getCell("E".$index)->setValue($correct2);
				$objSheet->getCell("F".$index)->setValue($rs2);
				$objSheet->getCell("G".$index)->setValue($cs2);
				$objSheet->getCell("H".$index)->setValue($correct3);
				$objSheet->getCell("I".$index)->setValue($rs3);
				$objSheet->getCell("J".$index)->setValue($cs3);
				$objSheet->getCell("K".$index)->setValue($correct4);
				$objSheet->getCell("L".$index)->setValue($rs4);
				$objSheet->getCell("M".$index)->setValue($cs4);
				$objSheet->getCell("N".$index)->setValue($cs2 + $cs3 + $cs4);
			}
		}

		$objSheet->getStyle("A5:N".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension('G')->setAutoSize(true);
		$objSheet->getColumnDimension('H')->setAutoSize(true);
		$objSheet->getColumnDimension('I')->setAutoSize(true);
		$objSheet->getColumnDimension('J')->setAutoSize(true);
		$objSheet->getColumnDimension('K')->setAutoSize(true);
		$objSheet->getColumnDimension('L')->setAutoSize(true);
		$objSheet->getColumnDimension('M')->setAutoSize(true);
		$objSheet->getColumnDimension('N')->setAutoSize(true);

		// Download Filenya		
		$filename = "gatb-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportMBTI() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("MBTI");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":I".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP MBTI");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("Extrovert");
		$objSheet->getCell("D5")->setValue("Introvert");
		$objSheet->getCell("E5")->setValue("E / I");
		$objSheet->getCell("F5")->setValue("Intuition");
		$objSheet->getCell("G5")->setValue("Sensing");
		$objSheet->getCell("H5")->setValue("N / S");
		$objSheet->getCell("I5")->setValue("Thinking");
		$objSheet->getCell("J5")->setValue("Feeling");
		$objSheet->getCell("K5")->setValue("T / F");
		$objSheet->getCell("L5")->setValue("Perceiving");
		$objSheet->getCell("M5")->setValue("Judging");
		$objSheet->getCell("N5")->setValue("P / J");
		$objSheet->getStyle("A1:N5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:N5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$responses = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'MBTI');
		// $report_all = $this->Response_model->get_report_all($classID, 'MBTI');
		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// MBTI
			$mbti = isset($responses[$userID]) ? $responses[$userID] : null;

			if ($mbti != null)
			{
				$reports = $this->Response_model->get_report2($mbti->responseID);
				// $reports = $report_all[$userID];
				$details = array("E" => 0, "I" => 0, "N" => 0, "S" => 0, "T" => 0, "F" => 0, "P" => 0, "J" => 0);
				foreach ($reports as $value) {
					$details[$value->scoreVal] = $value->jmlScore;
				}

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue($details['E']);
				$objSheet->getCell("D".$index)->setValue($details['I']);
				$objSheet->getCell("E".$index)->setValue(($details['E'] > $details['I']) ? "Extrovert" : "Introvert");
				$objSheet->getCell("F".$index)->setValue($details['N']);
				$objSheet->getCell("G".$index)->setValue($details['S']);
				$objSheet->getCell("H".$index)->setValue(($details['N'] > $details['S']) ? "Intuition" : "Sensing");
				$objSheet->getCell("I".$index)->setValue($details['T']);
				$objSheet->getCell("J".$index)->setValue($details['F']);
				$objSheet->getCell("K".$index)->setValue(($details['T'] > $details['F']) ? "Thinking" : "Feeling");
				$objSheet->getCell("L".$index)->setValue($details['P']);
				$objSheet->getCell("M".$index)->setValue($details['J']);
				$objSheet->getCell("N".$index)->setValue(($details['P'] > $details['J']) ? "Perceiving" : "Judging");
			}
		}

		$objSheet->getStyle("A5:N".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension('G')->setAutoSize(true);
		$objSheet->getColumnDimension('H')->setAutoSize(true);
		$objSheet->getColumnDimension('I')->setAutoSize(true);
		$objSheet->getColumnDimension('J')->setAutoSize(true);
		$objSheet->getColumnDimension('K')->setAutoSize(true);
		$objSheet->getColumnDimension('L')->setAutoSize(true);
		$objSheet->getColumnDimension('M')->setAutoSize(true);
		$objSheet->getColumnDimension('N')->setAutoSize(true);

		// Download Filenya		
		$filename = "mbti-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportTLS() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("TLS");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":H".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP TEAM LEADERSHIP SURVEY");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("Communication");
		$objSheet->getCell("D5")->setValue("Ket Communication");
		$objSheet->getCell("E5")->setValue("Thinking Skills");
		$objSheet->getCell("F5")->setValue("Ket Thinking Skills");
		$objSheet->getCell("G5")->setValue("Administration");
		$objSheet->getCell("H5")->setValue("Ket Administration");
		$objSheet->getCell("I5")->setValue("Influence Skills");
		$objSheet->getCell("J5")->setValue("Ket Influence Skills");
		$objSheet->getCell("K5")->setValue("Interpersonal Skills");
		$objSheet->getCell("L5")->setValue("Ket Interpersonal Skills");
		$objSheet->getCell("M5")->setValue("Change Management");
		$objSheet->getCell("N5")->setValue("Ket Change Management");
		$objSheet->getStyle("A1:N5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:N5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$responses = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'TLS');
		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// TLS
			// $tls = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TLS');
			$tls = isset($responses[$userID]) ? $responses[$userID] : null;
			if ($tls != null)
			{
				$categories = $this->Question_category_model->get_type_by_exam($tls->examID);

				$childs = array();
				foreach ($categories as $category) {
					
					// $reports = $this->Response_model->get_report_category($tls->responseID, $category->categoryID);
					$reports = $this->Response_model->get_report_category2($tls->responseID, $category->categoryID);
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

				$communication = "";
				$thinking_skills = "";
				$administration = "";
				$influence_skills = "";
				$interpersonal_skills = "";
				$change_management = "";
				if ($childs["Communication"] <= 6)
					$communication = "Extremely Low";
				else if ($childs["Communication"] >= 7 && $childs["Communication"] <= 10)
					$communication = "Below Average";
				else if ($childs["Communication"] >= 11 && $childs["Communication"] <= 16)
					$communication = "Average";
				else if ($childs["Communication"] >= 17 && $childs["Communication"] <= 23)
					$communication = "Above Average";
				else if ($childs["Communication"] >= 24)
					$communication = "Extremely High";

				if ($childs["Thinking Skills"] <= 6)
					$thinking_skills = "Extremely Low";
				else if ($childs["Thinking Skills"] >= 7 && $childs["Thinking Skills"] <= 10)
					$thinking_skills = "Below Average";
				else if ($childs["Thinking Skills"] >= 11 && $childs["Thinking Skills"] <= 16)
					$thinking_skills = "Average";
				else if ($childs["Thinking Skills"] >= 17 && $childs["Thinking Skills"] <= 23)
					$thinking_skills = "Above Average";
				else if ($childs["Thinking Skills"] >= 24)
					$thinking_skills = "Extremely High";


				if ($childs["Administration"] <= 6)
					$administration = "Extremely Low";
				else if ($childs["Administration"] >= 7 && $childs["Administration"] <= 10)
					$administration = "Below Average";
				else if ($childs["Administration"] >= 11 && $childs["Administration"] <= 16)
					$administration = "Average";
				else if ($childs["Administration"] >= 17 && $childs["Administration"] <= 23)
					$administration = "Above Average";
				else if ($childs["Administration"] >= 24)
					$administration = "Extremely High";


				if ($childs["Influence Skills"] <= 6)
					$influence_skills = "Extremely Low";
				else if ($childs["Influence Skills"] >= 7 && $childs["Influence Skills"] <= 10)
					$influence_skills = "Below Average";
				else if ($childs["Influence Skills"] >= 11 && $childs["Influence Skills"] <= 16)
					$influence_skills = "Average";
				else if ($childs["Influence Skills"] >= 17 && $childs["Influence Skills"] <= 23)
					$influence_skills = "Above Average";
				else if ($childs["Influence Skills"] >= 24)
					$influence_skills = "Extremely High";


				if ($childs["Interpersonal Skills"] <= 6)
					$interpersonal_skills = "Extremely Low";
				else if ($childs["Interpersonal Skills"] >= 7 && $childs["Interpersonal Skills"] <= 10)
					$interpersonal_skills = "Below Average";
				else if ($childs["Interpersonal Skills"] >= 11 && $childs["Interpersonal Skills"] <= 16)
					$interpersonal_skills = "Average";
				else if ($childs["Interpersonal Skills"] >= 17 && $childs["Interpersonal Skills"] <= 23)
					$interpersonal_skills = "Above Average";
				else if ($childs["Interpersonal Skills"] >= 24)
					$interpersonal_skills = "Extremely High";

				if ($childs["Change Management"] <= 6)
					$change_management = "Extremely Low";
				else if ($childs["Change Management"] >= 7 && $childs["Change Management"] <= 10)
					$change_management = "Below Average";
				else if ($childs["Change Management"] >= 11 && $childs["Change Management"] <= 16)
					$change_management = "Average";
				else if ($childs["Change Management"] >= 17 && $childs["Change Management"] <= 23)
					$change_management = "Above Average";
				else if ($childs["Change Management"] >= 24)
					$change_management = "Extremely High";

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue($childs["Communication"]);
				$objSheet->getCell("D".$index)->setValue($communication);
				$objSheet->getCell("E".$index)->setValue($childs["Thinking Skills"]);
				$objSheet->getCell("F".$index)->setValue($thinking_skills);
				$objSheet->getCell("G".$index)->setValue($childs["Administration"]);
				$objSheet->getCell("H".$index)->setValue($administration);
				$objSheet->getCell("I".$index)->setValue($childs["Influence Skills"]);
				$objSheet->getCell("J".$index)->setValue($influence_skills);
				$objSheet->getCell("K".$index)->setValue($childs["Interpersonal Skills"]);
				$objSheet->getCell("L".$index)->setValue($interpersonal_skills);
				$objSheet->getCell("M".$index)->setValue($childs["Change Management"]);
				$objSheet->getCell("N".$index)->setValue($change_management);
			}
		}

		$objSheet->getStyle("A5:N".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension('G')->setAutoSize(true);
		$objSheet->getColumnDimension('H')->setAutoSize(true);
		$objSheet->getColumnDimension('I')->setAutoSize(true);
		$objSheet->getColumnDimension('J')->setAutoSize(true);
		$objSheet->getColumnDimension('K')->setAutoSize(true);
		$objSheet->getColumnDimension('L')->setAutoSize(true);
		$objSheet->getColumnDimension('M')->setAutoSize(true);
		$objSheet->getColumnDimension('N')->setAutoSize(true);

		// Download Filenya		
		$filename = "tls-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportLSQ() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("LSQ");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":F".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP LEARNING STYLE QUESTIONAIRE");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("Activist");
		$objSheet->getCell("D5")->setValue("Ket Activist");
		$objSheet->getCell("E5")->setValue("Reflector");
		$objSheet->getCell("F5")->setValue("Ket Reflector");
		$objSheet->getCell("G5")->setValue("Theorist");
		$objSheet->getCell("H5")->setValue("Ket Reflector");
		$objSheet->getCell("I5")->setValue("Pragmatist");
		$objSheet->getCell("J5")->setValue("Ket Pragmatist");
		$objSheet->getStyle("A1:J5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:J5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$responses = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'LSQ');
		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// LSQ
			// $lsq = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LSQ');
			$lsq = isset($responses[$userID]) ? $responses[$userID] : null;

			if ($lsq != null)
			{
				// $reports = $this->Response_model->get_report($lsq->responseID);
				$reports = $this->Response_model->get_report2($lsq->responseID);
				$details = array("ACTIVIST" => 0, "REFLECTOR" => 0, "THEORIST" => 0, "PRAGMATIST" => 0);
				foreach ($reports as $value) {
					$details[$value->scoreVal] = $value->jmlScore;
				}

				if ($details['ACTIVIST'] >= 13) {
					$ACTIVIST = "Sangat Kuat";
				} else if ($details['ACTIVIST'] >= 9 && $details['ACTIVIST'] <= 12) {
					$ACTIVIST = "Kuat";
				} else if ($details['ACTIVIST'] >= 6 && $details['ACTIVIST'] <= 8) {
					$ACTIVIST = "Sedang";
				} else if ($details['ACTIVIST'] >= 4 && $details['ACTIVIST'] <= 5) {
					$ACTIVIST = "Lemah";
				} else if ($details['ACTIVIST'] >= 0 && $details['ACTIVIST'] <= 3) {
					$ACTIVIST = "Sangat Lemah";
				}


				if ($details['REFLECTOR'] >= 18) {
					$REFLECTOR = "Sangat Kuat";
				} else if ($details['REFLECTOR'] >= 9 && $details['REFLECTOR'] <= 17) {
					$REFLECTOR = "Kuat";
				} else if ($details['REFLECTOR'] >= 6 && $details['REFLECTOR'] <= 8) {
					$REFLECTOR = "Sedang";
				} else if ($details['REFLECTOR'] >= 4 && $details['REFLECTOR'] <= 5) {
					$REFLECTOR = "Lemah";
				} else if ($details['REFLECTOR'] >= 0 && $details['REFLECTOR'] <= 3) {
					$REFLECTOR = "Sangat Lemah";
				}


				if ($details['THEORIST'] >= 17) {
					$THEORIST = "Sangat Kuat";
				} else if ($details['THEORIST'] >= 15 && $details['THEORIST'] <= 16) {
					$THEORIST = "Kuat";
				} else if ($details['THEORIST'] >= 13 && $details['THEORIST'] <= 14) {
					$THEORIST = "Sedang";
				} else if ($details['THEORIST'] >= 10 && $details['THEORIST'] <= 12) {
					$THEORIST = "Lemah";
				} else if ($details['THEORIST'] >= 0 && $details['THEORIST'] <= 9) {
					$THEORIST = "Sangat Lemah";
				}


				if ($details['PRAGMATIST'] >= 16) {
					$PRAGMATIST = "Sangat Kuat";
				} else if ($details['PRAGMATIST'] >= 15 && $details['PRAGMATIST'] <= 15){
					$PRAGMATIST = "Kuat";
				} else if ($details['PRAGMATIST'] >= 12 && $details['PRAGMATIST'] <= 14) {
					$PRAGMATIST = "Sedang";
				} else if ($details['PRAGMATIST'] >= 9 && $details['PRAGMATIST'] <= 11) {
					$PRAGMATIST = "Lemah";
				} else if ($details['PRAGMATIST'] >= 0 && $details['PRAGMATIST'] <= 8) {
					$PRAGMATIST = "Sangat Lemah";
				}

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue($details['ACTIVIST']);
				$objSheet->getCell("D".$index)->setValue($ACTIVIST);
				$objSheet->getCell("E".$index)->setValue($details['REFLECTOR']);
				$objSheet->getCell("F".$index)->setValue($REFLECTOR);
				$objSheet->getCell("G".$index)->setValue($details['THEORIST']);
				$objSheet->getCell("H".$index)->setValue($REFLECTOR);
				$objSheet->getCell("I".$index)->setValue($details['PRAGMATIST']);
				$objSheet->getCell("J".$index)->setValue($PRAGMATIST);
			}
		}

		$objSheet->getStyle("A5:J".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension("G")->setAutoSize(true);
		$objSheet->getColumnDimension("H")->setAutoSize(true);
		$objSheet->getColumnDimension("I")->setAutoSize(true);
		$objSheet->getColumnDimension("J")->setAutoSize(true);

		// Download Filenya		
		$filename = "lsq-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportPAPI() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("PAPIKOSTICK");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":F".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP PAPIKOSTICK");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("A");
		$objSheet->getCell("D5")->setValue("N");
		$objSheet->getCell("E5")->setValue("G");
		$objSheet->getCell("F5")->setValue("C");
		$objSheet->getCell("G5")->setValue("D");
		$objSheet->getCell("H5")->setValue("R");
		$objSheet->getCell("I5")->setValue("T");
		$objSheet->getCell("J5")->setValue("V");
		$objSheet->getCell("K5")->setValue("W");
		$objSheet->getCell("L5")->setValue("F");
		$objSheet->getCell("M5")->setValue("L");
		$objSheet->getCell("N5")->setValue("P");
		$objSheet->getCell("O5")->setValue("I");
		$objSheet->getCell("P5")->setValue("S");
		$objSheet->getCell("Q5")->setValue("B");
		$objSheet->getCell("R5")->setValue("O");
		$objSheet->getCell("S5")->setValue("X");
		$objSheet->getCell("T5")->setValue("E");
		$objSheet->getCell("U5")->setValue("K");
		$objSheet->getCell("V5")->setValue("Z");
		$objSheet->getStyle("A1:V5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:V5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$responses = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'PAPIKOSTICK');
		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// PAPIKOSTICK
			// $papikostick = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'PAPIKOSTICK');
			$papikostick = isset($responses[$userID]) ? $responses[$userID] : null;

			if ($papikostick != null)
			{
				// $reports = $this->Response_model->get_report($papikostick->responseID);
				$reports = $this->Response_model->get_report2($papikostick->responseID);
				$details = array();
				foreach ($reports as $value) {
					$details[$value->scoreVal] = $value->jmlScore;
				}

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue(!isset($details['A']) ? 0 : $details['A']);
				$objSheet->getCell("D".$index)->setValue(!isset($details['N']) ? 0 : $details['N']);
				$objSheet->getCell("E".$index)->setValue(!isset($details['G']) ? 0 : $details['G']);
				$objSheet->getCell("F".$index)->setValue(!isset($details['C']) ? 0 : $details['C']);
				$objSheet->getCell("G".$index)->setValue(!isset($details['D']) ? 0 : $details['D']);
				$objSheet->getCell("H".$index)->setValue(!isset($details['R']) ? 0 : $details['R']);
				$objSheet->getCell("I".$index)->setValue(!isset($details['T']) ? 0 : $details['T']);
				$objSheet->getCell("J".$index)->setValue(!isset($details['V']) ? 0 : $details['V']);
				$objSheet->getCell("K".$index)->setValue(!isset($details['W']) ? 0 : $details['W']);
				$objSheet->getCell("L".$index)->setValue(!isset($details['F']) ? 0 : $details['F']);
				$objSheet->getCell("M".$index)->setValue(!isset($details['L']) ? 0 : $details['L']);
				$objSheet->getCell("N".$index)->setValue(!isset($details['P']) ? 0 : $details['P']);
				$objSheet->getCell("O".$index)->setValue(!isset($details['I']) ? 0 : $details['I']);
				$objSheet->getCell("P".$index)->setValue(!isset($details['S']) ? 0 : $details['S']);
				$objSheet->getCell("Q".$index)->setValue(!isset($details['B']) ? 0 : $details['B']);
				$objSheet->getCell("R".$index)->setValue(!isset($details['O']) ? 0 : $details['O']);
				$objSheet->getCell("S".$index)->setValue(!isset($details['X']) ? 0 : $details['X']);
				$objSheet->getCell("T".$index)->setValue(!isset($details['E']) ? 0 : $details['E']);
				$objSheet->getCell("U".$index)->setValue(!isset($details['K']) ? 0 : $details['K']);
				$objSheet->getCell("V".$index)->setValue(!isset($details['Z']) ? 0 : $details['Z']);
			}
		}

		$objSheet->getStyle("A5:V".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension("G")->setAutoSize(true);
		$objSheet->getColumnDimension("H")->setAutoSize(true);
		$objSheet->getColumnDimension("I")->setAutoSize(true);
		$objSheet->getColumnDimension("J")->setAutoSize(true);
		$objSheet->getColumnDimension("K")->setAutoSize(true);
		$objSheet->getColumnDimension("L")->setAutoSize(true);
		$objSheet->getColumnDimension("M")->setAutoSize(true);
		$objSheet->getColumnDimension("N")->setAutoSize(true);
		$objSheet->getColumnDimension("O")->setAutoSize(true);
		$objSheet->getColumnDimension("P")->setAutoSize(true);
		$objSheet->getColumnDimension("Q")->setAutoSize(true);
		$objSheet->getColumnDimension("R")->setAutoSize(true);
		$objSheet->getColumnDimension("S")->setAutoSize(true);
		$objSheet->getColumnDimension("T")->setAutoSize(true);
		$objSheet->getColumnDimension("U")->setAutoSize(true);
		$objSheet->getColumnDimension("V")->setAutoSize(true);

		// Download Filenya		
		$filename = "papikostick-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportNSP() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("NSP");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":F".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP NEGOTIATING STYLE");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("Defeat");
		$objSheet->getCell("D5")->setValue("Ket Defeat");
		$objSheet->getCell("E5")->setValue("Collaborate");
		$objSheet->getCell("F5")->setValue("Ket Collaborate");
		$objSheet->getCell("G5")->setValue("Accommodate");
		$objSheet->getCell("H5")->setValue("Ket Accommodate");
		$objSheet->getCell("I5")->setValue("Withdraw");
		$objSheet->getCell("J5")->setValue("Ket Withdraw");
		$objSheet->getCell("K5")->setValue("Compromise");
		$objSheet->getCell("L5")->setValue("Ket Compromise");
		$objSheet->getStyle("A1:L5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:L5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$responses = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'NSP');
		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// NSP
			// $nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'NSP');
			$nsp = isset($responses[$userID]) ? $responses[$userID] : null;
			if ($nsp != null)
			{
				$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);

				$childs = array();
				foreach ($categories as $category) {
					
					// $reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
					$reports = $this->Response_model->get_report_category2($nsp->responseID, $category->categoryID);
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

				$defeat = "";
				$accomodate = "";
				$collaborate = "";
				$withdraw = "";
				$compromise = "";
				if ($childs["Defeat"] <= 11)
					$defeat = "Very Low";
				else if ($childs["Defeat"] >= 12 && $childs["Defeat"] <= 17)
					$defeat = "Low";
				else if ($childs["Defeat"] >= 18 && $childs["Defeat"] <= 23)
					$defeat = "Average";
				else if ($childs["Defeat"] >= 24 && $childs["Defeat"] <= 30)
					$defeat = "High";
				else if ($childs["Defeat"] >= 31)
					$defeat = "Very High";

				if ($childs["Collaborate"] <= 27)
					$collaborate = "Very Low";
				else if ($childs["Collaborate"] >= 28 && $childs["Collaborate"] <= 31)
					$collaborate = "Low";
				else if ($childs["Collaborate"] >= 32 && $childs["Collaborate"] <= 37)
					$collaborate = "Average";
				else if ($childs["Collaborate"] >= 38 && $childs["Collaborate"] <= 41)
					$collaborate = "High";
				else if ($childs["Collaborate"] >= 42)
					$collaborate = "Very High";


				if ($childs["Accommodate"] <= 22)
					$accomodate = "Very Low";
				else if ($childs["Accommodate"] >= 23 && $childs["Accommodate"] <= 28)
					$accomodate = "Low";
				else if ($childs["Accommodate"] >= 29 && $childs["Accommodate"] <= 33)
					$accomodate = "Average";
				else if ($childs["Accommodate"] >= 34 && $childs["Accommodate"] <= 38)
					$accomodate = "High";
				else if ($childs["Accommodate"] >= 39)
					$accomodate = "Very High";


				if ($childs["Withdraw"] <= 13)
					$withdraw = "Very Low";
				else if ($childs["Withdraw"] >= 14 && $childs["Withdraw"] <= 19)
					$withdraw = "Low";
				else if ($childs["Withdraw"] >= 20 && $childs["Withdraw"] <= 25)
					$withdraw = "Average";
				else if ($childs["Withdraw"] >= 26 && $childs["Withdraw"] <= 30)
					$withdraw = "High";
				else if ($childs["Withdraw"] >= 31)
					$withdraw = "Very High";


				if ($childs["Compromise"] <= 19)
					$compromise = "Very Low";
				else if ($childs["Compromise"] >= 20 && $childs["Compromise"] <= 25)
					$compromise = "Low";
				else if ($childs["Compromise"] >= 26 && $childs["Compromise"] <= 30)
					$compromise = "Average";
				else if ($childs["Compromise"] >= 31 && $childs["Compromise"] <= 36)
					$compromise = "High";
				else if ($childs["Compromise"] >= 37)
					$compromise = "Very High";

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue($childs["Defeat"]);
				$objSheet->getCell("D".$index)->setValue($defeat);
				$objSheet->getCell("E".$index)->setValue($childs["Collaborate"]);
				$objSheet->getCell("F".$index)->setValue($collaborate);
				$objSheet->getCell("G".$index)->setValue($childs["Accommodate"]);
				$objSheet->getCell("H".$index)->setValue($accomodate);
				$objSheet->getCell("I".$index)->setValue($childs["Withdraw"]);
				$objSheet->getCell("J".$index)->setValue($withdraw);
				$objSheet->getCell("K".$index)->setValue($childs["Compromise"]);
				$objSheet->getCell("L".$index)->setValue($compromise);
			}
		}

		$objSheet->getStyle("A5:L".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension("G")->setAutoSize(true);
		$objSheet->getColumnDimension("H")->setAutoSize(true);
		$objSheet->getColumnDimension("I")->setAutoSize(true);
		$objSheet->getColumnDimension("J")->setAutoSize(true);
		$objSheet->getColumnDimension("K")->setAutoSize(true);
		$objSheet->getColumnDimension("L")->setAutoSize(true);

		// Download Filenya		
		$filename = "nsp-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportLTL() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("LTL");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":F".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP LEARNING TO LISTEN");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("Staying Focused");
		$objSheet->getCell("D5")->setValue("Ket Staying Focused");
		$objSheet->getCell("E5")->setValue("Capturing the Message");
		$objSheet->getCell("F5")->setValue("Ket Capturing the Message");
		$objSheet->getCell("G5")->setValue("Helping the Speakers");
		$objSheet->getCell("H5")->setValue("Ket Helping the Speakers");
		$objSheet->getStyle("A1:H5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:H5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$responses = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'LTL');
		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// LTL
			// $nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'LTL');
			$nsp = isset($responses[$userID]) ? $responses[$userID] : null;
			if ($nsp != null)
			{
				$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);

				$childs = array();
				foreach ($categories as $category) {
					// $reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
					$reports = $this->Response_model->get_report_category2($nsp->responseID, $category->categoryID);

					// print_r($reports);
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
					// echo "Total ".$category->categoryID." ".$userID." ".$category->categoryNm.": ".$total."<br/>";
					$childs[$category->categoryNm] = $total;
				}

				$staying_focused = "";
				$capturing_message = "";
				$helping_speakers = "";
				if ($childs["Staying Focused"] >= 35)
					$staying_focused = "High";
				else
					$staying_focused = "Low";

				if ($childs["Capturing the Message"] >= 35)
					$capturing_message = "High";
				else
					$capturing_message = "Low";


				if ($childs["Helping the Speakers"] >= 35)
					$helping_speakers = "High";
				else
					$helping_speakers = "Low";


				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue($childs["Staying Focused"]);
				$objSheet->getCell("D".$index)->setValue($staying_focused);
				$objSheet->getCell("E".$index)->setValue($childs["Capturing the Message"]);
				$objSheet->getCell("F".$index)->setValue($capturing_message);
				$objSheet->getCell("G".$index)->setValue($childs["Helping the Speakers"]);
				$objSheet->getCell("H".$index)->setValue($helping_speakers);
			}
		}

		$objSheet->getStyle("A5:H".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension("G")->setAutoSize(true);
		$objSheet->getColumnDimension("H")->setAutoSize(true);

		// Download Filenya		
		$filename = "ltl-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportTA() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->model("Response_model");
		$this->load->model("Exam_category_model");
		$this->load->model("Dictionary_model");
		$this->load->model("Dictionary_category_model");
		$this->load->model("Question_category_model");

		// Get Parameter
		$classID = $this->input->get("classID");
		$classNm = $this->input->get("classNm");

		// CFIT
		$enrolled = $this->Classroom_model->get_enrolled_users($classID);

		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle("TA");


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":F".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP TEAM ACCOUNTABILITY");
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$objSheet->getCell("C5")->setValue("Personal Responsibility");
		$objSheet->getCell("D5")->setValue("Ket Personal Responsibility");
		$objSheet->getCell("E5")->setValue("Accountability to the Team");
		$objSheet->getCell("F5")->setValue("Ket Accountability to the Team");
		$objSheet->getCell("G5")->setValue("Accountability to the Organization");
		$objSheet->getCell("H5")->setValue("Ket Accountability to the Organization");
		$objSheet->getCell("I5")->setValue("Accountability to Customer");
		$objSheet->getCell("J5")->setValue("Ket Accountability to Customer");
		$objSheet->getStyle("A1:J5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:J5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		$responses = $this->Response_model->get_latest_group_response_by_type_latest_all($classID, 'TAA');
		foreach ($enrolled as $user) {
			$userID = $user->userID;
			// LTL
			// $nsp = $this->Response_model->get_latest_group_response_by_type_latest($userID, $classID, 'TAA');
			$nsp = isset($responses[$userID]) ? $responses[$userID] : null;
			if ($nsp != null)
			{
				$categories = $this->Question_category_model->get_type_by_exam($nsp->examID);

				$childs = array();
				foreach ($categories as $category) {
					
					// $reports = $this->Response_model->get_report_category($nsp->responseID, $category->categoryID);
					$reports = $this->Response_model->get_report_category2($nsp->responseID, $category->categoryID);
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

				$personal_responsibility = "";
				$accountability_team = "";
				$accountability_organization = "";
				$accountability_customer = "";
				if($childs["Personal Responsibility"] < 13){
					$personal_responsibility = 'Low';
				} else if($childs["Personal Responsibility"] > 18){
					$personal_responsibility = 'High';
				} else{
					$personal_responsibility = 'Average';
				}

				if($childs["Accountability to the Team"] < 13){
					$accountability_team = 'Low';
				} else if($childs["Accountability to the Team"] > 18){
					$accountability_team = 'High';
				} else{
					$accountability_team = 'Average';
				}

				if($childs["Accountability to the Organization"] < 13){
					$accountability_organization = 'Low';
				} else if($childs["Accountability to the Organization"] > 18){
					$accountability_organization = 'High';
				} else{
					$accountability_organization = 'Average';
				}

				if($childs["Accountability to Customer"] < 13){
					$accountability_customer = 'Low';
				} else if($childs["Accountability to Customer"] > 18){
					$accountability_customer = 'High';
				} else{
					$accountability_customer = 'Average';
				}

				$index++;
				$no++;
				$objSheet->getCell("A".$index)->setValue($no);
				$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
				$objSheet->getCell("C".$index)->setValue($childs["Personal Responsibility"]);
				$objSheet->getCell("D".$index)->setValue($personal_responsibility);
				$objSheet->getCell("E".$index)->setValue($childs["Accountability to the Team"]);
				$objSheet->getCell("F".$index)->setValue($accountability_team);
				$objSheet->getCell("G".$index)->setValue($childs["Accountability to the Organization"]);
				$objSheet->getCell("H".$index)->setValue($accountability_organization);
				$objSheet->getCell("I".$index)->setValue($childs["Accountability to Customer"]);
				$objSheet->getCell("J".$index)->setValue($accountability_customer);
			}
		}

		$objSheet->getStyle("A5:J".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setWidth(22);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension("E")->setAutoSize(true);
		$objSheet->getColumnDimension("F")->setAutoSize(true);
		$objSheet->getColumnDimension("G")->setAutoSize(true);
		$objSheet->getColumnDimension("H")->setAutoSize(true);
		$objSheet->getColumnDimension("I")->setAutoSize(true);
		$objSheet->getColumnDimension("J")->setAutoSize(true);

		// Download Filenya		
		$filename = "ta-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportQuestion() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Question_model");
		$this->load->model("Question_category_model");
		$data = array();

		// Get Parameter
		$examID = $this->input->get("examID");

		$req = $examID;
		$questions = $this->Exam_model->get_all_exam_questions($req);
		$exam = $this->Exam_model->get_classroom_exam_by_id($req);


		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle($exam->examTitle);


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":I".$i);
		}

		$objSheet->getCell("A1")->setValue("DAFTAR PERTANYAAN ".$exam->examTitle);
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($exam->classNm));
		$objSheet->getCell("A5")->setValue("Text Pertanyaan");
		$objSheet->getCell("B5")->setValue("Caption Pertanyaan");
		$objSheet->getCell("C5")->setValue("ID Jenis Pertanyaan");
		$objSheet->getCell("D5")->setValue("Sequence");
		$objSheet->getCell("E5")->setValue("Shuffle Question ?");
		$objSheet->getCell("F5")->setValue("Test Question ?");
		$objSheet->getCell("G5")->setValue("Active");
		$objSheet->getCell("H5")->setValue("Answer A");
		$objSheet->getCell("I5")->setValue("Answer B");
		$objSheet->getCell("J5")->setValue("Answer C");
		$objSheet->getCell("K5")->setValue("Answer D");
		$objSheet->getCell("L5")->setValue("Answer E");
		$objSheet->getCell("M5")->setValue("Answer F");
		$objSheet->getCell("N5")->setValue("Answers");

		$objSheet->getStyle("A1:N5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:N5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		foreach ($questions as $d) {
			$index++;
			$no++;
			$objSheet->getCell("A".$index)->setValue($this->isNull($d->questionText));
			$objSheet->getCell("B".$index)->setValue($this->isNull($d->questionCaption));
			$objSheet->getCell("C".$index)->setValue($this->isNull($d->categoryID));
			$objSheet->getCell("D".$index)->setValue($this->isNull($d->questionSeq));
			$objSheet->getCell("E".$index)->setValue($this->isNull($d->shuffleAnswer == 1 ? 1 : 0));
			$objSheet->getCell("F".$index)->setValue($this->isNull($d->multipleAnswer == 1 ? 1 : 0));
			$objSheet->getCell("G".$index)->setValue($this->isNull($d->active == 1 ? 1 : 0));

			$answers = $this->Question_model->get_answer_by_questions($d->questionID);
			if (sizeof($answers) > 0) {
				$objSheet->getCell("H".$index)->setValue($this->isNull($answers[0]->answerText));
				// if ($answers[0]->isRightAnswer == 1) {
				// 	$objSheet->getStyle('G'.$index)->applyFromArray(
				// 							    array(
				// 							        'fill' => array(
				// 							            'type' => PHPExcel_Style_Fill::FILL_SOLID,
				// 							            'color' => array('rgb' => '00FF00')
				// 							        )
				// 							    )
				// 							);
				// }
			}
			if (sizeof($answers) > 1) {
				$objSheet->getCell("I".$index)->setValue($this->isNull($answers[1]->answerText));
				// if ($answers[1]->isRightAnswer == 1) {
				// 	$objSheet->getStyle('H'.$index)->applyFromArray(
				// 							    array(
				// 							        'fill' => array(
				// 							            'type' => PHPExcel_Style_Fill::FILL_SOLID,
				// 							            'color' => array('rgb' => '00FF00')
				// 							        )
				// 							    )
				// 							);
				// }
			}
			if (sizeof($answers) > 2) {
				$objSheet->getCell("J".$index)->setValue($this->isNull($answers[2]->answerText));
				// if ($answers[2]->isRightAnswer == 1) {
				// 	$objSheet->getStyle('I'.$index)->applyFromArray(
				// 							    array(
				// 							        'fill' => array(
				// 							            'type' => PHPExcel_Style_Fill::FILL_SOLID,
				// 							            'color' => array('rgb' => '00FF00')
				// 							        )
				// 							    )
				// 							);
				// }
			}
			if (sizeof($answers) > 3) {
				$objSheet->getCell("K".$index)->setValue($this->isNull($answers[3]->answerText));
				// if ($answers[3]->isRightAnswer == 1) {
				// 	$objSheet->getStyle('J'.$index)->applyFromArray(
				// 							    array(
				// 							        'fill' => array(
				// 							            'type' => PHPExcel_Style_Fill::FILL_SOLID,
				// 							            'color' => array('rgb' => '00FF00')
				// 							        )
				// 							    )
				// 							);
				// }
			}
			if (sizeof($answers) > 4) {
				$objSheet->getCell("L".$index)->setValue($this->isNull($answers[4]->answerText));
				// if ($answers[4]->isRightAnswer == 1) {
				// 	$objSheet->getStyle('K'.$index)->applyFromArray(
				// 							    array(
				// 							        'fill' => array(
				// 							            'type' => PHPExcel_Style_Fill::FILL_SOLID,
				// 							            'color' => array('rgb' => '00FF00')
				// 							        )
				// 							    )
				// 							);
				// }
			}
			if (sizeof($answers) > 5) {
				$objSheet->getCell("M".$index)->setValue($this->isNull($answers[5]->answerText));
				// if ($answers[5]->isRightAnswer == 1) {
				// 	$objSheet->getStyle('L'.$index)->applyFromArray(
				// 							    array(
				// 							        'fill' => array(
				// 							            'type' => PHPExcel_Style_Fill::FILL_SOLID,
				// 							            'color' => array('rgb' => '00FF00')
				// 							        )
				// 							    )
				// 							);
				// }
			}
			if (isset($answers[0]) && $answers[0]->isRightAnswer == 1) 
				$objSheet->getCell("N".$index)->setValue("A");
			else if (isset($answers[1]) && $answers[1]->isRightAnswer == 1) 
				$objSheet->getCell("N".$index)->setValue("B");
			else if (isset($answers[2]) && $answers[2]->isRightAnswer == 1) 
				$objSheet->getCell("N".$index)->setValue("C");
			else if (isset($answers[3]) && $answers[3]->isRightAnswer == 1) 
				$objSheet->getCell("N".$index)->setValue("D");
			else if (isset($answers[4]) && $answers[4]->isRightAnswer == 1) 
				$objSheet->getCell("N".$index)->setValue("E");
			else if (isset($answers[5]) && $answers[5]->isRightAnswer == 1) 
				$objSheet->getCell("N".$index)->setValue("F");
		}

		$objSheet->getStyle("A5:N".$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setAutoSize(true);
		$objSheet->getColumnDimension('B')->setAutoSize(true);
		$objSheet->getColumnDimension('C')->setAutoSize(true);
		$objSheet->getColumnDimension('D')->setAutoSize(true);
		$objSheet->getColumnDimension('E')->setAutoSize(true);
		$objSheet->getColumnDimension('F')->setAutoSize(true);
		$objSheet->getColumnDimension('G')->setAutoSize(true);
		$objSheet->getColumnDimension('H')->setAutoSize(true);
		$objSheet->getColumnDimension('I')->setAutoSize(true);
		$objSheet->getColumnDimension('J')->setAutoSize(true);
		$objSheet->getColumnDimension('K')->setAutoSize(true);
		$objSheet->getColumnDimension('L')->setAutoSize(true);
		$objSheet->getColumnDimension('M')->setAutoSize(true);
		$objSheet->getColumnDimension('N')->setAutoSize(true);

		// foreach ($detail as $question) :
		// 	$col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		//     $objSheet->getColumnDimension($col)->setAutoSize(true);
		//     $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		// endforeach;

		// Download Filenya		
		$filename = "question-list-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportResult() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$this->load->model("Question_category_model");
		$data = array();

		// Get Parameter
		$examID = $this->input->get("examID");

		$req = $examID;
		$exam = $this->Exam_model->get_classroom_exam_by_id($req);
		$users = $this->User_model->get_all_peserta_enroll($exam->classID);		// }
		$detail = $this->Exam_model->get_all_exam_questions2($req);
		$answers = $this->Response_model->get_all_response_detail_plain($req);


		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle($exam->examTitle);


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":I".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP ".$exam->examTitle);
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($exam->classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");
	    $oldColumnIndex = $columnIndex;

	    foreach ($detail as $question) :
	      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
	      $objSheet->getCell($col."5")->setValue("No. ".$question->questionSeq);
	      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
	    endforeach;
		$objSheet->getStyle("A1:".$col."5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:".$col."5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		foreach ($users as $user) {
			$userID = $user->userID;
			$index++;
			$no++;
			$objSheet->getCell("A".$index)->setValue($no);
			$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
			$columnIndex = PHPExcel_Cell::columnIndexFromString("B");

		    foreach ($detail as $question) :
		      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		      if (isset($answers[$user->userID][$question->questionID]))
		      	$objSheet->getCell($col.$index)->setValue(strip_tags($answers[$user->userID][$question->questionID]->scoreVal));
		      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		    endforeach;
		}

		$objSheet->getStyle("A5:".$col.$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setAutoSize(true);
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");

		// foreach ($detail as $question) :
		// 	$col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		//     $objSheet->getColumnDimension($col)->setAutoSize(true);
		//     $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		// endforeach;

		// Download Filenya		
		$filename = "result-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportResult2() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$this->load->model("Question_category_model");
		$data = array();

		// Get Parameter
		$examID = $this->input->get("examID");

		$req = $examID;
		$exam = $this->Exam_model->get_classroom_exam_by_id($req);
		$users = $this->User_model->get_all_peserta_enroll($exam->classID);		// }
		$detail = $this->Exam_model->get_all_exam_questions2($req);
		$answers = $this->Response_model->get_all_response_detail_plain($req);


		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle($exam->examTitle);


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":I".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP ".$exam->examTitle);
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($exam->classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");
	    $oldColumnIndex = $columnIndex;
	    $col = "B";
	    foreach ($detail as $question) :
	      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
	      $objSheet->getCell($col."5")->setValue("No. ".$question->questionSeq);
	      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
	    endforeach;
		$objSheet->getStyle("A1:".$col."5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:".$col."5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		foreach ($users as $user) {
			$userID = $user->userID;
			$index++;
			$no++;
			$objSheet->getCell("A".$index)->setValue($no);
			$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
			$columnIndex = PHPExcel_Cell::columnIndexFromString("B");

		    foreach ($detail as $question) :
		      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		      if (isset($answers[$user->userID][$question->questionID]))
		      	$objSheet->getCell($col.$index)->setValue(strip_tags($answers[$user->userID][$question->questionID]->answerText));
		      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		    endforeach;
		}

		$objSheet->getStyle("A5:".$col.$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setAutoSize(true);
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");

		// foreach ($detail as $question) :
		// 	$col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		//     $objSheet->getColumnDimension($col)->setAutoSize(true);
		//     $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		// endforeach;

		// Download Filenya		
		$filename = "result-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportResult4() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$this->load->model("Question_category_model");
		$data = array();

		// Get Parameter
		$examID = $this->input->get("examID");

		$req = $examID;
		$exam = $this->Exam_model->get_classroom_exam_by_id($req);
		$users = $this->User_model->get_all_peserta_enroll($exam->classID);		// }
		$detail = $this->Exam_model->get_all_exam_questions2($req);
		$answers = $this->Response_model->get_all_response_detail_plain($req);


		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle($exam->examTitle);


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":I".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP ".$exam->examTitle);
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($exam->classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");
	    $oldColumnIndex = $columnIndex;

	    foreach ($detail as $question) :
	      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
	      $objSheet->getCell($col."5")->setValue("No. ".$question->questionSeq);
	      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
	    endforeach;
		$objSheet->getStyle("A1:".$col."5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:".$col."5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		foreach ($users as $user) {
			$userID = $user->userID;
			$index++;
			$no++;
			$objSheet->getCell("A".$index)->setValue($no);
			$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
			$columnIndex = PHPExcel_Cell::columnIndexFromString("B");

		    foreach ($detail as $question) :
		      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		      if (isset($answers[$user->userID][$question->questionID]))
		      	$objSheet->getCell($col.$index)->setValue(strip_tags($answers[$user->userID][$question->questionID]->scoreInt));
		      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		    endforeach;
		}

		$objSheet->getStyle("A5:".$col.$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setAutoSize(true);
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");

		// foreach ($detail as $question) :
		// 	$col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		//     $objSheet->getColumnDimension($col)->setAutoSize(true);
		//     $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		// endforeach;

		// Download Filenya		
		$filename = "result-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}

	public function exportResult3() {
		$this->load->library("PHPExcel/Classes/PHPExcel");
		$this->load->model("User_model");
		$this->load->model("Exam_model");
		$this->load->model("Response_model");
		$this->load->model("Answer_model");
		$this->load->model("Question_category_model");
		$data = array();

		// Get Parameter
		$examID = $this->input->get("examID");

		$req = $examID;
		$exam = $this->Exam_model->get_classroom_exam_by_id($req);
		$users = $this->User_model->get_all_peserta_enroll($exam->classID);		// }
		$detail = $this->Exam_model->get_all_exam_questions2($req);
		$answers = $this->Response_model->get_all_response_detail_plain_array($req);


		$PHPExcel = new PHPExcel;
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, "Excel2007");
		//$PHPExcel->setActiveSheetIndex(0);
		$objSheet = $PHPExcel->getActiveSheet();
		$objSheet->setTitle($exam->examTitle);


		for($i = 1; $i <= 3; $i++) {
			$objSheet->mergeCells("A".$i.":I".$i);
		}

		$objSheet->getCell("A1")->setValue("LAPORAN REKAP ".$exam->examTitle);
		$objSheet->getCell("A2")->setValue("KELAS : ".strtoupper($exam->classNm));
		$objSheet->getCell("A5")->setValue("No.");
		$objSheet->getCell("B5")->setValue("Nama Peserta");
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");
	    $oldColumnIndex = $columnIndex;

	    $no = 1;
	    foreach ($detail as $question) :
	      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
	      $objSheet->getCell($col."5")->setValue("No. ".$no);
	      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
	      $no++;
	    endforeach;
		$objSheet->getStyle("A1:".$col."5")->getFont()->setBold(true);
		$style = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
		// Set Border
		$styleArray = array(
	          'borders' => array(
	              'allborders' => array(
	                  'style' => PHPExcel_Style_Border::BORDER_THIN
	              )
	          )
	      );

		$objSheet->getStyle("A1:".$col."5")->applyFromArray($style);
		$index = 5;
		$no = 0;

		foreach ($users as $user) {
			$userID = $user->userID;
			$index++;
			$no++;
			$objSheet->getCell("A".$index)->setValue($no);
			$objSheet->getCell("B".$index)->setValue($this->isNull($user->employee_name));
			$columnIndex = PHPExcel_Cell::columnIndexFromString("B");


		    foreach ($detail as $question) :
		      $col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		      if (isset($answers[$user->userID][$question->questionID])) {
		      	$rightAns = $this->Answer_model->get_right_answer_by_question($question->questionID);
		      	$ans = $answers[$user->userID][$question->questionID];
		      	$right = 0;
		      	foreach ($ans as $a) {
		      		if ($a != null && in_array($a->answerID, $rightAns))
		      			$right++;
		      	}

		      	if ($right == sizeof($rightAns))
		      		$objSheet->getCell($col.$index)->setValue("Benar");
			    else
			    	$objSheet->getCell($col.$index)->setValue("Salah");
		      } else
		      	$objSheet->getCell($col.$index)->setValue("-");
		      $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		    endforeach;
		}

		$objSheet->getStyle("A5:".$col.$index)->applyFromArray($styleArray);
		
		// Set Dimension
		$objSheet->getColumnDimension('A')->setWidth(5);
		$objSheet->getColumnDimension('B')->setAutoSize(true);
		$columnIndex = PHPExcel_Cell::columnIndexFromString("B");

		// foreach ($detail as $question) :
		// 	$col = PHPExcel_Cell::stringFromColumnIndex($columnIndex);
		//     $objSheet->getColumnDimension($col)->setAutoSize(true);
		//     $columnIndex = PHPExcel_Cell::columnIndexFromString($col);
		// endforeach;

		// Download Filenya		
		$filename = "result-report-".date('dmY').".xlsx";
		$objWriter->save('./dist/download/'.$filename);
		redirect(base_url()."dist/download/".$filename);
	}
}