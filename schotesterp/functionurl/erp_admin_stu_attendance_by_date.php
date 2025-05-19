<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$classId = $_REQUEST["class_id"];
//$classId = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$school_session = $_REQUEST["school_session"];
//$school_session = '11';
$att_date = $_REQUEST["att_date"];
//$att_date = '2018-01-27';


$sql_session = "select * from  student_session where class_id = '".$classId."' and section_id = '".$section_id."'
        and session_id = '".$school_session."'";

$result_session = mysqli_query($con,$sql_session);
$response = array();



if(mysqli_num_rows($result_session)>0)
{
	while($row_session = mysqli_fetch_array($result_session)){

	$sql = "select * from student_attendences where student_session_id = '".$row_session['id']."' and date = '".$att_date."' ";
    $result = mysqli_query($con,$sql);
    $row = mysqli_fetch_array($result);

         $sql_type = "select * from  attendence_type where id = '".$row['attendence_type_id']."'";
         $result_type = mysqli_query($con,$sql_type);
         $row_type = mysqli_fetch_array($result_type);

		 $sql_stu = "select * from  students where id = '".$row_session['student_id']."'";
         $result_stu = mysqli_query($con,$sql_stu);
         $row_stu = mysqli_fetch_array($result_stu);

		array_push($response,
array('student_name'=>$row_stu['roll_no'].'-'.$row_stu['firstname'].' '.$row_stu['lastname'],
'attendance_status'=>$row_type['type']

));

	}


echo json_encode(
array("erp_admin_attendance_by_date"=>$response)

);
}
else {
  echo json_encode(
  array("erp_admin_attendance_by_date"=>$response)

  );
}

mysqli_close($con);




?>
