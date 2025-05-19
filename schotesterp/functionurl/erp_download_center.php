<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$download_type = $_REQUEST["download_type"];
//$download_type = 'Assignments';



$sql = "select * from contents where (class_id = '".$class_id."' or class_id = '0') and type = '".$download_type."'";
$result = mysqli_query($con,$sql);
$response = array();
if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){



		array_push($response,

array('file_title'=>$row['title'],
'file_type'=>$row['type'],
'file_path'=>$row['file'],
'file_date'=>$row['date']


));



	}

echo json_encode(array("erp_download_center_array"=>$response));

}
else {
	echo json_encode(array("erp_download_center_array"=>$response));
}


mysqli_close($con);









?>
