<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from g_school_calendar where school_id = '".$school_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('calendar_date'=>$row['date'],
'calendar_occasion'=>$row['occassion']

));

	}


echo json_encode(array("erp_calendar_result"=>$response));
}
else {
echo json_encode(array("erp_calendar_result"=>$response));
}


mysqli_close($con);




?>
