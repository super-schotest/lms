<?php

/**
 * Created by PhpStorm.
 * Date: 11-Apr-19
 * Time: 3:43 PM
 */

require_once 'application/libraries/Razor/Razorpay.php';
require_once 'application/libraries/Razor/Razorpay/Api.php';
require_once 'application/libraries/Razor/Errors/SignatureVerificationError.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class Home extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        /*stop form resubmission*/
        header('Last-Modified:' . gmdate('D, d M Y H:i:s') . 'GMT');
        header('Cache-Control:no-cache, must-revalidate, max-age=0');
        header('Cache-Control:post-check=0, pre-check=0', false);
        header('Pragma: no-cache');
        /*stop form resubmission*/
        $this->load->module('common/common');
        $this->load->model('School_info');
        $this->load->model('Institute_info');
        $this->load->model('Comments');
        $this->load->model('Blog');
        $this->load->model('Website');
    }

    public function index()
    {
        $data = $this->loadDetails();
        $data['page']['school'] = $this->crud->getHomeSchools();
        $data['page']['latest'] = $this->crud->getEvents()['previousEvents'];
        $data['page']['upcoming'] = $this->crud->getEvents()['upcomingEvents'];
        $data['page']['blogs'] = $this->crud->getBlogs();
        $data['page']['bde'] = $this->crud->getBde();
        $data['page']['associate'] = $this->crud->getAssociates();
        $data['page']['schoolsCount'] = $this->crud->getWhereCustom('users', 'acc_type', 1)->num_rows();
        $data['page']['studentsCount'] = $this->crud->getWhereCustom('users', 'acc_type', 2)->num_rows() + 2900;
        $data['page']['eventsCount'] = $this->crud->get('events')->num_rows();
        $data['page']['name'] = $this->config->item('name');
        $data['page']['reviews'] = $this->config->item('reviews');
        $data['page']['associates'] = $this->config->item('associates');
        $data['page']['founder'] = $this->config->item('founder');
        $data['page']['notifications'] = $this->crud->customQuery('SELECT * FROM `notifications` WHERE is_publish = 1 ORDER BY date DESC LIMIT 0,6')->result_array();
        $this->loadLayout('main', $data);
        $this->Website->increaseSiteVisitors();
    }


    public function thankyou()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Thank You';
        $this->loadLayout('thankyou', $data, PAGE_LAYOUT_FOLDER);
    }

    public function changeLocation()
    {
        if (!empty($_POST)) {
            $data = $this->loadDetails();
            $order = implode(' ', ['state', 'asc']); //pass as string
            $start = ['0' => '---Select Location---'];
            $data['header']['locations'] = optionFormat($this->crud->get('locations', $order)->result_array(), $start, 'state');
            $_SESSION['location'] = ($_POST['location']) ? $_POST['location'] : 0;
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function events()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Events';
        $data['page']['events'] = $this->crud->getEvents();
        $this->loadLayout('events', $data, PAGE_LAYOUT_FOLDER);
    }

    public function eventDetails($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Events';
        $data['page']['details'] = $this->crud->getWhere('events', $id)->row_array();
        $data['head']['title'] = $data['page']['details']['title'];
        $data['head']['description'] = $data['page']['details']['short_desc'];
        $this->loadLayout('event-details', $data, PAGE_LAYOUT_FOLDER);
    }

    public function eventDetailsByTitle($title)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Events Details';
        $data['page']['details'] = $this->crud->getWhereCustom('events', 'url_title', $title)->row_array();
        $data['head']['title'] = $data['page']['details']['title'];
        $data['head']['description'] = $data['page']['details']['short_desc'];
        $this->loadLayout('event-details', $data, PAGE_LAYOUT_FOLDER);
    }

    public function schoolEventDetails($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'School Event Details';
        $data['page']['details'] = $this->crud->getWhere('school_events', $id)->row_array();
        $data['header']['school_id'] = $data['page']['details']['school_id'];
        $data['header']['title'] = $data['page']['details']['title'];

        $this->load->view(PAGE_LAYOUT_FOLDER . 'head', ($data['head']) ? $data['head'] : []);
        $this->load->view(PAGE_LAYOUT_FOLDER . 'school-blog-header', ($data['header']) ? $data['header'] : []);
        $this->load->view('school-event-details', ($data['page']) ? $data['page'] : []);
        $this->load->view(PAGE_LAYOUT_FOLDER . 'footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function greatInfluencer($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Great Influencer';
        $data['page']['details'] = $this->crud->getWhere('great_influencers', $id)->row_array();
        if ($data['page']['details']) {

            $data['page']['related_influencers'] = $this->db->where("`is_publish` = 1 and id NOT IN ($id)")->order_by('id', 'RANDOM')->get('great_influencers')->result_array();
            $this->loadLayout('great-influencer-details', $data, PAGE_LAYOUT_FOLDER);
        } else
            redirect('/');
    }

    public function joinEvent()
    {
        $referrer = $_SERVER['HTTP_REFERER'];
        if ($this->input->method() === 'post') {
            $details = [
                "event_id" => clear($this->input->post('event_id')),
                "name" => clear($this->input->post('event_name')),
                "email" => clear($this->input->post('event_email')),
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
                $sql = "SELECT * FROM event_joiners WHERE event_id = '$details[event_id]' AND (email = '$details[email]' OR phone = '$details[phone]')";
                $data = $this->crud->customQuery($sql)->num_rows();
                if ($data === 0) {
                    //$this->crud->insert('event_joiners', $details)
                    if (true) {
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

    public function blogs($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Blogs';
        $config['base_url'] = base_url("blogs/");
        $config['per_page'] = 10;
        $config['page'] = $id;
        $config['total_rows'] = $this->crud->countAll('blogs');
        $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
        $data['page']['categories'] = $this->crud->customQuery('SELECT c.name, c.id, (SELECT COUNT(category_id) as num from blogs as b WHERE c.id = b.category_id AND is_publish = 1) category_count from blog_categories as c')->result_array();
        $data['page']['popularBlogs'] = $this->crud->getWhereWithLimit('blogs', ['is_publish' => 1], $config['per_page'], (int) ($config['per_page'] * $config['page']), 'popular desc')->result_array();
        $data['page']['latestBlogs'] = $this->crud->getWhereWithLimit('blogs', ['is_publish' => 1], $config['per_page'], (int) ($config['per_page'] * $config['page']), 'date desc')->result_array();
        $data['page']['pagination'] = $this->make->createPaginationLinksForWebsite($config);

        $fields = implode(",", ['title', 'url', 'icon', 'color']);

        $data['page']['social_links'] = $this->crud->getWhereCustomSelect('links', $fields, ['is_publish' => 1])->result_array();

        $this->loadLayout('blogs', $data, PAGE_LAYOUT_FOLDER);
    }

    public function blogCategoryWise($id, $page)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Articles';
        $config['base_url'] = base_url("blogs/category/$id/");
        $config['per_page'] = 10;
        $config['page'] = $page;
        $config['total_rows'] = $this->crud->countWhere('blogs', "category_id = $id");
        $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
        $data['page']['categories'] = $this->crud->customQuery('SELECT c.name, c.id, (SELECT COUNT(category_id) as num from blogs as b WHERE c.id = b.category_id) category_count from blog_categories as c')->result_array();
        $data['page']['blogLists'] = $this->crud->getWhereCustomWithLimit('blogs', 'category_id', $id, $config['per_page'], (int) ($config['per_page'] * $config['page']))->result_array();
        $data['page']['pagination'] = $this->make->createPaginationLinksForWebsite($config);
        $this->loadLayout('blog-category-wise', $data, PAGE_LAYOUT_FOLDER);
    }

    public function blogSearch($page)
    {
        if (isset($_POST['blog-search']) && $_POST['blog-search']) {
            $keyword = clear($this->input->post('blog-search', true));
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'Article Search';
            $config['base_url'] = base_url("blogs/search/");
            $config['per_page'] = 10;
            $config['page'] = $page;
            $config['total_rows'] = $this->crud->countWhere('blogs', "title LIKE '%$keyword%' OR description LIKE '%$keyword%'");
            $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
            $data['page']['categories'] = $this->crud->customQuery('SELECT c.name, c.id, (SELECT COUNT(category_id) as num from blogs as b WHERE c.id = b.category_id) category_count from blog_categories as c')->result_array();
            $data['page']['pagination'] = $this->make->createPaginationLinksForWebsite($config);
            $data['page']['keyword'] = $keyword;
            $offset = (int) ($config['per_page'] * $config['page']);
            $limit = $config['per_page'];
            $sql = "SELECT b.*, c.name as category_name FROM blogs as b LEFT JOIN blog_categories as c ON b.category_id = c.id WHERE b.title LIKE '%$keyword%' OR b.description LIKE '%$keyword%' LIMIT $offset, $limit";
            $data['page']['blogLists'] = $this->crud->customQuery($sql)->result_array();
            $this->session->set_userdata('blog-filter', $_POST);
            $this->loadLayout('blog-search-results', $data, PAGE_LAYOUT_FOLDER);
        } else {
            if ($this->session->userdata('blog-filter')) {
                $post = $this->session->userdata('blog-filter');
                $keyword = clear($post['blog-search']);
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'Article Search';
                $config['base_url'] = base_url("blogs/search/");
                $config['per_page'] = 1;
                $config['page'] = $page;
                $config['total_rows'] = $this->crud->countWhere('blogs', "title LIKE '%$keyword%' OR description LIKE '%$keyword%'");
                $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
                $data['page']['categories'] = $this->crud->customQuery('SELECT c.name, c.id, (SELECT COUNT(category_id) as num from blogs as b WHERE c.id = b.category_id) category_count from blog_categories as c')->result_array();
                $data['page']['pagination'] = $this->make->createPaginationLinksForWebsite($config);
                $data['page']['keyword'] = $keyword;
                $offset = (int) ($config['per_page'] * $config['page']);
                $limit = $config['per_page'];
                $sql = "SELECT b.*, c.name as category_name FROM blogs as b LEFT JOIN blog_categories as c ON b.category_id = c.id WHERE b.title LIKE '%$keyword%' OR b.description LIKE '%$keyword%' LIMIT $offset, $limit";
                $data['page']['blogLists'] = $this->crud->customQuery($sql)->result_array();
                $this->loadLayout('blog-search-results', $data, PAGE_LAYOUT_FOLDER);
            } else {
                redirect(base_url());
            }
        }
    }

    public function blogDetails($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Blog Details';
        $blogDetails = $this->crud->customQuery("SELECT b.*, c.name category_name FROM blogs as b LEFT JOIN blog_categories as c ON b.category_id = c.id WHERE b.id = $id")->row_array();
        // update the popular blog field

        if ($blogDetails['user_id']) {
            $user_data = $this->db->select('image,name')->where('id', $blogDetails['user_id'])->get('users')->row_array();
            $data['page']['user_image'] = $user_data['image'];
            $data['page']['user_name'] = $user_data['name'];
        }
        $this->crud->updateWhere('blogs', ['id' => $id], [
            'popular' => (int) ($blogDetails['popular'] + 1)
        ]);
        $data['page']['blogDetails'] = $blogDetails;
        $data['page']['popularBlogs'] = $this->crud->getWithLimit('blogs', 3, 0, 'popular desc')->result_array();
        $data['page']['popularBlogs'] = $this->crud->customQuery("SELECT * FROM blogs WHERE id != $blogDetails[id] ORDER BY popular DESC LIMIT 0, 3")->result_array();
        $data['page']['relatedBlogs'] = $this->crud->customQuery("SELECT * FROM blogs WHERE category_id = $blogDetails[category_id] AND id != $blogDetails[id] LIMIT 0, 3")->result_array();

        $data['head']['title'] = $blogDetails['title'];
        $data['head']['description'] = $blogDetails['short_desc'];
        $this->loadLayout('blog-details', $data, PAGE_LAYOUT_FOLDER);
    }

    public function blogDetailsByTitle($title)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Blog Details';
        $blogDetails = $this->crud->customQuery("SELECT b.*, c.name category_name FROM blogs as b LEFT JOIN blog_categories as c ON b.category_id = c.id WHERE b.url_title = '$title'")->row_array();
        // update the popular blog field

        if ($blogDetails['user_id']) {
            $user_data = $this->db->select('image,name')->where('id', $blogDetails['user_id'])->get('users')->row_array();
            $data['page']['user_image'] = $user_data['image'];
            $data['page']['user_name'] = $user_data['name'];
        }

        $this->crud->updateWhere('blogs', ['id' => $blogDetails['id']], [
            'popular' => (int) ($blogDetails['popular'] + 1)
        ]);
        $data['page']['blogDetails'] = $blogDetails;
        $data['page']['popularBlogs'] = $this->crud->getWithLimit('blogs', 3, 0, 'popular desc')->result_array();
        $data['page']['popularBlogs'] = $this->crud->customQuery("SELECT * FROM blogs WHERE id != $blogDetails[id] ORDER BY popular DESC LIMIT 0, 3")->result_array();
        $data['page']['relatedBlogs'] = $this->crud->customQuery("SELECT * FROM blogs WHERE category_id = $blogDetails[category_id] AND id != $blogDetails[id] LIMIT 0, 3")->result_array();

        $data['head']['title'] = $blogDetails['title'];
        $data['head']['description'] = $blogDetails['short_desc'];
        $this->loadLayout('blog-details', $data, PAGE_LAYOUT_FOLDER);
    }

    public function bdeForm()
    {
        $this->session->set_flashdata('bde_reg', true);
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'BDE Registration';
        $data['page']['stream'] = json_decode($this->common->getStream(true), true)['data'];
        $data['page']['language'] = json_decode($this->common->getMedium(true), true)['data'];
        $data['page']['qualification'] = json_decode($this->common->getQualifications(true), true)['data'];
        $data['page']['exp'] = json_decode($this->common->getExperience(true), true)['data'];
        $data['page']['locations'] = optionFormat($this->crud->get('locations', 'state ASC')->result_array(), ["0 disabled='disabled'" => "Select Location"], 'state');
        $this->loadLayout('bde-form', $data, PAGE_LAYOUT_FOLDER);
    }

    public function userForm()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('contact_no', 'Phone Number', 'required|numeric|regex_match[/^[0-9]{10}$/]');

            if ($this->form_validation->run()) {

                $post = $this->make->fetch_data_from_post($_POST);
                $data['prefix'] = ($post['gender'] == 'Male') ? "Mr" : "Ms";
                $name = ucwords($data['prefix'] . " " . $post['first_name'] . " " . $post['last_name']);
                $username = makeUsername(SU);

                switch ($this->input->post('role', true)) {
                    case 'faculty': {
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
                                'recovery_pass' => $post['pass'],
                                'password' => hashP($post['pass']),
                                'acc_type' => SU
                            );
                            break;
                        }
                    case 'parent': {
                            $insertData = array(
                                'name' => $name,
                                'role' => 'parent',
                                'dob' => $post['dob'],
                                'school_name' => $post['school_name'],
                                'passout_year' => $post['passout_year'],
                                'qualification' => $post['qualification'],
                                'designation' => $post['designation'],
                                'email' => $post['email'],
                                'contact_no' => $post['contact_no'],
                                'username' => $username,
                                'recovery_pass' => $post['pass'],
                                'password' => hashP($post['pass']),
                                'acc_type' => SU
                            );
                            break;
                        }
                    case 'alumni': {
                            $insertData = array(
                                'name' => $name,
                                'role' => 'alumni',
                                'dob' => $post['dob'],
                                'school_name' => $post['school_name'],
                                'passout_year' => $post['passout_year'],
                                'qualification' => $post['qualification'],
                                'designation' => $post['designation'],
                                'alumni' => $post['alumni'],
                                'bio' => $post['description'],
                                'email' => $post['email'],
                                'contact_no' => $post['contact_no'],
                                'username' => $username,
                                'recovery_pass' => $post['pass'],
                                'password' => hashP($post['pass']),
                                'acc_type' => SU
                            );
                            break;
                        }
                }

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
                        case 5:
                            $account = 'Normal User';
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

                        $token = random_string('alnum', 40);

                        $this->db->insert('account_varification', array(
                            'user_id' => $lastUserId,
                            'token' => $token
                        ));

                        if ($this->db->affected_rows() > 0) {

                            $this->sendVerificatonEmail($post['email'], array('name' => $name, 'token' => base64_encode($token), 'username' => $username, 'password' => $post['pass']));

                            $message = messageLoad("You have registered successfully. Please verify your e-mail in order to activate your account.", INSERT);
                            $this->session->set_flashdata('msg', $message);
                        } else {
                            $message = messageLoad("Error while sending E-mail.", DELETE);
                            $this->session->set_flashdata('msg', $message);
                        }
                    } else {
                        $message = messageLoad("Error while saving data.->" . $this->input->post('role'), DELETE);
                        $this->session->set_flashdata('msg', $message);
                    }
                }
            }
        }

        $this->session->set_flashdata('user_reg', true);
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'User Registration';
        $this->loadLayout('user-form', $data, PAGE_LAYOUT_FOLDER);
    }

    public function seForm()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $post = $this->make->fetch_data_from_post($_POST);
            $data['prefix'] = ($post['gender'] == 'Male') ? "Mr" : "Ms";
            $name = ucwords($data['prefix'] . " " . $post['first_name'] . " " . $post['last_name']);
            $username = makeUsername(SE);

            $insertData = array(
                'name' => $name,
                'dob' => $post['dob'],
                'school_name' => $post['school_name'],
                'passout_year' => $post['passout_year'],
                'qualification' => $post['qualification'],
                'exp' => $post['exp'],
                'designation' => $post['designation'],
                'email' => $post['email'],
                'contact_no' => $post['contact_no'],
                'username' => $username,
                'recovery_pass' => $post['pass'],
                'password' => hashP($post['pass']),
                'acc_type' => SE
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
                    case 5:
                        $account = 'Normal User';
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

                    $token = random_string('alnum', 40);

                    $this->db->insert('account_varification', array(
                        'user_id' => $lastUserId,
                        'token' => $token
                    ));

                    if ($this->db->affected_rows() > 0) {

                        $this->sendVerificatonEmail($post['email'], array('name' => $name, 'token' => base64_encode($token), 'username' => $username, 'password' => $post['pass']));

                        $message = messageLoad("You have registered successfully. Please verify your e-mail in order to activate your account.", INSERT);
                        $this->session->set_flashdata('msg', $message);
                    } else {
                        $message = messageLoad("Error while sending E-mail.", DELETE);
                        $this->session->set_flashdata('msg', $message);
                    }
                } else {
                    $message = messageLoad("Error while saving data.->" . $this->input->post('role'), DELETE);
                    $this->session->set_flashdata('msg', $message);
                }
            }
        }

        $this->session->set_flashdata('se_reg', true);
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'SE Registration';
        $this->loadLayout('se-form', $data, PAGE_LAYOUT_FOLDER);
    }

    public function sendVerificatonEmail($to, $data)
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
        $this->email->subject('SchoTest Account Verification');
        $this->email->message($this->load->view('email_template/verification_email', $data, true));

        return $this->email->send();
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

        $this->email->from('info.schotest@gmail.com', 'SchoTest');
        $this->email->to($to);
        $this->email->subject('SchoTest Account Info');
        $this->email->message($this->load->view('email_template/info_email', $data, true));

        return $this->email->send();
    }

    public function verifyEmail($token)
    {
        $token = base64_decode($token);
        $token_data = $this->db->where('token', $token)->get('account_varification')->row_array();

        if ($token_data['status'] == 1) {

            $this->db->where('id', $token_data['user_id'])->update('users', array('email_varified' => 1));

            if ($this->db->affected_rows() > 0) {

                $msg = '<h1>Email verified successfully</h1>, <h2>Now you can login to your account</h2>';
                $this->db->where('id', $token_data['id'])->update('account_varification', array('status' => 0));
            } else {
                $msg = '<h1 style="color:red;">Error while verifying your email</h1>';
            }
        } else {
            $msg = '<h1 style="color:red;">Sorry, this link is expired</h1>';
        }
        $pageData['page']['msg'] = $msg;

        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Account Verification';
        $this->loadLayout('verify_email', $pageData, PAGE_LAYOUT_FOLDER);
    }

    public function resetPass($token)
    {

        $token = base64_decode($token);
        $token_data = $this->db->where('token', $token)->get('forgot_pass')->row_array();

        if ($token_data['status'] == 1) {
            $this->session->set_flashdata('form', true);
            if ($this->input->method() == 'post') {

                $this->form_validation->set_rules('pass', 'Password', 'trim|required|min_length[6]|max_length[16]');
                $this->form_validation->set_rules('pass_confirm', 'Confirm Password', 'trim|required|matches[pass]|min_length[6]|max_length[16]');

                if ($this->form_validation->run()) {

                    $this->db->where('id', $token_data['user_id'])->update('users', array('recovery_pass' => $this->input->post('pass', true)));

                    if ($this->db->affected_rows() > 0) {

                        $message = messageLoad("Your Password Changed Successfully.", INSERT);
                        $this->session->set_flashdata('msg', $message);
                        $this->session->set_flashdata('form', false);
                        $this->db->where('id', $token_data['id'])->update('forgot_pass', array('status' => 0));
                    } else {
                        $message = messageLoad("Error While Changing Password.", DELETE);
                        $this->session->set_flashdata('msg', $message);
                    }
                }
            }
        } else {
            $message = messageLoad("This Link is Expired.", DELETE);
            $this->session->set_flashdata('msg', $message);
            $this->session->set_flashdata('form', false);
        }

        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Password Reset';
        $this->loadLayout('password_reset', $data, PAGE_LAYOUT_FOLDER);
    }

    public function saveBdeData()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $this->make->fetch_data_from_post($_POST);
            $data['prefix'] = ($data['gender'] == 'Male') ? "Mr" : "Ms";
            $data['name'] = ucwords($data['prefix'] . " " . $data['first_name'] . " " . $data['last_name']);
            $data['father_name'] = ucwords("Mr " . $data['father_first_name'] . " " . $data['father_last_name']);
            $data['address'] = $data['address1'] . " " . $data['address2'] . " " . $data['address3'];
            $data['username'] = makeUsername(BDE);
            $data['recovery_pass'] = makePassword();
            $data['password'] = hashP($data['recovery_pass']);
            $data['acc_type'] = BDE;
            if (!empty($data['lid'])) {
                $data['state'] = ucwords($this->crud->getWhere('locations', $data['lid'], 'state ASC')->row_array()['state']);
            }
            if (!empty($data['district_id'])) {
                $data['district'] = ucwords($this->crud->getWhere('districts', $data['district_id'], 'district_name ASC')->row_array()['district_name']);
            }
            $data = array_diff($data, [
                $data['prefix'], $data['first_name'], $data['last_name'],
                $data['father_first_name'], $data['father_last_name'],
                $data['address1'], $data['address2'], $data['address3']
            ]);
            $lastUserId = $this->crud->insert('users', $data);
            $lastDocumentId = $this->crud->insert('user_documents', ['user_id' => $lastUserId]);

            if ($lastUserId && $this->db->affected_rows() > 0) {

                $token = random_string('alnum', 40);

                $this->db->insert('account_varification', array(
                    'user_id' => $lastUserId,
                    'token' => $token
                ));

                if ($this->db->affected_rows() > 0) {

                    $emailData = array(
                        'name' => $data['name'],
                        'token' => base64_encode($token),
                        'username' => $data['username'],
                        'password' => $data['recovery_pass']
                    );
                    $this->sendVerificatonEmail($data['email'], $emailData);

                    $message = messageLoad("You have registered successfully. Please verify your e-mail in order to activate your account.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                } else {

                    $message = messageLoad("Error while sending verification email.", DELETE);
                    $this->session->set_flashdata('msg', $message);
                }
            } else {

                $message = messageLoad("Error while saving data.", DELETE);
                $this->session->set_flashdata('msg', $message);
            }
            // $message = messageLoad("You have registered successfully. Please call or email our office for your account details.", INSERT);
            // $this->session->set_flashdata('msg', $message);
        }
        redirect('bde-registration');
    }

    public function schoolForm()
    {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->form_validation->set_rules('school_name', 'School Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('school_type', 'School Type', 'required');
            $this->form_validation->set_rules('medium[]', 'School Medium', 'required');
            $this->form_validation->set_rules('stream[]', 'School Stream', 'required');
            $this->form_validation->set_rules('affiliated', 'School Affiliated', 'required');
            $this->form_validation->set_rules('strength', 'School Strength', 'required');
            $this->form_validation->set_rules('contact_no', 'School Contact', 'required|numeric|regex_match[/^[0-9]{10}$/]');
            $this->form_validation->set_rules('address1', 'school Address', 'required');
            $this->form_validation->set_rules('address2', 'school Locality', 'required');
            $this->form_validation->set_rules('address3', 'school Landmark', 'required');
            $this->form_validation->set_rules('information', 'School Information', 'required');
            $this->form_validation->set_rules('district_id', 'School District', 'required');
            $this->form_validation->set_rules('pincode', 'School Pincode', 'required');
            $this->form_validation->set_rules('lid', 'School State', 'required');
            if ($this->form_validation->run()) {

                $status = true;
                $data = $this->make->fetch_data_from_post($_POST);
                if (!empty($data['email']) && $this->make->checkValueExistOrNot('users', 'email', $data['email'])) {
                    $message = messageLoad($data['email'] . " is already exist.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                    $status = false;
                }
                if (!empty($data['contactNo']) && $this->make->checkValueExistOrNot('users', 'contact_no', $data['contactNo'])) {
                    $message = messageLoad($data['contactNo'] . " is already exist.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                    $status = false;
                }

                if ($status) {
                    $data['address'] = $data['address1'] . " " . $data['address2'] . " " . $data['address3'];
                    $data['username'] = makeUsername(SCHOOL);
                    $data['recovery_pass'] = makePassword();
                    $data['password'] = hashP($data['recovery_pass']);
                    $data['acc_type'] = SCHOOL;
                    $data['medium'] = implode($data['medium'], ',');
                    $data['stream'] = implode($data['stream'], ',');
                    $data['url_title'] = url_title($data['school_name'] . '-' . $data['address'], 'dash', true);
                    if (!empty($data['lid'])) {
                        $data['state'] = ucwords($this->crud->getWhere('locations', $data['lid'], 'state ASC')->row_array()['state']);
                    }
                    if (!empty($data['district_id'])) {
                        $data['district'] = ucwords($this->crud->getWhere('districts', $data['district_id'], 'district_name ASC')->row_array()['district_name']);
                    }
                    $data = array_diff($data, [
                        $data['address1'], $data['address2'], $data['address3'],
                        $data['name'], $data['s_email'], $data['class'], $data['section'],
                        $data['phone']
                    ]);
                    $lastUserId = $this->crud->insert('users', $data);

                    $ses_data = [
                        'username' => $data['username'],
                        'name' => $data['school_name'],
                        'id' => $lastUserId,
                        'logged_in' => true,
                        'level' => SCHOOL
                    ];
                    $this->session->set_userdata($ses_data);

                    $token = random_string('alnum', 40);

                    $this->db->insert('account_varification', array(
                        'user_id' => $lastUserId,
                        'token' => $token
                    ));

                    $emailData = array(
                        'name' => $data['school_name'],
                        'token' => base64_encode($token),
                        'username' => $data['username'],
                        'password' => $data['recovery_pass']
                    );
                    $this->sendVerificatonEmail($data['email'], $emailData);

                    $message = messageLoad("You have registered successfully. Please select plan from below to activate your dashboard.", INSERT);
                    $this->session->set_flashdata('msg', $message);

                    redirect('school/payment');
                }
            }
        }

        $this->session->set_flashdata('school_reg', true);
        $data = $this->loadDetails();
        $data['head']['title'] = 'Best School / Institute Search Engine in India | Schotest';
        $data['head']['keywords'] = 'School Search Engine, School Management System, School Management, School Listing, School Website, best School Near me, LMS Learning Management, Online School Management, School Web Portal, School Rating, School Ranking, National School Index,Free Management Software, How to increase admission, School Marketing, School Advertisement, School Registeration, School Services, School Staff, School Faculty, School Features, School Furniture, School Lab';
        $data['head']['des'] = 'Shotest Provides 50+ Customizable and Configurable modules. Local tech support available Get Demo Today! Services: LMS Learning Management, Online School Management.';
        $data['header']['pageName'] = 'School Registration';
        $data['page']['class'] = json_decode($this->common->getClass(true), true)['data'];
        $data['page']['section'] = json_decode($this->common->getSection(true), true)['data'];
        $data['page']['stream'] = json_decode($this->common->getStream(true), true)['data'];
        $data['page']['affiliated'] = json_decode($this->common->getExamBoard(true), true)['data'];
        $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
        $data['page']['language'] = json_decode($this->common->getMedium(true), true)['data'];
        $data['page']['qualification'] = json_decode($this->common->getQualifications(true), true)['data'];
        $data['page']['exp'] = json_decode($this->common->getExperience(true), true)['data'];
        $data['page']['locations'] = optionFormat($this->crud->get('locations', 'state ASC')->result_array(), ["0" => "Select Location"], 'state');
        $this->loadLayout('school-form', $data, PAGE_LAYOUT_FOLDER);
    }


    // -----------------------------------------------------------------------------------

    public function instituteForm()
    {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->form_validation->set_rules('institute_name', 'Institute Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('institute_type', 'Institute Type', 'required');
            $this->form_validation->set_rules('medium[]', 'Institute Medium', 'required');
            $this->form_validation->set_rules('courses[]', 'Institute Courses', 'required');
            $this->form_validation->set_rules('others', 'Institute Others', 'required');
            $this->form_validation->set_rules('strength', 'Institute Strength', 'required');
            $this->form_validation->set_rules('contact_no', 'Institute Contact', 'required|numeric|regex_match[/^[0-9]{10}$/]');
            $this->form_validation->set_rules('address1', 'Institute Address', 'required');
            $this->form_validation->set_rules('address2', 'Institute Locality', 'required');
            $this->form_validation->set_rules('address3', 'Institute Landmark', 'required');
            $this->form_validation->set_rules('information', 'Institute Information', 'required');
            $this->form_validation->set_rules('district_id', 'Institute District', 'required');
            $this->form_validation->set_rules('pincode', 'Institute Pincode', 'required');
            $this->form_validation->set_rules('lid', 'Institute State', 'required');
            if ($this->form_validation->run()) {
                $status = true;
                $data = $this->make->fetch_data_from_post($_POST);
                if (!empty($data['email']) && $this->make->checkValueExistOrNot('users', 'email', $data['email'])) {
                    $message = messageLoad($data['email'] . " is already exist.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                    $status = false;
                }
                if (!empty($data['contactNo']) && $this->make->checkValueExistOrNot('users', 'contact_no', $data['contactNo'])) {
                    $message = messageLoad($data['contactNo'] . " is already exist.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                    $status = false;
                }

                if ($status) {
                    $data['address'] = $data['address1'] . " " . $data['address2'] . " " . $data['address3'];
                    $data['username'] = makeUsername(INSTITUTE);
                    $data['recovery_pass'] = makePassword();
                    $data['password'] = hashP($data['recovery_pass']);
                    $data['acc_type'] = INSTITUTE;
                    $data['medium'] = implode($data['medium'], ',');
                    $data['courses'] = implode($data['courses'], ',');
                    $data['url_title'] = url_title($data['institute_name'] . '-' . $data['address'], 'dash', true);
                    if (!empty($data['lid'])) {
                        $data['state'] = ucwords($this->crud->getWhere('locations', $data['lid'], 'state ASC')->row_array()['state']);
                    }
                    if (!empty($data['district_id'])) {
                        $data['district'] = ucwords($this->crud->getWhere('districts', $data['district_id'], 'district_name ASC')->row_array()['district_name']);
                    }
                    $data = array_diff($data, [
                        $data['address1'], $data['address2'], $data['address3'],
                        $data['name'], $data['s_email'], $data['class'], $data['section'],
                        $data['phone']
                    ]);
                    $lastUserId = $this->crud->insert('users', $data);

                    $ses_data = [
                        'username' => $data['username'],
                        'name' => $data['institute_name'],
                        'id' => $lastUserId,
                        'logged_in' => true,
                        'level' => INSTITUTE
                    ];
                    $this->session->set_userdata($ses_data);

                    $token = random_string('alnum', 40);

                    $this->db->insert('account_varification', array(
                        'user_id' => $lastUserId,
                        'token' => $token
                    ));

                    $emailData = array(
                        'name' => $data['institute_name'],
                        'token' => base64_encode($token),
                        'username' => $data['username'],
                        'password' => $data['recovery_pass']
                    );
                    $this->sendVerificatonEmail($data['email'], $emailData);

                    $message = messageLoad("You have registered successfully. Please select plan from below to activate your dashboard.", INSERT);
                    $this->session->set_flashdata('msg', $message);

                    redirect('institute/payment');
                }
            }
        }

        $this->session->set_flashdata('institute_reg', true);
        $data = $this->loadDetails();
        $data['head']['title'] = 'Best Institute Search Engine in India | Schotest';
        $data['head']['keywords'] = 'Institute Search Engine, Institute Management System, Institute Management, Institute Listing, Institute Website, best Institute Near me, LMS Learning Management, Online Institute Management, Institute Web Portal, Institute Rating, Institute Ranking, National Institute Index,Free Management Software, How to increase admission, Institute Marketing, Institute Advertisement, Institute Registeration, Institute Services, Institute Staff, Institute Faculty, Institute Features, Institute Furniture, Institute Lab';
        $data['head']['des'] = 'Shotest Provides 50+ Customizable and Configurable modules. Local tech support available Get Demo Today! Services: LMS Learning Management, Online Institute Management.';
        $data['header']['pageName'] = 'Institute Registration';
        $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
        $data['page']['language'] = json_decode($this->common->getMedium(true), true)['data'];
        $data['page']['locations'] = optionFormat($this->crud->get('locations', 'state ASC')->result_array(), ["0" => "Select Location"], 'state');
        $this->loadLayout('institute-form', $data, PAGE_LAYOUT_FOLDER);
    }

    public function loginGoogleUser()
    {
        $id_token = $this->input->post('id_token');
        $client = new Google_Client(['client_id' => '123616784765-8dcr3m39dupc0oi04a52uf5to4mq4o59.apps.googleusercontent.com']);  // Specify the CLIENT_ID of the app that accesses the backend
        $payload = $client->verifyIdToken($id_token);
        if ($payload) {
            $email = $payload['email'];
            $user = $this->db->where('email', $email)->get('users')->row_array();
            if ($user) {
                // login user
                $username = $user['username'];
                $name = ($user['acc_type'] === SCHOOL) ? $user['school_name'] : $user['name'];
                $id = $user['id'];
                $ses_data = [
                    'username' => $username,
                    'name' => $name,
                    'id' => $id,
                    'logged_in' => true,
                    'level' => $user['acc_type']
                ];
                $this->session->set_userdata($ses_data);
                echo json_encode(array('response' => 'success'));
                exit;
            } else {
                echo json_encode(array('response' => 'not_found'));
            }
        } else {
            $data =  'Invalid ID token';
        }
        echo json_encode($data);
        exit;
    }

    public function registerGoogleUser()
    {
        $id_token = $this->input->post('id_token');
        $user_type = $this->input->post('user_type');
        $client = new Google_Client(['client_id' => '123616784765-8dcr3m39dupc0oi04a52uf5to4mq4o59.apps.googleusercontent.com']);  // Specify the CLIENT_ID of the app that accesses the backend
        $payload = $client->verifyIdToken($id_token);
        if ($payload) {
            $email = $payload['email'];

            // create a user
            if ($this->make->checkValueExistOrNot('users', 'email', $email)) {
                $acc_type = $this->db->where('email', $email)->get('users', 'username')->row_array()['acc_type'];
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
                        $account = 'STC';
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
                    default:
                        $account = 'another';
                        break;
                }
                echo json_encode(array('response' =>  'This E-mail is already registered with ' . $account . ' account. Please use another E-mail.'));
                exit;
            } else {
                $data['username'] = makeUsername($user_type);
                $data['email'] = $email;
                $data['email_varified'] = 1;
                $data['recovery_pass'] = makePassword();
                $data['password'] = hashP($data['recovery_pass']);
                $data['acc_type'] =  $user_type;
                $this->crud->insert('users', $data);

                $user = $this->db->where('email', $email)->get('users')->row_array();
                $username = $user['username'];

                if($user_type === SCHOOL)
                    $name =  $user['school_name'];
                else if($user_type === INSTITUTE)
                    $name = $user['institute_name'];
                else
                    $name = $user['name'];
                    
                $id = $user['id'];
                $ses_data = [
                    'username' => $username,
                    'name' => $name,
                    'id' => $id,
                    'logged_in' => true,
                    'level' => $user['acc_type']
                ];
                $this->session->set_userdata($ses_data);

                $emailData = array(
                    'name' => $name,
                    'username' => $username,
                    'password' => $data['recovery_pass']
                );
                $this->sendAccountInfoEmail($data['email'], $emailData);

                if ($user_type == 1) {
                    $message = messageLoad("You have registered successfully. Please select plan from below to activate your dashboard.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                }

                echo json_encode(array('response' => 'success'));
                exit;
            }
        } else
            $data =  'Invalid ID token';
        echo json_encode($data);
        exit;
    }

    public function enterStudentForSchools($studentData)
    {
        $this->crud->insert('student_for_schools', $studentData);
        return;
    }

    public function studentForm()
    {
        $this->session->set_flashdata('student_reg', true);
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Student Registration';
        $data['page']['class'] = json_decode($this->common->getClass(true), true)['data'];
        $data['page']['section'] = json_decode($this->common->getSection(true), true)['data'];
        $data['page']['location'] = json_decode($this->common->getLocation(true), true)['data'];
        $this->loadLayout('student-form', $data, PAGE_LAYOUT_FOLDER);
    }

    public function saveStudentData()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $this->make->fetch_data_from_post($_POST);
            /*if (isset($data['code']) && $this->make->checkValueExistOrNot('rewards', 'user_ref_code', $data['code']) === false) {
                $message = messageLoad('Invalid Referral Code', DELETE);
                $this->session->set_flashdata('msg', $message);
                redirect($_SERVER['HTTP_REFERER']);
            }*/
            $data['prefix'] = ($data['gender'] == 'Male') ? 'Mr' : 'Ms';
            $data['name'] = ucwords($data['prefix'] . " " . $data['first_name'] . " " . $data['last_name']);
            $data['father_name'] = ucwords($data['father_first_name'] . " " . $data['father_last_name']);
            $data['address'] = $data['address1'] . " " . $data['address2'] . " " . $data['address3'];
            $data['username'] = makeUsername(STUDENT);
            $data['recovery_pass'] = makePassword();
            $data['password'] = hashP($data['recovery_pass']);
            $data['acc_type'] = STUDENT;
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
            // $code = !isset($data['code']) ? null : $data['code'];
            $data = array_diff($data, [
                $data['prefix'], $data['first_name'], $data['last_name'],
                $data['father_first_name'], $data['father_last_name'],
                $data['address1'], $data['address2'], $data['address3'], $data['code']
            ]);
            $user_id = $this->crud->insert('users', $data);
            //save user id in payment table
            $this->crud->insert('user_razor_payments', [
                'user_id' => $user_id,
                'referral_code' => $code
            ]);
            $message = messageLoad("You have registered successfully.", INSERT);
            $this->session->set_flashdata('msg', $message);
            redirect('payment/' . $user_id, 'refresh');
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function payment()
    {
        $user_id = (int) clear($this->uri->segment(2));
        if (isset($user_id)) {
            //check payment done or not
            $sql = "select u.email,u.name,u.contact_no,p.payment_status from users u
                    inner join user_razor_payments p on u.id = p.user_id 
                    where u.id = '{$user_id}'";
            $p = $this->crud->customQuery($sql)->row_array();
            if (empty($p)) {
                $message = messageLoad("User not found.", DELETE);
                $this->session->set_flashdata('msg', $message);
                redirect('student-registration');
            }
            if ($p['payment_status'] == 0) {
                $razorpayOrderId = $this->common->get_razor_order_id_api(AMOUNT);
                $displayAmount = AMOUNT;
                $displayCurrency = CURR;
                if ($displayCurrency !== 'INR') {
                    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
                    $exchange = json_decode(file_get_contents($url), true);
                    $displayAmount = $exchange['rates'][$displayCurrency] * AMOUNT / 100;
                }
                $checkout = 'manual';
                if (isset($_GET['checkout']) and in_array($_GET['checkout'], array('automatic', 'manual'), true)) {
                    $checkout = $_GET['checkout'];
                }
                $data = [
                    "key" => RAZOR_KEY_ID,
                    "amount" => AMOUNT,
                    "name" => NAME,
                    "description" => DES,
                    "image" => "",
                    "prefill" => [
                        "name" => $p['name'],
                        "email" => $p['email'],
                        "contact" => $p['contact_no'],
                    ],
                    "notes" => [
                        "address" => ADDRESS,
                        "merchant_order_id" => str_pad(mt_rand(1, 99999999), 8, '0', STR_PAD_LEFT),
                    ],
                    "theme" => [
                        "color" => "#031A38"
                    ],
                    "order_id" => $razorpayOrderId,
                ];
                $displayCurrency = CURR;
                if ($displayCurrency !== 'INR') {
                    $data['display_currency'] = $displayCurrency;
                    $data['display_amount'] = $displayAmount;
                }
                $json = json_encode($data);
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'Payment For Skate-A-Thon';
                $data['page']['json'] = $json;
                $data['page']['note1'] = "Please do not close the browser after payment.";
                $data['page']['note2'] = "Download the payment slip after payment.";
                $data['page']['action'] = base_url() . "after-payment";
                $data['page']['user_id'] = $user_id;
                $data['page']['order_id'] = $razorpayOrderId;
                $this->loadLayout('payment', $data, PAGE_LAYOUT_FOLDER);
            } else {
                $message = messageLoad("Your payment done successfully.", INSERT);
                $this->session->set_flashdata('msg', $message);
                redirect('payment-response/' . $user_id);
            }
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function afterPayment()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $this->make->fetch_data_from_post($_POST);
            $d = $this->make->callApi('POST', base_url() . "api/sendRazorPayment", json_encode([
                'userId' => $data['razor_user_id'], 'paymentId' => $data['razorpay_payment_id'],
                'orderId' => $data['order_id'], 'signature' => $data['razorpay_signature']
            ]));
            $response = json_decode($d, true);
            $message = messageLoad($response['message'], INSERT);
            $this->session->set_flashdata('msg', $message);
            redirect('payment-response/' . $data['razor_user_id']);
        } else {
            redirect($_SERVER['HTTP_REFERER'], 'refresh');
        }
    }

    public function paymentResponse()
    {
        if (!isset($id) || empty($id)) {
            $id = (int) clear($this->uri->segment(2));
        }
        //information slip link
        $u = $this->crud->getWhereCustomSelect('users', 'username', ['id' => $id, 'acc_type' => STUDENT])->row_array()['username'];
        if (empty($u)) {
            $message = messageLoad("Promoter not found.", DELETE);
            $this->session->set_flashdata('msg', $message);
            redirect('student-registration');
        }
        //payment slip link
        $p = $this->crud->getWhereCustomSelect('user_razor_payments', 'payment_status', ['user_id' => $id])->row_array()['payment_status'];
        if (isset($id)) {
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'Download Slip';
            $data['page']['info_link'] = base_url() . "users/information_slip/" . $u;
            if (intval($p) === 1) {
                $data['page']['pay_link'] = base_url() . "users/razor_payment_slip/" . $id;
            }
            $this->loadLayout('payment-response', $data, PAGE_LAYOUT_FOLDER);
        } else {
            redirect(base_url());
        }
    }

    public function contact()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Contact';
        $data['page']['socialLinks']['instagram'] = $this->crud->getWhereCustom('links', 'title', 'instragram')->row_array();
        $data['page']['socialLinks']['twitter'] = $this->crud->getWhereCustom('links', 'title', 'twitter')->row_array();
        $data['page']['socialLinks']['facebook'] = $this->crud->getWhereCustom('links', 'title', 'facebook')->row_array();
        $data['page']['socialLinks']['linkedin'] = $this->crud->getWhereCustom('links', 'title', 'linkedin')->row_array();
        $data['page']['socialLinks']['telegram'] = $this->crud->getWhereCustom('links', 'title', 'telegram')->row_array();
        $data['page']['socialLinks']['youtube'] = $this->crud->getWhereCustom('links', 'title', 'youtube')->row_array();
        $data['page']['socialLinks']['quora'] = $this->crud->getWhereCustom('links', 'title', 'quora')->row_array();
        $data['page']['socialLinks']['pinterest'] = $this->crud->getWhereCustom('links', 'title', 'pinterest')->row_array();
        $data['page']['socialLinks']['tumblr'] = $this->crud->getWhereCustom('links', 'title', 'tumblr')->row_array();
        $data['page']['socialLinks']['whatsapp'] = $this->crud->getWhereCustom('links', 'title', 'whatsapp')->row_array();
        $this->loadLayout('contact', $data, PAGE_LAYOUT_FOLDER);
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
                "date" => date('Y-m-d H:i:s')
            ];
            $this->make->checkSpam($details);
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
                $this->crud->insert('requests', $details);
                $this->session->set_flashdata('msg', messageLoad('Thank you, we will contact you shortly.', INSERT));
                redirect('contact');
            } else {
                $this->session->set_flashdata('msg', messageLoad('Please fill all fields correctly and try again.', DELETE));
                redirect('contact');
            }
        } else {
            redirect('contact');
        }
    }

    public function addNewsletter()
    {
        $referrer = $_SERVER['HTTP_REFERER'];
        if ($this->input->method() === 'post') {
            $details = ['email' => clear($this->input->post('newsletter-email')), 'cr_date' => date('Y-m-d H:i:s')];
            $this->form_validation->set_rules("newsletter-email", "Email", "trim|required|valid_email");
            if ($this->form_validation->run()) {
                // checking for redundant data
                $data = $this->crud->getWhereCustom('newsletters', 'email', $details['email'])->num_rows();
                if ($data === 0) {
                    if ($this->crud->insert('newsletters', $details)) {
                        $this->session->set_flashdata('msg', messageLoad('You have been added successfully to our newsletter list.', INSERT));
                        redirect($referrer);
                    } else {
                        $this->session->set_flashdata('msg', messageLoad('Sorry, there is an error occurred while processing your request.', DELETE));
                        redirect($referrer);
                    }
                } else {
                    $this->session->set_flashdata('msg', messageLoad('Sorry, this email is already registered.', DELETE));
                    redirect($referrer);
                }
            } else {
                $this->session->set_flashdata('msg', messageLoad('Please enter a correct email address and try again.', DELETE));
                redirect($referrer);
            }
        } else {
            redirect($referrer);
        }
    }

    public function gallery()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Gallery';
        $data['page']['categories'] = $this->crud->getWhereCustom('image_titles', 'is_publish', 1)->result_array();
        $data['page']['all_images'] = $this->crud->getWhereCustomSelect(
            'sliders',
            'id,image_name,caption',
            ['id !=' => '']
        )->result_array();
        $this->loadLayout('gallery', $data, PAGE_LAYOUT_FOLDER);
    }

    public function galleryCategory($id)
    {
        $data = $this->loadDetails();
        $data['page']['category'] = $this->crud->getWhere('image_titles', $id)->row_array();
        $data['page']['images'] =
            ($id == 0) ?
            $this->crud->get('sliders')->result_array()
            :
            $this->crud->getWhereCustom('sliders', 'cat_name', $data['page']['category']['title'])->result_array();
        $data['header']['pageName'] = "Gallery | " . ($id == 0) ? "All Photos" : $data['page']['category']['title'];
        $this->loadLayout('gallery-inner', $data, PAGE_LAYOUT_FOLDER);
    }

    public function schoolGallery($id)
    {
        $this->load->helper('text');
        $data = $this->loadDetails();

        $data['header']['pageName'] = "Gallery | " . ($id == 0) ? "All Photos" : $data['page']['category']['title'];

        $data['page']['gallery'] = $this->crud->show_school_gallery($id);
        $this->loadLayout('school_gallery', $data, PAGE_LAYOUT_FOLDER);
    }

    public function schoolInfo()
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

        $id = $this->uri->segment(2);
        if ($id) {
            $school_data = $this->crud->getSchoolInfo(intval($id));
            if ($school_data['school_id']) {
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'School Info';
                $data['page']['school'] = $school_data;
                $data['page']['blogs'] = $this->db->where('school_id', intval($id))->get('school_social_blogs')->result_array();
                $data['page']['notifications'] = $this->db->where('school_id', intval($id))->get('school_notifications')->result_array();
                $data['page']['events'] = $this->db->where('school_id', intval($id))->get('school_events')->result_array();
                $this->loadLayout('school-info', $data, PAGE_LAYOUT_FOLDER);
            } else
                redirect('/');
        } else
            redirect($_SERVER['HTTP_REFERER']);
    }

    public function schoolInfoByTitle()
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

        $url = $this->uri->segment(2);
        $school = $this->db->select('id')->where('url_title', $url)->get('users')->row_array();
        $id = $school['id'];
        if ($id) {
            $school_data = $this->crud->getSchoolInfo(intval($id));
            if ($school_data['school_id']) {
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'School Info';
                $data['page']['school'] = $school_data;
                $data['page']['blogs'] = $this->db->where('school_id', intval($id))->get('school_social_blogs')->result_array();
                $data['page']['notifications'] = $this->db->where('school_id', intval($id))->get('school_notifications')->result_array();
                $data['page']['events'] = $this->db->where('school_id', intval($id))->get('school_events')->result_array();
                $this->loadLayout('school-info', $data, PAGE_LAYOUT_FOLDER);
            } else
                redirect('/');
        } else
            redirect($_SERVER['HTTP_REFERER']);
    }

    public function school_info()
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

        $id = $this->uri->segment(2);
        if ($id) {
            $school_data = $this->crud->getSchoolInfo(intval($id));
            if ($school_data['school_id']) {
                $school_data = $this->crud->getSchoolInfo(intval($id));
                if ($school_data['school_id']) {
                    $data = $this->loadDetails();
                    $data['school'] = $school_data;
                    $data['principle'] = $this->db->where('user_id', $school_data['school_id'])->get('extra_profile')->row_array();
                    $data['blogs'] = $this->db->where('school_id', intval($id))->get('school_social_blogs')->result_array();
                    $data['notifications'] = $this->db->where('school_id', intval($id))->get('school_notifications')->result_array();
                    $data['events'] = $this->db->where('school_id', intval($id))->get('school_events')->result_array();
                    $data['likes'] = $this->db->where('school_id', $school_data['school_id'])->count_all_results('user_liked_schools');
                    $data['fav'] = $this->db->where('school_id', $school_data['school_id'])->count_all_results('user_fav_schools');
                    $data['reviews_count'] = $this->db->where(array(
                        'page_id' => 'school_info/' . $school_data['school_id'],
                        'status' => 1
                    ))->count_all_results('comments');

                    $data['st_ratio'] = $this->db->where('school_id', $id)->get('student_teacher_ratio')->row_array();
                    $past_results = $this->db->where('school_id', $id)->get('school_past_results')->result_array();
                    foreach ($past_results as $arr) {
                        $data['past_results'][$arr['class']] = $arr;
                    }
                    $data['alumnies']['2019-20'] =
                        $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2019-20'))->get('alumnis')->row_array()['count'];
                    $data['alumnies']['2018-19'] =
                        $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2018-19'))->get('alumnis')->row_array()['count'];
                    $data['alumnies']['2017-18'] =
                        $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2017-18'))->get('alumnis')->row_array()['count'];
                    $data['alumnies']['2016-17'] =
                        $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2016-17'))->get('alumnis')->row_array()['count'];
                    $data['alumnies']['2015-16'] = $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2015-16'))->get('alumnis')->row_array()['count'];

                    $data['alumnies']['list'] =  $this->db->where(array('school_id' => $id))->get('alumnis')->result_array();
                    $data['faculty']['list'] =  $this->db->where(array('school_id' => $id))->get('faculties')->result_array();
                    $data['header']['title'] = $school_data['school_name'];
                    $data['header']['information'] = $school_data['information'];
                    $this->load->view('templates/school_header', $data['header']);
                    $this->load->view('school_info', $data);
                    $this->load->view(PAGE_LAYOUT_FOLDER . 'footer', ($data['footer']) ? $data['footer'] : []);
                } else
                    redirect('/');
            } else
                redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function school_infoByTitle()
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

        $url = $this->uri->segment(2);
        $school = $this->db->select('id')->where('url_title', $url)->get('users')->row_array();
        $id = $school['id'];
        if ($id) {
            $school_data = $this->crud->getSchoolInfo(intval($id));
            if ($school_data['school_id']) {
                $data = $this->loadDetails();
                $data['school'] = $school_data;
                $data['principle'] = $this->db->where('user_id', $school_data['school_id'])->get('extra_profile')->row_array();
                $data['blogs'] = $this->db->where('school_id', intval($id))->get('school_social_blogs')->result_array();
                $data['notifications'] = $this->db->where('school_id', intval($id))->get('school_notifications')->result_array();
                $data['events'] = $this->db->where('school_id', intval($id))->get('school_events')->result_array();
                $data['likes'] = $this->db->where('school_id', $school_data['school_id'])->count_all_results('user_liked_schools');
                $data['fav'] = $this->db->where('school_id', $school_data['school_id'])->count_all_results('user_fav_schools');
                $data['reviews_count'] = $this->db->where(array(
                    'page_id' => 'school_info/' . $school_data['school_id'],
                    'status' => 1
                ))->count_all_results('comments');

                $data['st_ratio'] = $this->db->where('school_id', $id)->get('student_teacher_ratio')->row_array();
                $past_results = $this->db->where('school_id', $id)->get('school_past_results')->result_array();
                foreach ($past_results as $arr) {
                    $data['past_results'][$arr['class']] = $arr;
                }
                $data['alumnies']['2019-20'] =
                    $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2019-20'))->get('alumnis')->row_array()['count'];
                $data['alumnies']['2018-19'] =
                    $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2018-19'))->get('alumnis')->row_array()['count'];
                $data['alumnies']['2017-18'] =
                    $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2017-18'))->get('alumnis')->row_array()['count'];
                $data['alumnies']['2016-17'] =
                    $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2016-17'))->get('alumnis')->row_array()['count'];
                $data['alumnies']['2015-16'] = $this->db->select('COUNT(*) as count')->where(array('school_id' => $id, 'batch_year' => '2015-16'))->get('alumnis')->row_array()['count'];
                $data['alumnies']['list'] =  $this->db->where(array('school_id' => $id))->get('alumnis')->result_array();
                $data['faculty']['list'] =  $this->db->where(array('school_id' => $id))->get('faculties')->result_array();
                $this->load->view('templates/school_header');
                $this->load->view('school_info', $data);
                $this->load->view(PAGE_LAYOUT_FOLDER . 'footer', ($data['footer']) ? $data['footer'] : []);
            } else
                redirect('/');
        } else
            redirect($_SERVER['HTTP_REFERER']);
    }

    public function institute_info()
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

        $id = $this->uri->segment(2);
        if ($id) {
            $institute_data = $this->crud->getInstituteInfo(intval($id));
            if ($institute_data['institute_id']) {
                $institute_data = $this->crud->getInstituteInfo(intval($id));
                if ($institute_data['institute_id']) {
                    $data = $this->loadDetails();
                    $data['Institute'] = $institute_data;
                    $data['principle'] = $this->db->where('user_id', $institute_data['institute_id'])->get('extra_profile')->row_array();
                    $data['blogs'] = $this->db->where('institute_id', intval($id))->get('institute_social_blogs')->result_array();
                    $data['notifications'] = $this->db->where('institute_id', intval($id))->get('institute_notifications')->result_array();
                    $data['events'] = $this->db->where('institute_id', intval($id))->get('institute_events')->result_array();
                    $data['likes'] = $this->db->where('institute_id', $institute_data['institute_id'])->count_all_results('user_liked_institutes');
                    $data['fav'] = $this->db->where('institute_id', $institute_data['institute_id'])->count_all_results('user_fav_institutes');
                    $data['reviews_count'] = $this->db->where(array(
                        'page_id' => 'school_info/' . $institute_data['institute_id'],
                        'status' => 1
                    ))->count_all_results('comments');
                    $data['header']['title'] = $institute_data['institute_name'];
                    $data['header']['information'] = $institute_data['information'];
                    $this->load->view('templates/school_header', $data['header']);
                    $this->load->view('institute_info', $data);
                    $this->load->view(PAGE_LAYOUT_FOLDER . 'footer', ($data['footer']) ? $data['footer'] : []);
                } else
                    redirect('/');
            } else
                redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function institute_infoByTitle()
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

        $url = $this->uri->segment(2);
        $institute = $this->db->select('id')->where('url_title', $url)->get('users')->row_array();
        $id = $institute['id'];
        if ($id) {
            $institute_data = $this->crud->getInstituteInfo(intval($id));
            if ($institute_data['institute_id']) {
                $data = $this->loadDetails();
                $data['Institute'] = $institute_data;
                $data['principle'] = $this->db->where('user_id', $institute_data['institute_id'])->get('extra_profile')->row_array();
                $data['blogs'] = $this->db->where('institute_id', intval($id))->get('institute_social_blogs')->result_array();
                $data['notifications'] = $this->db->where('institute_id', intval($id))->get('institute_notifications')->result_array();
                $data['events'] = $this->db->where('institute_id', intval($id))->get('institute_events')->result_array();
                $data['likes'] = $this->db->where('institute_id', $institute_data['institute_id'])->count_all_results('user_liked_institutes');
                $data['fav'] = $this->db->where('institute_id', $institute_data['institute_id'])->count_all_results('user_fav_institutes');
                $data['reviews_count'] = $this->db->where(array(
                    'page_id' => 'school_info/' . $institute_data['institute_id'],
                    'status' => 1
                ))->count_all_results('comments');
                $this->load->view('templates/school_header');
                $this->load->view('institute_info', $data);
                $this->load->view(PAGE_LAYOUT_FOLDER . 'footer', ($data['footer']) ? $data['footer'] : []);
            } else
                redirect('/');
        } else
            redirect($_SERVER['HTTP_REFERER']);
    }


    public function schoolBlog($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'CONTRIBUTION TOWARDS SOCIETY';
        $data['page']['details'] = $this->crud->getWhere('school_social_blogs', $id)->row_array();
        $data['header']['school_id'] = $data['page']['details']['school_id'];
        $data['header']['title'] = $data['page']['details']['title'];

        if ($data['page']['details']) {

            $this->load->view(PAGE_LAYOUT_FOLDER . 'head', ($data['head']) ? $data['head'] : []);
            $this->load->view(PAGE_LAYOUT_FOLDER . 'school-blog-header', ($data['header']) ? $data['header'] : []);
            $this->load->view('school-blog-details', ($data['page']) ? $data['page'] : []);
            $this->load->view(PAGE_LAYOUT_FOLDER . 'footer', ($data['footer']) ? $data['footer'] : []);
        } else

            redirect('/');
    }





    public function notificationDetails($id)
    {
        $data = $this->loadDetails();
        $data['page']['details'] = $this->crud->getWhere('notifications', $id)->row_array();
        $data['head']['title'] = $data['page']['details']['title'];
        $data['head']['description'] = $data['page']['details']['short_desc'];
        $this->loadLayout('notification-details', $data, PAGE_LAYOUT_FOLDER);
    }

    public function notificationDetailsByTitle($title)
    {
        $data = $this->loadDetails();
        $data['page']['details'] = $this->crud->getWhereCustom('notifications', 'url_title', $title)->row_array();
        $data['head']['title'] = $data['page']['details']['title'];
        $data['head']['description'] = $data['page']['details']['short_desc'];
        $this->loadLayout('notification-details', $data, PAGE_LAYOUT_FOLDER);
    }

    public function schoolNotificationDetails($id)
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'School Notification Details';
        $data['page']['details'] = $this->crud->getWhere('school_notifications', $id)->row_array();
        $data['header']['school_id'] = $data['page']['details']['school_id'];
        $data['header']['title'] = $data['page']['details']['title'];

        $this->load->view(PAGE_LAYOUT_FOLDER . 'head', ($data['head']) ? $data['head'] : []);
        $this->load->view(PAGE_LAYOUT_FOLDER . 'school-blog-header', ($data['header']) ? $data['header'] : []);
        $this->load->view('school-notification-details', ($data['page']) ? $data['page'] : []);
        $this->load->view(PAGE_LAYOUT_FOLDER . 'footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function schoolCompare()
    {
        if (isset($_SESSION['school_id']) && count($_SESSION['school_id']) >= 2) {
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'School Compare';
            $data['page']['compare'] = $this->crud->getAllCompareSchools($_SESSION['school_id']);
            $this->loadLayout('school-compare', $data, PAGE_LAYOUT_FOLDER);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function setSchoolForCompare($id)
    {
        if (isset($_SESSION['school_id']) || (intval($id))) {

            if (isset($_SESSION['school_id']) && (intval($id))) {
                if (!in_array($id, $_SESSION['school_id']) && count($_SESSION['school_id']) < 3) {
                    $_SESSION['school_id'][] = $id;
                } else {
                    foreach ($_SESSION['school_id'] as $k => $v) {
                        if ($v == $id) {
                            unset($_SESSION['school_id'][$k]);
                        }
                    }
                }
            } else {
                if ((intval($id))) {
                    $_SESSION['school_id'][] = $id;
                }
            }
            if (count($_SESSION['school_id']) === 3) {
                $message = messageLoad('You can add maximum 3 schools for compare.', DELETE);
                $this->session->set_flashdata('msg', $message);
            }
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function instituteCompare()
    {
        if (isset($_SESSION['institute_id']) && count($_SESSION['institute_id']) >= 2) {
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'Institute Compare';
            $data['page']['compare'] = $this->crud->getAllCompareInstitutes($_SESSION['institute_id']);
            $this->loadLayout('institute-compare', $data, PAGE_LAYOUT_FOLDER);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function setInstituteForCompare($id)
    {
        if (isset($_SESSION['institute_id']) || (intval($id))) {

            if (isset($_SESSION['institute_id']) && (intval($id))) {
                if (!in_array($id, $_SESSION['institute_id']) && count($_SESSION['institute_id']) < 3) {
                    $_SESSION['institute_id'][] = $id;
                } else {
                    foreach ($_SESSION['institute_id'] as $k => $v) {
                        if ($v == $id) {
                            unset($_SESSION['institute_id'][$k]);
                        }
                    }
                }
            } else {
                if ((intval($id))) {
                    $_SESSION['institute_id'][] = $id;
                }
            }
            if (count($_SESSION['institute_id']) === 3) {
                $message = messageLoad('You can add maximum 3 institutes for compare.', DELETE);
                $this->session->set_flashdata('msg', $message);
            }
            redirect($_SERVER['HTTP_REFERER']);
        }
    } 

    public function about()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'About us';
        $data['page']['who_we_are'] = $this->config->item('who_we_are');
        $data['page']['what_we_do'] = $this->config->item('what_we_do');
        $data['page']['mission'] = $this->config->item('mission');
        $data['page']['aim'] = $this->config->item('aim');
        $data['page']['vision'] = $this->config->item('vision');
        $data['page']['why_choose_us'] = $this->config->item('why_choose_us');
        $data['page']['value'] = $this->config->item('value');
        $this->loadLayout('about-us', $data, PAGE_LAYOUT_FOLDER);
    }

    public function examPattern()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Exam Pattern';
        $data['page']['info'] = $this->crud->getWhereCustomSelect('pages', 'description', ['id' => 28])->row_array()['description'];
        $this->loadLayout('exam-pattern', $data, PAGE_LAYOUT_FOLDER);
    }

    public function examSyllabus()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Exam Syllabus';
        $data['page']['info'] = $this->crud->getWhereCustomSelect('pages', 'description', ['id' => 29])->row_array()['description'];
        $this->loadLayout('exam-syllabus', $data, PAGE_LAYOUT_FOLDER);
    }

    public function nsi()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'National School Index';
        $data['page']['nsi'] = $this->config->item('nsi');
        $data['page']['classroom'] = $this->config->item('classroom');
        $data['page']['str'] = $this->config->item('str');
        $data['page']['past_result'] = $this->config->item('past_result');
        $data['page']['alumni'] = $this->config->item('alumni');
        $data['page']['faculty'] = $this->config->item('faculty');
        $data['page']['features'] = $this->crud->getFeatureWithSubFeature();
        $this->load->config('nsi-config');
        $data['page']['svg'] = $this->config->item('nsi_svg');
        $this->loadLayout('nsi', $data, PAGE_LAYOUT_FOLDER);
    }

    public function soi()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Scholars Of India';
        $data['page']['content'] = $this->config->item('scholars_of_india');
        $this->loadLayout('scholars-of-india', $data, PAGE_LAYOUT_FOLDER);
    }

    public function searchSchool()
    {
        if (!empty($_POST)) {
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'School List';
            $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
            $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
            $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
            $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
            $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
            $data['page']['schools'] = $this->_allFilterForSchools($_POST, 10, $page);
            $data['page']['total_schools'] = count($this->_allFilterForSchools($_POST, '', ''));
            $data['page']['post'] = $_POST;
            /*start with pagination*/
            $pageConfig = $this->loadPaginationDetails(
                'schools',
                'users',
                count($this->_allFilterForSchools($_POST, '', '')),
                10,
                2
            );
            $this->pagination->cur_page = $page;
            $this->pagination->initialize($pageConfig);
            $data['page']["page_links"] = $this->pagination->create_links();
            /*end with pagination*/
            $this->session->set_userdata('filter', $_POST);
            $this->loadLayout('school-list', $data, PAGE_LAYOUT_FOLDER);
        } else {
            if ($this->session->userdata('filter')) {
                $post = $this->session->userdata('filter');
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'School List';
                $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
                $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
                $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
                $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
                $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
                $data['page']['schools'] = $this->_allFilterForSchools($post, 10, $page);
                $data['page']['total_schools'] = count($this->_allFilterForSchools($post, '', ''));
                $data['page']['post'] = $post;
                /*start with pagination*/
                $pageConfig = $this->loadPaginationDetails(
                    'schools',
                    'users',
                    count($this->_allFilterForSchools($post, '', '')),
                    10,
                    2
                );
                $this->pagination->cur_page = $page;
                $this->pagination->initialize($pageConfig);
                $data['page']["page_links"] = $this->pagination->create_links();
                /*end with pagination*/
                $this->loadLayout('school-list', $data, PAGE_LAYOUT_FOLDER);
            }
        }
    }

    public function searchInstitute()
    {
        if (!empty($_POST)) {
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'School List';
            $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
            $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
            $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
            $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
            $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
            $data['page']['schools'] = $this->_allFilterForInstitutes($_POST, 10, $page);
            $data['page']['total_schools'] = count($this->_allFilterForInstitutes($_POST, '', ''));
            $data['page']['post'] = $_POST;
            /*start with pagination*/
            $pageConfig = $this->loadPaginationDetails(
                'schools',
                'users',
                count($this->_allFilterForInstitutes($_POST, '', '')),
                10,
                2
            );
            $this->pagination->cur_page = $page;
            $this->pagination->initialize($pageConfig);
            $data['page']["page_links"] = $this->pagination->create_links();
            /*end with pagination*/
            $this->session->set_userdata('institute_filter', $_POST);
            $this->loadLayout('institute-list', $data, PAGE_LAYOUT_FOLDER);
        } else {
            if ($this->session->userdata('filter')) {
                $post = $this->session->userdata('filter');
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'School List';
                $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
                $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
                $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
                $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
                $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
                $data['page']['schools'] = $this->_allFilterForInstitutes($post, 10, $page);
                $data['page']['total_schools'] = count($this->_allFilterForInstitutes($post, '', ''));
                $data['page']['post'] = $post;
                /*start with pagination*/
                $pageConfig = $this->loadPaginationDetails(
                    'schools',
                    'users',
                    count($this->_allFilterForInstitutes($post, '', '')),
                    10,
                    2
                );
                $this->pagination->cur_page = $page;
                $this->pagination->initialize($pageConfig);
                $data['page']["page_links"] = $this->pagination->create_links();
                /*end with pagination*/
                $this->loadLayout('institute-list', $data, PAGE_LAYOUT_FOLDER);
            }
        }
    }

    public function refreshSchoolFilter()
    {
        if ($this->session->userdata('filter')) {
            $this->session->set_userdata('filter', false);
        }
        redirect('schools');
    }

    public function refineSchoolFilter()
    {

        $refine_data = [
            'csrf_test_name' => $this->session->userdata('filter')['csrf_test_name'],
            'school_name' => $this->session->userdata('filter')['school_name']
        ];
        $this->session->set_userdata('filter', $refine_data);
        redirect('schools');
    }

    public function refreshInstituteFilter()
    {
        if ($this->session->userdata('institute_filter')) {
            $this->session->set_userdata('institute_filter', false);
        }
        redirect('institutes');
    }

    public function refineInstituteFilter()
    {

        $refine_data = [
            'csrf_test_name' => $this->session->userdata('institute_filter')['csrf_test_name'],
            'school_name' => $this->session->userdata('institute_filter')['school_name']
        ];
        $this->session->set_userdata('institute_filter', $refine_data);
        redirect('institutes');
    }

    public function schools()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'Schools';
            $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
            $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
            $data['page']['options'] = json_decode($this->common->schoolOption(true), true)['data'];
            $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
            $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
            $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
            $data['page']['schools'] = $this->_allFilterForSchools($_POST, 10, $page);
            $data['page']['total_schools'] = count($this->_allFilterForSchools($_POST, '', ''));
            $data['page']['post'] = $_POST;
            /*start with pagination*/
            $pageConfig = $this->loadPaginationDetails(
                'schools',
                'users',
                count($this->_allFilterForSchools($_POST, '', '')),
                10,
                2
            );
            $this->pagination->cur_page = $page;
            $this->pagination->initialize($pageConfig);
            $data['page']["page_links"] = $this->pagination->create_links();
            /*end with pagination*/
            $this->session->set_userdata('filter', $_POST);
            $this->loadLayout('school-list', $data, PAGE_LAYOUT_FOLDER);
        } else {
            if ($this->session->userdata('filter')) {
                $post = $this->session->userdata('filter');
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'Schools';
                $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
                $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
                $data['page']['options'] = json_decode($this->common->schoolOption(true), true)['data'];
                $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
                $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
                $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
                $data['page']['schools'] = $this->_allFilterForSchools($post, 10, $page);
                $data['page']['total_schools'] = count($this->_allFilterForSchools($post, '', ''));
                $data['page']['post'] = $post;
                /*start with pagination*/
                $pageConfig = $this->loadPaginationDetails(
                    'schools',
                    'users',
                    count($this->_allFilterForSchools($post, '', '')),
                    10,
                    2
                );
                $this->pagination->cur_page = $page;
                $this->pagination->initialize($pageConfig);
                $data['page']["page_links"] = $this->pagination->create_links();
                /*end with pagination*/
                //$this->session->set_filterdata($_POST);
                $this->loadLayout('school-list', $data, PAGE_LAYOUT_FOLDER);
            } else {
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'Schools';
                $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
                $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
                $data['page']['options'] = json_decode($this->common->schoolOption(true), true)['data'];
                $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
                /*school list with pagination*/
                $conditions = ['acc_type' => SCHOOL, 'is_publish' => SUCCESS];
                $pageConfig = $this->loadPaginationDetails(
                    'schools',
                    'users',
                    $this->crud->countWhere('users', $conditions),
                    10,
                    2
                );
                $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
                $this->pagination->cur_page = $page;
                $this->pagination->initialize($pageConfig);
                $data['page']["page_links"] = $this->pagination->create_links();
                /*end with pagination*/
                $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
                $data['page']['total_schools'] = $this->crud->countWhere('users', $conditions);
                $data['page']['schools'] = $this->crud->getSchoolList($pageConfig["per_page"], $page);
                $this->loadLayout('school-list', $data, PAGE_LAYOUT_FOLDER);
            }
        }
    }

    public function institutes()
    {
        //  page']['schools
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $this->loadDetails();
            $data['header']['pageName'] = 'Institutes';
            $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
            $data['page']['options'] = json_decode($this->common->schoolOption(true), true)['data'];
            $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
            $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
            $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
            $data['page']['schools'] = $this->_allFilterForInstitutes($_POST, 10, $page);
            $data['page']['total_schools'] = count($this->_allFilterForInstitutes($_POST, '', ''));
            $data['page']['post'] = $_POST;
            /*start with pagination*/
            $pageConfig = $this->loadPaginationDetails(
                'schools',
                'users',
                count($this->_allFilterForInstitutes($_POST, '', '')),
                10,
                2
            );
            $this->pagination->cur_page = $page;
            $this->pagination->initialize($pageConfig);
            $data['page']["page_links"] = $this->pagination->create_links();
            /*end with pagination*/
            $this->session->set_userdata('institute_filter', $_POST);
            $this->loadLayout('institute-list', $data, PAGE_LAYOUT_FOLDER);
        } else {
            if ($this->session->userdata('institute_filter')) {
                $post = $this->session->userdata('institute_filter');
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'Institutes';
                $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
                $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
                $data['page']['options'] = json_decode($this->common->schoolOption(true), true)['data'];
                $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
                $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
                $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
                $data['page']['schools'] = $this->_allFilterForInstitutes($post, 10, $page);
                $data['page']['total_schools'] = count($this->_allFilterForInstitutes($post, '', ''));
                $data['page']['post'] = $post;
                /*start with pagination*/
                $pageConfig = $this->loadPaginationDetails(
                    'schools',
                    'users',
                    count($this->_allFilterForInstitutes($post, '', '')),
                    10,
                    2
                );
                $this->pagination->cur_page = $page;
                $this->pagination->initialize($pageConfig);
                $data['page']["page_links"] = $this->pagination->create_links();
                /*end with pagination*/
                //$this->session->set_filterdata($_POST);
                $this->loadLayout('institute-list', $data, PAGE_LAYOUT_FOLDER);
            } else {
                $data = $this->loadDetails();
                $data['header']['pageName'] = 'Institutes';
                $data['page']['mediums'] = json_decode($this->common->getMedium(true), true)['data'];
                $data['page']['types'] = json_decode($this->common->schoolType(true), true)['data'];
                $data['page']['options'] = json_decode($this->common->schoolOption(true), true)['data'];
                $data['page']['features'] = json_decode($this->common->getFeature(true), true)['data'];
                /*school list with pagination*/
                $conditions = ['acc_type' => INSTITUTE, 'is_publish' => SUCCESS];
                $pageConfig = $this->loadPaginationDetails(
                    'schools',
                    'users',
                    $this->crud->countWhere('users', $conditions),
                    10,
                    2
                );
                $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
                $this->pagination->cur_page = $page;
                $this->pagination->initialize($pageConfig);
                $data['page']["page_links"] = $this->pagination->create_links();
                /*end with pagination*/
                $data['page']['page_number'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 1;
                $data['page']['total_schools'] = $this->crud->countWhere('users', $conditions);
                $data['page']['schools'] = $this->crud->getInstituteList($pageConfig["per_page"], $page);
                $this->loadLayout('institute-list', $data, PAGE_LAYOUT_FOLDER);
            }
        }
    }

    public function refundPolicy()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Refund Policy';
        $data['page']['info'] = $this->crud->getWhereCustomSelect('pages', 'description', ['id' => 1])->row_array()['description'];
        $this->loadLayout('refund-policy', $data, PAGE_LAYOUT_FOLDER);
    }

    public function faqs()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'FAQ\'s';
        $data['page']['faqs'] = $this->crud->get('faqs', 'id asc')->result_array();
        $this->loadLayout('faqs', $data, PAGE_LAYOUT_FOLDER);
    }

    public function privacyPolicy()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Privacy Policy';
        $data['page']['info'] = $this->crud->getWhereCustomSelect('pages', 'description', ['id' => 4])->row_array()['description'];
        $this->loadLayout('privacy-policy', $data, PAGE_LAYOUT_FOLDER);
    }

    public function termConditions()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Terms and Conditions';
        $data['page']['info'] = $this->crud->getWhereCustomSelect('pages', 'description', ['id' => 31])->row_array()['description'];
        $this->loadLayout('terms-conditions', $data, PAGE_LAYOUT_FOLDER);
    }

    public function notifications()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Notifications';
        $data['page']['notifications'] = $this->crud->getWhereCustom('notifications', 'is_publish', 1)->result_array();
        $this->loadLayout('notifications', $data, PAGE_LAYOUT_FOLDER);
    }



    public function teams()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Team';
        $data['page']['initiators'] = $this->config->item('initiators');
        $data['page']['teams'] =
            $this->crud->customQuery("SELECT name,id,image,designation from team_members where status = 1 ORDER BY order_name ASC")->result_array();
        $this->loadLayout('team', $data, PAGE_LAYOUT_FOLDER);
    }

    public function whyChooseUs()
    {
        $data = $this->loadDetails();
        $data['header']['pageName'] = 'Why Get Registered With Us';
        $data['page']['get_registered'] = $this->config->item('get_registered');
        $data['page']['get_registered_img'] = BASE_URL . WEBSITE_IMAGE_PATH . 'get_started_new.png';
        $data['page']['registered'] = $this->config->item('registered');
        $this->loadLayout('why-choose-us', $data, PAGE_LAYOUT_FOLDER);
    }

    public function loadPaginationDetails($pageUrl, $table, $total, $perPage, $segment)
    {
        $config['base_url'] = base_url() . $pageUrl;
        $config['total_rows'] = $total;
        $config['per_page'] = $perPage;
        $config['uri_segment'] = $segment;
        $config['num_links'] = 1;
        $config['use_page_numbers'] = true;
        $config['full_tag_open'] = '<div class="pagination offset-5">
                                        <nav aria-label="Page navigation example">
                                            <ul class="custom-pagination">';
        $config['full_tag_close'] = '</ul></nav></div>';

        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';

        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['prev_link'] = '<<';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

        $config['next_link'] = '>>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="active">
                                    <a class="page-link btn-custom-secondary" href="">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];
        return $config;
    }

    private function _allFilterForSchools($post, $limit, $offset)
    {
        $post['school_name'] = (isset($post['school_name'])) ? clear($post['school_name']) : '';
        $post['school_type'] = (isset($post['school_type'])) ? clear($post['school_type']) : [];
        $post['school_options'] = (isset($post['school_options'])) ? clear($post['school_options']) : [];
        $post['state'] = (isset($post['state'])) ? clear($post['state']) : [];
        $post['mediums'] = (isset($post['mediums'])) ? clear($post['mediums']) : [];
        $post['strength'] = (isset($post['strength'])) ? clear($post['strength']) : [];
        $post['features'] = (isset($post['features'])) ? clear($post['features']) : [];
        $post['area'] = (isset($post['area'])) ? clear($post['area']) : '';
        $data = $this->crud->filteredSchoolList(
            $post['school_name'],
            $post['school_type'],
            $post['school_options'],
            $post['state'],
            $post['mediums'],
            $post['strength'],
            $post['features'],
            $limit,
            $offset,
            $post['area']
        );
        if (!empty($post['ranking'])) {
            $data = $this->_rankingFilter($post['ranking'], $data);
        }
        if (!empty($post['rating'])) {
            $data = $this->crud->filteredSchoolList(
                $post['school_name'],
                $post['school_type'],
                $post['state'],
                $post['mediums'],
                $post['strength'],
                $post['features'],
                '',
                ''
            );
            $data = $this->_fieldFilter($data, 'bde_avg_rating', $post['rating']);
        }
        return $data;
    }

    private function _allFilterForInstitutes($post, $limit, $offset)
    {
        $post['institute_name'] = (isset($post['institute_name'])) ? clear($post['institute_name']) : '';
        $post['institute_type'] = (isset($post['institute_type'])) ? clear($post['institute_type']) : [];
        $post['institute_options'] = (isset($post['institute_options'])) ? clear($post['institute_options']) : [];
        $post['state'] = (isset($post['state'])) ? clear($post['state']) : [];
        $post['mediums'] = (isset($post['mediums'])) ? clear($post['mediums']) : [];
        $post['strength'] = (isset($post['strength'])) ? clear($post['strength']) : [];
        $post['features'] = (isset($post['features'])) ? clear($post['features']) : [];
        $post['area'] = (isset($post['area'])) ? clear($post['area']) : '';
        $data = $this->crud->filteredInstituteList(
            $post['institute_name'],
            $post['institute_type'],
            $post['institute_options'],
            $post['state'],
            $post['mediums'],
            $post['strength'],
            $post['features'],
            $limit,
            $offset,
            $post['area']
        );
        if (!empty($post['ranking'])) {
            $data = $this->_rankingFilter($post['ranking'], $data);
        }
        if (!empty($post['rating'])) {
            $data = $this->crud->filteredInstituteList(
                $post['institute_name'],
                $post['institute_type'],
                $post['state'],
                $post['mediums'],
                $post['strength'],
                $post['features'],
                '',
                ''
            );
            $data = $this->_fieldFilter($data, 'bde_avg_rating', $post['rating']);
        }
        return $data;
    }

    private function _rankingFilter($limit, $array)
    {
        $newArray = [];
        foreach ($array as $k => $v) {
            if ($k < $limit) {
                $newArray[$k] = $array[$k];
            }
        }
        return $newArray;
    }

    private function _fieldFilter($my_array, $index, $value)
    {
        $new_array = [];
        if (is_array($my_array) && count($my_array) > 0) {
            foreach (array_keys($my_array) as $key) {
                $temp[$key] = $my_array[$key][$index];
                if ($temp[$key] > $value) {
                    $new_array[$key] = $my_array[$key];
                }
            }
        }
        return $new_array;
    }

    public function show404()
    {
        redirect(base_url());
    }

    public function loadLayout($pageName, $data = [], $layout = HOME_LAYOUT_FOLDER)
    {
        if ($pageName) {
            $this->load->view($layout . 'head', ($data['head']) ? $data['head'] : []);
            $this->load->view($layout . 'header', ($data['header']) ? $data['header'] : []);
            $this->load->view($pageName, ($data['page']) ? $data['page'] : []);
            $this->load->view($layout . 'footer', ($data['footer']) ? $data['footer'] : []);
        } else {
            show_404();
        }
    }

    public function loadDetails()
    {
        $data = [];
        /*get all data of head section like meta tags and page title*/
        $headData['title'] = 'SchoTest | Ranking and Rating of Schools / Institutes';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best School / Institutes around you.';
        $data['head'] = $headData;
        /*get all data of header section*/
        $data['header'] = [];
        $order = implode(" ", ['state', 'asc']); //pass as string
        $start = ['0' => '---Select Location---'];
        $data['header']['locations'] = optionFormat($this->crud->get('locations', $order)->result_array(), $start, 'state');
        /*get all the information about page*/
        $data['page'] = [];
        /*get all data of footer section*/
        $data['footer'] = [];
        $fields = implode(',', ['email', 'phone', 'address']);
        $footer = $this->crud->getWhereCustomSelect('contacts', $fields, ['id' => 1])->row_array();
        $data['footer']['email'] = $footer['email'];
        $data['footer']['phone'] = $footer['phone'];
        $data['footer']['address'] = $footer['address'];
        $fields = implode(",", ['title', 'url', 'icon', 'color']);
        $social = $this->crud->getWhereCustomSelect('links', $fields, ['is_publish' => 1])->result_array();
        $data['footer']['social'] = $social;
        $data['footer']['information'] = "At SchoTest, we provide ample opportunities to
         unearth the latent potential of the students by aiding them financially and 
         academically through our \"Scholars of India\" initiative. 
         It is a scholarship programme whereby awards will be dispersed to classes 
         from 5th to 12th in three different categories- District, State and National.";
        $data['footer']['newsNote'] = 'Drop your e-mails, so that you don’t miss any important updates from SchoTest.';
        return $data;
    }
}