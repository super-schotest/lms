<?php

require "connection_erp.php";

 if($_SERVER['REQUEST_METHOD'] == 'POST')
 {

 $school_id = $_POST["school_id"];
//$school_id = 'F683412133';
 $teacher_id = $_POST["teacher_id"];
//$teacher_id = '1';
$content_type = $_REQUEST["content_type"];
//$content_type = '1';
$class_id = $_POST["class_id"];
//$class_id = '1';
$section_id = $_POST["section_id"];
//$section_id = '1';
$session_id = $_POST["session_id"];
//$session_id = '11';
$subject_id = $_POST["subject_id"];
//$subject_id = '2';
$image = $_POST["class_work_image"];
//$image = 'E12313316';
$image_url = $_POST["image_url"];
//$image_url = 'E12313316';
$image_name = $_POST["class_work_image_name"];
//$image_name = '20171117_12_23_23';

$upload_path = 'https://schotest.com/schotesterp/uploads/class_work/'.$image_name;

//$upload_path = $image_name;


 $InsertSQL = "insert into class_work set teacher_id = '$teacher_id',class = '$class_id',section = '$section_id',
      session = '$session_id',subject = '$subject_id',image = '$image_name',school_id='',type = '$content_type'";

 if(mysqli_query($con, $InsertSQL)){
file_put_contents($upload_path,base64_decode($image));
 echo "Your Image Has Been Uploaded.";
 }

 mysqli_close($con);
 }else{
 echo "Not Uploaded";
 }

?>
