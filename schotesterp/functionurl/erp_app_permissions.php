<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';


$response = array();


array_push($response,
array('result_visivility'=>$result_visivility,
'fees_visivility'=>$fees_visivility
));

echo json_encode(array("app_permissions_array"=>$response));
else {
echo json_encode(array("app_permissions_array"=>$response));
}

mysqli_close($con);



?>
