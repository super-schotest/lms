<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Feesforward extends Admin_Controller {

    protected $balance_group;
    protected $balance_type;
    protected $setting_result;

    function __construct() {
        parent::__construct();
        $this->load->config('ci-blog');
        $this->balance_group = $this->config->item('ci_balance_group');
        $this->balance_type = $this->config->item('ci_balance_type');
        $this->setting_result = $this->setting_model->get();
    }

    function index() {
        if (!$this->rbac->hasPrivilege('fees_carry_forward', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feesforward/index');
        $data['title'] = 'Add Feesforward';
        $data['title_list'] = 'Recent FeeType';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $action = $this->input->post('action');
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $setting_result = $this->setting_model->get();
            $current_session = $setting_result[0]['session_id'];
            $data['current_session'] = $current_session;
            $pre_session = $this->session_model->getPreSession($current_session);
            $data['pre_session'] = $pre_session;
            //=========date==============
            $fees_due_days = $this->setting_result[0]['fee_due_days'];
            if ($fees_due_days > 0 && $fees_due_days != "") {
                $due_date = date('Y-m-d', strtotime('+' . $fees_due_days . ' day'));
                $data['due_date_formated'] = date($this->setting_result[0]['date_format'], $this->customlib->dateyyyymmddTodateformat($due_date));
            } else {
                $due_date = date('Y-m-d');
                $data['due_date_formated'] = date($this->setting_result[0]['date_format'], $this->customlib->dateyyyymmddTodateformat($due_date));
            }
            //========================
            if ($action == 'search') {
                $this->form_validation->set_rules('class_id', 'Class', 'required');
                $this->form_validation->set_rules('section_id', 'Section', 'required');
                if ($this->form_validation->run() == TRUE) {
                    $student_Array = json_decode($this->findPreviousBalanceFees($pre_session->id, $class_id, $section_id, $current_session));

                    $data['student_due_fee'] = $student_Array->student_Array;
                    $data['is_update'] = $student_Array->is_update;
                }
            } else if ($action == 'fee_submit') {
                $student_Array = json_decode($this->findPreviousBalanceFees($pre_session->id, $class_id, $section_id, $current_session));

                $data['student_due_fee'] = $student_Array->student_Array;
                $data['is_update'] = $student_Array->is_update;
                $this->form_validation->set_rules('due_date', 'Date', 'required');
                $counter = $this->input->post('student_counter');
                if ($this->form_validation->run() == TRUE) {

                    $due_date = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('due_date')));
                    $student_data = array();
                    foreach ($counter as $count_key => $count_value) {
                        $student_array = array();
                        $student_array['student_session_id'] = $this->input->post('student_sesion[' . $count_value . ']');
                        $student_array['amount'] = $this->input->post('amount[' . $count_value . ']');
                        $student_array['is_system'] = 1;
                        $student_array['fee_session_group_id'] = 0;
                        $student_data[] = $student_array;
                    }

                    $student_due_fee = $this->studentfeemaster_model->addPreviousBal($student_data, $due_date);

                    $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">
                        Fee alloted successfully</div>');
                    redirect('admin/feesforward');
                }
            }
        }


        $this->load->view('layout/header', $data);
        $this->load->view('admin/feesforward/index', $data);
        $this->load->view('layout/footer', $data);
    }
    
	function assign_dis() {
        if (!$this->rbac->hasPrivilege('fees_carry_forward', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feesforward/assign_dis');
        $data['title'] = 'Add Fee Discount';
        $data['title_list'] = 'Recent FeeType';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
		$month_list = $this->studentfeemaster_model->getmonth();
		$data['month_list'] = $month_list;
		 $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;	
		//echo "<pre>";print_r($feetype);echo "</pre>";die();
		
        $action = $this->input->post('action');
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
		$month = $this->input->post('month1');
		$fee_type_id = $this->input->post('fee_type_id');
		
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $setting_result = $this->setting_model->get();
            $current_session = $setting_result[0]['session_id'];
            $data['current_session'] = $current_session;
            $pre_session = $this->session_model->getPreSession($current_session);
            $data['pre_session'] = $pre_session;
            //=========date==============
           
			
            if ($action == 'search') {
				//echo "asdaasd";die();
                $this->form_validation->set_rules('class_id', 'Class', 'required');
                $this->form_validation->set_rules('section_id', 'Section', 'required');
				$this->form_validation->set_rules('month1', 'Month', 'required');
				$this->form_validation->set_rules('fee_type_id', 'Fee Type', 'required');
				
                if ($this->form_validation->run() == TRUE) 
				{
					
                    $studentlist = $this->student_model->searchByClassSection($class_id,$section_id);
					//echo "<pre>";print_r($studentlist);echo "</pre>";die();
					 $student_Array = array();
					if (!empty($studentlist)) {
						
						foreach ($studentlist as $student_list_key => $student_list_value) {
							// $student_list_value['firstname'];die();
							$obj = new stdClass();
							$obj->name = $student_list_value['firstname'] . " " . $student_list_value['lastname'];
							$obj->admission_no = $student_list_value['admission_no'];
							$obj->roll_no = $student_list_value['roll_no'];
							$obj->father_name = $student_list_value['father_name'];
							$obj->student_session_id = $student_list_value['student_session_id'];
							
							$obj->admission_date = date($this->setting_result[0]['date_format'], $this->customlib->dateyyyymmddTodateformat($student_list_value['admission_date']));
			
							
							$discount=$this->studentfeemaster_model->get_discount_applicable($student_list_value['student_session_id'],$month,$fee_type_id);
							if(empty($discount))
							{
							   $obj->discount =0;	
							}
							else
							{
								$obj->discount=$discount->discount;
							}
							
							$student_Array[] = $obj;
							  
						}
					}
					//echo "<pre>";print_r($student_Array);echo "</pre>";die();
					
					$data['student_Array']=$student_Array;
			

                    
                }
            } 
			
			
			else if ($action == 'fee_submit') {
				
				
                $student_Array = json_decode($this->findPreviousBalanceFees($pre_session->id, $class_id, $section_id, $current_session));

               
               //echo $month;
                $counter = $this->input->post('student_counter');
                if (!empty($counter)) {

                    $date =date("Y-m-d");
                    $student_data = array();
                    foreach ($counter as $count_key => $count_value) {
						
						 $insert_array = array(
						'student_session_id' => $this->input->post('student_sesion[' . $count_value . ']'),
						'month' => $month,
						'fee_type' => $fee_type_id,
						//'due_date' => $this->input->post('due_date'),
						 'discount' => $this->input->post('amount[' . $count_value . ']'),
						 'date' => $date,
						'session_id' => $this->setting_model->getCurrentSession()
							
                         );
						
					 // echo "<pre>";print_r($insert_array);echo "</pre>";
					 $student_due_fee = $this->studentfeemaster_model->add_discount_assign($insert_array);
						
                      
                    }
                     //   die();
                    //$student_due_fee = $this->studentfeemaster_model->add_discount_assign($student_data, $due_date);

                    $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">
                        Discount asign successfully</div>');
                    redirect('admin/feesforward/assign_dis');
                }
            }
        }


        $this->load->view('layout/header', $data);
        $this->load->view('admin/feesforward/fee_assign', $data);
        $this->load->view('layout/footer', $data);
    }
	
	function generate_demand() {
        if (!$this->rbac->hasPrivilege('fees_carry_forward', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feesforward/generate_demand');
        $data['title'] = 'Generate Demand';
        $data['title_list'] = 'Recent FeeType';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
		$month_list = $this->studentfeemaster_model->getmonth();
		$data['month_list'] = $month_list;
		 $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;	
		//echo "<pre>";print_r($feetype);echo "</pre>";die();
		
        $action = $this->input->post('action');
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
		$month = $this->input->post('month1');
		$month1=1;
		$month2=$month;
		
		//echo $month_name;die();
		//$fee_type_id = $this->input->post('fee_type_id');
		
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $setting_result = $this->setting_model->get();
			//echo "<pre>";print_r($setting_result);echo "</pre>";die();
            $current_session = $setting_result[0]['session_id'];
            $data['current_session'] = $current_session;
            $pre_session = $this->session_model->getPreSession($current_session);
            $data['pre_session'] = $pre_session;
            //=========date==============
            
			
            if ($action == 'search') {
				//echo "asdaasd";die();
                $this->form_validation->set_rules('class_id', 'Class', 'required');
                $this->form_validation->set_rules('section_id', 'Section', 'required');
				$this->form_validation->set_rules('month1', 'Month', 'required');				
						
                if ($this->form_validation->run() == TRUE) 
				{
					
                    $studentlist = $this->student_model->searchByClassSection($class_id,$section_id);
					
					$month_name = $this->studentfeemaster_model->getmonth_name($month2);
		            $data['month_name']=$month_name;
					$class_name = $this->studentfeemaster_model->get_class_name($class_id);
					$section_name = $this->studentfeemaster_model->get_section_name($section_id);
					
					$data['download_title']=$month_name." month Demand for class ".$class_name." / ".$section_name;
					
					//echo "<pre>";print_r($studentlist);echo "</pre>";die();				
					
					 $student_Array = array();
					if (!empty($studentlist)) {
						
						foreach ($studentlist as $student_list_key => $student_list_value) {
							
						//echo '<pre>';print_r($student_list_value); echo '</pre>';die();	
						 $student = $this->student_model->get_with_transport_fees($student_list_value['id']); 	
						 $fee_applicable = $this->studentfeemaster_model->get_fee_applicable($student['class_id'],$student['section_id']);
						// echo '<pre>';print_r($fee_applicable); echo '</pre>';die();	
						 $latest_payment=$this->studentfeemaster_model->get_latest_payment($student['student_session_id']);
						 $data['latest_payment']=$latest_payment;
						 $student_session_id=$student['student_session_id'];
						 $fare=$student['fare'];
						 $previous_dues=$student['previous_dues'];
						// echo "<pre>";print_r($fee_applicable);echo "</pre>";die();	
						 
						 
						 //===================Fee applicable calculation=====================
						 //===================Fee applicable calculation=====================
						 //===================Fee applicable calculation=====================
						 
						  $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);						  $total_purchase=$this->studentfeemaster_model->get_total_item_purchase($student['id']);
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
						  
						 //====================MOnthly Fee====================================== 
						 //====================MOnthly Fee======================================
						 //====================MOnthly Fee======================================
						  foreach ($fee_applicable as $ex_key => $fee_list_value) 
						  {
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
									  $current_array[]=$c; 
								  }
								  
								
							
							  
						  }
						  
						  
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
							
							// $student_list_value['firstname'];die();
							$obj = new stdClass();
							
							$obj->name = $student_list_value['firstname'] . " " . $student_list_value['lastname'];
							$obj->class = $student_list_value['class'];
							$obj->section = $student_list_value['section'];
							$obj->admission_no = $student_list_value['admission_no'];
							$obj->roll_no = $student_list_value['roll_no'];
							$obj->father_name = $student_list_value['father_name'];
							$obj->student_session_id = $student_list_value['student_session_id'];
							$obj->month = $month;
							$obj->hostel_id = $student['hostel_id'];							
							
							$obj->admission_date = date($this->setting_result[0]['date_format'], $this->customlib->dateyyyymmddTodateformat($student_list_value['admission_date']));
							$obj->fee_array=$fee_array;
							if(!empty($current_array))
							{
							$obj->current_month=$current_array;
							}
							
							$obj->total_purchase = $total_purchase;
							$obj->total_item_dis = $total_item_dis_receive;
							$obj->total_item_paid = $total_item_paid;
							$obj->total_stationary_value=($total_purchase-$total_item_dis_receive)-($total_item_paid);
			
							
							
							$student_Array[] = $obj;
							  
						}
						
						
					}
					
					//echo "<pre>";print_r($student_Array);echo "</pre>";die();
					$data['student_Array']=$student_Array;
			

                }
            } 
			
						
        }


        $this->load->view('layout/header', $data);
        $this->load->view('admin/feesforward/generate_demand', $data);
        $this->load->view('layout/footer', $data);
    }
	
	function print_demand()
	{
	
        $record = $this->input->post('data');		//echo  $record;die();
		 //$data['student_transpotr_fees']= $this->input->post('fare');
		  $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
		
        $record_array = json_decode($record);
		 $data['record'] = $record_array;
		// echo "asd";die();
		// echo $record_array[0]->setected;die();
		$selected_id=$record_array[0]->setected;
		$selected_value_array=array();
		$selected_value_array=explode(',',$selected_id);
		//print_r($selected_value_array);die();
		 $data['class_id']=$record_array[0]->class_ida;
		 $data['section_id']=$record_array[0]->section_id_s;
		 $data['month']=$record_array[0]->month_id_a;
		 $class_id=$record_array[0]->class_ida;
		 $section_id=$record_array[0]->section_id_s;
		 $month2=$record_array[0]->month_id_a;
		 $month1=1;
		 $month=$record_array[0]->month_id_a;
		 
		 
					
                    $studentlist = $this->student_model->searchByClassSection($class_id,$section_id);
					
					$month_name = $this->studentfeemaster_model->getmonth_name($month2);
		            $data['month_name']=$month_name;
					//echo "<pre>";print_r($studentlist);echo "</pre>";die();				
					
					 $student_Array = array();
					if (!empty($studentlist)) {
						
						
						foreach ($studentlist as $student_list_key => $student_list_value) {
						
							
						//echo '<pre>';print_r($student_list_value); echo '</pre>';die();	
						 $student = $this->student_model->get_with_transport_fees($student_list_value['id']); 
						 
						  if (in_array($student['student_session_id'], $selected_value_array))	
						  {
						 
						 	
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
						 
						  $student_discount_fee = $this->feediscount_model->getStudentFeesDiscount($student['student_session_id']);						  $total_purchase=$this->studentfeemaster_model->get_total_item_purchase($student['id']);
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
						  
						 //====================MOnthly Fee====================================== 
						 //====================MOnthly Fee======================================
						 //====================MOnthly Fee======================================
						  foreach ($fee_applicable as $ex_key => $fee_list_value) 
						  {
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
									  $current_array[]=$c; 
								  }
								  
								
							
							  
						  }
						  
						  
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
						 //================= END Fee Aplicable=======================================
							
							// $student_list_value['firstname'];die();
							$obj = new stdClass();
							
							$obj->name = $student_list_value['firstname'] . " " . $student_list_value['lastname'];
							$obj->class = $student_list_value['class'];
							$obj->section = $student_list_value['section'];
							$obj->admission_no = $student_list_value['admission_no'];
							$obj->roll_no = $student_list_value['roll_no'];
							$obj->father_name = $student_list_value['father_name'];
							$obj->student_session_id = $student_list_value['student_session_id'];
							$obj->month = $month;
							$obj->hostel_id = $student['hostel_id'];							
							
							$obj->admission_date = date($this->setting_result[0]['date_format'], $this->customlib->dateyyyymmddTodateformat($student_list_value['admission_date']));
							$obj->fee_array=$fee_array;
							if(!empty($current_array))
							{
							$obj->current_month=$current_array;
							}
							
			                $obj->total_purchase = $total_purchase;
							$obj->total_item_dis = $total_item_dis_receive;
							$obj->total_item_paid = $total_item_paid;
							$obj->total_stationary_value=($total_purchase-$total_item_dis_receive)-($total_item_paid);
							
							
							$student_Array[] = $obj;
							  
						}// end of in array conditon
						
						
						}
					 }
					
					//echo "<pre>";print_r($student_Array);echo "</pre>";die();
					$data['student_Array']=$student_Array;
			
		
        $this->load->view('print/print_demand', $data);	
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
							
							
							echo "<pre>";print_r($student_Array);echo "</pre>";
							
					
					
					 die();
					//echo "<pre>";print_r($month_aray);echo "</pre>";die();
					
			
		
        
	}
	
	
	
	
	
	function fee_colection_rpt() {
        if (!$this->rbac->hasPrivilege('fees_carry_forward', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'feesforward/fee_colection_rpt');
        $data['title'] = 'Fee Collection Report';
        $data['title_list'] = 'Fee Collection Report';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
		$month_list = $this->studentfeemaster_model->getmonth();
		$data['month_list'] = $month_list;
		 $feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;	
		//echo "<pre>";print_r($feetype);echo "</pre>";die();
		
        $action = $this->input->post('action');
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
		$month = $this->input->post('month1');
		$fee_head = $this->input->post('fee_type_id');
		
		
		//echo $month_name;die();
		//$fee_type_id = $this->input->post('fee_type_id');
		
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $setting_result = $this->setting_model->get();
			//echo "<pre>";print_r($setting_result);echo "</pre>";die();
            $current_session = $setting_result[0]['session_id'];
            $data['current_session'] = $current_session;
            
            //=========date==============
            
			
            if ($action == 'search') {
				//echo "asdaasd";die();
                $this->form_validation->set_rules('class_id', 'Class', 'required');
                $this->form_validation->set_rules('section_id', 'Section', 'required');
				$this->form_validation->set_rules('month1', 'Month', 'required');	
				$this->form_validation->set_rules('fee_type_id', 'Fee Type', 'required');				
						
                if ($this->form_validation->run() == TRUE) 
				{
					
				
						$feeList = $this->studentfeemaster_model->get_collection_list_by_head_month($fee_head,$month,$class_id,$section_id); 		
									
					 $data['feeList'] = $feeList;
					 $month_name = "";
					 $class_name = "";
					 $section_name = "";
					 $feetype_name = "";
					 
					if($fee_head=="all" and $month=="all")
					{
						 $class_name = $this->studentfeemaster_model->get_class_name($class_id);
					     $section_name = $this->studentfeemaster_model->get_section_name($section_id);
					     $data['fee_collection_title']="Fee collection report for Class ".$class_name."/".$section_name;
					}
					
					if($fee_head!="all" and $month!="all")
					{
					 $month_name = $this->studentfeemaster_model->getmonth_name($month);
					 $class_name = $this->studentfeemaster_model->get_class_name($class_id);
					 $section_name = $this->studentfeemaster_model->get_section_name($section_id);
					 $feetype_name = $this->studentfeemaster_model->get_fe_type_name($fee_head);
					 $data['fee_collection_title']="Fee collection report of ".$feetype_name." for Class ".$class_name."/".$section_name." for the month of ".$month_name;
					}
		
					if($fee_head=="all" and $month!="all")
					{
						$month_name = $this->studentfeemaster_model->getmonth_name($month);
					 $class_name = $this->studentfeemaster_model->get_class_name($class_id);
					 $section_name = $this->studentfeemaster_model->get_section_name($section_id);
					
						$data['fee_collection_title']="Fee collection report For Class ".$class_name."/".$section_name." for the month of ".$month_name;
					}
		
					if($fee_head!="all" and $month=="all")
					{
						
						 $class_name = $this->studentfeemaster_model->get_class_name($class_id);
						 $section_name = $this->studentfeemaster_model->get_section_name($section_id);
						 $feetype_name = $this->studentfeemaster_model->get_fe_type_name($fee_head);
						 $data['fee_collection_title']="Fee collection report of ".$feetype_name." for Class ".$class_name."/".$section_name;
					}
					 
					
					
                    $studentlist = $this->student_model->searchByClassSection($class_id,$section_id);
					
					
		            $data['month_name']=$month_name;
					//echo "<pre>";print_r($studentlist);echo "</pre>";die();				
					
					 $student_Array = array();
					
					
			

                }
            } 
			
						
        }


        $this->load->view('layout/header', $data);
        $this->load->view('admin/feesforward/fee_colection_rpt', $data);
        $this->load->view('layout/footer', $data);
    }
	
	
    public function findPreviousBalanceFees($session_id, $class_id, $section_id, $current_session) {

        $studentlist = $this->student_model->getPreviousSessionStudent($session_id, $class_id, $section_id);

        $is_update = false;
        $student_Array = array();
        if (!empty($studentlist)) {
            $student_comma_seprate = array();
            foreach ($studentlist as $student_list_key => $student_list_value) {
                $obj = new stdClass();
                $obj->name = $student_list_value->firstname . " " . $student_list_value->lastname;
                $obj->admission_no = $student_list_value->admission_no;
                $obj->roll_no = $student_list_value->roll_no;
                $obj->father_name = $student_list_value->father_name;
                $obj->student_session_id = $student_list_value->current_student_session_id;
                $obj->student_previous_session_id = $student_list_value->previous_student_session_id;
                $obj->admission_date = date($this->setting_result[0]['date_format'], $this->customlib->dateyyyymmddTodateformat($student_list_value->admission_date));

                $student_Array[] = $obj;
                $student_comma_seprate[] = $student_list_value->current_student_session_id;
            }

            $student_session_array = "(" . implode(",", $student_comma_seprate) . ")";
            $record_exists = $this->studentfeemaster_model->getBalanceMasterRecord($this->balance_group, $student_session_array);

            if (!empty($record_exists)) {
                $is_update = true;
                foreach ($student_Array as $stkey => $eachstudent) {

                    $eachstudent->balance = $this->findValueExists($record_exists, $eachstudent->student_session_id);
                }
            } else {
                foreach ($student_Array as $stkey => $eachstudent) {


                    //==========================
                    $student_total_fees = array();
                    if ($eachstudent->student_previous_session_id != "") {

                        $student_total_fees = $this->studentfeemaster_model->getPreviousStudentFees($eachstudent->student_previous_session_id);
                    }

                    if (!empty($student_total_fees)) {
                        $totalfee = 0;
                        $deposit = 0;
                        $discount = 0;
                        $balance = 0;
                        foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {
                            if (!empty($student_total_fees_value->fees)) {
                                foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
                                    $totalfee = $totalfee + $each_fee_value->amount;

                                    $amount_detail = json_decode($each_fee_value->amount_detail);
                                    if ($amount_detail != null) {
                                        foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                                            $deposit = $deposit + $amount_detail_value->amount;
                                            $discount = $discount + $amount_detail_value->amount_discount;
                                        }
                                    }
                                }
                            }
                        }

                        $eachstudent->balance = $totalfee - ($deposit + $discount);
                    } else {
                        $eachstudent->balance = "0";
                    }
                    //===================
                }
            }
        }

        return json_encode(array('student_Array' => $student_Array, 'is_update' => $is_update));
    }

    function findValueExists($array, $find) {
        $amount = 0;
        foreach ($array as $x => $x_value) {
            if ($x_value->student_session_id == $find)
                return $x_value->amount;
        }
        return $amount;
    }

}
