<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '35';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '35';

$sql = "SELECT distinct a.chapter_id,b.chapter_name FROM digital_content a, chapter b where a.chapter_id = b.id and a.class_id = '".$class_id."' and a.subject_id = '".$subject_id."' ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

array_push($response,
array('chapter_name'=>$row['chapter_name'],
'chapter_id'=>$row['chapter_id']

));

}

echo json_encode(array("online_course_chapter_array"=>$response));
}
else {
echo json_encode(array("online_course_chapter_array"=>$response));
}
mysqli_close($con);

?>
