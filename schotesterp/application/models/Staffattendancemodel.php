<?php

class Staffattendancemodel extends CI_Model {

    function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
        $this->current_date = $this->setting_model->getDateYmd();
    }

    public function get($id = null)
    {
        $login_role = array_keys(session_get('admin')['roles']);
         $s_id = session_get('admin')['id'];
        //  print_r($s_id);
        //  die();
        if ($login_role[0] !== "Teacher") {
            $this->db->select()->join("staff", "staff.id = staff_attendance.staff_id",'Right')->from('staff_attendance');
            $this->db->where("staff.is_active", 1);
            
            $this->db->where("staff.school_id",$s_id);
            if ($id != null) {
                $this->db->where('staff_attendance.id', $id);
            } else {
                $this->db->order_by('staff_attendance.id');
            }
        } else {
            $s_id = session_get('admin')['id'];
            $staff = $this->staff_model->getAll($s_id);
            $this->db->select()->join("staff", "staff.id = staff_attendance.staff_id")->from('staff_attendance');
            $employee_id = $staff['employee_id'];
            $this->db->where("staff.is_active", 1);
            $this->db->where("staff.employee_id", $employee_id);
            if ($id != null) {
                $this->db->where('staff_attendance.id', $id);
                
            } else {
                $this->db->order_by('staff_attendance.id');
            }
        }
        $query = $this->db->get();
        // print_r($this->db->last_query());
        // die();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    public function getUserType() {

        $query = $this->db->query("select distinct user_type from staff where is_active = 1");

        return $query->result_array();
    }

    public function get_attendance_data($id) {

        $query = $this->db->query("select a.* , b.type  from staff_attendance a, staff_attendance_type b where a.staff_attendance_type_id=b.id and  staff_id = '$id' order by a.date desc");

        return $query->result_array();
    }

    public function get_today_attendance_data($id,$date) {

        $query = $this->db->query("select a.* , b.type  from staff_attendance a, staff_attendance_type b where a.staff_attendance_type_id=b.id and  staff_id = '$id' and date='$date'");

        return $query->num_rows();
    }

    public function searchAttendenceUserType($user_type, $date) {
        $login_role = array_keys(session_get('admin')['roles']);
        if ($login_role[0] !== "Teacher") {
        if ($user_type == "select") {

            $query = $this->db->query("select staff_attendance.id, staff_attendance.staff_attendance_type_id,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date,staff.id as staff_id from staff left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " where staff.is_active = 1 and staff.school_id = " . session_get('admin')['id']);
        } else {
 
            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " where roles.name = '" . $user_type . "' and staff.is_active = 1 and staff.school_id = " . session_get('admin')['id']);
        }
    }
    else
    {
        $s_id = session_get('admin')['id'];
            $staff = $this->staff_model->getAll($s_id);
            $employee_id = $staff['employee_id'];
            // $this->db->where("staff.employee_id", $employee_id);
        if ($user_type == "select") {

            $query = $this->db->query("select staff_attendance.id, staff_attendance.staff_attendance_type_id,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date,staff.id as staff_id from staff left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " where staff.is_active = 1");
        } else {

            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " where roles.name = '" . $user_type . "' and staff.is_active = 1 and staff.employee_id ='$employee_id'");
        }
    }
        return $query->result_array();
    }

    public function add($data) {

        if (isset($data['id'])) {

            $this->db->where('id', $data['id']);
            $this->db->update('staff_attendance', $data);
        } else {
            $this->db->insert('staff_attendance', $data);
        }
    }


    public function MarkStaffAttendance($data) {
    // Check if an entry already exists for the same staff_id and date
    $this->db->where('staff_id', $data['staff_id']);
    $this->db->where('date', $data['date']);
    $query = $this->db->get('staff_attendance');

    if ($query->num_rows() > 0) {
        // Update existing record
        $existing = $query->row();
        $this->db->where('id', $existing->id);
        $this->db->update('staff_attendance', $data);
        return $existing->id;
    } else {
        // Insert new record
        $this->db->insert('staff_attendance', $data);
        return $this->db->insert_id();
    }
}


    public function getStaffAttendanceType() {

        $query = $this->db->select('*')->where("is_active", 'yes')->get("staff_attendance_type");

        return $query->result_array();
    }

    public function searchAttendanceReport($user_type, $date) {
    // Escape the date
    $escaped_date = $this->db->escape($date);

    // Base select query
    $base_query = "
        SELECT 
            staff_attendance.staff_attendance_type_id,
            staff_attendance_type.type AS att_type,
            staff_attendance_type.key_value AS `key`,
            staff_attendance.remark,
            staff.name,
            staff.surname,
            staff.employee_id,
            staff.contact_no,
            staff.email,
            roles.name AS user_type,
            IFNULL(staff_attendance.date, 'xxx') AS date,
            IFNULL(staff_attendance.id, 0) AS attendence_id,
            staff.id AS id
        FROM staff
        LEFT JOIN staff_attendance ON staff.id = staff_attendance.staff_id AND staff_attendance.date = {$escaped_date}
        LEFT JOIN staff_attendance_type ON staff_attendance_type.id = staff_attendance.staff_attendance_type_id
        LEFT JOIN staff_roles ON staff_roles.staff_id = staff.id
        LEFT JOIN roles ON roles.id = staff_roles.role_id
    ";

    // Add user type condition if not "select"
    if ($user_type != "select") {
        $base_query .= " WHERE roles.name = " . $this->db->escape($user_type) . " AND staff.is_active = 1";
    } else {
        $base_query .= " WHERE staff.is_active = 1 ";
    }

    // Session role detection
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
        $base_query .= " And staff.school_id =" . $school_id;
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
           $base_query .= " And staff.school_id =" . $school_id;
        } else if( $login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
          $school_id=  $this->staff_model->getSchoolbyRegionalOffice($ro_id);
           $base_query .= " And staff.school_id IN (" . implode(',', $school_id) . ")";
        } 

    // Final query execution
    $query = $this->db->query($base_query);

    return $query->result_array();
}

    function attendanceYearCount() {

        $query = $this->db->select("distinct year(date) as year")->get("staff_attendance");

        return $query->result_array();
    }

    function searchStaffattendance($staff_id = 8, $date) {

        $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance.remark,staff.name,staff.surname,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as attendence_id, staff.id as id from staff left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id  where staff.id = '" . $staff_id . "' and staff.is_active = 1 ");

        return $query->row_array();
    }

}

?>
