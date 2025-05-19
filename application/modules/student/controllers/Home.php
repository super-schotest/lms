<?php

class Home extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->module('common/common');
        /*check user login or not*/
        if (!$this->common->checkLogin(STUDENT)) {
            $message = messageLoad('You have to login to access this page.', DELETE);
            $this->session->set_flashdata('msg', $message);
            redirect('/', 'refresh');
        }
    }

    public function principle()
    {
        $data = $this->loadDetails();
        $this->loadLayout('principle', $data);
    }

    public function teachers()
    {
        $data = $this->loadDetails();
        $data['teachers'] = $this->db->select('id,name,image,class,section')
            ->where(array(
                'acc_type' => 8,
                'institute_id' => INSTITUTE_ID,
            ))->get('users')->result_array();
        $this->loadLayout('teachers', $data);
    }

    public function profile_pic()
    {
        $old_img = $this->db->select('image')->where('id', $this->session->userdata('id'))->get('users')->row_array()['image'];

        $config['upload_path']          =  'assets/uploads/student';
        $config['allowed_types']        = 'jpg|png';
        $config['file_name']            = uniqid();
        $config['max_size']             =  2024;
        /* $config['max_width']            = 1024;
                $config['max_height']           = 1024;*/

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('profile_image')) {
            //5b76a60001009.jpeg -> old image
            $update_profile_image = [
                'image' => $this->upload->data('file_name'),
                'id'    => $this->session->userdata('id')
            ];

            $this->db->where(["id" => $update_profile_image['id']]);
            $this->db->set('image', $update_profile_image['image']);
            $this->db->limit(1);
            $this->db->update('users');

            if ($this->db->affected_rows() > 0) {
                unlink('assets/uploads/student/' . $old_img);
                $resp = ['textStatus' => "PROFILE_UPDATE"];
            } else {
                unlink('assets/uploads/student/' . $this->upload->data('file_name'));
                $resp = ['textStatus' => "PROFILE_NOT_UPDATE"];
            }
        } else {
            $resp =  ['textStatus' => "PROFILE_ERROR", 'profile_error' => $this->upload->display_errors()];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($resp));
    }

    public function changePass()
    {
        $this->form_validation->set_rules('pass_1', 'Password', 'required|trim');
        $this->form_validation->set_rules('pass_2', 'Confirm Password', 'required|trim|matches[pass_1]');
        $this->form_validation->set_rules('old_pass', 'Old Password', 'required|trim');

        if ($this->form_validation->run()) {
            if ($this->oldpassword_check()) {
                $this->db->where('id', $this->session->userdata('id'))->update('users', array('recovery_pass' => $this->input->post('pass_1')));
                if ($this->db->affected_rows() > 0) {
                    $message = messageLoad("Password updated successfully.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                } else {
                    $message = messageLoad("Error while updating password.", DELETE);
                    $this->session->set_flashdata('msg', $message);
                }
            } else {
                $message = messageLoad("Old password mis-match.", DELETE);
                $this->session->set_flashdata('msg', $message);
            }
        } else {
            $message = messageLoad(validation_errors(), DELETE);
            $this->session->set_flashdata('msg', $message);
        }
        redirect('student-dashboard');
    }

    public function profile($req = null)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->form_validation->set_rules('name', 'Username', 'required');
            $this->form_validation->set_rules('institute_name', 'Instutute Name', 'required');
            $this->form_validation->set_rules('class', 'Class', 'required');
            $this->form_validation->set_rules('section', 'Section', 'required');
            $this->form_validation->set_rules('roll_no', 'Roll Number', 'required');
            $this->form_validation->set_rules('contact_no', 'Contact No', 'required');

            if ($this->form_validation->run()) {
                $this->db->where('id', $this->session->userdata('id'))->update('users', $this->make->fetch_data_from_post($_POST));
                if ($this->db->affected_rows() > 0) {
                    $message = messageLoad("Data updated successfully.", INSERT);
                    $this->session->set_flashdata('msg', $message);
                } else {
                    $message = messageLoad("Error while updating.", DELETE);
                    $this->session->set_flashdata('msg', $message);
                }
            } else {
                $message = messageLoad("Validation errors.", DELETE);
                $this->session->set_flashdata('msg', $message);
            }
        }

        $data = $this->loadDetails();
        $data['page']['class'] = json_decode($this->common->getClass(true), true)['data'];
        $data['page']['section'] = json_decode($this->common->getSection(true), true)['data'];
        $this->loadLayout('profile', $data);
    }

    public function oldpassword_check()
    {
        $pass = $this->db->where(array('id' => $this->session->userdata('id'), 'recovery_pass' => $this->input->post('old_pass')))->get('users')->row_array();
        if ($pass)
            return true;
        else
            return false;
    }

    public function loadDetails()
    {
        $data = [];
        /*get all data of head section like meta tags and page title*/
        $headData['title'] = 'Student-Panel';
        $data['head'] = $headData;
        /*get all data of header section*/
        $data['header'] = [];
        $data['header']['panel_name'] = 'Student Panel';
        /*get all data of sidebar section */
        $data['student-sidebar'] = [];
        /*get all the information about page*/
        $data['user'] = $this->db->where('id', $this->session->userdata('id'))->get('users')->row_array();
        /*get all data of footer section*/
        $data['footer'] = [];
        return $data;
    }

    public function loadLayout($pageName, $data = [], $layout = PANEL_LAYOUT_FOLDER)
    {
        if ($pageName) {
            $this->load->view($layout . 'head', ($data['head']) ? $data['head'] : []);
            $this->load->view($layout . 'school-page-header', ($data['header']) ? $data['header'] : []);
            $this->load->view($layout . 'student-sidebar', ($data['student-sidebar']) ? $data['student-sidebar'] : []);
            $this->load->view($pageName, $data);
            $this->load->view($layout . 'footer', ($data['footer']) ? $data['footer'] : []);
        } else {
            show_404();
        }
    }
}
