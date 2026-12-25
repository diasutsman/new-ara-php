<?php

class Notification extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Notification_model');
    }

    public function ajax_list()
    {
        $userID = $this->session->userdata('userID');

        echo json_encode(
            $this->Notification_model->get_notification($userID)
        );
    }

    public function unread_count()
    {
        $userID = $this->session->userdata('userID');

        echo json_encode([
            'count'=>$this->Notification_model->get_unread_count($userID)
        ]);
    }

    public function mark_read()
    {
        $notifUserID = $this->input->post('notifUserID');

        $this->Notification_model->mark_read($notifUserID);

        echo json_encode([
            'success'=>true
        ]);
    }

    public function mark_all_read()
    {
        $userID = $this->session->userdata('userID');

        $this->Notification_model->mark_all_read($userID);

        echo json_encode([
            'success'=>true
        ]);
    }
}