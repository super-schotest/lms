<?php

require "connection_erp.php";



//$school_id = $_REQUEST["school_id"];
$school_id = 'vbpsc';


$sqlf = "select * from messages order by id desc";

$result = mysqli_query($con,$sqlf);


$response = array();


if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
	  //echo $row['message'];
	array_push($response,
array('sms_log_date'=>date("d-m-Y",strtotime($row['created_at'])),
'sms_log_title'=>strip_tags($row['title']),
'sms_log_msg'=>strip_tags(preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['message']))

));

	}

echo json_encode(array("erp_admin_sms_log_array"=>$response));
}
else {
	echo json_encode(array("erp_admin_sms_log_array"=>$response));
}
mysqli_close($con);




?>
