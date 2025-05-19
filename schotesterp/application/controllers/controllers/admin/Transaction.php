<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Transaction extends Admin_Controller {

    function __construct() {
        parent::__construct();
    }

    function searchtransaction() {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'transaction/searchtransaction');
		$data['profit_loss']='';
        $data['title'] = 'Search Expense';
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $search = $this->input->post('search');
            if ($search == "search_filter") {
                $data['exp_title'] = 'Transaction From ' . $this->input->post('date_from') . " To " . $this->input->post('date_to');
				$data['profit_loss'] = 'Profit Loss Report B/W  ' . $this->input->post('date_from') . " To " . $this->input->post('date_to');
				
                $date_from = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from')));
                $date_to = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_to')));
                $expenseList = $this->expense_model->search("", $date_from, $date_to);
                $incomeList = $this->income_model->search("", $date_from, $date_to);
                $feeList = $this->studentfeemaster_model->get_txn_list_between_date($date_from, $date_to);
				/*echo "<pre>";
				print_r($feeList);
				echo "</pre>";*/
                $data['expenseList'] = $expenseList;
                $data['incomeList'] = $incomeList;
                $data['feeList'] = $feeList;
            }
            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/searchtransaction', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/searchtransaction', $data);
            $this->load->view('layout/footer', $data);
        }
    }
    
	function search_headwise_transaction() {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'transaction/search_headwise_transaction');
		$data['profit_loss']='';
        $data['title'] = 'Search Expense';
		$feetype = $this->feetype_model->get();
        $data['feetypeList'] = $feetype;	
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $search = $this->input->post('search');
			$this->form_validation->set_rules('fee_type_id', 'Fee Type', 'required');
			 if ($this->form_validation->run() == FALSE) {
            
           } else {
            if ($search == "search_filter") {
                $data['exp_title'] = 'Transaction From ' . $this->input->post('date_from') . " To " . $this->input->post('date_to');
				$data['profit_loss'] = 'Profit Loss Report B/W  ' . $this->input->post('date_from') . " To " . $this->input->post('date_to');
				$fee_type=$this->input->post('fee_type_id');
				$date_from = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_from')));
                $date_to = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('date_to')));
				$feeList = $this->studentfeemaster_model->get_txn_list_between_date_by_head($fee_type,$date_from, $date_to);
				      
                
               
				/*echo "<pre>";
				print_r($feeList);
				echo "</pre>";*/
               
                $data['feeList'] = $feeList;
            }}
            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/searchtransaction_by_head', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/searchtransaction_by_head', $data);
            $this->load->view('layout/footer', $data);
        }
    }

	
	
    function studentacademicreport() {
        if (!$this->rbac->hasPrivilege('balance_fees_report', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'transaction/studentacademicreport');
        $data['title'] = 'student fee';
        $data['title'] = 'student fee';
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/studentAcademicReport', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/studentAcademicReport', $data);
                $this->load->view('layout/footer', $data);
            } else {
                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $feetype = $this->input->post('feetype');
                $feetype_arr = $this->input->post('feetype_arr');
                $student_Array = array();
                $studentlist = $this->student_model->searchByClassSection($class_id, $section_id);
                if (!empty($studentlist)) {
                    foreach ($studentlist as $key => $eachstudent) {
                        $obj = new stdClass();
                        $obj->name = $eachstudent['firstname'] . " " . $eachstudent['lastname'];
                        $obj->class = $eachstudent['class'];
                        $obj->section = $eachstudent['section'];
                        $obj->admission_no = $eachstudent['admission_no'];
                        $obj->roll_no = $eachstudent['roll_no'];
                        $obj->father_name = $eachstudent['father_name'];
                        $student_session_id = $eachstudent['student_session_id'];
                        $student_total_fees = $this->studentfeemaster_model->getStudentFees($student_session_id);

                        if (!empty($student_total_fees)) {


                            $totalfee = 0;
                            $deposit = 0;
                            $discount = 0;
                            $balance = 0;
                            $fine = 0;
                            foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {


                                if (!empty($student_total_fees_value->fees)) {
                                    foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
                                        $totalfee = $totalfee + $each_fee_value->amount;

                                        $amount_detail = json_decode($each_fee_value->amount_detail);
                                        // echo "<pre/>";
                                        // var_dump($amount_detail);
// print_r($amount_detail);


                                        if (is_object($amount_detail)) {
                                            foreach ($amount_detail as $amount_detail_key => $amount_detail_value) {
                                                $deposit = $deposit + $amount_detail_value->amount;
                                                $fine = $fine + $amount_detail_value->amount_fine;
                                                $discount = $discount + $amount_detail_value->amount_discount;
                                            }
                                        }
                                    }
                                }
                            }
                            $obj->totalfee = $totalfee;
                            $obj->payment_mode = "N/A";
                            $obj->deposit = $deposit;
                            $obj->fine = $fine;
                            $obj->discount = $discount;
                            $obj->balance = $totalfee - ($deposit + $discount);
                        } else {

                            $obj->totalfee = "N/A";
                            $obj->payment_mode = "N/A";
                            $obj->deposit = "N/A";
                            $obj->fine = "N/A";
                            $obj->balance = "N/A";
                            $obj->discount = "N/A";
                        }
                        $student_Array[] = $obj;
                    }
                }


                $data['student_due_fee'] = $student_Array;

                // exit();
                $data['class_id'] = $class_id;
                $data['section_id'] = $section_id;
                $data['feetype'] = $feetype;
                $data['feetype_arr'] = $feetype_arr;
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/studentAcademicReport', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }
	
	//+===========================  Old Module================================
	//+===========================  Old Module================================
	//+===========================  Old Module================================
	//+===========================  Old Module================================
	//+===========================  Old Module================================
	//+===========================  Old Module================================//+===========================  Old Module================================
	
	
	  function studentacademicreport_all() {
	 
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'transaction/yearlyBalanceFeeReport');
        $data['title'] = 'student fee';
        $data['title'] = 'student fee';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
                $student_Array = array();
                $studentlist = $this->student_model->get_with_transport_fees_ByClassSection(Null, Null);
                if (!empty($studentlist)) {
                    foreach ($studentlist as $key => $eachstudent) {
                        $obj = new stdClass();
                        $obj->name = $eachstudent['firstname'] . " " . $eachstudent['lastname'];
                        $obj->class = $eachstudent['class'];
                        $obj->section = $eachstudent['section'];
                        $obj->admission_no = $eachstudent['admission_no'];
                        $obj->roll_no = $eachstudent['roll_no'];
                        $obj->father_name = $eachstudent['father_name'];
                        $student_session_id = $eachstudent['student_session_id'];
                        $student_total_fees = $this->studentfeemaster_model->getStudentFees_old($student_session_id);

                        if (!empty($student_total_fees)) {
							
							 $total_amount = 0;
                                    $total_deposite_amount = 0;
                                    $total_fine_amount = 0;
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
						//----------------------------------------------	
						
							
                            foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {
								
                                if (!empty($student_total_fees_value->fees)) {
                                    foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
										
									     	$fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
											$single_fees=0;
									       if($each_fee_value->is_one_time=='no')
											{  
 											if ($each_fee_value->is_transport=='yes' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $eachstudent['fare'];
                                            }
											if ($each_fee_value->is_transport=='no' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }
											if ($each_fee_value->is_previous_dues=='yes' && $each_fee_value->is_transport=='no') {
                                               $single_fees= $eachstudent['previous_dues'];
                                            }
											if ($each_fee_value->is_previous_dues=='no' && $each_fee_value->is_transport=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }	
										
										
										 if (!empty($each_fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($each_fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                            }
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
									
                                        
                                    }
                               
							    if($each_fee_value->is_one_time=='yes')
								 {
									 $current_year = date('Y');
									 if(strtotime($eachstudent['admission_date'])>strtotime($current_year.'-'.'01-01'))
									{
										if ($each_fee_value->is_transport=='yes' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $eachstudent['fare'];
                                            }
											if ($each_fee_value->is_transport=='no' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }
											
											
										 if (!empty($each_fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($each_fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                            }
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
											
									}
									 
								 }
							    }
								}
								
                            }
                            $obj->totalfee = $total_amount;
                            $obj->payment_mode = "N/A";
                            $obj->deposit = $total_deposite_amount;
                            $obj->discount = $total_discount_amount+ $alot_fee_discount;
                            $obj->balance = $total_balance_amount-$alot_fee_discount;
                        } else {

                            $obj->totalfee = "N/A";
                            $obj->payment_mode = "N/A";
                            $obj->deposit = "N/A";
                            $obj->balance = "N/A";
                            $obj->discount = "N/A";
                        }
                        $student_Array[] = $obj;
                    }
             

                $data['student_due_fee'] = $student_Array;
				/* echo "<pre>";
				 print_r( $student_Array);
				 echo "</pre>";die();*/
                $data['class_id'] = '';
                $data['section_id'] = '';
                $data['feetype'] = '';
                $data['feetype_arr'] ='';
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/studentAcademicReport_all', $data);
                $this->load->view('layout/footer', $data);
				
            }
     }
	
	
    function yearlyBalanceFeeReport() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'transaction/yearlyBalanceFeeReport');
        $data['title'] = 'student fee';
        $data['title'] = 'student fee';
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/yearlyBalanceFeeReportView', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->form_validation->set_rules('section_id', 'Section', 'trim|xss_clean');
            $this->form_validation->set_rules('class_id', 'Class', 'trim|xss_clean');
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/yearlyBalanceFeeReportView', $data);
                $this->load->view('layout/footer', $data);
            } else {
                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
                $feetype = $this->input->post('feetype');
                $feetype_arr = $this->input->post('feetype_arr');
                $student_Array = array();  
                //$studentlist = $this->student_model->searchByClassSection($class_id, $section_id);
				
				 $studentlist = $this->student_model->get_with_transport_fees_ByClassSection($class_id, $section_id);
				 /*echo "<pre>";
				 echo print_r( $studentlist);
				 echo "</pre>";die();*/
				 
                if (!empty($studentlist)) {
                    foreach ($studentlist as $key => $eachstudent) {
                        $obj = new stdClass();
                        $obj->name = $eachstudent['firstname'] . " " . $eachstudent['lastname'];
                        $obj->class = $eachstudent['class'];
                        $obj->section = $eachstudent['section'];
                        $obj->admission_no = $eachstudent['admission_no'];
                        $obj->roll_no = $eachstudent['roll_no'];
                        $obj->father_name = $eachstudent['father_name'];
                        $student_session_id = $eachstudent['student_session_id'];
                        $student_total_fees = $this->studentfeemaster_model->getStudentFees_old($student_session_id);
						/* echo "<pre>";
						 print_r( $eachstudent);
						 echo "</pre>";die();*/
						

                        if (!empty($student_total_fees)) {
							
							 $total_amount = 0;
                                    $total_deposite_amount = 0;
                                    $total_fine_amount = 0;
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
						//----------------------------------------------	
						
							
                            foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {
								
                                if (!empty($student_total_fees_value->fees)) {
                                    foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
										
									     	$fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
											$single_fees=0;
									       if($each_fee_value->is_one_time=='no')
											{  
 											if ($each_fee_value->is_transport=='yes' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $eachstudent['fare'];
                                            }
											if ($each_fee_value->is_transport=='no' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }
											if ($each_fee_value->is_previous_dues=='yes' && $each_fee_value->is_transport=='no') {
                                               $single_fees= $eachstudent['previous_dues'];
                                            }
											if ($each_fee_value->is_previous_dues=='no' && $each_fee_value->is_transport=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }	
										
										
										 if (!empty($each_fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($each_fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                            }
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
									
                                        
                                    }
                               
							    if($each_fee_value->is_one_time=='yes')
								 {
									 $current_year = date('Y');
									 if(strtotime($eachstudent['admission_date'])>strtotime($current_year.'-'.'01-01'))
									{
										if ($each_fee_value->is_transport=='yes' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $eachstudent['fare'];
                                            }
											if ($each_fee_value->is_transport=='no' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }
											
											
										 if (!empty($each_fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($each_fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                            }
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
											
									}
									 
								 }
							    }
								}
								
                            }
                            $obj->totalfee = $total_amount;
                            $obj->payment_mode = "N/A";
                            $obj->deposit = $total_deposite_amount;
                            $obj->discount = $total_discount_amount+ $alot_fee_discount;
                            $obj->balance = $total_balance_amount-$alot_fee_discount;
                        } else {

                            $obj->totalfee = "N/A";
                            $obj->payment_mode = "N/A";
                            $obj->deposit = "N/A";
                            $obj->balance = "N/A";
                            $obj->discount = "N/A";
                        }
                        $student_Array[] = $obj;
                    }
                }

                $data['student_due_fee'] = $student_Array;
				/* echo "<pre>";
				 print_r( $student_Array);
				 echo "</pre>";die();*/
                $data['class_id'] = $class_id;
                $data['section_id'] = $section_id;
                $data['feetype'] = $feetype;
                $data['feetype_arr'] = $feetype_arr;
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/yearlyBalanceFeeReportView', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }

	
	function student_fee_report_by_group() {
        $this->session->set_userdata('top_menu', 'Fees Collection');
        $this->session->set_userdata('sub_menu', 'transaction/student_fee_report_by_group');
        $data['title'] = 'student fee';
        $data['title'] = 'student fee';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
		 $feesessiongroup = $this->feesessiongroup_model->getFeesByGroup();

        $data['feesessiongrouplist'] = $feesessiongroup;
		
		 /* echo "<pre>";
				 echo print_r( $feesessiongroup);
				 echo "</pre>";die();*/

        if ($this->input->server('REQUEST_METHOD') == "GET") {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/transaction/studentAcademicReport_yearly', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $this->form_validation->set_rules('section_id', 'Section', 'trim|xss_clean');
            $this->form_validation->set_rules('class_id', 'Class', 'trim|xss_clean');
			 $this->form_validation->set_rules('feegroup_id', 'Fee Group', 'trim|required|xss_clean');
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/studentAcademicReport_yearly', $data);
                $this->load->view('layout/footer', $data);
            } else {
                $class_id = $this->input->post('class_id');
                $section_id = $this->input->post('section_id');
				 $feegroup_id = $this->input->post('feegroup_id');
                $feetype = $this->input->post('feetype');
                $feetype_arr = $this->input->post('feetype_arr');
                $student_Array = array();  
                //$studentlist = $this->student_model->searchByClassSection($class_id, $section_id);
				
				 $studentlist = $this->student_model->get_with_transport_fees_ByClassSection($class_id, $section_id);
				/* echo "<pre>";
				 echo print_r( $studentlist);
				 echo "</pre>";die();*/
				 
                if (!empty($studentlist)) {
                    foreach ($studentlist as $key => $eachstudent) {
                        $obj = new stdClass();
                        $obj->name = $eachstudent['firstname'] . " " . $eachstudent['lastname'];
                        $obj->class = $eachstudent['class'];
                        $obj->section = $eachstudent['section'];
                        $obj->admission_no = $eachstudent['admission_no'];
                        $obj->roll_no = $eachstudent['roll_no'];
                        $obj->father_name = $eachstudent['father_name'];
						
						 $obj->student_id = $eachstudent['student_id_current'];
						$obj->student_session_id = $eachstudent['student_session_id'];
						$obj->student_transport_fees = $eachstudent['fare'];
						
                        $student_session_id = $eachstudent['student_session_id'];
						
						
                        $student_total_fees = $this->studentfeemaster_model->getStudentFees_by_group_id($student_session_id,$feegroup_id);
						/* echo "<pre>";
						 print_r( $student_total_fees);
						 echo "</pre>";die();*/
						

                        if (!empty($student_total_fees)) {
							
							 $total_amount = 0;
                                    $total_deposite_amount = 0;
                                    $total_fine_amount = 0;
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
						//----------------------------------------------	
						
							
                            foreach ($student_total_fees as $student_total_fees_key => $student_total_fees_value) {
								
                                if (!empty($student_total_fees_value->fees)) {
                                    foreach ($student_total_fees_value->fees as $each_fee_key => $each_fee_value) {
										
										    $obj->fee_session_grp_id = $each_fee_value->fee_session_group_id;
											 $obj->fee_master_id = $each_fee_value->id;
											 $obj->fe_group_fee_type = $each_fee_value->fee_groups_feetype_id;
									     	$fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
											$single_fees=0;
									       if($each_fee_value->is_one_time=='no')
											{  
 											if ($each_fee_value->is_transport=='yes' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $eachstudent['fare'];
                                            }
											if ($each_fee_value->is_transport=='no' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }
											if ($each_fee_value->is_previous_dues=='yes' && $each_fee_value->is_transport=='no') {
                                               $single_fees= $eachstudent['previous_dues'];
                                            }
											if ($each_fee_value->is_previous_dues=='no' && $each_fee_value->is_transport=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }	
										
										
										 if (!empty($each_fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($each_fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                            }
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
									
                                        
                                    }
                               
							    if($each_fee_value->is_one_time=='yes')
								 {
									 $current_year = date('Y');
									 if(strtotime($eachstudent['admission_date'])>strtotime($current_year.'-'.'01-01'))
									{
										if ($each_fee_value->is_transport=='yes' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $eachstudent['fare'];
                                            }
											if ($each_fee_value->is_transport=='no' && $each_fee_value->is_previous_dues=='no') {
                                               $single_fees= $each_fee_value->amount;
                                            }
											
											
										 if (!empty($each_fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($each_fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                                                }
                                            }
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
											
									}
									 
								 }
							    }
								}
								else
								{
									//echo "Not in";die();
								}
								
                            }
                            $obj->totalfee = $total_amount;
                            $obj->payment_mode = "N/A";
                            $obj->deposit = $total_deposite_amount;
                            $obj->discount = $total_discount_amount+ $alot_fee_discount;
                            $obj->balance = $total_balance_amount-$alot_fee_discount;
                        } else {

                            $obj->totalfee = "N/A";
                            $obj->payment_mode = "N/A";
                            $obj->deposit = "N/A";
                            $obj->balance = "N/A";
                            $obj->discount = "N/A";
                        }
                        $student_Array[] = $obj;
                    }
                }

                $data['student_due_fee'] = $student_Array;
				 /*echo "<pre>";
				 print_r( $student_Array);
				 echo "</pre>";die();*/
                $data['class_id'] = $class_id;
                $data['section_id'] = $section_id;
                $data['feetype'] = $feetype;
                $data['feetype_arr'] = $feetype_arr;
                $this->load->view('layout/header', $data);
                $this->load->view('admin/transaction/studentAcademicReport_yearly', $data);
                $this->load->view('layout/footer', $data);
            }
        }
    }



}

?>