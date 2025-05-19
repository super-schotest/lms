<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$dateFrom = $_REQUEST["from_date"];
//$dateFrom = '2018-06-04';
$dateTo = $_REQUEST["to_date"];
//$dateTo = '2019-01-22';

$review_id = $_REQUEST["review_id"];
//$review_id = 'all';
//$dateTo = '2018-08-11';

$response = array();
$txn_total=array();
if($review_id=='all')
{
    $sqlf = "select *   from review_list  where type='general'   and date_time BETWEEN '$dateFrom' AND '$dateTo' ";
}
else
{
    $sqlf = "select * from review_list  where type='general' and review_id='$review_id'   and date_time BETWEEN '$dateFrom' AND '$dateTo' ";
}

   $result = mysqli_query($con,$sqlf);


$rating=0;
$count=0;

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		
		$sql_head = "select father_pic from students where parent_id = '".$row['user_id']."'";
		$result_head = mysqli_query($con,$sql_head);
		$row_head = mysqli_fetch_array($result_head);
		
	$rating=$rating+$row['rating'];
	$count++;
		array_push($response,
        array('review_type'=>$row['review_name'],
        'rating'=>$row['rating'],
        'review_by'=>$row['user_name'],
        'image'=>$row_head['father_pic'],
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
    


	
	
echo json_encode(array("general_review_array"=>$response,"general_overall_review_array"=>$txn_total));

 
	
mysqli_close($con);




?>