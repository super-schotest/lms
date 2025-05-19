<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$album_id = $_REQUEST["album_id"];
//$album_id = '5';
$album_title = $_REQUEST["album_title"];
//$album_title = 'Title';
$album_content = $_REQUEST["album_content"];
//$album_content = 'Content';
$album_url = $_REQUEST["album_url"];
//$album_url = "ffdsdf";

$media_id_array = $_REQUEST["media_id_array"];
//$media_id_array = '{0=1-4,1=2-3}';

//$task="create";
$task = $_REQUEST["task"];
$response = array();

//echo $task; die();




if($task=="update")
{
        $insert_result=0;
        $sql_update = "update  front_cms_programs set type = 'gallery',title = '$album_title',description = '$album_content',feature_image = '$album_url' where id='$album_id'";
        
        $result_update = mysqli_query($con,$sql_update);

        $sql_delete = "delete from front_cms_program_photos where program_id='".$album_id."'";
        $result_delete = mysqli_query($con,$sql_delete); 


         $media_id_array=ltrim($media_id_array,"{");
         $media_id_array=rtrim($media_id_array,"}");
         $media_id_array=explode(",",$media_id_array);

         for($i=0;$i<count($media_id_array);$i++)
         {
     
          $media_id_array_q=explode("=",$media_id_array[$i]);
    	  $media_id_array_q=explode("-",$media_id_array_q[1]);
	      $album_programe_id = $media_id_array_q[0];
		  $album_media_id = $media_id_array_q[1]; 
		  
		  $q_insert = "insert into front_cms_program_photos set program_id='".$album_id."', media_gallery_id='". $album_media_id."'";
		  $insert_result= mysqli_query($con,$q_insert);
         }		  
		  
	
    
    
    if($insert_result)
	{
		array_push($response,array(
		'msg' => 'true'
		));

	}
	else{

	 array_push($response,array(
		'msg' => 'false'
		));
	}
mysqli_close($con);
echo json_encode(array("admin_manage_album_array"=>$response));

}


 

if($task=="create")
{

        $insert_result=0;
        $sql_insert = "insert into front_cms_programs set type = 'gallery',title = '$album_title',description = '$album_content',feature_image = '$album_url'";
        $result = mysqli_query($con,$sql_insert);
        $last_id= mysqli_insert_id($con);
        
         $media_id_array=ltrim($media_id_array,"{");
         $media_id_array=rtrim($media_id_array,"}");
         $media_id_array=explode(",",$media_id_array);

         for($i=0;$i<count($media_id_array);$i++)
         {
     
          $media_id_array_q=explode("=",$media_id_array[$i]);
    	  $media_id_array_q=explode("-",$media_id_array_q[1]);
	      $album_programe_id = $media_id_array_q[0];
		  $album_media_id = $media_id_array_q[1]; 
		  
		  $q_insert = "insert into front_cms_program_photos set program_id='".$last_id."', media_gallery_id='". $album_media_id."'";
		  $insert_result= mysqli_query($con,$q_insert);
         }		  
		  
	
    
    
        if($insert_result)
    	{
    		array_push($response,array(
    		'msg' => 'true'
    		));
    
    	}
    	else{
    
    	 array_push($response,array(
    		'msg' => 'false'
    		));
    	}
        mysqli_close($con);
        echo json_encode(array("admin_manage_album_array"=>$response));


}

?>