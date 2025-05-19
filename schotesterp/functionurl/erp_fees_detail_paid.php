<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$fees_deposit_id = $_REQUEST["fees_deposit_id"];
//$fees_deposit_id = '7';



 $sql = "select * from  student_fees_deposite where id = '".$fees_deposit_id."' ";

$result = mysqli_query($con,$sql);
$response = array();
$payment_detail = array();


if(mysqli_num_rows($result)>0)
{
while($row = mysqli_fetch_array($result)){


		$payment_detail=json_decode($row['amount_detail']);

		foreach($payment_detail as $value){

			array_push($response,
array('payment_id'=>$fees_deposit_id.'/'.$value->inv_no,
'payment_mode'=>$value->payment_mode,
'payment_date'=>$value->date,
'payment_discount'=>$value->amount_discount,
'payment_fine'=>$value->amount_fine,
'payment_paid'=>$value->amount


));
		}



}

echo json_encode(
array("erp_fees_detail_paid_array"=>$response)
);
}
else {
  echo json_encode(
  array("erp_fees_detail_paid_array"=>$response)
  );
}
mysqli_close($con);




?>
