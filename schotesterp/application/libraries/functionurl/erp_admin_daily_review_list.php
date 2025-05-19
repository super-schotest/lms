<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$dateFrom = $_REQUEST["from_date"];
//$dateFrom = '2018-06-04';
$dateTo = $_REQUEST["to_date"];
//$dateTo = '2019-01-31';

$class_id = $_REQUEST["class_id"];
$subject_id = $_REQUEST["subject_id"];
$section_id = $_REQUEST["section_id"];
$teacher_id = $_REQUEST["teacher_id"];

//$class_id = '19';
//$subject_id = '5';
//$section_id = '2';
// $teacher_id = '4';
//$review_id = 'all';
//$dateTo = '2018-08-11';

$response = array();
$txn_total=array();
if($teacher_id=='all' and $subject_id=='all')
{
    $sqlf = "select a.*,b.image from review_list a , students b where a.type='daily' and a.class_id='$class_id' and a.section_id='$section_id' and a.user_id=b.id  and a.date_time BETWEEN '$dateFrom' AND '$dateTo' ";
}
elseif($teacher_id=='all' and $subject_id!='all')

{
     $sqlf = "select a.*,b.image from review_list a , students b where a.type='daily' and a.class_id='$class_id' and a.section_id='$section_id' and  a.subject_id='$subject_id'  and a.user_id=b.id   and a.date_time BETWEEN '$dateFrom' AND '$dateTo' ";
}
elseif($teacher_id!='all' and $subject_id!='all')

{
     $sqlf = "select a.*,b.image from review_list a , students b where a.type='daily' and a.class_id='$class_id' and a.section_id='$section_id' and  a.subject_id='$subject_id' and  a.teacher_id='$teacher_id'  and a.user_id=b.id   and a.date_time BETWEEN '$dateFrom' AND '$dateTo' "; 
}



   $result = mysqli_query($con,$sqlf);


$rating=0;
$count=0;

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		
	$sql_head = "select * from staff where id = '".$row['teacher_id']."'";
	$result_head = mysqli_query($con,$sql_head);
	$row_head = mysqli_fetch_array($result_head);
		
	$rating=$rating+$row['rating'];
	$count++;
		array_push($response,
array('subject_name'=>$row_head['name']." ".$row_head['surname'],
'rating'=>$row['rating'],
'feedback'=>$row['feedback'],
'review_by'=>$row['user_name'],
'image'=>$row['image'],
'review_date'=>date("d-m-Y h:i a",strtotime($row['date_time']))


));
	
}
}
	$rating=$rating/$count;
	$rating=round($rating,2);
	 array_push($txn_total,
					  array('overall_rating'=>$rating,
					  'overall_rating_total'=>$count
					));
    


	
	
echo json_encode(array("daily_review_array"=>$response,"daily_overall_review_array"=>$txn_total));

 
	
mysqli_close($con);




?>