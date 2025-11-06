<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feetype_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get($id = null) {
        $this->db->select()->from('feetype');
        $this->db->where('is_system', 0);
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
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
        $this->db->where('feetype.school_id', $school_id);
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
            $this->db->where('feetype.school_id', $school_id);
        } else if( $login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
          $school_id=  $this->staff_model->getSchoolbyRegionalOffice($ro_id);
          $this->db->where_in('feetype.school_id', $school_id);
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }
   
   
   public function get_advance_salary_list() {

       $sql="select sum(a.amount) as total, a.staff_id ,b.name,b.surname from advance_salery a, staff b where a.staff_id=b.id  and a.txn_type='paid' GROUP by a.staff_id";
	    $query = $this->db->query($sql);
		
		 return $query->result_array();
       
	  // echo $this->db->last_query();
       
    }
	
	public function get_advance_salary_by_id($id) {

       $sql="select sum(a.amount) as total, a.staff_id ,b.name,b.surname from advance_salery a, staff b where a.staff_id='$id' and  a.staff_id=b.id  and a.txn_type='paid' GROUP by a.staff_id";
	    $query = $this->db->query($sql);
		
		$result = $query->row();
		 if(!empty($result))
		 {
			 return $result->total; 
		 }
		 else
		 {
			 return 0;
		 }
       
	  // echo $this->db->last_query();
       
    }
	
	 public function get_advance_salary_adjust_record($id) {

     $sql="select sum(a.amount) as total from advance_salery a, staff b where  a.staff_id='$id' and  a.staff_id=b.id and a.txn_type='adjust'  GROUP by a.staff_id";
	    $query = $this->db->query($sql);
		 
		
		 $result= $query->row();
		 if(!empty($result))
		 {
			 return $result->total; 
		 }
		 else
		 {
			 return 0;
		 }
		
       
	  // echo $this->db->last_query();
       
    }
	
	
	public function get_staff_list() {

       $sql="select * from staff";
	    $query = $this->db->query($sql);
		
		 return $query->result_array();
       
	  // echo $this->db->last_query();
       
    }
    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->where('is_system', 0);
        $this->db->delete('feetype');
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
            $this->db->update('feetype', $data);
        } else {
            $this->db->insert('feetype', $data);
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
        $this->db->where('type', $name);
        $this->db->where('id !=', $id);

        $query = $this->db->get('feetype');
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function checkFeetypeByName($name) {
        $this->db->where('type', $name);


        $query = $this->db->get('feetype');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }

}
