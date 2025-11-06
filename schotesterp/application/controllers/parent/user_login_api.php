<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_login_api extends Parent_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->model('setting_model');
        $this->load->model('student_model');
        $this->load->library('form_validation');
        $this->load->library('customlib');
    }

  public function login() {
    print_r('heeloe world');
    die();
    header('Content-Type: application/json');

    // Validate inputs
    $this->form_validation->set_rules('username', 'username', 'trim|required|xss_clean');
    $this->form_validation->set_rules('password', 'password', 'trim|required|xss_clean');
    // $this->form_validation->set_rules('fcm_token', 'FCM Token', 'trim|required');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode([
            'status' => 'error',
            'message' => validation_errors()
        ]);
        return;
    }

    $username = $this->input->post('username');
    $password = $this->input->post('password');
    $fcm_token = $this->input->post('fcm_token');

    $login_post = ['username' => $username, 'password' => $password];

    // Verify credentials
    $login_details = $this->user_model->checkLogin($login_post);

    if (!empty($login_details)) {
        $user = $login_details[0];

        if ($user->is_active === "yes") {
            // Optionally save the FCM token
            $this->user_model->save_fcm_token($user->id, $fcm_token);

            echo json_encode([
                'status' => 'success',
                'message' => 'Login successful',
                'user_id' => $user->id,
                'role' => $user->role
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

public function dashboard($student_id, $student_role) {
    header('Content-Type: application/json');

    // Validate inputs
    if (empty($student_id) || empty($student_role)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'User ID and role are required'
        ]);
        return;
    }

    // Load dashboard data based on role
    if ($student_role === 'student') {
        $student_data = $this->user_model->read_user_information($student_id);
        if (!empty($student_data)) {
            echo json_encode([
                'status' => 'success',
                'data' => $student_data[0]
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Student data not found'
            ]);
        }

    } else if ($student_role === 'parent') {
        // Get parent info (optional)
        $parent_info = $this->user_model->get_parent_info($student_id);

        // Get their children
        $children = $this->student_model->read_siblings_students($student_id);
        $child_list = [];

        foreach ($children as $child) {
            $child_list[] = [
                'student_id' => $child->id,
                'name' => $child->firstname . " " . $child->lastname,
                'class' => $child->class,
                'section' => $child->section
            ];
        }

        echo json_encode([
            'status' => 'success',
            'parent_info' => $parent_info,
            'children' => $child_list
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid role'
        ]);
    }
}




    private function get_parent_image($user) {
        if ($user->guardian_relation == "Father") {
            return $user->father_pic;
        } else if ($user->guardian_relation == "Mother") {
            return $user->mother_pic;
        } else if ($user->guardian_relation == "Other") {
            return $user->guardian_pic;
        }
        return '';
    }
}