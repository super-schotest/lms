<?php


require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$student_id = $_REQUEST["student_id"];
//$student_id = '250';
$messageCount = $_REQUEST["message_count"];
//$messageCount = '5';
$response = array();

$response_count = array();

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
array('message_title'=>$row['title'],
'message'=>strip_tags($row['message']),
'message_date'=>$row['created_at']


	));}
		
	}
	

	}
	
	
	$sql = "select * from  messages where send_sms = '1' and  (is_class = '1' or is_individual='1')  ";

    $result = mysqli_query($con,$sql);


if(mysqli_num_rows($result)>0)
{
	
	while($row = mysqli_fetch_array($result)){
	    
	    $group_list=array();
		
		$group_list2=$row['user_list'];
		
		$group_list=json_decode($group_list2);
		//echo (sizeof($group_list));
		//print_r( $group_list); die();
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
array('message_title'=>$row['title'],
'message'=>strip_tags($row['message']),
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
array('message_title'=>$row['title'],
'message'=>strip_tags($row['message']),
'message_date'=>$row['created_at']


	));
	}
	}
	
	
		
	}
	

	}
}
$count = sizeof($response);

$total_count = $count-$messageCount;
if($total_count>0){
	array_push($response_count,
array('total_message_count'=>$total_count));
}
else{
	array_push($response_count,
array('total_message_count'=>'0'));
}
	
	

	
echo json_encode(array("erp_message_count_array"=>$response_count));



mysqli_close($con);



?>