<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from g_exam_list where school_id = '".$school_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('exam_name'=>$row['name'],
'exam_description'=>$row['description'],
'exam_date'=>$row['exam_date']

));

	}


echo json_encode(array("erp_exam_list_result"=>$response));
}
else {
echo json_encode(array("erp_exam_list_result"=>$response));
}

mysqli_close($con);




?>
