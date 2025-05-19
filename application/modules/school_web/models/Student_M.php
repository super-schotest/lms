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
        // return $this->db->where(array('school_id' => $student['school_id'], 'class' => $student['class'], 'section' => $student['section']))->get('school_announcements')->result_array();

        return $this->db->query("SELECT a.*,b.readed from school_announcements as a left join 
                                user_announcement_status as b on a.id = b.announcement_id and b.user_id = {$student['id']} 
                                where a.school_id = {$student['school_id']} and a.class = {$student['class']} 
                                and a.section = '{$student["section"]}' and publish = 1 order by id desc")->result_array();
    }

    public function getAnnouncement($id)
    {
        $student = $this->getUser();
        return $this->db->where(
            array(
                'id' => $id,
                'school_id' => $student['school_id'],
                'class' => $student['class'],
                'section' => $student['section'],
                'publish' => 1
            )
        )->get('school_announcements')->row_array();
    }

    public function readAnnouncement($id)
    {
        $student = $this->getUser();
        $this->db->where(
            array('announcement_id' => $id, 'user_id' => $student['id'])
        )->get('user_announcement_status')->row_array();

        if ($this->db->affected_rows() == 0)
            $this->db->insert('user_announcement_status', array('announcement_id' => $id, 'user_id' => $student['id'], 'readed' => 1));
    }
}
