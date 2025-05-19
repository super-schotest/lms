<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, Content-Type, Authorization, X-Auth-Token");
header("Access-Control-Allow-Method: GET, POST, PUT, PATCH, DELETE, HEAD, OPTIONS");

class SchoolApi extends MX_Controller
{
    public function rateSchool()
    {
        $school_id = $this->input->post('school_id');
        $rating = $this->input->post('rating');

        if ($this->session->userdata('logged_in')) {

            $this->db->where(array(
                'user_id' => $this->session->userdata('id'),
                'school_id' => $school_id
            ))->get('school_ratings_by_users')->row_array();

            if ($this->db->affected_rows() < 1) {

                $this->db->insert('school_ratings_by_users', array(
                    'user_id' => $this->session->userdata('id'),
                    'school_id' => $school_id,
                    'rating' => $rating
                ));

                if ($this->db->affected_rows() > 0) {
                    echo json_encode(array('status' => 'success', 'response' => 'School rated Successfully'));
                    exit;
                } else {
                    echo json_encode(array('status' => 'error', 'response' => 'Error while rating school'));
                    exit;
                }
            } else {
                echo json_encode(array('status' => 'error', 'response' => 'Already rated'));
                exit;
            }
        } else {
            echo json_encode(array('status' => 'error', 'response' => 'Please Login first'));
            exit;
        }
    }
}
