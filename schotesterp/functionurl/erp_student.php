<?php
require "connection_erp.php";
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$school_id = $_REQUEST["school_id"];
//chool_id = 'F683412134';
$class_id = $_REQUEST["class_id"];
//lass_id = '35';
$section_id = $_REQUEST["section_id"];
//ection_id = '2';
$school_session = $_REQUEST["school_session"];
//chool_session = '18';

$sql = "select a.* ,b.class_id,b.section_id from students a, student_session b  where a.id = b.student_id and b.class_id='$class_id' and b.section_id='$section_id' and b.session_id='$school_session'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
	    $stu_image="https://softdemo.online/vbpscnew/uploads/student_images/no_image.png";
	    if($row['image'] != null){
	        $stu_image = 'https://softdemo.online/vbpscnew/'.$row['image'];
	    }
		array_push($response,
array('student_roll'=>$row['roll_no'],
'student_name'=>$row['firstname'].' '.$row['lastname'],
'student_id'=>$row['id'],
'image'=>$stu_image
));

	}

echo json_encode(array("student_array"=>$response));
}
else {
	echo json_encode(array("student_array"=>$response));
}

mysqli_close($con);

?>
