<?php 
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
$student_session_id = $_REQUEST["student_session_id"];
$payment_detail=array();
$payment_detail_history =array();

$sql = "SELECT a.*, sum(a.paid) as total ,b.month as month_name FROM new_fee_deposit a,month b WHERE  student_session_id='$student_session_id' and a.month=b.id GROUP BY a.month ORDER BY id DESC";
 $result = mysqli_query($con,$sql); 
 $sum=0;
 while($value=mysqli_fetch_array($result))
{
 $sum=$sum+$value['total'];
                     array_push($payment_detail,

									array('payment_invoice'=>$value['invoice_id'],					
										  'payment_month'=>$value['month_name'],					
										  'payment_date'=>date('d-m-Y',strtotime($value['payment_date'])),										  				
										  'payment_amount'=>$value['total']			
										 
					
					 ));
					 
					 
}
array_push($payment_detail_history,
                 
				 array(
				 'payment_total'=>$sum
				 
				 ));
echo json_encode(array("erp_payment_history_array"=>$payment_detail,"erp_payment_history_total_array"=>$payment_detail_history));

?>
