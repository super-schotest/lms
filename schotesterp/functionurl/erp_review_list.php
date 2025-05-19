<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from   review_master ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
while($row = mysqli_fetch_array($result)){
array_push($response,
array('review_id'=>$row['id'],
'review_type'=>$row['review_name'],
));
}

echo json_encode(array("review_type_list_array"=>$response));
}
 else {
 	echo json_encode(array("review_type_list_array"=>$response));
 }

mysqli_close($con);



?>
