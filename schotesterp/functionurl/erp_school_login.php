<?php
require "connection_erp.php";
$school_id = addslashes($_REQUEST["school_id"]);
//$school_id = "F683412133";

$sql = "select * from  sch_settings ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
$folder_name='';


if($school_id=='vbpsc')
{
$folder_name= 'http://softdemo.online/vbpscnew/';
}



	$row = mysqli_fetch_array($result);
array_push($response,
array('msg'=>'login_true',
'school_name'=>$row['name'],
'school_logo'=>$row['image'],
'school_url'=>$folder_name,
'school_session'=>$row['session_id']
));
	
echo json_encode(array("erp_school_detail"=>$response));
}
 
	
else
	{
	
	array_push($response,
array('msg'=>'login_false'

));
	
echo json_encode(array("erp_school_detail"=>$response));
	
}


mysqli_close($con);




?>