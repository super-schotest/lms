
<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
 $sql = "select distinct(a.section) as section_name, a.id as section_id  from sections a, classes b, class_sections c where c.class_id='".$class_id."' and a.id=c.section_id";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

array_push($response,
array('section_name'=>$row['section_name'],
'section_id'=>$row['section_id'],

));
}

echo json_encode(array("section_array"=>$response));
}
 else {
echo json_encode(array("section_array"=>$response));
 }

mysqli_close($con);



?>
