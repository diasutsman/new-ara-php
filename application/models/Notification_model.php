<?php

class Notification_model extends CI_Model
{
    public function get_unread_count($userID)
    {
        return $this->db
            ->where('userID',$userID)
            ->where('is_read',0)
            ->count_all_results('notification_user');
    }

    public function get_notification($userID,$limit=20)
    {
        return $this->db
            ->select("
                nu.notifUserID,
                nu.is_read,
                nu.read_date,
                n.notifID,
                n.title,
                n.description,
                n.url,
                n.notif_type,
                n.created_date
            ")
            ->from('notification_user nu')
            ->join('notification n','nu.notifID=n.notifID')
            ->where('nu.userID',$userID)
            ->order_by('n.created_date','DESC')
            ->limit($limit)
            ->get()
            ->result();
    }

    public function mark_read($notifUserID)
    {
        return $this->db
            ->where('notifUserID',$notifUserID)
            ->update('notification_user',[
                'is_read'=>1,
                'read_date'=>date('Y-m-d H:i:s')
            ]);
    }

    public function mark_all_read($userID)
    {
        return $this->db
            ->where('userID',$userID)
            ->where('is_read',0)
            ->update('notification_user',[
                'is_read'=>1,
                'read_date'=>date('Y-m-d H:i:s')
            ]);
    }

    public function create_notification(
        $title,
        $desc,
        $type,
        $url,
        $users=[]
    )
    {
        $this->db->insert('notification',[
            'title'=>$title,
            'description'=>$desc,
            'notif_type'=>$type,
            'url'=>$url
        ]);

        $notifID = $this->db->insert_id();

        foreach($users as $userID)
        {
            $this->db->insert('notification_user',[
                'notifID'=>$notifID,
                'userID'=>$userID
            ]);
        }

        return $notifID;
    }
}