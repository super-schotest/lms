<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$leave_status = $_REQUEST["leave_status"];
//$leave_status = 'approve';

$sql = "SELECT a.*,b.name as role_name,c.name , c.surname , e.type from staff_leave_request a , roles b, staff c ,staff_roles d ,leave_types e where a.staff_id = d.staff_id and d.role_id = b.id and c.id = a.staff_id and a.status = '".$leave_status."' and a.leave_type_id = e.id order by a.id desc ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){




array_push($response,
array('leave_staff_name'=>$row['name'].' '.$row['surname'].' ('.$row['role_name'].')',
'leave_type_name'=>$row['type'],
'leave_from'=>$row['leave_from'],
'leave_to'=>$row['leave_to'],
'leave_reason'=>$row['employee_remark'],
'leave_status'=>$row['status'],
'leave_date'=>$row['date'],
'leave_days'=>$row['leave_days'],
'leave_id'=>$row['id']

));
}

echo json_encode(array("admin_leave_app_array"=>$response));
}
else {
	echo json_encode(array("admin_leave_app_array"=>$response));
}


mysqli_close($con);



?>
