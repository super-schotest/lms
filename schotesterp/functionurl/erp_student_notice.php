<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_id"];
//$student_id = '1';

$sql = "select * from send_notification where visible_student = 'Yes'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		$sql_notice = "select * from read_notification where notification_id='".$row['id']."' and student_id = '".$student_id."'";
        $result_notice = mysqli_num_rows(mysqli_query($con,$sql_notice));
		if($result_notice>0)
		{
		array_push($response,
array('notice_title'=>$row['title'],
'notice_content'=>$row['message'],
'notice_date'=>$row['publish_date'],
'notice_id'=>$row['id'],
'read_status'=>'1'

));
		}
		else
		{
			array_push($response,
array('notice_title'=>$row['title'],
'notice_content'=>$row['message'],
'notice_date'=>$row['publish_date'],
'notice_id'=>$row['id'],
'read_status'=>'0'

));
		}



	}


echo json_encode(array("erp_notice_array"=>$response));

}
else {
echo json_encode(array("erp_notice_array"=>$response));
}
mysqli_close($con);


?>
