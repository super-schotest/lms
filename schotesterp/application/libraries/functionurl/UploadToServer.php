<?php

  $_FILES['image']['name'];
  $target_path = "";
  $target_path = $target_path . basename($_FILES['image']['name']);
  
  try {
   if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
	   
	   
  throw new Exception('Could not move file');
  }
  
  echo "Image uploaded";
  } catch (Exception $e) {
  die('Image did not upload: ' . $e->getMessage());
  }
  ?>