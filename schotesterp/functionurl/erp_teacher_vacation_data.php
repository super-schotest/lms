<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = 'E12313316';


$sql = "select * from g_vacation where school_id = '".$school_id."' and user_id = '".$teacher_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('vacation_from'=>$row['from_date'],
'vacation_to'=>$row['to_date'],
'vacation_reason'=>$row['description'],
'vacation_date'=>$row['mail_date'],
'vacation_status'=>$row['vstatus']

));

	}


echo json_encode(array("erp_vacation_array"=>$response));
}
else {
	echo json_encode(array("erp_vacation_array"=>$response));
}
mysqli_close($con);




?>
