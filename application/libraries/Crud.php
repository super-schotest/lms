<?php

class Crud
{
    private $CI;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->database();
    }

    public function get($table, $orderBy = 'id desc')
    {
        $this->CI->db->order_by($orderBy);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function getWithLimit($table, $limit, $offset, $orderBy = 'id desc')
    {
        $this->CI->db->limit($limit, $offset);
        $this->CI->db->order_by($orderBy);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function getWhereWithLimit($table, $conditions, $limit, $offset, $orderBy = 'id desc')
    {
        $this->CI->db->where($conditions);
        $this->CI->db->limit($limit, $offset);
        $this->CI->db->order_by($orderBy);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function getWhere($table, $id, $orderBy = 'id desc')
    {
        $this->CI->db->where('id', $id);
        $this->CI->db->order_by($orderBy);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function getWhereCustom($table, $col, $value, $orderBy = 'id desc')
    {
        $this->CI->db->where($col, $value);
        $this->CI->db->order_by($orderBy);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function getWhereCustomSelect($table, $select, $where, $orderBy = 'id desc')
    {
        $this->CI->db->select($select);
        $this->CI->db->where($where);
        $this->CI->db->order_by($orderBy);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function getWhereLike($table, $field, $key)
    {
        $this->CI->db->like($field, $key);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function insert($table, $data)
    {
        $this->CI->db->insert($table, $data);
        return $this->CI->db->insert_id();
    }

    public function insertBatch($table, $data)
    {
        $this->CI->db->insert_batch($table, $data);
        return $this->CI->db->insert_id();
    }

    public function update($table, $id, $data)
    {
        $this->CI->db->where('id', $id);
        $this->CI->db->update($table, $data);
        return true;
    }

    public function delete($table, $id)
    {
        $this->CI->db->where('id', $id);
        $this->CI->db->delete($table);
        return true;
    }

    public function deleteWhere($table, $conditions)
    {
        $this->CI->db->where($conditions);
        $this->CI->db->delete($table);
        return true;
    }

    public function countWhere($table, $condition)
    {
        $this->CI->db->where($condition);
        $query = $this->CI->db->get($table);
        $num_rows = $query->num_rows();
        return $num_rows;
    }

    public function countAll($table)
    {
        $query = $this->CI->db->get($table);
        $num_rows = $query->num_rows();
        return $num_rows;
    }

    public function getMax($table)
    {
        $this->CI->db->select_max('id');
        $query = $this->CI->db->get($table);
        $row = $query->row();
        $id = $row->id;
        return $id;
    }

    public function updateWhere($table, $conditions, $data)
    {
        $this->CI->db->where($conditions);
        $this->CI->db->update($table, $data);
        return true;
    }

    public function customQuery($sql)
    {
        $query = $this->CI->db->query($sql);
        return $query;
    }

    public function getWhereCustomWithLimit($table, $col, $value, $limit, $offset, $orderBy = 'id desc')
    {
        $this->CI->db->where($col, $value);
        $this->CI->db->limit($limit, $offset);
        $this->CI->db->order_by($orderBy);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function getWhereIn($table, $field, $values)
    {
        $this->CI->db->where_in($field, $values);
        $query = $this->CI->db->get($table);
        return $query;
    }

    public function join($select, $table1, $table2, $join, $conditions)
    {
        $this->CI->db->select($select);
        $this->CI->db->from($table1);
        $this->CI->db->join($table2, $join); //join = table1.col1 = table2.col1
        $this->CI->db->where($conditions); //'table1.col1', 2
        $query = $this->CI->db->get();
        return $query;
    }

    public function getSchoolInfo($id)
    {
        $streams = $this->CI->db->where('id', $id)->get('users')->row_array()['stream'];
        if (!$streams)
            $streams_query = "u.stream";
        else
            $streams_query =  "(select GROUP_CONCAT(stream_name SEPARATOR ', ') from streams as s where s.id IN ($streams))";

        $mediums = $this->CI->db->where('id', $id)->get('users')->row_array()['medium'];
        if (!$mediums)
            $medium_query = "u.medium";
        else
            $medium_query =  "(select GROUP_CONCAT(language SEPARATOR ', ') from languages as l where l.id IN ($mediums))";

        $query = $this->CI->db->query("SELECT u.id as school_id,u.image,u.logo,u.information,
                        u.school_name,u.username,u.district,u.location,u.domain,u.state,u.school_type,u.affiliated,
                        u.medium,u.strength,u.email,u.contact_no,u.pincode,
                        u.address, $streams_query as stream, $medium_query as mediums,
                        (select AVG(sf.rating) from school_features as sf where sf.school_id = u.id)/2 as bde_avg_rating,
                        (select AVG(rs.rating) from rating_of_school as rs where rs.school_id = u.id) as student_avg_rating,
                        (select GROUP_CONCAT(feature_id SEPARATOR ',') from school_features as fe  where school_id IN ({$id}))
                        from users as u where u.id = '{$id}'");
        $data = $query->row_array();

        if (!empty($data['features'])) {
            foreach ($data['features'] as $k => $v) {
                $data['features'][$k]['feature_info'] =
                    $this->customQuery("SELECT sf.id as feature_info_id, sf.image as feature_info_image, sf.description as description,
(SELECT GROUP_CONCAT(s.sub_feature_name SEPARATOR ',') FROM sub_features as s WHERE feature_id IN (sf.feature_id)) as sub_features
FROM school_features as sf
where sf.id = '{$v['feature_info_id']}' ")->row_array();
            }
        }
        //        var_dump($data); die;
        return $data;
    }

    public function getInstituteInfo($id)
    {
        $streams = $this->CI->db->where('id', $id)->get('users')->row_array()['stream'];
        if (!$streams)
            $streams_query = "u.stream";
        else
            $streams_query =  "(select GROUP_CONCAT(stream_name SEPARATOR ', ') from streams as s where s.id IN ($streams))";

        $mediums = $this->CI->db->where('id', $id)->get('users')->row_array()['medium'];
        if (!$mediums)
            $medium_query = "u.medium";
        else
            $medium_query =  "(select GROUP_CONCAT(language SEPARATOR ', ') from languages as l where l.id IN ($mediums))";

        $query = $this->CI->db->query("SELECT u.id as institute_id,u.logo,u.image,u.prospectus,u.information,
                        u.institute_name,u.username,u.district,u.location,u.domain,u.state,u.institute_type,u.affiliated,
                        u.medium,u.strength,u.email,u.contact_no,u.pincode,u.lat,u.lng,
                        u.address, $streams_query as stream, $medium_query as mediums,
                        (select AVG(sf.rating) from school_features as sf where sf.id = u.id)/2 as bde_avg_rating,
                        (select AVG(rs.rating) from rating_of_school as rs where rs.id = u.id) as student_avg_rating
                        from users as u where u.id = '{$id}'");
        $data = $query->row_array();
        //        var_dump($data); die;
        return $data;
    }

    public function getEvents($id)
    {
        $events['happening'] = $this->customQuery("SELECT * FROM institute_events WHERE institute_id = '$id' and `status` = 1 ")->result_array();
        $events['upcomingEvents'] = $this->customQuery("SELECT * FROM institute_events WHERE institute_id = '$id' and `status` = 1 ORDER BY `time` DESC ")->result_array();
        $events['previousEvents'] = $this->customQuery("SELECT * FROM institute_events WHERE institute_id = '$id' and `status` = 1 ORDER BY `end_time` DESC ")->result_array();
        return $events;
    }

    public function show_gallery($id)
    {
        return $this->CI->db->get_where('institute_gallery', ['institute_id' => $id])->result_array();
    }
}
