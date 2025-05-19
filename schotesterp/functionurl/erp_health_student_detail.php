<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$session_id = $_REQUEST["school_session"];
//$session_id = '1';


$sql = "select a.*, b.firstname , b.lastname,b.roll_no  from student_session a, students b where a.student_id=b.id and a.class_id = '".$class_id."' and a.section_id = '".$section_id."' and a.session_id = '".$session_id."' order by ABS(b.roll_no)";

$result = mysqli_query($con,$sql);
$response = array();


if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		//$sql_student = "select * from students where id = '".$row['student_id']."'";
       // $result_student = mysqli_query($con,$sql_student);
		//$row_student = mysqli_fetch_array($result_student);



		array_push($response,
array('student_roll'=>$row['roll_no'],
'student_name'=>$row['firstname'].' '.$row['lastname'],
'student_photo'=>$row['image'],
'father_name'=>$row['father_name'],
'student_id'=>$row['id']

));

	}

echo json_encode(array("erp_health_student_detail_array"=>$response));
}
else {
echo json_encode(array("erp_health_student_detail_array"=>$response));
}

mysqli_close($con);




?>
