<?php
class Student extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->module('common/common');
        $this->load->model('Student_M', 'student');
        $this->load->model('website/School_info');
        if (!$this->common->checkLogin(STUDENT)) {
            $message = messageLoad('You have to login to access this page.', DELETE);
            $this->session->set_flashdata('msg', $message);
            redirect('logout', 'refresh');
        } else {
            if (!$this->session->userdata('school_id'))
                $this->session->set_userdata('school_id', $this->student->getUser()['school_id']);
        }
    }

    public function announcements()
    {
        $data = $this->loadDetails();
        $headData['title'] = 'Announcements';
        $data['header']['pageName'] = 'Announcements';
        $data['header']['title'] = 'Announcements';

        $data['page']['announcements'] = $this->student->getAnnouncements();

        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        $this->load->view('student-pages/announcements', $data['page']);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
    }

    public function announcement($id)
    {
        $data = $this->loadDetails();
        $announcement = $this->student->getAnnouncement($id);
        if(!$announcement)
            redirect('school-page-announcements');
        // redirect('school-page/' . $this->session->userdata('school_id'));
        $data['page']['announcement'] = $announcement;

        $data['head']['title'] = $data['page']['announcement']['title'];
        $data['header']['pageName'] = $data['page']['announcement']['title'];
        $data['header']['title'] = 'Announcement';
        $this->load->view('templates/head', ($data['head']) ? $data['head'] : []);
        $this->load->view('templates/header_two', ($data['header']) ? $data['header'] : []);
        $this->load->view('student-pages/announcement', $data['page']);
        $this->load->view('templates/footer', ($data['footer']) ? $data['footer'] : []);
        $this->student->readAnnouncement($id);
    }

    public function loadDetails()
    {
        $data = [];
        /*get all data of head section like meta tags and page title*/
        $headData['title'] = 'SchoTest | Ranking and Rating of Schools';
        $headData['keywords'] = 'schotest, ranking and rating of schools, exam, student';
        $headData['description'] = 'SchoTest is a web portal where you can search the best school around you.';
        $headData['head_school_id'] = $this->session->userdata('school_id');
        $data['head'] = $headData;
        $data['header'] = [];
        $data['page'] = [];
        $data['footer'] = [];
        return $data;
    }
}
