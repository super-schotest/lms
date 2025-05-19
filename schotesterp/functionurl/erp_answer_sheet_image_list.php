<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$image_id = $_REQUEST["image_id"];
//$image_id = '2';


$sql = "select * from answer_sheats_upload where answer_id = '".$image_id."' ";
$result = mysqli_query($con,$sql);


$response = array();


if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){


array_push($response,
array('image'=>$row['file'],
'date'=>date("d-m-Y h:i a",strtotime($row['date_time']))
));

}

echo json_encode(array("answer_sheet_image_array"=>$response));

}
else {
echo json_encode(array("answer_sheet_image_array"=>$response));
}
mysqli_close($con);

?>
