<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
 
class My_Controller extends CI_Controller{
    public function form_learning_to_listen($content, $data = NULL){
		$data['stayingfocused'] = $this->load->view('forms/stayingfocused',$data, TRUE);
        $data['capturingthemessage'] = $this->load->view('forms/capturingthemessage',$data, TRUE);
        $data['helpingthespeakers'] = $this->load->view('forms/helpingthespeakers',$data, TRUE);
        $data['thelisteningmeter'] = $this->load->view('forms/thelisteningmeter',$data, TRUE);
        $data['thelisteningmodel'] = $this->load->view('forms/thelisteningmodel',$data, TRUE);
         
        $this->load->view('forms/'.$content, $data);
    }
    public function form_team_accountability($content, $data = NULL){

        $data['personalresponsibility'] = $this->load->view('forms/personalresponsibility',$data, TRUE);
        $data['accountabilitytotheteam'] = $this->load->view('forms/accountabilitytotheteam',$data, TRUE);
        $data['accountabilitytotheorganization'] = $this->load->view('forms/accountabilitytotheorganization',$data, TRUE);
        $data['accountabilitytocustomers'] = $this->load->view('forms/accountabilitytocustomers',$data, TRUE);
         
        $this->load->view('forms/'.$content, $data);
    }
	

     public function form_learning_to_listen2($content, $data = NULL){
        $data['stayingfocused'] = $this->load->view('forms2/stayingfocused',$data, TRUE);
        $data['capturingthemessage'] = $this->load->view('forms2/capturingthemessage',$data, TRUE);
        $data['helpingthespeakers'] = $this->load->view('forms2/helpingthespeakers',$data, TRUE);
        $data['thelisteningmeter'] = $this->load->view('forms2/thelisteningmeter',$data, TRUE);
        $data['thelisteningmodel'] = $this->load->view('forms2/thelisteningmodel',$data, TRUE);
         
        $html = $this->load->view('forms2/'.$content, $data, true);

        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($html);
        $mpdf->Output('uploads/downloads/LTL_'.$data["users"]->employee_name.'.pdf', 'F');

        echo 0;
    }
    public function form_team_accountability2($content, $data = NULL){

        $data['personalresponsibility'] = $this->load->view('forms2/personalresponsibility',$data, TRUE);
        $data['accountabilitytotheteam'] = $this->load->view('forms2/accountabilitytotheteam',$data, TRUE);
        $data['accountabilitytotheorganization'] = $this->load->view('forms2/accountabilitytotheorganization',$data, TRUE);
        $data['accountabilitytocustomers'] = $this->load->view('forms2/accountabilitytocustomers',$data, TRUE);
         
        $html = $this->load->view('forms2/'.$content, $data, true);

        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($html);
        $mpdf->Output('uploads/downloads/TAA_'.$data["users"]->employee_name.'.pdf', 'F');

        echo 0;
    }
}