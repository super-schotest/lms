<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';

$sql = "select * from sch_settings";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
$row = mysqli_fetch_array($result);

array_push($response,
array('school_name'=>$row['name'],
'school_logo'=>$row['image'],
'school_reg_no'=>$row['dise_code'],
'school_phone'=>$row['phone'],
'school_email'=>$row['email'],
'school_address'=>$row['address']


));

echo json_encode(array("erp_school_profile"=>$response));
}
else {
echo json_encode(array("erp_school_profile"=>$response));
}

mysqli_close($con);



?>
