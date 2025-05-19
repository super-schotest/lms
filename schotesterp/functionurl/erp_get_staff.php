<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
$school_id = 'vbps';

$sql = "select * from staff order by name";

$result = mysqli_query($con,$sql);


$response = array();
if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){
	  $name= preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['name']);
	  $surname=preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['surname']);

array_push($response,
array('staff_name'=>$name.' '.$surname,
'staff_id'=>$row['id']
));
}

echo json_encode(array("staff_array"=>$response));
}
else {
echo json_encode(array("staff_array"=>$response));
}
mysqli_close($con);

?>
