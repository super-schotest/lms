
<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '1';
$day_name = $_REQUEST["day_name"];
//$day_name = 'Monday';


$sql = "select * from teacher_subjects where teacher_id = '".$teacher_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		$sql_2 = "select * from timetables where teacher_subject_id = '".$row['id']."' and day_name = '".$day_name."'";
        $result_2 = mysqli_query($con,$sql_2);
        $row_2 = mysqli_fetch_array($result_2);

		$sql_1 = "select * from class_sections where id = '".$row['class_section_id']."'";
        $result_1 = mysqli_query($con,$sql_1);
        $row_1 = mysqli_fetch_array($result_1);

		$sql_sub = "select * from subjects where id = '".$row['subject_id']."'";
        $result_sub = mysqli_query($con,$sql_sub);
        $row_sub = mysqli_fetch_array($result_sub);

		$sql_class = "select * from classes where id = '".$row_1['class_id']."'";
        $result_class = mysqli_query($con,$sql_class);
        $row_class = mysqli_fetch_array($result_class);

		$sql_section = "select * from sections where id = '".$row_1['section_id']."'";
        $result_section = mysqli_query($con,$sql_section);
        $row_section = mysqli_fetch_array($result_section);

		array_push($response,
array('subject_name'=>$row_sub['name'],
'class_name'=>$row_class['class'],
'section_name'=>$row_section['section'],
'start_time'=>$row_2['start_time'],
'end_time'=>$row_2['end_time'],
'room_no'=>$row_2['room_no']

));

	}


echo json_encode(array("erp_teacher_class_schedule_result"=>$response));
}
 else {

 echo json_encode(array("erp_teacher_class_schedule_result"=>$response));
 }

mysqli_close($con);




?>
