<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from staff_roles where role_id = '2'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		$sql_staff = "select * from staff where id = '".$row['staff_id']."'";
        $result_staff = mysqli_query($con,$sql_staff);
		$row_staff = mysqli_fetch_array($result_staff);

array_push($response,
array('teacher_name'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row_staff['name']).' '.preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row_staff['surname']),
'teacher_id'=>$row_staff['id']
));
}
echo json_encode(array("teacher_array"=>$response));
}
else {
	echo json_encode(array("teacher_array"=>$response));
}
mysqli_close($con);

?>
