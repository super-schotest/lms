<?php
require "connection_erp.php";
date_default_timezone_set("Asia/Kolkata");

//$school_id = $_REQUEST["school_id"];
$school_id = 'vbpsc';



$today=date("Y-m-d");
$response = array();
$attendance_date_time=date("Y-m-d H:i:s");
$attendance=3;


  $all_staff_q = "select * from staff";
	$all_staff_d = mysqli_query($con,$all_staff_q);



	while($staff_rows = mysqli_fetch_array($all_staff_d)){


		$today_attendance_q = "select a.* , b.type  from  test_staff_attendance a, staff_attendance_type b where a.staff_attendance_type_id=b.id and  staff_id = '".$staff_rows['id']."' and date='$today'";
		$today_attendance_d = mysqli_query($con,$today_attendance_q);
		//echo mysqli_num_rows( $result_select);die();

	  $today_attendance =  mysqli_num_rows( $today_attendance_d); // if greater than 0 attendance already exist;

		  if($today_attendance==0){

				 $sql = "insert into  test_staff_attendance set date = '".$today."' , staff_id = '".$staff_rows['id']."'  , staff_attendance_type_id = '".$attendance."' ,created_at= '".$attendance_date_time."'";
				 $result = mysqli_query($con,$sql);
			}

		}




mysqli_close($con);





?>
