<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Subject_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get($id = null)
{
    $this->db->select()->from('subjects');

    if ($id != null) {
        $this->db->where('id', $id);
    } else {
        $this->db->order_by("name", "asc");
    }

    // ✅ Safely get the session data
    $admin_session = session_get('admin');
    $login_role = [];

    if (is_array($admin_session) && isset($admin_session['roles']) && is_array($admin_session['roles'])) {
        $login_role = array_keys($admin_session['roles']);
    }

    // ✅ Apply role-based filtering only if we actually have a login role
    if (!empty($login_role)) {
        if ($login_role[0] == "Teacher") {
            if (isset($admin_session['school_id'])) {
                $school_id = $admin_session['school_id'];
                $this->db->where('subjects.school_id', $school_id);
            }

        } elseif ($login_role[0] == "School Admin") {
            if (isset($admin_session['id'])) {
                $school_id = $admin_session['id'];
                $this->db->where('subjects.school_id', $school_id);
            }
        } elseif ($login_role[0] == "Regional Admin") {
            if (isset($admin_session['id'])) {
                $ro_id = $admin_session['id'];
                $school_ids = $this->staff_model->getSchoolbyRegionalOffice($ro_id);
                if (!empty($school_ids)) {
                    $this->db->where_in('subjects.school_id', $school_ids);
                }
            }
        }
    }
    // else: No session found; skip school-based filtering

    $query = $this->db->get();
    return ($id != null) ? $query->row_array() : $query->result_array();
}

    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('subjects');
    }

    public function add($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('subjects', $data);
        } else {
            $this->db->insert('subjects', $data);
            return $this->db->insert_id();
        }
    }

    function check_data_exists($data) {
        $this->db->where('name', $data['name']);
        $this->db->where('school_id', $data['school_id']);
        $query = $this->db->get('subjects');
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function check_code_exists($data) {
        $this->db->where('code', $data['code']);
        $query = $this->db->get('subjects');
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
    public function getSubjectUsingClassSection($school_id, $class_id, $section_id) {
{
    $this->db->select('subjects.* , staff.name as teacher_firstname, staff.surname as teacher_lastname')->from('subjects');
    $this->db->join('teacher_subjects', 'teacher_subjects.subject_id = subjects.id');
    $this->db->join('staff', 'staff.id = teacher_subjects.teacher_id');
    $this->db->join('class_sections', 'class_sections.id = teacher_subjects.class_section_id');
    $this->db->where('class_sections.class_id',$class_id);
    $this->db->where('class_sections.section_id',$section_id);
    $this->db->where('subjects.school_id',$school_id);



    $this->db->order_by("name", "asc");
    

    // ✅ Safely get the session data
    $admin_session = session_get('admin');



    $query = $this->db->get();
    return $query->result_array();
}
}
}