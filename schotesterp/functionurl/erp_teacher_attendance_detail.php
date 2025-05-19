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
$date = $_REQUEST["teacher_attendance_date"];
//$date = '2018-02-03';


$sql = "select a.*, b.firstname , b.lastname,b.roll_no  from student_session a, students b where a.student_id=b.id and a.class_id = '".$class_id."' and a.section_id = '".$section_id."' and a.session_id = '".$session_id."' order by ABS(b.roll_no)";

$result = mysqli_query($con,$sql);
$response = array();


if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		//$sql_student = "select * from students where id = '".$row['student_id']."'";
       // $result_student = mysqli_query($con,$sql_student);
		//$row_student = mysqli_fetch_array($result_student);


	    $attendence_status=1;

		  $q_select = "select * from student_attendences where date = '".$date."' and student_session_id = '".$row['id']."'";
		  $result_select = mysqli_query($con,$q_select);
		  if(mysqli_num_rows($result_select)>0)
		  {
			  $row_select = mysqli_fetch_array($result_select);
			 $attendence_status= $row_select['attendence_type_id'];
		  }




		array_push($response,
array('student_roll'=>$row['roll_no'],
'student_name'=>$row['firstname'].' '.$row['lastname'],
'student_id'=>$row['id'],
'attendance_status'=>$attendence_status

));

	}


echo json_encode(array("erp_teacher_attendance_detail_array"=>$response));
}
else {
echo json_encode(array("erp_teacher_attendance_detail_array"=>$response));
}


mysqli_close($con);




?>
