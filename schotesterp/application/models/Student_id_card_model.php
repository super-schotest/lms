<?php

class Student_id_card_model extends CI_model {

    public function idcardlist() {
        $this->db->select('*');
        $this->db->from('id_card');
        $admin = session_get('admin');
        $student = session_get('student');
        if (!empty($admin) && !empty($admin['roles'])) {
            $login_role = array_keys($admin['roles']);
        } elseif (!empty($student) && isset($student['role'])) {
            $login_role = $student['role'];
        } else {
            $login_role = null; // Or some sensible default
        }
        if ($login_role[0] == "Teacher") {
            $school_id = session_get('admin')['school_id'];
        $this->db->where('id_card.school_id', $school_id);
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
            $this->db->where('id_card.school_id', $school_id);
        } else if( $login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
          $school_id=  $this->staff_model->getSchoolbyRegionalOffice($ro_id);
          $this->db->where_in('id_card.school_id', $school_id);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function addidcard($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('id_card', $data);

        } else {
            $this->db->insert('id_card', $data);

            return $this->db->insert_id();
        }
    }

    public function idcardbyid($id) {
        $this->db->select('*');
        $this->db->from('id_card');
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function get($id) {
        $this->db->select('*');
        $this->db->from('id_card');
        $this->db->where('status = 1');
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->result();
    }

    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('id_card');
    }

}

?>