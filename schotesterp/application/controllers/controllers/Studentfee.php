<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class studentfee extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');

        $this->load->helper('file');
        $this->lang->load('message', 'englishold');
		 $this->setting_result = $this->setting_model->get();
    }

    function index() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/index');
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeSearch', $data);
        $this->load->view('layout/footer', $data);
    }

    function pdf() {
        $this->load->helper('pdf_helper');
    }

    function search() {
        $data['title'] = 'Student Search';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $button = $this->input->post('search');
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeSearch', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class = $this->input->post('class_id');
            $section = $this->input->post('section_id');
            $search = $this->input->post('search');
            $search_text = $this->input->post('search_text');
            if (isset($search)) {
                if ($search == 'search_filter') {
                    $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
                    if ($this->form_validation->run() == FALSE) {
                        
                    } else {
                        $resultlist = $this->student_model->searchByClassSection($class, $section);
                        $data['resultlist'] = $resultlist;
                    }
                } else if ($search == 'search_full') {
                    $resultlist = $this->student_model->searchFullText($search_text);
                    $data['resultlist'] = $resultlist;
                }
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/studentfeeSearch', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    function feesearch() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feesearch');
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $feesessiongroup = $this->feesessiongroup_model->getFeesByGroup();

        $data['feesessiongrouplist'] = $feesessiongroup;
        $this->form_validation->set_rules('feegroup_id', 'Fee Group', 'trim|required|xss_clean');

        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data['student_due_fee'] = array();
            $feegroup_id = $this->input->post('feegroup_id');
            $feegroup = explode("-", $feegroup_id);
            $feegroup_id = $feegroup[0];
			$data['fee_grp_fee_type_drp_down']=$this->input->post('feegroup_id');
			//echo $this->input->post('feegroup_id');die();
            $fee_groups_feetype_id = $feegroup[1];
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_due_fee = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);
			/*
			echo "<pre>";										
		   	print_r($student_due_fee);
			 echo "</pre>";die();*/
			
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
					
					$amt_due = $student_due_fee_value['amount'];
					
					//echo $amt_due ;die();
					
					                     if($student_due_fee_value['is_transport']=="yes")
											{
												$amt_due = $student_due_fee_value['transport_fees'];
											}
											if($student_due_fee_value['is_one_time']=="yes")
											{
												$current_year = date('Y');
												if(strtotime($student_due_fee_value['admission_date'])>strtotime($current_year.'-'.'01-01'))
												{
													$amt_due = $student_due_fee_value['amount'];
												}
												else
												{
												$amt_due = 0;	
												}
												
											}
											
											if($student_due_fee_value['is_previous_dues']=="yes")
											{
												//echo $student_due_fee_value['is_previous_dues'];die();
												$amt_due = $student_due_fee_value['previous_dues'];
											}
					//echo $amt_due ;die();
					
                    
                    $a = json_decode($student_due_fee_value['amount_detail']);
                    if (!empty($a)) {
                        $amount = 0;
                        foreach ($a as $a_key => $a_value) {
                            $amount = $amount + $a_value->amount;
                        }
                        if ($amt_due <= $amount) {
                            unset($student_due_fee[$student_due_fee_key]);
                        } else {

                            $student_due_fee[$student_due_fee_key]['amount_detail'] = $amount;
                        }
                    }
                }
            }

            $data['student_due_fee'] = $student_due_fee;
			/*echo "<pre>";										
		   	print_r($student_due_fee);
			 echo "</pre>";die();*/
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        }
    }

     function feesearchbygroup() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/feesearchbygroup');
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $feesessiongroup = $this->feesessiongroup_model->getFeesByGroup();
		
		/*
			echo "<pre>";										
		   	print_r($feesessiongroup);
			 echo "</pre>";die();*/
			

        $data['feesessiongrouplist'] = $feesessiongroup;
        $this->form_validation->set_rules('feegroup_id', 'Fee Group', 'trim|required|xss_clean');

        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data['student_due_fee'] = array();
            $feegroup_id = $this->input->post('feegroup_id');
            $feegroup = explode("-", $feegroup_id);
            $feegroup_id = $feegroup[0];
			$data['fee_grp_fee_type_drp_down']=$this->input->post('feegroup_id');
			//echo $this->input->post('feegroup_id');die();
            $fee_groups_feetype_id = $feegroup[1];
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_due_fee = $this->studentfee_model->getDueStudentFees($feegroup_id, $fee_groups_feetype_id, $class_id, $section_id);
			
			/*echo "<pre>";										
		   	print_r($student_due_fee);
			 echo "</pre>";die();*/
			
            if (!empty($student_due_fee)) {
                foreach ($student_due_fee as $student_due_fee_key => $student_due_fee_value) {
					
					$amt_due = $student_due_fee_value['amount'];
					
					//echo $amt_due ;die();
					
					                     if($student_due_fee_value['is_transport']=="yes")
											{
												$amt_due = $student_due_fee_value['transport_fees'];
											}
											if($student_due_fee_value['is_one_time']=="yes")
											{
												$current_year = date('Y');
												if(strtotime($student_due_fee_value['admission_date'])>strtotime($current_year.'-'.'01-01'))
												{
													$amt_due = $student_due_fee_value['amount'];
												}
												else
												{
												$amt_due = 0;	
												}
												
											}
											
											if($student_due_fee_value['is_previous_dues']=="yes")
											{
												//echo $student_due_fee_value['is_previous_dues'];die();
												$amt_due = $student_due_fee_value['previous_dues'];
											}
					//echo $amt_due ;die();
					
                    
                    $a = json_decode($student_due_fee_value['amount_detail']);
                    if (!empty($a)) {
                        $amount = 0;
                        foreach ($a as $a_key => $a_value) {
                            $amount = $amount + $a_value->amount;
                        }
                        if ($amt_due <= $amount) {
                            unset($student_due_fee[$student_due_fee_key]);
                        } else {

                            $student_due_fee[$student_due_fee_key]['amount_detail'] = $amount;
                        }
                    }
                }
            }

            $data['student_due_fee'] = $student_due_fee;
			/*echo "<pre>";										
		   	print_r($student_due_fee);
			 echo "</pre>";die();*/
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentSearchFee', $data);
            $this->load->view('layout/footer', $data);
        }
    }


    function reportbyname() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/reportbyname');
        $data['title'] = 'student fees';
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByName', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
            $this->form_validation->set_rules('student_id', 'Student', 'trim|required|xss_clean');
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            } else {
                $data['student_due_fee'] = array();
                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $student_id = $this->input->post('student_id');
                $student = $this->student_model->get_with_transport_fees($student_id);
                $data['student'] = $student;
                $student_due_fee = $this->studentfeemaster_model->getStudentFees($student['student_session_id']);
                $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
                $data['student_discount_fee'] = $student_discount_fee;
                $data['student_due_fee'] = $student_due_fee;
                $data['class_id'] = $class_id;
                $data['section_id'] = $section_id;
                $data['student_id'] = $student_id;
                $category = $this->category_model->get();
                $data['categorylist'] = $category;
                $this->load->view('layout/header', $data);
                $this->load->view('studentfee/reportByName', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

    function reportbyclass() {
        $data['title'] = 'student fees';
        $data['title'] = 'student fees';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $student_fees_array = array();
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_result = $this->student_model->searchByClassSection($class_id, $section_id);
            $data['student_due_fee'] = array();
            if (!empty($student_result)) {
                foreach ($student_result as $key => $student) {
                    $student_array = array();
                    $student_array['student_detail'] = $student;
                    $student_session_id = $student['student_session_id'];
                    $student_id = $student['id'];
                    $student_due_fee = $this->studentfee_model->getDueFeeBystudentSection($class_id, $section_id, $student_session_id);
                    $student_array['fee_detail'] = $student_due_fee;
                    $student_fees_array[$student['id']] = $student_array;
                }
            }
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $data['student_fees_array'] = $student_fees_array;
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/reportByClass', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function view($id) {
        $data['title'] = 'studentfee List';
        $studentfee = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentfeeShow', $data);
        $this->load->view('layout/footer', $data);
    }

    function deleteFee() {

        $invoice_id = $this->input->post('main_invoice');
        $sub_invoice = $this->input->post('sub_invoice');
        if (!empty($invoice_id)) {
            $this->studentfee_model->remove($invoice_id, $sub_invoice);
        }
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    function deleteStudentDiscount() {

        $discount_id = $this->input->post('discount_id');
        if (!empty($discount_id)) {
            $data = array('id' => $discount_id, 'status' => 'assigned', 'payment_id' => "");
            $this->feediscount_model->updateStudentDiscount($data);
        }
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    function addfee($id) {
		
        $data['title'] = 'Student Detail';
        $student = $this->student_model->get_with_transport_fees($id);
	  // echo '<pre>';print_r($student); echo '</pre>';die();
        $data['student'] = $student;
		$data['student_id']=$id;
        $pending_payment = $this->itemissue_model->get_student_pending_payment($id);
		 $data['pending_inventory_payment'] = $pending_payment;
		 //	echo '<pre>';print_r($data['pending_payment']); echo '</pre>';die();
        $student_due_fee = $this->studentfeemaster_model->getStudentFees_old($student['student_session_id']);
		//echo '<pre>';print_r($student_due_fee); echo '</pre>';die();
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
      
	  // echo '<pre>';print_r($student_discount_fee); echo '</pre>';die();

        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee'] = $student_due_fee;
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentAddfee', $data);
        $this->load->view('layout/footer', $data);
    }
	
	  function addnewfee($id) {
		
        $data['title'] = 'Student Detail';
        $student = $this->student_model->get_with_transport_fees($id); 
	    //echo '<pre>';print_r($student); echo '</pre>';die();
		$data['hostel_id'] = $student['hostel_id'];
        $data['student'] = $student;
		$data['student_id']=$id;
		$data['class_id']=$student['class_id'];
		$data['section_id']=$student['section_id'];
		$data['student_session_id']=$student['student_session_id'];	
		$data['fare']=$student['fare'];
		$data['previous_dues']=$student['previous_dues'];
		 $fare=	$student['fare'];
		 $previous_dues=$student['previous_dues'];
		
		
        $pending_payment = $this->itemissue_model->get_student_pending_payment($id);
		$data['pending_inventory_payment'] = $pending_payment;
		$month_list = $this->studentfeemaster_model->getmonth();
		$data['month_list'] = $month_list;
		 
		 //	echo '<pre>';print_r($data['pending_payment']); echo '</pre>';die();
        $student_due_fee = $this->studentfeemaster_model->getStudentFees_old($student['student_session_id']);
		$fee_applicable = $this->studentfeemaster_model->get_fee_applicable($student['class_id'],$student['section_id']);
		$data['fee_applicable']=$fee_applicable;
		
		//echo '<pre>';print_r($fee_applicable); echo '</pre>';die();
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
		$data['invoice_no']=$this->studentfeemaster_model->get_invoice_no();
        
		$total_purchase=$this->studentfeemaster_model->get_total_item_purchase($id);
		if(empty($total_purchase))
		{
			$total_purchase=0;
		}
		$data['total_purchase']=$total_purchase;
		
		$total_item_paid=$this->studentfeemaster_model->get_total_item_paid($id);
		if(empty($total_item_paid))
		{
			$total_item_paid=0;
		}
		$data['total_item_paid']=$total_item_paid;
		
		$total_item_dis_receive=$this->studentfeemaster_model->get_total_item_dis_receive($id);
		if(empty($total_item_dis_receive))
		{
			$total_item_dis_receive=0;
		}
		$data['total_item_dis_receive']=$total_item_dis_receive;
	  // echo '<pre>';print_r($total_purchase); echo '</pre>';die();
	  
		   $p_type="";
		   $p_total=0;
		   $p_paid=0;
		   $p_dis=0;
		   $p_payable=0;
	   
	   $fee_array = array();
	    if($this->input->post('search') == "search_filter" )
		{
			
			$month1=$this->input->post('month1');
			$month2=$this->input->post('month1');
			$stu_id=$this->input->post('student_id');
			$student_session_id=$student['student_session_id'];
			$class_id=$this->input->post('class_id');
			$section_id=$this->input->post('section_id');
			$session_id=$this->input->post('session_id');
			$data['data_month1']=$month1;
			$data['data_month2']=$month2;
			$data['data_stu_session_id']=$student_session_id;
			$data['data_stu_id']=$stu_id;		
			
		  $payment_list=$this->studentfeemaster_model->get_payment_list($student['student_session_id']);
		  $data['payment_list']=$payment_list;
		   
		   $month_name = $this->studentfeemaster_model->getmonth_name($month1);
		    $data['month_name']=$month_name;
			
	    //  echo '<pre>';print_r($payment_list); echo '</pre>';die();
		     $i=0;
			 foreach ($fee_applicable as $ex_key => $fee_list_value) {
				 // echo "sd55a";die();
				  if($fee_list_value->fee_category==3)
				  {
					 // echo "sda";die();
				 if( $student['admission_date']>=date("Y-m-d",strtotime("2018-04-01")))
				 {
			      
				  $x = array();
				  $x['fee_type_id']=0;
				  $x['type'] ='';
				  $x['total']=0;
				  $x['paid'] = 0;
				  $x['dis_available'] = 0; 
				  $x['dis'] = 0; 
				  $x['fine'] = 0; 
				  $x['payble']=0;
				 
				  
				  for($i=$month1;$i<=$month2;$i++)
				  {
				  $total_paid=0;
				  $total_dis=0;	
				  $total_fine=0; 
				  
				  if($fee_list_value->fee_category==1)
				  {
				     $paid_fees = $this->studentfeemaster_model->get_paid_fees($fee_list_value->id,$i,$student_session_id);
					 $dis_available = $this->studentfeemaster_model->get_available_dis($fee_list_value->id,$i,$student_session_id);
				    // echo '<pre>';print_r($paid_fees); echo '</pre>';die();
				  }
				  if($fee_list_value->fee_category!=1)
				  {
					 $paid_fees = $this->studentfeemaster_model->get_paid_fees_one_time($fee_list_value->id,$student_session_id);
					 $dis_available = $this->studentfeemaster_model->get_available_dis_one_time($fee_list_value->id,$student_session_id);
					  //echo '<pre>';print_r($paid_fees); echo '</pre>';die();
					  
				  }
				  
				  $x['dis_available']= $dis_available;
				  if(!empty($paid_fees))
				  {
					   foreach ($paid_fees as $px_key => $paid_fee_value)
					   {
						$total_paid=$total_paid+$paid_fee_value->paid; 
						$total_dis=$total_dis + $paid_fee_value->dis; 
						$total_fine=$total_fine+$paid_fee_value->fine; 
				      }
				  }
				  
				  $amount=0;
				  
				  if($fee_list_value->is_transport==1)
				  {
					 $amount=$fare;
				  }
				  if($fee_list_value->is_backduse==1)
				  {
					 $amount=$previous_dues;
				  }
				  
				  if($fee_list_value->is_backduse==0 and $fee_list_value->is_transport==0)
				  {
					 $amount=$fee_list_value->amount;
				  }
				  //echo  $amount;
				  $x['fee_type_id']= $fee_list_value->id;
                  $x['type'] = $fee_list_value->type;	
				  $x['category'] = $fee_list_value->category;
				  			  
				  if($fee_list_value->fee_category==1)
				  {
				  $x['total'] =$amount*(($month2-$month1)+1);
				  }
				  if($fee_list_value->fee_category==2)
				  {
				  $x['total'] =$amount;
				  }
				  if($fee_list_value->fee_category==3)
				  {
				  $x['total'] =$amount;
				  }
				
				 // echo  $x['total'];
				  $x['paid'] = $total_paid;
				  $x['dis'] = $x['dis_available']; 
				  $x['fine'] = $total_fine;
				  $x['payble'] = (($x['total']-$x['dis_available'])- $total_paid)+$x['fine']; 
			     }
				// echo  ++$i;	 
				$fee_array[]=$x; 	
						
			    }// admission date  
				  }
				  else
				  {
					      
				  $x = array();
				  $x['fee_type_id']=0;
				  $x['type'] ='';
				  $x['total']=0;
				  $x['paid'] = 0;
				  $x['dis_available'] = 0; 
				  $x['dis'] = 0; 
				  $x['fine'] = 0; 
				  $x['payble']=0;
				 
				  
				  for($i=$month1;$i<=$month2;$i++)
				  {
				  $total_paid=0;
				  $total_dis=0;	
				  $total_fine=0; 
				  
				  if($fee_list_value->fee_category==1)
				  {
				     $paid_fees = $this->studentfeemaster_model->get_paid_fees($fee_list_value->id,$i,$student_session_id);
					 $dis_available = $this->studentfeemaster_model->get_available_dis($fee_list_value->id,$i,$student_session_id);
				    // echo '<pre>';print_r($paid_fees); echo '</pre>';die();
				  }
				  if($fee_list_value->fee_category!=1)
				  {
					 $paid_fees = $this->studentfeemaster_model->get_paid_fees_one_time($fee_list_value->id,$student_session_id);
					 $dis_available = $this->studentfeemaster_model->get_available_dis_one_time($fee_list_value->id,$student_session_id);
					  //echo '<pre>';print_r($paid_fees); echo '</pre>';die();
					  
				  }
				  
				  $x['dis_available']= $dis_available;
				  if(!empty($paid_fees))
				  {
					   foreach ($paid_fees as $px_key => $paid_fee_value)
					   {
						$total_paid=$total_paid+$paid_fee_value->paid; 
						$total_dis=$total_dis + $paid_fee_value->dis; 
						$total_fine=$total_fine+$paid_fee_value->fine; 
				      }
				  }
				  
				  $amount=0;
				  
				  if($fee_list_value->is_transport==1)
				  {
					 $amount=$fare;
				  }
				  if($fee_list_value->is_backduse==1)
				  {
					 $amount=$previous_dues;
				  }
				  
				  if($fee_list_value->is_backduse==0 and $fee_list_value->is_transport==0)
				  {
					 $amount=$fee_list_value->amount;
				  }
				  //echo  $amount;
				  $x['fee_type_id']= $fee_list_value->id;
                  $x['type'] = $fee_list_value->type;	
				  $x['category'] = $fee_list_value->category;
				  			  
				  if($fee_list_value->fee_category==1)
				  {
				  $x['total'] =$amount*(($month2-$month1)+1);
				  }
				  if($fee_list_value->fee_category==2)
				  {
				  $x['total'] =$amount;
				  }
				  if($fee_list_value->fee_category==3)
				  {
				  $x['total'] =$amount;
				  }
				
				 // echo  $x['total'];
				  $x['paid'] = $total_paid;
				  $x['dis'] = $x['dis_available']; 
				  $x['fine'] = $total_fine;
				  $x['payble'] = (($x['total']-$x['dis_available'])- $total_paid)+$x['fine']; 
			 }
				// echo  ++$i;	 
				$fee_array[]=$x; 	
						
			 
				 }
			 }
			
			
			
			//echo '<pre>';print_r($fee_array); echo '</pre>';die();
		}
		
		if($this->input->post('Save') == "Save" )
		{
			//echo $month1=$this->input->post('cheque_date');die();
			$month1=$this->input->post('data_month1');
			$month2=$this->input->post('data_month2');
			$stu_id=$id;
			$student_session_id=$student['student_session_id'];			
			$invoice_no=$this->input->post('invoice_no');
			$dis=$this->input->post('dis5'); 
			$date=$this->input->post('due_date');
			$payment_mode=$this->input->post('payment_mode');
			$comment=$this->input->post('comment');
			$txn_id=$this->input->post('txn_no');
			$newDate = preg_replace("/(\d+)\D+(\d+)\D+(\d+)/","$3-$2-$1",$date);
			
			$inventory_payment=$this->input->post('inventory_payble');
			$cheque_amount=$inventory_payment;
			$payment_status="success";
			if($payment_mode=="Cheque")
			{
			$payment_status="pending";	
			}
			
			
			
	      //echo '<pre>';print_r($fee_applicable); echo '</pre>';die();
		    $i=0;
			 foreach ($fee_applicable as $ex_key => $fee_list_value) {
				 
				  $total_from_screan=$this->input->post('actual_totalg'.$fee_list_value->id);
				  $fine_from_screan=$this->input->post('actual_fine'.$fee_list_value->id);	
				  $discount_from_screan=$this->input->post('dis'.$fee_list_value->id);  
				  $paid_from_screan=$this->input->post('actual_paid'.$fee_list_value->id); 
				  $payable_from_screan=$this->input->post('payable'.$fee_list_value->id);
				  $session_id=$this->setting_model->getCurrentSession();
				  $cheque_amount=$cheque_amount+$payable_from_screan;
				  if($payable_from_screan>0)
				  {
					$insert_array = array(
                    'fee_type' => $fee_list_value->id,
                    'month' => $month1,
					'student_id' => $id,
                    'student_session_id' => $student_session_id,
					'amount' => $fee_list_value->amount,
                    'fine' => 0,
					'dis' => $discount_from_screan,
                    'paid' => $payable_from_screan,
					'balance' => 0,
                    'invoice_id' => $invoice_no,
					'payment_date' => $newDate,
                    'payment_mode' => $payment_mode,
					'collected_by' => 'admin',
                    'comment' => $comment,
					'txn_id' => $txn_id,
                    'session_id' => $session_id,
					'payment_status' => $payment_status
                    );
					
					$paid_fees = $this->studentfeemaster_model->add_fees($insert_array);
					///echo '<pre>';print_r($insert_array); echo '</pre>';	
					  
				  }
				  
				   
					
			 }
			 if($inventory_payment>0)
			 {
			 	$inventory_insert_array = array(
                    'fee_type' => '',
                    'month' => $month1,
					'student_id' => $id,
                    'student_session_id' => $student_session_id,
					'amount' => $total_purchase-($total_item_paid+$total_item_dis_receive),
                    'fine' => 0,
					'dis' => 0,
                    'paid' => $inventory_payment,
					'balance' => 0,
                    'invoice_id' => $invoice_no,
					'payment_date' => $newDate,
                    'payment_mode' => $payment_mode,
					'collected_by' => 'admin',
                    'comment' => $comment,
					'txn_id' => $txn_id,
                    'session_id' => $session_id,
					'inventory_payment'=> 1,
					'payment_status' => $payment_status
                    );
                   
			     $paid_fees = $this->studentfeemaster_model->add_fees($inventory_insert_array);
			 }
			//echo $cheque_amount;
			//die();
		}
		
		
	    $data['fee_array']= $fee_array;
		$fee_yearly_record=array();
		
		
		
		for($i=1;$i<=12;$i++)
		{
		  $obj = new stdClass();
		  
		  $fee_yearly_record[]= $this->Student_yearly_fee_record($id,$i);			  
		}
		//echo "<pre>";print_r($fee_yearly_record);echo "</pre>";
		//die();
		 $data['fee_yearly_record'] = $fee_yearly_record;
		 $data['fee_applicable_in_current_class']=$fee_applicable;
	  
        $data['exam_list_array'] = $student_discount_fee;
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee'] = $student_due_fee;
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/studentNewAddfee', $data);
        $this->load->view('layout/footer', $data);
    }
   
   
   function Student_yearly_fee_record($id,$month)
	{
	
		 $month1=1;
		 $month2=$month;
		
		 $month_aray=array();
						
					 $month=$month2;
					
		            $month_name = $this->studentfeemaster_model->getmonth_name($month2);
		           
					
					//echo "<pre>";print_r($studentlist);echo "</pre>";die();				
					
						//echo '<pre>';print_r($student_list_value); echo '</pre>';die();	
						 $student = $this->student_model->get_with_transport_fees($id); 
						 	
						 $fee_applicable = $this->studentfeemaster_model->get_fee_applicable($student['class_id'],$student['section_id']);
						 $latest_payment=$this->studentfeemaster_model->get_latest_payment($student['student_session_id']);
						 $data['latest_payment']=$latest_payment;
						 $student_session_id=$student['student_session_id'];
						 $fare=$student['fare'];
						 $previous_dues=$student['previous_dues'];
						// echo "<pre>";print_r($fee_applicable);echo "</pre>";die();	
						 
						 
						 //===================Fee applicable calculation=====================
						 //===================Fee applicable calculation=====================
						 //===================Fee applicable calculation=====================
						 
						   $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);	  
						   $total_purchase=$this->studentfeemaster_model->get_total_item_purchase($student['id']);
							if(empty($total_purchase))
							{
								$total_purchase=0;
							}
														
							$total_item_paid=$this->studentfeemaster_model->get_total_item_paid($student['id']);
							if(empty($total_item_paid))
							{
								$total_item_paid=0;
							}
							
							
							$total_item_dis_receive=$this->studentfeemaster_model->get_total_item_dis_receive($student['id']);
							if(empty($total_item_dis_receive))
							{
								$total_item_dis_receive=0;
							}
							
						 // echo '<pre>';print_r($fee_applicable); echo '</pre>';die();
						
						   $fee_array = array();
						   $current_array= array();
						   if($month2==1)
						   {
						   
						  foreach ($fee_applicable as $ex_key => $fee_list_value) 
						  {
							$total_fees=0;
							$total_fees_paid=0;
							$total_dis_available=0;
							$total_dis_paid=0;
							$total_fine=0;
							$total_fine_paid=0;
							
							$current_total_fees=0;
							$current_total_fees_paid=0;
							$current_total_dis_available=0;
							$current_total_dis_paid=0;
							$current_total_fine=0;
							$current_total_fine_paid=0;

                             if($fee_list_value->fee_category==3)//onetime
							 {
								 // echo "sda";die();
								 if( $student['admission_date']>=date("Y-m-d",strtotime("2018-04-01")))
							     {
							   		 
									  $paid_fees = $this->studentfeemaster_model->get_paid_fees_one_time
									  ($fee_list_value->id,$student_session_id);
								      $dis_available = $this->studentfeemaster_model->get_available_dis_one_time
									  ($fee_list_value->id,$student_session_id);
									  
									  $total_paid=0; 
									  $total_dis=0; 
									  $total_fine=0; 
									  
									  
									  
									    if(!empty($paid_fees))
							            {
									        foreach ($paid_fees as $px_key => $paid_fee_value)
									        {
											$total_paid=$total_paid+$paid_fee_value->paid; 
											$total_dis=$total_dis + $paid_fee_value->dis; 
											$total_fine=$total_fine+$paid_fee_value->fine; 
									        }
							            }
									  
										$total_fees_paid=$total_paid;
										$total_fine_paid=$total_fine;
										$total_dis_paid=$total_dis;
										$total_dis_available= $dis_available;
										$amount=0;
							  
										if($fee_list_value->is_transport==1)
										{
										   $amount=$fare;
										}
										if($fee_list_value->is_backduse==1)
										{
										   $amount=$previous_dues;
										}
										
										if($fee_list_value->is_backduse==0 and $fee_list_value->is_transport==0)
										{
										   $amount=$fee_list_value->amount;
										}
									    $total_fees=$amount;
									  
								  }
							  }
							  else//not one time
							  {
								  if($fee_list_value->fee_category==1)
							      {
									  
									  for($i=$month1;$i<=$month2;$i++)
							       	  {
											
											
										     $amount=0;
							  
											  if($fee_list_value->is_transport==1)
											  {
												 $amount=$fare;
											  }
											  if($fee_list_value->is_backduse==1)
											  {
												 $amount=$previous_dues;
											  }
											  
											  if($fee_list_value->is_backduse==0 and $fee_list_value->is_transport==0)
											  {
												 $amount=$fee_list_value->amount;
											  }
											  
											  $total_fees=$total_fees+$amount;
											  
											 $paid_fees = $this->studentfeemaster_model->get_paid_fees
											 ($fee_list_value->id,$i,$student_session_id);
								             $dis_available = $this->studentfeemaster_model->get_available_dis
											 ($fee_list_value->id,$i,$student_session_id);
											 
											 $total_dis_available=$total_dis_available+ $dis_available;
											 
											  $total_paid=0; 
											  $total_dis=0; 
											  $total_fine=0; 
											 if(!empty($paid_fees))
											 {
												   foreach ($paid_fees as $px_key => $paid_fee_value)
												   {
													$total_paid=$total_paid+$paid_fee_value->paid; 
													$total_dis=$total_dis + $paid_fee_value->dis; 
													$total_fine=$total_fine+$paid_fee_value->fine; 
												   }
											  }
											  
											  $total_fees_paid=$total_fees_paid+$total_paid;
											  $total_dis_paid=$total_dis_paid+$total_dis;
											  $total_fine_paid=$total_fine_paid+$total_fine;
										   
									  }
									  
								  }
								  
								  if($fee_list_value->fee_category!=1)
							      {
									   $paid_fees = $this->studentfeemaster_model->get_paid_fees_one_time
									  ($fee_list_value->id,$student_session_id);
								      $dis_available = $this->studentfeemaster_model->get_available_dis_one_time
									  ($fee_list_value->id,$student_session_id);
									   
									    $total_paid=0; 
										$total_dis=0; 
										$total_fine=0;
									    if(!empty($paid_fees))
							            {
									        foreach ($paid_fees as $px_key => $paid_fee_value)
									        {
											$total_paid=$total_paid+$paid_fee_value->paid; 
											$total_dis=$total_dis + $paid_fee_value->dis; 
											$total_fine=$total_fine+$paid_fee_value->fine; 
									        }
							            }
									  
											  $total_fees_paid=$total_paid;
											  $total_fine_paid=$total_fine;
											  $total_dis_paid=$total_dis;
											  $total_dis_available= $dis_available;
											  $amount=0;
							  
											  if($fee_list_value->is_transport==1)
											  {
												 $amount=$fare;
											  }
											  if($fee_list_value->is_backduse==1)
											  {
												 $amount=$previous_dues;
											  }
											  
											  if($fee_list_value->is_backduse==0 and $fee_list_value->is_transport==0)
											  {
												 $amount=$fee_list_value->amount;
											  }
											  $total_fees=$amount;
									  
								  }
								  
							  }
 

                              $x = array();
							  $x['fee_head_id']=$fee_list_value->id;
							  $x['category']=$fee_list_value->fee_category;
							  $x['type']=$fee_list_value->type;
							  $x['total_fees']=$total_fees;
							  $x['total_fees_paid'] =$total_fees_paid;
							  $x['total_dis_available']=$total_dis_available;
							  $x['toal_dis_paid'] = $total_dis_paid;
							  $x['total_fine'] = $total_fine; 
							  $x['total_fine_paid'] = $total_fine_paid; 
							  $x['hotel_id'] = $student['hostel_id']; 
							  
							 /* $c['category']=$fee_list_value->fee_category;
							  $c['type']=$fee_list_value->type;
							  $c['total_fees']=$total_fees;
							  $c['total_fees_paid'] =$total_fees_paid;
							  $c['total_dis_available']=$total_dis_available;
							  $c['toal_dis_paid'] = $total_dis_paid;
							  $c['total_fine'] = $total_fine; 
							  $c['total_fine_paid'] = $total_fine_paid; */
							  
							  $fee_array[]=$x; 
							 
						  }
						  }
						 //====================MOnthly Fee====================================== 
						 //====================MOnthly Fee======================================
						 //====================MOnthly Fee======================================
						 if($month2!=1)
						 {
						  foreach ($fee_applicable as $ex_key => $fee_list_value) 
						  {
							//echo $fee_list_value->type;
							$total_fees=0;
							$total_fees_paid=0;
							$total_dis_available=0;
							$total_dis_paid=0;
							$total_fine=0;
							$total_fine_paid=0;
							
							      if($fee_list_value->fee_category==1)
							      {
									  
									  for($i=$month2;$i<=$month2;$i++)
							       	  {
											
											
										     $amount=0;
							  
											  if($fee_list_value->is_transport==1)
											  {
												 $amount=$fare;
											  }
											  if($fee_list_value->is_backduse==1)
											  {
												 $amount=$previous_dues;
											  }
											  
											  if($fee_list_value->is_backduse==0 and $fee_list_value->is_transport==0)
											  {
												 $amount=$fee_list_value->amount;
											  }
											  
											  $total_fees=$total_fees+$amount;
											  
											 $paid_fees = $this->studentfeemaster_model->get_paid_fees
											 ($fee_list_value->id,$i,$student_session_id);
								             $dis_available = $this->studentfeemaster_model->get_available_dis
											 ($fee_list_value->id,$i,$student_session_id);
											 
											 $total_dis_available=$total_dis_available+ $dis_available;
											 
											  $total_paid=0; 
											  $total_dis=0; 
											  $total_fine=0; 
											 if(!empty($paid_fees))
											 {
												   foreach ($paid_fees as $px_key => $paid_fee_value)
												   {
													$total_paid=$total_paid+$paid_fee_value->paid; 
													$total_dis=$total_dis + $paid_fee_value->dis; 
													$total_fine=$total_fine+$paid_fee_value->fine; 
												   }
											  }
											  
											  $total_fees_paid=$total_fees_paid+$total_paid;
											  $total_dis_paid=$total_dis_paid+$total_dis;
											  $total_fine_paid=$total_fine_paid+$total_fine;
										   
									  }
									  
									  $c = array();
							          $c['fee_head_id']=$fee_list_value->id;
									  $c['category']=$fee_list_value->fee_category;
									  $c['type']=$fee_list_value->type;
									  $c['total_fees']=$total_fees;
									  $c['total_fees_paid'] =$total_fees_paid;
									  $c['total_dis_available']=$total_dis_available;
									  $c['toal_dis_paid'] = $total_dis_paid;
									  $c['total_fine'] = $total_fine; 
									  $c['total_fine_paid'] = $total_fine_paid; 
									  $x['hotel_id'] = $student['hostel_id']; 
									  $fee_array[]=$c; 
								  
								  
								  }
								  else
								  {
									 $c = array();
							          $c['fee_head_id']=$fee_list_value->id;
									  $c['category']=$fee_list_value->fee_category;
									  $c['type']=$fee_list_value->type;
									  $c['total_fees']=0;
									  $c['total_fees_paid'] =0;
									  $c['total_dis_available']=0;
									  $c['toal_dis_paid'] = 0;
									  $c['total_fine'] = 0; 
									  $c['total_fine_paid'] = 0; 
									  $x['hotel_id'] = $student['hostel_id']; 
									  $fee_array[]=$c;   
									  
								  }
						  }
						 }
						
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
							
							// $student_list_value['firstname'];die();
							$obj = new stdClass();
							
							/*$obj->name = $student['firstname'] . " " . $student['lastname'];
							$obj->class = $student['class'];
							$obj->section = $student['section'];
							$obj->admission_no = $student['admission_no'];
							$obj->roll_no = $student['roll_no'];
							$obj->father_name = $student['father_name'];*/
							$obj->student_session_id = $student['student_session_id'];
							$obj->month = $month;
							$obj->month_name= $month_name;
							$obj->hostel_id = $student['hostel_id'];
							
														
							
							$obj->admission_date = date($this->setting_result[0]['date_format'], $this->customlib->dateyyyymmddTodateformat($student['admission_date']));
							$obj->fee_array=$fee_array;
			                $obj->total_purchase = $total_purchase;
							$obj->total_item_dis = $total_item_dis_receive;
							$obj->total_item_paid = $total_item_paid;
							$obj->total_stationary_value=($total_purchase-$total_item_dis_receive)-($total_item_paid);
							
							
							$student_Array[] = $obj;
							//echo "<pre>";print_r($student_Array);echo "</pre>";
							return $student_Array;
							
							//echo "<pre>";print_r($student_Array);echo "</pre>";
							
					
					
					// die();
					//echo "<pre>";print_r($month_aray);echo "</pre>";die();	
	}
	
    
    function deleteTransportFee() {
        $id = $this->input->post('feeid');
        $this->studenttransportfee_model->remove($id);
        $array = array('status' => 'success', 'result' => 'success');
        echo json_encode($array);
    }

    function delete($id) {
        $data['title'] = 'studentfee List';
        $this->studentfee_model->remove($id);
        redirect('studentfee/index');
    }

    function create() {
        $data['title'] = 'Add studentfee';
        $this->form_validation->set_rules('category', 'Category', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">Employee added to ssuccessfully</div>');
            redirect('studentfee/index');
        }
    }

    function edit($id) {
        $data['title'] = 'Edit studentfees';
        $data['id'] = $id;
        $studentfee = $this->studentfee_model->get($id);
        $data['studentfee'] = $studentfee;
        $this->form_validation->set_rules('category', 'category', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('studentfee/studentfeeEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'category' => $this->input->post('category'),
            );
            $this->studentfee_model->add($data);
            $this->session->set_flashdata('msg', '<div studentfee="alert alert-success text-center">Employee updated successfully</div>');
            redirect('studentfee/index');
        }
    }

    function addstudentfee() {

        $this->form_validation->set_rules('student_fees_master_id', 'Fee Master', 'required|trim|xss_clean');
        $this->form_validation->set_rules('fee_groups_feetype_id', 'Student', 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount', 'Amount', 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount_discount', 'Discount', 'required|trim|xss_clean');
        $this->form_validation->set_rules('amount_fine', 'Fine', 'required|trim|xss_clean');
        $this->form_validation->set_rules('payment_mode', 'Payment Mode', 'required|trim|xss_clean');
        if ($this->form_validation->run() == false) {
            $data = array(
                'amount' => form_error('amount'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
                'fee_groups_feetype_id' => form_error('fee_groups_feetype_id'),
                'amount_discount' => form_error('amount_discount'),
                'amount_fine' => form_error('amount_fine'),
                'payment_mode' => form_error('payment_mode'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $collected_by = " Collected By: " . $this->customlib->getAdminSessionUserName();
            $json_array = array(
                'amount' => $this->input->post('amount'),
                'date' => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date'))),
                'amount_discount' => $this->input->post('amount_discount'),
                'amount_fine' => $this->input->post('amount_fine'),
                'description' => $this->input->post('description') . $collected_by,
                'payment_mode' => $this->input->post('payment_mode'),
				'recipt_no' => $this->input->post('recipt_no')
				
            );
            $data = array(
                'student_fees_master_id' => $this->input->post('student_fees_master_id'),
                'fee_groups_feetype_id' => $this->input->post('fee_groups_feetype_id'),
                'amount_detail' => $json_array
				
            );

            $send_to = $this->input->post('guardian_phone');
            $email = $this->input->post('guardian_email');
            $inserted_id = $this->studentfeemaster_model->fee_deposit_old($data, $send_to);
			//echo "returnrr ".$inserted_id;die();

            $sender_details = array('invoice' => $inserted_id, 'contact_no' => $send_to, 'email' => $email);
            $this->mailsmsconf->mailsms('fee_submission', $sender_details);

            $array = array('status' => 'success', 'error' => '');
            echo json_encode($array);
        }
    }

    function printFeesByName() {
        $data = array('payment' => "0");

        $record = $this->input->post('data');
        $invoice_id = $this->input->post('main_invoice');
        $sub_invoice_id = $this->input->post('sub_invoice');
        $student_session_id = $this->input->post('student_session_id');
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $student = $this->studentsession_model->searchStudentsBySession($student_session_id);

        $fee_record = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
        $data['student'] = $student;
        $data['sub_invoice_id'] = $sub_invoice_id;
        $data['feeList'] = $fee_record;
        $this->load->view('print/printFeesByName', $data);
    }

    function printFeesByGroup() {
        $fee_groups_feetype_id = $this->input->post('fee_groups_feetype_id');
        $fee_master_id = $this->input->post('fee_master_id');
        $fee_session_group_id = $this->input->post('fee_session_group_id');
		$student_transpotr_fees= $this->input->post('student_transpotr_fees_detail');
		 $data['student_transpotr_fees']=$student_transpotr_fees;
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $data['feeList'] = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);

        $this->load->view('print/printFeesByGroup', $data);
    }

    function printFeesByGroupArray() {
		
		//echo "hakd";die();	
		
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record = $this->input->post('data');
		//echo  $record;die();
		 //$data['student_transpotr_fees']= $this->input->post('fare');
		
        $record_array = json_decode($record);
		
            $fees_array = array();
            foreach ($record_array as $key => $value) {
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id = $value->fee_master_id;
            $fee_session_group_id = $value->fee_session_group_id;
			$data['student_transpotr_fees']=$value->student_transpotr_fees_detail;
            $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[] = $feeList;
        }
		
		/*echo "<pre>";
		print_r($data['student_transpotr_fees']);
		echo "</pre>";die();*/
        $data['feearray'] = $fees_array;
		
        $this->load->view('print/printFeesByGroupArray2222', $data);
    }

     
	  function printNewFeesByGroupArray() {	
	  	
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record = $this->input->post('data');		//echo  $record;die();
		 //$data['student_transpotr_fees']= $this->input->post('fare');
		 
		 $feegroup_result = $this->feetype_model->get();
        $data['feetypeList'] = $feegroup_result;
		

        $record_array = json_decode($record);
		 $data['record'] = $record_array;
		 $data['student_id']=$record_array[0]->current_student_id;
		 $id=$record_array[0]->current_student_id;;
		 
		  $data['title'] = 'Student Detail';
        $student = $this->student_model->get_with_transport_fees($id);
	   // echo '<pre>';print_r($student); echo '</pre>';die();
        $data['student'] = $student;
		
		$pending_payment = $this->itemissue_model->get_student_pending_payment($id);
		 $data['pending_inventory_payment'] = $pending_payment;
		 //	echo '<pre>';print_r($data['pending_payment']); echo '</pre>';die();
        $student_due_fee = $this->studentfeemaster_model->getStudentFees_old($student['student_session_id']);
		
		//echo '<pre>';print_r($student_due_fee); echo '</pre>';die();
		
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
		
		$data['id'] = $id;
        $data['student_discount_fee'] = $student_discount_fee;
        $data['student_due_fee'] = $student_due_fee;
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
		
            $fees_array = array();
			$fees_master_array = array();
			$fees_session_grp_array = array();
			$fee_groups_feetype_id_array = array();
			
			//$fees_array = array();
            foreach ($record_array as $key => $value) {
			$fee_groups_feetype_id_array[] = $value->fee_groups_feetype_id;	
			$fees_master_array[] = $value->fee_master_id;
			 $fees_session_grp_array[] = $value->fee_session_group_id;
			
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id = $value->fee_master_id;
            $fee_session_group_id = $value->fee_session_group_id;
			$data['student_transpotr_fees']=$value->student_transpotr_fees_detail;
            $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[] = $feeList;
        }
		
		$data['fee_groups_feetype_id_array'] = $fee_groups_feetype_id_array;
		$data['fees_master_array'] = $fees_master_array;
		$data['fees_session_grp_array'] = $fees_session_grp_array;
		/*echo "<pre>";
		print_r($data['student_transpotr_fees']);
		echo "</pre>";die();*/
        $data['feearray'] = $fees_array;
		
        $this->load->view('print/printFeesByGroupArray2222New.php', $data);
	
    }
	
	
	 function printtxn() {	
	  	
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record = $this->input->post('data');		//echo  $record;die();
		 //$data['student_transpotr_fees']= $this->input->post('fare');
		 
        $record_array = json_decode($record);
		 $data['record'] = $record_array;
		 $data['student_id']=$record_array[0]->student_id;
		 $id=$record_array[0]->student_id;
		  $student = $this->student_model->get_with_transport_fees($id);
	   // echo '<pre>';print_r($student); echo '</pre>';die();
        $data['student'] = $student;
		$data['id'] = $id;
		
		$fee_applicable = $this->studentfeemaster_model->get_fee_applicable($student['class_id'],$student['section_id']);
		//echo '<pre>';print_r($fee_applicable); echo '</pre>';die();
		$fees_array = array();
		
		 $invoice_striing="";
		 $month_striing="";
		 $month_name="";
		  foreach ($record_array as $key => $value) {
			  $invoice_striing= $invoice_striing.$value->invoice_id.',';
			  $month_striing= $month_striing.$value->month.',';
			  $month_name= $month_name.$value->month_name.',';
		  }
		  $invoice_striing=rtrim( $invoice_striing,',');
		  $month_striing=rtrim( $month_striing,',');
		  $month_name=rtrim( $month_name,',');
		  $data['invoice_striing']=$invoice_striing;
		  $data['month_striing']=$month_striing;
		  $data['month_name']=$month_name;
		//echo $invoice_striing;die();
		 foreach ($fee_applicable as $ex_key => $fee_list_value)
		 {
			 $x = array();
			$txn_detail = $this->studentfeemaster_model->get_txn_detail($student['student_session_id'],$invoice_striing,$month_striing,$fee_list_value->id); 
			      if(!empty($txn_detail->total))
				  {
				  $x['fee_head']=$fee_list_value->type;
				  $x['amount'] =$txn_detail->total;
				  $x['dis'] =$txn_detail->discount;
				  $x['payment_mode'] =$txn_detail->payment_mode;
				  $fees_array[]=$x;
				  }
		 }
		    $x = array();
			$txn_detail = $this->studentfeemaster_model->get_txn_detail($student['student_session_id'],$invoice_striing,$month_striing,0); 
			      if(!empty($txn_detail->total))
				  {
				  $x['fee_head']="Stationary Payment";
				  $x['amount'] =$txn_detail->total;
				  $x['dis'] =$txn_detail->discount;
				  $x['payment_mode'] =$txn_detail->payment_mode;
				  $fees_array[]=$x;
				  }
		 //echo '<pre>';print_r($fees_array); echo '</pre>';die();
		 $data['fees_array']= $fees_array;
		
		
		
        $this->load->view('print/printTxn.php', $data);
	
    }
	


    function printDemandByGroupArray() {	
	  	
    $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $record = $this->input->post('data');		//echo  $record;die();
		 //$data['student_transpotr_fees']= $this->input->post('fare');
		 
		 $feegroup_result = $this->feetype_model->get();
        $data['feetypeList'] = $feegroup_result;
		

        $record_array = json_decode($record);
		 $data['record'] = $record_array;
		 $data['student_id']=$record_array[0]->current_student_id;
		 $id=$data['student_id'];
		/// echo  $id;die();
		 
		  $data['title'] = 'Student Detail';
        $student = $this->student_model->get_with_transport_fees($id);
	   // echo '<pre>';print_r($student); echo '</pre>';die();
        $data['student'] = $student;
		
		$pending_payment = $this->itemissue_model->get_student_pending_payment($id);
		 $data['pending_inventory_payment'] = $pending_payment;
		 //	echo '<pre>';print_r($data['pending_payment']); echo '</pre>';die();
        $student_due_fee = $this->studentfeemaster_model->getStudentFees_old($student['student_session_id']);
		
		//echo '<pre>';print_r($student_due_fee); echo '</pre>';die();
		
        $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);
		
			$data['id'] = $id;
			$data['student_discount_fee'] = $student_discount_fee;
			$data['student_due_fee'] = $student_due_fee;
			$category = $this->category_model->get();
			$data['categorylist'] = $category;
		
            $fees_array = array();
			$fees_master_array = array();
			$fees_session_grp_array = array();
			$fee_groups_feetype_id_array = array();
			
			//$fees_array = array();
            foreach ($record_array as $key => $value) {
			$fee_groups_feetype_id_array[] = $value->fee_groups_feetype_id;	
			$fees_master_array[] = $value->fee_master_id;
			$fees_session_grp_array[] = $value->fee_session_group_id;
			
            $fee_groups_feetype_id = $value->fee_groups_feetype_id;
            $fee_master_id = $value->fee_master_id;
            $fee_session_group_id = $value->fee_session_group_id;
			$data['student_transpotr_fees']=$value->student_transpotr_fees_detail;
            $feeList = $this->studentfeemaster_model->getDueFeeByFeeSessionGroupFeetype($fee_session_group_id, $fee_master_id, $fee_groups_feetype_id);
            $fees_array[] = $feeList;
        }
		
		$data['fee_groups_feetype_id_array'] = $fee_groups_feetype_id_array;
		$data['fees_master_array'] = $fees_master_array;
		$data['fees_session_grp_array'] = $fees_session_grp_array;
		/*echo "<pre>";
		print_r($data['student_transpotr_fees']);
		echo "</pre>";die();*/
        $data['feearray'] = $fees_array;
		
        $this->load->view('print/printDemandByGroupArray2222New.php', $data);
	
	
    }

	 
	 

     function printIdCardByGroupArray() {
		
		//echo "hakd";die();
		
		
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
		
        $record = $this->input->post('data');		
		
		$record_array = json_decode($record);
		
		//echo '<pre>';print_r($record_array); echo '</pre>';die();
		
            $stu_array = array();
            foreach ($record_array as $key => $value) {
            $student_id = $value->student_id_card;
            //echo  $student_id;die();
            $stuList = $this->studentfeemaster_model->student_detail($student_id);
			  
			
            $stu_array[] = $stuList;
        }
		
        $data['stuarray'] = $stu_array;
		//echo '<pre>';print_r($data['stuarray']); echo '</pre>';die();
		
        $this->load->view('print/printIdCardFeesByGroupArray', $data);
    }
	
	 function printCharacterCertdByGroupArray() {
		
		
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $student_id = $this->input->post('student_id');
        //echo  $student_id;die();
        $stuList = $this->studentfeemaster_model->student_detail($student_id);
        $data['stuarray'] = $stuList; 
		//echo '<pre>';print_r($data['stuarray']); echo '</pre>';die();
		
        $this->load->view('print/printCharacterCertificate.php', $data);
    }
	
	 function printIncomeCertdByGroupArray() {
		
		
       
        $student_id = $this->input->post('student_id');
        //echo  $student_id;die();
        $stuList = $this->student_model->get_with_transport_fees($student_id);
		$student_session_id=$stuList['student_session_id'];
        $data['stuarray'] = $stuList; 
		 $data['student'] = $stuList; 
		
		//echo '<pre>';print_r($data['stuarray']); echo '</pre>';die();
		 $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
		
		$student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id);
		$data['student_due_fee'] = $student_due_fee; 
        	//echo  $record;die();
		 //$data['student_transpotr_fees']= $this->input->post('fare');
		 
		 $feegroup_result = $this->feetype_model->get();
        $data['feetypeList'] = $feegroup_result;

       
		 $data['student_id']=$student_id;
		 $id= $student_id;
		 
		
		$data['id'] = $id;
        
        $category = $this->category_model->get();
        $data['categorylist'] = $category;
		
		 
        $this->load->view('print/print_income_certificate.php', $data);
    }


	
    function printItemGroupArray() {
		 $id = $this->input->post('id');
		
        $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
		
		 $student_detail = $this->studentfeemaster_model->student_detail($id);
		 $data['student_detail'] =   $student_detail;
		  
		
        $record = $this->input->post('data');
        $record_array = json_decode($record);
        $fees_array = array();
        foreach ($record_array as $key => $value) {
            $issue_item_id = $value->issue_item_id;
            $student_id = $value->student_id;
           
            $Item_List = $this->studentfeemaster_model->getAllMultiSelectItem($issue_item_id);
            $Item_array[] = $Item_List;
        }
        $data['itemarray'] = $Item_array;
		
        $this->load->view('print/printItemByGroupArray', $data);
    }

    function searchpayment() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'studentfee/searchpayment');
        $data['title'] = 'Edit studentfees';


        $this->form_validation->set_rules('paymentid', 'Payment ID', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            
        } else {
            $paymentid = $this->input->post('paymentid');
            $invoice = explode("/", $paymentid);

            if (array_key_exists(0, $invoice) && array_key_exists(1, $invoice)) {
                $invoice_id = $invoice[0];
                $sub_invoice_id = $invoice[1];
                $feeList = $this->studentfeemaster_model->getFeeByInvoice($invoice_id, $sub_invoice_id);
                $data['feeList'] = $feeList;
                $data['sub_invoice_id'] = $sub_invoice_id;
            } else {
                $data['feeList'] = array();
            }
        }
        $this->load->view('layout/header', $data);
        $this->load->view('studentfee/searchpayment', $data);
        $this->load->view('layout/footer', $data);
    }

    function addfeegroup() {
        $this->form_validation->set_rules('fee_session_groups', 'Fee Group', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_session_id[]', 'Student', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_session_groups' => form_error('fee_session_groups'),
                'student_session_id[]' => form_error('student_session_id[]'),
            );
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
            $fee_session_groups = $this->input->post('fee_session_groups');
            $student_sesssion_array = $this->input->post('student_session_id');
            $student_ids = $this->input->post('student_ids');
            $delete_student = array_diff($student_ids, $student_sesssion_array);

            $preserve_record = array();
            foreach ($student_sesssion_array as $key => $value) {

                $insert_array = array(
                    'student_session_id' => $value,
                    'fee_session_group_id' => $fee_session_groups,
                );
                $inserted_id = $this->studentfeemaster_model->add($insert_array);

                $preserve_record[] = $inserted_id;
            }
            if (!empty($delete_student)) {
                $this->studentfeemaster_model->delete($fee_session_groups, $delete_student);
            }

            $array = array('status' => 'success', 'error' => '', 'message' => 'Record Saved Successfully');
            echo json_encode($array);
        }
    }

      function geBalanceFee() {
		
		
        $this->form_validation->set_rules('fee_groups_feetype_id', 'fee_groups_feetype_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_fees_master_id', 'student_fees_master_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'fee_groups_feetype_id' => form_error('fee_groups_feetype_id'),
                'student_fees_master_id' => form_error('student_fees_master_id'),
            );
			
            $array = array('status' => 'fail', 'error' => $data);
            echo json_encode($array);
        } else {
			
            $data = array();
            $data['fee_groups_feetype_id'] = $this->input->post('fee_groups_feetype_id');
            $data['student_fees_master_id'] = $this->input->post('student_fees_master_id');
			$student_transpotr_fees= $this->input->post('student_transpotr_fees_detail');
			$student_previous_fees_detail= $this->input->post('student_previous_fees_detail');
			$single_total_fees= $this->input->post('single_total_fees');
			$student_session_id=$this->input->post('student_session_id');
			
			$discount_not_applied = $this->getNotAppliedDiscount($student_session_id);
			$option='';
			
			 foreach ($discount_not_applied as $key => $value) {

              $option=$option."<option value='".$value->student_fees_discount_id."' data-disamount='".$value->amount."'>".$value->code."</option>";
			 }
			
			
			
			/* discount_group_dropdown += "<option value=" + obj.student_fees_discount_id + " data-disamount=" + obj.amount + ">" + obj.code + "</option>";
                    });*/
			

            $result = $this->studentfeemaster_model->studentDeposit($data);
			$single_fees=$single_total_fees;
            $amount_balance = 0;
            $amount = 0;
            $amount_fine = $this->input->post('geBalanceFee');
            $amount_discount = 0;
            $amount_detail = json_decode($result->amount_detail);
			
			
            if (is_object($amount_detail)) {

                foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                    $amount = $amount + $amount_detail_value->amount;
                    $amount_discount = $amount_discount + $amount_detail_value->amount_discount;
                    $amount_fine = $amount_fine + $amount_detail_value->amount_fine;
                }
            }

            $amount_balance = $single_fees - ($amount + $amount_discount);
            $array = array('status' => 'success', 'error' => '', 'balance' => $amount_balance,'discount_not_applied' => $option);
            echo json_encode($array);
        }
    }
  
  function getNotAppliedDiscount($student_session_id) {
        return $this->feediscount_model->getDiscountNotApplied($student_session_id);
    }

   function printAdmitcardByGroupArray() {
       

        $student_id = $this->input->post('student_id');
		$class_id = $this->input->post('class_id');
		$section_id = $this->input->post('section_id');
		$exam_id = $this->input->post('exam_id');
        //echo  $student_id;die();

        $stuList = $this->student_model->get_with_transport_fees($student_id);

		 $data['student'] = $stuList; 
     $examSchedule = $this->examschedule_model->getDetailbyClsandSection($class_id, $section_id, $exam_id);
	  $data['examSchedule'] = $examSchedule; 
		
		 $setting_result = $this->setting_model->get();

        $data['settinglist'] = $setting_result;


		 $data['student_id']=$student_id;

		 $id= $student_id;

		$data['id'] = $id;

       
        $this->load->view('print/printAdmitCard', $data);

    }

}

?>