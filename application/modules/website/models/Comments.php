<?php
class Comments extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function userData($id)
    {
        $user = $this->db->select('name,school_name')->where('id', $id)->get('users')->row_array();
        $user['name'] = ($user['name']) ? $user['name'] : $user['school_name'];
        return $user;
    }

    public function getComments($page_id)
    {
        return $this->db->order_by('id', 'DESC')->where(array(
            'page_id' => $page_id,
            'status' => 1
        ))->get('comments')->result_array();
    }

    public function getSubComments($parent_id)
    {
        return $this->db->order_by('id', 'DESC')->where(array(
            'parent_id' => $parent_id,
            'status' => 1
        ))->get('sub_comments')->result_array();
    }

    public function getUserLikeStatus($id, $type)
    {
        $like =  $this->db->where(array(
            'user_id' => $this->session->userdata('id'),
            'comment_id' => $id,
            'comment_type' => $type
        ))->get('comment_likes')->row_array();

        if ($like['comment_id'] == $id)
            return true;
        else
            return false;
    }

    public function getUserReportStatus($id, $type)
    {
        $report =  $this->db->where(array(
            'user_id' => $this->session->userdata('id'),
            'comment_id' => $id,
            'comment_type' => $type
        ))->get('comment_reports')->row_array();

        if ($report['comment_id'] == $id)
            return true;
        else
            return false;
    }

    public function userImage($user_id){
        $user_img = $this->db->select('image')->where('id', $user_id)->get('users')->row_array()['image'];
        if ($user_img) {
            switch ($this->session->userdata('level')) {
                case 1:
                    $url = 'assets/uploads/schools/';
                    break;
                case 2:
                    $url = '';
                    break;
                case 3:
                    $url = 'assets/uploads/bde/';
                    break;
                case 4:
                    $url = '';
                    break;
                case 5:
                    $url = '';
                    break;
                case 6:
                    $url = '';
                    break;
                case 7:
                    $url = '';
                    break;
                case 8:
                    $url = '';
                    break;
            }
        }

        return ($user_img) ? base_url($url . $user_img) : base_url('assets/images/website/user_1.png');
    }
}
