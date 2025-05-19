<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '1';
$notice_id = $_REQUEST["notice_id"];
//$notice_id = '2';

$sql = "select * from read_notification where notification_id = '".$notice_id."' and staff_id = '".$teacher_id."' ";

if(mysqli_num_rows(mysqli_query($con,$sql))==0)
{

$sql = "insert into read_notification set notification_id = '$notice_id',staff_id = '$teacher_id'";

$result = mysqli_query($con,$sql);

$response = array();

array_push($response,
array('msg'=>'true'

));

echo json_encode(array("erp_teacher_notice_read_array"=>$response));

}
else {
	echo json_encode(array("erp_teacher_notice_read_array"=>$response));
}

mysqli_close($con);


?>
