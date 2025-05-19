<?php 
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$date_from = $_REQUEST["date_from"];
//$dateFrom = '2018-06-04';
$date_to = $_REQUEST["date_to"];
//$dateTo = '2018-06-04';
$session= $_REQUEST["session_id"];

$fee_txn_detail=array();
$fee_txn_total=array();


$feeList = get_txn_list_between_date($date_from, $date_to,$session);

 $sum=0;
 while($value=mysqli_fetch_array($feeList))
{
                     $sum=$sum+$value['paid'];
                     array_push($fee_txn_detail,

									array('name'=>$value['firstname']." ".$value['lastname'],					
										  'head'=>$value['type'],					
										  'date'=>date("d-m-Y",strtotime($value['payment_date'])),										  				
										  'amount'=>$value['paid']			
										 
					
					 ));
}
                      array_push($fee_txn_total,
					  array('total'=>$sum
					));
					
echo json_encode(array("fee_txn_detail"=>$fee_txn_detail,"fee_txn_total"=>$fee_txn_total));

function get_txn_list_between_date($date_from,$date_to,$sesion) {
	
	require "connection_erp.php";
	
		$session_id=$sesion;
        $sql = "SELECT a.*,b.firstname,b.lastname ,c.type FROM `new_fee_deposit` a ,students b , feetype c WHERE  a.student_id=b.id and a.session_id='$session_id' and a.fee_type=c.id  and a.`payment_date` BETWEEN '$date_from' AND '$date_to'  order by payment_date";
      return  $result = mysqli_query($con,$sql); 
		 
		//echo "<pre>"; print_r($result); echo "<pre>";die();
        
    }
