<?php
class Home extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->module('common/common');
        $this->load->model('website/Institute_info');
        $this->load->model('website/Comments');
        $this->load->model('website/Blog');
    }

    public function index()
    {
    }
    public function institute_page_by_id()
    {
        $institute_data = $this->crud->getInstituteInfo(INSTITUTE_ID);
        $data = $this->loadDetails();
        $data['institute'] = $institute_data;
        $data['principle'] = $this->db->where('user_id', INSTITUTE_ID)->get('extra_profile')->row_array();
        $data['blogs'] = $this->db->where('institute_id', INSTITUTE_ID)->get('institute_social_blogs')->result_array();
        $data['gallery_img'] = $this->db->where('institute_id', INSTITUTE_ID)->get('institute_gallery')->result_array();
      //  print_r($data['gallery_img']); die();
        $data['notifications'] = $this->db->where('institute_id', INSTITUTE_ID)->get('institute_notifications')->result_array();
        $data['slidder_data'] = $this->db->where('school_id', INSTITUTE_ID)->get('school_slidder')->result_array();
        $data['events'] = $this->db->where('institute_id', INSTITUTE_ID)->get('institute_events')->result_array();
        $data['reviews_count'] = $this->db->where(array(
            'page_id' => 'institute_info/' . INSTITUTE_ID,
            'status' => 1
        ))->count_all_results('comments');

        $data['st_ratio'] = $this->db->where('institute_id', INSTITUTE_ID)->get('student_teacher_ratio')->row_array();
        $past_results = $this->db->where('institute_id', INSTITUTE_ID)->get('school_past_results')->result_array();
        foreach ($past_results as $arr) {
            $data['past_results'][$arr['class']] = $arr;
        }
        $data['alumnies']['2019-20'] =
            $this->db->select('COUNT(*) as count')->where(array('institute_id' => INSTITUTE_ID, 'batch_year' => '2019-20'))->get('alumnis')->row_array()['count'];
        $data['alumnies']['2018-19'] =
            $this->db->select('COUNT(*) as count')->where(array('institute_id' => INSTITUTE_ID, 'batch_year' => '2018-19'))->get('alumnis')->row_array()['count'];
        $data['alumnies']['2017-18'] =
            $this->db->select('COUNT(*) as count')->where(array('institute_id' => INSTITUTE_ID, 'batch_year' => '2017-18'))->get('alumnis')->row_array()['count'];
        $data['alumnies']['2016-17'] =
            $this->db->select('COUNT(*) as count')->where(array('institute_id' => INSTITUTE_ID, 'batch_year' => '2016-17'))->get('alumnis')->row_array()['count'];
        $data['alumnies']['2015-16'] = $this->db->select('COUNT(*) as count')->where(array('institute_id' => INSTITUTE_ID, 'batch_year' => '2015-16'))->get('alumnis')->row_array()['count'];
        $data['alumnies']['list'] =  $this->db->where(array('institute_id' => INSTITUTE_ID))->get('alumnis')->result_array();
        $data['faculty']['list'] =  $this->db->where(array('institute_id' => INSTITUTE_ID))->get('faculties')->result_array();
        // $data["head"]['title'] = $institute_data['institute_name'];
        $data['head']['school_home_page'] = url_title($institute_data['institute_name'] . '-' . $institute_data['address'], 'dash', true);
        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/school_header', $data['header']);
        $this->load->view('pages/index', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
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

        $this->email->from('info.schotest@gmail.com', $data['institute_name']);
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

                $institute_data = $this->db->where(array('id' => INSTITUTE_ID, 'acc_type' => 7))->get('users')->row_array();

                if ($institute_data) {

                    $data['prefix'] = ($data['gender'] == 'Male') ? 'Mr' : 'Ms';
                    $data['name'] = ucwords($data['prefix'] . " " . $data['first_name'] . " " . $data['last_name']);
                    $data['father_name'] = ucwords($data['father_first_name'] . " " . $data['father_last_name']);
                    $data['address'] = $data['address1'] . " " . $data['address2'] . " " . $data['address3'];
                    $data['username'] = makeUsername(STUDENT);
                    $data['recovery_pass'] = makePassword();
                    $data['password'] = hashP($data['recovery_pass']);
                    $data['acc_type'] = STUDENT;
                    $data['institute_id'] = INSTITUTE_ID;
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
                            'institute_id' => INSTITUTE_ID,
                            'school_email' => $institute_data['email'],
                            'logo' => ($institute_data['logo']) ? 'uploads/institute_logo/' . $institute_data['logo'] : 'assets/images/website/logo-circle.png',
                            'institute_name' => $institute_data['institute_name']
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

                $institute_data = $this->db->where(array('id' => INSTITUTE_ID, 'acc_type' => 7))->get('users')->row_array();

                if ($institute_data) {

                    $post = $this->make->fetch_data_from_post($_POST);
                    $data['prefix'] = ($post['gender'] == 'Male') ? "Mr" : "Ms";
                    $name = ucwords($data['prefix'] . " " . $post['first_name'] . " " . $post['last_name']);
                    $username = makeUsername(TEACHER);
                    $pass = makePassword();

                    $insertData = array(
                        'name' => $name,
                        'role' => 'faculty',
                        'dob' => $post['dob'],
                        'institute_name' => $post['institute_name'],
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
                        'institute_id' => INSTITUTE_ID,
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
                                'institute_id' => INSTITUTE_ID,
                                'school_email' => $institute_data['email'],
                                'logo' => ($institute_data['logo']) ? 'uploads/institute_logo/' . $institute_data['logo'] : 'assets/images/website/logo-circle.png',
                                'institute_name' => $institute_data['institute_name']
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
        $data['school'] = $this->db->select('information')->where('id', INSTITUTE_ID)->get('users')->row_array();
        $data['header']['pageName'] = 'About';
        $data['header']['title'] = 'About';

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
        $data['notifications'] = $this->crud->getWhereCustom('institute_notifications', 'institute_id', INSTITUTE_ID)->result_array();

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/notifications', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function courses()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Courses';
        $data['header']['title'] = 'Courses';
        $data['notifications'] = $this->crud->getWhereCustom('institute_courses', 'institute_id', INSTITUTE_ID)->result_array();
       //print_r($data); die();
        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/courses', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }


    public function instituteGallery()
    {
        $this->load->helper('text');
        $data = $this->loadDetails();
        $headData['title'] = 'Gallery';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;
        $data['header']['pageName'] = 'Gallery';
        $data['header']['title'] = 'Gallery';
        $data['gallery_data'] = $this->db->where('institute_id', INSTITUTE_ID)->get('gallery_category')->result_array();

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/gallery', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function instituteGalleryDetail($institute_id,$cat_id)
    {
        $this->load->helper('text');
        $data = $this->loadDetails();
        $headData['title'] = 'Gallery';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;
        $data['header']['pageName'] = 'Gallery';
        $data['header']['title'] = 'Gallery';
        $data['gallery_data'] = $this->db->where('category_id', $cat_id)->get('institute_gallery')->result_array();
        $data['category_detail'] = $this->db->where('id', $cat_id)->get('gallery_category')->row_array();
      //  print_r(  $data['category_detail']['title']); die();

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        // $this->load->view('templates/header', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/galleryDetail', $data);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function institute_contact_us()
    {
        $data = $this->loadDetails();
        $data['page']['institute'] = $this->db->select('address, contact_no, email, institute_id, lat, lng')->where('id', INSTITUTE_ID)->get('users')->row_array();

        $headData['title'] = 'Contact us';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $data['head'] = $headData;
        $data['header']['pageName'] = 'Contact';
        $data['header']['title'] = 'Contact';
        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/contact_us', $data['page']);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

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
                'user_id' => INSTITUTE_ID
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
                    redirect(base_url('contact-us'));
                } else {
                    $this->session->set_flashdata('msg',  messageLoad('Something is wrong.', DELETE));
                    redirect(base_url('contact-us'));
                }
            } else {
                $this->session->set_flashdata('msg', messageLoad('Please fill all fields correctly and try again.', DELETE));
                redirect(base_url('contact-us'));
            }
        } else {
            redirect(base_url('contact-us'));
        }
    }

    public function joinEvent()
    {
        $referrer = $_SERVER['HTTP_REFERER'];
        if ($this->input->method() === 'post') {
            $details = [
                'institute_id' => INSTITUTE_ID,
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

    public function institute_page_blog($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'CONTRIBUTION TOWARDS SOCIETY';
        $data['page']['details'] = $this->crud->getWhere('institute_social_blogs', $id)->row_array();
        $data['header']['title'] = $data['page']['details']['title'];
        if ($data['page']['details']) {
            $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
            $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
            $this->load->view('pages/blog-details', ($data['page']) ? $data['page'] : []);
            $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
        } else
            redirect(base_url());
    }

    public function instituteNotificationDetails($id)
    {
        $data = $this->loadDetails();
        $data['page']['details'] = $this->crud->getWhere('institute_notifications', $id)->row_array();


        $headData['title'] = $data['page']['details']['title'];
        $headData['keywords'] = '';
        $headData['description'] = '';
        $data['head'] = $headData;

        $data['header']['pageName'] = 'Notification Details';
        $data['header']['title'] = 'Notification > ' . $data['page']['details']['title'];
        if ($data['page']['details']) {
            $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
            $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
            $this->load->view('pages/notification-details', ($data['page']) ? $data['page'] : []);
            $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
        } else
            redirect(base_url());
    }

    public function instituteCourseDetails($id)
    {
        $data = $this->loadDetails();
        $data['page']['details'] = $this->crud->getWhere('institute_courses', $id)->row_array();


        $headData['title'] = $data['page']['details']['title'];
        $headData['keywords'] = '';
        $headData['description'] = '';
        $data['head'] = $headData;

        $data['header']['pageName'] = 'Course Details';
        $data['header']['title'] = 'Course > ' . $data['page']['details']['title'];

        if ($data['page']['details']) {
          $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
          $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
            $this->load->view('pages/courses_detail', ($data['page']) ? $data['page'] : []);
            $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
        } else
            redirect(base_url());
    }

    public function instituteEventDetails($id)
    {
        $data['page']['details'] = $this->crud->getWhere('institute_events', $id)->row_array();

        $headData['title'] = $data['page']['details']['title'];
        $headData['keywords'] = '';
        $headData['description'] = '';
        $data['head'] = $headData;
        $data['header']['pageName'] = 'Institute Event Details';
        $data['header']['title'] = $data['page']['details']['title'];
        $this->load->view('templates/head', $data['head']);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/event-details', $data['page']);
        $this->load->view('templates/footer');
    }

    public function events()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Events';
        $data['page']['events'] = $this->crud->getEvents(INSTITUTE_ID);
        $data['header']['title'] = 'Events';
        $this->load->view('templates/head', $data['head']);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/events', $data['page']);
        $this->load->view('templates/footer');
    }


    public function blogs($no_of_page)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'School Blogs';
        $config['base_url'] = base_url("school/blogs/" . INSTITUTE_ID . '/');
        $config['per_page'] = 10;
        $config['page'] = $no_of_page;
        $data['header']['title'] = 'Blogs';
        $config['total_rows'] = $this->db->get_where('institute_social_blogs', ['institute_id' => INSTITUTE_ID])->num_rows();
        $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
        $data['page']['popularBlogs'] = $this->crud->getWhereWithLimit('institute_social_blogs', ['status' => 0, 'institute_id' => INSTITUTE_ID], $config['per_page'], (int) ($config['per_page'] * $config['page']), 'time desc')->result_array();
        $data['page']['latestBlogs'] = $this->crud->getWhereWithLimit('institute_social_blogs', ['status' => 0, 'institute_id' => INSTITUTE_ID], $config['per_page'], (int) ($config['per_page'] * $config['page']), 'id desc')->result_array();
        $data['page']['pagination'] = $this->make->createPaginationLinksForWebsite($config);

        $this->load->view('templates/head', $data['head']);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        $this->load->view('pages/blogs', $data['page']);
        $this->load->view('templates/footer');
    }

    public function loadDetails()
    {
        $data = [];
        /*get all data of head section like meta tags and page title*/
        $seo_data=$this->db->select('site_title, site_description, seo_keyword')->where('id', INSTITUTE_ID)->get('users')->row_array();

        $headData['title'] = $seo_data['site_title'];
        $headData['keywords'] = $seo_data['seo_keyword'];
        $headData['description'] = $seo_data['site_description'];
        $data['head'] = $headData;
        $data['header']['logo'] = $this->db->select('logo')->where('id', INSTITUTE_ID)->get('users')->row_array()['logo'];
        $data['page'] = [];
        $data['footer'] = $this->db->select('information, email, contact_no, address')->where('id', INSTITUTE_ID)->get('users')->row_array();
        return $data;
    }
}
