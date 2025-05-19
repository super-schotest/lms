<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';
$exam_id = $_REQUEST["exam_id"];
//$exam_id = '1';



 $sql = "SELECT exam_schedules.*,subjects.name,subjects.type FROM exam_schedules,teacher_subjects,exams,class_sections,
 subjects WHERE exam_schedules.teacher_subject_id = teacher_subjects.id and exam_schedules.exam_id =exams.id and
 class_sections.id =teacher_subjects.class_section_id and teacher_subjects.subject_id=subjects.id and
 class_sections.class_id =" . $class_id . " and class_sections.section_id=" . $section_id . " and
 exam_id =" . $exam_id . " and exam_schedules.session_id=" . $session_id." order by exam_schedules.date_of_exam";

$result = mysqli_query($con,$sql);
$response = array();


if(mysqli_num_rows($result)>0)
{
while($row = mysqli_fetch_array($result)){
array_push($response,
array('exam_subject'=>$row['name'],
'exam_date'=>$row['date_of_exam'],
'exam_start_time'=>$row['start_to'],
'exam_end_time'=>$row['end_from'],
'exam_room'=>$row['room_no'],
'exam_full_marks'=>$row['full_marks'],
'exam_pass_marks'=>$row['passing_marks']


));

}

echo json_encode(
array("erp_exam_schedule_detail"=>$response)
);
}
else {
  echo json_encode(
  array("erp_exam_schedule_detail"=>$response)
  );
}
mysqli_close($con);




?>
