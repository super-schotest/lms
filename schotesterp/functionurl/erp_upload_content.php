<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$contentTitle = $_REQUEST["content_title"];
//$contentTitle = 'File';
$contentType = $_REQUEST["content_type"];
//$contentType = 'Assignment';
$isPublic = $_REQUEST["is_public"];
//$isPublic = 'No';
$classId = $_REQUEST["class_id"];
//$classId = '2';
//$image_url = $_REQUEST["image_url"];
$image_url = $folder_url;
$date = date("Y-m-d");

 //echo $school_id.$contentTitle.$contentType.$isPublic.$classId;die();
  $_FILES['image']['name'];
  $target_path = "";
  $target_path = $target_path . basename($_FILES['image']['name']);
  $upload_path="uploads/school_content/material/".$target_path;
  $image_path= $image_url.$upload_path;
  try {
   if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {


  throw new Exception('Could not move file'.$image_path);
  }

  $sql = "insert into contents set title = '$contentTitle',type = '$contentType',is_public = '$isPublic',
         class_id = '$classId',cls_sec_id=0, created_by=0 , father_name='', session='', dob='$date', file = '$upload_path',date = '$date'";

	  $result = mysqli_query($con,$sql);

  echo "File uploaded successfully";
  } catch (Exception $e) {
  die('File did not upload: ' . $e->getMessage());
  }
  ?>
