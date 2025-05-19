<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
$student_session_id='';
if(empty($student_due_fee[0]->student_session_id))
{
$student_session_id= $this->current_session = $this->setting_model->getCurrentSession();
 }
 else
 {
   $student_session_id=$student_due_fee[0]->student_session_id;

 }
$current_student_id=$student_id;



?>
<div class="content-wrapper">    
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?><small><?php echo $this->lang->line('student_fee'); ?></small></h1>
    </section>
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <div class="row">
                            <div class="col-md-4">
                                <h3 class="box-title"><?php echo $this->lang->line('student_fees'); ?></h3>
                            </div>  
                            <div class="col-md-8">
                                <div class="btn-group pull-right">
                                    <a href="<?php echo base_url() ?>studentfee" type="button" class="btn btn-primary btn-xs">
                                        <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('back'); ?></a>
                                </div>
                            </div>
                        </div>  
                    </div><!--./box-header-->    
                    <div class="box-body" style="padding-top:0;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="sfborder">  
                                    <div class="col-md-2">
                                        <img width="115" height="115" class="round5" src="<?php echo base_url() . $student['image'] ?>" alt="No Image">
                                    </div>

                                    <div class="col-md-10">
                                        <div class="row">
                                            <table class="table table-striped mb0 font13">
                                                <tbody>
                                                    <tr>
                                                        <th class="bozero"><?php echo $this->lang->line('name'); ?></th>
                                                        <td class="bozero"><?php echo $student['firstname'] . " " . $student['lastname'] ?></td>

                                                        <th class="bozero"><?php echo $this->lang->line('class_section'); ?></th>
                                                        <td class="bozero"><?php echo $student['class'] . " (" . $student['section'] . ")" ?> </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('father_name'); ?></th>
                                                        <td><?php echo $student['father_name']; ?></td>
                                                        <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                        <td><?php echo $student['admission_no']; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                                        <td><?php echo $student['mobileno']; ?></td>
                                                        <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                        <td> <?php echo $student['roll_no']; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th><?php echo $this->lang->line('category'); ?></th>
                                                        <td>
                                                            <?php
                                                            foreach ($categorylist as $value) {
                                                                if ($student['category_id'] == $value['id']) {
                                                                    echo $value['category'];
                                                                }
                                                            }
                                                            ?>                                              
                                                        </td>
                                                        <th><?php echo $this->lang->line('rte'); ?></th>
                                                        <td><b class="text-danger"> <?php echo $student['rte'];  ?> </b>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div></div>
                            <div class="col-md-12">
                                <div style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;"></div>
                             </div>
                        </div>
                        <div class="row no-print">
                            <div class="col-xs-12 table-responsive">
                                <a href="#"  class="btn btn-xs btn-info printSelected"><i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?> </a>
                                <?php if($pending_inventory_payment>0){?>
                                 <a href="<?php echo base_url();?>admin/issueitem/issueitemCreateStudent/<?php echo $student_id?>"  class="btn btn-xs btn-danger"><i class="fa fa-money"></i> <?php echo  ' &nbsp;'.$currency_symbol.' '.$pending_inventory_payment; ?> </a>
                                 <?php }
								
								 ?>
                                <span class="pull-right"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></span>
                            </div>
                        </div>   
                        <div class="table-responsive">


                            <!--//=========================-->
       <div class="download_label"><?php echo $this->lang->line('student_fees').": ".$student['firstname'] . " " . $student['lastname'] ?> </div>
                            <table class="table table-striped table-bordered table-hover example table-fixed-header">
                                <thead class="header">
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th align="left"><?php echo $this->lang->line('fees_group'); ?></th>
                                        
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
                                        <th class="text text-right"><?php echo $this->lang->line('action'); ?></th>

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
                                                <td><input class="checkbox" <?php if (empty($fee_value->amount_detail)) {echo 'disabled="disabled"';}?> type="checkbox"  name="fee_checkbox" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"></td>
                                                <td align="left">
												<?php echo $student_due_fee[$i]->name;?>
                                                </td>
                                               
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

                                                <td>
                                                    <div class="btn-group pull-right"> 

                                                        <button type="button" style="background-color:#8bc34a" data-student_fees_master_id="<?php echo $fee->id; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id; ?>"  data-fee_fine="<?php echo ($fee_fine-$fine_take); ?>" data-single_total_fees="<?php echo ($total_single_fees); ?>"
                                                                data-group="<?php echo $fee_value->name; ?>"
                                                                data-type="<?php echo $fee_value->code; ?>"
                                                                
                                                                class="btn btn-xs btn-default myCollectFeeBtn <?php echo $display_none; ?>"
                                                                
                                                                title="<?php echo "Collect Fees"; ?>"
                                                                ><i class="fa fa-money"></i> Pay</button>
                                                        <!--<button  class="btn btn-xs btn-default printInv" data-fee_master_id="<?php echo $fee_value->id ?>" data-fee_session_group_id="<?php echo $fee_value->fee_session_group_id ?>" data-fee_fine="<?php echo $fee_fine-$fine_take;; ?>" data-fee_groups_feetype_id="<?php echo $fee_value->fee_groups_feetype_id ?>"  
                                                                 title="<?php echo $this->lang->line('print'); ?>"
                                                                 ><i class="fa fa-print"></i> </button>-->
                                                    </div>        
                                                </td>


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
                                                <td></td><!----  blank for check box-->
                                                <td align="left"></td>
                                                <td></td> 
                                                 <td></td> 
                                               
                                                <td class="text"><img src="<?php echo base_url(); ?>backend/images/table-arrow.png" alt="" />  &nbsp;&nbsp;&nbsp;&nbsp; <?php echo $fee_value->code; ?></td>
                                               
                                                <td class="text text-left"><?php echo $single_fees; ?></td>
                                                <td class="text text-left"></td>

                                                <td class="text text-left"></td>
                                                  <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-left"></td>
                                                <td class="text text-right"></td>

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
                                                <td></td><!----  blank for check box-->
                                                <td align="left"></td>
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

                                                <td>  </td>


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
                                                   
                                            
                                                <td></td><!----  blank for check box-->
                                                <td align="left"></td>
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

                                                <td>  </td>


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
           <!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount section============!!!!!!!!!!!!--><!---!!!!!!!!!!!!!!!!=======Copy paste code for stutent discount and total amount section-----------}}}}}}}}}}}}}}}} section============!!!!!!!!!!!!-->                      
                                   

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
                                        <td align="left" ></td>
                                        <td align="left" ></td>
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
                                            <td class="text text-right"></td>
                                    </tr>








                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>


            </div>
            <!--/.col (left) -->

        </div>

    </section>

</div>


<div class="modal fade" id="myFeesModal" role="dialog">
    <div class="modal-dialog">      
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center fees_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal">
                    <div class="box-body">
                        <input  type="hidden" class="form-control" id="guardian_phone" value="<?php echo $student['guardian_phone'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="guardian_email" value="<?php echo $student['guardian_email'] ?>" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="student_fees_master_id" value="0" readonly="readonly"/>
                        <input  type="hidden" class="form-control" id="fee_groups_feetype_id" value="0" readonly="readonly"/>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-3 control-label"><?php echo $this->lang->line('date'); ?></label>
                            <div class="col-sm-9">
                                <input  id="date" name="admission_date" placeholder="" type="text" class="form-control date"  value="<?php echo date($this->customlib->getSchoolDateFormat()); ?>" readonly="readonly"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo "Recipt no"; ?> </label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="recipt_no" value=""  >

                                <span class="text-danger" id="recipt_no"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo "Fee ".$this->lang->line('amount'); ?> </label>
                            <div class="col-sm-9">

                                <input type="text" autofocus="" class="form-control modal_amount" id="amount" value="0"  >

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>

                          <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?> <?php echo $this->lang->line('group'); ?></label>
                            <div class="col-sm-9">
                                <select class="form-control modal_discount_group" id="discount_group">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>

                                <span class="text-danger" id="amount_error"></span>
                            </div>
                        </div>
                          
                        <div class="form-group mb0">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?></label>
                            <div class="col-sm-9">

                                <div class="col-md-5 col-sm-5">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="amount_discount" value="0">

                                        <span class="text-danger" id="amount_error"></span></div>
                                </div> 
                                <div class="col-md-2 col-sm-2 ltextright">

                                    <label for="inputPassword3" class="row control-label"><?php echo $this->lang->line('fine'); ?></label>
                                </div>
                                <div class="col-md-5 col-sm-5">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="amount_fine" value="0">

                                        <span class="text-danger" id="amount_fine_error"></span>
                                    </div>
                                </div>   

                            </div><!--./col-sm-9-->
                        </div>




                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
                            <div class="col-sm-9">
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cash" checked="checked"><?php echo $this->lang->line('cash'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Cheque"><?php echo $this->lang->line('cheque'); ?>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="payment_mode_fee" value="Online Payment"><?php echo "Online Payment"; ?>
                                </label>
                                
                               
                                    
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('note'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>
            <div class="modal-footer">
                <div class="box-body">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="button" class="btn cfees save_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $currency_symbol; ?> <?php echo $this->lang->line('collect_fees'); ?> </button>
                </div>
            </div>
        </div>

    </div>
</div>



<div class="modal fade" id="myDisApplyModal" role="dialog">
    <div class="modal-dialog">      
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title title text-center discount_title"></h4>
            </div>
            <div class="modal-body pb0">
                <div class="form-horizontal">
                    <div class="box-body">
                        <input  type="hidden" class="form-control" id="student_fees_discount_id"  value=""/>
                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment_id'); ?> </label>
                            <div class="col-sm-9">

                                <input type="text" class="form-control" id="discount_payment_id" >

                                <span class="text-danger" id="discount_payment_id_error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('description'); ?></label>

                            <div class="col-sm-9">
                                <textarea class="form-control" rows="3" id="dis_description" placeholder=""></textarea>
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>
            <div class="modal-footer">
                <div class="box-body">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                    <button type="button" class="btn cfees dis_apply_button" id="load" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $this->lang->line('apply_discount'); ?></button>
                </div>
            </div>
        </div>

    </div>
</div>


<div class="delmodal modal fade" id="confirm-discountdelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p>Are you sure want to revert <b class="discount_title"></b> discount, this action is irreversible.</p>
                <p>Do you want to proceed?</p>
                <p class="debug-url"></p>
                <input type="hidden" name="discount_id"  id="discount_id" value="">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-discountdel"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>


<div class="delmodal modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel"><?php echo $this->lang->line('confirmation'); ?></h4>
            </div>

            <div class="modal-body">

                <p>Are you sure want to delete <b class="invoice_no"></b> invoice, this action is irreversible.</p>
                <p>Do you want to proceed?</p>
                <p class="debug-url"></p>
                <input type="hidden" name="main_invoice"  id="main_invoice" value="">
                <input type="hidden" name="sub_invoice" id="sub_invoice"  value="">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn btn-danger btn-ok"><?php echo $this->lang->line('revert'); ?></a>
            </div>
        </div>
    </div>
</div>



<script type="text/javascript">
    $(document).ready(function () {
        $(document).on('click', '.printDoc', function () {
            var main_invoice = $(this).data('main_invoice');
            var sub_invoice = $(this).data('sub_invoice');
            var student_session_id = '<?php echo $student['student_session_id'] ?>';
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByName") ?>',
                type: 'post',
                data: {'student_session_id': student_session_id, 'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
                success: function (response) {
                    Popup(response);
                }
            });
        });
        $(document).on('click', '.printInv', function () {
            var fee_master_id = $(this).data('fee_master_id');
            var fee_session_group_id = $(this).data('fee_session_group_id');
            var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
			var student_transpotr_fees_detail='<?php echo $student['fare']; ?>';
            $.ajax({
                url: '<?php echo site_url("studentfee/printFeesByGroup") ?>',
                type: 'post',
                data: {'fee_groups_feetype_id': fee_groups_feetype_id, 'fee_master_id': fee_master_id, 'fee_session_group_id': fee_session_group_id,'student_transpotr_fees_detail': student_transpotr_fees_detail },
                success: function (response) {
                    Popup(response);
                }
            });
        });
    });
</script>


<script type="text/javascript">
    $(document).on('click', '.save_button', function (e) {
        var $this = $(this);
        $this.button('loading');
        var form = $(this).attr('frm');
        var feetype = $('#feetype_').val();
        var date = $('#date').val();
        var amount = $('#amount').val();

        var amount_discount = $('#amount_discount').val();
		var recipt_no = $('#recipt_no').val();
        var amount_fine = $('#amount_fine').val();
        var description = $('#description').val();
        var guardian_phone = $('#guardian_phone').val();
        var guardian_email = $('#guardian_email').val();
        var student_fees_master_id = $('#student_fees_master_id').val();
        var fee_groups_feetype_id = $('#fee_groups_feetype_id').val();
        var payment_mode = $('input[name="payment_mode_fee"]:checked').val();
        $.ajax({
            url: '<?php echo site_url("studentfee/addstudentfee") ?>',
            type: 'post',
            data: {date: date, type: feetype, amount: amount, amount_discount: amount_discount, amount_fine: amount_fine, description: description, student_fees_master_id: student_fees_master_id, fee_groups_feetype_id: fee_groups_feetype_id, payment_mode: payment_mode, guardian_phone: guardian_phone, guardian_email: guardian_email,recipt_no: recipt_no},
            dataType: 'json',
            success: function (response) {
                $this.button('reset');
                if (response.status == "success") {
                    location.reload(true);
                } else if (response.status == "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });
</script>


<script>

    var base_url = '<?php echo base_url() ?>';
    function Popup(data)
    {

        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({"position": "absolute", "top": "-1000000px"});
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html>');
        frameDoc.document.write('<head>');
        frameDoc.document.write('<title></title>');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/bootstrap/css/bootstrap.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/font-awesome.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/ionicons.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/AdminLTE.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/dist/css/skins/_all-skins.min.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/iCheck/flat/blue.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/morris/morris.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/datepicker/datepicker3.css">');
        frameDoc.document.write('<link rel="stylesheet" href="' + base_url + 'backend/plugins/daterangepicker/daterangepicker-bs3.css">');
        frameDoc.document.write('</head>');
        frameDoc.document.write('<body>');
        frameDoc.document.write(data);
        frameDoc.document.write('</body>');
        frameDoc.document.write('</html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);


        return true;
    }
    $(document).ready(function () {
        $('.delmodal').modal({
            backdrop: 'static',
            keyboard: false,
            show: false
        })
        $('#confirm-delete').on('show.bs.modal', function (e) {
            $('.invoice_no', this).text("");
            $('#main_invoice', this).val("");
            $('#sub_invoice', this).val("");

            $('.invoice_no', this).text($(e.relatedTarget).data('invoiceno'));
            $('#main_invoice', this).val($(e.relatedTarget).data('main_invoice'));
            $('#sub_invoice', this).val($(e.relatedTarget).data('sub_invoice'));


        });

        $('#confirm-discountdelete').on('show.bs.modal', function (e) {
            $('.discount_title', this).text("");
            $('#discount_id', this).val("");
            $('.discount_title', this).text($(e.relatedTarget).data('discounttitle'));
            $('#discount_id', this).val($(e.relatedTarget).data('discountid'));
        });

        $('#confirm-delete').on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var main_invoice = $('#main_invoice').val();
            var sub_invoice = $('#sub_invoice').val();

            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });

        $('#confirm-discountdelete').on('click', '.btn-discountdel', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var discount_id = $('#discount_id').val();


            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteStudentDiscount") ?>',
                dataType: 'JSON',
                data: {'discount_id': discount_id},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });


        $(document).on('click', '.btn-ok', function (e) {
            var $modalDiv = $(e.delegateTarget);
            var main_invoice = $('#main_invoice').val();
            var sub_invoice = $('#sub_invoice').val();

            $modalDiv.addClass('modalloading');
            $.ajax({
                type: "post",
                url: '<?php echo site_url("studentfee/deleteFee") ?>',
                dataType: 'JSON',
                data: {'main_invoice': main_invoice, 'sub_invoice': sub_invoice},
                success: function (data) {
                    $modalDiv.modal('hide').removeClass('modalloading');
                    location.reload(true);
                }
            });


        });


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


<script type="text/javascript">
   var fee_amount = 0;
    var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';

    $(document).ready(function () {
        $(".date").datepicker({
            format: date_format,
            autoclose: true,
            todayHighlight: true
        });
    });
</script>
<script type="text/javascript">

    $(".myCollectFeeBtn").click(function () {
        $("span[id$='_error']").html("");
        $('.fees_title').html("");
        $('#amount').val("");
        $('#amount_discount').val("0");
        $('#amount_fine').val("0");
        var type = $(this).data("type");
        var amount = $(this).data("amount");
        var group = $(this).data("group");
        var fee_groups_feetype_id = $(this).data("fee_groups_feetype_id");
		 var single_total_fees = $(this).data("single_total_fees");
        var student_fees_master_id = $(this).data("student_fees_master_id");
		var student_transpotr_fees_detail='<?php echo $student['fare']; ?>';
		var student_previous_fees_detail='<?php echo $student['previous_dues']; ?>';
		var student_session_id=<?php echo $student_session_id; ?>;
		
		var fee_fine = $(this).data("fee_fine");
		
		
		//alert(single_total_fees);
		 
        $('.fees_title').html("<b>" + group + "</b> ");
        $('#fee_groups_feetype_id').val(fee_groups_feetype_id);
        $('#student_fees_master_id').val(student_fees_master_id);

        $.ajax({
            type: "post",
            url: '<?php echo site_url("studentfee/geBalanceFee") ?>',
            dataType: 'JSON',
            data: {'fee_groups_feetype_id': fee_groups_feetype_id,'single_total_fees': single_total_fees,'fee_fine': fee_fine,
                'student_fees_master_id': student_fees_master_id,'student_transpotr_fees_detail': student_transpotr_fees_detail,'student_previous_fees_detail': student_previous_fees_detail,'student_session_id':student_session_id},
            success: function (data) {
                if (data.status == "success") {
					 fee_amount = data.balance;
					var discount_group_dropdown='';
					
					
					//alert(data.discount_not_applied);
					$('#discount_group').append(data.discount_not_applied);
                    $('#amount').val(data.balance);
					$('#amount_fine').val(fee_fine);
					
				
					
                   // $('#discount_group').append(discount_group_dropdown);
                    $('#myFeesModal').modal({
                        backdrop: 'static',
                        keyboard: false,
                        show: true
                    });
                }
            }
        });


    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $.extend( $.fn.dataTable.defaults, {
        searching: false,
        ordering:  false,
        paging: false,
        bSort: false,
        info: false
        });
    })
    $(document).ready(function () {
        $('.table-fixed-header').fixedHeader();
    });

//  $(window).on('resize', function () {
//    $('.header-copy').width($('.table-fixed-header').width())
//});

    (function ($) {

        $.fn.fixedHeader = function (options) {
            var config = {
                topOffset: 50
                        //bgColor: 'white'
            };
            if (options) {
                $.extend(config, options);
            }

            return this.each(function () {
                var o = $(this);

                var $win = $(window);
                var $head = $('thead.header', o);
                var isFixed = 0;
                var headTop = $head.length && $head.offset().top - config.topOffset;

                function processScroll() {
                    if (!o.is(':visible')) {
                        return;
                    }
                    if ($('thead.header-copy').size()) {
                        $('thead.header-copy').width($('thead.header').width());
                    }
                    var i;
                    var scrollTop = $win.scrollTop();
                    var t = $head.length && $head.offset().top - config.topOffset;
                    if (!isFixed && headTop !== t) {
                        headTop = t;
                    }
                    if (scrollTop >= headTop && !isFixed) {
                        isFixed = 1;
                    } else if (scrollTop <= headTop && isFixed) {
                        isFixed = 0;
                    }
                    isFixed ? $('thead.header-copy', o).offset({
                        left: $head.offset().left
                    }).removeClass('hide') : $('thead.header-copy', o).addClass('hide');
                }
                $win.on('scroll', processScroll);

                // hack sad times - holdover until rewrite for 2.1
                $head.on('click', function () {
                    if (!isFixed) {
                        setTimeout(function () {
                            $win.scrollTop($win.scrollTop() - 47);
                        }, 10);
                    }
                });

                $head.clone().removeClass('header').addClass('header-copy header-fixed').appendTo(o);
                var header_width = $head.width();
                o.find('thead.header-copy').width(header_width);
                o.find('thead.header > tr:first > th').each(function (i, h) {
                    var w = $(h).width();
                    o.find('thead.header-copy> tr > th:eq(' + i + ')').width(w);
                });
                $head.css({
                    margin: '0 auto',
                    width: o.width(),
                    'background-color': config.bgColor
                });
                processScroll();
            });
        };

    })(jQuery);


$(".applydiscount").click(function () {
        $("span[id$='_error']").html("");
        $('.discount_title').html("");
        $('#student_fees_discount_id').val("");
        var student_fees_discount_id = $(this).data("student_fees_discount_id");
        var modal_title = $(this).data("modal_title");
        student_fees_discount_id

        $('.discount_title').html("<b>" + modal_title + "</b>");

        $('#student_fees_discount_id').val(student_fees_discount_id);
        $('#myDisApplyModal').modal({
            backdrop: 'static',
            keyboard: false,
            show: true
        });



    });




    $(document).on('click', '.dis_apply_button', function (e) {
        var $this = $(this);
        $this.button('loading');

        var discount_payment_id = $('#discount_payment_id').val();
        var student_fees_discount_id = $('#student_fees_discount_id').val();
        var dis_description = $('#dis_description').val();

        $.ajax({
            url: '<?php echo site_url("admin/feediscount/applydiscount") ?>',
            type: 'post',
            data: {
                discount_payment_id: discount_payment_id,
                student_fees_discount_id: student_fees_discount_id,
                dis_description: dis_description
            },
            dataType: 'json',
            success: function (response) {
                $this.button('reset');
                if (response.status == "success") {
                    location.reload(true);
                } else if (response.status == "fail") {
                    $.each(response.error, function (index, value) {
                        var errorDiv = '#' + index + '_error';
                        $(errorDiv).empty().append(value);
                    });
                }
            }
        });
    });

</script>

<script type="text/javascript">
    $(document).ready(function () {
		
        $(document).on('click', '.printSelected', function () {
            var array_to_print = [];
            $.each($("input[name='fee_checkbox']:checked"), function () {
                var fee_session_group_id = $(this).data('fee_session_group_id');
                var fee_master_id = $(this).data('fee_master_id');
                var fee_groups_feetype_id = $(this).data('fee_groups_feetype_id');
				var student_transpotr_fees_detail='<?php echo $student['fare']; ?>';
				var current_student_id='<?php echo $current_student_id;?>';
				
				
                item = {}
                item ["fee_session_group_id"] = fee_session_group_id;
                item ["fee_master_id"] = fee_master_id;
                item ["fee_groups_feetype_id"] = fee_groups_feetype_id;
				item ["student_transpotr_fees_detail"] = student_transpotr_fees_detail;
				item ["current_student_id"] = current_student_id;
				item ["student_session_id"] = '<?php echo $student_session_id;?>';
				
                array_to_print.push(item);
            });
            if (array_to_print.length == 0) {
                alert("no record selected");
            } else {
                $.ajax({
                    url: '<?php echo site_url("studentfee/printNewFeesByGroupArray") ?>',
                    type: 'post',
                    data: {'data': JSON.stringify(array_to_print)},
                    success: function (response) {
						//alert(response)
                      //  Popup(response);
						var win = window.open("", "Title", "toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=780,height=200,top="+(screen.height-400)+",left="+(screen.width-840));
win.document.body.innerHTML = response;
						
						
                    }
                });
            }
        });
    });
	$(function () {
        $(document).on('change', "#discount_group", function () {			
		
			
            var amount = $('option:selected', this).data('disamount');
			
		
			//alert(fee_amount);
			

            var balance_amount = (parseFloat(fee_amount) - parseFloat(amount)).toFixed(2);
			
            if (typeof amount !== typeof undefined && amount !== false) {
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', true).val(amount);
               // $('div#myFeesModal').find('input#amount').val(balance_amount);

            } else {
              //  $('div#myFeesModal').find('input#amount').val(fee_amount);
                $('div#myFeesModal').find('input#amount_discount').prop('readonly', false).val(0);
            }

        });
    });
	
</script>