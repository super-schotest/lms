<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Teacher_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get($id = null) {
        $this->db->select()->from('teachers');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }
public function getTeachersByClassSection($school_id, $class_id, $section_id, $session_id)
{
    $this->db->select('
        staff.id,
        staff.name,
        staff.surname,
        GROUP_CONCAT(DISTINCT subjects.name ORDER BY subjects.name SEPARATOR ", ") AS subject_name,
        staff.email,
        staff.contact_no,
        sch_settings.class_teacher
    ');
    $this->db->from('staff');
    $this->db->join('teacher_subjects', 'teacher_subjects.teacher_id = staff.id');
    $this->db->join('class_sections', 'class_sections.id = teacher_subjects.class_section_id');
    $this->db->join('subjects', 'subjects.id = teacher_subjects.subject_id');
    $this->db->join('sch_settings', 'sch_settings.staff_id = staff.id');
    $this->db->where('staff.school_id', $school_id);
    $this->db->where('class_sections.class_id', $class_id);
    $this->db->where('class_sections.section_id', $section_id);
    $this->db->where('teacher_subjects.session_id', $session_id);
    $this->db->group_by('staff.id');
    $this->db->order_by('staff.id', 'asc');

    $query = $this->db->get();
    return $query->result_array();
}


    public function getTeacher($id = null) {
        $this->db->select('teachers.*,users.id as `user_tbl_id`,users.username,users.password as `user_tbl_password`,users.is_active as `user_tbl_active`');
        $this->db->from('teachers');
        $this->db->join('users', 'users.user_id = teachers.id', 'left');
        $this->db->where('users.role', 'teacher');
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function getTeacherByEmail($email = null) {
        $this->db->select('teachers.*,users.id as `user_tbl_id`,users.username,users.password as `user_tbl_password`,users.is_active as `user_tbl_active`');
        $this->db->from('teachers');
        $this->db->join('users', 'users.user_id = teachers.id', 'left');
        $this->db->where('users.role', 'teacher');
        $this->db->where('teachers.email', $email);
        $query = $this->db->get();
        if ($email != null) {
            return $query->row();
        } else {
            return false;
        }
    }

    public function getLibraryTeacher() {
        $login_role = array_keys(session_get('admin')['roles']);
        if ($login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
            $this->db->where('staff.ro_id', $ro_id);
        } else if ($login_role[0] == "School Admin" || $login_role[0] == "Librarian") {
            $school_id = session_get('admin')['id'];
            $this->db->where('staff.school_id', $school_id);
        }
        $this->db->select('staff.*, IFNULL(libarary_members.id,0) as `libarary_member_id`, IFNULL(libarary_members.library_card_no,0) as `library_card_no`')->from('staff');

        $this->db->join('libarary_members', 'libarary_members.member_id = staff.id and libarary_members.member_type = "teacher"', 'left');

        $this->db->order_by('staff.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('teachers');
    }

    public function add($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('teachers', $data);
        } else {
            $this->db->insert('teachers', $data);
            return $this->db->insert_id();
        }
    }

    public function getTotalTeacher() {
        $sql = "SELECT count(*) as `total_teacher` FROM `teachers`";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function searchNameLike($searchterm) {
        $this->db->select('teachers.*')->from('teachers');
        $this->db->group_start();
        $this->db->like('teachers.name', $searchterm);
        $this->db->group_end();
        $this->db->order_by('teachers.id');

        $query = $this->db->get();
        return $query->result_array();
    }

}
