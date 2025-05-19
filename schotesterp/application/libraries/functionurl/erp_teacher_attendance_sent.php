<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id_and_attendance = $_REQUEST["student_id_and_attendance"];
//$student_id_and_attendance = '{0=1-4,1=2-3}';
//$date = $_REQUEST["teacher_attendance_date"];
$date = date('Y-m-d');
//$date = date("Y-m-d H:i:s", strtotime('+19800 seconds',strtotime($date)));die();

$month = date('m');


 $student_id_and_attendance=ltrim($student_id_and_attendance,"{");
 $student_id_and_attendance=rtrim($student_id_and_attendance,"}");
 $student_id_attendance=explode(",",$student_id_and_attendance);
 
 $student_id;
 $attendance;
 for($i=0;$i<count($student_id_attendance);$i++)
 {
	  $student_id_attendance_q=explode("=",$student_id_attendance[$i]);
	  $student_id_attendance_q=explode("-",$student_id_attendance_q[1]);
	      $student_id = $student_id_attendance_q[0];
		  $attendance = $student_id_attendance_q[1]; 
		  
		  $q_select = "select * from student_attendences where date = '$date' and student_session_id = '$student_id'";
		  $result_select = mysqli_query($con,$q_select);
		  //echo mysqli_num_rows( $result_select);die();
		  
		  if(mysqli_num_rows( $result_select)>0)
		  {
			  $row_id=mysqli_fetch_array($result_select);
			$sql = "update student_attendences set attendence_type_id = '$attendance' where id='".$row_id['id']."'";
			$result = mysqli_query($con,$sql);  
			  
		  }
		  else{
			$sql = "insert into student_attendences set date = '$date',attendence_type_id = '$attendance',student_session_id = '$student_id',
			month = '$month' ";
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
	echo json_encode(array("erp_teacher_attendance_sent_array"=>$response));
	
	

mysqli_close($con);





?>