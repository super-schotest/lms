<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '11';



$sql = "select * from class_work where teacher_id = '".$teacher_id."' and session = '".$session_id."' and subject = '".$subject_id."' order by id desc";


$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

		$sql_subject = "select * from subjects where id = '".$row['subject']."'";
		$result_suject = mysqli_query($con,$sql_subject);
		$row_subject = mysqli_fetch_array($result_suject);

		$sql_class = "select * from classes where id = '".$row['class']."'";
		$result_class = mysqli_query($con,$sql_class);
		$row_class = mysqli_fetch_array($result_class);

		$sql_section = "select * from sections where id = '".$row['section']."'";
		$result_section = mysqli_query($con,$sql_section);
		$row_section = mysqli_fetch_array($result_section);

array_push($response,
array('class_section'=>$row_class['class'].' ('.$row_section['section'].')',
'date'=>date("d-M-Y",strtotime($row['date'])),
'class_work_image_name'=>$row['image'],
'content_type'=>$row['type']

));

}

echo json_encode(array("class_work_history_array"=>$response));
}
else {
echo json_encode(array("class_work_history_array"=>$response));
}
mysqli_close($con);

?>
