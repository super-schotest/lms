<?php
require "connection_erp.php";

//$school_id = $_REQUEST["school_id"];
$school_id = 'F683412133';

$sql = "select * from exam_answer_sheet where status = '1' ";
$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

array_push($response,
array('exam_name'=>$row['exam'],
'exam_id'=>$row['id'],));
}

echo json_encode(array("exam_array"=>$response));

}
mysqli_close($con);

?>
