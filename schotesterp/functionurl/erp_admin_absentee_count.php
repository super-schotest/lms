<?php
require "connection_erp.php";
date_default_timezone_set("Asia/Kolkata");
$school_id = $_REQUEST["school_id"];
$date=date("Y-m-d");

$sql = "select count(id) as total from student_attendences where date='$date' and attendence_type_id='4'";

$result = mysqli_query($con,$sql);
//echo mysqli_num_rows($result) ;die();
$response = array();

if(mysqli_num_rows($result)>0)
{
    $row = mysqli_fetch_array($result);
			array_push($response,
        array('count'=>$row['total'],

       ));

echo json_encode(array("erp_absentees_count_array"=>$response));
}
else {
echo json_encode(array("erp_absentees_count_array"=>$response));
}


mysqli_close($con);




?>
