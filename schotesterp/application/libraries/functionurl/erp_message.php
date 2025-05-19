<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$student_id = $_REQUEST["student_id"];
//$student_id = '1';
$response = array();
$response2 = array();

$sql = "select * from  messages where send_sms = '1' and is_group = '1'";

$result = mysqli_query($con,$sql);


if(mysqli_num_rows($result)>0)
{
	
	while($row = mysqli_fetch_array($result)){
		
		$group_list=$row['group_list'];
		$group_list=ltrim($group_list,'[');
	$group_list=rtrim($group_list,']');
	 $group_list = str_replace('"','',$group_list);
	
	
	$group_list_array=explode(",",$group_list);
	
	if(in_array('parent',$group_list_array) or in_array('student',$group_list_array))
	{
		array_push($response,
array('message_id'=>$row['id'],
'message_title'=>$row['title'],
'message'=>strip_tags(preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['message'])),
'message_date'=>$row['created_at']


	));}
		
	}
	

	}
	
	
	$sql = "select * from  messages where send_sms = '1' and  (is_class = '1' or is_individual='1')  ";

    $result = mysqli_query($con,$sql);


if(mysqli_num_rows($result)>0)
{
	
	while($row = mysqli_fetch_array($result)){
		
		$group_list=$row['user_list'];
		
		$group_list=json_decode($group_list);
	//$group_list=rtrim($group_list,']');
	// $group_list = str_replace('"','',$group_list);
	
	
	for($i=0;$i<sizeof($group_list);$i++)
	{
	if(array_key_exists("category",$group_list[$i])	)
	{
    if( $group_list[$i]->category=="student")	
	{
		if( $group_list[$i]->user_id==$student_id)
	{
	/*echo '<pre>';
	
	print_r($group_list);
	echo '</pre>';*/
	array_push($response,
array('message_id'=>$row['id'],
'message_title'=>$row['title'],
'message'=>strip_tags(preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['message'])),
'message_date'=>$row['created_at']


	));
	}
	}
	
	
	
	
	}
	else
	{
	if( $group_list[$i]->user_id==$student_id)
	{
	/*echo '<pre>';
	
	print_r($group_list);
	echo '</pre>';*/
	array_push($response,
array('message_id'=>$row['id'],
'message_title'=>$row['title'],
'message'=>strip_tags(preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['message'])),
'message_date'=>$row['created_at']


	));
	}
	}
	
	
		
	}
	

	}
}
arsort($response);
foreach ($response as $key => $response_list) {
	
		array_push($response2,
array(
'message_date'=>$response_list['message_date'],
'message_title'=>$response_list['message_title'],
'message'=>$response_list['message']


	));
	}

 echo json_encode(array("erp_message_array"=>$response2));

mysqli_close($con);



?>