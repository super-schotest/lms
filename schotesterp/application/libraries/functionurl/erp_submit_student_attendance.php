<?php
require "connection_erp.php";
date_default_timezone_set("Asia/Kolkata");

$school_id = $_REQUEST["school_id"];
//$school_id = 'vbpsc';
$student_session_id = $_REQUEST["student_session_id"];
//$student_session_id = '4398';
//$staff_id= '4'; 4398

//$role = $_REQUEST["role"];

$session_sql = "select * from  student_session   where id='$student_session_id'";

$session_result = mysqli_query($con,$session_sql);
$session_row = mysqli_fetch_array($session_result);

//print_r($session_row['class_id']);die();



// $present_from=date("Y-m-d")." 07:00:00";
// $present_to= date("Y-m-d")." 07:30:00";
//
// $late_from=date("Y-m-d")." 07:30:01";
// $late_to=date("Y-m-d")." 08:30:00";
//
// $half_from=date("Y-m-d")." 07:30:01";
// $half_to=date("Y-m-d")." 08:30:00";

if($session_row['class_id'] >= 43)
{

$today=date("Y-m-d");
$response = array();

//$attendance_date_time="2020-12-08 07:29:00";
$attendance_date_time=date("Y-m-d H:i:s");

$attendance=6;
$month=date("m");

$morning_from=date("Y-m-d")." 07:00:00";
$morning_to= date("Y-m-d")." 07:30:00";

$noon_from=date("Y-m-d")." 11:00:00";
$noon_to=date("Y-m-d")." 11:30:00";



	// strtotime($attendance_date_time)>=strtotime($morning_from)

	 if( strtotime($attendance_date_time)>=strtotime($morning_from)  && strtotime($attendance_date_time)<=strtotime($morning_to) )
	 {

		 $today_attendance = "select * from  student_attendences  where   student_session_id = '$student_session_id' and date='$today'";
 		$today_attendance_d = mysqli_query($con,$today_attendance);
 		//echo mysqli_num_rows( $result_select);die();

 	  $today_attendance =  mysqli_num_rows( $today_attendance_d); // if greater than 0 attendance already exist;

 		  if($today_attendance==0){

 	 	 	$sql = "insert into student_attendences set  student_session_id = '$student_session_id',  date = '".$today."' , attendence_type_id = 6 ,
 				 month='".$month."', created_at = '".$attendance_date_time."' ";
 				$result = mysqli_query($con,$sql);

 				array_push($response,array(
 				'msg' => 'You have successfully submitted your morning attendance '
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}
			else {
				array_push($response,array(
 				'msg' => 'You have already submitted morning attendance'
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}

	 }
   elseif (strtotime($attendance_date_time)>=strtotime($noon_from)  && strtotime($attendance_date_time)<=strtotime($noon_to)) {

		 $today_attendance = "select * from  student_attendences  where   student_session_id = '$student_session_id' and date='$today'";
 		$today_attendance_d = mysqli_query($con,$today_attendance);
 		//echo mysqli_num_rows( $result_select);die();

 	  $today_attendance =  mysqli_num_rows( $today_attendance_d); // if greater than 0 attendance already exist;

 		  if($today_attendance==0){

 	 	 	$sql = "insert into student_attendences set  student_session_id = '$student_session_id',  date = '".$today."' , attendence_type_id = 6 ,
 				 month='".$month."', created_at = '".$attendance_date_time."' ";
 				$result = mysqli_query($con,$sql);

 				array_push($response,array(
 				'msg' => 'Your attendance marked as halfday because you have not submitted your morning attendance'
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}




			else {

				$today_attendance = "select * from  student_attendences  where   student_session_id = '$student_session_id' and created_at >='$morning_from' and  created_at <='$morning_to'";
			 $today_attendance_d = mysqli_query($con,$today_attendance);
        $today_attendance =  mysqli_num_rows( $today_attendance_d);
       if($today_attendance==0){


				array_push($response,array(
 				'msg' => 'Your attendance marked as halfday because you have not submitted your morning attendance'
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}
			else {
      $sql2 = "update  student_attendences set    attendence_type_id = 1,  updated_at = '".$attendance_date_time."' where student_session_id = '$student_session_id' and  date = '".$today."'  ";

      $result = mysqli_query($con,$sql2);

      array_push($response,array(
      'msg' => 'Your attendance marked as present'
      ));

      echo json_encode(array("erp_submit_student_attendance_array"=>$response));
     mysqli_close($con);

			}


   }
 }
	 else {
		 array_push($response,array(
		 'msg' => 'You can only submit morning attendance between (7:00 am to 7:30 am) and Noon attendance between (11:00 am to 11:30 am)'
		 ));

		 echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	   mysqli_close($con);

	 }

}

if($session_row['class_id'] < 43)        /////////////////////////////////// //  used for euro to 8 //////////////////////
{
    $today=date("Y-m-d");
$response = array();
$attendance_date_time=date("Y-m-d H:i:s");
$attendance=6;
$month=date("m");

$morning_from=date("Y-m-d")." 07:50:00";
$morning_to= date("Y-m-d")." 08:00:00";

$noon_from=date("Y-m-d")." 10:30:00";
$noon_to=date("Y-m-d")." 11:00:00";


	// strtotime($attendance_date_time)>=strtotime($morning_from)

	 if( strtotime($attendance_date_time)>=strtotime($morning_from)  && strtotime($attendance_date_time)<=strtotime($morning_to) )
	 {

		 $today_attendance = "select * from  student_attendences  where   student_session_id = '$student_session_id' and date='$today'";
 		$today_attendance_d = mysqli_query($con,$today_attendance);
 		//echo mysqli_num_rows( $result_select);die();

 	  $today_attendance =  mysqli_num_rows( $today_attendance_d); // if greater than 0 attendance already exist;

 		  if($today_attendance==0){

 	 	 	$sql = "insert into student_attendences set  student_session_id = '$student_session_id',  date = '".$today."' , attendence_type_id = 6 ,
 				 month='".$month."', created_at = '".$attendance_date_time."' ";
 				$result = mysqli_query($con,$sql);

 				array_push($response,array(
 				'msg' => 'You have successfully submitted your morning attendance '
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}
			else {
				array_push($response,array(
 				'msg' => 'You have already submitted morning attendance'
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}

	 }
   elseif (strtotime($attendance_date_time)>=strtotime($noon_from)  && strtotime($attendance_date_time)<=strtotime($noon_to)) {

		 $today_attendance = "select * from  student_attendences  where   student_session_id = '$student_session_id' and date='$today'";
 		$today_attendance_d = mysqli_query($con,$today_attendance);
 		//echo mysqli_num_rows( $result_select);die();

 	  $today_attendance =  mysqli_num_rows( $today_attendance_d); // if greater than 0 attendance already exist;

 		  if($today_attendance==0){

 	 	 	$sql = "insert into student_attendences set  student_session_id = '$student_session_id',  date = '".$today."' , attendence_type_id = 6 ,
 				 month='".$month."', created_at = '".$attendance_date_time."' ";
 				$result = mysqli_query($con,$sql);

 				array_push($response,array(
 				'msg' => 'Your attendance marked as halfday because you have not submitted your morning attendance'
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}




			else {

				$today_attendance = "select * from  student_attendences  where   student_session_id = '$student_session_id' and created_at >='$morning_from' and  created_at <='$morning_to'";
			 $today_attendance_d = mysqli_query($con,$today_attendance);
        $today_attendance =  mysqli_num_rows( $today_attendance_d);
       if($today_attendance==0){


				array_push($response,array(
 				'msg' => 'Your attendance marked as halfday because you have not submitted your morning attendance'
 				));

				echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	 	   mysqli_close($con);
			}
			else {
      $sql2 = "update  student_attendences set    attendence_type_id = 1,  updated_at = '".$attendance_date_time."' where student_session_id = '$student_session_id' and  date = '".$today."'  ";

      $result = mysqli_query($con,$sql2);

      array_push($response,array(
      'msg' => 'Your attendance marked as present'
      ));

      echo json_encode(array("erp_submit_student_attendance_array"=>$response));
     mysqli_close($con);

			}


   }
 }
	 else {
		 array_push($response,array(
		 'msg' => 'You can only submit morning attendance between (07:50 am to 8:00 am) and Noon attendance between (10:30 am to 11:00 am)'
		 ));

		 echo json_encode(array("erp_submit_student_attendance_array"=>$response));
	   mysqli_close($con);

	 }
    
}






?>
