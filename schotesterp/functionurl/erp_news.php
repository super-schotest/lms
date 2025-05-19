<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$sql = "select * from g_news where school_id = '".$school_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('news_title'=>$row['title'],
'news_content'=>$row['description'],
'news_for'=>$row['for_type'],
'news_date'=>$row['news_date']

));

	}


echo json_encode(array("erp_news_result"=>$response));
}
else {
echo json_encode(array("erp_news_result"=>$response));
}

mysqli_close($con);




?>
