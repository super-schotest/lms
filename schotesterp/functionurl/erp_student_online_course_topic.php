<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '35';
$subject_id = $_REQUEST["subject_id"];
//$subject_id = '35';
$chapter_id = $_REQUEST["chapter_id"];
//$chapter_id = '35';

$sql = "SELECT * FROM digital_content where class_id = '".$class_id."' and subject_id = '".$subject_id."' and chapter_id = '".$chapter_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{

	while($row = mysqli_fetch_array($result)){

    $video_id = get_youtube_id_from_url($row['youtube_link']);

array_push($response,
array('topic'=>preg_replace('/[^a-zA-Z0-9_ -<>]/s','',$row['topic_name']),
'video_id'=>$video_id,
'date'=>date("d-m-Y h:i a",strtotime($row['date_time']))

));

}

echo json_encode(array("online_course_topic_array"=>$response));

}
else {
echo json_encode(array("online_course_topic_array"=>$response));
}

function get_youtube_id_from_url($url)
{
    if (stristr($url,'youtu.be/'))
        {preg_match('/(https:|http:|)(\/\/www\.|\/\/|)(.*?)\/(.{11})/i', $url, $final_ID); return $final_ID[4]; }
    else
        {@preg_match('/(https:|http:|):(\/\/www\.|\/\/|)(.*?)\/(embed\/|watch.*?v=|)([a-z_A-Z0-9\-]{11})/i', $url, $IDD); return $IDD[5]; }
}

mysqli_close($con);

?>
