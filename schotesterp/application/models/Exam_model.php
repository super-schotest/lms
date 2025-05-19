<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Exam_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    /**
     * This funtion takes id as a parameter and will fetch the record.
     * If id is not provided, then it will fetch all the records form the table.
     * @param int $id
     * @return mixed
     */
    public function get($id = null) {
        $this->db->select()->from('exams');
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

    public function get_class_section_id($class_id = null,$section_id = null) {
        $this->db->select()->from('class_sections');
            $this->db->where('class_id', $class_id);
              $this->db->where('section_id', $section_id);
              $query = $this->db->get();
            return $query->row_array();

    }

    public function get_subject_list($staff_id = null,$session = null,$class_section_id = null) {
        $this->db->select()->from('teacher_subjects');
        if ($staff_id != null) {
            $this->db->where('teacher_id', $staff_id);
            $this->db->where('class_section_id', $class_section_id);
            $this->db->where('session_id', $session);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($staff_id != null) {
            return $query->result_array();
        } else {
            return $query->result_array();
        }
    }

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('exams');
    }

    /**
     * This function will take the post data passed from the controller
     * If id is present, then it will do an update
     * else an insert. One function doing both add and edit.
     * @param $data
     */
    public function add($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('exams', $data);
        } else {
            $this->db->insert('exams', $data);
            return $this->db->insert_id();
        }
    }

    public function physical_education_grade($id = null) {
    $this->db->select()->from('grading_poimt9');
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

    function add_exam_schedule($data) {
        $this->db->where('exam_id', $data['exam_id']);
        $this->db->where('teacher_subject_id', $data['teacher_subject_id']);
        $q = $this->db->get('exam_schedules');
        if ($q->num_rows() > 0) {
            $result = $q->row_array();
            $this->db->where('id', $result['id']);
            $this->db->update('exam_schedules', $data);
        } else {
            $this->db->insert('exam_schedules', $data);
        }
    }

    public function get_activity($id = null) {
    $this->db->select()->from('activity_point2022');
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
}
