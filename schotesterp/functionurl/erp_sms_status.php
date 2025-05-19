<?php
require "connection_erp.php";
$teacherId = $_REQUEST["teacher_id"];
//$teacherId = '4';
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from staff where id = '".$teacherId."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	$row = mysqli_fetch_array($result);
	
array_push($response,
array(
'sms_status'=>$row['send_sms']


));

	}
               
echo json_encode(array("sms_status_array"=>$response));

	
mysqli_close($con);

?>