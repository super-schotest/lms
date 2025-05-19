<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'vbpsc';
$student_id = $_REQUEST["student_id"];
//$student_id = '1';
$student_session_id = $_REQUEST["student_session_id"];
//$student_session_id = '9202';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '6';
$chapter_id = $_REQUEST["chapter_id"];
//$chapter_id = '25';
$topic = $_REQUEST["topic"];
//$topic = '1';
$now=date("Y-m-d H:i:s");
$dt=date("Y-m-d", strtotime('+19800 seconds',strtotime($now)));
$date = date("Y-m-d H:i:s", strtotime('+19800 seconds',strtotime($now)));

$response = array();

		  $q_select = "select * from e_learning_attendance where student_session_id = '$student_session_id' and subject_id = '$subject_id' and  DATE(date_time) = '$dt' ";

		  $result_select = mysqli_query($con,$q_select);


		  if(mysqli_num_rows( $result_select)>0)
		  {
				array_push($response,array(
		 		'msg' => 'false'
		 		));

		  }
		  else{
				 $q_select = "select a.id as student_session_id, a.student_id, a.class_id,a.section_id, b.firstname,b.lastname,b.father_name, c.class , d.section from student_session a,students b,classes c,sections d where a.student_id=b.id and a.`class_id`=c.id and a.section_id=d.id and a.id= '$student_session_id'";
				 $result_student = mysqli_query($con,$q_select);
				 $std_row = mysqli_fetch_array($result_student);

				 $q_chapter = "select * from chapter  where id='$chapter_id'";
				 $result_chapter = mysqli_query($con,$q_chapter);
				 $chapter_row = mysqli_fetch_array($result_chapter);

				 $q_sub = "select * from subjects  where id='$subject_id'";
				 $result_sub = mysqli_query($con,$q_sub);
				 $sub_row = mysqli_fetch_array($result_sub);

				 $q_select = "select a.id as student_session_id, a.student_id, a.class_id,a.section_id, b.firstname,b.lastname,b.father_name, c.class , d.section from student_session a,students b,classes c,sections d where a.student_id=b.id and a.`class_id`=c.id and a.section_id=d.id and a.id= '$student_session_id'";
				 $result_student = mysqli_query($con,$q_select);
				 $std_row = mysqli_fetch_array($result_student);

				 $student_id=$std_row['student_id'];
				 $student_session_id = $std_row['student_session_id'];
				 $student_name = $std_row['firstname']." ".$std_row['lastname'];
				 $father_name = $std_row['father_name'];
				 $class_id = $std_row['class_id'];
				 $class_name = $std_row['class'];
				 $section_id = $std_row['section_id'];
				 $section_name = $std_row['section'];

				 $subject_id = $subject_id;
				 $subject_name = $sub_row['name'];
				 $chapter_id = $chapter_id;
		     $chapter_name = $chapter_row['chapter_name'];
				 $topic_name = $topic;


			    $q= "INSERT INTO e_learning_attendance  set student_id='$student_id', student_session_id='$student_session_id', student_name='$student_name',
					 father_name='$father_name', class_id='$class_id', class_name='$class_name', section_id='$section_id', section_name='$section_name',
					  subject_id='$subject_id', subject_name='$subject_name', chapter_id='$chapter_id', chapter_name='$chapter_name', topic_name='$topic_name', date_time='$date'";
			      mysqli_query($con,$q);

			array_push($response,array(
			'msg' => 'true'
			));

		  }


	echo json_encode(array("learning_attendance_array"=>$response));

mysqli_close($con);


?>
