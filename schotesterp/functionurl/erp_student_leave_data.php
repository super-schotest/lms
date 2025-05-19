<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_id"];
//$student_id = 'S10113317';


$sql = "select * from g_vacation where school_id = '".$school_id."' and user_id = '".$student_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('leave_from'=>$row['from_date'],
'leave_to'=>$row['to_date'],
'leave_reason'=>$row['description'],
'leave_date'=>$row['mail_date'],
'leave_status'=>$row['vstatus']

));

	}


echo json_encode(array("erp_leave_array"=>$response));
}
else {
echo json_encode(array("erp_leave_array"=>$response));
}

mysqli_close($con);




?>
