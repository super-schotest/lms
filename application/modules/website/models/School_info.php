<?php
class School_info extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAllMainFeatures($id)
    {
        return $this->db->where(array('school_id' => $id, 'feature_type' => 'main', 'status' => 'enabled'))->get('school_features')->result_array();
    }

    public function getFeatureSubFeatures($id)
    {
        return $this->db->where(array('feature_id' => $id, 'school_id' => $id, 'feature_type' => 'sub'))->get('school_features')->row_array();
    }

    public function getSubFeatures($id)
    {
        return $this->db->where('feature_id', $id)->get('sub_features')->result_array();
    }

    public function getFeatureDetail($id)
    {
        return $this->db->where('id', $id)->get('features')->row_array();
    }

    public function getSchoolFeatureImages($feature_id)
    {
        return $this->db->where('school_feature_id', $feature_id)->get('school_features_images')->result_array();
    }

    public function getSubFeatureDetail($school_id, $feature_id)
    {
        return $this->db->where(array('feature_id' => $feature_id, 'school_id' => $school_id, 'feature_type' => 'sub', 'status' => 'enabled'))->get('school_features')->row_array();
    }

    public function getSocialLinks($id)
    {
        return $this->db->where('user_id', $id)->get('user_social_links')->row_array();
    }

    public function getUserFeatureRating($feature_id)
    {
        return $this->db->select('rating')->where(array('user_id' => $this->session->userdata('id'), 'feature_id' => $feature_id))->get('feature_ratings_by_users')->row_array();
    }

    public function rateFeature()
    {
        $this->db->insert('feature_ratings_by_users', array(
            'feature_id' => $this->input->post('feature_id', true),
            'user_id' => $this->session->userdata('id'),
            'rating' => $this->input->post('rating', true),
            'school_id' => $this->input->post('school_id', true)
        ));
        return $this->db->affected_rows();
    }

    public function getStudentsFeatureRating($school_id, $feature_id)
    {
        return $this->db->select('AVG(rating) as rating')->where(array('school_id' => $school_id, 'feature_id' => $feature_id))->get('feature_ratings_by_users')->row_array();
    }

    public function getSchoolRatingByStudents($school_id)
    {
        return $this->db->select('AVG(rating) as rating')->where(array('school_id' => $school_id))->get('school_ratings_by_users')->row_array();
    }

    public function getUserSchoolRating($school_id)
    {
        return $this->db->where(array(
            'school_id' => $school_id,
            'user_id' => $this->session->userdata('id')
        ))->get('school_ratings_by_users')->row_array()['rating'];
    }

    public function getClassroomImages($id)
    {
        return $this->db->where('user_id', $id)->get('school_classsroom_images')->result_array();
    }
}
