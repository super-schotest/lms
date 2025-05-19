<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$parent_id = $_REQUEST["parent_id"];
//$parent_id = '1';
$notice_id = $_REQUEST["notice_id"];
//$notice_id = '2';

$sql = "select * from read_notification where notification_id = '".$notice_id."' and parent_id = '".$parent_id."'";

if(mysqli_num_rows(mysqli_query($con,$sql))==0)
{
	$sql = "insert into read_notification set notification_id = '$notice_id',parent_id = '$parent_id'";

$result = mysqli_query($con,$sql);

$response = array();

array_push($response,
array('msg'=>'true'

));

echo json_encode(array("erp_notice_read_array"=>$response));

}
else {
echo json_encode(array("erp_notice_read_array"=>$response));
}



mysqli_close($con);


?>
