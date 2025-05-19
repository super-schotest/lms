<?php
class Institute_info extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAllMainFeatures($id)
    {
        return $this->db->where(array('institute_id' => $id, 'feature_type' => 'main', 'status' => 'enabled'))->get('institute_features')->result_array();
    }

    public function getFeatureSubFeatures($id)
    {
        return $this->db->where(array('feature_id' => $id, 'institute_id' => $id, 'feature_type' => 'sub'))->get('institute_features')->row_array();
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
        return $this->db->where('institute_feature_id', $feature_id)->get('institute_features_images')->result_array();
    }

    public function getSubFeatureDetail($institute_id, $feature_id)
    {
        return $this->db->where(array('feature_id' => $feature_id, 'institute_id' => $institute_id, 'feature_type' => 'sub', 'status' => 'enabled'))->get('institute_features')->row_array();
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
            'institute_id' => $this->input->post('institute_id', true)
        ));
        return $this->db->affected_rows();
    }

    public function getStudentsFeatureRating($institute_id, $feature_id)
    {
        return $this->db->select('AVG(rating) as rating')->where(array('institute_id' => $institute_id, 'feature_id' => $feature_id))->get('feature_ratings_by_users')->row_array();
    }

    public function getSchoolRatingByStudents($institute_id)
    {
        return $this->db->select('AVG(rating) as rating')->where(array('institute_id' => $institute_id))->get('institute_ratings_by_users')->row_array();
    }

    public function getUserSchoolRating($institute_id)
    {
        return $this->db->where(array(
            'institute_id' => $institute_id,
            'user_id' => $this->session->userdata('id')
        ))->get('institute_ratings_by_users')->row_array()['rating'];
    }

    public function getClassroomImages($id)
    {
        return $this->db->where('user_id', $id)->get('school_classsroom_images')->result_array();
    }
}
