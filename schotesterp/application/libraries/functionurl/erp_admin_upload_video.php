<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$contentType = 'video';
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
//$vid_url="https://www.youtube.com/watch?v=uymJGElMd1Y";
$vid_title='Youtube video';


$thumb_path='uploads/gallery/youtube_video/thumb/';
$dir_path='uploads/gallery/youtube_video/';
$img_name="";
$thumb_name="";
 
$file_type="video";
$file_size='0';


  
  try {
          
      $link =$vid_url;
        
        // $video_id = explode("?v=", $link);
        // $video_id = $video_id[1];
        preg_match_all("#(?<=v=|v\/|vi=|vi\/|youtu.be\/)[a-zA-Z0-9_-]{11}#", $link, $matches); 
  
        $video_id = $matches[0][0];
        // echo $video_id;die();
        //  print_r($video_id); die();
      
        $title = get_youtube_title($video_id); 
        //echo $title;die();
        $vid_title= $title;
        $url_to_image = "http://img.youtube.com/vi/".$video_id."/mqdefault.jpg";
       
       
        $my_save_dir = $folder_url.$thumb_path;
        
        
        //$filename = basename($url_to_image);
        $filename = uniqid().'.jpg';
        
        $img_name=$filename;
        $thumb_name=$filename;
        $complete_save_loc = $my_save_dir . $filename;
      // $new = 'new_imaguuuuuuue.jpg';
       //file_put_contents($new, file_get_contents($url_to_image));
       //file_put_contents($complete_save_loc, file_get_contents($url_to_image));
        
      if(!file_put_contents($complete_save_loc, file_get_contents($url_to_image)))
      {
         throw new Exception('Could not move file'.$url_to_image); 
      }
        
  $sql = "insert into  front_cms_media_gallery set image = '',thumb_path = '$thumb_path',dir_path = '$dir_path',img_name = '$img_name',thumb_name = '$thumb_name',
  file_type = '$file_type',file_size = '$file_size',vid_url = '$vid_url',vid_title = '$vid_title'";    
	  $result = mysqli_query($con,$sql);
	  
  echo "File uploaded successfully";
  } catch (Exception $e) {
  die('File did not upload: ' . $e->getMessage());
  }
    
    
function get_youtube_title($video_id){
     
    $html = 'https://www.googleapis.com/youtube/v3/videos?id='.$video_id.'&key=AIzaSyDwfKa06uJRUJFu52VkNz3G0AJM2RJv2lQ&part=snippet';
    // echo  "sf---".$html;die();
    $response = file_get_contents($html);
    $decoded = json_decode($response, true);
    foreach ($decoded['items'] as $items) {
         $title= $items['snippet']['title'];
         return $title;
    }
}




 //echo $school_id.$contentTitle.$contentType.$isPublic.$classId;die();
  
  
  ?>