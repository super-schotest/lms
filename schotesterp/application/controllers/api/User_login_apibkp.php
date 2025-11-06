<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_login_api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->model('setting_model');
        $this->load->model('student_model');
        $this->load->library('form_validation');
        $this->load->library('customlib');
    }
public function test()
{
    echo "API test works!";
    exit;
}



public function login() {
   // print_r('heeloe world');
  //  die();
    header('Content-Type: application/json');

    // Validate inputs
    $this->form_validation->set_rules('username', 'username', 'trim|required|xss_clean');
    $this->form_validation->set_rules('password', 'password', 'trim|required|xss_clean');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode([
            'status' => 'error',
            'message' => validation_errors()
        ]);
        return;
    }

    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $login_post = ['username' => $username, 'password' => $password];

    // Verify credentials
    $login_details = $this->user_model->checkLogin($login_post);

    if (!empty($login_details)) {
        $user = $login_details[0];
       
       $student_details = $this->student_model->get($user->user_id,'15');


        if ($user->is_active === "yes") {

            echo json_encode([
                'status' => 'success',
                'message' => 'Login successful',
                'user_id' => $user->id,
                'role' => $user->role,
                'school_id' => $student_details['school_id'],
                'school_name' => $student_details['school_firstname'].' '.$student_details['school_lastname'],
                'student_name' => $student_details['firstname'].' '.$student_details['lastname'],
                'roll_no' => $student_details['roll_no'],
                'class' => $student_details['class'],
                'section' => $student_details['section'],


             ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Your account is disabled'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid username or password'
        ]);
    }
}


public function dashboard()
{
   
    // You can receive the user_id from POST or GET
    $student_id = $this->input->post('user_id'); // or $this->input->get('user_id');
    $school_id = $this->input->post('school_id'); // or $this->input->get('user_id');

    if (empty($student_id)) {
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => false,
                'message' => 'User ID is required'
            ]));
    }
    
    $student = $this->student_model->get($student_id);
    $session = $this->student_model->get_sessionForMobile($school_id);

    if (empty($student)) {
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => false,
                'message' => 'Student not found'
            ]));
    }

    $student_session_id = $session[0]['session_id'];
    $gradeList = $this->grade_model->get();
    $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id);
    $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student_session_id);
    $timeline = $this->timeline_model->getStudentTimeline($student["id"], 'yes');
    $examList = $this->examschedule_model->getExamByClassandSection($student['class_id'], $student['section_id']);

    $examSchedule = array();
    if (!empty($examList)) {
        foreach ($examList as $ex_value) {
            $exam_id = $ex_value['exam_id'];
            $exam_subjects = $this->examschedule_model->getresultByStudentandExam($exam_id, $student['id']);
            $subject_results = array();

            foreach ($exam_subjects as $value) {
                $subject_results[] = [
                    'exam_schedule_id' => $value['exam_schedule_id'],
                    'exam_id' => $value['exam_id'],
                    'full_marks' => $value['full_marks'],
                    'passing_marks' => $value['passing_marks'],
                    'exam_name' => $value['name'],
                    'exam_type' => $value['type'],
                    'attendence' => $value['attendence'],
                    'get_marks' => $value['get_marks'],
                ];
            }

            $examSchedule[] = [
                'exam_name' => $ex_value['name'],
                'exam_result' => $subject_results,
            ];
        }
    }

    $student_doc = $this->student_model->getstudentdoc($student_id);
    $category_list = $this->category_model->get();

    // Prepare final response data
    $response = [
        'status' => true,
        'message' => 'Dashboard data fetched successfully',
        'data' => [
            'student' => $student,
            'student_discount_fee' => $student_discount_fee,
            'student_due_fee' => $student_due_fee,
            'timeline_list' => $timeline,
            'examSchedule' => $examSchedule,
            'student_doc' => $student_doc,
            'student_doc_id' => $student_id,
            'category_list' => $category_list,
            'gradeList' => $gradeList,
        ]
    ];

    // Return JSON response
    return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}

 public function getAttendence() {
        $year = $this->input->get('year');
        $month = $this->input->get('month');
        $student_id = $this->input->get('student_id');
        
        $school_id = $this->input->get('school_id');
        $session = $this->student_model->get_sessionForMobile($school_id);
        $session_id = $session[0]['session_id'];

        $student = $this->student_model->get($student_id,$session_id);

        $student_session_id = $student['student_session_id'];
        $result = array();
        $new_date = "01-" . $month . "-" . $year;
        $totalDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $first_day_this_month = date('01-m-Y');
        $fst_day_str = strtotime(date($new_date));
        $array = array();
        for ($day = 2; $day <= $totalDays; $day++) {
            $fst_day_str = ($fst_day_str + 86400);
            $date = date('Y-m-d', $fst_day_str);
            $student_attendence = $this->attendencetype_model->getStudentAttendence($date, $student_session_id);
            if (!empty($student_attendence)) {
                $s = array();
                $s['date'] = $date;
                $s['badge'] = false;
                $s['footer'] = "Extra information";
                $type = $student_attendence->type;
                $s['title'] = $type;
                if ($type == 'Present') {
                    $s['classname'] = "grade-4";
                } else if ($type == 'Absent') {
                    $s['classname'] = "grade-1";
                } else if ($type == 'Late') {
                    $s['classname'] = "grade-3";
                } else if ($type == 'Late with excuse') {
                    $s['classname'] = "grade-2";
                } else if ($type == 'Holiday') {
                    $s['classname'] = "grade-5";
                } else if ($type == 'Half Day') {
                    $s['classname'] = "grade-2";
                }
                $array[] = $s;
            }
        }
        if (!empty($array)) {
            echo json_encode($array);
        } else {
            echo false;
        }
    }


}
