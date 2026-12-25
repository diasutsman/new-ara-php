<?php

class Custom_CI_Controller extends CI_Controller
{
	function __construct($login = true)
	{
		parent::__construct();

		if ($login === true) {
			if ($this->session->userdata("username") == "" || $this->session->userdata("username") == null) {
				redirect(site_url("login"));
			}
		} else if ($login === false) {
			if ($this->session->userdata("username") != "" && $this->session->userdata("username") != null) {
				redirect(site_url("home"));
			}
		}
		// If $login === null, do not perform any redirection (suitable for dual-purpose or public controllers).
	}

	public function crawlSMTP($url, $sender, $name, $to, $subject, $content)
    {
        $data = array('sender' => $sender, 'name' => $name, 'sender' => $sender, "to" => $to, "subject" => $subject, "message" => $content);

        // use key 'http' even if you send the request to https://...
        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data)
            )
        );
        $context  = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        if ($result === FALSE) { 
            echo "Error";
            var_dump($result); 
        }
    }

	function isNull($x) {
		return ($x == null || $x == "") ? "-" : $x;
	}

	function formatFileName($x) {
		return str_replace($x, " ","_");
	}

	public function getWeekDay()
	{
		$w = date('w');
		$days = array('Minggu', 'Senin', 'Selasa', 'Rabu','Kamis','Jumat', 'Sabtu');
		return $days[$w];
	}

	public function getMonth($x)
	{
		$month = array("Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");

		return $month[$x-1];
	}

	public function send_email($sender, $name, $to, $subject, $message) {

		$data = array('sender' => $sender, 'name' => $name, "to" => $to, "subject" => $subject, "message" => $message);

        // use key 'http' even if you send the request to https://...
        $options = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data)
            )
        );
        $context  = stream_context_create($options);
        $result = file_get_contents($this->config->item("smtp_url"), false, $context);
        if ($result === FALSE) { 
            echo "Error";
            var_dump($result); 
        }
        return $result;
	}

	public function send_sms($phone, $message) {

		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => 'https://websms.co.id/api/smsgateway-vip?token='.$this->config->item("api_token").'&to='.$phone.'&msg='.urlencode(htmlentities($message)),
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => '',
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 0,
		  CURLOPT_FOLLOWLOCATION => true,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => 'GET',
		));

		$response = curl_exec($curl);

		curl_close($curl);

        return $response;
	}

	//Generate Random String
	public function generate_random($len,$type="alnum")
	{
		$str="";
		for ($i=0;$i<$len;$i++)
		{
			if ($type=="alnum")
			{
				if ($i%2==0)
					$str.=chr(mt_rand(48,57));
				else
				{
					if (mt_rand(0,2)==0)
						$str.=chr(mt_rand(65,91));
					else
						$str.=chr(mt_rand(97,122));
				}
			}
			else if ($type=="alpha")
			{
				if (mt_rand(0,2)==0)
					$str.=chr(mt_rand(65,91));
				else
					$str.=chr(mt_rand(97,122));
			}
			else if ($type=="numeric")
			{
				$str.=chr(mt_rand(48,57));
			}
		}
		return $str;
	}

	public function formatDate($x)
	{
		return date('d',strtotime($x)).' '.$this->getMonth(date('m',strtotime($x))).' '.date('Y',strtotime($x));
	}

	function penyebut($nilai) {
		$nilai = abs($nilai);
		$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = $this->penyebut($nilai - 10). " belas";
		} else if ($nilai < 100) {
			$temp = $this->penyebut($nilai/10)." puluh". $this->penyebut($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " seratus" . $this->penyebut($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = $this->penyebut($nilai/100) . " ratus" . $this->penyebut($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " seribu" . $this->penyebut($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = $this->penyebut($nilai/1000) . " ribu" . $this->penyebut($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = $this->penyebut($nilai/1000000) . " juta" . $this->penyebut($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = $this->penyebut($nilai/1000000000) . " milyar" . $this->penyebut(fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = $this->penyebut($nilai/1000000000000) . " trilyun" . $this->penyebut(fmod($nilai,1000000000000));
		}     
		return $temp;
	}
 
	function terbilang($nilai) {
		if($nilai<0) {
			$hasil = "minus ". trim($this->penyebut($nilai));
		} else {
			$hasil = trim($this->penyebut($nilai));
		}     		
		return $hasil;
	}
	
}