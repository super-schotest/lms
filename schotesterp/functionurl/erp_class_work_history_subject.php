<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$teacher_id = $_REQUEST["teacher_id"];
//$teacher_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';

$sql = "SELECT distinct a.* ,b.subject FROM subjects a, class_work b where a.id=b.subject and b.teacher_id = '".$teacher_id."'
        and b.session = '".$session_id."'";

$result = mysqli_query($con,$sql);
$response = array();
if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

array_push($response,
array('subject_name'=>$row['name'],
'subject_id'=>$row['id']

));
}
echo json_encode(array("class_work_history_subject_array"=>$response));
}
else {
echo json_encode(array("class_work_history_subject_array"=>$response));
}
mysqli_close($con);
?>
