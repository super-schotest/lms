<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feemaster extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper('file');
        $this->lang->load('message', 'englishold');
    }

        function index() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['title'] = 'Feemaster List';
        $feegroup = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup;
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;

        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;
		
        $this->form_validation->set_rules('fee_groups_id', 'FeeGroup', 'required');
        $this->form_validation->set_rules('feetype_id', 'FeeType', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required');
		$this->form_validation->set_rules('fine', 'Fine', 'numeric|xss_clean');

        if ($this->form_validation->run() == FALSE) {
            
        } else {

            $is_tr=$this->input->post('is_transport');
			$is_on_time=$this->input->post('is_one_time');
			$is_pre=$this->input->post('is_previous_dues');
			 
			$set_is_trans='no';
			$set_is_ontime='no';
			$set_is_previous='no';
			if($is_tr=="yes")
			{
				$set_is_trans= $is_tr;
			}
			if($is_on_time=="yes")
			{
				$set_is_ontime= $is_on_time;
			}
			if($is_pre=="yes")
			{
				$set_is_previous= $is_pre;
			}
            $insert_array = array(
                'fee_groups_id' => $this->input->post('fee_groups_id'),
                'feetype_id' => $this->input->post('feetype_id'),
                'amount' => $this->input->post('amount'),
				 'fine' => $this->input->post('fine'),
				'is_transport' => $set_is_trans,
				'is_one_time' => $set_is_ontime,
				'is_previous_dues' => $set_is_previous,
                'due_date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('due_date'))),
                'session_id' => $this->setting_model->getCurrentSession()
            );
            $feegroup_result = $this->feesessiongroup_model->add($insert_array);



            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Fees Master added successfully</div>');
            redirect('admin/feemaster/index');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feemasterList', $data);
        $this->load->view('layout/footer', $data);
    }
	
	    function feesetup() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster/feesetup');
        $data['title'] = 'Feemaster List';
		
        $feesetup = $this->feegroup_model->get_fee_setup();
        $data['feesetupList'] = $feesetup;
		
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;		
		

        $fee_category_result = $this->feegroup_model->get_fee_category();
        $data['feecategoryList'] = $fee_category_result;
		
        $this->form_validation->set_rules('fee_type_id', 'Fee Type', 'required');
        $this->form_validation->set_rules('fee_cat_id', 'Fee Category', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
		$this->form_validation->set_rules('fine', 'Fine', 'numeric|xss_clean');

        if ($this->form_validation->run() == FALSE) {
            
        } else {
           $date=$this->input->post('due_date');
		//   echo $this->input->post('is_transport');die();
			/*$source = $date;
				$date = new DateTime($source);
				echo $date->format('d.m.Y'); // 31.07.2012
				echo $date->format('d-m-Y'); */
			 $is_transport=$this->input->post('is_transport');
			 $is_backdues=$this->input->post('is_backduse');
			 
			 if(empty($is_transport))
			 {
				$is_transport=0; 
			 }
			 if(!empty($is_transport))
			 {
				$is_transport=$this->input->post('is_transport'); 
			 }
			 
			 if(empty($is_backdues))
			 {
				$is_backdues=0; 
			 }
			 if(!empty($is_backdues))
			 {
				$is_backdues=$this->input->post('is_backduse'); 
			 }
			
			$newDate = preg_replace("/(\d+)\D+(\d+)\D+(\d+)/","$3-$2-$1",$date);
			//echo $newDate;die();
            $insert_array = array(
                'fee_type' => $this->input->post('fee_type_id'),
                'fee_category' => $this->input->post('fee_cat_id'),
                'due_date' => $newDate,
				//'due_date' => $this->input->post('due_date'),
				 'fine' => $this->input->post('fine'),
				'session_id' => $this->setting_model->getCurrentSession(),
				'is_transport' => $is_transport,
				'is_backduse' => $is_backdues			
            );
            $feegroup_result = $this->feesessiongroup_model->add_feesetup($insert_array);



            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Fee Setup added successfully</div>');
            redirect('admin/feemaster/feesetup');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feesetupList', $data);
        $this->load->view('layout/footer', $data);
    }
     
	 
	 
	    function feereminder() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster/feereminder');
        $data['title'] = 'Fee Reminder List';
		
        $feereminder_list = $this->feegroup_model->get_feereminder_list();
        $data['feereminder_list'] = $feereminder_list;
        
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
		

        if ($this->form_validation->run() == FALSE) {
            
        } else {
           $date=$this->input->post('due_date');	
			
			$newDate = preg_replace("/(\d+)\D+(\d+)\D+(\d+)/","$3-$2-$1",$date);
			//echo $newDate;die();
            $insert_array = array(
               
                'reminder_date' => $newDate,
					
            );
            $feegroup_result = $this->feesessiongroup_model->add_fee_reminder($insert_array);


            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Fee Setup added successfully</div>');
            redirect('admin/feemaster/feesreminderList.php');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feesreminderList.php', $data);
        $this->load->view('layout/footer', $data);
    }
	 
	  function fee_setup_edit($id) {
		
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster/fee_setup_edit');
        $data['fsid'] = $id;
		
		$feesetup = $this->feegroup_model->get_fee_setup();
        $data['feesetupList'] = $feesetup;
		
		$feesetup_edit = $this->feegroup_model->get_fee_setup_by_id($id);
        $data['feesetupEditList'] = $feesetup_edit;
		
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;		
		

        $fee_category_result = $this->feegroup_model->get_fee_category();
        $data['feecategoryList'] = $fee_category_result;	
		
		
        $feegroup_type = $this->feegrouptype_model->get($id);
        $data['feegroup_type'] = $feegroup_type;

        $feegroup = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup;
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;

        $this->form_validation->set_rules('fee_type_id', 'Fee Type', 'required');
        $this->form_validation->set_rules('fee_cat_id', 'Fee Category', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
		$this->form_validation->set_rules('fine', 'Fine', 'numeric|xss_clean');

		

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feemaster/feesetupList_Edit', $data);
            $this->load->view('layout/footer', $data);
        } else {
			$date=$this->input->post('due_date'); 
			/*$source = $date;
				$date = new DateTime($source);
				echo $date->format('d.m.Y'); // 31.07.2012
				echo $date->format('d-m-Y'); */
			
			$is_transport=$this->input->post('is_transport');
			 $is_backdues=$this->input->post('is_backduse');
			 
			 if(empty($is_transport))
			 {
				$is_transport=0; 
			 }
			 if(!empty($is_transport))
			 {
				$is_transport=$this->input->post('is_transport'); 
			 }
			 
			 if(empty($is_backdues))
			 {
				$is_backdues=0; 
			 }
			 if(!empty($is_backdues))
			 {
				$is_backdues=$this->input->post('is_backduse'); 
			 }
			 $admin = session_get('admin');
        $student = session_get('student');
        
        if (!empty($admin) && !empty($admin['roles'])) {
            $login_role = array_keys($admin['roles']);
        } elseif (!empty($student) && isset($student['role'])) {
            $login_role = $student['role'];
        } else {
            $login_role = null; // Or some sensible default
        }
        if ($login_role[0] == "Teacher") {
            $school_id = session_get('admin')['school_id'];
        // $this->db->where('students.school_id', $school_id);
        } else if ($login_role[0] == "School Admin") {
            $school_id = session_get('admin')['id'];
            // $this->db->where('students.school_id', $school_id);
        } 
			  $newDate = preg_replace("/(\d+)\D+(\d+)\D+(\d+)/","$3-$2-$1",$date);
			   $insert_array = array(
			   'id'=>$this->input->post('fsid'),
               'fee_type' => $this->input->post('fee_type_id'),
               'fee_category' => $this->input->post('fee_cat_id'),
               'due_date' => $newDate,
			   'fine' => $this->input->post('fine'),
			   'session_id' => $this->setting_model->getCurrentSession(),
			   'is_transport' => $is_transport,
			   'is_backduse' => $is_backdues,
               'school_id' => $school_id					
            );
			
            $feegroup_result = $this->feesessiongroup_model->add_feesetup($insert_array);



            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Fee Setup added successfully</div>');
            redirect('admin/feemaster/feesetup');
        }
		
    }


        function fee_config() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster/fee_config');
        $data['title'] = 'Feemaster List';
		$class = $this->class_model->get();
        $data['classlist'] = $class;		
		
        $feesetup = $this->feegroup_model->get_fee_config();
        $data['feeconfigList'] = $feesetup;
		
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
       
		$this->form_validation->set_rules('section_id', 'Section', 'trim|xss_clean');
        $this->form_validation->set_rules('class_id', 'Class', 'trim|xss_clean');
		
        $this->form_validation->set_rules('fee_type_id', 'Fee Type', 'required');
      
		$this->form_validation->set_rules('amount', 'Amount', 'numeric|xss_clean|required');

        if ($this->form_validation->run() == FALSE) {
            
        } else {
          // $date=$this->input->post('due_date');
			/*$source = $date;
				$date = new DateTime($source);
				echo $date->format('d.m.Y'); // 31.07.2012
				echo $date->format('d-m-Y'); */
			
			
			//$newDate = preg_replace("/(\d+)\D+(\d+)\D+(\d+)/","$3-$2-$1",$date);
			//echo $newDate;die();
            $insert_array = array(
                'class' => $this->input->post('class_id'),
                'section' => $this->input->post('section_id'),
                'fee_type' => $this->input->post('fee_type_id'),
				//'due_date' => $this->input->post('due_date'),
				 'amount' => $this->input->post('amount'),
				'session_id' => $this->setting_model->getCurrentSession()				
            );
            $feegroup_result = $this->feesessiongroup_model->add_fee_config($insert_array);



            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Fee Config added successfully</div>');
            redirect('admin/feemaster/fee_config'); 
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feeconfigList', $data);
        $this->load->view('layout/footer', $data);
    }
	
	
	 function fee_config_edit($id=null) {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster/fee_config');
        $data['title'] = 'Feemaster List';
		$class = $this->class_model->get();
        $data['classlist'] = $class;
		 $data['fc_id'] = $id;		
		
        $feesetup = $this->feegroup_model->get_fee_config();
        $data['feeconfigList'] = $feesetup;
		
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
		
		$feeconfig_edit = $this->feegroup_model->get_feeconfig_by_id($id);
        $data['feeconfigEditList'] = $feeconfig_edit;
		//echo "<pre>"; print_r($feeconfig_edit);echo "</pre>";
		
       
		$this->form_validation->set_rules('section_id', 'Section', 'trim|xss_clean|required');
        $this->form_validation->set_rules('class_id', 'Class', 'trim|xss_clean');
		
        $this->form_validation->set_rules('fee_type_id', 'Fee Type', 'required');
      
		$this->form_validation->set_rules('amount', 'Amount', 'numeric|xss_clean|required');

        if ($this->form_validation->run() == FALSE) {
            
        } else {
          // $date=$this->input->post('due_date');
			/*$source = $date;
				$date = new DateTime($source);
				echo $date->format('d.m.Y'); // 31.07.2012
				echo $date->format('d-m-Y'); */
			
			
			//$newDate = preg_replace("/(\d+)\D+(\d+)\D+(\d+)/","$3-$2-$1",$date);
			//echo $newDate;die();
            $insert_array = array(
			   'id' => $this->input->post('fc_id'),
                'class' => $this->input->post('class_id'),
                'section' => $this->input->post('section_id'),
                'fee_type' => $this->input->post('fee_type_id'),
				//'due_date' => $this->input->post('due_date'),
				 'amount' => $this->input->post('amount'),
				'session_id' => $this->setting_model->getCurrentSession()				
            );
			//echo "<pre>"; print_r($insert_array);echo "</pre>";die();
            $feegroup_result = $this->feesessiongroup_model->add_fee_config($insert_array);



            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Fee Config Update successfully</div>');
            redirect('admin/feemaster/fee_config'); 
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/feeconfigListEdit', $data);
        $this->load->view('layout/footer', $data);
    }
     

    function delete($id) {
        $data['title'] = 'Fees Master List';
        $this->feegrouptype_model->remove($id);
        redirect('admin/feemaster/index');
    }

    function deletegrp($id) {
        $data['title'] = 'Fees Master List';
        $this->feesessiongroup_model->remove($id);
        redirect('admin/feemaster');
    }

    function edit($id) {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id'] = $id;
        $feegroup_type = $this->feegrouptype_model->get($id);
        $data['feegroup_type'] = $feegroup_type;

        $feegroup = $this->feegroup_model->get();
        $data['feegroupList'] = $feegroup;
        $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup();
        $data['feemasterList'] = $feegroup_result;

        $this->form_validation->set_rules('fee_groups_id', 'FeeGroup', 'required');
        $this->form_validation->set_rules('feetype_id', 'FeeType', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required');
		$this->form_validation->set_rules('fine', 'Fine', 'numeric|xss_clean');
		

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/feemaster/feemasterEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
			  $is_tr=$this->input->post('is_transport');
			$is_on_time=$this->input->post('is_one_time');
			$is_pre=$this->input->post('is_previous_dues');
			 
			$set_is_trans='no';
			$set_is_ontime='no';
			$set_is_previous='no';
			if($is_tr=="yes")
			{
				$set_is_trans= $is_tr;
			}
			if($is_on_time=="yes")
			{
				$set_is_ontime= $is_on_time;
			}
			if($is_pre=="yes")
			{
				$set_is_previous= $is_pre;
			}
            $insert_array = array(
                'id' => $this->input->post('id'),
                'feetype_id' => $this->input->post('feetype_id'),
                'due_date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('due_date'))),
				 'fine' => $this->input->post('fine'),
                'amount' => $this->input->post('amount'),
				'is_one_time' => $set_is_ontime,
				'is_previous_dues' => $set_is_previous,
				'is_transport' => $set_is_trans
            );
            $feegroup_result = $this->feegrouptype_model->add($insert_array);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Fees Master updated successfully</div>');
            redirect('admin/feemaster/index');
        }
    }



    
	
    function assign($id) {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'admin/feemaster');
        $data['id'] = $id;
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $feegroup_result = $this->feesessiongroup_model->getFeesByGroup($id);
        $data['feegroupList'] = $feegroup_result;


        $genderList = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $RTEstatusList = $this->customlib->getRteStatus();
        $data['RTEstatusList'] = $RTEstatusList;

        $category = $this->category_model->get();
        $data['categorylist'] = $category;


        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $data['category_id'] = $this->input->post('category_id');
            $data['gender'] = $this->input->post('gender');
            $data['rte_status'] = $this->input->post('rte');
            $data['class_id'] = $this->input->post('class_id');
            $data['section_id'] = $this->input->post('section_id');

            $resultlist = $this->studentfeemaster_model->searchAssignFeeByClassSection($data['class_id'], $data['section_id'], $id, $data['category_id'], $data['gender'], $data['rte_status']);
            $data['resultlist'] = $resultlist;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/feemaster/assign', $data);
        $this->load->view('layout/footer', $data);
    }

}

?>