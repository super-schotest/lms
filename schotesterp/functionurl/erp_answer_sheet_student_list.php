<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$session_id = $_REQUEST["session_id"];
//$session_id = '15';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '2';
$exam_id = $_REQUEST["exam_id"];
//$exam_id = '2';


$sql = "select a.*,b.exam from answer_sheet a,exam_answer_sheet b where a.session = '".$session_id."' and a.class = '".$class_id."' and a.section = '".$section_id."' and a.subject_id = '".$subject_id."' and a.exam_id = '".$exam_id."' and a.exam_id = b.id ";
$result = mysqli_query($con,$sql);


$response = array();


if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){


array_push($response,
array('image_id'=>$row['id'],
'name'=>$row['student_name'],
'father'=>$row['father_name'],
'exam'=>$row['exam'],
'date'=>date("d-m-Y h:i a",strtotime($row['date_time']))
));
}

echo json_encode(array("answer_sheet_student_array"=>$response));

}
else {
echo json_encode(array("answer_sheet_student_array"=>$response));
}
mysqli_close($con);

?>
