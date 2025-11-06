<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feegroup_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function get($id = null) {
        $this->db->select()->from('fee_groups');
        $this->db->where('is_system', 0);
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
	
	 public function get_fee_setup($id = null) {
		 
		$session_id=$this->setting_model->getCurrentSession();
        
		
		 $query = "SELECT a.* , b.type , c.category FROM feesetup a ,  feetype b, feecategory c WHERE a.fee_type=b.id and a.fee_category=c.id and a.session_id='".$session_id."'";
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
        $query .= " AND b.school_id =" . $school_id;
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
           $query .= " AND b.school_id =" . $school_id;
        } else if( $login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
          $school_id=  $this->staff_model->getSchoolbyRegionalOffice($ro_id);
           $query .= " AND b.school_id IN (" . implode(',', $school_id) . ")";
        } 

        $query = $this->db->query($query);
        return $query->result_array();
    }
	
	 public function get_feereminder_list($id = null) {
		 
		$session_id=$this->setting_model->getCurrentSession();	
		 $query = "SELECT * FROM fee_reminder ";

        $query = $this->db->query($query);
        return $query->result_array();
    }
	
	 public function get_fee_config($id = null) {
		 
		$session_id=$this->setting_model->getCurrentSession();
        
		
		 $query = "select a.*,b.class as class_name, c.section as section_name,d.type from  fee_config a,classes b,sections c, feetype d WHERE a.class=b.id and a.section=c.id and a.fee_type=d.id and a.session_id='".$session_id."'";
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
        $query .= " AND d.school_id =" . $school_id;
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
           $query .= " AND d.school_id =" . $school_id;
        } else if( $login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
          $school_id=  $this->staff_model->getSchoolbyRegionalOffice($ro_id);
           $query .= " AND d.school_id IN (" . implode(',', $school_id) . ")";
        } 

        $query = $this->db->query($query);
        return $query->result_array();
    }
	
	 public function get_fee_setup_by_id($id = null) {
		 
		$session_id=$this->setting_model->getCurrentSession();
        
		
		 $query = "SELECT a.* , b.type , c.category FROM feesetup a ,  feetype b, feecategory c WHERE a.fee_type=b.id and a.fee_category=c.id and a.session_id='".$session_id."' and a.id='$id'";

        $query = $this->db->query($query);
        return $query->result_array();
    }
	
	 public function get_feeconfig_by_id($id = null) {
		 
		$session_id=$this->setting_model->getCurrentSession();
        
		
		 $query = "select a.*,b.class as class_name, c.section as section_name,d.type from  fee_config a,classes b,sections c, feetype d WHERE a.class=b.id and a.section=c.id and a.fee_type=d.id and a.session_id='".$session_id."' and a.id='$id'";

        $query = $this->db->query($query);
        return $query->result_array();
    }
	
	 public function get_fee_category($id = null) {
        $this->db->select()->from('feecategory');
        
		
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

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->where('is_system', 0);
        $this->db->delete('fee_groups');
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
            $this->db->update('fee_groups', $data);
        } else {
            $this->db->insert('fee_groups', $data);
            return $this->db->insert_id();
        }
    }

    public function check_exists($str) {
        $name = $this->security->xss_clean($str);
        $id = $this->input->post('id');
        if (!isset($id)) {
            $id = 0;
        }

        if ($this->check_data_exists($name, $id)) {
            $this->form_validation->set_message('check_exists', 'Record already exists');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    function check_data_exists($name, $id) {
        $this->db->where('name', $name);
        $this->db->where('id !=', $id);

        $query = $this->db->get('fee_groups');
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function checkGroupExistsByName($name) {
        $this->db->where('name', $name);
        $query = $this->db->get('fee_groups');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }

}
