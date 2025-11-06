<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Teacher_login_api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('teacher_model'); // Ensure you have this model
        $this->load->model('setting_model');
        $this->load->model('stuattendence_model');
      $this->load->model('timetable_model');
       $this->load->model('leavetypes_model');
        $this->load->library('form_validation');
        $this->load->library('Enc_lib');
        $this->load->library('customlib');
        $this->load->config('jwt');  // Ensure jwt_secret_key is set in application/config/jwt.php
    }

    // Base64Url encode (used for JWT)
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // JWT generator (HS256)
    private function generateJWT($payload, $secret, $alg = 'HS256')
    {
        $header = json_encode(['typ' => 'JWT', 'alg' => $alg]);
        $headerEncoded = $this->base64UrlEncode($header);
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
        $signatureEncoded = $this->base64UrlEncode($signature);
        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }

    // Main API method for teacher login
public function login()
{
    header('Content-Type: application/json');

    // Validate inputs
    $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean');
    $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode([
            'status' => 'error',
            'message' => strip_tags(validation_errors())
        ]);
        return;
    }

    $login_post = array(
        'email' => $this->input->post('username'),
        'password' => $this->input->post('password')
    );

    $result = $this->staff_model->checkStaffLogin($login_post);

    if ($result) {
        if ($result->is_active) {

            // Step 1: Create payload for JWT
            $payload = [
                'id'       => $result->id,
                'email'    => $result->email,
                'iat'      => time(),                       // Issued at
                'exp'      => time() + (60 * 60 * 24),      // Expires in 24 hours
            ];

            // Step 2: Generate JWT token
            $secret_key = 'your_secret_key_here'; // Replace with your actual secret
            $jwt_token = $this->generateJWT($payload, $secret_key);

            // Step 3: Get settings
            $setting_result = $this->setting_model->getSetting_by_Staff_id($result->id);

            // Step 4: Set session and return
            $session_data = array(
                'id' => $result->id,
                'username' => $result->name,
                'email' => $result->email,
                'token' => $jwt_token,
                'roles' => $result->roles,
                'date_format' => $setting_result->date_format,
                'currency_symbol' => $setting_result->currency_symbol,
                'start_month' => $setting_result->start_month,
                'school_name' => $result->name . ' ' . $result->surname,
                'timezone' => $setting_result->timezone,
                'sch_name' => $setting_result->name,
                'language' => array('lang_id' => $setting_result->lang_id, 'language' => $setting_result->language),
                'is_rtl' => $setting_result->is_rtl,
                'theme' => $setting_result->theme,
                'school_id' => $result->school_id,
                'ro_id' => $result->ro_id,
                'current_session_id' => $setting_result->session_id,
                'address' => $result->permanent_address,
                'contact_no' => $result->contact_no,
                'class_teacher' => $setting_result->class_teacher,
                'class_id' => $setting_result->class_id,
                'section_id' => $setting_result->section_id,
            );

            $this->session->set_userdata('admin', $session_data);

            $role = $this->customlib->getStaffRole();
            $role_name = json_decode($role)->name;
            $this->customlib->setUserLog($this->input->post('username'), $role_name);

            echo json_encode($session_data);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'User is not active'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid login credentials'
        ]);
    }
}



public function getAttendanceapi() {

    header('Content-Type: application/json');

    $class_id   = $this->input->get('class_id');
    $section_id = $this->input->get('section_id');


    if (empty($class_id) || empty($section_id) ) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing required parameters'
        ]);
        return;
    }
// print_r($class_id);

    $attendance = $this->stuattendence_model->get_attendance_by_class($class_id, $section_id,'01/08/2025');
// print_r($attendance);
    echo json_encode([
        'status'     => true,
        'message'    => 'Attendance fetched successfully',
        'attendance' => $attendance
    ]);
}


public function getProfleapi () {
        header('Content-Type: application/json');

       $staff_id = $this->input->get('staff_id');
       
     
    if (empty($staff_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing student_id or session_id'
        ]);
        return;
    }
    $staff_info = $this->staff_model->getProfile($staff_id);

      if (empty($staff_info)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Student not found'
        ]);
        return;
    }

    echo json_encode([
        'status'       => 'success',
        'message'      => 'Profile fetched successfully',
        'token'        => '', // optional
        'profile_data' => $staff_info,
    ]);
    
}
public function getclassforhomework() {
    header('Content-Type: application/json');

    $staff_id = $this->input->get('staff_id');

    if (empty($staff_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing staff_id'
        ]);
        return;
    }

    // Step 1: Get all classes, sections, and subjects the teacher is assigned to
    $assignments = $this->homework_model->get_teacher_class_section_subject($staff_id);
// print_r($assignments);
// die();
    if (empty($assignments)) {
        echo json_encode([
            'status'  => false,
            'message' => 'No assignments found'
        ]);
        return;
    }

    $class_section_array = [];

    foreach ($assignments as $data) {
        $temp = [
            'class_id'   => $data['class_id'],
            'class_name'   => $data['class'],
            'section_id' => $data['section_id'],
            'section_name' => $data['section'],
            'subject_id' => $data['subject_id'],
            'subject_name' => $data['name']
        ];

        // ✅ Initialize the array at that index if not already
        if (!isset($class_section_array[$data['class_id']])) {
            $class_section_array[$data['class_id']] = [];
        }

        array_push($class_section_array[$data['class_id']], $temp);
    }

    echo json_encode([
        'status' => true,
        'message' => 'Class and section data fetched successfully',
        'staff_id'=>$staff_id,
        'data' => $class_section_array
    ]);
}


public function getHomeworkApi() {
    header('Content-Type: application/json');

    // Step 1: Get staff_id from request
    $staff_id = $this->input->get('staff_id');

    // Step 2: Validate required input
    if (empty($staff_id)) {
        $this->sendResponse(false, 'Missing required parameter: staff_id');
        return;
    }

    // Step 3: Get assigned classes, sections, and subjects for the staff
    $assignments = $this->homework_model->get_teacher_class_section_subject($staff_id);

    if (empty($assignments)) {
        $this->sendResponse(false, 'No class assignments found for this teacher.');
        return;
    }

    // Step 4: Fetch homework for each assignment
    $all_homework = [];

    foreach ($assignments as $assignment) {
        $class_id   = $assignment['class_id'];
        $section_id = $assignment['section_id'];
        $subject_id = $assignment['subject_id'];

        $homeworklist = $this->homework_model->search_homework($class_id, $section_id, $subject_id);

        if (!empty($homeworklist)) {
            $all_homework[] = [
                'class_id'    => $class_id,
                'section_id'  => $section_id,
                'subject_id'  => $subject_id,
                'homeworks'   => $homeworklist
            ];
        }
    }

    // Step 5: Check if any homework was found
    if (empty($all_homework)) {
        $this->sendResponse(false, 'No homework found for assigned classes.');
        return;
    }

    // Step 6: Return homework data
    $this->sendResponse(true, 'Homework fetched successfully.', ['homework_data' => $all_homework]);
}

private function sendResponse($status, $message, $data = []) {
    echo json_encode(array_merge([
        'status'  => $status,
        'message' => $message
    ], $data));
}

// public function getTeacherAttendanceApi() {

//     header('Content-Type: application/json');

//     // Get POST values
//     $staff_id = $this->input->post('staff_id');
//     $date     = $this->input->post('date');

//     // Validate required inputs
//     if (empty($staff_id) || empty($date)) {
//         echo json_encode([
//             'status'  => false,
//             'message' => 'Missing staff_id or date'
//         ]);
//         return;
//     }

//     // Construct dynamic keys
//     $attendance_type_key = 'attendencetype' . $staff_id;
//     $remark_key          = 'remark' . $staff_id;

//     // Fetch dynamic fields
//     $staff_attendance_type_id = $this->input->post($attendance_type_key);
//     $remark                   = $this->input->post($remark_key);

//     // Convert and format date
//     $formatted_date = date('Y-m-d', $this->customlib->datetostrtotime($date));

//     // Prepare data array
//     $attendance_data = array(
//         'staff_id'                 => $staff_id,
//         'staff_attendance_type_id'=> $staff_attendance_type_id,
//         'date'                    => $formatted_date,
//         'remark'                  => $remark,
//         'created_at'              => date('Y-m-d H:i:s')
//     );

//     // Insert into database
//     $insert_id = $this->staffattendancemodel->add($attendance_data);

//     // Return JSON response
//     if ($insert_id) {
//         echo json_encode([
//             'status'     => true,
//             'message'    => 'Attendance recorded successfully',
//             'insert_id'  => $insert_id
//         ]);
//     } else {
//         echo json_encode([
//             'status'  => false,
//             'message' => 'Failed to record attendance'
//         ]);
//     }
// }

public function getTeacherAttendanceApi() {
    header('Content-Type: application/json');

    $staff_id = $this->input->post('staff_id');
    $date     = $this->input->post('date');

    if (empty($staff_id) || empty($date)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing staff_id or date'
        ]);
        return;
    }

    // Construct keys based on staff_id
    // $attendance_type_key = 'attendencetype' . $staff_id;
    // $remark_key          = 'remark' . $staff_id;

    $staff_attendance_type_id = $this->input->post('staff_attendance_type_id');
    $remark                   = $this->input->post('remark');

    // Validate required field
    if (empty($staff_attendance_type_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing attendance type'
        ]);
        return;
    }

    // Parse date safely
    $formatted_date = date('Y-m-d', strtotime($date));  // Use strtotime if customlib is failing

    // Final attendance data
    $attendance_data = array(
        'staff_id'                 => $staff_id,
        'staff_attendance_type_id'=> $staff_attendance_type_id,
        'date'                    => $formatted_date,
        'remark'                  => $remark,
        'created_at'              => date('Y-m-d H:i:s')
    );
// print_r($attendance_data);
// die();
    $insert_id = $this->staffattendancemodel->MarkStaffAttendance($attendance_data);
// print_r($insert_id);
// die();
    if ($insert_id) {
        echo json_encode([
            'status'     => true,
            'message'    => 'Attendance recorded successfully',
            'insert_id'  => $insert_id
        ]);
    } else {
        echo json_encode([
            'status'  => false,
            'message' => 'Failed to record attendance'
        ]);
    }
}


public function getTeacherTimetableApi() {
    // print_r('hello');
    // die();
    header('Content-Type: application/json');

    $staff_id   = $this->input->get('staff_id');  
    $session_id = $this->input->get('session_id');

    if (empty($session_id)) {
        $session_id = $this->setting_model->getCurrentSession();
    }

    $timetable = $this->teachersubject_model->getTeacherTimetable( $staff_id, $session_id);

    if (!empty($timetable) ) {
        echo json_encode([
            'status'    => true,
            'message'   => 'Timetable fetched successfully',
            'timetable' => $timetable
        ]);
    } else {
        echo json_encode([
            'status'  => false,
            'message' => 'No timetable found'
        ]);
    }
}

public function teacherFileUploadApi() {
    header('Content-Type: application/json');

    $staff_id   = $this->input->get('staff_id');
    $session_id = $this->input->get('session_id');
    $school_id  = $this->input->get('school_id');

    if (empty($staff_id) || empty($session_id) || empty($school_id)) {
        echo json_encode([
            'status' => false,
            'message' => 'Missing staff_id, session_id, or school_id'
        ]);
        return;
    }

    $data = $this->content_model->teacherFileUpload($staff_id, $session_id, $school_id);

    if (!empty($data)) {
        $classes = [];
        $subjects = [];

        foreach ($data as $item) {
            // Subjects
            if (!isset($subjects[$item['subject_id']])) {
                $subjects[$item['subject_id']] = [
                    'id' => $item['subject_id'],
                    'name' => $item['subject_name']
                ];
            }

            // Classes with section (assume one section per class)
            if (!isset($classes[$item['class_id']])) {
                $classes[$item['class_id']] = [
                    'id' => $item['class_id'],
                    'name' => $item['class_name'],
                    'section' => [
                        'id' => $item['section_id'],
                        'name' => $item['section_name']
                    ]
                ];
            }
        }

        echo json_encode([
            'status'  => true,
            'message' => 'data fetched successfully',
            'classes' => array_values($classes),
            'subjects'=> array_values($subjects)
        ]);
    } else {
        echo json_encode([
            'status' => false,
            'message' => 'No data found'
        ]);
    }
}

public function getLeaveApplicationApi() {
        header('Content-Type: application/json');
        $school_id = $this->input->get('school_id');
        $leaveTypes = $this->leavetypes_model->getLeaveApplication();

        if (empty($leaveTypes)) {
            echo json_encode([
                'status'  => false,
                'message' => 'No leave types found',
            ]);
            return;
        }

        echo json_encode([
            'status'      => true,
            'message'     => 'Leave types fetched successfully',
            'leave_types' => $leaveTypes,
        ]);
    }

public function saveHomeworkApi() {
    header('Content-Type: application/json');

    // Step 1: Get input via form-data or x-www-form-urlencoded POST
    $staff_id      = $this->input->post('staff_id');
    $class_id      = $this->input->post('class_id');
    $section_id    = $this->input->post('section_id');
    $subject_id    = $this->input->post('subject_id');
    $homework_date = $this->input->post('homework_date');
    $submit_date   = $this->input->post('submit_date');
    $description   = $this->input->post('description');
    $created_date  = $this->input->post('created_date');
    $created_by    = $this->input->post('school_id');

    // Step 2: Validate required fields
    if (
        empty($staff_id) || empty($class_id) || empty($section_id) || empty($subject_id) ||
        empty($homework_date) || empty($submit_date) || empty($description) ||
        empty($created_date) || empty($created_by)
    ) {
        $this->sendResponse(false, 'Missing required parameter');
        return;
    }

    // Step 3: Prepare data
    $data = [
        'staff_id'      => $staff_id,
        'class_id'      => $class_id,
        'section_id'    => $section_id,
        'subject_id'    => $subject_id,
        'homework_date' => $homework_date,
        'submit_date'   => $submit_date,
        'description'   => $description,
        'create_date'  => $created_date,
        'created_by'    => $created_by
    ];

    // Step 4: Save to DB
    $saved = $this->homework_model->insert_homework($data);

    // Step 5: Send response
    if ($saved) {
        $this->sendResponse(true, 'Homework saved successfully.');
    } else {
        $this->sendResponse(false, 'Failed to save homework. Please try again.');
    }
}

public function saveAttendanceApi() {
    // print_r('hellor');
    // die();
    header('Content-Type: application/json');

    $student_session_id = $this->input->post('student_session_id');
    $date = $this->input->post('date');
    $attendance = $this->input->post('attendance'); // student_session_id[]
    $attendence_type_id = $this->input->post('attendence_type_id'); // parallel array
    $remarks = $this->input->post('remarks'); // optional, parallel array

    if (empty($date) || empty($attendance) || empty($attendence_type_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing required parameters'
        ]);
        return;
    }

    $month = date('m', strtotime(str_replace('/', '-', $date)));

        $data = [
            'student_session_id'   => $student_session_id,
            'attendence_type_id'   => $attendence_type_id,
            'remark'               => $remarks,
            'date'                 => $date,
            'month'                => $month,
            'is_active'            => 1
        ];

        $this->stuattendence_model->save_attendance($data);
    

    echo json_encode([
        'status'  => true,
        'message' => 'Attendance saved successfully'
    ]);
}






}