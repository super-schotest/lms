<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$class_id = $_REQUEST["class_id"];
//$class_id = '4';

$sql = "select * from g_home_assignment where school_id = '".$school_id."' and class = '".$class_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){


		$sql2 = "select * from g_subject_master where id = '".$row['subject']."' and school_id = '".$school_id."'";

		$subject_name = mysqli_query($con,$sql2);
		$subject_row = mysqli_fetch_array($subject_name);


		$sql3 = "select * from g_session_master where id = '".$row['session']."' and school_id = '".$school_id."'";

        $session_name = mysqli_query($con,$sql3);
        $session_row = mysqli_fetch_array($session_name);

		array_push($response,
array('assignment_title'=>$row['title'],
'assignment_content'=>$row['description'],
'assignment_subject'=>$subject_row['subject'],
'assignment_session'=>$session_row['session'],
'assignment_date'=>$row['planner_date'],
'assignment_deadline'=>$row['deadline'],
'assignment_file_path'=>$row['pic']

));

	}


echo json_encode(array("erp_assignment_result"=>$response));
}
else {
echo json_encode(array("erp_assignment_result"=>$response));
}

mysqli_close($con);




?>
