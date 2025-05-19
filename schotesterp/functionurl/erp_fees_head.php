<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from  feetype ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

array_push($response,
array('fees_head_name'=>$row['type'],
'fees_head_id'=>$row['id'],

));
}

echo json_encode(array("fees_head_array"=>$response));
}
else {
echo json_encode(array("fees_head_array"=>$response));
}

mysqli_close($con);



?>
