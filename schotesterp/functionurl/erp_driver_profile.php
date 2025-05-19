<?php
require "connection_erp.php";
$driver_id = $_REQUEST["driver_id"];
//$driver_id = '1';
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';

$sql = "select a.*,b.designation from staff a, staff_designation b where a.id = '".$driver_id."' and a.designation=b.id";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

$row = mysqli_fetch_array($result);


array_push($response,
array('driver_name'=>$row['name'].' '.$row['surname'],
'driver_photo'=>$row['image'],
'driver_mobile'=>$row['contact_no'],
'driver_email'=>$row['email'],
'driver_designation'=>$row['designation'],
'driver_dob'=>$row['dob'],
'driver_address'=>$row['local_address']
));

echo json_encode(array("erp_driver_profile_array"=>$response));
}
else {
echo json_encode(array("erp_driver_profile_array"=>$response));
}

mysqli_close($con);
?>
