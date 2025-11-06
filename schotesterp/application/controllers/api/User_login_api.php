<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_login_api extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('content_model');
        $this->load->model('user_model');
        $this->load->model('setting_model');
        $this->load->model('student_model');
        $this->load->library('form_validation');
        $this->load->library('customlib');
        $this->load->config('jwt');  // Make sure your jwt_secret_key is set in config/jwt.php
    }

    // Minimal base64Url encode function for JWT
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // Minimal JWT generator function (HS256)
    private function generateJWT($payload, $secret, $alg = 'HS256')
    {
        $header = json_encode(['typ' => 'JWT', 'alg' => $alg]);

        $headerEncoded = $this->base64UrlEncode($header);
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));

        $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $secret, true);
        $signatureEncoded = $this->base64UrlEncode($signature);

        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }

    // Simple test method
    public function test()
    {
        echo "API test works!";
        exit;
    }

    // Login method returning JWT token on success
public function login()
    {
        header('Content-Type: application/json');

        // Validate inputs
        $this->form_validation->set_rules('username', 'username', 'trim|required|xss_clean');
        $this->form_validation->set_rules('password', 'password', 'trim|required|xss_clean');
        // $this->form_validation->set_rules('session', 'session ', 'trim|required|xss_clean');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]);
            return;
        }

        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $session_id = $this->input->post('session_id');

        $login_post = ['username' => $username, 'password' => $password];

        // Verify credentials (your existing user_model method)
        $login_details = $this->user_model->checkLogin($login_post);

        if (!empty($login_details)) {
            $user = $login_details[0];
            $student_details = $this->student_model->getstudentapi($user->user_id);
            // print_r(count($student_details));
            // die();
                    
            if ($user->is_active === "yes") {
                // Load secret key from config
                $secret_key = $this->config->item('jwt_secret_key');

                // Prepare JWT payload
                $payload = [
                    'user_id' => $user->id,
                    'username' => isset($user->username) ? $user->username : $user->name,
                    'role' => $user->role,
                    'iat' => time(),
                    'exp' => time() + (60 * 60 * 24)  // expires in 1 day
                ];

                // Generate JWT token
                $jwt_token = $this->generateJWT($payload, $secret_key);

                $response = [];

                foreach ($student_details as $student_details_key => $student_details_value) {
                    $response[] = [
                        'status' => 'success',
                        'message' => 'Login successful',
                        'token' => $jwt_token,
                        'student_id' => $student_details_value['stud_id'],
                        'role' => $user->role,
                        'school_id' => $student_details_value['school_id'],
                        'school_name' => $student_details_value['school_firstname'] . ' ' . $student_details_value['school_lastname'],
                        'student_name' => $student_details_value['firstname'] . ' ' . $student_details_value['lastname'],
                        'roll_no' => $student_details_value['roll_no'],
                        'class' => $student_details_value['class'],
                        'class_id' => $student_details_value['class_id'],
                        'section' => $student_details_value['section'],
                        'section_id' => $student_details_value['section_id'],
                        'session_id' => $student_details_value['session_id'],
                        'session_active' => $student_details_value['session_active'],
                    ];
                }
                echo json_encode($response);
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

public function getAttendence()
{
    header('Content-Type: application/json');

    // 🔹 Get input
    $year       = $this->input->get('year');
    $month      = $this->input->get('month');
    $student_id = $this->input->get('student_id');
    $session_id  = $this->input->get('session_id');
   

    // 🔹 Validate input
    if (empty($year) || empty($month) || empty($student_id) || empty($session_id) ) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing required parameters'
        ]);
        return;
    }

    // ✅ Load models
    $this->load->model('student_model');
    $this->load->model('setting_model');
    $this->load->model('attendencetype_model');

    // ✅ Get current session id (most ERP systems use setting_model for this)
    // $session_id = $this->setting_model->getCurrentSession();
    //  print_r($session_id);
    // die();

    // ✅ Get student data
    $student = $this->student_model->get($student_id, $session_id);
    // print_r($student['student_session_id']);
    // die();
    if (empty($student) || !isset($student['student_session_id'])) {
        echo json_encode([
            'status'  => false,
            'message' => 'Student not found or invalid session'
        ]);
        return;
    }


    $student_session_id = $student['student_session_id'];

    // ✅ Prepare date range
    $new_date   = "01-" . $month . "-" . $year;
    $totalDays  = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $firstDayTs = strtotime($new_date);

    $attendance_array = [];

    // ✅ Loop through all days of month
    for ($day = 1; $day <= $totalDays; $day++) {
        $date = date('Y-m-d', strtotime($year . '-' . $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));

        // Get attendance for this day
        $student_attendence = $this->attendencetype_model->getStudentAttendence($date, $student_session_id);

        if (!empty($student_attendence)) {
            $type = $student_attendence->type;

            $entry = [
                'date'   => $date,
                'badge'  => false,
                // 'footer' => 'Extra information',
                'title'  => $type
            ];

            // ✅ Assign classnames based on type
            switch ($type) {
                case 'Present':
                    $entry['classname'] = 'grade-4';
                    break;
                case 'Absent':
                    $entry['classname'] = 'grade-1';
                    break;
                case 'Late':
                    $entry['classname'] = 'grade-3';
                    break;
                case 'Late with excuse':
                    $entry['classname'] = 'grade-2';
                    break;
                case 'Holiday':
                    $entry['classname'] = 'grade-5';
                    break;
                case 'Half Day':
                    $entry['classname'] = 'grade-2';
                    break;
                default:
                    $entry['classname'] = 'grade-1'; // default style
            }

            $attendance_array[] = $entry;
        }
    }

    // ✅ Send response
    if (!empty($attendance_array)) {
        echo json_encode([
            'status' => true,
            'data'   => $attendance_array
        ]);
    } else {
        echo json_encode([
            'status'  => true,
            'message' => 'No attendance data found for this month',
            'data'    => []
        ]);
    }
}


    // getAssignment function 
public function getAssignments()
{
    header('Content-Type: application/json');

    $class_id   = $this->input->get('class_id');
    $section_id = $this->input->get('section_id');
    $session_id = $this->input->get('session_id');
    $student_id = $this->input->get('student_id');

    // ✅ Validate input
    if (empty($class_id) || empty($section_id) || empty($session_id) || empty($student_id)) {
        echo json_encode(['status' => false, 'message' => 'Missing parameters']);
        return;
    }

    $this->load->model('homework_model');
    $this->load->model('staff_model');

    // ✅ Directly get all homework (filtered by class_id, section_id, session_id)
    // If you only want session-wise, pass $session_id as subject_id in your search_homework
    $homeworklist = $this->homework_model->search_homework($class_id, $section_id, $session_id);
// print_r($homeworklist);
// die();
    $response = [];

    foreach ($homeworklist as $hw) {
        // ✅ Check evaluation report
        $report = $this->homework_model->getEvaluationReport($hw['id']);
        $submitted = false;
        $submission_date = null;

        if (!empty($report)) {
            foreach ($report as $r) {
                if ($r['student_id'] == $student_id) {
                    $submitted = true;
                    $submission_date = $r['date'];
                    break;
                }
            }
        }

        // ✅ Get staff info
        $create_data = $this->staff_model->get($hw['created_by']);
        $eval_data   = $this->staff_model->get($hw['evaluated_by']);

        $created_by   = (isset($create_data['name'])) ? $create_data['name'].' '.$create_data['surname'] : '-';
        $evaluated_by = (isset($eval_data['name'])) ? $eval_data['name'].' '.$eval_data['surname'] : '-';

        // ✅ Add to response
        $response[] = [
            'homework_id'     => $hw['id'],
            'description'     => isset($hw['description']) ? $hw['description'] : '',
            'class_id'        => isset($hw['class_id']) ? $hw['class_id'] : '',
            'section_id'      => isset($hw['section_id']) ? $hw['section_id'] : '',
            'subject_id'      => isset($hw['subject_id']) ? $hw['subject_id'] : '',
            'homework_date'   => isset($hw['homework_date']) ? $hw['homework_date'] : '',
            'submission_date' => isset($hw['submit_date']) ? $hw['submit_date'] : '',
            'evaluation_date' => isset($hw['evaluation_date']) ? $hw['evaluation_date'] : null,
            'created_by'      => $created_by,
            'evaluated_by'    => $evaluated_by,
            'is_submitted'    => $submitted,
            'submitted_on'    => $submission_date
        ];
    }

    echo json_encode([
        'status' => true,
        'data'   => $response
    ]);
}


// public function getTeachers()
// {
//     header('Content-Type: application/json');

//     $teacher_id = $this->input->get('teacher_id'); // optional filter

//     $this->load->model('teacher_model'); // ✅ make sure you have this model
//     // if you don’t have it, you can use $this->db directly like below

//     // ✅ Build query
//     $this->db->select('
//         teachers.id,
//         teachers.name,
//         teachers.email,
//         teachers.phone,
//         teachers.class_id,
//         teachers.school_id,
//         teachers.section_id,
//         users.id as user_tbl_id,
//         users.username,
//         users.password as user_tbl_password,
//         users.is_active as user_tbl_active
//     ');
//     $this->db->from('teachers');
//     $this->db->join('users', 'users.user_id = teachers.id', 'left');
//     $this->db->where('users.role', 'teacher');

//     if (!empty($teacher_id)) {
//         $this->db->where('teachers.id', $teacher_id);
//     }

//     $query = $this->db->get();
//     $teacherlist = $query->result_array();

//     // ✅ prepare response (like in getAssignments)
//     $response = [];

//     foreach ($teacherlist as $t) {
//         $response[] = [
//             'teacher_id'   => $t['id'],
//             'name'         => isset($t['name']) ? $t['name'] : '',
//             'email'        => isset($t['email']) ? $t['email'] : '',
//             'phone'        => isset($t['phone']) ? $t['phone'] : '',
//             'class_id'     => isset($t['class_id']) ? $t['class_id'] : '',
//             'school_id'    => isset($t['school_id']) ? $t['school_id'] : '',
//             'section_id'   => isset($t['section_id']) ? $t['section_id'] : '',
//             'username'     => isset($t['username']) ? $t['username'] : '',
//             'is_active'    => isset($t['user_tbl_active']) ? $t['user_tbl_active'] : '',
//             // if you want to show password (not recommended):
//             // 'password'  => isset($t['user_tbl_password']) ? $t['user_tbl_password'] : ''
//         ];
//     }

//     echo json_encode([
//         'status' => true,
//         'data'   => $response
//     ]);
// }


public function getProfile()
{
    header('Content-Type: application/json');

    $student_id = $this->input->get('student_id');
    $session_id = $this->input->get('session_id');

    if (empty($student_id) || empty($session_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing student_id or session_id'
        ]);
        return;
    }

    $student_details = $this->student_model->get($student_id, $session_id);

    if (empty($student_details)) {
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
        'profile_data' => $student_details,
    ]);
}



public function getSubject()
{
    header('Content-Type: application/json');
    
    $school_id = $this->input->get('school_id');
    $section_id = $this->input->get('section_id');
    $class_id   = $this->input->get('class_id');
    $session_id = $this->input->get('session_id');

    // Validate required parameters
    if (empty($class_id) || empty($section_id) || empty($session_id) || empty($school_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing class_id or section_id or session_id or school_id'
        ]);
        return;
    }

    // ✅ Get all subjects (your model does not take class/section/session filters)
    $all_subjects = $this->subject_model->getSubjectUsingClassSection($school_id,$class_id ,$section_id);

    // ✅ Filter them in PHP (only if subjects table has class_id, section_id, session_id columns)
    $filtered_subjects = [];
    foreach ($all_subjects as $subj) {
        if (
            (!isset($subj['class_id'])   || $subj['class_id']   == $class_id) &&
            (!isset($subj['section_id']) || $subj['section_id'] == $section_id) &&
            (!isset($subj['session_id']) || $subj['session_id'] == $session_id) &&
            (!isset($subj['school_id']) || $subj['school_id'] == $school_id)
        ) {
            $filtered_subjects[] = $subj;
        }
    }

    if (empty($filtered_subjects)) {
        echo json_encode([
            'status'  => false,
            'message' => 'No subjects found for given class/section/session'
        ]);
        return;
    }

    echo json_encode([
        'status'  => true,
        'message' => 'Subjects fetched successfully',
        'data'    => $filtered_subjects
    ]);
}

public function getTeacherApi()
{
    header('Content-Type: application/json');

    $school_id  = $this->input->get('school_id');
    $class_id   = $this->input->get('class_id');
    $section_id = $this->input->get('section_id');
    $session_id = $this->input->get('session_id');

    // Validate required parameters
    if (empty($school_id) || empty($class_id) || empty($section_id) || empty($session_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing school_id, class_id, section_id, or session_id'
        ]);
        return;
    }

    // Call model function
    $teachers = $this->teacher_model->getTeachersByClassSection($school_id, $class_id, $section_id, $session_id);

    if (empty($teachers)) {
        echo json_encode([
            'status'  => false,
            'message' => 'No teachers found for given criteria'
        ]);
        return;
    }

    echo json_encode([
        'status'  => true,
        'message' => 'Teachers fetched successfully',
        'data'    => $teachers
    ]);
}


public function getTimetableApi()
    {
        header('Content-Type: application/json');

        // Get required parameters
        $student_id = $this->input->get('student_id');
        $session_id = $this->input->get('session_id');

        // ✅ Validate required parameters
        if (empty($student_id) || empty($session_id)) {
            echo json_encode([
                'status'  => false,
                'message' => 'Missing student_id or session_id'
            ]);
            return;
        }

        // ✅ Fetch student data
        // Ensure that student_model->get() correctly handles both parameters.
        $student = $this->student_model->get($student_id , $session_id);
        if (empty($student)) {
            echo json_encode([
                'status'  => false,
                'message' => 'Invalid student_id or session_id' // Clarified message
            ]);
            return;
        }

        $class_id   = $student['class_id'];
        $section_id = $student['section_id'];

        // ✅ Fetch subjects for this class & section
        // This call remains as it fetches the subjects relevant to the student's class/section.
        $result_subjects = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id ,$session_id);
//   print_r($result_subjects);
//                         die();
        // Extract all teacher_subject_ids from the fetched subjects.
        // This array will be used to fetch all associated timetable entries in one go.
        $teacher_subject_ids = array_column($result_subjects, 'id');

        // Initialize an empty array for the timetable lookup.
        // This will store timetable entries in a way that allows for quick access.
        $timetable_lookup = [];


        if (!empty($teacher_subject_ids)) {
            $all_timetables = $this->timetable_model->getTimetablesBySubjectIds($teacher_subject_ids);

            foreach ($all_timetables as $timetable_entry) {
                $teacher_subject_id = $timetable_entry['teacher_subject_id'];
                $day_name           = $timetable_entry['day_name'];
                if (!isset($timetable_lookup[$teacher_subject_id])) {
                    $timetable_lookup[$teacher_subject_id] = [];
                }
                $timetable_lookup[$teacher_subject_id][$day_name] = $timetable_entry;
        
              
            }
        }
     

        // ✅ Get list of days (e.g., Monday, Tuesday, etc.)
        $getDaysnameList = $this->customlib->getDaysname();

        // Initialize the final array to be grouped by day
        $final_array = [];

        // ✅ Iterate through each day first
        foreach ($getDaysnameList as $day_value) {
            $day_schedule = []; // Array to hold subjects for the current day

            // Then, iterate through each subject
            if (!empty($result_subjects)) {
                foreach ($result_subjects as $subject_v) {
                    $current_subject_id = $subject_v['id']; // Get the ID of the current subject
                    $subject_name = $subject_v['name']; // Get the name of the current subject

                    // Check if the timetable entry exists in our pre-fetched lookup map for this subject and day.
                    if (isset($timetable_lookup[$current_subject_id][$day_value])) {
                        $result = $timetable_lookup[$current_subject_id][$day_value];
                      
                        // ✅ IMPORTANT: Check if start_time AND end_time are not empty to determine 'Yes' status
                        if (!empty($result['start_time']) && !empty($result['end_time'])) {
                            $day_schedule[$subject_name] = [
                                'status'     => 'Yes',
                                'start_time' => $result['start_time'],
                                'end_time'   => $result['end_time'],
                                'room_no'    => $result['room_no'],
                                'teacher_name' => $subject_v['teacher_name'] // Optional teacher name
                            ];
                        } else {
                            // If an entry exists but start_time or end_time are empty, treat as 'No'
                            $day_schedule[$subject_name] = [
                                'status'     => 'No',
                                'start_time' => 'N/A',
                                'end_time'   => 'N/A',
                                'room_no'    => 'N/A'
                            ];
                        }
                    } else {
                        // If no entry is found at all, mark as N/A
                        $day_schedule[$subject_name] = [
                            'status'     => 'No',
                            'start_time' => 'N/A',
                            'end_time'   => 'N/A',
                            'room_no'    => 'N/A'
                        ];
                    }
                }
            }
            // Assign the compiled subject schedule for the current day to the final array.
            $final_array[$day_value] = $day_schedule;
        }


        // Check if any timetable data was compiled.
        // This check might need adjustment if you always expect all days to be present,
        // even if empty, depending on desired output.
        // For now, if all day schedules are empty, it will still show status:false.
        $has_data = false;
        foreach ($final_array as $day_data) {
            if (!empty($day_data)) {
                $has_data = true;
                break;
            }
        }

        if (empty($final_array) || !$has_data) {
            echo json_encode([
                'status'  => false,
                'message' => 'No timetable data found for this session or student' // Clarified message
            ]);
            return;
        }

        // Return the successful response with the compiled timetable data.
        echo json_encode([
            'status'  => true,
            'message' => 'Timetable fetched successfully',
            'data'    => $final_array
        ]);
    }


public function getBooksApi()
{
    header('Content-Type: application/json');

    // ✅ Get school_id from request
    $school_id = $this->input->get('school_id');
    $student_id = $this->input->get('student_id');

    if (empty($school_id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Missing school_id'
        ]);
        return;
    }

    // ✅ Fetch all books
    $books = $this->book_model->listbookForStudent($school_id,$student_id);
    // print_r($books);
    // die();
    if (empty($books)) {
        echo json_encode([
            'status'  => false,
            'message' => 'No books found',
            'data'    => []
        ]);
        return;
    }

    $result = [];
    foreach ($books as $book) {

        //  Filter by school_id
        if (!isset($book['school_id']) || $book['school_id'] != $school_id) {
            continue;
        }

        // ✅ Determine authorization and issue status
        $is_authorized = (isset($book['is_authorized']) && $book['is_authorized'] == 1) ? 'Yes' : 'No';
        $is_issued     = (isset($book['issued']) && $book['issued'] > 0) ? 'Yes' : 'No';

        $result[] = [
            'id'            => $book['id'],
            'book_title'    => $book['book_title'],     // adjust field names as per your table
            'author'        => $book['author'],
            'subject'       => $book['subject'],
            'rack_no'       => $book['rack_no'],
            // 'price'         => $book['price'],
            'available_qty' => $book['qty'],
            // 'issued_qty'    => $book['issued'],
            'is_authorized' => $is_authorized,
            'is_issued'     => $is_issued,
            'description'   => $book['description']
        ];
    }

    if (empty($result)) {
        echo json_encode([
            'status'  => false,
            'message' => 'No books found for this school_id',
            'data'    => []
        ]);
        return;
    }

    echo json_encode([
        'status'  => true,
        'message' => 'Books fetched successfully',
        'data'    => $result
    ]);
}


public function getNotifications($id = null) {
        header('Content-Type: application/json');
        $this->load->model('notification_model');

        $student_id = $this->input->get('student_id');
        $notifications = $this->notification_model->getNotificationForStudent($student_id);

        echo json_encode([
            'status' => true,
            'data' => $notifications
        ]);
    }

public function getHotelsAndTransportApi($id = null) {
      header('Content-Type: application/json');
      $this->load->model('Student_model');
      $student_id = $this->input->get('student_id');
      $session_id = $this->input->get('session_id');

       $transport = $this->Student_model->get($student_id, $session_id);
           echo json_encode([
            'status' => true,
            'data' => $transport
        ]);
}

  public function DownloadCenter()
    {
        $content_type  = $this->input->get('content_type');
        $class_id      = $this->input->get('class_id');
        $school_id     = $this->input->get('school_id');
        $subject_id   = $this->input->get('subject_id');

        if (empty($content_type) || empty($class_id) || empty($school_id)) {
            echo json_encode([
                'status'  => false,
                'message' => 'Missing parameters'
            ]);
            return;
        }

        // ✅ use the correct method name
        $DownloadContents = $this->content_model->getContentData($class_id, $content_type, $school_id , $subject_id);

        $url_path = base_url();
        echo json_encode([
            'path'    => $url_path . 'user/content/download/',
            'status'  => true,
            'message' => "$content_type data fetched successfully",
            'data'    => $DownloadContents
        ]);
    }

   public function getHomework()
{
    header('Content-Type: application/json');

    $class_id   = $this->input->get('class_id');
    $section_id = $this->input->get('section_id');
    $session_id = $this->input->get('session_id');
    $student_id = $this->input->get('student_id');

    // ✅ Validate input
    if (empty($class_id) || empty($section_id) || empty($session_id) || empty($student_id)) {
        echo json_encode(['status' => false, 'message' => 'Missing parameters']);
        return;
    }

    $this->load->model('homework_model');
    $this->load->model('staff_model');

    // ✅ Directly get all homework (filtered by class_id, section_id, session_id)
    // If you only want session-wise, pass $session_id as subject_id in your search_homework
    $homeworklist = $this->homework_model->search_homework($class_id, $section_id, $session_id);
// print_r($homeworklist);
// die();
    $response = [];

    foreach ($homeworklist as $hw) {
        // ✅ Check evaluation report
        $report = $this->homework_model->getEvaluationReport($hw['id']);
        $submitted = false;
        $submission_date = null;

        if (!empty($report)) {
            foreach ($report as $r) {
                if ($r['student_id'] == $student_id) {
                    $submitted = true;
                    $submission_date = $r['date'];
                    break;
                }
            }
        }

        // ✅ Get staff info
        $create_data = $this->staff_model->get($hw['created_by']);
        $eval_data   = $this->staff_model->get($hw['evaluated_by']);

        $created_by   = (isset($create_data['name'])) ? $create_data['name'].' '.$create_data['surname'] : '-';
        $evaluated_by = (isset($eval_data['name'])) ? $eval_data['name'].' '.$eval_data['surname'] : '-';

        // ✅ Add to response
        $response[] = [
            'homework_id'     => $hw['id'],
            'description'     => isset($hw['description']) ? $hw['description'] : '',
            'class_id'        => isset($hw['class_id']) ? $hw['class_id'] : '',
            'section_id'      => isset($hw['section_id']) ? $hw['section_id'] : '',
            'subject_id'      => isset($hw['subject_id']) ? $hw['subject_id'] : '',
            'homework_date'   => isset($hw['homework_date']) ? $hw['homework_date'] : '',
            'submission_date' => isset($hw['submit_date']) ? $hw['submit_date'] : '',
            'evaluation_date' => isset($hw['evaluation_date']) ? $hw['evaluation_date'] : null,
            'document'       => isset($hw['document']) ? $hw['document'] : null,
            'created_by'      => $created_by,
            'evaluated_by'    => $evaluated_by,
            'is_submitted'    => $submitted,
            'submitted_on'    => $submission_date
        ];
    }
     $uploaddir = base_url();
    echo json_encode([
         'path'    => $uploaddir . 'uploads/homework/',
        'status' => true,
        'data'   => $response
    ]);
}

public function getEvent($id = null) {
        header('Content-Type: application/json');
        $this->load->model('notification_model');

        $student_id = $this->input->get('student_id');
        $notifications = $this->notification_model->getNotificationForStudent($student_id);

        echo json_encode([
            'status' => true,
            'data' => $notifications
        ]);
    }


}



