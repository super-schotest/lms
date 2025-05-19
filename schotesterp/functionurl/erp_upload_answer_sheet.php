<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '2';
$student_id = $_REQUEST["student_Id"];
//$student_id = '586';
$exam_id = $_REQUEST["exam_id"];
//$exam_id = '1';
date_default_timezone_set("Asia/Kolkata");
$last_id="";
$response = array();



    $student_q = "select *  from  students  where id= '".$student_id."'";
    $student_d = mysqli_query($con,$student_q);
    $std_data =  mysqli_fetch_array($student_d);

    //echo "<pre>"; print_r($std_data); echo "</pre>";
    // die();
    $student_id=$std_data['id'];
    $father_name=$std_data['father_name'];
    $student_name=$std_data['firstname']." ".$std_data['lastname'];
    $date=date("Y-m-d H:i:s");



    $answer_q = "select *  from   answer_sheet where   student_id = '$student_id' and session = 15  and class = '$class_id' and
    section = '$section_id' and subject_id = '$subject_id'  and exam_id = '$exam_id' ";
    $answer_d = mysqli_query($con,$answer_q);

    if(mysqli_num_rows($answer_d)> 0)
    {
     $ans_data =  mysqli_fetch_array($answer_d);
     $last_id=$ans_data['id'];
     array_push($response,array(
 		'status' => 'true',
      'id' => $last_id
 		));
    }
    else {

      $sql = "insert into  answer_sheet set student_id = '$student_id', session = 15 ,student_name = '$student_name',   father_name = '$father_name',class = '$class_id',
      section = '$section_id',subject_id = '$subject_id'  ,exam_id = '$exam_id' , date_time = '$date'";
      $result = mysqli_query($con,$sql);
      $last_id = mysqli_insert_id($con);

      array_push($response,array(
  		'status' => 'true',
       'id' => $last_id
  		));

    }


	echo json_encode(array("upload_answer_sheet_array"=>$response));

mysqli_close($con);

?>
