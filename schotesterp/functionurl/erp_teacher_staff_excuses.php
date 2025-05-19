<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'demoerp';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '4';
$reason = $_REQUEST["excuse_reason"];
//$reason = 'nA';
$applied_by = $_REQUEST["applied_by"];
//$applied_by = 'Ravi Kant';
$address = $_REQUEST["excuse_address"];
//$address = 'laxmi nagar';
$city = $_REQUEST["excuse_city"];
//$city = 'new delhi';
$state = $_REQUEST["excuse_state"];
//$state = 'delhi';
$pin = $_REQUEST["excuse_pin"];
//$pin = '110092';
$latitude = $_REQUEST["excuse_latitude"];
//$latitude = '28.021525';
$longitude = $_REQUEST["excuse_longitude"];
//$longitude = '72.2154855';


$sql = "insert into staff_excuses set staff_id = '$teacher_id',reason = '$reason',applied_by = '$applied_by',address = '$address',
city = '$city',state = '$state',pin	 = '$pin',latitude = '$latitude',longitude = '$longitude'";

$result = mysqli_query($con,$sql);
$response = array();

if($result)
	{
		array_push($response,array(
		'msg' => 'true'
		));

	}
	else{

	 array_push($response,array(
		'msg' => 'false'
		));
	}

echo json_encode(array("teacher_staff_excuses_array"=>$response));



mysqli_close($con);


?>