<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$contentType = $_REQUEST["content_type"];
//$contentType = 'Assignment';

 $file_ext ='';
$image='';
$thumb_path='';
$dir_path='';
$img_name='';
$thumb_name='';
$created_at='';
$file_type='';
$file_size='';
$vid_url=$_REQUEST["video_url"];
$vid_title='';


 if ($contentType=='image') 
 {
 
 $file_ext = mime_content_type($_FILES['image']['tmp_name']);
 
 }
 else
 {
  $file_ext = "video";   
 }
 if ($file_ext == 'image/jpeg' || $file_ext == 'image/png' || $file_ext == 'image/gif') 
 {
   
$thumb_path='uploads/gallery/media/thumb/';
$dir_path='uploads/gallery/media/';
$img_name=$_FILES['image']['name'];
$thumb_name=$_FILES['image']['name'];

$file_type=$file_ext;
$file_size='';



$target_path = "";
  $target_path = $target_path . basename($_FILES['image']['name']);
   
  $upload_path=$dir_path.$target_path;
 
  $upload_path_thumb=$thumb_path.$target_path;
  $main_image_path= $folder_url.$upload_path;
  $thumb_image_path= $folder_url.$upload_path_thumb;
   // echo move_uploaded_file($_FILES['image']['tmp_name'], $thumb_image_path) ;die(); 
  try {
      
   if (!move_uploaded_file($_FILES['image']['tmp_name'], $main_image_path)) {
  throw new Exception('Could not move file'.$main_image_path);
  }
  
  $sql = "insert into  front_cms_media_gallery set image = '',thumb_path = '$dir_path',dir_path = '$dir_path',img_name = '$img_name',thumb_name = '$thumb_name',
  file_type = '$file_type',file_size = '$file_size',vid_url = '$vid_url',vid_title = '$vid_title'";    
	  $result = mysqli_query($con,$sql);
	  
  echo "File uploaded successfully";
  } catch (Exception $e) {
  die('File did not upload: ' . $e->getMessage());
  }
     
 }

else
{
echo "File format not supported";
}




 //echo $school_id.$contentTitle.$contentType.$isPublic.$classId;die();
  
  
  ?>