<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Issueitem extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper('form');
    }

    public function index() {
        if (!$this->rbac->hasPrivilege('issue_item', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Inventory');
        $this->session->set_userdata('sub_menu', 'issueitem/index');
        $data['title'] = 'Add Issue item';
        $data['title_list'] = 'Recent Issue items';
        $itemcategory = $this->itemissue_model->get();
		/*echo "<pre>";
		print_r($itemcategory);
		die();*/
        $data['itemissueList'] = $itemcategory;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/issueitem/issueitemList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function create() {
        $this->session->set_userdata('top_menu', 'Inventory');
        $this->session->set_userdata('sub_menu', 'issueitem/index');
        $data['title'] = 'Add Issue item';
        $data['title_list'] = 'Recent Issue items';
        $roles = $this->role_model->get();
        $data['roles'] = $roles;

        $itemcategory = $this->itemcategory_model->get();
        $data['itemcatlist'] = $itemcategory;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/issueitem/issueitemCreate', $data);
        $this->load->view('layout/footer', $data);
    }

    function add() {
        $this->form_validation->set_rules('account_type', 'Account Type', 'required|trim|xss_clean');
        $this->form_validation->set_rules('issue_to', 'Issue To', 'required|trim|xss_clean');
        $this->form_validation->set_rules('issue_by', 'Issue By', 'required|trim|xss_clean');
        $this->form_validation->set_rules('issue_date', 'Issue Date', 'required|trim|xss_clean');
        $this->form_validation->set_rules('note', 'Note', 'required|trim|xss_clean');
        $this->form_validation->set_rules('quantity', 'Quantity', 'required|trim|xss_clean');
        $this->form_validation->set_rules('item_category_id', 'Item Category', 'required|trim|xss_clean');
        $this->form_validation->set_rules('item_id', 'Item', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'account_type' => form_error('account_type'),
                'issue_to' => form_error('issue_to'),
                'issue_by' => form_error('issue_by'),
                'issue_date' => form_error('issue_date'),
                'return_date' => form_error('return_date'),
                'item_category_id' => form_error('item_category_id'),
                'item_id' => form_error('item_id'),
                'quantity' => form_error('quantity'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $return_date = "";
            if (($this->input->post('return_date')) != "") {

                $return_date = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('return_date')));
            }
            $data = array(
                'issue_to' => $this->input->post('issue_to_name'),
                'issue_by' => $this->input->post('issue_by'),
                'issue_date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('issue_date'))),
                'return_date' => $return_date,
                'note' => $this->input->post('note'),
                'quantity' => $this->input->post('quantity'),
                'issue_type' => $this->input->post('account_type'),
                'item_category_id' => $this->input->post('item_category_id'),
                'item_id' => $this->input->post('item_id'),
            );
            $this->itemissue_model->add($data);
            $array = array('status' => 'success', 'error' => '', 'message' => 'Record Saved successfully');
            echo json_encode($array);
        }
    }

    function delete($id) {
        $data['title'] = 'Delete';
        $this->itemissue_model->remove($id);
        redirect('admin/issueitem');
    }

    public function getUser() {

        $usertype = $this->input->post('usertype');


        $result_final = array();
        $result = array();
        if ($usertype != "") {
            $result = $this->staff_model->getEmployeeByRoleID($usertype);
        }

        $result_final = array('usertype' => $usertype, 'result' => $result);
        echo json_encode($result_final);
    }

    public function returnItem() {

        $issue_id = $this->input->post('item_issue_id');

        if ($issue_id != "") {
            $data = array(
                'id' => $issue_id,
                'is_returned' => 0,
                'return_date' => date('Y-m-d')
            );
            $this->itemissue_model->add($data);
        }

        $result_final = array('status' => 'pass', 'message' => "Item retrun successfully");
        echo json_encode($result_final);
    }
	
	
	
	//=================================== OLD ERP METHOD+++++++++++++++++++++===============
	//=================================== OLD ERP METHOD+++++++++++++++++++++===============
	//=================================== OLD ERP METHOD+++++++++++++++++++++===============
	//=================================== OLD ERP METHOD+++++++++++++++++++++===============
	//=================================== OLD ERP METHOD+++++++++++++++++++++===============
	//=================================== OLD ERP METHOD+++++++++++++++++++++===============
	//=================================== OLD ERP METHOD+++++++++++++++++++++===============
	
	
	
	 public function issueitemCreateStudent($id) {
		 
        $this->session->set_userdata('top_menu', 'Inventory');
        $this->session->set_userdata('sub_menu', 'issueitem/index');
		$itemcategory = $this->itemissue_model->get_student_issue_list($id);
		$pending_payment = $this->itemissue_model->get_student_pending_payment($id);
		$data['pending_payment'] = $pending_payment;
        $data['itemissueList'] = $itemcategory;
		$data['id'] = $id;
        $data['title'] = 'Add Issue item';
        $data['title_list'] = 'Recent Issue items';
        $itemcategory = $this->itemcategory_model->get();
        $data['itemcatlist'] = $itemcategory;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/issueitem/issueitemCreateStudent', $data);
        $this->load->view('layout/footer', $data);
    }

    
	function add_student_item($id) {
        
        $this->form_validation->set_rules('issue_date', 'Issue Date', 'required|trim|xss_clean');
      
        $this->form_validation->set_rules('quantity', 'Quantity', 'required|trim|xss_clean');
        $this->form_validation->set_rules('item_category_id', 'Item Category', 'required|trim|xss_clean');
        $this->form_validation->set_rules('item_id', 'Item', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
               
                'issue_date' => form_error('issue_date'),
              
                'item_category_id' => form_error('item_category_id'),
                'item_id' => form_error('item_id'),
                'quantity' => form_error('quantity'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $return_date = date('Y-m-d');
          // $current_unit_price=$this->itemissue_model->fetch_unit_price($this->input->post('item_id'));
		   // $array = array('status' => 'fail', 'error' =>  $current_unit_price);
           // echo json_encode($array);
            $data = array(
                'issue_to' => $id,
                'issue_by' => '',
                'issue_date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('issue_date'))),
                'return_date' => $return_date,
                'note' => '',
                'quantity' => $this->input->post('quantity'),
                'issue_type' => "Student",
                'item_category_id' => $this->input->post('item_category_id'),
                'item_id' => $this->input->post('item_id'),
				'current_unit_price' => $this->input->post('unit_price'),
				'amount' => $this->input->post('unit_price') * $this->input->post('quantity'),
            );
            $this->itemissue_model->add($data);
			//issueitemCreateStudent($id);
            $array = array('status' => 'success', 'error' => '', 'message' => 'Item Issued Successfully','id' => $id);
            echo json_encode($array);
			//redirect('admin/issueitem/issueitemCreateStudent/'.$id);
        }
    }
	
	
	//===========================================OLD ERP MODULE+========================================
	
	 public function item_payment() {

        $issue_id = $this->input->post('item_issue_id');

        if ($issue_id != "") {
            $data = array(
                'id' => $issue_id,
				'paid_status' => 'Paid'
                
            );
            $this->itemissue_model->update_payment($data);
        }

        $result_final = array('status' => 'pass', 'message' => "Paid successfully");
        echo json_encode($result_final);
    }
    
	function delete_student_item($id){
		
      $stu_id =  $this->uri->segment(5); 
        $data['title'] = 'Delete';
        $this->itemissue_model->remove($id);
        redirect('admin/issueitem/issueitemCreateStudent/'. $stu_id);
    }
}
