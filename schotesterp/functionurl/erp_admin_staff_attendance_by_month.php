<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$staff_type_id = $_REQUEST["staff_type_id"];
//$staff_type_id = '2';
$staff_id = $_REQUEST["staff_id"];
//$staff_id = '4';
//$school_session = $_REQUEST["school_session"];
//$school_session = '13';
$month = $_REQUEST["month"];
//$month = '08';
//$year = $_REQUEST["year"];
//$year = '2016';


$present_q="select * from  staff_attendance where staff_id = '".$staff_id."'  and MONTH(date) = '".$month."' and (staff_attendance_type_id ='1' or staff_attendance_type_id ='2')";
$present_result = mysqli_query($con,$present_q);
 $total_present= mysqli_num_rows($present_result);


$absent_q="select * from  staff_attendance where staff_id = '".$staff_id."' and MONTH(date) = '".$month."' and staff_attendance_type_id ='3'";
$absent_result = mysqli_query($con,$absent_q);
 $total_absent= mysqli_num_rows($absent_result);

$half_day_q="select * from  staff_attendance where staff_id = '".$staff_id."' and MONTH(date) = '".$month."' and staff_attendance_type_id ='4'";
$half_day_result = mysqli_query($con,$half_day_q);
 $total_half_day= mysqli_num_rows($half_day_result);

 $holiday_q="select * from  staff_attendance where staff_id = '".$staff_id."' and MONTH(date) = '".$month."'  and staff_attendance_type_id ='5'";
$holiday_result = mysqli_query($con,$holiday_q);
 $total_holiday= mysqli_num_rows($holiday_result);

$chart = array();

array_push($chart,
array('absent'=>$total_absent,
'present'=>$total_present,
'half_day'=>$total_half_day,
'holiday'=>$total_holiday
));


$sql = "select * from staff_attendance where staff_id = '".$staff_id."' and MONTH(date) = '".$month."' order by date desc ";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){


         $sql_type = "select * from  staff_attendance_type where id = '".$row['staff_attendance_type_id']."'";

         $result_type = mysqli_query($con,$sql_type);
         $row_type = mysqli_fetch_array($result_type);


		array_push($response,
array('attendance_date'=>date('d-M-Y',strtotime($row['date'])),
'attendance_status'=>$row_type['type']

));

	}


echo json_encode(
array("erp_attendance_result"=>$response,"erp_attendance_chart"=>$chart)

);
}
else {
  echo json_encode(
  array("erp_attendance_result"=>$response,"erp_attendance_chart"=>$chart)

  );
}

mysqli_close($con);




?>
