<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$teacherId = $_REQUEST["teacher_id"];
//$teacherId = '1';
$teacher_message_id = $_REQUEST["teacher_message_id"];
//$teacher_message_id = '1146';
$notification_count=0;


$response = array();
$response2 = array();

$notification_id_array = array($teacher_message_id);

$sql = "select * from  messages where send_sms = '1' and is_group = '1' and id > $teacher_message_id";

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
		$notification_count=$notification_count+1;
		$notification_id_array[]=$row['id'];

 }

	}


	}


	$sql = "select * from  messages where send_sms = '1' and id > $teacher_message_id and  is_individual='1' ";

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
	$notification_count=$notification_count+1;
	$notification_id_array[]=$row['id'];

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
	$notification_count=$notification_count+1;
	$notification_id_array[]=$row['id'];
	}
	}
	}
	}
  }


		array_push($response,array(
		'teacher_message_count'=>$notification_count,
		'teacher_message_id'=>max($notification_id_array)

		));


	echo json_encode(array('teacher_notification_count_array'=>$response));

	mysqli_close($con);



?>
