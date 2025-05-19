<?php
require "connection_erp.php";
$parentId = $_REQUEST["parent_id"];
$parentId = addslashes($parentId);
//$parentId = 'std4074';
$pass = $_REQUEST["password"];
$pass = addslashes($pass);
//$pass = 'baguar';
//$encrypt = md5($pass);
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';

$exam_base_url="http://kiranabazzar.in/"; //https://edu-experts.in/

$role='';


$sql = "select * from users where username = '".$parentId."' and password = '".$pass."' and is_active='yes'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	$row = mysqli_fetch_array($result);
	$role = $row['role'];
	if($role == 'parent')
	{

		$student_id=$row['user_id'];
		$student_sql = "select * from students where id = '".$student_id."'";
		$student_result = mysqli_query($con,$student_sql);
		$student_row = mysqli_fetch_array($student_result);

                $detail_sql = "select * from student_session where student_id = '".$student_row['id']."' order by id desc LIMIT 1";
		$detail_result = mysqli_query($con,$detail_sql );
		$detail_row = mysqli_fetch_array($detail_result);
array_push($response,
array('msg'=>'login_true',
'role'=>$role,
'parent_name'=>$student_row['father_name'],
'parent_pic'=>$student_row['father_pic'],
'parent_id'=>$row['id'],
'student_id'=>$row['user_id'],
'class_id'=>$detail_row['class_id'],
'section_id'=>$detail_row['section_id'],
'session_id'=>$detail_row['session_id'],
'student_session_id'=>$detail_row['id'],
'exam_base_url'=>$exam_base_url

));
	}

	if($role == 'student')
	{

		$student_id=$row['user_id'];
		$student_sql = "select * from students where id = '".$student_id."'";
		$student_result = mysqli_query($con,$student_sql);
		$student_row = mysqli_fetch_array($student_result);
		if($student_row['is_active']=='no')
		{
		array_push($response,
        	array('msg'=>'login disabled'
        	));
		echo json_encode(array("erp_parent_login_result"=>$response));
		}
		else{
		    
	

                $detail_sql = "select * from student_session where student_id = '".$student_row['id']."' order by id desc LIMIT 1";
		$detail_result = mysqli_query($con,$detail_sql );
		$detail_row = mysqli_fetch_array($detail_result);
array_push($response,
array('msg'=>'login_true',
'role'=>$role,
'student_name'=>$student_row['firstname']." ".$student_row['lastname'],
'student_pic'=>$student_row['image'],
'student_id'=>$row['user_id'],
'class_id'=>$detail_row['class_id'],
'section_id'=>$detail_row['section_id'],
'session_id'=>$detail_row['session_id'],
'student_session_id'=>$detail_row['id'],
'exam_base_url'=>$exam_base_url

));
echo json_encode(array("erp_parent_login_result"=>$response));die();
	}

	
	}

}

$sql = "select * from staff  where email = '".$parentId."' and app_password = '".$pass."'";
	$result = mysqli_query($con,$sql);
	$response = array();

if(mysqli_num_rows($result)>0)
{
	$row = mysqli_fetch_array($result);



		$staff_id=$row['id'];
		$role_sql = "select * from staff_roles where staff_id = '".$staff_id."'";
		$student_result = mysqli_query($con,$role_sql);
		$roll_row = mysqli_fetch_array($student_result);



    if($roll_row['role_id'] == '7' or $roll_row['role_id']=='1')
	{
		array_push($response,
		array('msg'=>'login_true',
		'role'=>'admin',
		'admin_id'=>$staff_id,
         'exam_base_url'=>$exam_base_url
		));
		echo json_encode(array("erp_parent_login_result"=>$response));die();
	}

    else if($roll_row['role_id'] == '2' )
	{
		array_push($response,
		array('msg'=>'login_true',
		'role'=>'teacher',
		'teacher_id'=>$staff_id,
		'teacher_name'=>$row['name'].' '.$row['surname'],
		'teacher_photo'=>$row['image'],
        'exam_base_url'=>$exam_base_url
		));
		echo json_encode(array("erp_parent_login_result"=>$response));die();
	}
	else if($roll_row['role_id'] == '103' )
	{
		array_push($response,
		array('msg'=>'login_true',
		'role'=>'driver',
		'driver_id'=>$staff_id,
		'driver_name'=>$row['name'].' '.$row['surname'],
		'driver_photo'=>$row['image'],
         'exam_base_url'=>$exam_base_url
		));
		echo json_encode(array("erp_parent_login_result"=>$response));die();
	}
	else
	{
		array_push($response,
		array('msg'=>'login_false'
		));
		echo json_encode(array("erp_parent_login_result"=>$response));die();
	}

}


	array_push($response,
	array('msg'=>'login_false'
	));
		echo json_encode(array("erp_parent_login_result"=>$response));

mysqli_close($con);

?>
