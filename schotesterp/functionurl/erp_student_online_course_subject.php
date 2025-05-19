<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '35';


$sql = "SELECT distinct a.subject_id,b.name as subject_name FROM digital_content a, subjects b where a.subject_id = b.id and a.class_id = '".$class_id."' ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

array_push($response,
array('subject_name'=>$row['subject_name'],
'subject_id'=>$row['subject_id']

));

}

echo json_encode(array("online_course_subject_array"=>$response));
}
else {
echo json_encode(array("online_course_subject_array"=>$response));
}
mysqli_close($con);

?>
