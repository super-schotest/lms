<?php
class Blog extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getLikeStatus($id)
    {
        $data =  $this->db->where(array(
            'user_id' => $this->session->userdata('id'),
            'blog_id' => $id
        ))->get('blog_likes_dislikes')->row_array();

        return $data['status'];
    }
}
