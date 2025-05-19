<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$classId = $_REQUEST["class_id"];
//$classId = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$student_id = $_REQUEST["student_id"];
//$student_id = '1';
$school_session = $_REQUEST["school_session"];
//$school_session = '11';
$month = $_REQUEST["month"];
//$month = '03';
//$year = $_REQUEST["year"];
//$year = '2016';

$sql_session = "select * from  student_session where class_id = '".$classId."' and section_id = '".$section_id."' and student_id = '".$student_id."' and session_id = '".$school_session."'";
$result_session = mysqli_query($con,$sql_session);
$session_row = mysqli_fetch_array($result_session);


$present_q="select * from  student_attendences where student_session_id = '".$session_row['id']."' and month = '".$month."' and (attendence_type_id ='1' or attendence_type_id ='2' or attendence_type_id ='3')";
$present_result = mysqli_query($con,$present_q);
 $total_present= mysqli_num_rows($present_result);


$absent_q="select * from  student_attendences where student_session_id = '".$session_row['id']."' and month = '".$month."' and attendence_type_id ='4'";
$absent_result = mysqli_query($con,$absent_q);
 $total_absent= mysqli_num_rows($absent_result);

$leave_q="select * from  student_attendences where student_session_id = '".$session_row['id']."' and month = '".$month."' and attendence_type_id ='6'";
$leave_result = mysqli_query($con,$leave_q);
 $total_leave= mysqli_num_rows($leave_result);

 $holiday_q="select * from  student_attendences where student_session_id = '".$session_row['id']."' and month = '".$month."' and attendence_type_id ='5'";
$holiday_result = mysqli_query($con,$holiday_q);
 $total_holiday= mysqli_num_rows($holiday_result);

$chart = array();

array_push($chart,
array('absent'=>$total_absent,
'present'=>$total_present,
'leave'=>$total_leave,
'holiday'=>$total_holiday
));


$sql = "select * from student_attendences where student_session_id = '".$session_row['id']."' and month = '".$month."' order by date desc";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){


         $sql_type = "select * from  attendence_type where id = '".$row['attendence_type_id']."'";

         $result_type = mysqli_query($con,$sql_type);
         $row_type = mysqli_fetch_array($result_type);


		array_push($response,
array('attendance_date'=>date('d-M-Y',strtotime($row['date'])),
'attendance_status'=>$row_type['type']

));

	}


echo json_encode(
array("erp_attendance_result"=>$response,"erp_attendance_chart"=>$chart)

);
}
else {
  echo json_encode(
  array("erp_attendance_result"=>$response,"erp_attendance_chart"=>$chart)

  );
}

mysqli_close($con);




?>
