<?php
class Student_M extends CI_Model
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

    public function getAnnouncements()
    {
        $student = $this->getUser();
        // return $this->db->where(array('institute_id' => $student['institute_id'], 'class' => $student['class'], 'section' => $student['section']))->get('institute_announcements')->result_array();

        return $this->db->query("SELECT a.*,b.readed from institute_announcements as a left join 
                                institute_announcements_status as b on a.id = b.announcement_id and b.user_id = {$student['id']} 
                                where a.institute_id = {$student['institute_id']} and a.class = {$student['class']} 
                                and a.section = '{$student["section"]}' and publish = 1 order by id desc")->result_array();
    }

    public function getAnnouncement($id)
    {
        $student = $this->getUser();
        return $this->db->where(
            array(
                'id' => $id,
                'institute_id' => $student['institute_id'],
                'class' => $student['class'],
                'section' => $student['section'],
                'publish' => 1
            )
        )->get('institute_announcements')->row_array();
    }

    public function readAnnouncement($id)
    {
        $student = $this->getUser();
        $this->db->where(
            array('announcement_id' => $id, 'user_id' => $student['id'])
        )->get('institute_announcements_status')->row_array();


        log_message('error', $this->db->affected_rows());

        if ($this->db->affected_rows() < 1)
            $this->db->insert('institute_announcements_status', array('announcement_id' => $id, 'user_id' => $student['id'], 'readed' => 1));
    }
}
