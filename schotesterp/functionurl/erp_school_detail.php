<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "connection_school_data.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'SCH0001';

$sql = "select * from  school where school_id= '".$school_id."' ";

$result = mysqli_query($con,$sql);
$response = array();
//
if(mysqli_num_rows($result)>0)
{
		$row = mysqli_fetch_array($result);

array_push($response,
array('msg'=>'login_true',
'school_name'=>$row['school_name'],
'school_id'=>$row['school_id'],
'school_logo'=>$row['school_logo'],
'address'=>$row['address'],
'school_url'=>$row['school_url'],
'school_session'=>$row['school_session'],

));
echo json_encode(array("erp_school_detail"=>$response));
}
else
	{

	array_push($response,
array('msg'=>'Incorrect School ID or school does not exist'

));
echo json_encode(array("erp_school_detail"=>$response));
}

mysqli_close($con);



?>
