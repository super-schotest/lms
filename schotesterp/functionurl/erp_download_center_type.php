<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';



$sql = "select distinct(type) from contents where (class_id = '".$class_id."' or class_id = '0') and is_public= 'Yes'";



$result = mysqli_query($con,$sql);

$response = array();



if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){



		array_push($response,

array('file_type'=>$row['type']



));



	}

echo json_encode(array("erp_download_center_type_array"=>$response));

}
else {
echo json_encode(array("erp_download_center_type_array"=>$response));
}


mysqli_close($con);









?>
