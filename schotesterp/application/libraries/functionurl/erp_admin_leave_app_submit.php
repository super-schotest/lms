<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$leave_id = $_REQUEST["leave_id"];
//$leave_id = '1';
$leave_status = $_REQUEST["leave_status"];
//$leave_status = 'pending';
$leave_note = $_REQUEST["leave_note"];
//$leave_note = 'dggg hgf hh';



$sql = "update staff_leave_request set status = '$leave_status',admin_remark = '$leave_note' where id = '".$leave_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if($result)
	{
		array_push($response,array(
		'msg' => 'true'
		));

	}
	else{

	 array_push($response,array(
		'msg' => 'false'
		));
	}

echo json_encode(array("admin_leave_app_submit_array"=>$response));



mysqli_close($con);


?>