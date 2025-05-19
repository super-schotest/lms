<?php
require "connection_erp.php";
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$school_id = $_REQUEST["school_id"];
$student_id = $_REQUEST["student_id"];
$session_id = $_REQUEST["session_id"];
$student_session_id = $_REQUEST["student_session_id"];
$payment_date = date("Y-m-d H:i:s");
$payment_mode =  "Online Payment";

$collected_by = "RazorPay";
$comment = "Fee Deposited Online";
$txn_id = $_REQUEST["txn_id"];
$payment_status = "success";
$month1= $_REQUEST["month"];
//$school_id = 'F683412134';


// $school_id = "F683412134";
// $student_id = 2251;
// $session_id = 15;
// $student_session_id = 6054;
// $payment_date = date("Y-m-d H:i:s");
// $payment_mode = "Online Payment";
// $collected_by = "Razor Pay";
// $comment = "Fee Deposited Online";
// $txn_id = "txn1235";
// $payment_status = "success";
// $month1=2;


$id=$student_id;
$invoice_id=$student_id.time();

//--------------------variable initialized-------------------


    $student = get_with_transport_fees($id,$session_id);
		//echo $student['fare'];die();
	    //echo '<pre>';print_r($student); echo '</pre>';die();
		$hostel_id = $student['hostel_id'];
		$fare=$student['fare'];
		$fare=	$student['fare'];
		$previous_dues=$student['previous_dues'];




		 //	echo '<pre>';print_r($data['pending_payment']); echo '</pre>';die();

		$fee_applicable = get_fee_applicable($student['class_id'],$student['section_id']);


		//echo '<pre>';print_r($student_due_fee); echo '</pre>';die();
        $student_discount_fee = getStudentFeesDiscount($student['student_session_id']);


		$total_purchase=get_total_item_purchase($id);
		if(empty($total_purchase))
		{
			$total_purchase=0;
		}


		$total_item_paid=get_total_item_paid($id);
		if(empty($total_item_paid))
		{
			$total_item_paid=0;
		}


		$total_item_dis_receive=get_total_item_dis_receive($id);
		if(empty($total_item_dis_receive))
		{
			$total_item_dis_receive=0;
		}

	  // echo '<pre>';print_r($total_purchase); echo '</pre>';die();

		   $p_type="";
		   $p_total=0;
		   $p_paid=0;
		   $p_dis=0;
		   $p_payable=0;
	    $fee_array = array();
		$fee_array_total = array();



			$month1=$month1;
			$month2=$month1;
			$stu_id=$student_id;
			$student_session_id=$student['student_session_id'];
			$class_id=$student['class_id'];
			$section_id=$student['section_id'];
			$session_id=$session_id;
			 $paid_fees='';



	        // echo '<pre>';print_r($fee_applicable); echo '</pre>';die();
		     $i=0;
			 while($fee_list_value=mysqli_fetch_array($fee_applicable))
			 {
				 // echo "sd55a";die();
				  if($fee_list_value['fee_category']==3)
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

				  if($fee_list_value['fee_category']==1)
				  {
				     $paid_fees = get_paid_fees($fee_list_value['id'],$i,$student_session_id,$session_id);
					 $dis_available = get_available_dis($fee_list_value['id'],$i,$student_session_id,$session_id);
				    // echo '<pre>';print_r($paid_fees); echo '</pre>';die();
				  }
				  if($fee_list_value['fee_category']!=1)
				  {
					 $paid_fees = get_paid_fees_one_time($fee_list_value['id'],$student_session_id,$session_id);
					 $dis_available = get_available_dis_one_time($fee_list_value['id'],$student_session_id,$session_id);
					  //echo '<pre>';print_r($paid_fees); echo '</pre>';die();

				  }

				  $x['dis_available']= $dis_available;

				 // echo '<pre>';print_r($paid_fees); echo '</pre>';die();

				  if(!empty($paid_fees))
				  {
					  while($paid_fee_value=mysqli_fetch_array($paid_fees))
			         {
						$total_paid=$total_paid+$paid_fee_value['paid'];
						$total_dis=$total_dis + $paid_fee_value['dis'];
						$total_fine=$total_fine+$paid_fee_value['fine'];
				      }
				  }

				  $amount=0;

				  if($fee_list_value['is_transport']==1)
				  {
					 $amount=$fare;
				  }
				  if($fee_list_value['is_backduse']==1)
				  {
					 $amount=$previous_dues;
				  }

				  if($fee_list_value['is_backduse']==0 and $fee_list_value['is_transport']==0)
				  {
					 $amount=$fee_list_value['amount'];
				  }
				  //echo  $amount;
				  $x['fee_type_id']= $fee_list_value['id'];
                  $x['type'] = $fee_list_value['type'];
				  $x['category'] = $fee_list_value['category'];

				  if($fee_list_value['fee_category']==1)
				  {
				  $x['total'] =$amount*(($month2-$month1)+1);
				  }
				  if($fee_list_value['fee_category']==2)
				  {
				  $x['total'] =$amount;
				  }
				  if($fee_list_value['fee_category']==3)
				  {
				  $x['total'] =$amount;
				  }

				 // echo  $x['total'];
				  $x['paid'] = $total_paid;
				  $x['dis'] = $x['dis_available'];
				  $x['fine'] = $total_fine;
				  $dis_available_temp=$x['dis_available'];
				  $fine_temp=$x['fine'];

				  $a=(($amount- $dis_available_temp)- $total_paid)+  $fine_temp;
				  $x['payble'] =$a;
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

				  if($fee_list_value['fee_category']==1)
				  {
				     $paid_fees = get_paid_fees($fee_list_value['id'],$i,$student_session_id,$session_id);
					 $dis_available = get_available_dis($fee_list_value['id'],$i,$student_session_id,$session_id);
				    // echo '<pre>';print_r($paid_fees); echo '</pre>';die();
				  }
				  if($fee_list_value['fee_category']!=1)
				  {
					 $paid_fees = get_paid_fees_one_time($fee_list_value['id'],$student_session_id,$session_id);
					 $dis_available = get_available_dis_one_time($fee_list_value['id'],$student_session_id,$session_id);
					  //echo '<pre>';print_r($paid_fees); echo '</pre>';die();

				  }

				  $x['dis_available']= $dis_available;
				  if(!empty($paid_fees))
				  {
					     while($paid_fee_value=mysqli_fetch_array($paid_fees))
			         {
						$total_paid=$total_paid+$paid_fee_value['paid'];
						$total_dis=$total_dis + $paid_fee_value['dis'];
						$total_fine=$total_fine+$paid_fee_value['fine'];
				      }
				  }

				  $amount=0;

				  if($fee_list_value['is_transport']==1)
				  {
					 $amount=$fare;
				  }
				  if($fee_list_value['is_backduse']==1)
				  {
					 $amount=$previous_dues;
				  }

				  if($fee_list_value['is_backduse']==0 and $fee_list_value['is_transport']==0)
				  {
					 $amount=$fee_list_value['amount'];
				  }
				  //echo  $amount;
				  $x['fee_type_id']= $fee_list_value['id'];
                  $x['type'] = $fee_list_value['type'];
				  $x['category'] = $fee_list_value['category'];

				  if($fee_list_value['fee_category']==1)
				  {
				  $x['total'] =$amount*(($month2-$month1)+1);
				  }
				  if($fee_list_value['fee_category']==2)
				  {
				  $x['total'] =$amount;
				  }
				  if($fee_list_value['fee_category']==3)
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

		 //	echo '<pre>';print_r($fee_array); echo '</pre>';die();



			                      $grand_total=0;
								   $fee_type_string='';
								   $fee_detail=array();
                   foreach ($fee_array as $fee_list_value)
								   {
                    // print_r($fee_list_value['fee_type_id']); die();

									  if($hostel_id!='')
									  {
									   $grand_total=$grand_total+$fee_list_value['payble'];
									   $fee_type_string=$fee_type_string.$fee_list_value['fee_type_id'].',';


									   array_push($fee_detail,
									array('fee_head_id'=>$fee_list_value['fee_type_id'],
                      'fee_head'=>$fee_list_value['type'],
										  'category'=>$fee_list_value['category'],
										  'total'=>$fee_list_value['total'],
										  'fine'=>$fee_list_value['fine'],
										  'discount'=>$fee_list_value['dis'],
										  'paid'=>$fee_list_value['paid'],
										  'payable'=>$fee_list_value['payble'],
					   					));


							        }
									 else
									 {
										if($fee_list_value['fee_type_id']!=8)
										{

										 $grand_total=$grand_total+$fee_list_value['payble'];
											   $fee_type_string=$fee_type_string.$fee_list_value['fee_type_id'].',';

										 array_push($fee_detail,

											array('fee_head_id'=>$fee_list_value['fee_type_id'],
                          'fee_head'=>$fee_list_value['type'],
												  'category'=>$fee_list_value['category'],
												  'total'=>$fee_list_value['total'],
												  'fine'=>$fee_list_value['fine'],
												  'discount'=>$fee_list_value['dis'],
												  'paid'=>$fee_list_value['paid'],
												  'payable'=>$fee_list_value['payble'],
												));



									}
								 }
				}

				// array_push($fee_detail,
        //
				// 					array('fee_head_id'=>0,
        //               'fee_head'=>"Stationary Fees",
				// 						  'category'=>"",
				// 						  'total'=>$total_purchase,
				// 						  'fine'=>0,
				// 						  'discount'=>$total_item_dis_receive,
				// 						  'paid'=>$total_item_paid,
				// 						  'payable'=>$total_purchase-($total_item_dis_receive+$total_item_paid),
				// 	   					));




							$fee_type_string=  rtrim($fee_type_string,',');

							array_push($fee_array_total,
				                      array('gt_amount'=>$grand_total+( $total_purchase-($total_item_dis_receive+$total_item_paid))

					));

// echo json_encode(array("erp_fees_detail_array"=>$fee_detail,"erp_fees_detail_total_array"=>$fee_array_total));
//
// echo "<pre>";
//  print_r($fee_detail);

foreach ($fee_detail as $value) {
//print_r($value); die();
if( $value['payable'] > 0)
{
$fee_head_id=$value['fee_head_id'];
$fee_head=$value['fee_head'];
$total=$value['total'];
$fine=$value['fine'];
if(!isset($value['discount'])){
$discount=0;
}
if(isset($value['discount'])){
$discount=$value['discount'];
}

$paid=$value['paid'];
$payable=$value['payable'];

$sqladd = "insert into  new_fee_deposit set fee_type='$fee_head_id',
month='$month1',
student_id='$student_id',
student_session_id='$student_session_id',
amount='$total',
fine='$fine',
dis=$discount,
paid='$payable',
balance='0',
invoice_id='$invoice_id',
payment_date='$payment_date',
payment_mode='$payment_mode',
collected_by='$collected_by',
comment='$comment',
txn_id='$txn_id',
session_id='$session_id',
inventory_payment='0',
payment_status='$payment_status'";
 $result = mysqli_query($con,$sqladd);
}}
echo "Fee deposited successfully";die();

//--------------------------------Methods----------------------------------

 function get_with_transport_fees($id,$session) {

	require "connection_erp.php";
     $query="SELECT `student_session`.`transport_fees`, `student_session`.`previous_dues`, `student_session`.`stu_root_id`, `student_session`.`vehroute_id`, `transport_route`.`route_title`, `vehicles`.`vehicle_no`, `hostel_rooms`.`room_no`, `vehicles`.`driver_name`, `vehicles`.`driver_contact`, `hostel`.`id` as `hostel_id`, `hostel`.`hostel_name`, `room_types`.`id` as `room_type_id`, `room_types`.`room_type`, `student_session`.`hostel_room_id`, `student_session`.`id` as `student_session_id`, `student_session`.`fees_discount`, `classes`.`id` AS `class_id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`cast`, `students`.`dob`, `students`.`current_address`, `students`.`previous_school`, `students`.`height`, `students`.`weight`, `students`.`guardian_is`, `students`.`parent_id`, `students`.`blood_group`, `school_houses`.`house_name`, `students`.`permanent_address`, `students`.`category_id`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`father_phone`, `students`.`father_occupation`, `students`.`mother_name`, `students`.`mother_phone`, `students`.`mother_occupation`, `students`.`guardian_occupation`, `students`.`gender`, `students`.`guardian_is`, `students`.`rte`, `students`.`balance_due`, `students`.`guardian_email`, `transport_route`.`fare` FROM `students` JOIN `student_session` ON `student_session`.`student_id` = `students`.`id` JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` JOIN `sections` ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `hostel_rooms` ON `hostel_rooms`.`id` = `students`.`hostel_room_id` LEFT JOIN `hostel` ON `hostel`.`id` = `hostel_rooms`.`hostel_id` LEFT JOIN `room_types` ON `room_types`.`id` = `hostel_rooms`.`room_type_id` LEFT JOIN `vehicle_routes` ON `vehicle_routes`.`id` = `students`.`vehroute_id` JOIN `transport_route` ON `transport_route`.`id` = `student_session`.`stu_root_id` LEFT JOIN `vehicles` ON `vehicles`.`id` = `vehicle_routes`.`vehicle_id` LEFT JOIN `school_houses` ON `school_houses`.`id` = `students`.`school_house_id` WHERE `student_session`.`session_id` = '$session' AND `students`.`id` = '$id'";

return  $result = mysqli_fetch_array(mysqli_query($con,$query));


    }

    function get_student_pending_payment($id) {
		require "connection_erp.php";
         $sql = "SELECT sum(amount) as total from  item_issue where issue_type='Student' and paid_status='Un Paid' and issue_to='$id'";

       $result = mysqli_fetch_array(mysqli_query($con,$sql));
		 return  $result['total'] ;
    }

	  function get_fee_applicable($class_id,$section_id) {

	require "connection_erp.php";

        $sql = "select a.*,b.fee_category,b.fine,b.is_transport,b.is_backduse,c.amount , d.category from feetype a ,feesetup b , fee_config c ,feecategory d WHERE a.id=b.fee_type and a.id=c.fee_type AND c.class='$class_id' and c.section='$section_id' and b.fee_category=d.id";
       return  $result = mysqli_query($con,$sql);
    }



	   function getStudentFeesDiscount($student_session_id) {

	 require "connection_erp.php";

        $sql = "SELECT `student_fees_discounts`.`id`, `student_fees_discounts`.`student_session_id`, `student_fees_discounts`.`status`, `student_fees_discounts`.`payment_id`, `student_fees_discounts`.`description` as `student_fees_discount_description`, `student_fees_discounts`.`fees_discount_id`, `fees_discounts`.`name`, `fees_discounts`.`code`, `fees_discounts`.`amount`, `fees_discounts`.`description`, `fees_discounts`.`session_id` FROM `student_fees_discounts` JOIN `fees_discounts` ON `fees_discounts`.`id` = `student_fees_discounts`.`fees_discount_id` WHERE `student_fees_discounts`.`student_session_id` = '$student_session_id' ORDER BY `student_fees_discounts`.`id`";

        return  $result = mysqli_fetch_array(mysqli_query($con,$sql));
    }

	   function get_total_item_purchase($student_id) {
		   require "connection_erp.php";
        $sql = "SELECT sum(amount) as total from  item_issue where issue_to='$student_id'";
         $result = mysqli_fetch_array(mysqli_query($con,$sql));
		 return  $result['total'] ;
    }

	    function get_total_item_paid($student_id) {
			require "connection_erp.php";
        $sql = "SELECT sum(paid) as total from  new_fee_deposit where student_id='$student_id' and inventory_payment=1";
         $result = mysqli_fetch_array(mysqli_query($con,$sql));
		 return  $result['total'] ;
    }

	    function get_total_item_dis_receive($student_id) {
		require "connection_erp.php";
        $sql = "SELECT sum(dis) as total from  new_fee_deposit where student_id='$student_id' and inventory_payment=1";
         $result = mysqli_fetch_array(mysqli_query($con,$sql));
		 return  $result['total'] ;
    }




	 function get_paid_fees($fee_type,$month,$student_session_id,$session) {

		require "connection_erp.php";

		$session_id=$session;
        $sql = "select * from  new_fee_deposit where fee_type='$fee_type' and month='$month' and  student_session_id='$student_session_id' and session_id='$session_id'";
        return  $result = mysqli_query($con,$sql);
    }

	 function get_available_dis_one_time($fee_type,$student_session_id,$session) {

	require "connection_erp.php";

		$session_id=$session;
          $sql = "select sum(discount) as total from   new_fee_dis_assign where fee_type='$fee_type' and  student_session_id='$student_session_id' and session_id='$session_id'";
        $result = mysqli_fetch_array(mysqli_query($con,$sql));
		 return  $result['total'] ;
    }

	  function get_available_dis($fee_type,$month,$student_session_id,$session) {

	require "connection_erp.php";
		$session_id=$session;
          $sql = "select sum(discount) as total from   new_fee_dis_assign where fee_type='$fee_type' and month='$month' and  student_session_id='$student_session_id' and session_id='$session_id'";

        $result = mysqli_fetch_array(mysqli_query($con,$sql));
		 return  $result['total'] ;
    }

	 function get_paid_fees_one_time($fee_type,$student_session_id,$session) {

		 require "connection_erp.php";

		$session_id=$session;
        $sql = "select * from  new_fee_deposit where fee_type='$fee_type' and  student_session_id='$student_session_id' and session_id='$session_id'";
         return  $result = mysqli_query($con,$sql);
    }
