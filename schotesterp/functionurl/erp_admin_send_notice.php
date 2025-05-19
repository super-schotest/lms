<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$notice_title = $_REQUEST["notice_title"];
//$notice_title = 'hello';
$notice_content = $_REQUEST["notice_content"];
//$notice_content = 'schoolexperts';
$visible_parent = $_REQUEST["visible_parent"];
//$visible_parent = 'Yes';
$visible_student = $_REQUEST["visible_student"];
//$visible_student = 'No';
$visible_staff = $_REQUEST["visible_staff"];
//$visible_staff = 'Yes';
$created_by = $_REQUEST["created_by"];
//$created_by = 'mobile admin';
$publish_date = $_REQUEST["publish_date"];
//$publish_date = date('Y-m-d');

$created_id = '1';

$date = date('Y-m-d');

$sql = "insert into send_notification set title = '$notice_title',publish_date = '$publish_date',date = '$date',message = '$notice_content',visible_student = '$visible_student',visible_staff = '$visible_staff',visible_parent = '$visible_parent',created_by = '$created_by',created_id = '$created_id'";

$result = mysqli_query($con,$sql);
$id = mysqli_insert_id($con);
$response = array();

if($result)
	{
		
		if($visible_staff == 'Yes'){
			$sql_1 = "insert into notification_roles set send_notification_id = '$id',role_id = '1'";
			mysqli_query($con,$sql_1);
			$sql_2 = "insert into notification_roles set send_notification_id = '$id',role_id = '2'";
			mysqli_query($con,$sql_2);
			$sql_3 = "insert into notification_roles set send_notification_id = '$id',role_id = '3'";
			mysqli_query($con,$sql_3);
			$sql_4 = "insert into notification_roles set send_notification_id = '$id',role_id = '4'";
			mysqli_query($con,$sql_4);
			$sql_5 = "insert into notification_roles set send_notification_id = '$id',role_id = '5'";
			mysqli_query($con,$sql_5);
			$sql_6 = "insert into notification_roles set send_notification_id = '$id',role_id = '6'";
			mysqli_query($con,$sql_6);
			$sql_7 = "insert into notification_roles set send_notification_id = '$id',role_id = '7'";
			mysqli_query($con,$sql_7);
			$sql_8 = "insert into notification_roles set send_notification_id = '$id',role_id = '103'";
			mysqli_query($con,$sql_8);
		
		}
		array_push($response,array(
		'msg' => 'true'
		));

	}
	else{

	 array_push($response,array(
		'msg' => 'false'
		));
	}

echo json_encode(array("erp_admin_notice_array"=>$response));



mysqli_close($con);


?>