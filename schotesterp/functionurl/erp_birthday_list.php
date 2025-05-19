<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$current_session = $_REQUEST["session_id"];
//$current_session = '11';
$date = date("Y-m-d");
//$date = '2018-01-01';

$current_date=date("Y-m-d", strtotime('+19800 seconds',strtotime($date)));


        $sql = "SELECT a.* ,b.student_id,b.session_id,b.class_id,b.section_id , c.class ,d.section from students a, student_session b , classes c , sections d where a.id=b.student_id and b.session_id='".$current_session."' and c.id=b.class_id and d.id=b.section_id and DATE_FORMAT(a.dob, '%c-%d') = DATE_FORMAT('".$current_date."', '%c-%d')";

$result = mysqli_query($con,$sql);

$response = array();


if(mysqli_num_rows($result)>0)

{
	while($row = mysqli_fetch_array($result)){


array_push($response,
array('student_name'=>$row['firstname'].' '.$row['lastname'],
'student_photo'=>$row['image'],
'student_class'=>$row['class'],
'student_section'=>$row['section']

));

}

echo json_encode(array("erp_birthday_list"=>$response));

}
else {
echo json_encode(array("erp_birthday_list"=>$response));
}

mysqli_close($con);

?>
