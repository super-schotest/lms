<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_id"];
//$student_id = 'S10113317';
$session_id = $_REQUEST["session_id"];
//$session_id = '2';


$sql = "select * from fee_recipt where school_id = '".$school_id."' and admission_no = '".$student_id."' and session = '".$session_id."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){
		array_push($response,
array('receipt_no'=>$row['id'],
'amount_paid'=>$row['amount_payed'],
'due_amount'=>$row['due_amount'],
'discount'=>$row['total_disscount'],
'date'=>$row['date']

));

	}


echo json_encode(array("erp_account_array"=>$response));
}
else {
echo json_encode(array("erp_account_array"=>$response));
}

mysqli_close($con);




?>
