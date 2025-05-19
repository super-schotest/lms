<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = 'E12313316';
$queryCount = $_REQUEST["query_count"];
//$queryCount = '0';

$sql = "select * from g_query_to_teacher where school_id = '".$school_id."' and teacher = '".$teacher_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
$count = mysqli_num_rows($result);
$total_count = $count-$queryCount;
if($total_count>0){
	array_push($response,
array('total_query_count'=>$total_count));
}
else{
	array_push($response,
array('total_query_count'=>'0'));
}




echo json_encode(array("erp_query_count_array"=>$response));
}
else {


	echo json_encode(array("erp_query_count_array"=>$response));
}


mysqli_close($con);



?>
