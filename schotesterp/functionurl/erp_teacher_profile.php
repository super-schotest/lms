<?php
require "connection_erp.php";
$teacherId = $_REQUEST["teacher_id"];
//$teacherId = '1';
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$sql = "select * from staff where id = '".$teacherId."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

$row = mysqli_fetch_array($result);


array_push($response,
array('teacher_name'=>$row['name'].' '.$row['surname'],
'teacher_photo'=>$row['image'],
'teacher_mobile'=>$row['contact_no'],
'teacher_email'=>$row['email'],
'teacher_designation'=>$row['designation'],
'teacher_dob'=>$row['dob'],
'teacher_address'=>$row['local_address']
));

echo json_encode(array("erp_teacher_profile_array"=>$response));
}
else {
	echo json_encode(array("erp_teacher_profile_array"=>$response));
}

mysqli_close($con);
?>
