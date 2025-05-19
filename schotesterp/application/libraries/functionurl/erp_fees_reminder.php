<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
 $day = date("d");
$sql = "select * from fee_reminder where reminder_date='$day'";

$result = mysqli_query($con,$sql);
$response = array();
if(mysqli_num_rows($result)>0)
{

	
array_push($response,
array('status'=>"true"
));


}
else
{
array_push($response,
array('status'=>"false"
));

}
mysqli_close($con);
echo json_encode(array("fees_reminder_array"=>$response));

?>