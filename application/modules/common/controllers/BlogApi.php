<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, Content-Type, Authorization, X-Auth-Token");
header("Access-Control-Allow-Method: GET, POST, PUT, PATCH, DELETE, HEAD, OPTIONS");

class BlogApi extends MX_Controller
{
    public function like()
    {
        $blog_id = $this->input->post('blog_id');

        if ($this->session->userdata('logged_in')) {
            $this->db->where(array(
                'user_id' => $this->session->userdata('id'),
                'blog_id' => $blog_id,
                'status' => 1
            ))->get('blog_likes_dislikes')->row_array();

            if ($this->db->affected_rows() < 1) {

                $this->db->where(array(
                    'user_id' => $this->session->userdata('id'),
                    'blog_id' => $blog_id,
                    'status' => 0
                ))->get('blog_likes_dislikes')->row_array();

                if ($this->db->affected_rows() > 0) {
                    $this->db->where(array(
                        'user_id' => $this->session->userdata('id'),
                        'blog_id' => $blog_id,
                        'status' => 0
                    ))->update('blog_likes_dislikes', array('status' => 1));
                } else {
                    $this->db->insert('blog_likes_dislikes', array(
                        'user_id' => $this->session->userdata('id'),
                        'blog_id' => $blog_id,
                        'status' => 1
                    ));
                }

                if ($this->db->affected_rows() > 0) {
                    echo json_encode(array('status' => 'success', 'response' => 'Blog Liked Successfully'));
                    exit;
                } else {
                    echo json_encode(array('status' => 'error', 'response' => 'Error while liking blog'));
                    exit;
                }
            } else {
                $this->db->where(array(
                    'user_id' => $this->session->userdata('id'),
                    'blog_id' => $blog_id,
                    'status' => 1
                ))->delete('blog_likes_dislikes');
                echo json_encode(array('status' => 'success'));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'response' => 'Please Login first'));
            exit;
        }
    }

    public function dislike()
    {
        $blog_id = $this->input->post('blog_id');

        if ($this->session->userdata('logged_in')) {
            $this->db->where(array(
                'user_id' => $this->session->userdata('id'),
                'blog_id' => $blog_id,
                'status' => 0
            ))->get('blog_likes_dislikes')->row_array();

            if ($this->db->affected_rows() < 1) {

                $this->db->where(array(
                    'user_id' => $this->session->userdata('id'),
                    'blog_id' => $blog_id,
                    'status' => 1
                ))->get('blog_likes_dislikes')->row_array();

                if ($this->db->affected_rows() > 0) {
                    $this->db->where(array(
                        'user_id' => $this->session->userdata('id'),
                        'blog_id' => $blog_id,
                        'status' => 1
                    ))->update('blog_likes_dislikes', array('status' => 0));
                } else {

                    $this->db->insert('blog_likes_dislikes', array(
                        'user_id' => $this->session->userdata('id'),
                        'blog_id' => $blog_id,
                        'status' => 0
                    ));
                }

                if ($this->db->affected_rows() > 0) {
                    echo json_encode(array('status' => 'success', 'response' => 'Blog disliked Successfully'));
                    exit;
                } else {
                    echo json_encode(array('status' => 'error', 'response' => 'Error while liking blog'));
                    exit;
                }
            } else {
                $this->db->where(array(
                    'user_id' => $this->session->userdata('id'),
                    'blog_id' => $blog_id,
                    'status' => 0
                ))->delete('blog_likes_dislikes');
                echo json_encode(array('status' => 'success'));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'response' => 'Please Login first'));
            exit;
        }
    }

    public function getBlogLikesCount($id)
    {
        $likes = $this->db->where(array(
            'blog_id' => $id,
            'status' => 1
        ))->count_all_results('blog_likes_dislikes');

        echo json_encode(array('status' => 'success', 'response' => $likes));
        exit;
    }
}
