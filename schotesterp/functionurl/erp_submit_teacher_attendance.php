<?php
require "connection_erp.php";
date_default_timezone_set("Asia/Kolkata");

$school_id = $_REQUEST["school_id"];
//$school_id = 'vbpsc';
$staff_id = $_REQUEST["staff_id"];
//$staff_id= '4';

//$role = $_REQUEST["role"];
$role=2;


$present_from=date("Y-m-d")." 07:00:00";
$present_to= date("Y-m-d")." 07:30:00";

$late_from=date("Y-m-d")." 07:30:01";
$late_to=date("Y-m-d")." 08:30:00";

$half_from=date("Y-m-d")." 07:30:01";
$half_to=date("Y-m-d")." 08:30:00";

$today=date("Y-m-d");
$response = array();
$attendance_date_time=date("Y-m-d H:i:s");
$attendance=0;





		$today_attendance_q = "select a.* , b.type  from staff_attendance a, staff_attendance_type b where a.staff_attendance_type_id=b.id and  staff_id = '$staff_id' and date='$today'";
		$today_attendance_d = mysqli_query($con,$today_attendance_q);
		//echo mysqli_num_rows( $result_select);die();

	  $today_attendance =  mysqli_num_rows( $today_attendance_d); // if greater than 0 attendance already exist;

		  if($today_attendance==0){


				if(strtotime($attendance_date_time)>=strtotime($present_from) && strtotime($attendance_date_time) <= strtotime($half_to)) {



				 if(strtotime($attendance_date_time)>=strtotime($present_from) && strtotime($attendance_date_time) <= strtotime($present_to)) {
						 $attendance=1;
				 }

				 if(strtotime($attendance_date_time)>=strtotime($late_from) && strtotime($attendance_date_time) <= strtotime($late_to)) {
						 $attendance=4;
				 }

				 if(strtotime($attendance_date_time)>=strtotime($half_from) && strtotime($attendance_date_time) <= strtotime($half_to)) {
						 $attendance=4;
				 }

				 $sql = "insert into staff_attendance set date = '".$today."' , staff_id = '".$staff_id."' , staff_role='".$role."' , staff_attendance_type_id = '".$attendance."' ,created_at= '".$attendance_date_time."'";
				 $result = mysqli_query($con,$sql);

				array_push($response,array(
		 		'msg' => 'Attendance submitted successfully'
		 		));
			}
			else {
				array_push($response,array(
				'msg' => 'Attendance must be submitted between 7:00 am to 8:30 am'
				));
			}
		}


			else {
				array_push($response,array(
		 		'msg' => 'Attendance already submitted'
		 		));
		 	}



	echo json_encode(array("erp_submit_teacher_attendance_array"=>$response));



mysqli_close($con);





?>
