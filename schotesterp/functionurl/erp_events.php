<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from g_events where school_id = '".$school_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('event_name'=>$row['title'],
'event_content'=>$row['description'],
'event_place'=>$row['place'],
'event_for'=>$row['for_type'],
'event_date'=>$row['news_date']

));

	}


echo json_encode(array("erp_events_result"=>$response));
}
else {
echo json_encode(array("erp_events_result"=>$response));
}

mysqli_close($con);




?>
