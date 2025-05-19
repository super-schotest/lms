<?php
require "connection_erp.php";
$teacherId = $_REQUEST["teacher_id"]; 
$teacherId=addslashes($teacherId);
//$teacherId = 'E12313316';
$pass = $_REQUEST["password"];
$pass=addslashes($pass);
//$pass = 'E12313316';
$encrypt = md5($pass);
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

if($school_id=='F683412134')
{
$sql = "select * from users where username = '".$teacherId."' and password = '".$pass."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	$row = mysqli_fetch_array($result);

                $teacher_sql = "select * from teachers where id = '".$row['user_id']."'";
		$teacher_result = mysqli_query($con,$teacher_sql);	
		$teacher_row = mysqli_fetch_array($teacher_result);

               

array_push($response,
array('msg'=>'login_true',
'teacher_id'=>$row['user_id'],
'teacher_name'=>$teacher_row['name'],
'teacher_photo'=>$teacher_row['image']

));
	
echo json_encode(array("erp_teacher_login_result"=>$response));
}
 
	
else
	{
	
	array_push($response,
array('msg'=>'login_false'

));
	
echo json_encode(array("erp_teacher_login_result"=>$response));
	
	}
}
else
	{
	
	array_push($response,
array('msg'=>'login_false'

));
	
echo json_encode(array("erp_teacher_login_result"=>$response));
	
	}

mysqli_close($con);




?>