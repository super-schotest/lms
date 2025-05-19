<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from g_session_master where school_id = '".$school_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
array_push($response,
array('session_name'=>$row['session'],
'session_id'=>$row['id'],

));
}

echo json_encode(array("session_array"=>$response));
}
else {
echo json_encode(array("session_array"=>$response));
}

mysqli_close($con);



?>
