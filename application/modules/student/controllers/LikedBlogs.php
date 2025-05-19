<?php

class LikedBlogs extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->module('common/common');
        if (!$this->common->checkLogin(STUDENT)) {
            $message = messageLoad('You have to login to access this page.', DELETE);
            $this->session->set_flashdata('msg', $message);
            redirect('logout', 'refresh');
        }
    }

    public function index($id)
    {
        $data = $this->loadDetails();
        $config['base_url'] = base_url('student-fav-schools/all/');
        $config['total_rows'] = $this->crud->countAll('blogs');
        $config['per_page'] = 10;
        $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
        $config['page'] = $id;
        $offset = (int)($config['per_page'] * $config['page']);
        $limit = $config['per_page'];
        $user_id = $this->session->userdata('id');
        $sql = "SELECT b.*,l.* FROM blogs as b INNER JOIN (select * from blog_likes_dislikes where user_id = $user_id) as l ON b.id = l.blog_id ORDER BY l.id DESC LIMIT $offset, $limit";
        $data['page']['blogs'] = $this->crud->customQuery($sql)->result_array();
        $data['page']['pagination'] = $this->make->createPaginationLinks($config);
        $this->loadLayout('liked_blogs', $data);
    }

    public function fetchDescription($id)
    {
        $data = $this->crud->getWhere('blogs', $id)->row_array();
        $data['description'] = stripslashes($data['description']);
        echo json_encode($data);
    }

    public function delete($id)
    {
        $this->db->where(array('user_id' => $this->session->userdata('id'), 'school_id' => $id))->delete('user_liked_schools');
        if ($this->db->affected_rows() > 0)
            $this->session->set_flashdata('msg', messageLoad('School removed successfully.', INSERT));
        else
            $this->session->set_flashdata('msg', messageLoad('Error while removing school', DELETE));
        redirect('student-liked-schools/all/0');
    }


    public function loadDetails()
    {
        $data = [];
        /*get all data of head section like meta tags and page title*/
        $headData['title'] = 'Student Panel';
        $data['head'] = $headData;
        /*get all data of header section*/
        $data['header'] = [];
        $data['header']['panel_name'] = 'Student Panel';
        /*get all data of sidebar section */
        $data['student-sidebar'] = [];
        /*get all the information about page*/
        $data['page'] = [];
        /*get all data of footer section*/
        $data['footer'] = [];
        return $data;
    }

    public function loadLayout($pageName, $data = [], $layout = PANEL_LAYOUT_FOLDER)
    {
        if ($pageName) {
            $this->load->view($layout . 'head', ($data['head']) ? $data['head'] : []);
            $this->load->view($layout . 'school-page-header', $data['header']);
            $this->load->view($layout . 'student-sidebar', ($data['student-sidebar']) ? $data['student-sidebar'] : array());
            $this->load->view($pageName, ($data['page']) ? $data['page'] : []);
            $this->load->view($layout . 'footer', ($data['footer']) ? $data['footer'] : []);
        } else {
            show_404();
        }
    }
}
