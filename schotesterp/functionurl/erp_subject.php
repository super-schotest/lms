<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from subjects ";
$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
array_push($response,
array('subject_name'=>$row['name'],
'subject_id'=>$row['id'],));
}

echo json_encode(array("subject_array"=>$response));

}
else {
echo json_encode(array("subject_array"=>$response));
}
mysqli_close($con);
?>
