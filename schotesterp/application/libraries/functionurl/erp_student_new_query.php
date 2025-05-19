<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_id"];
//$student_id = 'S10113317';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '2';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = 'E12313316';
$query_message =  $_REQUEST["query_message"];
//$query_message = 'Hi hhhhh    hhhh   kk';
//$ip_address = $_REQUEST["request_name"];
$ip_address = '100.212.20.255';
$auto_time = time();


$sql = "insert into g_query_to_teacher set school_id = '$school_id',student_id = '$student_id',subject = '$subject_id',teacher = '$teacher_id',
	message = '$query_message',ip_address = '$ip_address',autotime = '$auto_time'";
$result = mysqli_query($con,$sql);
$response = array();


	if($result)
	{
		array_push($response,array(
		'query_response' => 'true'
		));
		
	}
	else{
	 
	 array_push($response,array(
		'query_response' => 'false'
		));
	}
	echo json_encode(array("query_sent_array"=>$response));
	
	

mysqli_close($con);





?>