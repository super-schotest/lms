<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$dateFrom = $_REQUEST["date_from"];
//$dateFrom = '2018-06-04';
$dateTo = $_REQUEST["date_to"];
//$dateTo = '2018-06-04';



$sqlf = "select * from expenses where date BETWEEN '$dateFrom' AND '$dateTo' ";

$result = mysqli_query($con,$sqlf);
$response = array();
$txn_total=array();

$sum=0;

if(mysqli_num_rows($result)>0)
{
	while($row = mysqli_fetch_array($result)){

		$sql_head = "select * from expense_head where id = '".$row['exp_head_id']."'";
		$result_head = mysqli_query($con,$sql_head);
		$row_head = mysqli_fetch_array($result_head);

		$sum=$sum+$row['amount'];
		array_push($response,
array('expense_date'=>$row['date'],
'expense_head'=>$row_head['exp_category'],
'expense_name'=>$row['name'],
'expense_amount'=>$row['amount']

));

	}
	array_push($txn_total,
					  array('total'=>$sum
					));


echo json_encode(array("erp_admin_expense_report_array"=>$response,"expense_txn_total"=>$txn_total));
}
else {
	echo json_encode(array("erp_admin_expense_report_array"=>$response,"expense_txn_total"=>$txn_total));
}


mysqli_close($con);




?>
