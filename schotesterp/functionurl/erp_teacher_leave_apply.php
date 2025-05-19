<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '4';
$leave_type_id = $_REQUEST["leave_type_id"];
//$leave_type_id = '1';
$leave_from = $_REQUEST["leave_from"];
//$leave_from = '2018-08-12';
$leave_to = $_REQUEST["leave_to"];
//$leave_to = '2018-08-16';
$leave_reason = $_REQUEST["leave_reason"];
//$leave_reason = 'NA';
$leave_status = $_REQUEST["leave_status"];
//$leave_status = 'pending';
$leave_date = $_REQUEST["leave_date"];
//$leave_date = '2018-08-10';
$applied_by = $_REQUEST["applied_by"];
//$applied_by = 'Ravi Kant';

$leave_days = 0;
if(!empty($leave_to) and !empty($leave_from)){
 $leave_days = ((strtotime($leave_to)-strtotime($leave_from))/86400)+1;
}

$sql = "insert into staff_leave_request set staff_id = '$teacher_id',leave_type_id = '$leave_type_id',leave_from = '$leave_from',leave_to = '$leave_to',leave_days = '$leave_days',employee_remark = '$leave_reason',admin_remark = '',document_file='',status = '$leave_status',applied_by = '$applied_by',date = '$leave_date'";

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

echo json_encode(array("teacher_leave_apply_array"=>$response));



mysqli_close($con);


?>
