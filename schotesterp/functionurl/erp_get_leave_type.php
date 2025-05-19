<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '4';

$sql = "select * from  leave_types ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		$sql_leave = "select * from  staff_leave_details where staff_id = '".$teacher_id."' and leave_type_id = '".$row['id']."'";
        $result_leave = mysqli_query($con,$sql_leave);
        $row_leave = mysqli_fetch_array($result_leave);

		$sql_leave_reg = "select sum(leave_days) as total_days from  staff_leave_request where staff_id = '".$teacher_id."' and leave_type_id = '".$row['id']."'and status = 'approve'";
        $result_leave_req = mysqli_query($con,$sql_leave_reg);
        $row_leave_req = mysqli_fetch_array($result_leave_req);



array_push($response,
array('leave_type_name'=>$row['type'].'('.($row_leave['alloted_leave']-$row_leave_req['total_days']).')',
'leave_type_id'=>$row['id']

));
}

echo json_encode(array("leave_type_array"=>$response));
}
else {
echo json_encode(array("leave_type_array"=>$response));
}

mysqli_close($con);



?>
