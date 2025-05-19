<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$staff_id_and_attendance = $_REQUEST["staff_id_and_attendance"];
//$staff_id_and_attendance = '{0=4-1,1=5-2}';
$staff_type_id = $_REQUEST["staff_type_id"];
//$staff_type_id = '2';
//$session_id = $_REQUEST["school_session"];
//$session_id = '13';

$date = date('Y-m-d');

$month = date('m');


 $staff_id_and_attendance=ltrim($staff_id_and_attendance,"{");
 $staff_id_and_attendance=rtrim($staff_id_and_attendance,"}");
 $student_id_attendance=explode(",",$staff_id_and_attendance);
 
 $student_id;
 $attendance;
 for($i=0;$i<count($student_id_attendance);$i++)
 {
	  $student_id_attendance_q=explode("=",$student_id_attendance[$i]);
	  $student_id_attendance_q=explode("-",$student_id_attendance_q[1]);
	      $student_id = $student_id_attendance_q[0];
		  $attendance = $student_id_attendance_q[1]; 
		  
		  $q_select = "select * from staff_attendance where date = '".$date."' and staff_id = '".$student_id."' and staff_role='".$staff_type_id."'";
		  $result_select = mysqli_query($con,$q_select);
		  //echo mysqli_num_rows( $result_select);die();
		  
		  if(mysqli_num_rows( $result_select)>0)
		  {
			  $row_id=mysqli_fetch_array($result_select);
			$sql = "update staff_attendance set staff_attendance_type_id = '".$attendance."' where date = '".$date."' and staff_id = '".$student_id."' and staff_role='".$staff_type_id."'";
			$result = mysqli_query($con,$sql);  
			  
		  }
		  else{
			$sql = "insert into staff_attendance set date = '".$date."' , staff_id = '".$student_id."' , staff_role='".$staff_type_id."' , month='".$month."', staff_attendance_type_id = '".$attendance."'  ";
			$result = mysqli_query($con,$sql);
			  
		  }
		  
		 
 }


$response = array();


	if($result)
	{
		array_push($response,array(
		'attendance_response' => 'true'
		));
		
	}
	else{
	 
	 array_push($response,array(
		'attendance_response' => 'false'
		));
	}
	echo json_encode(array("erp_staff_attendance_sent_array"=>$response));
	
	

mysqli_close($con);





?>