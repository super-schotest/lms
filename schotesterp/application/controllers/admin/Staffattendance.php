<?php

/**
 *
 */
class Staffattendance extends Admin_Controller {

    function __construct() {

        parent::__construct();
        $this->load->helper('file');
        //  $this->lang->load('message', 'english');
        $this->config->load("mailsms");
        $this->config->load("payroll");
        $this->load->library('mailsmsconf');
        $this->config_attendance = $this->config->item('attendence');
        $this->staff_attendance = $this->config->item('staffattendance');
        $this->load->model("staffattendancemodel");
        $this->load->model("staff_model");
        $this->load->model("payroll_model");
    }

    function index() {

        if (!($this->rbac->hasPrivilege('staff_attendance', 'can_view') )) {
            access_denied();
        }
        //  if(!$this->rbac->hasPrivilege('staff_attendance','can_add')){
        // access_denied();
        // }

        date_default_timezone_set("Asia/Kolkata");

        $current_time=date("Y-m-d h:i:s");
        $time_9 = date("Y-m-d")." 09:00:01";

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/staffattendance');
        $data['title'] = 'Staff Attendance List';
        $data['title_list'] = 'Staff Attendance List';
        $user_type = $this->role_model->get();

        $data['classlist'] = $user_type;
        $data['class_id'] = "";
        $data['section_id'] = "";
        $data['date'] = "";
        $user_type_id = $this->input->post('user_id');
        // print_r($user_type_id);
        // die();
        $data['user_type_id'] = $user_type_id;
        $data["user_type_id"] = $user_type_id;

        if (!(isset($user_type_id))) {

          if(strtotime($current_time) < strtotime($time_9) ) {
            // $this->session->set_flashdata('msg', '<div class="alert alert-danger text-left">Admin can update attendance after 9:00 AM </div>');

          }

            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/staffattendancelist', $data);
            $this->load->view('layout/footer', $data);
        } else {


          if(strtotime($current_time) < strtotime($time_9) && 1 == 2 ) {
          redirect('admin/staffattendance/index');

          }
          else {
            // code...




            $user_type = $this->input->post('user_id');
            $date = $this->input->post('date');
            $user_list = $this->staffattendancemodel->get();
            // print_r($user_list);
            // die();
          //   echo "<pre>";  print_r($user_list);die();
            $data['userlist'] = $user_list;
            $data['class_id'] = $user_list;
            $data['user_type_id'] = $user_type_id;
            $data['section_id'] = "";
            $data['date'] = $date;
            $search = $this->input->post('search');
            $holiday = $this->input->post('holiday');

            $this->session->set_flashdata('msg', '');

            if ($search == "saveattendence") {

                $user_type_ary = $this->input->post('student_session');
                $absent_student_list = array();
                foreach ($user_type_ary as $key => $value) {
                    $checkForUpdate = $this->input->post('attendendence_id' . $value);

                    if ($checkForUpdate != 0) {


                        if (isset($holiday)) {
                            $arr = array(
                                'id' => $checkForUpdate,
                                'staff_id' => $value,
                                'staff_attendance_type_id' => 5,
                                'remark' => $this->input->post("remark" . $value),
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date)),
                                'updated_at' => date('Y-m-d h:i:s'),

                            );
                        } else {
                            $arr = array(
                                'id' => $checkForUpdate,
                                'staff_id' => $value,
                                'staff_attendance_type_id' => $this->input->post('attendencetype' . $value),
                                'remark' => $this->input->post("remark" . $value),
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date)),
                                'updated_at' => date('Y-m-d h:i:s'),
                            );
                        }

                        $insert_id = $this->staffattendancemodel->add($arr);
                    } else {
                        if (isset($holiday)) {
                            $arr = array(
                                'staff_id' => $value,
                                'staff_attendance_type_id' => 5,
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date)),
                                'remark' => '',
                                'created_at' => date('Y-m-d h:i:s'),
                            );
                        } else {


                            $arr = array(
                                'staff_id' => $value,
                                'staff_attendance_type_id' => $this->input->post('attendencetype' . $value),
                                'date' => date('Y-m-d', $this->customlib->datetostrtotime($date)),
                                'remark' => $this->input->post("remark" . $value),
                                'created_at' => date('Y-m-d h:i:s'),
                            );
                        }

                        $insert_id = $this->staffattendancemodel->add($arr);
                        $absent_config = $this->config_attendance['absent'];
                        if ($arr['staff_attendance_type_id'] == $absent_config) {
                            $absent_student_list[] = $value;
                        }
                    }
                }



                $absent_config = $this->config_attendance['absent'];
                if (!empty($absent_student_list)) {

                    $this->mailsmsconf->mailsms('absent_attendence', $absent_student_list, $date);
                }

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Attendance Saved Successfully</div>');

                redirect('admin/staffattendance/index');
            }

            $attendencetypes = $this->attendencetype_model->getStaffAttendanceType();
            $data['attendencetypeslist'] = $attendencetypes;
            $resultlist = $this->staffattendancemodel->searchAttendenceUserType($user_type, date('Y-m-d', $this->customlib->datetostrtotime($date)));
            $data['resultlist'] = $resultlist;


            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/staffattendancelist', $data);
            $this->load->view('layout/footer', $data);
        }
      }
    }


    function my_attendance() {

        if (!($this->rbac->hasPrivilege('apply_leave', 'can_view') )) {
            access_denied();
        }
        //  if(!$this->rbac->hasPrivilege('staff_attendance','can_add')){
        // access_denied();
        // }
        date_default_timezone_set("Asia/Kolkata");


        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/staffattendance/my_attendance');
        $data['title'] = 'Staff Attendance List';
        $data['title_list'] = 'Staff Attendance List';
        $result = $this->customlib->getUserData();
    		$roll=$result['role_id'];

        $present_from=date("Y-m-d")." 08:00:00";
        $present_to= date("Y-m-d")." 08:30:00";

        $late_from=date("Y-m-d")." 08:30:01";
        $late_to=date("Y-m-d")." 09:00:00";

        $half_from=date("Y-m-d")." 09:00:01";
        $half_to=date("Y-m-d")." 09:30:00";

        $data['present_from'] = $present_from;
        $data['present_to'] = $present_to;
        $data['late_from'] = $late_from;
        $data['late_to'] = $late_to;
        $data['half_from'] = $half_from;
        $data['half_to'] = $half_to;



        $today=date("Y-m-d");

        $today_attendance_data = $this->staffattendancemodel->get_today_attendance_data($result['id'],$today);
        $data['today_attendance_data'] = $today_attendance_data;

        // print_r($today_attendance_data); die();

            $search = $this->input->post('saveattendence');

            $this->session->set_flashdata('msg', '');

            if ($search == "saveattendence") {

              $today_attendance_data = $this->staffattendancemodel->get_today_attendance_data($result['id'],$today);

            if($today_attendance_data==0){

              $attendance=0;

              $date = $this->input->post('date');
               if(strtotime($date)>=strtotime($present_from) && strtotime($date) <= strtotime($present_to)) {
                   $attendance=1;
               }

               if(strtotime($date)>=strtotime($late_from) && strtotime($date) <= strtotime($late_to)) {
                   $attendance=4;
               }

               if(strtotime($date)>=strtotime($half_from) && strtotime($date) <= strtotime($half_to)) {
                   $attendance=4;
               }

                $arr = array(
                    'staff_id' => $result['id'],
                    'staff_attendance_type_id' => $attendance,
                    'date' => date('Y-m-d',strtotime($date)),
                    'remark' => '',
                    'created_at' =>date('Y-m-d h:i:s',strtotime($date)),
                );
                $insert_id = $this->staffattendancemodel->add($arr);

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Attendance Saved Successfully</div>');

               //redirect('admin/staffattendance/my_attendance');
             }
             else {
              $this->session->set_flashdata('msg', '<div class="alert alert-warning text-left">Attendance already saved</div>');
              $attendance_data = $this->staffattendancemodel->get_attendance_data($result['id']);
              $data['attendance_data'] = $attendance_data;

              $this->load->view('layout/header', $data);
              $this->load->view('admin/staffattendance/myattendance', $data);
              $this->load->view('layout/footer', $data);
             }
            }


            $attendance_data = $this->staffattendancemodel->get_attendance_data($result['id']);
            $data['attendance_data'] = $attendance_data;

            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/myattendance', $data);
            $this->load->view('layout/footer', $data);

    }



    function attendancereport() {
        if (!$this->rbac->hasPrivilege('staff_attendance_report', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/staffattendance/attendancereport');
        $attendencetypes = $this->staffattendancemodel->getStaffAttendanceType();
        $data['attendencetypeslist'] = $attendencetypes;
        $staffRole = $this->staff_model->getStaffRole();
        $data["role"] = $staffRole;
        $data['title'] = 'Attendance Report';
        $data['title_list'] = 'Attendance';
        $data['monthlist'] = $this->customlib->getMonthDropdown();
        $data['yearlist'] = $this->staffattendancemodel->attendanceYearCount();
        $data['date'] = "";
        $data['month_selected'] = "";
        $data["role_selected"] = "";
        $role = $this->input->post("role");
        $this->form_validation->set_rules('month', 'Month', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/attendancereport', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $resultlist = array();
            $month = $this->input->post('month');
            $searchyear = $this->input->post('year');
            $data['month_selected'] = $month;
            $data["role_selected"] = $role;
            $stafflist = $this->staff_model->getEmployee($role);
            $session_current = $this->setting_model->getCurrentSessionName();
            $startMonth = $this->setting_model->getStartMonth();
            $centenary = substr($session_current, 0, 2); //2017-18 to 2017
            $year_first_substring = substr($session_current, 2, 2); //2017-18 to 2017
            $year_second_substring = substr($session_current, 5, 2); //2017-18 to 18
            $month_number = date("m", strtotime($month));

            if ($month_number >= $startMonth && $month_number <= 12) {
                $year = $centenary . $year_first_substring;
            } else {
                $year = $centenary . $year_second_substring;
            }
            $num_of_days = cal_days_in_month(CAL_GREGORIAN, $month_number, $year);
            $attr_result = array();
            $attendence_array = array();
            $student_result = array();
            $data['no_of_days'] = $num_of_days;
            $date_result = array();
            $monthAttendance = array();
            for ($i = 1; $i <= $num_of_days; $i++) {
                $att_date = $searchyear . "-" . $month_number . "-" . sprintf("%02d", $i);
                $attendence_array[] = $att_date;

                $res = $this->staffattendancemodel->searchAttendanceReport($role, $att_date);

              //  echo "<pre>"; print_r($res); echo "</pre>";


                $student_result = $res;
                $s = array();

                foreach ($res as $result_k => $result_v) {

                    $date = $searchyear . "-" . $month;
                    $newdate = date('Y-m-d', strtotime($date));

                    $s[$result_v['id']] = $result_v;
                }

                $date_result[$att_date] = $s;
            }

            foreach ($res as $result_k => $result_v) {

                $date = $searchyear . "-" . $month;
                $newdate = date('Y-m-d', strtotime($date));
                $monthAttendance[] = $this->monthAttendance($newdate, 1, $result_v['id']);
            }
            $data['monthAttendance'] = $monthAttendance;
            $data['resultlist'] = $date_result;
            if (!empty($searchyear)) {
                $data['attendence_array'] = $attendence_array;
                $data['student_array'] = $student_result;
            } else {

                $data['attendence_array'] = array();
                $data['student_array'] = array();
            }

          //  echo "<pre>";print_r($data);die();
            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/attendancereport', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function monthAttendance($st_month, $no_of_months, $emp) {

        $this->load->model("payroll_model");
        $record = array();

        $r = array();
        $month = date('m', strtotime($st_month));
        $year = date('Y', strtotime($st_month));

        foreach ($this->staff_attendance as $att_key => $att_value) {

            $s = $this->payroll_model->count_attendance_obj($month, $year, $emp, $att_value);

            $r[$att_key] = $s;
        }

        $record[$emp] = $r;

        return $record;
    }

    function profileattendance() {

        $monthlist = $this->customlib->getMonthDropdown();
        $startMonth = $this->setting_model->getStartMonth();
        $data["monthlist"] = $monthlist;
        $data['yearlist'] = $this->staffattendancemodel->attendanceYearCount();
        $staffRole = $this->staff_model->getStaffRole();
        $data["role"] = $staffRole;
        $data["role_selected"] = "";
        $j = 0;
        for ($i = 1; $i <= 31; $i++) {

            $att_date = sprintf("%02d", $i);

            $attendence_array[] = $att_date;

            foreach ($monthlist as $key => $value) {

                $datemonth = date("m", strtotime($value));
                $att_dates = date("Y") . "-" . $datemonth . "-" . sprintf("%02d", $i);
                $date_array[] = $att_dates;
                $res[$att_dates] = $this->staffattendancemodel->searchStaffattendance($staff_id = 8, $att_dates);
            }

            $j++;
        }

        $data["resultlist"] = $res;
        $data["attendence_array"] = $attendence_array;
        $data["date_array"] = $date_array;

        $this->load->view("layout/header");
        $this->load->view("admin/staff/staffattendance", $data);
        $this->load->view("layout/footer");
    }

}

?>
