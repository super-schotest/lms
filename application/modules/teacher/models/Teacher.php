<?php
class Teacher extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getUser($id = null)
    {
        $id = ($id) ? $id : $this->session->userdata('id');
        return $this->db->where('id', $id)->get('users')->row_array();
    }

    public function getAnnouncementViews($id)
    {
        return $this->db->where('announcement_id', $id)->get('institute_announcements_status')->num_rows();
    }

    public function getAnnouncementStats($id)
    {
        return $this->db->query("SELECT a.*,b.name,b.image,b.roll_no,b.id as user_id from institute_announcements_status as a left join users as b on a.user_id = b.id where a.announcement_id = {$id}")->result_array();
    }

    public function checkUserHasAccess($id)
    {
        $rows = $this->db->where(array('id' => $id, 'user_id' => $this->session->userdata('id')))->get('institute_announcements')->num_rows();
        if ($rows > 0)
            return true;
        else
            return false;
    }

    public function getDescription($id)
    {
        return $this->db->select('des')->where(array('id' => $id, 'user_id' => $this->session->userdata('id')))->get('institute_announcements')->row_array();
    }
}
