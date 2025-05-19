<?php
require "connection_erp.php";
$studentId = $_REQUEST["student_id"];
//$studentId = '1';
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';


$sql = "select * from students where id = '".$studentId ."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
$row = mysqli_fetch_array($result);

$sql = "select * from student_session where student_id = '".$row['id']."' order by id desc LIMIT 1";

$student = mysqli_query($con,$sql);
$student_row = mysqli_fetch_array($student);

$sql = "select * from classes where id = '".$student_row['class_id']."'";

$class_name = mysqli_query($con,$sql);
$class_row = mysqli_fetch_array($class_name);

$sql = "select * from sections where id = '".$student_row['section_id']."'";

$section_name = mysqli_query($con,$sql);
$section_row = mysqli_fetch_array($section_name);

$sql = "select * from  categories where id = '".$row['category_id']."'";

$category_name = mysqli_query($con,$sql);
$category_row = mysqli_fetch_array($category_name);



array_push($response,
array('student_name'=>$row['firstname'].' '.$row['lastname'],
'student_photo'=>$row['image'],
'admission_no'=>$row['admission_no'],
'admission_date'=>$row['admission_date'],
'roll_no'=>$row['roll_no'],
'student_class'=>$class_row['class'],
'student_section'=>$section_row['section'],
'student_rte'=>$row['rte'],
'student_dob'=>$row['dob'],
'student_category'=>$category_row['category'],
'student_phone'=>$row['mobileno'],
'student_cast'=>$row['cast'],
'student_religion'=>$row['religion'],
'student_email'=>$row['email'],
'current_address'=>$row['current_address'],
'permanent_address'=>$row['permanent_address'],
'father_name'=>$row['father_name'],
'father_phone'=>$row['father_phone'],
'father_occupation'=>$row['father_occupation'],
'mother_name'=>$row['mother_name'],
'mother_phone'=>$row['mother_phone'],
'mother_occupation'=>$row['mother_occupation'],
'guardian_name'=>$row['guardian_name'],
'guardian_phone'=>$row['guardian_phone'],
'guardian_email'=>$row['guardian_email'],
'guardian_relation'=>$row['guardian_relation'],
'guardian_occupation'=>$row['guardian_occupation'],
'guardian_address'=>$row['guardian_address'],
'previous_school'=>$row['previous_school'],
'national_id'=>$row['adhar_no'],
'local_id'=>$row['samagra_id'],
'bank_ac'=>$row['bank_account_no'],
'bank_name'=>$row['bank_name'],
'bank_ifsc'=>$row['ifsc_code']

));

echo json_encode(array("erp_student_profile"=>$response));
}
else {
  echo json_encode(array("erp_student_profile"=>$response));
}


mysqli_close($con);



?>
