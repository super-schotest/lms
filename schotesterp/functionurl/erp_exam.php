<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from  exams where is_active='yes' ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

array_push($response,
array('exam_name'=>$row['name'],
'exam_id'=>$row['id'],

));
}

echo json_encode(array("erp_exam_array"=>$response));
}
else {
echo json_encode(array("erp_exam_array"=>$response));
}

mysqli_close($con);



?>
