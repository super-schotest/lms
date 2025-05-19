<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$album_id = $_REQUEST["album_id"];
//$album_id = '1';

$sql = "select a.program_id,a.id as programe_photo_id,b.* from front_cms_program_photos a,front_cms_media_gallery b WHERE a.media_gallery_id=b.id and a.program_id='".$album_id."'";



$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

	    $link = $row['vid_url'];
        $video_id = explode("?v=", $link);
        $video_id = $video_id[1];
		array_push($response,
array('programe_photo_id'=>$row['programe_photo_id'],
'media_id'=>$row['id'],
'thumb_path'=>$row['thumb_path'],
'dir_path'=>$row['dir_path'],
'img_name'=>$row['img_name'],
'thumb_name'=>$row['thumb_name'],
'file_type'=>$row['file_type'],
'file_size'=>$row['file_size'],
'vid_url'=>$row['vid_url'],
'vid_id'=>$video_id,
'vid_title'=>$row['vid_title']


));

	}


echo json_encode(array("erp_media_result"=>$response));
}
 else {
echo json_encode(array("erp_media_result"=>$response));
 }

mysqli_close($con);




?>
