<?php
class School extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->module('common/common');
        $this->load->model('website/School_info');
        $this->load->model('website/Comments');
        $this->load->model('website/Blog');
    }

    public function school_page_by_id()
    {

        if ($this->input->method() == 'post') {
            if ($this->session->userdata('level') == 3 || $this->session->userdata('level') == 5) {

                if (!$this->School_info->getUserFeatureRating($this->input->post('feature_id'))) {

                    if ($this->School_info->rateFeature() > 0) {
                        $this->session->set_flashdata('msg', messageLoad('Feature Rated Successfully.', INSERT));
                    } else {
                        $this->session->set_flashdata('msg', messageLoad('Error While Rating Feature.', DELETE));
                    }
                } else {
                    $this->session->set_flashdata('msg', messageLoad('You have alredy rated this feature.', DELETE));
                }
            } else {
                $this->session->set_flashdata('msg', messageLoad('You are not allowed to rate features.', DELETE));
            }
        }
        $school_data = $this->crud->getSchoolInfo(SCHOOL_ID);
        if ($school_data['school_id']) {
            $data = $this->loadDetails();
            $data['school'] = $school_data;
            $data['principle'] = $this->db->where('user_id', $school_data['school_id'])->get('extra_profile')->row_array();
            $data['blogs'] = $this->db->where('school_id', SCHOOL_ID)->get('school_social_blogs')->result_array();
            $data['slidder'] = $this->db->where('school_id', SCHOOL_ID)->get('school_slidder')->result_array();
          
            $data['cbse_links'] = $this->db->where('user_id', SCHOOL_ID)->get('cbse_links')->result_array();  //  New cbse links
            $data['notifications'] = $this->db->where('school_id', SCHOOL_ID)->get('school_notifications')->result_array();
            $data['events'] = $this->db->where('school_id', SCHOOL_ID)->get('school_events')->result_array();
            $data['likes'] = $this->db->where('school_id', $school_data['school_id'])->count_all_results('user_liked_schools');
            $data['fav'] = $this->db->where('school_id', $school_data['school_id'])->count_all_results('user_fav_schools');
            $data['reviews_count'] = $this->db->where(array(
                'page_id' => 'school_info/' . $school_data['school_id'],
                'status' => 1
            ))->count_all_results('comments');

            $data['st_ratio'] = $this->db->where('school_id', SCHOOL_ID)->get('student_teacher_ratio')->row_array();
            $past_results = $this->db->where('school_id', SCHOOL_ID)->get('school_past_results')->result_array();
            foreach ($past_results as $arr) {
                $data['past_results'][$arr['class']] = $arr;
            }
            $data['alumnies']['2019-20'] =
                $this->db->select('COUNT(*) as count')->where(array('school_id' => SCHOOL_ID, 'batch_year' => '2019-20'))->get('alumnis')->row_array()['count'];
            $data['alumnies']['2018-19'] =
                $this->db->select('COUNT(*) as count')->where(array('school_id' => SCHOOL_ID, 'batch_year' => '2018-19'))->get('alumnis')->row_array()['count'];
            $data['alumnies']['2017-18'] =
                $this->db->select('COUNT(*) as count')->where(array('school_id' => SCHOOL_ID, 'batch_year' => '2017-18'))->get('alumnis')->row_array()['count'];
            $data['alumnies']['2016-17'] =
                $this->db->select('COUNT(*) as count')->where(array('school_id' => SCHOOL_ID, 'batch_year' => '2016-17'))->get('alumnis')->row_array()['count'];
            $data['alumnies']['2015-16'] = $this->db->select('COUNT(*) as count')->where(array('school_id' => SCHOOL_ID, 'batch_year' => '2015-16'))->get('alumnis')->row_array()['count'];
            $data['alumnies']['list'] =  $this->db->where(array('school_id' => SCHOOL_ID))->get('alumnis')->result_array();
            $data['faculty']['list'] =  $this->db->where(array('school_id' => SCHOOL_ID))->get('faculties')->result_array();
            $data['head']['head_school_id'] = $data['school']['school_id'];

            $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);

            $this->session->set_userdata('logo',$school_data['logo']);
            $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
            $this->load->view('templates/school_header', $data);
            $this->load->view('pages/school-page', $data);
            $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
        } else
            redirect('/');
    }

    public function sendAccountInfoEmail($to, $data)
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

        $this->email->from('info.schotest@gmail.com', $data['school_name']);
        $this->email->to($to);
        // $this->email->cc($data['school_email']);
        $this->email->subject('Account Info');
        $this->email->message($this->load->view('email_template/info_email', $data, true));

        return $this->email->send();
    }

    public function studentForm()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $data = $this->make->fetch_data_from_post($_POST);

            if ($this->make->checkValueExistOrNot('users', 'email', $data['email'])) {
                $acc_type = $this->db->where('email', $data['email'])->get('users', 'username')->row_array()['acc_type'];
                switch ($acc_type) {
                    case 1:
                        $account = 'School';
                        break;
                    case 2:
                        $account = 'Student';
                        break;
                    case 3:
                        $account = 'BDE';
                        break;
                    case 4:
                        $account = 'STC User';
                        break;
                    case 5:
                        $account = 'Normal User';
                        break;
                    case 6:
                        $account = 'Employee';
                        break;
                    case 7:
                        $account = 'Institute';
                        break;
                    case 8:
                        $account = 'Teacher';
                        break;
                    default:
                        $account = 'another';
                        break;
                }

                $message = messageLoad('This E-mail is already registered with ' . $account . ' account. Please use another E-mail.', DELETE);
                $this->session->set_flashdata('msg', $message);
            } else {

                $school_data = $this->db->where(array('id' => SCHOOL_ID, 'acc_type' => 1))->get('users')->row_array();

                if ($school_data) {

                    $data['prefix'] = ($data['gender'] == 'Male') ? 'Mr' : 'Ms';
                    $data['name'] = ucwords($data['prefix'] . " " . $data['first_name'] . " " . $data['last_name']);
                    $data['father_name'] = ucwords($data['father_first_name'] . " " . $data['father_last_name']);
                    $data['address'] = $data['address1'] . " " . $data['address2'] . " " . $data['address3'];
                    $data['username'] = makeUsername(STUDENT);
                    $data['recovery_pass'] = makePassword();
                    $data['password'] = hashP($data['recovery_pass']);
                    $data['acc_type'] = STUDENT;
                    $data['email_varified'] = 1;
                    if (!empty($data['lid'])) {
                        $data['state'] = ucwords($this->crud->getWhere('locations', $data['lid'], 'state ASC')->row_array()['state']);
                    }
                    if (!empty($data['district_id'])) {
                        $data['district'] = ucwords($this->crud->getWhere('districts', $data['district_id'], 'district_name ASC')->row_array()['district_name']);
                    }
                    //upload student image
                    $filedata = $this->make->checkFileValidation($_FILES['image']);
                    if ($filedata['status'] === 0) {
                        $message = messageLoad($filedata['message'], DELETE);
                        $this->session->set_flashdata('msg', $message);
                        redirect($_SERVER['HTTP_REFERER']);
                    } else {
                        $retmpimg = $this->make->resizeImage($filedata['data']['tmp_name'], 137, 180, $filedata['extension']);
                        $num = uniqid();
                        $image_name = $num . '.' . $filedata['extension'];
                        $uploaded = ($filedata['extension'] == 'png') ?
                            imagepng($retmpimg, STUDENT_PATH . $image_name, 9) :
                            imagejpeg($retmpimg, STUDENT_PATH . $image_name, 100);
                        imagedestroy($retmpimg);
                        $data['image'] = ($uploaded) ? $image_name : 0;
                    }
                    //student data
                    $data = array_diff($data, [
                        $data['prefix'], $data['first_name'], $data['last_name'],
                        $data['father_first_name'], $data['father_last_name'],
                        $data['address1'], $data['address2'], $data['address3'], $data['code']
                    ]);
                    $user_id = $this->crud->insert('users', $data);

                    if ($this->db->affected_rows() > 0) {

                        $emailData = array(
                            'name' => $data['name'],
                            'username' => $data['username'],
                            'password' => $data['recovery_pass'],
                            'school_id' => SCHOOL_ID,
                            'school_email' => $school_data['email'],
                            'logo' => ($school_data['logo']) ? 'uploads/school_logo/' . $school_data['logo'] : 'assets/images/website/logo-circle.png',
                            'school_name' => $school_data['school_name']
                        );

                        $this->sendAccountInfoEmail($data['email'], $emailData);

                        $message = messageLoad("Registered Successfully. Your Login Credentials has been sent to your e-mail.", INSERT);
                        $this->session->set_flashdata('msg', $message);

                        redirect(current_url());
                    } else {
                        $message = messageLoad("Error while saving data.", DELETE);
                        $this->session->set_flashdata('msg', $message);
                    }
                } else {
                    $message = messageLoad("Invalid School.", DELETE);
                    $this->session->set_flashdata('msg', $message);
                }
            }
        }

        $data = $this->loadDetails();
        $headData['title'] = 'Student Registeration';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;
        $data['header']['title'] = 'Student Registeration';
        $data['header']['pageName'] = 'Student Registration';
        $data['page']['class'] = json_decode($this->common->getClass(true), true)['data'];
        $data['page']['section'] = json_decode($this->common->getSection(true), true)['data'];
        $data['page']['location'] = json_decode($this->common->getLocation(true), true)['data'];

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/student-form', $data['page']);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function teacherForm()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('contact_no', 'Phone Number', 'required|numeric|regex_match[/^[0-9]{10}$/]');

            if ($this->form_validation->run()) {

                $school_data = $this->db->where(array('id' => SCHOOL_ID, 'acc_type' => 1))->get('users')->row_array();

                if ($school_data) {

                    $post = $this->make->fetch_data_from_post($_POST);
                    $data['prefix'] = ($post['gender'] == 'Male') ? "Mr" : "Ms";
                    $name = ucwords($data['prefix'] . " " . $post['first_name'] . " " . $post['last_name']);
                    $username = makeUsername(TEACHER);
                    $pass = makePassword();

                    $insertData = array(
                        'name' => $name,
                        'role' => 'faculty',
                        'dob' => $post['dob'],
                        'school_name' => $post['school_name'],
                        'passout_year' => $post['passout_year'],
                        'qualification' => $post['qualification'],
                        'exp' => $post['exp'],
                        'designation' => $post['designation'],
                        'email' => $post['email'],
                        'contact_no' => $post['contact_no'],
                        'username' => $username,
                        'recovery_pass' => $pass,
                        'password' => hashP($post['pass']),
                        'acc_type' => TEACHER,
                        'school_id' => SCHOOL_ID,
                        'email_varified' => 1
                    );

                    if ($this->make->checkValueExistOrNot('users', 'email', $post['email'])) {
                        $acc_type = $this->db->where('email', $post['email'])->get('users', 'username')->row_array()['acc_type'];
                        switch ($acc_type) {
                            case 1:
                                $account = 'School';
                                break;
                            case 2:
                                $account = 'Student';
                                break;
                            case 3:
                                $account = 'BDE';
                                break;
                            case 4:
                                $account = 'STC User';
                                break;
                            case 5:
                                $account = 'Normal User';
                                break;
                            case 6:
                                $account = 'Employee';
                                break;
                            case 7:
                                $account = 'Institute';
                                break;
                            case 8:
                                $account = 'Teacher';
                                break;
                            default:
                                $account = 'another';
                                break;
                        }

                        $message = messageLoad('This E-mail is already registered with ' . $account . ' account. Please use another E-mail.', DELETE);
                        $this->session->set_flashdata('msg', $message);
                    } else {

                        $lastUserId = $this->crud->insert('users', $insertData);

                        if ($this->db->affected_rows() > 0) {

                            $emailData = array(
                                'name' => $name,
                                'username' => $username,
                                'password' => $pass,
                                'school_id' => SCHOOL_ID,
                                'school_email' => $school_data['email'],
                                'logo' => ($school_data['logo']) ? 'uploads/school_logo/' . $school_data['logo'] : 'assets/images/website/logo-circle.png',
                                'school_name' => $school_data['school_name']
                            );

                            $this->sendAccountInfoEmail($post['email'], $emailData);

                            $message = messageLoad("Registered Successfully. Your Login Credentials has been sent to your e-mail.", INSERT);
                            $this->session->set_flashdata('msg', $message);

                            redirect(current_url());
                        } else {
                            $message = messageLoad("Error while saving data.", DELETE);
                            $this->session->set_flashdata('msg', $message);
                        }
                    }
                } else {
                    $message = messageLoad("Invalid School.", DELETE);
                    $this->session->set_flashdata('msg', $message);
                }
            }
        }
        $data = $this->loadDetails();
        $headData['title'] = 'Teacher Registration';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;
        $data['header']['title'] = 'Teacher Registration';
        $data['header']['pageName'] = 'Teacher Registration';

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/teacher-form', $data['page']);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function about()
    {
        $data = $this->loadDetails();
        $headData['title'] = 'About';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;

        $data['header']['pageName'] = 'About';
        $data['header']['title'] = 'About';
        $school_data = $this->crud->getSchoolInfo(SCHOOL_ID);
        $data['school'] = $school_data;
        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['school']['school_id'];

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/about-us', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function notifications()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Notifications';
        $data['header']['title'] = 'Notifications';
        $data['notifications'] = $this->crud->getWhereCustom('school_notifications', 'school_id', SCHOOL_ID)->result_array();
        $school_data = $this->crud->getSchoolInfo(SCHOOL_ID);
        $data['school'] = $school_data;
        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['school']['school_id'];

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/notifications', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function course()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Course';
        $data['header']['title'] = 'Course';
        //echo SCHOOL_ID; die();
        $data['notifications'] = $this->crud->getWhereCustom('institute_courses', 'institute_id', SCHOOL_ID)->result_array();
        $school_data = $this->crud->getSchoolInfo(SCHOOL_ID);
        $data['school'] = $school_data;
        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['school']['school_id'];

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/school_header', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/course', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function schoolGallery()
    {
        $this->load->helper('text');
        $data = $this->loadDetails();



        $headData['title'] = 'Gallery';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;

        $data['header']['pageName'] = 'Gallery';
        $data['header']['title'] = 'Gallery';

        $school_data = $this->crud->getSchoolInfo(SCHOOL_ID);
        $data['school'] = $school_data;
        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['school']['school_id'];

        $data['gallery_data'] = $this->crud->show_school_gallery(SCHOOL_ID);

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/school_gallery', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function school_contact_us()
    {

        $data = $this->loadDetails();

        $headData['title'] = 'Contact us';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;

        $data['header']['pageName'] = 'Contact';
        $data['header']['title'] = 'Contact';

        $school_data = $this->crud->getSchoolInfo(SCHOOL_ID);

        $data['school'] = $school_data;
        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['school']['school_id'];

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/school_contact_us', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    } //school_contact_us function end.

    public function inquiry()
    {
        if ($this->input->method() === 'post') {
            $details = [
                "name" => clear($this->input->post('name')),
                "email" => clear($this->input->post('email')),
                "mobile" => clear($this->input->post('mobile')),
                "subject" => clear($this->input->post('subject')),
                "message" => clear($this->input->post('message')),
                "date" => date('Y-m-d H:i:s'),
                'user_id' => SCHOOL_ID
            ];

            $config = array(
                [
                    'field' => "name",
                    'label' => "Name",
                    'rules' => "trim|required"
                ],
                [
                    'field' => "email",
                    'label' => "Email",
                    'rules' => "trim|required|valid_email",
                ],
                [
                    'field' => "mobile",
                    'label' => "Mobile",
                    'rules' => "trim|required",
                ],
                [
                    'field' => "subject",
                    'label' => "Subject",
                    'rules' => "trim|required",
                ],
                [
                    'field' => "message",
                    'label' => "Message",
                    'rules' => "trim|required",
                ]
            );
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run()) {

                $this->db->insert('school_contact_us_data', $details);
                if ($this->db->affected_rows() == 1) {
                    $this->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
                    redirect(base_url('school-contact-us/' . SCHOOL_ID));
                } else {
                    $this->session->set_flashdata('msg',  messageLoad('Something is wrong.', DELETE));
                    redirect(base_url('school-contact-us/' . SCHOOL_ID));
                }
            } else {
                $this->session->set_flashdata('msg', messageLoad('Please fill all fields correctly and try again.', DELETE));
                redirect(base_url('school-contact-us/' . SCHOOL_ID));
            }
        } else {
            redirect(base_url('school-contact-us/' . SCHOOL_ID));
        }
    }
    // inquiry function end.

    public function joinEvent()
    {
        $referrer = $_SERVER['HTTP_REFERER'];
        if ($this->input->method() === 'post') {
            $details = [
                'school_id' => SCHOOL_ID,
                "name" => clear($this->input->post('event_name')),
                "email" => clear($this->input->post('event_email')),
                "event_id" => clear($this->input->post('event_id')),
                "event_title" => clear($this->input->post('event_title')),
                "phone" => clear($this->input->post('event_phone')),
                "message" => clear($this->input->post('event_message')),
                "created_at" => date('Y-m-d H:i:s')
            ];
            $rules = array(
                [
                    'field' => "event_name",
                    'label' => "Name",
                    'rules' => "trim|required"
                ],
                [
                    'field' => "event_email",
                    'label' => "Email",
                    'rules' => "trim|required|valid_email",
                ],
                [
                    'field' => "event_phone",
                    'label' => "Phone",
                    'rules' => "trim|required|regex_match[/[0-9]{10}/]",
                ],
                [
                    'field' => "event_message",
                    'label' => "Message",
                    'rules' => "trim|required",
                ]
            );
            $this->form_validation->set_rules($rules);
            if ($this->form_validation->run()) {
                // check for redundant data
                $sql = "SELECT id FROM school_event_joiners WHERE email = '$details[email]' OR phone = '$details[phone]' ";
                $data = $this->crud->customQuery($sql)->num_rows();
                if ($data === 0) {
                    $this->db->insert('school_event_joiners', $details);

                    //$this->crud->insert('event_joiners', $details)
                    if ($this->db->affected_rows() == 1) {
                        $this->session->set_flashdata('msg', messageLoad('Thank you, we have received your request. We will contact you shortly.', INSERT));
                        redirect($referrer);
                    } else {
                        $this->session->set_flashdata('msg', messageLoad('Sorry, please try again.', DELETE));
                        redirect($referrer);
                    }
                } else {
                    $this->session->set_flashdata('msg', messageLoad('We have already received your request.', DELETE));
                    redirect($referrer);
                }
            } else {
                $this->session->set_flashdata('msg', messageLoad('Please fill all fields correctly and try again.', DELETE));
                redirect($referrer);
            }
        } else {
            redirect($referrer);
        }
    }


    public function school_page_blog($id)
    {
        $data = $this->loadDetails();

        // $school_data = $this->crud->getSchoolInfo(intval($id));
        $data['header']['pageName'] = 'CONTRIBUTION TOWARDS SOCIETY';
        $data['page']['details'] = $this->crud->getWhere('school_social_blogs', $id)->row_array();
        $data['page']['school'] = $school_data =  $this->crud->getSchoolInfo(intval($data['page']['details']['school_id']));


        $data['page']['socialData'] = $this->db->get_where('user_social_links', ['user_id' => $school_data['school_id']])->result_array();
        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['page']['school']['school_id'];
        $data['header']['title'] = $data['page']['details']['title'];

        if ($data['page']['details']) {

            $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
            $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
            // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
            $this->load->view('pages/school-blog-details', ($data['page']) ? $data['page'] : []);
            $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
        } else
            redirect('/');
    }

    public function schoolNotificationDetails($id)
    {


         $data = $this->loadDetails();

        $data['header']['pageName'] = 'School Notification Details';
        $data['page']['details'] = $this->crud->getWhere('school_notifications', $id)->row_array();

        $data['page']['school'] = $school_data =  $this->crud->getSchoolInfo(intval($data['page']['details']['school_id']));


        $data['page']['socialData'] = $this->db->get_where('user_social_links', ['user_id' => $school_data['school_id']])->result_array();

        $data['header']['title'] = $data['page']['details']['title'];

        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['page']['school']['school_id'];

        if ($data['page']['details']) {

          $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
          $this->load->view('templates/school_header', ($data['header']) ? $data['header'] : []);
          // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
          $this->load->view('pages/school-notification-details', $data);
          $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);

        } else
            redirect('/');
    }
    //schoolNotificationDetails function end.

    public function schoolCourseDetails($id)
    {


        $data['header']['pageName'] = 'School Course Details';
        $data['page']['details'] = $this->crud->getWhere('institute_courses', $id)->row_array();

        $data['page']['school'] = $school_data =  $this->crud->getSchoolInfo(intval($data['page']['details']['school_id']));


        $data['page']['socialData'] = $this->db->get_where('user_social_links', ['user_id' => $school_data['school_id']])->result_array();

        $data['header']['title'] = $data['page']['details']['title'];

        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['head']['head_school_id'] = $data['page']['school']['school_id'];

        if ($data['page']['details']) {

          $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
          $this->load->view('templates/school_header', ($data['header']) ? $data['header'] : []);
            // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
            $this->load->view('pages/school-course-details', ($data['page']) ? $data['page'] : []);
            $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
        } else
            redirect('/');
    }

    public function schoolEventDetails($id)
    {

        /*get all data of head section like meta tags and page title*/
        $headData['title'] = 'School Event Details';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;

        $data['page']['details'] = $this->crud->getWhere('school_events', $id)->row_array();
        $data['page']['school'] = $school_data =  $this->crud->getSchoolInfo(intval($data['page']['details']['school_id']));
        $data['page']['socialData'] = $this->db->get_where('user_social_links', ['user_id' => $school_data['school_id']])->result_array();
        $data['header']['pageName'] = 'School Event Details';

        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['header']['title'] = $data['page']['details']['title'];
        $data['head']['head_school_id'] =  $data['page']['school']['school_id'];



        $this->load->view('templates/head', $data['head']);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/school-event-details', $data['page']);
        $this->load->view('templates/footer');
    }

    // public function show404()
    // {
    //     redirect(base_url());
    // }

    // public function loadLayout($pageName, $data = [], $layout = HOME_LAYOUT_FOLDER)
    // {
    //     if ($pageName) {
    //         $this->load->view($layout . 'head', ($data['head']) ? $data['head'] : []);
    //         $this->load->view($layout . 'header', ($data['header']) ? $data['header'] : []);
    //         $this->load->view($pageName, ($data['page']) ? $data['page'] : []);
    //         $this->load->view($layout . 'footer', ($data['footer']) ? $data['footer'] : []);
    //     } else {
    //         show_404();
    //     }
    // }

    public function events()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Events';
        $data['page']['events'] = $this->crud->getSchoolEvents(SCHOOL_ID);

        $data['page']['school'] = $school_data =  $this->crud->getSchoolInfo(SCHOOL_ID);
        $data['page']['socialData'] = $this->db->get_where('user_social_links', ['user_id' => $school_data['school_id']])->result_array();

        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['header']['title'] = 'Events';
        $data['head']['head_school_id'] =  $data['page']['school']['school_id'];



        $this->load->view('templates/head', $data['head']);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/events', $data['page']);
        $this->load->view('templates/footer');

        // $this->loadLayout('', $data, PAGE_LAYOUT_FOLDER);
    }

    public function blogs($no_of_page)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'School Blogs';
        $config['base_url'] = base_url("school/blogs/" . SCHOOL_ID . '/');
        $config['per_page'] = 10;
        $config['page'] = $no_of_page;

        $data['page']['school'] = $school_data =  $this->crud->getSchoolInfo(intval(SCHOOL_ID));
        $data['page']['socialData'] = $this->db->get_where('user_social_links', ['user_id' => $school_data['school_id']])->result_array();

        $data['head']['school_home_page'] = url_title($school_data['school_name'] . '-' . $school_data['address'], 'dash', true);
        $data['header']['title'] = 'Blogs';
        $data['head']['head_school_id'] =  $data['page']['school']['school_id'];


        $config['total_rows'] = $this->db->get_where('school_social_blogs', ['school_id' => SCHOOL_ID])->num_rows();
        $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
        $data['page']['popularBlogs'] = $this->crud->getWhereWithLimit('school_social_blogs', ['status' => 0, 'school_id' => SCHOOL_ID], $config['per_page'], (int) ($config['per_page'] * $config['page']), 'time desc')->result_array();
        $data['page']['latestBlogs'] = $this->crud->getWhereWithLimit('school_social_blogs', ['status' => 0, 'school_id' => SCHOOL_ID], $config['per_page'], (int) ($config['per_page'] * $config['page']), 'id desc')->result_array();
        $data['page']['pagination'] = $this->make->createPaginationLinksForWebsite($config);


        $this->load->view('templates/head', $data['head']);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/blogs', $data['page']);
        $this->load->view('templates/footer');
    }

    public function loadDetails()
    {
        $data = [];
        $s_info = $this->db->select('logo,school_name,information,address')->where('id', SCHOOL_ID)->get('users')->row_array();
        /*get all data of head section like meta tags and page title*/
        $headData['title'] = ($s_info["school_name"])?$s_info["school_name"]:'SchoTest | Ranking and Rating of Schools';
        $headData['keywords'] = ($s_info["address"])?$s_info["address"]:'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = ($s_info["information"])?$s_info["information"]:'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;
        /*get all data of header section*/

        $data['header']['logo'] = $s_info['logo'];
        // $order = implode(" ", ['state', 'asc']); //pass as string
        // $start = ['0' => '---Select Location---'];
        // $data['header']['locations'] = optionFormat($this->crud->get('locations', $order)->result_array(), $start, 'state');
        /*get all the information about page*/
        $data['page'] = [];
        /*get all data of footer section*/
        $data['footer'] = $this->db->select('information, email, contact_no, address')->where('id', SCHOOL_ID)->get('users')->row_array();
        // $fields = implode(',', ['email', 'phone', 'address']);
        // $footer = $this->crud->getWhereCustomSelect('contacts', $fields, ['id' => 1])->row_array();
        // $data['footer']['email'] = $footer['email'];
        // $data['footer']['phone'] = $footer['phone'];
        // $data['footer']['address'] = $footer['address'];
        // $fields = implode(",", ['title', 'url', 'icon', 'color']);
        // $social = $this->crud->getWhereCustomSelect('links', $fields, ['is_publish' => 1])->result_array();
        // $data['footer']['social'] = $social;
        // $data['footer']['information'] = "At SchoTest, we provide ample opportunities to
        //  unearth the latent potential of the students by aiding them financially and
        //  academically through our \"Scholars of India\" initiative.
        //  It is a scholarship programme whereby awards will be dispersed to classes
        //  from 5th to 12th in three different categories- District, State and National.";
        // $data['footer']['newsNote'] = 'Drop your e-mails, so that you don’t miss any important updates from SchoTest.';
        return $data;
    }
}
