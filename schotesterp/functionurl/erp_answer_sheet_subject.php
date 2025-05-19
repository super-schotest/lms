<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '35';
$section_id = $_REQUEST["section_id"];
//$section_id = '2';
$session_id = $_REQUEST["session_id"];
//$session_id = '14';


$sql = "select * from class_sections where class_id = '".$class_id."' and section_id = '".$section_id."' ";
$result = mysqli_query($con,$sql);
$row = mysqli_fetch_array($result);


$sql_2 = "select a.id as subject_id,a.name as subject from subjects a,teacher_subjects b where b.class_section_id = '".$row['id']."' and b.session_id = '".$session_id."' and a.id = b.subject_id";
$result_2 = mysqli_query($con,$sql_2);

$response = array();


if(mysqli_num_rows($result_2)>0)
{
	while($row_2 = mysqli_fetch_array($result_2)){

array_push($response,
array('subject_name'=>$row_2['subject'],
'subject_id'=>$row_2['subject_id'],));
}

echo json_encode(array("subject_array"=>$response));

}
else {
echo json_encode(array("subject_array"=>$response));
}
mysqli_close($con);

?>
