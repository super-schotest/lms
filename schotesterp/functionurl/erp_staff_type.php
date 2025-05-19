<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';


$sql = "select * from  roles";



$result = mysqli_query($con,$sql);
$response = array();


if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){


		array_push($response,
array('staff_type_name'=>$row['name'],
'staff_type_id'=>$row['id']

));

	}


echo json_encode(array("erp_staff_type_array"=>$response));
}
else {
echo json_encode(array("erp_staff_type_array"=>$response));
}

mysqli_close($con);




?>
