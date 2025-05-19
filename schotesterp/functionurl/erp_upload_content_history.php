<?php

require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';

$sql = "select * from contents order by id desc";


$result = mysqli_query($con,$sql);

$response = array();



if(mysqli_num_rows($result)>0)

{

	while($row = mysqli_fetch_array($result)){

	    $sql_class = "select * from classes where id = '".$row['class_id']."'";
		$result_class = mysqli_query($con,$sql_class);
		$row_class = mysqli_fetch_array($result_class);


		array_push($response,

array('file_title'=>$row['title'],
'file_type'=>$row['type'],
'file_date'=>$row['date'],
'class'=>$row_class['class']


));



	}

echo json_encode(array("erp_upload_content_history_array"=>$response));

}

else {
	echo json_encode(array("erp_upload_content_history_array"=>$response));
}

mysqli_close($con);









?>
