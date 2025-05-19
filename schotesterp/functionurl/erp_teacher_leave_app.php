<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '4';

$sql = "select * from staff_leave_request where staff_id = '".$teacher_id."' order by id desc ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		$sql_leave = "select * from  leave_types where id = '".$row['leave_type_id']."'";
        $result_leave = mysqli_query($con,$sql_leave);
        $row_leave = mysqli_fetch_array($result_leave);

array_push($response,
array('leave_type_name'=>$row_leave['type'],
'leave_from'=>$row['leave_from'],
'leave_to'=>$row['leave_to'],
'admin_remarks'=>$row['admin_remark'],
'leave_status'=>$row['status'],
'leave_date'=>$row['date'],
'leave_days'=>$row['leave_days']

));
}

echo json_encode(array("teacher_leave_app_array"=>$response));
}
else {
	echo json_encode(array("teacher_leave_app_array"=>$response));
}

mysqli_close($con);



?>
