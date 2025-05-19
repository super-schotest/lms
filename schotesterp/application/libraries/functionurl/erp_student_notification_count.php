<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$student_id = $_REQUEST["student_id"];
//$student_id = '738';
$student_message_id = $_REQUEST["student_message_id"];
//$student_message_id = '1180';
$notification_count=0;

$response = array();
$response2 = array();

$notification_id_array = array($student_message_id);


$sql = "select * from  messages where send_sms = '1' and is_group = '1' and id > $student_message_id";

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
			$notification_count=$notification_count+1;
			$notification_id_array[]=$row['id'];
 }
 }
 }


	 $sql = "select * from  messages where send_sms = '1' and id > $student_message_id and  (is_class = '1' or is_individual='1')  ";

    $result = mysqli_query($con,$sql);


if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

		$group_list=$row['user_list'];

		$group_list=json_decode($group_list);


	for($i=0;$i<sizeof($group_list);$i++)
	{
	if(array_key_exists("category",$group_list[$i])	)
	{
    if( $group_list[$i]->category=="student")
	{
		if( $group_list[$i]->user_id==$student_id)
	{

	$notification_count=$notification_count+1;
	$notification_id_array[]=$row['id'];


	}
	}

	}
	else
	{
	if( $group_list[$i]->user_id==$student_id)
	{
	$notification_count=$notification_count+1;
	$notification_id_array[]=$row['id'];

	}
	}
	}
	}
  }

	array_push($response,array(
 	'student_message_count'=>$notification_count,
 	'student_message_id'=>max($notification_id_array)
 	));

 echo json_encode(array('student_notification_count_array'=>$response));


mysqli_close($con);



?>
