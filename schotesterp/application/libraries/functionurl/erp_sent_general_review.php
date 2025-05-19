<?php

require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$review_id_and_rating = $_REQUEST["review_id_and_rating"];
//$review_id_and_rating = '{0=1-4,1=2-3}';
$user_id = $_REQUEST["user_id"];
//$user_id = '4';
$user_type = $_REQUEST["user_type"];
//$user_type = 'Parent';
$type = $_REQUEST["type"];
//$type = 'general';
$user_name = $_REQUEST["user_name"];
//$user_name = 'Ravi';
$school_session = $_REQUEST["school_session"];
//$school_session = '13';
$student_session = $_REQUEST["student_session"];
//$student_session = '12';
$class_id = $_REQUEST["class_id"];
//$class_id = '6';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';


$date = date('Y-m-d');
$time = date('H:i:s');
//$date = date("Y-m-d H:i:s", strtotime('+19800 seconds',strtotime($date)));die();
$month = date('m');
$year = date('Y');


 $review_id_and_rating=ltrim($review_id_and_rating,"{");
 $review_id_and_rating=rtrim($review_id_and_rating,"}");
 $review_id_rating=explode(",",$review_id_and_rating);
 
 $review_id;
 $rating;
 $result=false;
 for($i=0;$i<count($review_id_rating);$i++)
 {
	  $review_id_rating_q=explode("=",$review_id_rating[$i]);
	  $review_id_rating_q=explode("-",$review_id_rating_q[1]);
	  $review_id = $review_id_rating_q[0];
	  $rating = $review_id_rating_q[1]; 
	  $sql_name="select review_name from review_master where id='$review_id'";
	  $result_name = mysqli_query($con,$sql_name);
	  $result_name=mysqli_fetch_array($result_name);
      $result_name = $result_name['review_name'];
	  $sql = "insert into review_list set type = '$type',rating = '$rating',feedback = '',subject_name = '',session = '$school_session',review_id = '$review_id',review_name = '$result_name',user_type = '$user_type',user_id = '$user_id',user_name = '$user_name',stu_session_id = '$student_session',class_id = '$class_id',section_id = '$section_id',subject_id = '',month = '$month',year = '$year'";
	  $result = mysqli_query($con,$sql);
 }


$response = array();


	if($result)
	{
		array_push($response,array(
		'msg' => 'true'
		));
		
	}
	else{
	 
	 array_push($response,array(
		'msg' => 'false'
		));
	}
	mysqli_close($con);
	echo json_encode(array("send_general_review_array"=>$response));




?>