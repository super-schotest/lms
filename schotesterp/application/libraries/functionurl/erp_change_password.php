<?php

require "connection_erp.php";

$userId = $_REQUEST["user_id"];
//$userId = '1';
$userType = $_REQUEST["user_type"];
//$userType = 'parent';
$newPass = $_REQUEST["new_password"];
//$newPass = '1234';
$parentId = addslashes($parentId);
$pass = $_REQUEST["current_password"];
$pass = addslashes($pass);
//$pass = 'm2rcvd';
//$encrypt = md5($pass);
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';


$sql = "select * from users where user_id = '".$userId."' and password = '".$pass."'and role = '".$userType."'";


$result = mysqli_query($con,$sql);
$response = array();



if(mysqli_num_rows($result)>0)

{
    $querychange_passs="update users set password='".$newPass."' where user_id = '".$userId."' and role = '".$userType."'";
	$r= mysqli_query($con,$querychange_passs);
	 
	 if($r)
	 {
	
   array_push($response,
	array('status' =>'true',
	'msg'=>'Password Change Successfully'

	));
   }
   else{
	    array_push($response,
	array('status' =>'false',
	'msg'=>'Server Busy Try Again.'

	));
   
   }

}
else{
array_push($response,
array('status' =>'false',
'msg'=>'Old Password Does not Match'

));
	
}
               

echo json_encode(array("erp_change_password_array"=>$response));



mysqli_close($con);


?>