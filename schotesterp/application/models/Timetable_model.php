<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Timetable_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('timetables');
    }

    public function add($data) {
        if (($data['id']) != 0) {
            $this->db->where('id', $data['id']);
            $this->db->update('timetables', $data);
        } else {
            $this->db->insert('timetables', $data);
            return $this->db->insert_id();
        }
    }

    public function add_chapter($data) {
        if (($data['id']) != 0) {
            $this->db->where('id', $data['id']);
            $this->db->update('chapter', $data);
        } else {
            $this->db->insert('chapter', $data);
            return $this->db->insert_id();
        }
    }

    public function add_content($data) {
        if (($data['id']) != 0) {
            $this->db->where('id', $data['id']);
            $this->db->update('digital_content', $data);
        } else {
            $this->db->insert('digital_content', $data);
            return $this->db->insert_id();
        }
    }

    public function get($data) {
        $query = $this->db->get_where('timetables', $data);
        return $query->result_array();
    }
 public function getTimetablesBySubjectIds($teacherSubjectIds) {
        // If no subject IDs are provided, return an empty array to prevent an empty WHERE IN clause.
        if (empty($teacherSubjectIds)) {
            return [];
        }

        // Use where_in to fetch all records where 'teacher_subject_id' is in the provided list.
        $this->db->where_in('teacher_subject_id', $teacherSubjectIds);

        // Execute the query on the 'timetables' table.
        $query = $this->db->get('timetables');

        // Return the results as an array of associative arrays.
        return $query->result_array();
    }
	//=======================old erp module=========================
	//=======================old erp module=========================
	//=======================old erp module=========================
	//=======================old erp module=========================
	//=======================old erp module=========================
	//=======================old erp module=========================
	//=======================old erp module=========================

	public function get_yearly($data) {
        $query = $this->db->get_where('early_timetable', $data);
        return $query->result_array();
    }

	 public function earlyadd($data) {
        if (($data['id']) != 0) {
            $this->db->where('id', $data['id']);
            $this->db->update('early_timetable', $data); // update the record
        } else {
            $this->db->insert('early_timetable', $data); // insert new record
            return $this->db->insert_id();
        }
    }

}
