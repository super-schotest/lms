<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = 'E12313316';
$student_id = $_REQUEST["student_id"];
//$student_id = 'S10113317';
$query_message =  $_REQUEST["student_query"];
//$query_message = 'Hi hhhhh    hhhh   kk';
$query_remarks =  $_REQUEST["teacher_remarks"];
//$query_remarks = 'Remarks reply';
$subject = $_REQUEST["student_subject"];
//$subject = 'English';
$teacher_name = $_REQUEST["teacher_name"];
//$teacher_name = 'Pankaj Kumar';
$query_id = $_REQUEST["query_id"];
//$query_id = '2';
$query_status = $_REQUEST["query_status"];
//$query_status = '1';

$auto_time = time();


$sql = "insert into g_teacher_remarks set school_id = '$school_id',teacher_id = '$teacher_id',student_id = '$student_id',student_query = '$query_message',
        remarks = '$query_remarks',subject = '$subject',teacher_name = '$teacher_name',autotime = '$auto_time'";
		
		$sqlUpdate = "update  g_query_to_teacher set status = '$query_status' where id = '$query_id'";
       
$result = mysqli_query($con,$sql);
$resultUpdate = mysqli_query($con,$sqlUpdate);
$response = array();


	if($result)
	{
		array_push($response,array(
		'remarks_response' => 'true'
		));
		
	}
	else{
	 
	 array_push($response,array(
		'remarks_response' => 'false'
		));
	}
	echo json_encode(array("erp_teacher_remarks_array"=>$response));
	
	

mysqli_close($con);





?>