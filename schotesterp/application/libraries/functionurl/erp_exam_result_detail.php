<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$student_id = $_REQUEST["student_id"];
//$student_id = '1846';
$session_id = $_REQUEST["session_id"];
//$session_id = '15';
$exam_id = $_REQUEST["exam_id"];
//$exam_id = '8';

$grand_total = 0;
$total_obtain = 0;
$percentage = 0;
$final_result='Pass';
$grade ='';


$sqlst = "select a.* ,b.class_id,b.section_id from students a, student_session b  where a.id = b.student_id  and b.session_id='$session_id' and a.id='$student_id'";

$resultst = mysqli_query($con,$sqlst);
$rowst = mysqli_fetch_array($resultst);
//print_r($rowst);die();
//echo $rowst['class_id'];die();

$response = array();

$final_result_response=array();


if($rowst['class_id'] > 42 )
{
     array_push($response,
array('exam_subject'=>'Result Not Available',
'exam_subject_type'=>'',
'exam_full_marks'=>'',
'exam_pass_marks'=>'',
'exam_obtain_marks'=>'',
'exam_attendance'=>'',
'subject_result'=>''//$subject_result use when you want to show pass fail

));
echo json_encode(
array("erp_exam_result_detail_array"=>$response,"erp_result_final_array"=>$final_result_response)
);

die();
    
}

else{

if($exam_id==5 && $rowst['class_id'] <= 42 )
{
    array_push($response,
array('exam_subject'=>'Pre-periodic Result Not available',
'exam_subject_type'=>'',
'exam_full_marks'=>'',
'exam_pass_marks'=>'',
'exam_obtain_marks'=>'',
'exam_attendance'=>'',
'subject_result'=>''//$subject_result use when you want to show pass fail

));
echo json_encode(
array("erp_exam_result_detail_array"=>$response,"erp_result_final_array"=>$final_result_response)
);

die();
}


 $sql = "SELECT exam_schedules.id as `exam_schedule_id`,exam_schedules.full_marks,exam_schedules.exam_id as `exam_id`,
            exam_schedules.passing_marks,exam_results.attendence,exam_results.medical_leave,exam_results.get_marks,exam_results.note, subjects.name,subjects.code,subjects.type ,subjects.id as subject_id FROM `exam_schedules` INNER JOIN teacher_subjects ON teacher_subjects.id=exam_schedules.teacher_subject_id  INNER JOIN exam_results ON exam_results.exam_schedule_id=exam_schedules.id INNER JOIN subjects ON teacher_subjects.subject_id=subjects.id  WHERE exam_schedules.exam_id=" .$exam_id. " and teacher_subjects.session_id=" .$session_id. " and exam_results.student_id=" .$student_id. " and teacher_subjects.session_id=" . $session_id;

$result = mysqli_query($con,$sql);

//$row = mysqli_fetch_array($result);
// echo "<pre>";
// print_r($row);die();




if(mysqli_num_rows($result)>0)
{
	
while($row = mysqli_fetch_array($result)){
	$subject_result='';
	
// 	if($row['exam_id']==8 && $rowst['class_id']==44)
// 	{
// 	$get_marks=$row['get_marks']*0.8;
// 	}
// 	else
// 	{
// 	    $get_marks=$row['get_marks'];
// 	}
	$get_marks=$row['get_marks'];
	
	$grand_total = $grand_total+$row['full_marks'];
	$total_obtain = $total_obtain+$get_marks;
	if($row['attendence']=="ABS")
	{
	$subject_result='Fail';	
	$final_result='Fail';
	}
	if($row['attendence']=="pre")
	{
		if($get_marks>=$row['passing_marks'])
		{
			$subject_result='Pass';	
		}	
		else
		{
			$subject_result='Fail';	
			$final_result='Fail';
		}
	}
	



	
if($row['subject_id']!=22 && $row['subject_id']!=10 )
{
array_push($response,
array('exam_subject'=>$row['name'],
'exam_subject_type'=>$row['type'],
'exam_full_marks'=>$row['full_marks'],
'exam_pass_marks'=>$row['passing_marks'],
'exam_obtain_marks'=>$get_marks,
'exam_attendance'=>$row['attendence'].$row['medical_leave'],
'subject_result'=>''//$subject_result use when you want to show pass fail

));
}
	
}
	
$percentage=($total_obtain/$grand_total)*100;

$q="select name from grades where mark_from <='".$percentage."' and mark_upto >='".$percentage."'";
$grad_result = mysqli_query($con,$q);
if(mysqli_num_rows($grad_result)>0)
{
$grade_row=mysqli_fetch_array($grad_result);
$grade=$grade_row['name'];
}

// array_push($final_result_response,
// array('final_result'=>'', //$final_result add it when display pass fail
// 'final_total_marks'=>$grand_total,
// 'final_obtain_marks'=>$total_obtain,
// 'final_percentage'=>round($percentage,2),
// 'final_grade'=>$grade

// ));

array_push($final_result_response,
array('final_result'=>'', //$final_result add it when display pass fail
'final_total_marks'=>'',
'final_obtain_marks'=>'',
'final_percentage'=>'',
'final_grade'=>''

));

echo json_encode(
array("erp_exam_result_detail_array"=>$response,"erp_result_final_array"=>$final_result_response)
);
}
}
	
mysqli_close($con);




?>