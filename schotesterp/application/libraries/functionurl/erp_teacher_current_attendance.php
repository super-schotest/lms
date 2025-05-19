<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$staff_id = $_REQUEST["teacher_id"];
//$staff_id = '4';
$date = date('Y-m-d');
//$date = '2018-08-10';



$sql = "select * from staff_attendance where staff_id = '".$staff_id."' and date = '".$date."'  ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	$row = mysqli_fetch_array($result);
	


         $sql_type = "select * from  staff_attendance_type where id = '".$row['staff_attendance_type_id']."'";

         $result_type = mysqli_query($con,$sql_type);
         $row_type = mysqli_fetch_array($result_type);
		 
		
		array_push($response,
array(
'attendance_status'=>$row_type['type']

));
	
	
	


}
else {
	array_push($response,
array(
'attendance_status'=>'Not Submitted'

));
}
 echo json_encode(
array("erp_current_attendance"=>$response));

	
mysqli_close($con);




?>