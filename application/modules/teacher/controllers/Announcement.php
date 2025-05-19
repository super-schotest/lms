<?php

class Announcement extends MX_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->module('common/common');
        if (!$this->common->checkLogin(TEACHER)) {
            $message = messageLoad('You have to login to access this page.', DELETE);
            $this->session->set_flashdata('msg', $message);
            redirect('logout', 'refresh');
        } else
            $this->load->model('Teacher', 'teacher');
    }

    public function index($id)
    {
        $data = $this->loadDetails();
        $config['base_url'] = base_url('teacher-announcement/all/');
        $config['total_rows'] = $this->crud->countAll('blogs');
        $config['per_page'] = 10;
        $config['total_links'] = ceil($config['total_rows'] / $config['per_page']);
        $config['page'] = $id;
        $offset = (int)($config['per_page'] * $config['page']);
        $limit = $config['per_page'];
        $user_id = $this->session->userdata('id');
        // $sql = "SELECT a.* FROM institute_announcements as a INNER JOIN (select * from announcement_status where user_id = $user_id) as a_s ON a.id = a_s.announcement_id ORDER BY a.id DESC LIMIT $offset, $limit";
        $sql = "SELECT * FROM institute_announcements where user_id = $user_id ORDER BY id DESC LIMIT $offset, $limit";
        $data['page']['announcements'] = $this->crud->customQuery($sql)->result_array();
        $data['page']['pagination'] = $this->make->createPaginationLinks($config);
        $this->loadLayout('announcement/index', $data);
    }

    public function fetchDescription($id)
    {
        echo json_encode($this->teacher->getDescription($id)['des']);
        exit;
    }

    public function getAnnouncementStats($id)
    {
        if ($this->teacher->checkUserHasAccess($id))
            echo json_encode(array('status' => 'success', 'data' => $this->teacher->getAnnouncementStats($id)));
        else
            echo json_encode(array('status' => 'error', 'msg' => 'You have not access to this announcement.'));
        exit;
    }

    public function add()
    {
        if ($this->input->method() === 'post') {

            $user_data = $this->db->where('id', $this->session->userdata('id'))->get('users')->row_array();
            if ($user_data['institute_id']) {
                $details = [
                    'title' => $this->input->post('title'),
                    'des' => $this->input->post('des', false),
                    'short_des' => $this->input->post('short_des'),
                    'publish' => $this->input->post('publish'),
                    'user_id' => $this->session->userdata('id'),
                    'class' => $this->input->post('class'),
                    'section' => $this->input->post('section'),
                    'institute_id' => $user_data['institute_id'],
                ];
                // blog thumbnails image size 250x164
                // blog normal image size 700x388
                $filedata = $this->make->checkFileValidation($_FILES['image']);
                if (!empty($details['title']) && !empty($details['des']) && $filedata) {
                    //file upload functionality.
                    if ($filedata['status'] == 1 && in_array($filedata['extension'], array('jpg', 'jpeg', 'png'))) {
                        $num = uniqid();
                        $image_name = $num . "." . $filedata['extension'];
                        $retmpimgThumbnail = $this->make->resizeImage($filedata['data']['tmp_name'], 250, 164, $filedata['extension']);
                        $uploaded = ($filedata['extension'] == 'png') ?
                            imagepng($retmpimgThumbnail, S_ANNOUNCEMENT_PATH . "thumbnails/" . $image_name, 9) :
                            imagejpeg($retmpimgThumbnail, S_ANNOUNCEMENT_PATH . "thumbnails/" . $image_name, 100);
                        imagedestroy($retmpimgThumbnail);

                        $retmpimg = $this->make->resizeImage($filedata['data']['tmp_name'], 700, 388, $filedata['extension']);
                        $uploaded = ($filedata['extension'] == 'png') ?
                            imagepng($retmpimg, S_ANNOUNCEMENT_PATH . "images/"  . $image_name, 9) :
                            imagejpeg($retmpimg, S_ANNOUNCEMENT_PATH  . "images/" . $image_name, 100);
                        imagedestroy($retmpimg);

                        if ($uploaded) {
                            //add the details to the db
                            $details['img'] = $image_name;

                            if ($_FILES['file']['size'] > 0) {
                                //upload file
                                $uploaded_file = $this->uploadFile();
                                if ($uploaded_file['status'] == 'success') {
                                    $details['file'] = $uploaded_file['upload_data']['file_name'];
                                    $details['file_size'] = $_FILES['file']['size'];
                                } else {
                                    $this->session->set_flashdata('msg', messageLoad($uploaded_file['error'], DELETE));
                                    redirect(current_url());
                                }
                            }

                            // insert data
                            $announcements_id = $this->crud->insert('institute_announcements', $details);

                            if ($announcements_id) {
                                $this->session->set_flashdata('msg', messageLoad('New Announcement has been added successfully.', UPDATE));
                                redirect('teacher-announcement/all/0');
                            } else {
                                $this->session->set_flashdata('msg', messageLoad('Error occurred while adding Announcement, please try again.', UPDATE));
                                redirect('teacher-announcement/all/0');
                            }
                        } else {
                            $this->session->set_flashdata('msg', messageLoad('Error occurred while uploading file, please try again.', DELETE));
                            // redirect('teacher-announcement/add');
                        }
                    } else {
                        $this->session->set_flashdata('msg', messageLoad($filedata['message'], DELETE));
                        // redirect('teacher-announcement/add');
                    }
                } else {
                    $this->session->set_flashdata('msg', messageLoad('Please fill the form correctly and try again.', DELETE));
                    // redirect('teacher-announcement/add');
                }
            } else {
                $this->session->set_flashdata('msg', messageLoad('You have not registered with any school yet. Please contact school principle', DELETE));
            }
        }
        $data = $this->loadDetails();
        $this->loadLayout('announcement/add', $data);
    }

    private function uploadFile()
    {
        $config['upload_path']          = S_ANNOUNCEMENT_PATH . 'files/';
        $config['allowed_types']        = 'gif|jpg|png|zip|pdf|xlsx|txt';
        $config['max_size']             = 1000;
        // $config['file_name']            = uniqid();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file'))
            return array('status' => 'error', 'error' => $this->upload->display_errors());
        else
            return array('status' => 'success', 'upload_data' => $this->upload->data());
    }

    public function edit($id)
    {
        $data = $this->loadDetails();
        $user_id = $this->session->userdata('id');
        $id = ($id) ? $id : $this->input->post('id');
        $data['page']['data'] = $this->db->where(array('user_id' => $user_id, 'id' => $id))->get('institute_announcements')->row_array();

        if ($this->input->method() === 'post') {
            $id = $this->input->post('id');
            $oldImage = $data['page']['data']['img'];
            $details = [
                'title' => $this->input->post('title'),
                'des' => $this->input->post('des', false),
                'short_des' => $this->input->post('short_des'),
                'publish' => $this->input->post('publish'),
                'user_id' => $this->session->userdata('id'),
                'class' => $this->input->post('class'),
                'section' => $this->input->post('section'),
            ];
            if (!empty($details['title']) && !empty($details['des'])) {
                //file upload functionality.
                // blog thumbnails image size 250x164
                // blog normal image size 700x388
                $filedata = $this->make->checkFileValidation($_FILES['image']);
                if ($_FILES['image']['name']) {
                    if ($filedata['status'] == 1 && in_array($filedata['extension'], ['jpg', 'jpeg', 'png'])) {
                        $num = uniqid();
                        $image_name = $num . "." . $filedata['extension'];
                        $retmpimgThumbnail = $this->make->resizeImage($filedata['data']['tmp_name'], 250, 164, $filedata['extension']);
                        $uploaded = ($filedata['extension'] == 'png') ?
                            imagepng($retmpimgThumbnail, S_ANNOUNCEMENT_PATH . "thumbnails/" . $image_name, 9) :
                            imagejpeg($retmpimgThumbnail, S_ANNOUNCEMENT_PATH . "thumbnails/" . $image_name, 100);
                        imagedestroy($retmpimgThumbnail);

                        $retmpimg = $this->make->resizeImage($filedata['data']['tmp_name'], 700, 388, $filedata['extension']);
                        $uploaded = ($filedata['extension'] == 'png') ?
                            imagepng($retmpimg, S_ANNOUNCEMENT_PATH . "images/" . $image_name, 9) :
                            imagejpeg($retmpimg, S_ANNOUNCEMENT_PATH . "images/" . $image_name, 100);
                        imagedestroy($retmpimg);

                        if ($uploaded) {
                            // files has been uploaded now delete the old file
                            unlink(S_ANNOUNCEMENT_PATH . "thumbnails/" . $oldImage);
                            unlink(S_ANNOUNCEMENT_PATH . "images/" . $oldImage);
                            //add the details to the db
                            $details['img'] = $image_name;
                        } else {
                            $this->session->set_flashdata('msg', messageLoad('Error occurred while uploading file, please try again.', DELETE));
                        }
                    } else {
                        $this->session->set_flashdata('msg', messageLoad($filedata['message'], DELETE));
                    }
                }

                if ($_FILES['file']['size'] > 0) {
                    //upload file
                    $uploaded_file = $this->uploadFile();
                    if ($uploaded_file['status'] == 'success') {
                        $details['file'] = $uploaded_file['upload_data']['file_name'];
                        $details['file_size'] = $_FILES['file']['size'];
                        unlink(S_ANNOUNCEMENT_PATH . "files/" . $data['page']['data']['file']);
                    } else {
                        $this->session->set_flashdata('msg', messageLoad($uploaded_file['error'], DELETE));
                        redirect(current_url());
                    }
                }

                $this->db->where(array(
                    'id' => $id,
                    'user_id' => $user_id
                ))->update('institute_announcements', $details);
                $this->session->set_flashdata('msg', messageLoad('Announcement has been updated successfully.', UPDATE));
                redirect('teacher-announcement/all/0');
            } else {
                $this->session->set_flashdata('msg', messageLoad('Please fill the form correctly and try again.', DELETE));
            }
        }

        $this->loadLayout('announcement/edit', $data);
    }

    public function delete($id)
    {
        $data = $this->db->where(array('user_id' => $this->session->userdata('id'), 'id' => $id))->get('institute_announcements')->row_array();

        if ($data['img']) {
            unlink(S_ANNOUNCEMENT_PATH . "thumbnails/" . $data['img']);
            unlink(S_ANNOUNCEMENT_PATH . "images/" . $data['img']);
        }
        $this->db->where(array('user_id' => $this->session->userdata('id'), 'id' => $id))->delete('institute_announcements');
        if ($this->db->affected_rows() > 0)
            $this->session->set_flashdata('msg', messageLoad('Announcement removed successfully.', INSERT));
        else
            $this->session->set_flashdata('msg', messageLoad('Error while removing Announcement', DELETE));
        redirect('teacher-announcement/all/0');
    }


    public function loadDetails()
    {
        $data = [];
        /*get all data of head section like meta tags and page title*/
        $headData['title'] = 'Teacher Panel';
        $data['head'] = $headData;
        /*get all data of header section*/
        $data['header'] = [];
        $data['header']['panel_name'] = 'Teacher Panel';
        /*get all data of sidebar section */
        $data['teacher-sidebar'] = [];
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
            $this->load->view($layout . 'teacher-sidebar', ($data['teacher-sidebar']) ? $data['teacher-sidebar'] : array());
            $this->load->view($pageName, ($data['page']) ? $data['page'] : []);
            $this->load->view($layout . 'footer', ($data['footer']) ? $data['footer'] : []);
        } else {
            show_404();
        }
    }
}
