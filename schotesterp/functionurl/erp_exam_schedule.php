<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$class_id = $_REQUEST["class_id"];
//$class_id = '2';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';



$sql = "SELECT * FROM exams INNER JOIN (SELECT exam_schedules.*,teacher_subjects.class_id,
 teacher_subjects.class_name ,teacher_subjects.section_id,
 teacher_subjects.section_name FROM `exam_schedules` INNER JOIN (SELECT teacher_subjects.*
 ,classes.id as `class_id`,classes.class as `class_name` ,sections.id as `section_id`
 ,sections.section as `section_name` FROM `class_sections`
        INNER JOIN teacher_subjects on teacher_subjects.class_section_id=class_sections.id
        INNER JOIN classes on classes.id=class_sections.class_id
        INNER JOIN sections on sections.id=class_sections.section_id
        WHERE class_sections.class_id =" . $class_id . " and class_sections.section_id=" . $section_id . "
   and teacher_subjects.session_id=" . $session_id . ") as teacher_subjects
   on teacher_subjects.id=teacher_subject_id group by exam_schedules.exam_id) as exam_schedules
   on exams.id=exam_schedules.exam_id  where exams.is_active='yes'";

$result = mysqli_query($con,$sql);
$response = array();
$chart = array();

if(mysqli_num_rows($result)>0)
{
while($row = mysqli_fetch_array($result)){
array_push($response,
array('exam_name'=>$row['name'],
'exam_id'=>$row['exam_id']


));

}

echo json_encode(
array("erp_exam_schedule"=>$response)
);
}
else {
  echo json_encode(
  array("erp_exam_schedule"=>$response)
  );
}
mysqli_close($con);




?>
