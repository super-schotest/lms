<?php 
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
$class_id = $_REQUEST['class_id'];
$section_id = $_REQUEST['section_id'];
$month = $_REQUEST['month_id'];
$fee_head = $_REQUEST['fees_head_id'];
$session = $_REQUEST["session_id"];


$fee_txn_detail=array();
$fee_txn_total=array();
	
     
$feeList = get_collection_list_by_head_month($fee_head,$month,$class_id,$section_id,$session); 
$sum=0;
 while($value=mysqli_fetch_array($feeList))
{
                     $sum=$sum+$value['paid'];
                     array_push($fee_txn_detail,

									array('name'=>$value['firstname']." ".$value['lastname'],					
										  'head'=>$value['type'],					
										  'date'=>date("d-m-Y",strtotime($value['payment_date'])),							  				
										  'amount'=>$value['paid'],
										  'invoice'=>$value['invoice_id'],	
										  'payment_mode'=>$value['payment_mode'],					
										  	
										 			
										 
					
					 ));
}
                      array_push($fee_txn_total,
					  array('total'=>$sum
					));
					
echo json_encode(array("fee_txn_detail"=>$fee_txn_detail,"fee_txn_total"=>$fee_txn_total));

//+++++===================== Method======================================================================================
       function get_collection_list_by_head_month($fee_head,$month,$class_id,$section_id,$session) {
		   
		require "connection_erp.php";
		   
		$session_id=$session;
		if($fee_head=="all" and $month=="all")
		{
			
         $sql = "SELECT a.*,b.firstname,b.lastname ,c.type FROM `new_fee_deposit` a ,students b , feetype c ,  student_session d  WHERE  a.student_id=b.id and a.session_id='$session_id' and a.fee_type=c.id  and a.student_session_id=d.id and d.class_id='$class_id' and d.section_id='$section_id' order by a.payment_date";
		}
		
		if($fee_head!="all" and $month!="all")
		{
		  $sql = "SELECT a.*,b.firstname,b.lastname ,c.type FROM `new_fee_deposit` a ,students b , feetype c ,  student_session d  WHERE  a.student_id=b.id and a.session_id='$session_id' and a.fee_type=c.id and a.fee_type='$fee_head' and a.month='$month'  and a.student_session_id=d.id and d.class_id='$class_id' and d.section_id='$section_id' order by a.payment_date";	
		}
		
		if($fee_head=="all" and $month!="all")
		{
			$sql = "SELECT a.*,b.firstname,b.lastname ,c.type FROM `new_fee_deposit` a ,students b , feetype c ,  student_session d  WHERE  a.student_id=b.id and a.session_id='$session_id' and a.fee_type=c.id and a.month='$month' and  a.student_session_id=d.id and d.class_id='$class_id' and d.section_id='$section_id' order by a.payment_date";	
		}
		
		if($fee_head!="all" and $month=="all")
		{
			  $sql = "SELECT a.*,b.firstname,b.lastname ,c.type FROM `new_fee_deposit` a ,students b , feetype c ,  student_session d  WHERE  a.student_id=b.id and a.session_id='$session_id' and a.fee_type=c.id and a.fee_type='$fee_head' and a.student_session_id=d.id and d.class_id='$class_id' and d.section_id='$section_id' order by a.payment_date";
		}
		
	
       return  $result = mysqli_query($con,$sql); 
        
    }
			

               
            

       
   