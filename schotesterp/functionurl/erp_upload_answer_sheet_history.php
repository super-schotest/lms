<?php
//require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_Id"];
//$student_id = 'F683412133';
$session_id = $_REQUEST["session_id"];
//$session_id = '15';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';

$response = array();
echo json_encode(array("upload_answer_sheet_history_array"=>$response));

$sql = "select a.*,b.exam,c.name from answer_sheet a,exam_answer_sheet b,subjects c where a.student_id = '".$student_id."' and a.session = '".$session_id."' and a.class = '".$class_id."'  and a.subject_id = c.id and a.exam_id = b.id ORDER BY a.id DESC ";
$result = mysqli_query($con,$sql);





if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

    $sql2 = "select * from answer_sheats_upload where answer_id = '".$row['id']."'";
    $result2 = mysqli_query($con,$sql2);

    $images = mysqli_num_rows($result2);


array_push($response,
array('image_id'=>$row['id'],
'exam'=>$row['exam'],
'subject'=>$row['name'],
'images'=>$images,
'date'=>date("d-m-Y h:i a",strtotime($row['date_time']))
));
}

echo json_encode(array("upload_answer_sheet_history_array"=>$response));

}
else {
	echo json_encode(array("upload_answer_sheet_history_array"=>$response));
}
mysqli_close($con);

?>
