<?php

//echo "<pre>";
//print_r(max($fees_session_grp_array));
//print_r($student_due_fee);
//print_r($record);
//print_r($feearray);
//print_r($student);
//echo $student_due_fee[0]->fee_session_group_id;
//echo "</pre>";

$sizeof= sizeof($feearray);
$fee_month_string='';


for($size=0;$size<$sizeof;$size++)
{
	$fee_month_string=$fee_month_string.$feearray[$size]->name.',';
}
//echo $fee_month_string;die();


                                       
									$max_selected_value =max($fees_session_grp_array);  
									$i=-1;
									$fee_type_amount_add=0;	
									$total_single_fees	=0;							
                                    $fee_head_array_sum=array();
									$stuloop=1;

 									 foreach ($feetypeList as $key => $feetypevalue) 
									 {//==============feetype list---------
									//echo $stuloop++; correct 5
									//echo  $feetypevalue['id'];	
									$i=-1;
									
									$total_single_fees	=0;	
									
									 foreach ($student_due_fee as $key => $fee)
									 {
									 ++$i;
									 //echo $stuloop++; correct 15
									
									if(in_array($student_due_fee[$i]->fee_session_group_id, $fees_session_grp_array))
									{	
										// echo $stuloop++;  correct 15	
							
									  foreach ($fee->fees as $fee_key => $fee_value) 
									  {
										  /* echo $stuloop++;
										   
										   echo $fee_value->type;
										   echo "<br>";*/ //correct
										   
										  
									 
										 /* echo $stuloop++;
										   
										   echo $fee_value->type;
										   echo "<br>";*/
										  
										  if($fee_value->feetype_id==$feetypevalue['id'])
										  {
											
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
											$single_fees=0;
											$fine_take=0;
											
											/* echo $stuloop++;
										   
										   echo $fee_value->type;
										   echo "<br>";*/  // correct
											
											
											
											//echo "<pre>";print_r($student_due_fee);echo "</pre>";die();
                                            
											if($fee_value->is_one_time=='no')
											{  
 											if ($fee_value->is_transport=='yes' && $fee_value->is_previous_dues=='no') {
                                               $single_fees= $student['fare'];
                                            }
											if ($fee_value->is_transport=='no' && $fee_value->is_previous_dues=='no') {
                                               $single_fees= $fee_value->amount;
                                            }
											if ($fee_value->is_previous_dues=='yes' && $fee_value->is_transport=='no') {
                                               $single_fees= $student['previous_dues'];
                                            }
											if ($fee_value->is_previous_dues=='no' && $fee_value->is_transport=='no') {
                                               $single_fees= $fee_value->amount;
                                            }
											
											}//------------------end is one time no
                                    
									
					//--=======================================For one time fees===========================
									if($fee_value->is_one_time=='yes')
									{ 
								//echo "cc";die();
									$current_year = date('Y');
									if(strtotime($student['admission_date'])>strtotime($current_year.'-'.'01-01'))
									{//----------------- for one time payment only
										  
 											if ($fee_value->is_transport=='yes') {
                                               $single_fees= $student['fare'];
                                            }
											if ($fee_value->is_transport=='no') {
                                               $single_fees= $fee_value->amount;
                                            }
											
											
									 }
									} //-----------end is one time 
									$total_single_fees=$total_single_fees+$single_fees;
									 
									
									  }
									  
									 }//-----end cal bracket 
									
			                                 
		                        //echo $single_balance_amount."<br>";
						
		                            }
									}
									 $fee_head_array_sum[]=  $feetypevalue['code']."*****". $total_single_fees;
									 }// end fee type for loop
                                 
								/* print_r($fee_head_array_sum);  
								die();*/
								
								
								
								
								   

                                    $total_amount = 0;
                                    $total_deposite_amount = 0;
                                    $total_fine_amount = 0;
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
									$i=-1;
									$previous_month_ballance=0.00;
									
									$gt_amount=0;
									$gt_discount=0;
									$gt_fine=0;
									$gt_payble_amount=0;
									$gt_paid_amount=0;
									$gt_balance=0;
									$gt_previous_dues=0.00;
									$paymentmode='';
									$description='';
									$invoice='';
									
									$fee_head_array=array();
									$p_balance_array=array();
									
									
                                //echo "<pre>";print_r($student_due_fee);echo "</pre>";die();
                                    foreach ($student_due_fee as $key => $fee) {
									++$i;
									
									if(in_array($student_due_fee[$i]->fee_session_group_id, $fees_session_grp_array))
									{	
									//echo "max selected value".	$student_due_fee[$i]->fee_session_group_id;	
												
							//echo "<pre>";print_r($student_due_fee[$i]->due_date);echo "</pre>";die();
									 
									 
		//==!!!!!!!!!!!!!!!!!!!!!-----------Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========
		//==!!!!!!!!!!!!!!!!!!!!!-----------Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========
		//==!!!!!!!!!!!!!!!!!!!!!-----------Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========
		//==!!!!!!!!!!!!!!!!!!!!!-----------Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========
		//==!!!!!!!!!!!!!!!!!!!!!-----------Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========
		//==!!!!!!!!!!!!!!!!!!!!!-----------Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========
		//==!!!!!!!!!!!!!!!!!!!!!-----------Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========
									 $total_single_fees=0;
									 $single_payble_amount=0;
									 $single_payment_date='';
									 $total_discount_amount_on_single_group=0;
									 $single_balance_amount=0;							
									 
									 $total_fee_collected=0;
									 $total_discount_colected=0;
									 $total_fine_collected=0;
									 
									  foreach ($fee->fees as $fee_key => $fee_value) 
									  {
									 					  
											
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
											$single_fees=0;
											$fine_take=0;
											
											
											//$fine_difference=strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))
											
											
											if(empty($fee_value->amount_detail))//-------fine calculation
											{
											 $date1=date_create($student_due_fee[$i]->due_date);
											 $date2=date_create(date('Y-m-d'));
											
											
											 $diff=date_diff($date1,$date2);
											 $fine_difference= $diff->format("%R%a");
											
												if($fine_difference>0)
												{
													$fee_fine=$fine_difference*$student_due_fee[$i]->fine;
												}
											
											}
											
											if(!empty($fee_value->amount_detail))//-------fine calculation
											{
												$payment_date='';
												$fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    
													$payment_date=$fee_deposits_value->date;
													 $single_payment_date=$fee_deposits_value->date;
													
                                                 }
												 $date1=date_create($student_due_fee[$i]->due_date);
										    	 $date2=date_create($payment_date);
												 $diff=date_diff($date1,$date2);
											     $fine_difference= $diff->format("%R%a");											
											
												if($fine_difference>0)
												{
													$fee_fine=$fine_difference*$student_due_fee[$i]->fine;
												}
											
											}
											
											//echo "<pre>";print_r($student_due_fee);echo "</pre>";die();
                                            
											if($fee_value->is_one_time=='no')
											{  
 											if ($fee_value->is_transport=='yes' && $fee_value->is_previous_dues=='no') {
                                               $single_fees= $student['fare'];
                                            }
											if ($fee_value->is_transport=='no' && $fee_value->is_previous_dues=='no') {
                                               $single_fees= $fee_value->amount;
                                            }
											if ($fee_value->is_previous_dues=='yes' && $fee_value->is_transport=='no') {
                                               $single_fees= $student['previous_dues'];
                                            }
											if ($fee_value->is_previous_dues=='no' && $fee_value->is_transport=='no') {
                                               $single_fees= $fee_value->amount;
                                            }
											
											
                                            if (!empty($fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fine_take = $fine_take + $fee_deposits_value->amount_fine;
													 $single_payment_date=$fee_deposits_value->date;
													 $paymentmode=$fee_deposits_value->payment_mode;
													 $description=$fee_deposits_value->description;
													 if($fee_deposits_value->recipt_no=='')
													 {
													   $invoice=$invoice.$fee_deposits_value->inv_no." , ";	
													 }
													
													 if($fee_deposits_value->recipt_no!='')
													 {
													   $invoice=$invoice.$fee_deposits_value->recipt_no." , ";	
													 	 
													 }
													
                                                }
                                            }
											
											$total_fee_collected=	$total_fee_collected+ $fee_paid;
											$total_fine_collected=$total_fine_collected+$fine_take ;
											$total_discount_colected=$total_discount_colected+ $fee_discount;
											
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                           
											}//------------------end is one time no
                                    
									
					//--=======================================For one time fees===========================
									if($fee_value->is_one_time=='yes')
									{ 
								//echo "cc";die();
									$current_year = date('Y');
									if(strtotime($student['admission_date'])>strtotime($current_year.'-'.'01-01'))
									{//----------------- for one time payment only
										  
 											if ($fee_value->is_transport=='yes') {
                                               $single_fees= $student['fare'];
                                            }
											if ($fee_value->is_transport=='no') {
                                               $single_fees= $fee_value->amount;
                                            }
											
                                            if (!empty($fee_value->amount_detail)) {
                                                $fee_deposits = json_decode(($fee_value->amount_detail));

                                                foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                                                    $fee_paid = $fee_paid + $fee_deposits_value->amount;
                                                    $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                                                    $fine_take = $fine_take + $fee_deposits_value->amount_fine;
												     $single_payment_date=$fee_deposits_value->date;
													  $paymentmode=$fee_deposits_value->payment_mode;
													 $description=$fee_deposits_value->description;
													 $invoice=$fee_deposits_value->inv_no;
													 if($fee_deposits_value->recipt_no=='')
													 {
													   $invoice=$invoice.$fee_deposits_value->inv_no." , ";	
													 }
													
													 if($fee_deposits_value->recipt_no!='')
													 {
													   $invoice=$invoice.$fee_deposits_value->recipt_no." , ";	
													 	 
													 }
                                                }
                                            }
											
											$total_fee_collected=	$total_fee_collected+ $fee_paid;
											$total_fine_collected=$total_fine_collected+$fine_take ;
											$total_discount_colected=$total_discount_colected+ $fee_discount;
											
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                           
											
									 }
									} //-----------end is one time 
									$total_single_fees=$total_single_fees+$single_fees;
									 
									 
									 }//-----end cal bracket 
									
						$total_single_fees=$total_single_fees+$previous_month_ballance;
						$single_payble_amount=(($total_single_fees+$fee_fine)-$total_discount_amount_on_single_group);
						$single_balance_amount= ($single_payble_amount- (($total_fee_collected+$total_fine_collected)));
						
						$gt_amount=$gt_amount+$total_single_fees;
						$gt_discount=$gt_discount+$total_discount_colected;
						$gt_fine=$gt_fine+$fee_fine;
						$gt_payble_amount=$gt_payble_amount+($single_payble_amount-$fee_discount); 
						$gt_paid_amount=($gt_paid_amount+(($total_fee_collected+$total_fine_collected)-$total_discount_colected));
						$gt_balance=$gt_balance+$single_balance_amount;
					
									if(!empty($fee_value->amount_detail))
									{
									$previous_month_ballance=$single_balance_amount;
									}
									$gt_previous_dues=$gt_previous_dues+$previous_month_ballance;
								
									
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========	
		//==!!!!!!!!!!!!!!!!!!!!!-----------\END Group fees calculation----------------!!!!!!!!!!!!!!!!!!==========				                                 
		           $d_total_fees=$total_single_fees+$fee_fine;
					 $d_single_fees_paid=($total_fee_collected+$total_fine_collected)-$total_discount_colected;	
		
		            $p_balance_array[]=($d_total_fees - $d_single_fees_paid);
					  $dues=0;
					$size= sizeof($p_balance_array);
					if($size>1)
					{
					for($j=0;$j<($size-1);$j++)	
					$dues=	$dues+$p_balance_array[$j];
					}
					 /*echo "SIngle Fees".$d_total_fees."</br>";
					 echo "Single Fees paid".$d_single_fees_paid."</br>";
					 
					 echo "Single BAlance".print_r($p_balance_array)."</br>";*/
					
					 
						/*echo "PAyable amount".$gt_payble_amount."</br>";
						echo "Paid amount".$gt_paid_amount."</br>";
						echo "Previous month".$previous_month_ballance."<br>";
						echo "GT BALANCE".$gt_balance."</br>";*/
		                      }
									
						//!!!!!!!!!!!!!!!!!!!dues calculation!!!!!!!!!!!!!!!!!!!!!	
						//!!!!!!!!!!!!!!!!!!!dues calculation!!!!!!!!!!!!!!!!!!!!!	
						//!!!!!!!!!!!!!!!!!!!dues calculation!!!!!!!!!!!!!!!!!!!!!	
						//!!!!!!!!!!!!!!!!!!!dues calculation!!!!!!!!!!!!!!!!!!!!!	
						//!!!!!!!!!!!!!!!!!!!dues calculation!!!!!!!!!!!!!!!!!!!!!			
							
							
									
									
									} 
									    
		                  // $gt_previous_dues=$gt_balance- $previous_month_ballance;          
									      
                                         
									
$currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<style type="text/css">
@media print {
.col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
	float: left;
}
.col-sm-12 {
	width: 100%;
}
.col-sm-11 {
	width: 91.66666667%;
}
.col-sm-10 {
	width: 83.33333333%;
}
.col-sm-9 {
	width: 75%;
}
.col-sm-8 {
	width: 66.66666667%;
}
.col-sm-7 {
	width: 58.33333333%;
}
.col-sm-6 {
	width: 50%;
}
.col-sm-5 {
	width: 41.66666667%;
}
.col-sm-4 {
	width: 33.33333333%;
}
.col-sm-3 {
	width: 25%;
}
.col-sm-2 {
	width: 16.66666667%;
}
.col-sm-1 {
	width: 8.33333333%;
}
.col-sm-pull-12 {
	right: 100%;
}
.col-sm-pull-11 {
	right: 91.66666667%;
}
.col-sm-pull-10 {
	right: 83.33333333%;
}
.col-sm-pull-9 {
	right: 75%;
}
.col-sm-pull-8 {
	right: 66.66666667%;
}
.col-sm-pull-7 {
	right: 58.33333333%;
}
.col-sm-pull-6 {
	right: 50%;
}
.col-sm-pull-5 {
	right: 41.66666667%;
}
.col-sm-pull-4 {
	right: 33.33333333%;
}
.col-sm-pull-3 {
	right: 25%;
}
.col-sm-pull-2 {
	right: 16.66666667%;
}
.col-sm-pull-1 {
	right: 8.33333333%;
}
.col-sm-pull-0 {
	right: auto;
}
.col-sm-push-12 {
	left: 100%;
}
.col-sm-push-11 {
	left: 91.66666667%;
}
.col-sm-push-10 {
	left: 83.33333333%;
}
.col-sm-push-9 {
	left: 75%;
}
.col-sm-push-8 {
	left: 66.66666667%;
}
.col-sm-push-7 {
	left: 58.33333333%;
}
.col-sm-push-6 {
	left: 50%;
}
.col-sm-push-5 {
	left: 41.66666667%;
}
.col-sm-push-4 {
	left: 33.33333333%;
}
.col-sm-push-3 {
	left: 25%;
}
.col-sm-push-2 {
	left: 16.66666667%;
}
.col-sm-push-1 {
	left: 8.33333333%;
}
.col-sm-push-0 {
	left: auto;
}
.col-sm-offset-12 {
	margin-left: 100%;
}
.col-sm-offset-11 {
	margin-left: 91.66666667%;
}
.col-sm-offset-10 {
	margin-left: 83.33333333%;
}
.col-sm-offset-9 {
	margin-left: 75%;
}
.col-sm-offset-8 {
	margin-left: 66.66666667%;
}
.col-sm-offset-7 {
	margin-left: 58.33333333%;
}
.col-sm-offset-6 {
	margin-left: 50%;
}
.col-sm-offset-5 {
	margin-left: 41.66666667%;
}
.col-sm-offset-4 {
	margin-left: 33.33333333%;
}
.col-sm-offset-3 {
	margin-left: 25%;
}
.col-sm-offset-2 {
	margin-left: 16.66666667%;
}
.col-sm-offset-1 {
	margin-left: 8.33333333%;
}
.col-sm-offset-0 {
	margin-left: 0%;
}
.visible-xs {
	display: none !important;
}
.hidden-xs {
	display: block !important;
}
table.hidden-xs {
	display: table;
}
tr.hidden-xs {
	display: table-row !important;
}
th.hidden-xs,  td.hidden-xs {
	display: table-cell !important;
}
.hidden-xs.hidden-print {
	display: none !important;
}
.hidden-sm {
	display: none !important;
}
.visible-sm {
	display: block !important;
}
table.visible-sm {
	display: table;
}
tr.visible-sm {
	display: table-row !important;
}
th.visible-sm,  td.visible-sm {
	display: table-cell !important;
}
td, th {
	width: 40px;
}
}
</style>
<html lang="en">
<head>
<title><?php echo $this->lang->line('fees_receipt'); ?></title>
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/AdminLTE.min.css">
</head>
<body>
<div class="container">
  <div class="row">
    <div id="content" class="col-lg-12 col-sm-12 ">
      <div class="invoice">
        <div class="row header text-center">
          <div class="col-sm-2">
            <?php
                                if ($settinglist[0]['image'] != "") {
                                    ?>
            <img style="height:70px; " src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>">
            <?php
                                }
                                ?>
          </div>
          <div class="col-sm-8"> <strong style="font-size: 20px;"><?php echo $settinglist[0]['name']; ?></strong><br>
            <?php echo $settinglist[0]['address']; ?> <?php echo $this->lang->line('phone'); ?>: <?php echo $settinglist[0]['phone']; ?><br>
          </div>
          <!--/col--> 
        </div>
        <div class="row">
          <div class="col-xs-6"> <br/>
            <address>
            <strong><?php echo $student['firstname'] . " " . $student['lastname']; ?></strong><br>
            <?php echo $this->lang->line('father_name'); ?>: <?php echo $student['father_name']; ?><br>
            <?php echo $this->lang->line('class'); ?>: <?php echo $student['class']. " (" . $student['section'] . ")"; ?>
            </address>
          </div>
          <div class="col-xs-6 text-right"> <br/>
            <address>
            <strong>Date:
            <?php
                                        $date = date('d-m-Y');

                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($date));
                                        ?>
            </strong><br/>
            
            <strong>
            <?php echo rtrim($fee_month_string,',');?>
            </strong>
            </address>
          </div>
        </div>
        <hr style="margin-top: 0px;margin-bottom: 0px;" />
        <div class="row">
          <?php
								$sum=0;
								 if(!empty($fee_head_array_sum))
									{?>
          <table class="table table-striped table-responsive" style="font-size: 8pt;">
            <thead style="background-color:#8bc34a">
            <th><?php echo "Fee Head"; ?></th>
              <th style="text-align: right;"><?php echo "Amount Due"; ?></th>
                </thead>
            <tbody>
              <?php 
										$num=sizeof($fee_head_array_sum);
										for($i=0;$i<$num;$i++)
										{
										$explode=explode("*****",$fee_head_array_sum[$i]);
										if($explode[1]!=0)
										{
										$sum=$sum+$explode[1];
										?>
              <tr  class="dark-gray">
                <td><?php echo $explode[0] ;?></td>
                <td align="right"><?php echo $explode[1] ;?></td>
              </tr>
              <?php }}?>
            </tbody>
          </table>
          <table class="table table-striped table-responsive" style="font-size: 8pt;">
            <thead>
            <th><?php echo "Total"; ?></th>
            <th style="text-align: right;"><?php echo $sum; ?></th>
            </thead>
            <thead>
            <th><?php echo "Amount Due"; ?></th>
            <th style="text-align: right;"><?php echo $sum; ?></th>
            </thead>
          </table>
          <!--<table class="table table-striped table-responsive" style="font-size: 8pt;">
            <tr>
              <th style="width: 75%;"></th>
              <th  ><?php echo "Late Payment"; ?></th>
              <th style="text-align: right;" ><?php echo $gt_fine; ?></th>
            </tr>
            <tr>
              <th style="width: 75%;"></th>
              <th ><?php echo "Cheque Bounce"; ?></th>
              <th style="text-align: right;" >0.00</th>
            </tr>
            <tr>
              <th style="width: 75%;"></th>
              <th  ><?php echo "Previous month dues"; ?></th>
              <th style="text-align: right;" ><?php if($dues<0){ echo -($dues);}else{ $dues;} ?></th>
            </tr>
            <tr>
              <th style="width: 50%;"></th>
              <th  ><?php echo "Discount(-)"; ?></th>
              <th style="text-align: right;" ><?php echo $gt_discount; ?></th>
            </tr>
          </table>-->
         <!-- <hr style="margin-top: 0px;margin-bottom: 0px;" />-->
         <!-- <table class="table table-striped table-responsive" style="font-size: 8pt;">
            <thead>
            <th><?php echo "Last Payment on 05-sep-2018"; ?></th>
              <th style="text-align: right;"><?php echo "XXXX";//(($sum+$gt_fine+$dues)-$gt_discount)-$dues; ?></th>
                </thead>
          </table>-->
          <!--<table class="table table-striped table-responsive" style="font-size: 8pt;">
            <thead>
            <th><?php echo "Recipt No"; ?></th>
              <th><?php echo "Mode of Payment"; ?></th>
              <th><?php echo "Cheque No"; ?></th>
              <th style="text-align:right"><?php echo "Amount Paid"; ?></th>
                </thead>
            <tr>
              <td><?php echo $invoice;?></td>
              <td><?php echo $paymentmode;?></td>
              <td><?php echo $description;?></td>
              <td align="right"><?php if($gt_paid_amount<=((($sum+$gt_fine+$dues)-$gt_discount)-$dues)){ echo  $gt_paid_amount;} else{ echo ($sum+$gt_fine+$dues)-$gt_discount; }?></td>
            </tr>
            <tr>
              <th> Balance Pending amount</th>
              <td></td>
              <td></td>
              <td align="right"><?php $tem_bpa= (($sum+$gt_fine)-$gt_discount)-$gt_paid_amount;  if($dues<0){  if($tem_bpa>0){echo $tem_bpa-($dues);} else{echo -($dues);}} else{ if($tem_bpa>0){echo $tem_bpa;} else{echo "0.00";}}?></td>
            </tr>
          </table>-->
          <!--<br>
          &nbsp; Signature
          <hr style="margin-top: 0px;margin-bottom: 0px;" />-->
          <br />
          <!--<table class="table table-striped table-responsive" style="font-size: 10pt;">
            <thead>
            <th style="width:50px"><?php echo "Note"; ?></th>
              <th style="text-align:left"> ALL FEES ONCE PAID WILL NOT BE REFUNDABLE <br></th>
           </thead>
          </table>-->
          <?php }?>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="clearfix"></div>
<footer> </footer>
</body>
</html>