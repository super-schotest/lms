<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Users extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model("classteacher_model");
		$this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
    }

    function index() {
        //  if(!$this->rbac->hasPrivilege('student_attendance','can_view')){
        // access_denied();
        // }
        $this->session->set_userdata('top_menu', 'System Settings');
        $this->session->set_userdata('sub_menu', 'users/index');
        $studentList = $this->student_model->getStudents();
        $staffList = $this->staff_model->getAll();
        $parentList = $this->parent_model->getParentList();

        $data['studentList'] = $studentList;
        $data['parentList'] = $parentList;
        $data['staffList'] = $staffList;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/users/userList', $data);
        $this->load->view('layout/footer', $data);
    }

    function changeStatus() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $role = $this->input->post('role');
        $data = array('id' => $id, 'is_active' => $status);
        if ($role != "staff") {
            $result = $this->user_model->changeStatus($data);
        } else {
            if ($status == "yes") {
                $data['is_active'] = 1;
            } else {
                $data['is_active'] = 0;
            }
            // print_r($data);
            // exit();
            $result = $this->staff_model->update($data);
        }

        if ($result) {
            $response = array('status' => 1, 'msg' => 'Status change successfully');
            echo json_encode($response);
        }
    }

        function admissionreport() {
        if (!$this->rbac->hasPrivilege('student_history', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'admin/users/admissionreport');
        $data['title'] = 'Admission Report';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        $carray = array();
        //   if(($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")){
        // $data["classlist"] =   $this->customlib->getClassbyteacher($userdata["id"]);
        if (!empty($data["classlist"])) {
            foreach ($data["classlist"] as $ckey => $cvalue) {

                $carray[] = $cvalue["id"];
            }
        }

        //  }

        $class_id = $this->input->post("class_id");
        $year = $this->input->post("year");
		$month= $this->input->post("month");


        $admission_year = $this->student_model->admissionYear();

        $data["admission_year"] = $admission_year;
        if (empty($class_id)) {

			 $resultlist = $this->student_model->studentAdmissionDetails($carray);
             $data["resultlist"] = $resultlist;
		}
       else
	   {
		    $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
			$this->form_validation->set_rules('month', 'Month', 'trim|xss_clean');
			$this->form_validation->set_rules('year', 'Year', 'trim|xss_clean');

            if ($this->form_validation->run() == FALSE) {


            }
         else {


            $resultlist = $this->student_model->searchAdmissionDetails($class_id, $year,$month);
            $data["resultlist"] = $resultlist;
        }
	   }
        if (!empty($resultlist)) {
            foreach ($resultlist as $key => $value) {

                $id = $value["sid"];
                $sessionlist[] = $this->student_model->studentSessionDetails($id);
            }
            $data["sessionlist"] = $sessionlist;
        }
        $this->load->view("layout/header", $data);
        $this->load->view("admin/users/admissionReport", $data);
        $this->load->view("layout/footer", $data);
    }

    function logindetailreport() {
        if (!$this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'admin/users/logindetailreport');

        $class = $this->class_model->get();
        $data['classlist'] = $class;
          $data['class'] = "";
          $data['section'] = "";

       // $studentdata = $this->student_model->get();
	      $studentdata='';

        if (isset($_POST["search"])) {

            $class_id = $this->input->post("class_id");
            $section_id = $this->input->post("section_id");
            $data['class'] = $this->input->post("class_id");
            $data['section'] = $this->input->post("section_id");

            $studentdata = $this->student_model->searchByClassSection($class_id, $section_id);
			foreach ($studentdata as $key => $value) {
            $resultlist = $this->user_model->getUserLoginDetails($value["id"]);
            $parentlist = $this->user_model->getParentLoginDetails($value["id"]);
            if ($resultlist["role"] == "student") {
                $studentdata[$key]["student_username"] = $resultlist["username"];
                $studentdata[$key]["student_password"] = $resultlist["password"];
                $studentdata[$key]["parent_username"] = $parentlist["username"];
                $studentdata[$key]["parent_password"] = $parentlist["password"];
            }
        }
        }




        $data["resultlist"] = $studentdata;
		    //echo"<pre>";print_r($studentdata); echo"</pre>";die();

        $this->load->view("layout/header");
        $this->load->view("admin/users/logindetailreport", $data);
        $this->load->view("layout/footer");
    }


    function result_detail() {
        if (!$this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'admin/users/result_detail');

        $class = $this->class_model->get();
        $data['classlist'] = $class;

       // $studentdata = $this->student_model->get();
        $studentdata='';

        if (isset($_POST["search"])) {

            $class_id = $this->input->post("class_id");
            $section_id = $this->input->post("section_id");

            $studentdata = $this->student_model->searchByClassSection($class_id, $section_id);
      foreach ($studentdata as $key => $value) {
            $resultlist = $this->user_model->getUserLoginDetails($value["id"]);
            $parentlist = $this->user_model->getParentLoginDetails($value["id"]);
            if ($resultlist["role"] == "student") {
                $studentdata[$key]["student_username"] = $resultlist["username"];
                $studentdata[$key]["student_password"] = $resultlist["password"];
                $studentdata[$key]["parent_username"] = $parentlist["username"];
                $studentdata[$key]["parent_password"] = $parentlist["password"];
            }
        }
        }




        $data["resultlist"] = $studentdata;
    //echo"<pre>";print_r($studentdata); echo"</pre>";die();

        $this->load->view("layout/header");
        $this->load->view("admin/users/result_detail", $data);
        $this->load->view("layout/footer");
    }



        function logindetailsend() {
			 if (!$this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
            access_denied();
        }
	    	$this->session->set_userdata('top_menu', 'Student Information');
        $this->session->set_userdata('sub_menu', 'admin/users/logindetailreport');

        $class = $this->class_model->get();
        $data['classlist'] = $class;
  			$student_id = $this->input->post("option1");
  			$stu_id_string='';

        $setting_result = $this->setting_model->get();
        $current_session=$setting_result[0]['current_session']['session_id'];
         // echo"<pre>";print_r(); echo"</pre>";die();


			if(!empty($student_id))
			{
				foreach($student_id as $check) {
					$stu_id_string=$stu_id_string.$check.',';
               //echoes the value set in the HTML form for each checked checkbox.
                         //so, if I were to check 1, 3, and 5 it would echo value 1, value 3, value 5.
                         //in your case, it would echo whatever $row['Report ID'] is equivalent to.
               }

			}

			 $stu_id_string=rtrim($stu_id_string,',');
			// echo $stu_id_string;


       // $studentdata = $this->student_model->get();
	      $studentdata='';
		  $count=0;
		  if(!empty($student_id))
		  {
            $studentdata = $this->student_model->searchBystd_id($student_id);
          // echo"<pre>";print_r($studentdata); echo"</pre>";die();
		      	foreach ($studentdata as $key => $value) {$count++;
            $resultlist = $this->user_model->getUserLoginDetails($value["id"]);
            //$parentlist = $this->user_model->getParentLoginDetails($value["id"]);
$msg="Dear Parents,
kindly download our school mobile app & click below link.
http://vbpscald.org/8
use below detail to login.
Userid ".$resultlist["username"]."
pass ".$resultlist["password"]."
VBPS";

// $msg="Dear Parent,
// kindly click on below link to download your ward's annual reportcard for session 2019-20.
// http://erp-schoolexperts.in/vbpsc/result/".$value["id"].$current_session.".pdf
// VBPS";

$msg= nl2br($msg);

			//$msg=$value["mobileno"];
			 $this->smsgateway->sendLocaltextSMS($value["mobileno"], $msg);

         }

		 $data["resultlist"] = '';
		//echo"<pre>";print_r($studentdata); echo"</pre>";die();
        $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$count.' SMS Send successfully</div>');
        $this->load->view("layout/header");
        $this->load->view("admin/users/logindetailreport", $data);
        $this->load->view("layout/footer");
		  }
		  else
		  {

        $data["resultlist"] = '';
		//echo"<pre>";print_r($studentdata); echo"</pre>";die();
        $this->session->set_flashdata('msg', '<div class="alert alert-warning text-left">No Student selected</div>');
        $this->load->view("layout/header");
        $this->load->view("admin/users/logindetailreport", $data);
        $this->load->view("layout/footer");
		  }
    }



    function result_detail_send() {
   if (!$this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
        access_denied();
    }
    $this->session->set_userdata('top_menu', 'Student Information');
    $this->session->set_userdata('sub_menu', 'admin/users/result_detail');

    $class = $this->class_model->get();
    $data['classlist'] = $class;
    $student_id = $this->input->post("option1");
    $stu_id_string='';

    $setting_result = $this->setting_model->get();
    //$current_session=$setting_result[0]['current_session']['session_id'];
      $current_session=14;
     // echo"<pre>";print_r(); echo"</pre>";die();


  if(!empty($student_id))
  {
    foreach($student_id as $check) {
      $stu_id_string=$stu_id_string.$check.',';
           //echoes the value set in the HTML form for each checked checkbox.
                     //so, if I were to check 1, 3, and 5 it would echo value 1, value 3, value 5.
                     //in your case, it would echo whatever $row['Report ID'] is equivalent to.
           }

  }

   $stu_id_string=rtrim($stu_id_string,',');
  // echo $stu_id_string;


   // $studentdata = $this->student_model->get();
    $studentdata='';
  $count=0;
  if(!empty($student_id))
  {
        $studentdata = $this->student_model->searchBystd_id($student_id);
      // echo"<pre>";print_r($studentdata); echo"</pre>";die();
        foreach ($studentdata as $key => $value) {$count++;
        $resultlist = $this->user_model->getUserLoginDetails($value["id"]);
        //$parentlist = $this->user_model->getParentLoginDetails($value["id"]);
// $msg="Dear Parents,
// kindly download our school mobile app & click below link.
// http://vbpscald.org/8
// use below detail to login.
// Userid ".$resultlist["username"]."
// pass ".$resultlist["password"]."
// VBPS";

$msg="Dear Parent,
kindly click on below link to download your ward's annual reportcard for session 2019-20.
http://erp-schoolexperts.in/vbpsc/result/".$value["id"].$current_session.".pdf
VBPS";

$msg= nl2br($msg);

  //$msg=$value["mobileno"];
   $this->smsgateway->sendLocaltextSMS($value["mobileno"], $msg);

     }

 $data["resultlist"] = '';
//echo"<pre>";print_r($studentdata); echo"</pre>";die();
    $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$count.' SMS Send successfully</div>');
    $this->load->view("layout/header");
    $this->load->view("admin/users/result_detail", $data);
    $this->load->view("layout/footer");
  }
  else
  {

    $data["resultlist"] = '';
//echo"<pre>";print_r($studentdata); echo"</pre>";die();
    $this->session->set_flashdata('msg', '<div class="alert alert-warning text-left">No Student selected</div>');
    $this->load->view("layout/header");
    $this->load->view("admin/users/result_detail", $data);
    $this->load->view("layout/footer");
  }
}

    function stafflogindetailsend() {

   if (!$this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
        access_denied();
    }
    $this->session->set_userdata('top_menu', 'HR');
     $this->session->set_userdata('sub_menu', 'admin/users/staff/logindetailreport');


  $student_id = $this->input->post("option1");
  $stu_id_string='';
  if(!empty($student_id))
  {
    foreach($student_id as $check) {
      $stu_id_string=$stu_id_string.$check.',';
           //echoes the value set in the HTML form for each checked checkbox.
                     //so, if I were to check 1, 3, and 5 it would echo value 1, value 3, value 5.
                     //in your case, it would echo whatever $row['Report ID'] is equivalent to.
           }

  }

   $stu_id_string=rtrim($stu_id_string,',');
  // echo $stu_id_string;die();


   // $studentdata = $this->student_model->get();
    $studentdata='';
  $count=0;
  if(!empty($student_id))
  {

        $studentdata = $this->student_model->searchall_staff($student_id);
      //  echo"<pre>";print_r($studentdata); echo"</pre>";die();
  foreach ($studentdata as $key => $value) {$count++;

        //$parentlist = $this->user_model->getParentLoginDetails($value["id"]);
  // $msg=" Dear Teacher,
  // kindly click below link to access RCM.
  // http://vbpscald.org/9
  // use below detail to login.
  // Userid ".$value['email']."
  // pass ".$value['app_password']."
  //
  // VBPS";
  $msg="Dear Teacher,
kindly use below detail to login RCM.

Userid ".$value['email']."
pass ".$value['app_password']."

VBPS";
  $msg= nl2br($msg);
  //$msg=$value["mobileno"];
   $this->smsgateway->sendLocaltextSMS($value["contact_no"], $msg);

   //echo $value["contact_no"];

     }


  //echo"<pre>";print_r($studentdata); echo"</pre>";die();
    $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">'.$count.' SMS Send successfully</div>');
    redirect("admin/users/stafflogindetailreport");
    // $this->load->view("layout/header");
    // $this->load->view("admin/users/stafflogindetailreport", $data);
    // $this->load->view("layout/footer");
  }
  else
  {

    $resultlist = $this->user_model->checkLoginstaff();
    $data["resultlist"] = $resultlist;

  //echo"<pre>";print_r($studentdata); echo"</pre>";die();
    $this->session->set_flashdata('msg', '<div class="alert alert-warning text-left">No Staff selected</div>');
    redirect("admin/users/stafflogindetailreport");
  }
  }






 function stafflogindetailreport() {

        if (!$this->rbac->hasPrivilege('staff_attendance', 'can_view')) {
            access_denied();
        }

       $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/users/staff/logindetailreport');
		$resultlist = $this->user_model->checkLoginstaff();
        $data['staff_designation'] = $this->user_model->get_values_array('id','designation',array(),'staff_designation');
        $data['department'] = $this->user_model->get_values_array('id','department_name',array(),'department');
        $data['roles'] = $this->user_model->get_values_array('id','name',array(),'roles');
        $data["resultlist"] = $resultlist;
		/*echo "<pre>";
		print_r($resultlist);
		echo "</pre>";die();*/


        $this->load->view("layout/header");
        $this->load->view("admin/users/stafflogindetailreport", $data);
        $this->load->view("layout/footer");
    }

}
?>
