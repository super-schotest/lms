<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '1';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '2';
$image = $_REQUEST["class_work_image"];
//$image = 'E12313316';
$image_url = $_REQUEST["image_url"];
//$image_url = 'E12313316';
$image_name = $_REQUEST["class_work_image_name"];
//$image_name = '20171117_12_23_23';

//$upload_path = $image_url.'uploads/class_work/'.$image_name;

$upload_path = $image_name;

file_put_contents($upload_path,base64_decode($image));

$sql = "insert into class_work set teacher_id = '$teacher_id',class = '$class_id',section = '$section_id',
       session = '$session_id',subject = '$subject_id',image = '$image_name'";

$result = mysqli_query($con,$sql);
$response = array();
	if($result)
	{
		array_push($response,array(
		'upload_status' => 'true'
		));
	}
	else{
	 array_push($response,array(
		'upload_status' => 'false'
		));
	}
	echo json_encode(array("class_work_sent_array"=>$response));
mysqli_close($con);
?>