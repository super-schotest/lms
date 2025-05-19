<?php
require "connection_erp.php";
$parentId = $_REQUEST["parent_id"];
$parentId = addslashes($parentId);
//$parentId = 'P01171331';
$pass = $_REQUEST["password"];
$pass = addslashes($pass);
//$pass = 'pankaj';
$encrypt = md5($pass);
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

if($school_id=='F683412134')
{
$sql = "select * from users where username = '".$parentId."' and password = '".$pass."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	$row = mysqli_fetch_array($result);

                $student_sql = "select * from students where id = '".$row['user_id']."'";
		$student_result = mysqli_query($con,$student_sql);	
		$student_row = mysqli_fetch_array($student_result);

                $detail_sql = "select * from student_session where student_id = '".$student_row['id']."'";
		$detail_result = mysqli_query($con,$detail_sql );	
		$detail_row = mysqli_fetch_array($detail_result);


array_push($response,
array('msg'=>'login_true',
'parent_name'=>$student_row['father_name'],
'student_id'=>$row['user_id'],
'class_id'=>$detail_row['class_id'],
'section_id'=>$detail_row['section_id'],
'session_id'=>$detail_row['session_id']

));
	
echo json_encode(array("erp_parent_login_result"=>$response));
}
 
	
else
	{
	
	array_push($response,
array('msg'=>'login_false'

));
	
echo json_encode(array("erp_parent_login_result"=>$response));
	
	}
}
else
	{
	
	array_push($response,
array('msg'=>'login_false'

));
	
echo json_encode(array("erp_parent_login_result"=>$response));
	
	}

mysqli_close($con);



?>