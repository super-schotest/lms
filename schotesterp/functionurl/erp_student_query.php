<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_id"];
//$student_id = 'S10113317';


$sql = "select * from g_teacher_remarks where school_id = '".$school_id."' and student_id = '".$student_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
                $query_date = date('d M Y',$row['autotime']);

		array_push($response,
array('teacher_name'=>$row['teacher_name'],
'query_subject'=>$row['subject'],
'query_message'=>$row['student_query'],
'query_remarks'=>$row['remarks'],
'query_date'=>$query_date

));

	}


echo json_encode(array("erp_query_array"=>$response));
}
 else {
 	echo json_encode(array("erp_query_array"=>$response));
 }

mysqli_close($con);




?>
