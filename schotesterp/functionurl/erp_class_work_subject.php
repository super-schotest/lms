<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';
$content_type = $_REQUEST["content_type"];
//$content_type = '1';

$sql = "SELECT distinct a.* ,b.subject FROM subjects a, class_work b where a.id=b.subject and b.class = '".$class_id."'
        and b.section = '".$section_id."' and b.session = '".$session_id."' and b.type = '".$content_type."'";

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
echo json_encode(array("class_work_subject_array"=>$response));
}
else {
echo json_encode(array("class_work_subject_array"=>$response));
}
mysqli_close($con);
?>
