<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = 'E12313316';

$sql = "select * from g_query_to_teacher where school_id = '".$school_id."' and teacher = '".$teacher_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		//echo $row['autotime'];die();
		$subject_sql = "select * from g_subject_master where school_id = '".$school_id."' and id = '".$row['subject']."'";
		$subject_result = mysqli_query($con,$subject_sql);
		$sub_row = mysqli_fetch_array($subject_result);

		$student_sql = "select * from g_student_master where school_id = '".$school_id."' and student_id = '".$row['student_id']."'";
		$student_result = mysqli_query($con,$student_sql);
		$student_row = mysqli_fetch_array($student_result);

		$class_sql = "select * from g_class_master where school_id = '".$school_id."' and id = '".$student_row['class']."'";
		$class_result = mysqli_query($con,$class_sql);
		$class_row = mysqli_fetch_array($class_result);

		$section_sql = "select * from g_section_master where school_id = '".$school_id."' and id = '".$student_row['section']."'";
		$section_result = mysqli_query($con,$section_sql);
		$section_row = mysqli_fetch_array($section_result);

		$date = date("d-M-Y" ,$row['autotime']);
		array_push($response,
array('student_roll'=>$student_row['roll_no'],
'student_name'=>$student_row['full_name'],
'student_class_section'=>$class_row['class_detail'].'-'.$section_row['section'],
'student_subject'=>$sub_row['subject'],
'student_query'=>$row['message'],
'student_query_date'=>$date,
'student_query_status'=>$row['status'],
'student_query_id'=>$row['id'],
'student_id'=>$row['student_id']

));

	}


echo json_encode(array("erp_teacher_query_array"=>$response));
}
else {

echo json_encode(array("erp_teacher_query_array"=>$response));
}


mysqli_close($con);




?>
