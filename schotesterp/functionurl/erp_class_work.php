<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '11';
$content_type = $_REQUEST["content_type"];
//$content_type = '1';

$sql = "select * from class_work where class = '".$class_id."' and section = '".$section_id."' and session = '".$session_id."' and subject = '".$subject_id."'and type = '".$content_type."' order by id desc";

$result = mysqli_query($con,$sql);
$response = array();
if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		$sql_subject = "select * from subjects where id = '".$row['subject']."'";
		$result_suject = mysqli_query($con,$sql_subject);
		$row_subject = mysqli_fetch_array($result_suject);
array_push($response,
array('subject_name'=>$row_subject['name'],
'date'=>date("d-M-Y",strtotime($row['date'])),
'class_work_image_name'=>$row['image']
));
}
echo json_encode(array("class_work_array"=>$response));
}
else {
echo json_encode(array("class_work_array"=>$response));
}
mysqli_close($con);
?>
