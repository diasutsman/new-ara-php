<?php
require_once "Custom_CI_Controller.php";

class Welcome extends Custom_CI_Controller {

    function __construct()
    {
        parent::__construct(false);
    }

    public function index()
    {
        $this->load->view("Welcome_view");
    }
}
