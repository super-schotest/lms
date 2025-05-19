<?php
require "connection_erp.php";
$parentId = $_REQUEST["parent_id"];
//$parentId = addslashes($parentId);
//$parentId = '207';
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';

$sql = "select * from students where parent_id = '".$parentId."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result))
	{

    $detail_sql = "select * from student_session where student_id = '".$row['id']."'";
		$detail_result = mysqli_query($con,$detail_sql );
		$detail_row = mysqli_fetch_array($detail_result);


array_push($response,
array(
'student_id'=>$row['id'],
'student_name'=>$row['firstname'].' '.$row['lastname'],
'student_image'=>$row['image'],
'class_id'=>$detail_row['class_id'],
'section_id'=>$detail_row['section_id'],
'session_id'=>$detail_row['session_id'],
'student_session_id'=>$detail_row['id']

));
	}

echo json_encode(array("erp_get_students_array"=>$response));
}
else {
echo json_encode(array("erp_get_students_array"=>$response));
}

mysqli_close($con);



?>
