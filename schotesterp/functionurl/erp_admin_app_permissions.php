<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';


$response = array();

	
array_push($response,
array('result_visivility'=>$admin_result_visivility,
'fees_visivility'=>$admin_fees_visivility

));

echo json_encode(array("app_permissions_array"=>$response));

 
mysqli_close($con);



?>