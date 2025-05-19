<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$staff_type_id = $_REQUEST["staff_type_id"];
//$staff_type_id = '2';
//$school_session = $_REQUEST["school_session"];
//$school_session = '13';
$att_date = $_REQUEST["att_date"];
//$att_date = '2018-08-10';


$sql = "select a.* from staff_attendance a,staff_roles b where  a.staff_id = b.staff_id and b.role_id = '".$staff_type_id."' and a.date = '".$att_date."' ";

$result = mysqli_query($con,$sql);
$response = array();



if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){



         $sql_type = "select * from  staff_attendance_type where id = '".$row['staff_attendance_type_id']."'";
         $result_type = mysqli_query($con,$sql_type);
         $row_type = mysqli_fetch_array($result_type);


		 $sql_staff = "select * from  staff where id = '".$row['staff_id']."'";
         $result_staff = mysqli_query($con,$sql_staff);
         $row_staff = mysqli_fetch_array($result_staff);

		array_push($response,
array('staff_name'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row_staff['name']).' '.preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row_staff['surname']),
'attendance_status'=>$row_type['type']

));

	}


echo json_encode(
array("erp_admin_staff_attendance_by_date"=>$response)

);
}
else {
	echo json_encode(
	array("erp_admin_staff_attendance_by_date"=>$response)

	);
}

mysqli_close($con);




?>
