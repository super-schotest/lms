<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Itemissue_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function get($id = null) {
        $sql = 'SELECT item_issue.*,item.name as `item_name`,item.item_category_id,item_category.item_category FROM `item_issue` INNER JOIN item on item.id=item_issue.item_id INNER JOIN item_category on item_category.id=item.item_category_id';
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('item_issue');
    }

    /**
     * This function will take the post data passed from the controller
     * If id is present, then it will do an update
     * else an insert. One function doing both add and edit.
     * @param $data
     */
    public function add($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('item_issue', $data);
        } else {
            $this->db->insert('item_issue', $data);
            return $this->db->insert_id();
        }
    }
	
	//=============================== Old Module ====================================
	//=============================== Old Module ====================================
	//=============================== Old Module ====================================
	//=============================== Old Module ====================================
	//=============================== Old Module ====================================
	//=============================== Old Module ====================================
	//=============================== Old Module ====================================
	
	
	
	 public function get_student_pending_payment($id) {
         $sql = "SELECT sum(amount) as total from  item_issue where issue_type='Student' and paid_status='Un Paid' and issue_to='$id'";
       
        return $this->db->query($sql)->row()->total;
    }

    
	 public function get_student_issue_list($id) {
        $sql = "SELECT a.* , b.name,b.description, c.item_category from  item_issue a , item b, item_category c  where b.id=a.item_id and c.id=a.item_category_id  and  a.issue_to='$id'  ";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
	
	public function update_payment($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('item_issue', $data);
        } else {
            $this->db->insert('item_issue', $data);
            return $this->db->insert_id();
        }
    }

}
