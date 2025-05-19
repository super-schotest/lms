<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();


?>

<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('student_information'); ?> <small><?php echo $this->lang->line('student1'); ?></small></h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-3">
                <div class="box box-primary">
                    <div class="box-body box-profile">
                        <img class="profile-user-img img-responsive img-circle" src="<?php echo base_url() . $student['image'] ?>" alt="User profile picture">
                        <h3 class="profile-username text-center"><?php echo $student['firstname'] . " " . $student['lastname']; ?></h3>
                        <ul class="list-group list-group-unbordered">
                            <li class="list-group-item">
                                <b><?php echo $this->lang->line('admission_no'); ?></b> <a class="pull-right"><?php echo $student['admission_no']; ?></a>
                            </li>
                            <li class="list-group-item">
                                <b><?php echo $this->lang->line('roll_no'); ?></b> <a class="pull-right"><?php echo $student['roll_no']; ?></a>
                            </li>
                            <li class="list-group-item">
                                <b><?php echo $this->lang->line('class'); ?></b> <a class="pull-right"><?php echo $student['class']; ?></a>
                            </li>
                            <li class="list-group-item">
                                <b><?php echo $this->lang->line('section'); ?></b> <a class="pull-right"><?php echo $student['section']; ?></a>
                            </li>
                            <li class="list-group-item">
                                <b><?php echo $this->lang->line('rte'); ?></b> <a class="pull-right"><?php echo $student['rte']; ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <?php echo $this->lang->line('fees'); ?>
                        </h3>
                    </div>
                    <div class="box-body">
                        <?php
                        if (empty($student_due_fee)) {
                            ?>
                            <div class="alert alert-danger">
                                No fees Found.
                            </div>
                            <?php
                        } else {
                                    ?>
                                <div class="table-responsive">    
                                    <table class="table table-striped table-bordered table-hover example table-fixed-header">
                                <thead class="header">
                                    <tr>
                                        
                                       <!-- <th align="left"><?php echo $this->lang->line('fees_group'); ?></th>-->
                                        
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('due_date'); ?></th>
                                        <th align="left" class="text text-left"><?php echo $this->lang->line('status'); ?></th>
                                         
                                        <th align="left"><?php echo $this->lang->line('fees_code'); ?></th>
                                        <th class="text text-right"><?php echo $this->lang->line('amount') ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        
                                        <th  class="text text-left"><?php echo "Payment ". $this->lang->line('date'); ?></th>
                                        <th class="text text-right" ><?php echo $this->lang->line('discount'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('fine'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                         <th class="text text-right"><?php echo "Pybl. Amt" ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('paid'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <th class="text text-right"><?php echo $this->lang->line('balance'); ?> <span><?php echo "(" . $currency_symbol . ")"; ?></span></th>
                                        <!--<th class="text text-right"><?php echo $this->lang->line('action'); ?></th>-->

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $total_amount = 0;
                                    $total_deposite_amount = 0;
                                    $total_fine_amount = 0;
                                    $total_discount_amount = 0;
                                    $total_balance_amount = 0;
                                    $alot_fee_discount = 0;
									$i=-1;
									$previous_month_ballance=0;
									
									$gt_amount=0;
									$gt_discount=0;
									$gt_fine=0;
									$gt_payble_amount=0;
									$gt_paid_amount=0;
									$gt_balance=0;
									$gt_previous_dues=0;
									
									
                               /*echo "<pre>";print_r($student_due_fee);echo "</pre>";die();*/
                                    foreach ($student_due_fee as $key => $fee) {
										
									++$i;
										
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
									 
									  foreach ($fee->fees as $fee_key => $fee_value) {
											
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
		                                  ?>
                                          <?php if($i>0){?>
                                          <tr>
                                          <td>&nbsp;</td>
                                          </tr>
                                          <?php }?>
                                          <tr  align="center" class="success" style="font-size: 15px;">
                                          <td colspan="13"><b><?php echo $student_due_fee[$i]->name?></b></td>
                                          </tr>
                                          
					                      <?php if($total_single_fees>0)
											{
                                            if ($feetype_balance > 0 && strtotime($student_due_fee[$i]->due_date) < strtotime(date('Y-m-d'))) {
												
                                                ?>
                                                <tr class="danger font12">
                                                    <?php
                                                } else {
                                                    ?>
                                                <tr class="dark-gray">
                                                    <?php
                                                }
                                                ?>
                                                <!--<td><input class="checkbox" <?php if (empty($fee_value->amount_detail)) {echo 'disabled="disabled"';}?> type="checkbox"  name="fee_checkbox" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"></td>
                                                <td align="left">
												<?php echo $student_due_fee[$i]->name;?>
                                                </td>-->
                                               
                                                <td align="left" class="text text-left">

                                                    <?php
                                                    if ($student_due_fee[$i]->due_date == "0000-00-00") {
                                                        
                                                    } else {

                                                        echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student_due_fee[$i]->due_date));
                                                    }
                                                    ?>
                                                </td>
                                                <td align="left" class="text text-left width85">
                                                    <?php
                                                    if (!empty($fee_value->amount_detail) and  $single_balance_amount==0) { 
													
                                                        ?><span class="label label-success"><?php echo $this->lang->line('paid'); ?></span><?php
                                                    } else if (!empty($fee_value->amount_detail)  and  $single_balance_amount!=0) {
                                                        ?><span class="label label-warning"><?php echo $this->lang->line('partial'); ?></span><?php
                                                    } else {
                                                        ?><span class="label label-danger"><?php echo $this->lang->line('unpaid'); ?></span><?php
                                                        }
														
                                                        ?>
                                                        
                                                      
                                                        

                                                </td> <!-----Paid Status--->
                                               
                                                <td class="text text-left"></td><!-----for fee head--->
                                                 
                                                <td class="text text-left"><?php echo $total_single_fees; ?></td>
                                                <td class="text text-right"><?php  echo $single_payment_date?></td>

                                              
                                                
                                                <td class="text text-right">
												<?php echo (number_format($fee_discount, 2, '.', ''));?>
                                                
                                                </td>
                                                    
                                                 <td class="text text-left">
												<?php echo (number_format($fee_fine, 2, '.', ''));?>
                                                
                                                </td> 
                                                 <td class="text text-right">
												<?php echo (number_format( $single_payble_amount-$fee_discount, 2, '.', ''));?>
                                                
                                                </td> 
                                                
                                                 <td class="text text-right">
												<?php  echo (number_format((($total_fee_collected+$total_fine_collected)-$total_discount_colected), 2, '.', ''));?>
                                                
                                                </td>       
                                                
                                               
                                                <td class="text text-right"><?php
                                                    $display_none = "ss-none";
                                                    if (empty($fee_value->amount_detail)) {
                                                        $display_none = "";
                                                    }
													echo (number_format( $single_balance_amount, 2, '.', ''));
                                                    ?>

                                                </td>

                                                <!--<td>
                                                    <div class="btn-group pull-right"> 

                                                        <button type="button" style="background-color:#8bc34a" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"  data-fee_fine="<?php echo ($fee_fine-$fine_take); ?>" data-single_total_fees="<?php echo ($total_single_fees); ?>"
                                                                data-group="<?php echo $fee_value->name; ?>"
                                                                data-type="<?php echo $fee_value->code; ?>"
                                                                
                                                                class="btn btn-xs btn-default myCollectFeeBtn <?php echo $display_none; ?>"
                                                                
                                                                title="<?php echo "Collect Fees"; ?>"
                                                                ><i class="fa fa-money"></i> Pay</button>
                                                        <!--<button  class="btn btn-xs btn-default printInv" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_fine="<?php echo $fee_fine-$fine_take;; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"  
                                                                 title="<?php echo $this->lang->line('print'); ?>"
                                                                 ><i class="fa fa-print"></i> </button>
                                                    </div>        
                                                </td>-->


                                            </tr>

                                           
                                            <?php
                                        }
										
										
										
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding !!!!!!!!!!!!!!!=====================	
				//-==========!!!!!!!!!!!!!!!!!!!!!! Group Printing ENding!!!!!!!!!!!!!!!=====================										 
									 
									 
									 
									 
									 
									 

                                        foreach ($fee->fees as $fee_key => $fee_value) {
											
                                            $fee_paid = 0;
                                            $fee_discount = 0;
                                            $fee_fine = 0;
											$single_fees=0;
											$fine_take=0;
											
											
											//$fine_difference=strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))
											$date1=date_create($fee_value->due_date);
											$date2=date_create(date('Y-m-d'));
											
											$diff=date_diff($date1,$date2);
											$fine_difference= $diff->format("%R%a");
											if($fine_difference>0)
											{
												$fee_fine=$fine_difference*$fee_value->fine;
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
                                                }
                                            }
											
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                            ?>
                                            <?php
											if($single_fees>0)
											{
                                            if ($feetype_balance > 0 && strtotime($student_due_fee[$i]->due_date) < strtotime(date('Y-m-d'))) {
												
                                                ?>
                                                <tr class="danger font12">
                                                    <?php
                                                } else {
                                                    ?>
                                                <tr class="dark-gray">
                                                    <?php
                                                }
                                                ?>
                                                <!--<td></td>--><!----  blank for check box-->
                                                <!--<td align="left"></td>-->
                                                <td></td> 
                                                 <td></td> 
                                               
                                                <td class="text"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" />  &nbsp;&nbsp;&nbsp;&nbsp; <?php echo $fee_value->code; ?></td>
                                               
                                                <td class="text text-left"><?php echo $single_fees; ?></td>
                                                <td class="text text-left"></td>

                                                <td class="text text-left"></td>
                                                  <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <!--<td class="text text-right"></td>-->

                                                <td>  </td>


                                            </tr>

                                           
                                            <?php
                                        }}
                                    
									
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
                                                }
                                            }
                                            $total_amount = $total_amount + $single_fees;
                                            $total_discount_amount = $total_discount_amount + $fee_discount;
                                            $total_deposite_amount = $total_deposite_amount + $fee_paid;
                                            $total_fine_amount = $total_fine_amount + $fee_fine;
                                            $feetype_balance = $single_fees - ($fee_paid + $fee_discount);
                                            $total_balance_amount = $total_balance_amount + $feetype_balance;
                                            ?>
                                            <?php
											if($single_fees>0)
											{
                                            if ($feetype_balance > 0 && strtotime($student_due_fee[$i]->due_date) < strtotime(date('Y-m-d'))) {
												
                                                ?>
                                                <tr class="danger font12">
                                                    <?php
                                                } else {
                                                    ?>
                                                <tr class="dark-gray">
                                                    <?php
                                                }
                                                ?>
                                               <!-- <td></td>--><!----  blank for check box-->
                                                <!--<td align="left"></td>-->
                                                <td></td> 
                                                 <td></td> 
                                               
                                                 <td class="text"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" />  &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $fee_value->code; ?></td>
                                               
                                               
                                               
                                                <td class="text text-left"><?php echo $single_fees; ?></td>
                                                 <td class="text text-left"></td>

                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-right"></td>
                                                 <td class="text text-left"></td>

                                               <!-- <td>  </td>-->


                                            </tr>

                                            
                                            <?php
                                        
									}}
									}
									
									
									
									}
									
									?>								
                                    
                                     <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++
                                     <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++
                                      <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++
                                       <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++
                                        <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++
                                         <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++
                                          <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++
                                           <!--=========WWWWWWWWWWWWW Printing previous month dueWWWWWWWWWWWWW++++++++++++++++-->
                                    
                                   
                                                <?php if($i>0 and $previous_month_ballance!=0){?>   
                                                <tr class="dark-gray">
                                                   
                                            
                                               /* <td></td>*/<!----  blank for check box-->
                                              <!--  <td align="left"></td>-->
                                                <td></td> 
                                                 <td></td> 
                                               
                                                <td class="text"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" />  &nbsp;&nbsp;&nbsp;&nbsp; <?php echo "Previous Month Dues" ?></td>
                                               
                                                <td class="text text-left"><?php echo $previous_month_ballance?></td>
                                                <td class="text text-left"></td>

                                                <td class="text text-left"></td>
                                                  <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-right"></td>

                                               <!-- <td>  </td>-->


                                            </tr>
                                            <?php $previous_month_ballance=0; }?>
                                            
                                            
                                            
                  <!-----+++++++WWWWWWWWWWWWWWWWWWW END PREvious mont due WWWWWWWWWWWWWWWWWWW+++++++++++++++
                   <!-----+++++++WWWWWWWWWWWWWWWWWWW END PREvious mont due WWWWWWWWWWWWWWWWWWW+++++++++++++++ <!-----+++++++WWWWWWWWWWWWWWWWWWW END PREvious mont due WWWWWWWWWWWWWWWWWWW+++++++++++++++ <!-----+++++++WWWWWWWWWWWWWWWWWWW END PREvious mont due WWWWWWWWWWWWWWWWWWW+++++++++++++++ <!-----+++++++WWWWWWWWWWWWWWWWWWW END PREvious mont due WWWWWWWWWWWWWWWWWWW+++++++++++++++ <!-----+++++++WWWWWWWWWWWWWWWWWWW END PREvious mont due WWWWWWWWWWWWWWWWWWW+++++++++++++++ <!-----+++++++WWWWWWWWWWWWWWWWWWW END PREvious mont due WWWWWWWWWWWWWWWWWWW+++++++++++++++    -->              
                                    
                                   
									<?php 
									if(!empty($fee_value->amount_detail))
									{
									$previous_month_ballance=$single_balance_amount;
									}
									$gt_previous_dues=$gt_previous_dues+$previous_month_ballance;
									}
									?>
           <!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!-->
           <!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount and total amount section-----section============!!!!!!!!!!!!-->                      
                                   

 <?php
                                    if (empty($student_discount_fee)) {

                                        foreach ($student_discount_fee as $discount_key => $discount_value) {
                                            ?>
                                            <tr class="dark-light">
                                                <td></td>
                                                <td align="left"> <?php echo $this->lang->line('discount'); ?> </td>
                                                <td align="left"><?php echo $discount_value['code']; ?>  </td>
                                                    
                                              
                                                <td align="left"></td>
                                                <td align="left" class="text text-left">
                                                    <?php
                                                    if ($discount_value['status'] == "applied") {
                                                        ?>
                                                        <a href="#" data-toggle="popover" class="detail_popover" >

                                                            <?php echo $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']) . " : " . $discount_value['payment_id']; ?>

                                                        </a>
                                                        <div class="fee_detail_popover" style="display: none">
                                                            <?php
                                                            if ($discount_value['student_fees_discount_description'] == "") {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <p class="text text-danger"><?php echo $discount_value['student_fees_discount_description'] ?></p>
                                                                <?php
                                                            }
                                                            ?>

                                                        </div>
                                                        <?php
                                                    } else {
                                                        echo '<p class="text text-danger">' . $this->lang->line('discount_of') . " " . $currency_symbol . $discount_value['amount'] . " " . $this->lang->line($discount_value['status']);
                                                    }
                                                    ?>

                                                </td>
                                                <td></td>
                                               
                                                <td class="text text-left"></td>
                                                <td  class="text text-right">
                                                    <?php
                                                    $alot_fee_discount = $alot_fee_discount;
                                                    ?>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td>
                                                    <div class="btn-group pull-right"> 
                                                        <?php
                                                        if ($discount_value['status'] == "applied") {
                                                            ?>

                                                            <button class="btn btn-default btn-xs" data-discounttitle="<?php echo $discount_value['code']; ?>" data-discountid="<?php echo $discount_value['id']; ?>" data-toggle="modal" data-target="#confirm-discountdelete" title="<?php echo $this->lang->line('revert'); ?>">
                                                                <i class="fa fa-undo"> </i>
                                                            </button>
                                                            <?php
                                                        }
                                                        ?>

                                                        <button type="button" data-modal_title="<?php echo $this->lang->line('discount') . " : " . $discount_value['code']; ?>" data-student_fees_discount_id="<?php echo $discount_value['id']; ?>" 
                                                                class="btn btn-xs btn-default applydiscount"
                                                                title="<?php echo $this->lang->line('apply_discount'); ?>"
                                                                ><i class="fa fa-check"></i>
                                                        </button>

                                                    </div> 
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>



                                        <tr>
                                        <td>&nbsp;</td>
                                        </tr> 
                                        <tr  align="center" class="success" style="font-size: 15px;">
                                          <td colspan="13"><b><?php echo "GRAND TOTAL"?></b></td>
                                          </tr>
                                       <tr class="box box-solid total-bg">
                                       <!-- <td align="left" ></td>
                                        <td align="left" ></td>-->
                                       <td align="left" ></td>
                                        <td align="left" ></td>
                                        <td align="left" class="text text-left" ><?php echo $this->lang->line('grand_total'); ?></td>
                                        <td class="text text-left"><?php
                                            echo ($currency_symbol . number_format($gt_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-left"></td>
                                        
                                        

                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($gt_discount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($gt_fine, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($gt_payble_amount, 2, '.', ''));
                                            ?></td>
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format($gt_paid_amount, 2, '.', ''));
                                            ?></td>  
                                        <td class="text text-right"><?php
                                            echo ($currency_symbol . number_format(($gt_balance-$gt_previous_dues), 2, '.', ''));
                                            ?></td> 
                                            <!--<td class="text text-right"></td>-->
                                    </tr>

                                </tbody>
                            </table>
                                </div>    
    <?php
}
                        ?>

                    </div>
                </div>
            </div>
        </div>
</div>
</section>
</div>

<script>
    $(document).ready(function () {
        $('.detail_popover').popover({
            placement: 'right',
            title: '',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });
    });
</script>