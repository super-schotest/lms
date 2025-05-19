<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'vbps';

$sql = "select * from front_cms_programs";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('album_id'=>$row['id'],
'album_title'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['title']),
'album_content'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['description']),
'album_date_time'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['created_at']),
'album_image_path'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['feature_image'])

));
	
	}
	
	

}
 
echo json_encode(array("erp_album_result"=>$response));
	
mysqli_close($con);




?>