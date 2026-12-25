<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Services extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");
	}

	public function get_unblast_sms(){
		$this->load->model("Blast_model");

		header('Content-Type: application/json');

		$blastList = $this->Blast_model->get_all_unblast_sms();

		// Update All to has sent
		$dataToUpdate = array("has_sent" => 1);
		$this->Blast_model->update_unblast($dataToUpdate);

		$data = array("data" => $blastList,
					  "err_code" => 200,
					  "err_msg" => "");
		echo json_encode($data);
	}
}