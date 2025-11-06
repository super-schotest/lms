<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Class_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * This funtion takes id as a parameter and will fetch the record.
     * If id is not provided, then it will fetch all the records form the table.
     * @param int $id
     * @return mixed
     */
    public function get($id = null, $classteacher = null) {

        $userdata = $this->customlib->getUserData();
		/*echo "<pre>";
		print_r($userdata);
		echo "</pre>";die();*/
		if(!empty($userdata["role_id"]))
		{
        $role_id = $userdata["role_id"];
		}
        $carray = array();

        if (isset($role_id) && ($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")) {
            if ($classteacher == 'yes') {

                $classlist = $this->customlib->getclassteacher($userdata["id"]);
            } else {

                $classlist = $this->customlib->getClassbyteacher($userdata["id"]);
            }
        } else {

            $this->db->select()->from('classes');
            if ($id != null) {
                $this->db->where('id', $id);
            } else {
                $this->db->order_by('id');
            }
              $login_role = array_keys(session_get('admin')['roles']);

        if ($login_role[0] == "Teacher") {
            $school_id = session_get('admin')['school_id'];
            $this->db->where('classes.school_id', $school_id);
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
            $this->db->where('classes.school_id', $school_id);
        } else if ($login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
            $school_ids = $this->staff_model->getSchoolbyRegionalOffice($ro_id);
            $this->db->where_in('classes.school_id', $school_ids);
        }
            $query = $this->db->get();
            if ($id != null) {
                $classlist = $query->row_array();
            } else {
                $classlist = $query->result_array();
            }
        }

        return $classlist;
    }

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->trans_begin();
        $this->db->where('id', $id);
        $this->db->delete('classes'); //class record delete.

        $this->db->where('class_id', $id);
        $this->db->delete('class_sections'); //class_sections record delete.

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
        return TRUE;
    }


     //-----------------birthday student-------------
	 public function get_birthday() {
		 $current_session=$this->current_session;
		$date=date("Y-m-d");
        $current_date=date("Y-m-d", strtotime( $date));
        $sql = "SELECT a.* ,b.student_id,b.session_id,b.class_id,b.section_id , c.class ,d.section from students a, student_session b , classes c , sections d where a.id=b.student_id and b.session_id='".$current_session."' and c.id=b.class_id and d.id=b.section_id and DATE_FORMAT(a.dob, '%c-%d') = DATE_FORMAT('".$current_date."', '%c-%d')"; 
        $query = $this->db->query($sql);
		/*echo "<pre>";
		print_r($query->result());
		echo "</pre>";die();*/
        return $query->result();
		
    }
    
	
	//-----------------birthday student-------------
	 public function get_absentees() {
		 
		$date=date("Y-m-d");
        
        $sql = "SELECT a.student_session_id ,b.student_id, c.firstname,c.lastname,c.mobileno,c.email from student_attendences a, student_session b , students c  where a.date='$date' and a.attendence_type_id=4 and a.student_session_id= b.id and b.student_id= c.id"; 
        $query = $this->db->query($sql);
		/*echo "<pre>";
		print_r($query->result());
		echo "</pre>";die();*/
        return $query->result();
		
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
            $this->db->update('classes', $data);
        } else {
            $this->db->insert('classes', $data);
        }
    }

    function check_data_exists($data) {
        $this->db->where('class', $data);

        $query = $this->db->get('classes');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }

    public function class_exists($str) {

        $class = $this->security->xss_clean($str);
        $res = $this->check_data_exists($class);

        if ($res) {
            $pre_class_id = $this->input->post('pre_class_id');
            if (isset($pre_class_id)) {
                if ($res->id == $pre_class_id) {
                    return TRUE;
                }
            }
            $this->form_validation->set_message('class_exists', 'Record already exists');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function getClassTeacher() {

        $login_role = array_keys(session_get('admin')['roles']);
        if ($login_role[0] == "Teacher") {
            $school_id = session_get('admin')['school_id'];
            $this->db->where('staff.school_id', $school_id);
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
            $this->db->where('staff.school_id', $school_id);
        }else if ($login_role[0] == "Regional Admin") {
                $ro_id = session_get('admin')['id'];
                $this->db->where('staff.ro_id', $ro_id);
        }
        $query = $this->db->select('staff.*,class_teacher.id as ctid,classes.class,classes.id as class_id,sections.id as section_id,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->group_by("class_teacher.class_id, class_teacher.section_id")->get("class_teacher");
       
	  // echo $this->db->last_query();
        return $query->result_array();
    }

}
