<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$driver_id = $_REQUEST["driver_id"];
$driver_id = '6';

 $sql = "select * from send_notification where visible_staff = 'Yes'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

		$sql_role = "select * from notification_roles where send_notification_id ='".$row['id']."' and role_id = 103";
        $result_role = mysqli_query($con,$sql_role);


		if(mysqli_num_rows($result_role)>0)
         {

		$sql_notice = "select * from read_notification where notification_id='".$row['id']."' and staff_id = '".$driver_id."'";
        $result_notice = mysqli_num_rows(mysqli_query($con,$sql_notice));
		if($result_notice>0)
		{
		array_push($response,
array('notice_title'=>$row['title'],
'notice_content'=>$row['message'],
'notice_date'=>$row['publish_date'],
'notice_id'=>$row['id'],
'read_status'=>'1'

));
		}
		else
		{

		array_push($response,
array('notice_title'=>$row['title'],
'notice_content'=>$row['message'],
'notice_date'=>$row['publish_date'],
'notice_id'=>$row['id'],
'read_status'=>'0'

));
		}

		 }

	}
$temp_array=array();
$temp_array=array("erp_driver_notice_array"=>$response);

echo json_encode($temp_array);



}
else {
  $temp_array=array();
  $temp_array=array("erp_driver_notice_array"=>$response);

  echo json_encode($temp_array);
}
mysqli_close($con);


?>
