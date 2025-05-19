<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$teacherId = $_REQUEST["teacher_id"];
//$teacherId = '1';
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
	
	if(in_array('2',$group_list_array))
	{
		array_push($response,
array('message_id'=>$row['id'],
'message_date'=>$row['created_at'],
'message_title'=>$row['title'],
'message'=>strip_tags(preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['message']))


	));}
		
	}
	

	}
	
	
	$sql = "select * from  messages where send_sms = '1' and  is_individual='1' ";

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
    if( $group_list[$i]->category=="staff")	
	{
		if( $group_list[$i]->user_id==$teacherId)
	{
	/*echo '<pre>';
	
	print_r($group_list);
	echo '</pre>';*/
	array_push($response,
array('message_id'=>$row['id'],
'message_date'=>$row['created_at'],
'message_title'=>$row['title'],
'message'=>strip_tags($row['message'])


	));
	}
	}
	}
	else
	{
	if( $group_list[$i]->user_id==$teacherId)
	{
	/*echo '<pre>';
	
	print_r($group_list);
	echo '</pre>';*/
	array_push($response,
array('message_id'=>$row['id'],
'message_date'=>$row['created_at'],
'message_title'=>$row['title'],
'message'=>strip_tags($row['message'])



	));
	}
	}
	
	
		
	}
	

	}
}


arsort($response);
/*echo "<pre>";
print_r($response);
echo "</pre>";*/

foreach ($response as $key => $response_list) {
	
		array_push($response2,
array(
'message_date'=>$response_list['message_date'],
'message_title'=>$response_list['message_title'],
'message'=>$response_list['message']


	));
	}

//print_r($response);

 echo json_encode(array("erp_message_array"=>$response2));

mysqli_close($con);



?>