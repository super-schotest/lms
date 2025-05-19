<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, Content-Type, Authorization, X-Auth-Token");
header("Access-Control-Allow-Method: GET, POST, PUT, PATCH, DELETE, HEAD, OPTIONS");

class CommentsApi extends MX_Controller
{
    public function postComment()
    {
        if ($this->session->userdata('logged_in')) {
            $data = $this->security->xss_clean($_POST);
            $this->db->insert('comments', array(
                'page_id' => $data['page_id'],
                'user_id' => $this->session->userdata('id'),
                'comment' => $data['comment']
            ));

            $insert_id = $this->db->insert_id();

            if ($this->db->affected_rows() > 0) {

                $user_img = $this->db->select('image')->where('id', $this->session->userdata('id'))->get('users')->row_array()['image'];
                if ($user_img) {
                    switch ($this->session->userdata('level')) {
                        case 1:
                            $url = 'assets/uploads/schools/';
                            break;
                        case 2:
                            $url = '';
                            break;
                        case 3:
                            $url = 'assets/uploads/bde/';
                            break;
                        case 4:
                            $url = '';
                            break;
                        case 5:
                            $url = '';
                            break;
                        case 6:
                            $url = '';
                            break;
                    }
                }
                echo json_encode(array(
                    'response' => 'success',
                    'id' => $insert_id,
                    'name' => $this->userData()['name'],
                    'time' => 'Today ' . date('g:i A'),
                    'user_img' => ($user_img) ? base_url($url . $user_img) : base_url('assets/images/website/user_1.png')
                ));
            } else {
                echo json_encode(array(
                    'response' => 'error',
                    'msg' => 'Error while inserting data'
                ));
            }
        } else {
            echo json_encode(array(
                'response' => 'error',
                'msg' => 'Please login first'
            ));
        }
        exit;
    }

    public function postSubComment()
    {
        if ($this->session->userdata('logged_in')) {
            $data = $this->security->xss_clean($_POST);
            $this->db->insert('sub_comments', array(
                'user_id' => $this->session->userdata('id'),
                'comment' => $data['comment'],
                'parent_id' => $data['parent_id']
            ));
            $insert_id = $this->db->insert_id();
            if ($this->db->affected_rows() > 0) {
                $user_img = $this->db->select('image')->where('id', $this->session->userdata('id'))->get('users')->row_array()['image'];
                if ($user_img) {
                    switch ($this->session->userdata('level')) {
                        case 1:
                            $url = 'assets/uploads/schools/';
                            break;
                        case 2:
                            $url = '';
                            break;
                        case 3:
                            $url = 'assets/uploads/bde/';
                            break;
                        case 4:
                            $url = '';
                            break;
                        case 5:
                            $url = '';
                            break;
                        case 6:
                            $url = '';
                            break;
                    }
                }

                echo json_encode(array(
                    'response' => 'success',
                    'id' => $insert_id,
                    'name' => $this->userData()['name'],
                    'time' => 'Today ' . date('g:i A'),
                    'user_img' => ($user_img) ? base_url($url . $user_img) : base_url('assets/images/website/user_1.png')
                ));
            } else {
                echo json_encode(array(
                    'response' => 'error',
                    'msg' => 'Error while inserting data'
                ));
            }
        } else {
            echo json_encode(array(
                'response' => 'error',
                'msg' => 'Please login first'
            ));
        }
        exit;
    }

    public function likeComment()
    {
        if ($this->session->userdata('logged_in')) {

            $this->db->where(array(
                'comment_id' => $this->input->post('comment_id', true),
                'user_id' => $this->session->userdata('id'),
                'comment_type' => $this->input->post('type', true)
            ))->get('comment_likes')->row_array();

            if ($this->db->affected_rows() < 1) {
                $this->db->insert('comment_likes', array(
                    'comment_id' => $this->input->post('comment_id', true),
                    'user_id' => $this->session->userdata('id'),
                    'comment_type' => $this->input->post('type', true)
                ));
                if ($this->db->affected_rows() > 0) {
                    echo json_encode(array(
                        'response' => 'success'
                    ));
                } else {
                    echo json_encode(array(
                        'response' => 'error',
                        'msg' => 'Error while inserting data'
                    ));
                }
            } else {
                echo json_encode(array(
                    'response' => 'error',
                    'msg' => 'Comment already liked'
                ));
            }
        } else {
            echo json_encode(array(
                'response' => 'error',
                'msg' => 'Please Login First'
            ));
        }
        exit;
    }

    public function unlikeComment()
    {
        if ($this->session->userdata('logged_in')) {
            $this->db->where(array(
                'comment_id' => $this->input->post('comment_id', true),
                'user_id' => $this->session->userdata('id'),
                'comment_type' => $this->input->post('type', true)
            ))->delete('comment_likes');
            if ($this->db->affected_rows() > 0) {
                echo json_encode(array(
                    'response' => 'success'
                ));
            } else {
                echo json_encode(array(
                    'response' => 'error',
                    'msg' => 'Error while unliking'
                ));
            }
        } else {
            echo json_encode(array(
                'response' => 'error',
                'msg' => 'Please login first'
            ));
        }
        exit;
    }

    public function reportComment()
    {
        if ($this->session->userdata('logged_in')) {

            $this->db->where(array(
                'comment_id' => $this->input->post('comment_id', true),
                'user_id' => $this->session->userdata('id'),
                'comment_type' => $this->input->post('type', true)
            ))->get('comment_reports')->row_array();

            if ($this->db->affected_rows() < 1) {
                $this->db->insert('comment_reports', array(
                    'comment_id' => $this->input->post('comment_id', true),
                    'user_id' => $this->session->userdata('id'),
                    'comment_type' => $this->input->post('type', true)
                ));
                if ($this->db->affected_rows() > 0) {
                    echo json_encode(array(
                        'response' => 'success'
                    ));
                } else {
                    echo json_encode(array(
                        'response' => 'error',
                        'msg' => 'Error while inserting data'
                    ));
                }
            } else {
                echo json_encode(array(
                    'response' => 'error',
                    'msg' => 'Comment already reported'
                ));
            }
        } else {
            echo json_encode(array(
                'response' => 'error',
                'msg' => 'Please Login First'
            ));
        }
        exit;
    }

    public function userData()
    {
        $user = $this->db->select('name,school_name')->where('id', $this->session->userdata('id'))->get('users')->row_array();
        $user['name'] = ($user['name']) ? $user['name'] : $user['school_name'];
        return $user;
    }
}
