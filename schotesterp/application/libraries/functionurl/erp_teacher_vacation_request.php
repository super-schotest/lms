<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = 'E12313316';
$request_from = $_REQUEST["request_from"];
//$request_from = '3-11-2017';
$request_to = $_REQUEST["request_to"];
//$request_to = '12-11-2017';
$request_message =  $_REQUEST["request_message"];
//$request_message = 'Hi hhhhh    hhhh   kk';
$request_name = $_REQUEST["request_name"];
//$request_name = 'teacher';


$sql = "insert into g_vacation set school_id = '$school_id',user_id = '$teacher_id',from_date = '$request_from',to_date = '$request_to',
	description = '$request_message',user_type = '$request_name'";
$result = mysqli_query($con,$sql);
$response = array();


	if($result)
	{
		array_push($response,array(
		'request_response' => 'true'
		));
		
	}
	else{
	 
	 array_push($response,array(
		'request_response' => 'false'
		));
	}
	echo json_encode(array("erp_vacation_request_array"=>$response));
	
	

mysqli_close($con);





?>