<?php
require "connection_erp.php";
$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412133';
$student_id = $_REQUEST["student_id"];
//$student_id = 'S10113317';
$receipt_no = $_REQUEST["receipt_no"];
//$receipt_no = '22';


$sql = "select * from fee_collection where school_id = '".$school_id."' and admission_no = '".$student_id."' and recipt_no = '".$receipt_no."'";

$result = mysqli_query($con,$sql);
$response = array();

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		$sql = "select * from g_feetype_master where school_id = '".$school_id."' and id = '".$row['fee_type']."'";
		$result_fee_type = mysqli_query($con,$sql);
		$row_fee_type = mysqli_fetch_array($result_fee_type);

		array_push($response,
array('fee_month'=>$row['month'],
'fee_type'=>$row_fee_type['fee_type'],
'fine'=>$row['fine'],
'discount'=>$row['discount'],
'fee_amount'=>$row['amount'],
'due_amount'=>$row['due_amount']

));

	}


echo json_encode(array("erp_account_detail_array"=>$response));
}
else {
echo json_encode(array("erp_account_detail_array"=>$response));
}


mysqli_close($con);




?>
