<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_id"];
//$student_id = 'S10113317';
$queryCount = $_REQUEST["query_count"];
//$queryCount = '0';

$sql = "select * from g_teacher_remarks where school_id = '".$school_id."' and student_id = '".$student_id."'";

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
