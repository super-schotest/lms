<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, Content-Type, Authorization, X-Auth-Token");
header("Access-Control-Allow-Method: GET, POST, PUT, PATCH, DELETE, HEAD, OPTIONS");

use Razorpay\Api\Errors\SignatureVerificationError;

class Common extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('common_model');
    }

    private function makeCapitalize($array, $key)
    {
        foreach ($array as $k => $v) {
            $array[$k][$key] = ucwords($array[$k][$key]);
        }
        return $array;
    }

    public function getDistrict()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }
        $lid = $this->input->post('lid');
        $order = implode(" ", ['district_name', 'asc']);
        $data['data'] = optionFormat($this->crud->getWhereCustom('districts', 'lid', $lid, $order)->result_array(), false, 'district_name');
        $data['csrfHash'] = $this->security->get_csrf_hash();
        echo json_encode($data);
        exit;
    }

    public function getUsers()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }
        $fields = ($this->input->post('acc_type') == SCHOOL) ? ["id", "school_name"] : ["id", "name"];
        $value = ($this->input->post('acc_type') == SCHOOL) ? "school_name" : "name";
        $fields = implode(",", $fields);
        $conditions = ['acc_type' => $this->input->post('acc_type'), 'is_publish' => '1'];
        $data['data'] = optionFormat($this->crud->getWhereCustomSelect('users', $fields, $conditions, 'name ASC')->result_array(), false, $value);
        $data['csrfHash'] = $this->security->get_csrf_hash();
        echo json_encode($data);
        exit;
    }

    public function getUserData()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }
        $conditions = ['id' => $this->input->post('id')];
        $fields = implode(",", ['name', 'class', 'school_name', 'image', 'acc_type', 'address', 'email', 'qualification']);
        $data['data'] = $this->crud->getWhereCustomSelect('users', $fields, $conditions)->row_array();
        if ($data['data']['acc_type'] == BDE) {
            $data['data']['image'] = ($data['data']['image'] != 0) ? base_url() . BDE_PATH . $data['data']['image'] : NO_IMAGE_PATH;
        } elseif ($data['data']['acc_type'] == STC) {
            $data['data']['image'] = ($data['data']['image'] != 0) ? base_url() . STC_PATH . $data['data']['image'] : NO_IMAGE_PATH;
        } elseif ($data['data']['acc_type'] == STUDENT) {
            $data['data']['image'] = ($data['data']['image'] != 0) ? base_url() . STUDENT_PATH . $data['data']['image'] : NO_IMAGE_PATH;
        } else {
            $data['data']['image'] = ($data['data']['image'] != 0) ? base_url() . SCHOOL_PATH . $data['data']['image'] : NO_IMAGE_PATH;
        }
        $data['csrfHash'] = $this->security->get_csrf_hash();
        echo json_encode($data);
        exit;
    }

    public function schoolType($return = false)
    {
        $array = ['Play School', 'Pre School', 'Primary', 'Secondary', 'Sr. Secondary School', 'Education Institute / Academies'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'School Types.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getExamBoard($return = false)
    {
        $array = ['CBSE', 'STATE', 'ICSE', 'IGCSE', 'IB'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Exam Board List.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getMedium($return = false)
    {
        $medium = $this->crud->get("languages", 'language ASC')->result_array();
        $medium = $this->makeCapitalize($medium, 'language');
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? optionFormat($medium, false, 'language') : $medium,
            'message' => 'Mediums List'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getStream($return = false)
    {
        $stream = $this->crud->get("streams", "stream_name ASC")->result_array();
        $stream = $this->makeCapitalize($stream, 'stream_name');
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? optionFormat($stream, false, 'stream_name') : $stream,
            'message' => 'Stream List.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getFeature($return = false)
    {
        $feature = $this->crud->get("features", "feature_name ASC")->result_array();
        $feature = $this->makeCapitalize($feature, 'feature_name');
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? optionFormat($feature, false, 'feature_name') : $feature,
            'message' => 'Feature List.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getLocation($return = false)
    {
        $start = ['0 disabled="disabled' => '---Select Location---'];
        $order = implode(" ", ['state', 'asc']);
        $location = $this->crud->get('locations', $order)->result_array();
        $location = $this->makeCapitalize($location, 'state');
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? optionFormat($location, false, 'state') : $location,
            'message' => 'State List.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getAccountType($return = false)
    {
        $array = [SCHOOL => 'School', STUDENT => 'Student', BDE => 'BDE', STC => 'State Coordinator'];
        if ($return) {
            foreach ($array as $key => $value) {
                $arrayData[$key]['id'] = $key + 1;
                $arrayData[$key]['value'] = $value;
            }
            return $array;
        } else {
            $data = json_encode([
                'status' => SUCCESS,
                'data' => ($return) ? optionFormat($array, false, 'value') : $array,
                'message' => 'Account Type Details.'
            ]);
            echo $data;
        }
        exit;
    }

    public function schoolOption($return = false)
    {
        $array = ['Private', 'Government'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'School Options.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getQualifications($return = false)
    {
        $array = ['Under Graduate', 'Graduate', 'Post Graduate', 'Master', 'Ph.D', 'Other'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Qualifications.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getExperience($return = false)
    {
        $array = ['0 to 1 Year', '1 to 2 Years', '3 to 4 Years', '4 or more Years'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Experience list.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getDesignation($return = false)
    {
        $array = ['BUSINESS DEVELOPMENT EXECUTIVE', 'Content Developer'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Designation list.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getClass($return = false)
    {
        $array = ['5', '6', '7', '8', '9', '10', '11', '12'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Class List.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getSection($return = false)
    {
        $array = ['A', 'B', 'C', 'D', 'E', 'F', 'Other'];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Section List.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getClassPointName($return = false)
    {
        $array = [
            ['name' => 'Poor', 'value' => 25],
            ['name' => 'Good', 'value' => 50],
            ['name' => 'Very Good', 'value' => 75],
            ['name' => 'Excellent', 'value' => 100],
        ];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'class marks list.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getQualificationMarks($return = false)
    {
        $array = [
            'Graduate', 'Graduate Diploma',
            'Post Graduate', 'Post Graduate Diploma', 'Doctorate'
        ];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Qualification marks list.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function getAlumniFields($return = false)
    {
        $array = [
            'Technical', 'Medical',
            'Corporate', 'Government', 'Sports/Artist/Politician'
        ];
        $data = json_encode([
            'status' => SUCCESS,
            'data' => ($return) ? $this->makeOptionFormat($array) : $array,
            'message' => 'Alumni Field list.'
        ]);
        if ($return) {
            return $data;
        } else {
            echo $data;
        }
        exit;
    }

    public function about()
    {
        $response = $this->pageData(['id' => 2], 'About Us');
        echo json_encode($response);
        exit;
    }

    public function privacyPolicy()
    {
        $response = $this->pageData(['id' => 4], 'Privacy Policy');
        echo json_encode($response);
        exit;
    }

    public function termsConditions()
    {
        $response = $this->pageData(['id' => 31], 'Term and Conditions');
        echo json_encode($response);
        exit;
    }

    public function refundPolicy()
    {
        $response = $this->pageData(['id' => 1], 'Refund Policy');
        echo json_encode($response);
        exit;
    }

    public function faqs()
    {
        $data = $this->crud->get('faqs', 'id asc')->result_array();
        $data = $this->make->convertToCamelCase($data);
        $response = ['status' => 1, 'data' => $data, 'message' => 'Faqs data.'];
        echo json_encode($response);
        exit;
    }

    public function blogs()
    {
        $data = $this->crud->get('blogs')->result_array();
        $data = $this->make->convertToCamelCase($data);
        if (!empty($data)) {
            $response = ['status' => 1, 'data' => $data, 'message' => 'Blogs'];
        } else {
            $response = ['status' => 0, 'message' => 'Not get any data.'];
        }
        echo json_encode($response);
        exit;
    }

    public function events()
    {
        $data = $this->crud->getEvents();
        $data['happening'] = $this->make->convertToCamelCase($data['happening']);
        $data['upcomingEvents'] = $this->make->convertToCamelCase($data['upcomingEvents']);
        $data['previousEvents'] = $this->make->convertToCamelCase($data['previousEvents']);
        $response = ['status' => 1, 'data' => $data, 'message' => 'Events'];
        echo json_encode($response);
        exit;
    }

    public function notifications()
    {
        $data = $this->crud->get('notifications')->result_array();
        $data = $this->make->convertToCamelCase($data);
        $response = ['status' => 1, 'data' => $data, 'message' => 'Notifications'];
        echo json_encode($response);
        exit;
    }


    public function pageData($conditions, $page)
    {
        $fields = implode(',', 'description');
        $data = $this->crud->getWhereCustomSelect('pages', $fields, $conditions)->row_array()['description'];
        return ['status' => 1, 'message' => $page, 'data' => html_entity_decode($data), 'q' => $this->db->last_query()];
    }

    public function makeOptionFormat($array)
    {
        foreach ($array as $key => $value) {
            $arrayData[$key]['id'] = $value;
            $arrayData[$key]['value'] = $value;
        }
        return optionFormat($arrayData, false, 'value');
    }

    public function login()
    {
        /*login page*/
        if ($this->checkLogin(SCHOOL) == '1') {
            redirect('school-profile');
        } elseif ($this->checkLogin(STUDENT) == '2') {
            redirect('student-dashboard');
        } else if ($this->checkLogin(BDE) == '3') {
            redirect('bde-dashboard');
        } else if ($this->checkLogin(STC) == '4') {
            redirect('stc-dashboard');
        } else if ($this->checkLogin(SU) == '5') {
            redirect('su-dashboard');
        } else if ($this->checkLogin(SE) == '6') {
            redirect('se-blog/all/0');
        } else if ($this->checkLogin(INSTITUTE) == '7') {
            redirect('institute-dashboard');
        } else if ($this->checkLogin(TEACHER) == '7') {
            redirect('teacher-dashboard');
        }
        if ($this->input->method() == 'post') {
            $rules = $this->common_model->loginRules;
            $this->form_validation->set_rules($rules);
            if ($this->form_validation->run() == true) {
                $username = $this->input->post('username', true);
                $password = $this->input->post('password', true);
                $user_type = $this->input->post('user_type', true);
                $fields = implode(",", ['acc_type', 'username', 'name', 'id', 'school_name', 'email_varified', 'school_id']);
                $conditions = ['username' => $username, 'recovery_pass' => $password, 'acc_type' => $user_type];
                $return = $this->crud->getWhereCustomSelect('users', $fields, $conditions);
                $data = $return->row_array();

                if ($return->num_rows() > 0 && $data['username'] === $username && $data['email_varified'] == 0) {

                    $message = messageLoad('Your e-mail is not verified yet.', DELETE);
                    $this->session->set_flashdata('msg', $message);
                    $this->session->set_flashdata('show_modal', 'login');
                    redirect('/');
                }

                if ($return->num_rows() > 0 && $data['username'] === $username) {
                    $username = $data['username'];
                    $name = ($data['acc_type'] === SCHOOL) ? $data['school_name'] : $data['name'];
                    $id = $data['id'];
                    $level = $data['acc_type'];
                    $ses_data = [
                        'username' => $username,
                        'name' => $name,
                        'id' => $id,
                        'logged_in' => true,
                        'level' => $data['acc_type']
                    ];
                    $this->session->set_userdata($ses_data);
                    $message = messageLoad('Welcome back, ' . $name, INSERT);
                    $this->session->set_flashdata('msg', $message);
                    if ($level == '1') {
                        redirect('school-dashboard');
                    } elseif ($level == '2') {
                        $this->session->set_userdata('school_id', $data['school_id']);
                        redirect('student-dashboard');
                    } else if ($level == '3') {
                        redirect('bde-dashboard');
                    } else if ($level == '4') {
                        redirect('stc-dashboard');
                    } else if ($level == '5') {
                        redirect($_SERVER['HTTP_REFERER']);
                    } else if ($level == '7') {
                        redirect('institute-dashboard');
                    } else if ($level == '8') {
                        redirect('teacher-dashboard');
                    }
                } else {
                    $message = messageLoad('Given credentials were wrong.', DELETE);
                    $this->session->set_flashdata('msg', $message);
                    $this->session->set_flashdata('show_modal', 'login');
                    redirect('/');
                }
            } else {
                $message = messageLoad(validation_errors(), DELETE);
                $this->session->set_flashdata('msg', $message);
                $this->session->set_flashdata('show_modal', 'login');
                redirect('/');
            }
        } else {
            // $this->load->view('login', 'refresh');
            $this->session->set_flashdata('show_modal', 'login');
            redirect('/');
        }
    }

    public function test()
    {
        // $data['test'] = $this->crud->getHomeSchools_test($this->session->userdata('lat'), $this->session->userdata('lng'));
        $this->load->view('test');
    }

    public function forgotPassword()
    {
        if ($this->input->method() == 'post') {

            $this->form_validation->set_rules('email', 'E-mail', 'required|valid_email|trim');

            if ($this->form_validation->run() == true) {

                $email = $this->input->post('email', true);
                $data = $this->db->select('email,id')->where('email', $email)->get('users')->row_array();

                if ($this->db->affected_rows() > 0 && $data['email'] == $email) {

                    $token = random_string('alnum', 40);

                    $this->db->insert('forgot_pass', array(
                        'user_id' => $data['id'],
                        'token' => $token
                    ));

                    if ($this->db->affected_rows() > 0) {

                        $this->sendPasswordResetEmail($email, array('token' => base64_encode($token)));
                        $message = messageLoad('A password reset link has been sent to your e-mail', INSERT);
                    } else
                        $message = messageLoad('Error while sending e-mail, Please try again', DELETE);
                } else
                    $message = messageLoad('Sorry, No account found with this email', DELETE);
            } else
                $message = messageLoad(validation_errors(), DELETE);

            $this->session->set_flashdata('forgot_msg', $message);
        }
        $this->session->set_flashdata('show_modal', 'forgot');
        redirect('/');
    }

    public function sendPasswordResetEmail($to, $data)
    {

        $this->load->library('email');
        $config['protocol']    = 'smtp';
        $config['smtp_host']    = 'ssl://smtp.gmail.com';
        $config['smtp_port']    = '465';
        $config['smtp_timeout'] = '7';
        $config['smtp_user']    = 'info.schotest@gmail.com';
        $config['smtp_pass']    = 'krishana@23oct';
        $config['charset']    = 'utf-8';
        $config['newline']    = "\r\n";
        $config['mailtype'] = 'html'; // or text
        $config['validation'] = TRUE; // bool whether to validate email or not      

        $this->email->initialize($config);

        $this->email->from('info.schotest@gmail.com', 'SchoTest');
        $this->email->to($to);
        $this->email->subject('Password Reset');
        $this->email->message($this->load->view('email_template/forgot_email', $data, true));

        return $this->email->send();
    }

    public function adminLogin()
    {
        if ($this->checkAdminLogin()) {
            redirect('admin-dashboard');
        }
        if ($this->input->method() == 'post') {
            $rules = $this->common_model->adminLoginRules;
            $this->form_validation->set_rules($rules);
            if ($this->form_validation->run() == true) {
                $username = $this->input->post('username', true);
                $password = $this->input->post('password', true);
                $fields = implode(",", [
                    'acc_type', 'username', 'email', 'id',
                ]);
                $conditions = ['username' => $username, 'password' => hashP($password)];
                $return = $this->crud->getWhereCustomSelect('dashboards', $fields, $conditions);
                $data = $return->row_array();
                if ($return->num_rows() == 1 && $data['username'] === $username) {
                    $username = $data['username'];
                    $email = $data['email'];
                    $id = $data['id'];
                    $level = $data['acc_type'];
                    $ses_data = [
                        'admin_username' => $username,
                        'email' => $email,
                        'admin_id' => $id,
                        'admin_login' => true,
                        'admin_level' => $level
                    ];
                    $this->session->set_userdata($ses_data);
                    $message = messageLoad('Welcome back, ' . $username, INSERT);
                    $this->session->set_flashdata('msg', $message);
                    redirect('admin-dashboard');
                } else {
                    $message = messageLoad('Username or password are wrong.', DELETE);
                    $this->session->set_flashdata('msg', $message);
                    $this->load->view('admin-login');
                }
            } else {
                $message = messageLoad(validation_errors(), DELETE);
                $this->session->set_flashdata('msg', $message);
                $this->load->view('admin-login');
            }
        } else {
            $this->load->view('admin-login', 'refresh');
        }
    }

    public function seLogin()
    {
        if ($this->checkLogin(SE) == '1') {
            redirect('se-blog/all/0');
        }

        if ($this->input->method() == 'post') {
            $rules = $this->common_model->loginRules;
            $this->form_validation->set_rules($rules);
            if ($this->form_validation->run() == true) {
                $username = $this->input->post('username', true);
                $password = $this->input->post('password', true);
                $fields = implode(",", ['acc_type', 'username', 'name', 'id', 'school_name']);
                $conditions = ['username' => $username, 'recovery_pass' => $password];
                $return = $this->crud->getWhereCustomSelect('users', $fields, $conditions);
                $data = $return->row_array();
                if ($return->num_rows() > 0 && $data['username'] === $username) {
                    $username = $data['username'];
                    $name =  $data['name'];
                    $id = $data['id'];
                    $level = $data['acc_type'];
                    $ses_data = [
                        'username' => $username,
                        'name' => $name,
                        'id' => $id,
                        'logged_in' => true,
                        'level' => $data['acc_type']
                    ];
                    $this->session->set_userdata($ses_data);
                    $message = messageLoad('Welcome back, ' . $name, INSERT);
                    $this->session->set_flashdata('msg', $message);
                    if ($level == '6') {
                        redirect('se-blog/all/0');
                    }
                } else {
                    $message = messageLoad('Username or password are wrong.', DELETE);
                    $this->session->set_flashdata('msg', $message);
                    $this->load->view('se-login');
                }
            } else {
                $message = messageLoad(validation_errors(), DELETE);
                $this->session->set_flashdata('msg', $message);
                $this->load->view('se-login');
            }
        } else {
            $this->load->view('se-login', 'refresh');
        }
    }



    public function promoterLogin()
    {
        if ($this->checkPromoterLoggedIn()) {
            redirect('promoter-dashboard');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = clear($_POST['username']);
            $password = clear($_POST['password']);
            $fields = implode(",", ['name', 'id']);
            $data = $this->crud->getWhereCustomSelect(
                'marathon_users',
                $fields,
                ['username' => $username, 'password' => $password]
            )->row_array();
            if ($data['name'] && $data['id']) {
                $ses_data = [
                    'marathon_user_name' => $data['name'],
                    'marathon_user_id' => $data['id'],
                    'marathon_promo_login' => true,
                ];
                $this->session->set_userdata($ses_data);
                redirect('promoter-dashboard');
            } else {
                redirect('promoter-login');
            }
        }
        $this->load->view('promoter-login');
    }

    public function promoterLogout()
    {
        $user = ['marathon_user_name', 'marathon_user_id', 'marathon_promo_login'];
        foreach ($user as $s) {
            $this->session->unset_userdata($s);
        }
        redirect('promoter-login', 'refresh');
    }

    public function checkPromoterLoggedIn()
    {
        return ($this->session->userdata('marathon_promo_login') &&
            $this->session->userdata('marathon_user_id')) ? true : false;
    }

    public function adminLogout()
    {
        $admin = [
            'admin_username',
            'email',
            'admin_id',
            'admin_login',
            'admin_level'
        ];
        foreach ($admin as $s) {
            $this->session->unset_userdata($s);
        }
        redirect('admin-login', 'refresh');
    }

    public function logout()
    {
        $user = [
            'username',
            'name',
            'id',
            'logged_in',
            'level'
        ];
        foreach ($user as $s) {
            $this->session->unset_userdata($s);
        }
        $_SESSION['logout'] = true;
        redirect('login');
    }

    public function userDetails()
    {
        return $this->session->userdata;
    }

    public function checkLogin($level)
    {
        return ($this->session->userdata('logged_in') && $this->session->userdata('level') == $level)
            ? true : false;
    }

    public function checkAdminLogin()
    {
        return ($this->session->userdata('admin_login')) ? true : false;
    }

    public function isAdmin()
    {
        $username = $this->session->userdata('admin_username');
        $u = $this->crud->getWhereCustomSelect('dashboards', 'username', ['username' => $username])->row_array()['username'];
        ($u == 'admin' || $u == 'user') ? true : false;
    }

    public function get_data_of_stc($stc_id)
    {
        /*get all bdes of this stc*/
        $column = ['id', 'name', 'email', 'contact_no', 'pincode', 'image', 'district'];
        $string_column = implode(",", $column);
        $result = $this->crud->customQuery("select $string_column
              from users where acc_type = 3 and 
              state_coordinator_id = '$stc_id'")->result_array();
        $fetch_data = $this->make->convertToCamelCase($result);
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'schools',
            array('users.acc_type' => 1)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'students',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class5',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 5)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class6',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 6)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class7',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 7)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class8',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 8)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class9',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 9)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class10',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 10)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class11',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 11)
        );
        $fetch_data = $this->process_data_for_stc(
            $fetch_data,
            'class12',
            array(/*'users.school_id !=' => 0,*/'users.acc_type' => 2, 'user_razor_payments.payment_status' => 1, 'users.class' => 12)
        );
        //        $response = array('data' => $fetch_data);
        return $fetch_data;
    }

    public function data_of_state_registered_students($stc_id)
    {
        $fields = implode(",", ['lid']);
        $conditions = ['id' => $stc_id];
        $stcdata = $this->crud->getWhereCustomSelect('users', $fields, $conditions)->row_array();
        $lid = $stcdata['lid'];
        $fields1 = implode(",", ['district_name', 'id']);
        $conditions1 = ['lid' => $lid];
        $getAllDist = $this->crud->getWhereCustomSelect('districts', $fields1, $conditions1)->result_array();
        foreach ($getAllDist as $key => $value) {
            $conditions2 = [
                'users.acc_type' => '2',
                /*'users.school_id !=' => 0,
                'users.bde_id !=' => 0,*/
                'users.district_id' => $value['id'],
                'user_razor_payments.payment_status' => 1
            ];
            $resultCount = $this->crud->join(
                'users.id',
                'users',
                'user_razor_payments',
                'user_razor_payments.user_id = users.id',
                $conditions2
            )->num_rows();
            $getAllDist[$key]['students'] = $resultCount;
        }
        foreach ($getAllDist as $key => $value) {
            $getAllDist[$key]['district_name'] = ucwords($getAllDist[$key]['district_name']);
        }
        $data = $this->make->convertToCamelCase($getAllDist);
        return $data;
    }

    public function get_razor_order_id_api($amount)
    {
        $api = new Api(RAZOR_KEY_ID, RAZOR_KEY_SECRET);
        $orderData = [
            'receipt' => mt_rand(),
            'amount' => $amount * 100, // 2000 rupees in paise
            'currency' => CURR,
            'payment_capture' => 1 // auto capture
        ];
        $razorpayOrder = $api->order->create($orderData);
        return $razorpayOrder['id'];
    }

    public function process_data_for_stc($dataArray, $newField, $conditionArray)
    {
        foreach ($dataArray as $key => $value) {
            $conditionArray['bde_id'] = $dataArray[$key]['id'];
            $con['bde_id'] = $dataArray[$key]['id'];
            if ($newField == "schools") {
                $dataArray[$key][$newField] = $this->crud->countWhere(
                    'users',
                    array_merge($conditionArray, $con)
                );
            } elseif ($newField == "other_students") {
                $dataArray[$key][$newField] = $this->crud->join(
                    'users.id',
                    'users',
                    'user_razor_payments',
                    'user_razor_payments.user_id = users.id',
                    $conditionArray
                )->num_rows();
            } else {
                $resultCount = $this->crud->join(
                    'users.id',
                    'users',
                    'user_razor_payments',
                    'user_razor_payments.user_id = users.id',
                    array_merge($conditionArray, $con)
                )->num_rows();
                $dataArray[$key][$newField] = $resultCount;
            }
        }
        return $dataArray;
    }

    public function updatePaymentAndReferral($user_id, $order_id, $payment_id, $signature)
    {
        if (!empty($payment_id)) {
            $api = new Api(RAZOR_KEY_ID, RAZOR_KEY_SECRET);
            try {
                $attributes = ['razorpay_order_id' => $order_id, 'razorpay_payment_id' => $payment_id, 'razorpay_signature' => $signature];
                $api->utility->verifyPaymentSignature($attributes);
            } catch (SignatureVerificationError $e) {
                $success = false;
                $msg = "Your payment has been failed. Please try again later.";
                $response = array("status" => 0, 'message' => $msg);
                echo json_encode($response);
                exit;
            }
        }
        $payment = $api->payment->fetch($payment_id);
        $payment = (array)$payment;
        $payment = json_encode($payment);
        $payment = json_decode($payment, true);
        $payment_id = $payment["\0*\0attributes"]['id'];
        $order_id = $payment["\0*\0attributes"]['order_id'];
        $method = $payment["\0*\0attributes"]['method'];
        $international = $payment["\0*\0attributes"]['international'];
        $card_id = $payment["\0*\0attributes"]['card_id'];
        $bank = $payment["\0*\0attributes"]['bank'];
        $wallet = $payment["\0*\0attributes"]['wallet'];
        $vpa = $payment["\0*\0attributes"]['vpa'];
        $amount = $payment["\0*\0attributes"]['amount'];
        $razor_fee = $payment["\0*\0attributes"]['fee'];
        $extra_tax = $payment["\0*\0attributes"]['tax'];
        $error_code = $payment["\0*\0attributes"]['error_code'];
        $error_description = $payment["\0*\0attributes"]['error_description'];
        $status = $payment["\0*\0attributes"]['status'];
        $captured = $payment["\0*\0attributes"]['captured'];
        $created_at = $payment["\0*\0attributes"]['created_at'];
        $created_at = date("Y-m-d H:i:s", $created_at);
        $updated_at = date("Y-m-d H:i:s");
        $sql = "update user_razor_payments set
                            payment_id = '$payment_id', order_id = '$order_id',
                            method = '$method', international = '$international',
                            card_id = '$card_id', bank = '$bank', wallet = '$wallet',
                            vpa = '$vpa', amount= '$amount', razor_fee = '$razor_fee',
                            extra_tax='$extra_tax',error_code = '$error_code',
                            error_description = '$error_description',status='$status',
                            payment_status = '1',
                            captured = '$captured',created_at = '$created_at',
                            updated_at = '$updated_at'
                            where user_id = '$user_id'";

        //sms api
        //verify referral code if exist
        $this->crud->customQuery($sql);
        $this->updateUserReferralAmount($user_id);
        return true;
    }

    public function updateUserReferralAmount($userId)
    {
        $fields = implode(",", ['referral_code']);
        $conditions = ['user_id' => $userId];
        //check first user registration done by any referral after payment
        $result = $this->crud->getWhereCustomSelect('user_razor_payments', $fields, $conditions)->row_array();
        // if user has referral code then find that referral code and update for first user(Rewarded user)
        if ($result['referral_code'] != null) {
            $fields2 = implode(",", ['id']);
            $conditions2 = ['user_ref_code' => $result['referral_code']];
            $result2 = $this->crud->getWhereCustomSelect('rewards', $fields2, $conditions2)->row_array();
            $number_of_reg = $result2['number_of_reg'] + 1;
            $total_amount = $result2['total_amount'] + (200 * 0.15);
            if ($this->crud->update('rewards', $result2['id'], ['number_of_reg' => $number_of_reg, 'total_amount' => $total_amount])) {
                return true;
            }
        } else {
            return true;
        }
    }

    public function download_attachment()
    {
        if (!isset($id) || empty($id)) {
            $id = (int)$this->uri->segment(2);
        }
        $fields = implode(",", ['title', 'document']);
        $conditions = ['id' => $id];
        $result = $this->crud->getWhereCustomSelect('single_documents', $fields, $conditions)->row_array();
        $path = ADMIN_DOC . $result['document'];
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (file_exists($path)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($result['title'] . "." . $ext) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($path));
            flush(); // Flush system output buffer
            readfile($path);
        }
        exit;
    }

    public function download_group_attachment()
    {
        if (!isset($id) || empty($id)) {
            $id = (int)$this->uri->segment(2);
        }
        $fields = implode(",", ['title', 'document']);
        $conditions = ['id' => $id];
        $result = $this->crud->getWhereCustomSelect('group_documents', $fields, $conditions)->row_array();
        $path = ADMIN_DOC . $result['document'];
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (file_exists($path)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($result['title'] . "." . $ext) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($path));
            ob_clean();
            flush();
            readfile($path);
        }
        exit;
    }

    public function download($table, $fields, $conditions, $folder, $fetch, $text)
    {
        $result = $this->crud->getWhereCustomSelect($table, $fields, $conditions)->row_array();
        if ($result[$fetch] != null) {
            $path = $folder . $result[$fetch];
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (file_exists($path)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . basename($result[$text] . "." . $ext) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($path));
                flush(); // Flush system output buffer
                readfile($path);
            } else {
                $message = messageLoad('File not found for this this user.', DELETE);
                $this->session->set_flashdata('msg', $message);
            }
        } else {
            $message = messageLoad('Resume not uploaded of this user.', DELETE);
            $this->session->set_flashdata('msg', $message);
        }
    }

    public function changeStatus($table, $condition, $field)
    {
        $is_publish = ($this->crud->getWhereCustomSelect($table, $field, $condition)->row_array()[$field] == 1) ? '0' : '1';
        $this->crud->updateWhere($table, $condition, [$field => $is_publish]);
        return true;
    }

    public function razor_payment_slip()
    {
        if (!isset($id) || empty($id)) {
            $id = $this->uri->segment(3);
        }
        $sql = "select u.father_name,username,
u.name,u.contact_no, p.payment_id,p.coupon_key,p.created_at
,p.amount from users u inner join user_razor_payments p on u.id = p.user_id 
where u.id = '{$id}' and p.payment_status = '1'";
        $data = $this->crud->customQuery($sql)->row_array();
        $data['date'] = date('d-M-Y', strtotime($data['created_at']));
        $data['time'] = date('H:i:s a', strtotime($data['created_at']));
        $data['amount'] = $data['amount'] / 100;
        $this->load->view('payment-slip', $data);
    }

    public function information_slip()
    {
        if (!isset($id) || empty($id)) {
            $id = $this->uri->segment(3);
        }
        $fields = implode(",", [
            'name', 'father_name', 'dob', 'registration_date',
            'gender', 'school_name', 'class', 'address', 'district', 'state', 'pincode'
        ]);
        $data = $this->crud->getWhereCustomSelect('users', $fields, ['username' => $id])->row_array();
        $data['dob'] = date('d-M-Y', strtotime($data['dob']));
        $this->load->view('information-slip', $data);
    }

    // ------------------------------------------------------------------------

    public function addSchoolToFav($school_id)
    {
        if (!$this->checkSchoolFavStatus($school_id)) {
            $this->db->insert('user_fav_schools', array(
                'user_id' => $this->session->userdata('id'),
                'school_id' => intval($school_id),
                'user_type' => $this->session->userdata('level')
            ));

            if ($this->db->affected_rows() > 0)
                $this->session->set_flashdata('msg', messageLoad("School added to favourites.", INSERT));
            else
                $this->session->set_flashdata('msg', messageLoad("Error while adding school to favourites.", DELETE));
        } else
            $this->session->set_flashdata('msg', messageLoad("School already in favourites.", DELETE));
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function removeSchoolFromFav($school_id)
    {

        $this->db->delete('user_fav_schools', array(
            'user_id' => $this->session->userdata('id'),
            'school_id' => intval($school_id)
        ));

        if ($this->db->affected_rows() > 0)
            $this->session->set_flashdata('msg', messageLoad("School removed from favourites.", INSERT));
        else
            $this->session->set_flashdata('msg', messageLoad("Error while removing school from favourites.", DELETE));

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function LikeSchool($school_id)
    {
        if (!$this->checkSchoolLikeStatus($school_id)) {

            $this->db->insert('user_liked_schools', array(
                'user_id' => $this->session->userdata('id'),
                'school_id' => intval($school_id),
                'user_type' => $this->session->userdata('level')
            ));

            if ($this->db->affected_rows() > 0)
                $this->session->set_flashdata('msg', messageLoad("School added to liked.", INSERT));
            else
                $this->session->set_flashdata('msg', messageLoad("Error while adding school to liked.", DELETE));
        } else
            $this->session->set_flashdata('msg', messageLoad("School already in liked.", DELETE));

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function removeSchoolLike($school_id)
    {
        $this->db->delete('user_liked_schools', array(
            'user_id' => $this->session->userdata('id'),
            'school_id' => intval($school_id)
        ));

        if ($this->db->affected_rows() > 0)
            $this->session->set_flashdata('msg', messageLoad("School removed form liked.", INSERT));
        else
            $this->session->set_flashdata('msg', messageLoad("Error while removing school from liked.", DELETE));

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function addInstituteToFav($institute_id)
    {
        if (!$this->checkInstituteFavStatus($institute_id)) {
            $this->db->insert('user_fav_institutes', array(
                'user_id' => $this->session->userdata('id'),
                'institute_id' => intval($institute_id),
                'user_type' => $this->session->userdata('level')
            ));

            if ($this->db->affected_rows() > 0)
                $this->session->set_flashdata('msg', messageLoad("Institute added to favourites.", INSERT));
            else
                $this->session->set_flashdata('msg', messageLoad("Error while adding Institute to favourites.", DELETE));
        } else
            $this->session->set_flashdata('msg', messageLoad("Institute already in favourites.", DELETE));
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function removeInstituteFromFav($institute_id)
    {

        $this->db->delete('user_fav_institutes', array(
            'user_id' => $this->session->userdata('id'),
            'institute_id' => intval($institute_id)
        ));

        if ($this->db->affected_rows() > 0)
            $this->session->set_flashdata('msg', messageLoad("Institute removed from favourites.", INSERT));
        else
            $this->session->set_flashdata('msg', messageLoad("Error while removing Institute from favourites.", DELETE));

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function LikeInstitute($institute_id)
    {
        if (!$this->checkInstituteLikeStatus($institute_id)) {

            $this->db->insert('user_liked_institutes', array(
                'user_id' => $this->session->userdata('id'),
                'institute_id' => intval($institute_id),
                'user_type' => $this->session->userdata('level')
            ));

            if ($this->db->affected_rows() > 0)
                $this->session->set_flashdata('msg', messageLoad("Institute added to liked.", INSERT));
            else
                $this->session->set_flashdata('msg', messageLoad("Error while adding Institute to liked.", DELETE));
        } else
            $this->session->set_flashdata('msg', messageLoad("Institute already in liked.", DELETE));

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function removeInstituteLike($institute_id)
    {
        $this->db->delete('user_liked_institutes', array(
            'user_id' => $this->session->userdata('id'),
            'institute_id' => intval($institute_id)
        ));

        if ($this->db->affected_rows() > 0)
            $this->session->set_flashdata('msg', messageLoad("Institute removed form liked.", INSERT));
        else
            $this->session->set_flashdata('msg', messageLoad("Error while removing Institute from liked.", DELETE));

        redirect($_SERVER['HTTP_REFERER']);
    }





    public function checkSchoolLikeStatus($school_id)
    {
        $this->db->select('id')->where(array(
            'user_id' => $this->session->userdata('id'),
            'school_id' => intval($school_id)
        ))->get('user_liked_schools')->row_array();

        if ($this->db->affected_rows() > 0)
            return true;
        else
            return false;
    }

    public function checkInstituteLikeStatus($institute_id)
    {
        $this->db->select('id')->where(array(
            'user_id' => $this->session->userdata('id'),
            'institute_id' => intval($institute_id)
        ))->get('user_liked_institutes')->row_array();

        if ($this->db->affected_rows() > 0)
            return true;
        else
            return false;
    }

    public function checkSchoolFavStatus($school_id)
    {
        $this->db->select('id')->where(array(
            'user_id' => $this->session->userdata('id'),
            'school_id' => intval($school_id)
        ))->get('user_fav_schools')->row_array();

        if ($this->db->affected_rows() > 0)
            return true;
        else
            return false;
    }

    public function checkInstituteFavStatus($institute_id)
    {
        $this->db->select('id')->where(array(
            'user_id' => $this->session->userdata('id'),
            'institute_id' => intval($institute_id)
        ))->get('user_fav_institutes')->row_array();

        if ($this->db->affected_rows() > 0)
            return true;
        else
            return false;
    }

    public function getSchoolPrincipleProfile($school_id)
    {
        return $this->db->where('user_id', intval($school_id))->get('extra_profile')->row_array();
    }

    public function sendMsgToPrinciple($school_id)
    {
        if ($this->input->method() == 'post') {
            $this->db->insert('principle_messages', array(
                'user_id' => $this->session->userdata('id'),
                'school_id' => intval($school_id),
                'message' => $this->input->post('message', true)
            ));

            if ($this->db->affected_rows() > 0)
                $this->session->set_flashdata('msg', messageLoad("Message sent successfully.", INSERT));
            else
                $this->session->set_flashdata('msg', messageLoad("Error while sending your message.", DELETE));
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function primePlanDetails()
    {
        $this->load->view('prime_plan_details');
    }

    public function premiumPlanDetails()
    {
        $this->load->view('premium_plan_details');
    }

    public function saveUserLocation()
    {
        $this->session->set_userdata('geo_location_state', $this->input->post('state'));
        $this->session->set_userdata('lat', $this->input->post('lat'));
        $this->session->set_userdata('lng', $this->input->post('lng'));
        echo json_encode(array(
            'status' => 'success'
        ));
        exit;
    }
}
