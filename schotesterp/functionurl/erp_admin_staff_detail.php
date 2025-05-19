<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$staff_type_id = $_REQUEST["staff_type_id"];
//$staff_type_id = '2';
//$session_id = $_REQUEST["school_session"];
//$session_id = '13';

$date = date('Y-m-d');

$sql = "select a.* from staff a ,staff_roles b where b.role_id = '".$staff_type_id."' and a.id = b.staff_id";

$result = mysqli_query($con,$sql);
$response = array();


if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

	    $attendence_status=1;


		  $q_select = "select * from staff_attendance where date = '".$date."' and staff_id = '".$row['id']."' ";
		  $result_select = mysqli_query($con,$q_select);
		  if(mysqli_num_rows($result_select)>0)
		  {
			  $row_select = mysqli_fetch_array($result_select);
			 $attendence_status= $row_select['staff_attendance_type_id'];
		  }




		array_push($response,
array('staff_name'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['name']).' '.preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['surname']),
'staff_id'=>$row['id'],
'attendance_status'=>$attendence_status

));

	}


echo json_encode(array("erp_staff_attendance_detail_array"=>$response));
}
else {
echo json_encode(array("erp_staff_attendance_detail_array"=>$response));	// code...
}

mysqli_close($con);




?>
