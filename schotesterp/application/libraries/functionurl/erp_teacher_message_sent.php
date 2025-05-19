<?php
require "connection_erp.php";

//echo "under maintananance"; die();

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$title = addslashes($_REQUEST["message_title"]);
//$title = 'class wise';
$message = addslashes($_REQUEST["message"]);
//$message = 'test message';
$is_group = $_REQUEST["is_group"];
//$is_group = '0';
$is_individual = $_REQUEST["is_individual"];
//$is_individual = '0';
$is_class = $_REQUEST["is_class"];
//$is_class = '1';
$user_id = $_REQUEST["user_id"];
//$user_id = '';
$group_list = $_REQUEST["group_list"];
//$group_list = '';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';
$session_id = $_REQUEST["session_id"];
//$session_id = '1';
$send_type = $_REQUEST["send_type"];
//$send_type = 'teacher';

$user_list = array();

$group_list = ltrim($group_list,'[');

$group_list = rtrim($group_list,']');

$group_list_array = explode(',',$group_list);

if($is_group == 1){

$sql = "insert into messages set title = '$title',message = '$message',send_sms = '1',is_group = '$is_group',is_individual = '$is_individual',is_class = '$is_class',group_list = '$group_list'
										  ";
					$result = mysqli_query($con,$sql);
					
					if(in_array('"2"',$group_list_array))
					{
						$sql_teacher = "select * from staff";
	                    $teach_qq_result = mysqli_query($con,$sql_teacher);
						while($teacher_group_row=mysqli_fetch_array($teach_qq_result))
						{
						 send_sms($teacher_group_row['contact_no'],$message,$sender_id);
						}
						
					}
					if(in_array('"student"',$group_list_array))
					{
						$sql_student = "select a.* ,b.session_id from students a, student_session b  where a.id = b.student_id and b.session_id='$session_id'" ;
						
	                    $stu_qq_result = mysqli_query($con,$sql_student);
						while($student_group_row=mysqli_fetch_array($stu_qq_result))
						{
						 send_sms($student_group_row['mobileno'],$message,$sender_id);
						}
						
					}
					if(in_array('"3"',$group_list_array))
					{
						$sql_accountant = "select * from staff";
	                    $account_qq_result = mysqli_query($con,$sql_accountant);
						while($accountant_group_row=mysqli_fetch_array($account_qq_result))
						{
						 send_sms($accountant_group_row['contact_no'],$message,$sender_id);
						}
						
					}
					if(in_array('"4"',$group_list_array))
					{
						$sql_librarians = "select * from staff";
	                    $librarians_qq_result = mysqli_query($con,$sql_librarians);
						while($librarians_group_row=mysqli_fetch_array($librarians_qq_result))
						{
						 send_sms($librarians_group_row['contact_no'],$message,$sender_id);
						}
						
					}
					if(in_array('"6"',$group_list_array))
					{
						$sql_receptionist = "select * from staff";
	                    $receptionist_qq_result = mysqli_query($con,$sql_receptionist);
						while($receptionist_group_row=mysqli_fetch_array($receptionist_qq_result))
						{
						 send_sms($receptionist_group_row['contact_no'],$message,$sender_id);
						}
						
					}
}
if($is_individual == 1)
{

	if($send_type == 'student')
	{
	    //$student_id_and_attendance = '{0=1,1=2}';
	     $user_id=ltrim($user_id,"{");
         $user_id=rtrim($user_id,"}");
         $student_id=explode(",",$user_id);
         for($i=0;$i<count($student_id);$i++)
        {
            $student_id_q=explode("=",$student_id[$i]);
            $id=$student_id_q[1];
            $sql = "select a.* ,b.session_id from students a, student_session b  where a.id = b.student_id and b.session_id='$session_id' and a.id = '$id'";
            $stu_q_result = mysqli_query($con,$sql);
        	if(mysqli_num_rows($stu_q_result)>0)
             {
        
        	$row_student = mysqli_fetch_array($stu_q_result);
        
             send_sms($row_student['mobileno'],$message,$sender_id);
             
        		array_push($user_list,array(
        		'category' => 'student',
        		'user_id' => $row_student['id'],
        		'email' => $row_student['email'],
        		'mobileno' => $row_student['mobileno']
        		));

            $user_array = json_encode($user_list);
            }
        }
        
        
         $sql = "insert into messages set title = '$title',message = '$message',send_sms = '1',is_group = '$is_group',is_individual = '$is_individual',is_class = '$is_class',user_list = '$user_array'";
		  $result = mysqli_query($con,$sql);
	}
	


    if($send_type == 'staff'){
        
    $user_id=ltrim($user_id,"{");
         $user_id=rtrim($user_id,"}");
         $staff_id=explode(",",$user_id);
         for($i=0;$i<count($staff_id);$i++)
        {
            $staff_id_q=explode("=",$staff_id[$i]);
            $id=$staff_id_q[1];    

    $sql = "select * from staff where id = '$id'";
	 $teach_q_result = mysqli_query($con,$sql);
	if(mysqli_num_rows($teach_q_result)>0)
     {

	$row_teacher = mysqli_fetch_array($teach_q_result);

    send_sms($row_teacher['contact_no'],$message,$sender_id);
    
    
		array_push($user_list,array(
		'category' => 'staff',
		'user_id' => $row_teacher['id'],
		'email' => $row_teacher['email'],
		'mobileno' => $row_teacher['contact_no']
		));

    $user_array = json_encode($user_list);


   
	}
        }
        
     $sql = "insert into messages set title = '$title',message = '$message',send_sms = '1',is_group = '$is_group',is_individual = '$is_individual',is_class = '$is_class',user_list = '$user_array'";
	$result = mysqli_query($con,$sql);
}
}

   if($is_class == 1)
   {

   if($section_id!='')
   {
    $sql = "select a.* ,b.class_id,b.section_id from students a, student_session b  where a.id = b.student_id and b.session_id = '$session_id' and b.class_id='$class_id' and b.section_id='$section_id'";
   }
   else{
	  $sql = "select a.* ,b.class_id from students a, student_session b  where a.id = b.student_id and b.session_id = '$session_id' and b.class_id='$class_id'";

   }

	 $stu_q_result = mysqli_query($con,$sql);
	if(mysqli_num_rows($stu_q_result)>0)
     {

	while($row_student = mysqli_fetch_array($stu_q_result))
	{
	    
     send_sms($row_student['mobileno'],$message,$sender_id);
     
	 
		array_push($user_list,array(

		'user_id' => $row_student['id'],
		'email' => $row_student['email'],
		'mobileno' => $row_student['mobileno']
		));
	 }
     $user_array = json_encode($user_list);


$sql = "insert into messages set title = '$title',message = '$message',send_sms = '1',is_group = '$is_group',
                                          is_individual = '$is_individual',is_class = '$is_class',user_list = '$user_array'
										  ";
					$result = mysqli_query($con,$sql);
}
   }

$response = array();

	if($result)
	{
		array_push($response,array(
		'upload_status' => 'true'
		));

	}
	else{

	 array_push($response,array(
		'upload_status' => 'false'
		));
	}
	echo json_encode(array("erp_teacher_message_sent_array"=>$response));



mysqli_close($con);



function send_sms($send_to,$msg,$sender_id) {

		// file_put_contents($send_to.'.txt',"inside");
		// echo "zx";die();
		    $username="safvisalman";
		    $Password="9889234979";//Check pw
			//$msg=str_ireplace('<p>','',$msg);
			$msg=strip_tags($msg);

			//$find = array("&nbsp;","<p>","</p>","<b>","</b>","<br>","</br>");


			//$msg=str_replace($find,'',$msg);
		    //Getting form data
			//echo $msg;die();
			$sender =$sender_id;
			$number=$send_to;
			//$message=$_POST['message'];
			$priority='ndnd';
			$stype='normal';
			//$bal="+56Rs";
		   $message=urlencode($msg);



		   if(strlen($send_to)==10)
		   {

		        $var="username=".$username."&password=".$Password."&senderid=".$sender."&route=2&number=".$number."&message=".$message."";
				$curl=curl_init('http://weberleads.in/http-jsonapi.php?'.$var);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
				$response=curl_exec($curl);

				curl_close($curl);
				//file_put_contents($send_to.'.txt',$response);
		   }


			  // echo $response;

       /*$username = "safvisalman@gmail.com";
		$hash = "4583450045d1eb446860d00b66f593d440d0812230842aad148da05b0acc1136";

		// Config variables. Consult http://api.textlocal.in/docs for more info.
		$test = "1"; //1 means in testing mode credit not deducting

		// Data for text message. This is the text message data.
		$sender = "TXTLCL"; // This is who the message appears to be from.
		$numbers = $send_to; // A single number or a comma-seperated list of numbers
		$message = strip_tags($msg);

		// 612 chars or less
		// A single number or a comma-seperated list of numbers
		$message = urlencode($message);
		//file_put_contents('asddddddddddddddasdas.txt',$message);die();

		$data = "username=".$username."&hash=".$hash."&message=".$message."&sender=".$sender."&numbers=".$numbers."&test=".$test;
		$ch = curl_init('http://api.textlocal.in/send/?');
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$result = curl_exec($ch); // This is the result from the API
		//print_r($result);
		curl_close($ch);
		file_put_contents($send_to.'.txt',print_r($result,true));*/

	   }


?>