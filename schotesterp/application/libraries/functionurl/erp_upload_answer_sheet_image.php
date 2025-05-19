<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$image = $_REQUEST["image"];
//$image = 'E12313316';
$image_name = $_REQUEST["image_name"];
$image_name = "P".uniqid().mt_rand(100000,999999).$image_name;
//$image_name = 'image01';
$upload_id=$_REQUEST["upload_id"];
//$upload_id=2;
date_default_timezone_set("Asia/Kolkata");
$date=date("Y-m-d H:i:s");

//$upload_path = $image_url.'uploads/class_work/'.$image_name;


$upload_path = '../vbpscnew/answer_sheet/'.$image_name;

file_put_contents($upload_path,base64_decode($image));

$sql = "insert into answer_sheats_upload set answer_id = '$upload_id',file = '$image_name',date_time = '$date'";


$result = mysqli_query($con,$sql);
$response = array();
	if($result)
	{
		array_push($response,array(
		'status' => 'true'
		));
	}
	else{
	 array_push($response,array(
		'status' => 'false'
		));
	}

	echo json_encode(array("upload_answer_sheet_image_array"=>$response));

mysqli_close($con);

?>
