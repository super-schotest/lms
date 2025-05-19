<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$album_id = $_REQUEST["album_id"];
//$album_id = '10';

$response = array();

//echo $task; die();

      
       $sql_delete = "delete from front_cms_programs where id='".$album_id."'";
       $result_delete = mysqli_query($con,$sql_delete); 
       
       if($result_delete)
       {
      
       $sql_delete = "delete from front_cms_program_photos where program_id='".$album_id."'";
       mysqli_query($con,$sql_delete); 
       	array_push($response,array(
		'msg' => 'true'
		));
       
       }
       else
       {
         array_push($response,array(
		'msg' => 'false'
		));  
       }


    
    
mysqli_close($con);
echo json_encode(array("admin_manage_album_array_delete"=>$response));


?>