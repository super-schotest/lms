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

//echo "<pre>"; print_r($fee_applicable); echo "<pre>";die();

//echo "<pre>"; print_r($fee_array); echo "<pre>";

?>


<div class="content-wrapper">
  <section class="content-header">
    <h1> <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection');?><small><?php echo $this->lang->line('student_fee'); ?></small></h1>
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
                <div class="btn-group pull-right"> <a href="<?php echo base_url() ?>studentfee" type="button" class="btn btn-primary btn-xs"> <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('back'); ?></a> </div>
              </div>
            </div>
          </div>
          <!--./box-header-->
          <div class="box-body" style="padding-top:0;">
            <div class="row">
              <div class="col-md-12">
                <div class="sfborder">
                  <div class="col-md-2"> <img width="115" height="115" class="round5" src="<?php echo base_url() . $student['image'] ?>" alt="No Image"> </div>
                  <div class="col-md-10">
                    <div class="row">
                      <table class="table table-striped mb0 font13">
                        <tbody>
                          <tr>
                            <th class="bozero"><?php echo $this->lang->line('name'); ?></th>
                            <td class="bozero"><?php echo $student['firstname'] . " " . $student['lastname'] ?></td>
                            <th class="bozero"><?php echo $this->lang->line('class_section'); ?></th>
                            <td class="bozero"><?php echo $student['class'] . " (" . $student['section'] . ")" ?></td>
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
                            <td><?php echo $student['roll_no']; ?></td>
                          </tr>
                          <tr>
                            <th><?php echo $this->lang->line('category'); ?></th>
                            <td><?php
                                                            foreach ($categorylist as $value) {
                                                                if ($student['category_id'] == $value['id']) {
                                                                    echo $value['category'];
                                                                }
                                                            }
                                                            ?></td>
                            <th><?php echo $this->lang->line('rte'); ?></th>
                            <td><b class="text-danger"> <?php echo $student['rte'];  ?> </b></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div style="background: #dadada; height: 1px; width: 100%; clear: both; margin-bottom: 10px;"> </div>
              </div>
            </div>
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12 col-sm-12">
                    <div class="row">
                      <form role="form" action="<?php echo site_url('studentfee/addnewfee/'.$student_id)?>" method="post" class="">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="col-sm-12">
                          <div class="form-group">
                            <label><?php echo "Month";//$this->lang->line('class'); ?></label>
                            <select autofocus="" id="month1" name="month1" class="form-control" required>
                              <option value=""><?php echo $this->lang->line('select'); ?></option>
                              <?php
                                                    foreach ($month_list as $month) {
                                                        ?>
                              <option value="<?php echo $month['id'] ?>" <?php if (set_value('month1') == $month['id']) echo "selected=selected" ?>><?php echo $month['month'] ?></option>
                              <?php
                                                    }
                                                    ?>
                            </select>
                            <span class="text-danger"><?php echo form_error('month1'); ?></span> </div>
                        </div>
                        <?php //echo "<pre>"; print_r($fee_yearly_record); echo "</pre>"; ?>
                        <!--<div class="col-sm-6">
                                            <div class="form-group">
                                                <label><?php echo "Month";//$this->lang->line('section'); ?></label>
                                                <select  id="month2" name="month2" class="form-control" >
                                                     <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($month_list as $month) {
                                                      ?>
                                                        <option value="<?php echo $month['id'] ?>" <?php if (set_value('month2') == $month['id']) echo "selected=selected" ?>><?php echo $month['month'];  ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('month2'); ?></span>
                                            </div>
                                        </div>-->
                        <div class="col-sm-12">
                          <div class="form-group">
                            <input type="hidden" name="class_id" id="class_id" value="<?=$class_id?>" />
                            <input type="hidden" name="section_id" id="Section_id" value="<?=$class_id?>" />
                            <input type="hidden" name="student_id" id="student_id" value="<?=$student_id?>" />
                            <input type="hidden" name="student_session_id" id="student_session_id" value="<?=$student_session_id?>" />
                            <button type="submit" name="search" value="search_filter" class="btn btn-primary  btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                          </div>
                        </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row no-print">
              <!--<div class="col-xs-12 table-responsive">
                                <a href="#"  class="btn btn-xs btn-info printSelected"><i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?> </a>
                                <?php if($pending_inventory_payment>0){?>
                                 <a href="<?php echo base_url();?>admin/issueitem/issueitemCreateStudent/<?php echo $student_id?>"  class="btn btn-xs btn-danger"><i class="fa fa-money"></i> <?php echo  ' &nbsp;'.$currency_symbol.' '.$pending_inventory_payment; ?> </a>
                                 <?php }

								 ?>
                                <span class="pull-right"><?php echo $this->lang->line('date'); ?>: <?php echo date($this->customlib->getSchoolDateFormat()); ?></span>
                            </div>-->
            </div>
            <?php
						if(!empty($fee_array)){
						?>
            <div class="table-responsive col-md-8" style="box-shadow: 1px 1px 8px 0px;width: 65%;float: left;margin-right: 1.5%;">

              <!--//=========================-->
              <div class="download_label"><?php echo $this->lang->line('student_fees').": ".$student['firstname'] . " " . $student['lastname'] ?> </div>

                <table class="table table-striped table-bordered table-hover ">
                  <thead class="header">
                     <tr>
                      <th align="center" colspan="7" > Fee Detail of <?php echo $month_name; ?> month </th>
                    </tr>
                    <tr>
                      <th align="left" ><?php echo "Fee Head";//$this->lang->line('fees_group'); ?></th>
                      <th align="left" ><?php echo "Fee Type";//$this->lang->line('fees_group'); ?></th>
                      <th align="left" class="text text-left"><?php echo "Total";//$this->lang->line('due_date'); ?></th>
                      <th align="left" class="text text-left"><?php echo "Fine"; ?></th>
                      <th align="left"><?php echo "Discount"; ?></th>
                      <th align="left"><?php echo "Paid"; ?></th>
                      <th align="right" style="text-align:right"><?php echo "Payable"; ?></th>
                      <!-- <th align="left"><?php echo "Balance"; ?></th>-->

                    </tr>
                  </thead>
                  <tbody>
                    <?php
								   $grand_total=0;
								   $fee_type_string='';
                                   foreach ($fee_array as $fee_list_value)
								   {
									  if($hostel_id!='')
									  {
									   $grand_total=$grand_total+$fee_list_value['payble'];
									   $fee_type_string=$fee_type_string.$fee_list_value['fee_type_id'].',';

									?>
                    <tr <?php if( $fee_list_value['payble']==0){ echo 'class="success font12"';}else{echo 'class="danger font12"';}?> >
                      <td ><?php echo $fee_list_value['type'];?></td>
                      <td><?php echo $fee_list_value['category'];?></td>
                      <td><?php echo $fee_list_value['total'];?></td>
                      <td><?php echo $fee_list_value['fine'];?></td>
                      <td><input type="text"  name="dis<?php echo $fee_list_value['fee_type_id'];?>" id="dis<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['dis'];?>" readonly="readonly"/></td>
                      <td><?php echo $fee_list_value['paid'];?></td>
                      <td align="right"><input type="number"  name="payable<?php echo $fee_list_value['fee_type_id'];?>" id="payable<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['payble'];?>"
                                   <?php if( $fee_list_value['payble']==0){ echo 'disabled="disabled" ';}?>                                onkeyup="cal(<?php echo $fee_list_value['fee_type_id'];?>)" /></td>
                      <!-- <td><?php echo $fee_list_value['fine'];?></td>-->

                    </tr>
                  <input type="hidden" name="actual_totalg<?php echo $fee_list_value['fee_type_id'];?>" id="actual_totalg<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['total'];?>" />
                  <input type="hidden" name="actual_fine<?php echo $fee_list_value['fee_type_id'];?>" id="actual_fine<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['fine'];?>" />
                  <input type="hidden" name="actual_discount<?php echo $fee_list_value['fee_type_id'];?>" id="actual_discount<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['dis'];?>" />
                  <input type="hidden" name="actual_paid<?php echo $fee_list_value['fee_type_id'];?>" id="actual_paid<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['paid'];?>" />
                  <input type="hidden" name="actual_payble<?php echo $fee_list_value['fee_type_id'];?>" id="actual_payble<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['payble'];?>" />
                  <?php

							 }
							 else
							 {
								if($fee_list_value['fee_type_id']!=8)
								{

								 $grand_total=$grand_total+$fee_list_value['payble'];
								 $fee_type_string=$fee_type_string.$fee_list_value['fee_type_id'].',';

									?>
                  <tr <?php if( $fee_list_value['payble']==0){ echo 'class="success font12"';}else{echo 'class="danger font12"';}?> >
                    <td ><?php echo $fee_list_value['type'];?></td>
                    <td><?php echo $fee_list_value['category'];?></td>
                    <td><?php echo $fee_list_value['total'];?></td>
                    <td><?php echo $fee_list_value['fine'];?></td>
                    <td><input type="text"  name="dis<?php echo $fee_list_value['fee_type_id'];?>" id="dis<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['dis'];?>" readonly="readonly"/></td>
                    <td><?php echo $fee_list_value['paid'];?></td>
                    <td align="right"><input type="number"  name="payable<?php echo $fee_list_value['fee_type_id'];?>" id="payable<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['payble'];?>"
                                   <?php if( $fee_list_value['payble']==0){ echo 'disabled="disabled" ';}?>                                onkeyup="cal(<?php echo $fee_list_value['fee_type_id'];?>)" /></td>
                    <!-- <td><?php echo $fee_list_value['fine'];?></td>-->

                  </tr>
                  <input type="hidden" name="actual_totalg<?php echo $fee_list_value['fee_type_id'];?>" id="actual_totalg<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['total'];?>" />
                  <input type="hidden" name="actual_fine<?php echo $fee_list_value['fee_type_id'];?>" id="actual_fine<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['fine'];?>" />
                  <input type="hidden" name="actual_discount<?php echo $fee_list_value['fee_type_id'];?>" id="actual_discount<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['dis'];?>" />
                  <input type="hidden" name="actual_paid<?php echo $fee_list_value['fee_type_id'];?>" id="actual_paid<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['paid'];?>" />
                  <input type="hidden" name="actual_payble<?php echo $fee_list_value['fee_type_id'];?>" id="actual_payble<?php echo $fee_list_value['fee_type_id'];?>" value="<?php echo $fee_list_value['payble'];?>" />
                  <?php 	}
							 }
						}



							$fee_type_string=  rtrim($fee_type_string,',');

		                            ?>
                                <input type="hidden"  name="inventory_payble" id="inventory_payble" style="width: 73%;" value="<?php echo $total_purchase-($total_item_dis_receive+$total_item_paid);?>"
                                                       <?php if( $total_purchase-($total_item_dis_receive+$total_item_paid)==0){ echo 'disabled="disabled" ';}?>                                onkeyup="cal()" />
                  <!-- <tr  style="background-color:#2196f3a6"  > when you want to enable inventory un comment the comment of this row
                    <td >Stationary Fees</td>
                    <td >&nbsp;</td>
                    <td><?php echo $total_purchase?></td>
                    <td>0</td>
                    <td>&nbsp;<?php echo $total_item_dis_receive ?></td>
                    <td>&nbsp;<?php echo $total_item_paid?></td>
                    <td align="right" >
                    <input type="number"  name="inventory_payble" id="inventory_payble" style="width: 73%;" value="<?php echo $total_purchase-($total_item_dis_receive+$total_item_paid);?>"
                                           <?php if( $total_purchase-($total_item_dis_receive+$total_item_paid)==0){ echo 'disabled="disabled" ';}?>                                onkeyup="cal()" />
                                         </td>
                  </tr> -->
                    </tbody>

                </table>
                <table class="table table-striped table-bordered table-hover">
                  <tr>
                    <th> Invoice No</th>
                    <th> Payment Date</th>
                    <th> Payment Mode</th>
                    <th> Txn/Cheque No.</th>
                    <th> Comment</th>
                    <th> Action</th>
                  </tr>
                  <tr>
                    <th> <input type="text" name="invoice_no" value="<?php echo $invoice_no;?>" class="form-control" />
                    </th>
                    <th> <input id="due_date" name="due_date" placeholder="Select date" type="text" class="form-control"   value="<?php echo date("d-m-Y"); ?>" />
                    </th>
                    <th> <select name="payment_mode" id="payment_mode" class="form-control" >
                        <option value="Cash">Cash</option>
                        <option value="Cheque">Cheque</option>
                        <option value="Online Payment">Online Payment</option>
                      </select>
                    </th>
                    <th> <input type="text" name="txn_no" id="txn_no" value="" class="form-control" /></th>
                    <th> <textarea name="comment" id="comment" class="form-control"></textarea></th>
                    <th> <button type="submit"  name="Save" value="Save" class="btn btn-success pull-right btn-sm checkbox-toggle"> <span id="grand_total_span" style="font-size: 16px;
    padding: 0px;" >Collect  Rs. <?php echo $grand_total+( $total_purchase-($total_item_dis_receive+$total_item_paid))?> </span>&nbsp;&nbsp; </button>
                    </th>
                  </tr>
                   <tr>
                    <th> Cheque Detail
                    </th>
                    <th><label>Cheque Date</label> <input id="cheque_date" name="cheque_date" placeholder="Select date" type="text" class="form-control"   value="<?php echo date("d-m-Y"); ?>" />
                    </th>
                    <th><label>Bank Name</label> <textarea name="bank_name" id="combank_namement" class="form-control"></textarea></th>
                     <th><label>Branch Name</label>  <textarea name="branch_name" id="branch_name" class="form-control"></textarea></th>


                  </tr>
                </table>
                <input type="hidden" name="feetype_string" id="feetype_string" value="<?php echo $fee_type_string;?>" />
                <input type="hidden" name="grand_total" id="grand_total" value="<?php echo $grand_total;?>" />
                <input type="hidden" name="data_month1" value="<?php echo $data_month1;?>" />
                <input type="hidden" name="data_month2" value="<?php echo $data_month2;?>" />
                <!--<input type="text" name="invoice_no" value="<?php echo $invoice_no;?>" /> -->
                <input type="hidden" name="data_student_session_id" value="<?php echo $data_stu_session_id;?>" />
                <input type="hidden" name="data_stu_id" value="<?php echo $data_stu_id;?>" />

                <!-- <button type="submit"  name="Save" value="Save" class="btn btn-success pull-right btn-sm checkbox-toggle">
                             <span id="grand_total_span" style="font-size: 16px;
    padding: 0px;" >Collect  </span>&nbsp;&nbsp;
                             </button> -->
              </form>
            </div>
            <div class="table-responsive col-md-4"  style="box-shadow: 1px 1px 8px 0px;">

              <!--//=========================-->


                <table class="table table-striped table-bordered table-hover  ">
                  <thead class="header">
                    <tr>
                      <th align="center" colspan="4" > Transaction Detail </th>
                       <th align="right" > <a href="#"  class="btn btn-xs btn-info printSelectedtxn"><i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?> </a>  </th>

                    </tr>
                    <tr >
                      <th align="left" ><?php echo "#";//$this->lang->line('fees_group'); ?></th>
                      <th align="left" ><?php echo "Invoice";//$this->lang->line('fees_group'); ?></th>
                      <th align="left" class="text text-left"><?php echo "Month";//$this->lang->line('due_date'); ?></th>

                      <th align="left"><?php echo "Date"; ?></th>
                      <th align="left" class="text text-left"><?php echo "( &#2352; ) Amount "; ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
									$grand_total=0;
									//echo "<pre>"; print_r($payment_list); echo "</pre>"; die();
                                   foreach ($payment_list as $payment_list_value)
								   {
									$grand_total=$grand_total+ $payment_list_value->total;

									?>
                                    <tr style="background-color:#00bfff" >
                                      <td align="left">
                                      <input class="checkbox"  type="checkbox"  name="fee_txn_checkbox" data-invoice_id="<?php echo $payment_list_value->invoice_id ?>"  data-month="<?php echo $payment_list_value->month ?>"  data-month_name="<?php echo $payment_list_value->month_name ?>"   data-student_session_id="<?php echo $payment_list_value->student_session_id ?>" >
                                      </td>
                                      <td ><?php echo $payment_list_value->invoice_id;?></td>


                                       <td ><?php echo $payment_list_value->month_name;?></td>
                                      <td><?php echo date("d-m-Y",strtotime($payment_list_value->payment_date));?></td>
                                       <td> &#2352; <?php echo $payment_list_value->total;?></td>
                                    </tr>
                                    <?php

							       }


		                            ?>

                  </tbody>

                  <tr>
                  <th colspan="4"> Grand Total</th>
                  <td> &#2352;  <?php echo $grand_total;?></td>
                  </tr>


                </table>



                <!-- <button type="submit"  name="Save" value="Save" class="btn btn-success pull-right btn-sm checkbox-toggle">
                             <span id="grand_total_span" style="font-size: 16px;
    padding: 0px;" >Collect  </span>&nbsp;&nbsp;
                             </button> -->

            </div>
            <?php  }?>
            <?php if(!empty($fee_yearly_record))
			{
			//echo "<pre>";print_r($fee_yearly_record);echo "</pre>";die();

			?>

             <div class="table-responsive col-md-12" style="box-shadow: 1px 1px 8px 0px;width:  ;margin-top:2%" id="DivIdToPrint"
             >

             <span id="button_hide"><a onclick='printtag("DivIdToPrint");' style="cursor: pointer;
    background-color: #1a1b19;
    color: #FFF;
    border-radius: 4px;
    padding: 4px;
    margin-bottom: -47px;" > <i class="fa fa-print fa-1.5x"></i> Print</a></span>

    <div style="background-color:#ffc107"   ><h3 style="text-align:center">Student fee record for session <?php echo $session_name?> </h3> </div>


              <?php if(!empty($fee_applicable_in_current_class))
			    {
				     $grand_total=0;
					  $grand_dis=0;
					  $grand_payable=0;
					  $grand_paid=0;
					  $grand_bal=0;
				?>
                <table class="table table-striped table-history table-hover" >

                  <tr>
                   <th> Month </th>
                  <?php $fee_applicable_string_array=array();
				    foreach($fee_applicable_in_current_class as $ex_key => $fee_aplicable_list_value) { ?>

                    <th> <?php echo $fee_aplicable_list_value->type?></th>

                   <?php
				   $fee_applicable_string_array[]=$fee_aplicable_list_value->id;
				    }

					?>
                  <th> Total</th>
                  <th> Discount</th>
                  <th> Payable</th>
                  <th>Paid</th>
                   <th>Balance</th>
                  </tr> <!--------------------  Table head end---------------------->
                  <?php  foreach ($fee_yearly_record as $ex_key => $fee_yearly_record_list) { //   month row start


				  foreach ($fee_yearly_record_list as $ex_key => $fee_yearly_record_list_value){ // fee arrar   Start ===================
				  $inventory_purchase=$fee_yearly_record_list_value->total_purchase;
				  $inventory_dis=$fee_yearly_record_list_value->total_item_dis;
				  $inventory_paid=$fee_yearly_record_list_value->total_item_paid;
				  $inventory_balance=$fee_yearly_record_list_value->total_stationary_value;



				  if($fee_yearly_record_list_value->hostel_id!='')
				  {
				  ?>
                  <tr>
                  <th> <?php echo $fee_yearly_record_list_value->month_name;?></th>
                  <?php





				  $total_amount=0;
				  $total_dis=0;
				  $total_paid=0;
				  $total_payable=0;
				  $total_bal=0;
				  foreach ($fee_yearly_record_list_value->fee_array as $ex_key => $fee_yearly_fee_array_list_value){// td print
				/*echo $fee_yearly_fee_array_list_value['fee_head_id'];
				echo "</br>";*/
				//print_r($fee_applicable_string_array);

				 // echo "tu,";
				  $total_amount=$total_amount+ $fee_yearly_fee_array_list_value['total_fees'];
				  $total_dis= $total_dis+ $fee_yearly_fee_array_list_value['total_dis_available'];
				  $total_paid= $total_paid+ $fee_yearly_fee_array_list_value['total_fees_paid'];


				  ?>
                 <td> <?php echo $fee_yearly_fee_array_list_value['total_fees'];?></td>

				<?php


				  } //  td print end======
				$total_payable=$total_amount-$total_dis;
				$total_bal=$total_payable-$total_paid;
				$grand_total= $grand_total+$total_amount;
				$grand_dis=$grand_dis+$total_dis;
				$grand_payable=$grand_payable+$total_payable;
				$grand_paid=$grand_paid+$total_paid;
				$grand_bal=$grand_bal+$total_bal;

				?>
                  <td> <?php echo $total_amount;?></td>
                  <td> <?php echo $total_dis;?></td>
                  <td> <?php echo $total_payable;?></td>
                  <td> <?php echo $total_paid;?></td>
                  <td <?php if($total_bal<=0){echo 'style="background-color:#4caf50e3;color:white"';} else{echo 'style="background-color:#ff0000a8;color:white"';}?>> <?php echo $total_bal;?></td>
                  </tr>
                  <?php

				  }
				  else{


				  ?>
                  <tr>
                  <th> <?php echo $fee_yearly_record_list_value->month_name;?></th>
                  <?php
				  $total_amount=0;
				  $total_dis=0;
				  $total_paid=0;
				  $total_payable=0;
				  $total_bal=0;
				  foreach ($fee_yearly_record_list_value->fee_array as $ex_key => $fee_yearly_fee_array_list_value){// td print
				/*echo $fee_yearly_fee_array_list_value['fee_head_id'];
				echo "</br>";*/
				//print_r($fee_applicable_string_array);

				 // echo "tu,";
				 if($fee_yearly_fee_array_list_value['fee_head_id']!=8)
				 {
				  $total_amount=$total_amount+ $fee_yearly_fee_array_list_value['total_fees'];
				  $total_dis= $total_dis+ $fee_yearly_fee_array_list_value['total_dis_available'];
				  $total_paid= $total_paid+ $fee_yearly_fee_array_list_value['total_fees_paid'];


				  ?>
                 <td> <?php echo $fee_yearly_fee_array_list_value['total_fees'];?></td>

				<?php


				 }
				 else
				 {
					$total_amount=$total_amount+ 0;
				  $total_dis= $total_dis+ $fee_yearly_fee_array_list_value['total_dis_available'];
				  $total_paid= $total_paid+ $fee_yearly_fee_array_list_value['total_fees_paid'];


				  ?>
                 <td> <?php echo "0";?></td>

				<?php
				 }

				 } //  td print end======
				$total_payable=$total_amount-$total_dis;
				$total_bal=$total_payable-$total_paid;
				$grand_total= $grand_total+$total_amount;
				$grand_dis=$grand_dis+$total_dis;
				$grand_payable=$grand_payable+$total_payable;
				$grand_paid=$grand_paid+$total_paid;
				$grand_bal=$grand_bal+$total_bal;

				?>
                  <td> <?php echo $total_amount;?></td>
                  <td> <?php echo $total_dis;?></td>
                  <td> <?php echo $total_payable;?></td>
                  <td> <?php echo $total_paid;?></td>
                  <td <?php if($total_bal<=0){echo 'style="background-color:#4caf50e3;color:white"';} else{echo 'style="background-color:#ff0000a8;color:white"';}?>> <?php echo $total_bal;?></td>
                  </tr>
                  <?php



				  }






				   }// fee arrar end===================

				   }//---- month row end?>

                  <tr>

                  <td colspan="<?php echo sizeof($fee_applicable_in_current_class)+1; ?>" align="right"><b>Grand Total</b></td>
                  <td><b><?=$grand_total?></b></td>
                  <td><b><?=$grand_dis?></b></td>
                  <td><b><?=$grand_payable?></b></td>
                  <td><b><?=$grand_paid?></b></td>
                   <td><b><?=$grand_bal?></b></td>
                  </tr>

                  </table>
                  <?php }?>
                  <!-- <div style="background-color:#ffc107"   ><h3 style="text-align:center">Stationary fees for session <?php echo $session_name?></h3> </div>
                 <table class="table table-striped table-history table-hover example" style="width:100%" >
                 <tr>
                 <th>Head</th>
                 <th>Amount</th>
                 <th>Dis</th>
                 <th>Payable</th>
                 <th>Paid</th>
                 <th>Balance</th>
                 </tr>

                 <tr>
                 <td>Stationary Fees</td>
                 <td><?=$inventory_purchase?></td>
                 <td><?=$inventory_dis?></td>
                  <td><?=$inventory_purchase-$inventory_dis?></td>
                 <td><?=$inventory_paid?></td>
                 <td <?php if($inventory_balance<=0){echo 'style="background-color:#4caf50e3;color:white"';} else{echo 'style="background-color:#ff0000a8;color:white"';}?>><?=$inventory_balance?></td>
                 </tr>

                 </table>

             </div> -->
             <?php }?>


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
                <span class="text-danger" id="recipt_no"></span> </div>
            </div>
            <div class="form-group">
              <label for="inputPassword3" class="col-sm-3 control-label"><?php echo "Fee ".$this->lang->line('amount'); ?> </label>
              <div class="col-sm-9">
                <input type="text" autofocus="" class="form-control modal_amount" id="amount" value="0"  >
                <span class="text-danger" id="amount_error"></span> </div>
            </div>
            <div class="form-group">
              <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('discount'); ?> <?php echo $this->lang->line('group'); ?></label>
              <div class="col-sm-9">
                <select class="form-control modal_discount_group" id="discount_group">
                  <option value=""><?php echo $this->lang->line('select'); ?></option>
                </select>
                <span class="text-danger" id="amount_error"></span> </div>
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
                    <span class="text-danger" id="amount_fine_error"></span> </div>
                </div>
              </div>
              <!--./col-sm-9-->
            </div>
            <div class="form-group">
              <label for="inputPassword3" class="col-sm-3 control-label"><?php echo $this->lang->line('payment'); ?> <?php echo $this->lang->line('mode'); ?></label>
              <div class="col-sm-9">
                <label class="radio-inline">
                  <input type="radio" name="payment_mode_fee" value="Cash" checked="checked">
                  <?php echo $this->lang->line('cash'); ?> </label>
                <label class="radio-inline">
                  <input type="radio" name="payment_mode_fee" value="Cheque">
                  <?php echo $this->lang->line('cheque'); ?> </label>
                <label class="radio-inline">
                  <input type="radio" name="payment_mode_fee" value="Online Payment">
                  <?php echo "Online Payment"; ?> </label>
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
                <span class="text-danger" id="discount_payment_id_error"></span> </div>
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
        <a class="btn btn-danger btn-discountdel"><?php echo $this->lang->line('revert'); ?></a> </div>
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
        <a class="btn btn-danger btn-ok"><?php echo $this->lang->line('revert'); ?></a> </div>
    </div>
  </div>
</div>
<script>
function cal(id_val)
{
	var feetypr_string=document.getElementById('feetype_string').value
	var grand_total=document.getElementById('grand_total').value
	feetype_array=feetypr_string.split(",");

	size=feetype_array.length ;
	//alert(size);
	var sum=0;
	for(i=0;i<size;i++)
	{
		var data=parseFloat(document.getElementById('payable'+feetype_array[i]).value)
		sum= sum + data;
	}
	sum= sum + parseFloat(document.getElementById('inventory_payble').value)
    //alert(sum);
	document.getElementById("grand_total_span").innerHTML = 'Collect Rs.'+sum;



}
</script>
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
<script type="text/javascript">
    $(document).ready(function () {
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';

        $('#date').datepicker({
            //  format: "dd-mm-yyyy",
            format: date_format,
            autoclose: true
        });

        $("#btnreset").click(function () {
            $("#form1")[0].reset();
        });

    });
</script>
<script>
    $(document).ready(function () {
        $('.detail_popover').popover({
            placement: 'right',
            trigger: 'hover',
            container: 'body',
            html: true,
            content: function () {
                return $(this).closest('td').find('.fee_detail_popover').html();
            }
        });

        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';
        $('#due_date').datepicker({
            format: date_format,
            autoclose: true
        });
		$('#cheque_date').datepicker({
            format: date_format,
            autoclose: true
        });
    });


</script>

<script type="text/javascript">
    $(document).ready(function () {

        $(document).on('click', '.printSelectedtxn', function () {
            var array_to_print = [];

            $.each($("input[name='fee_txn_checkbox']:checked"), function () {
                var invoice_id = $(this).data('invoice_id');
                var student_session_id = $(this).data('student_session_id');
				 var month = $(this).data('month');
				  var month_name = $(this).data('month_name');
				var student_id=<?=$student_id?>

                item = {}
                item ["invoice_id"] = invoice_id;
                item ["student_session_id"] = student_session_id;
				item ["month"] = month;
				item ["month_name"] = month_name;

				item ["student_id"] = student_id;


                array_to_print.push(item);
            });
            if (array_to_print.length == 0) {
                alert("no record selected");
            } else {


                $.ajax({
                    url: '<?php echo site_url("studentfee/printtxn") ?>',
                    type: 'post',
                    data: {'data': JSON.stringify(array_to_print)},
                    success: function (response) {
						//alert(response)
                        Popup(response);
						var win = window.open("", "Title", "toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=780,height=200,top="+(screen.height-400)+",left="+(screen.width-840));
win.document.body.innerHTML = response;


                    }
                });



				}
        });
    });



function printtag() {
    var divToPrint = document.getElementById('DivIdToPrint');
    var htmlToPrint = '' +
        '<style type="text/css">' +
        'table th, table td {' +
        'border:1px solid #9e9e9e;' +
		'text-align: left;' +
        'padding;0.5em;' +
        '}' +
		'table th {' +
        'background-color:#00bcd494' +

        '}' +
		'#button_hide {' +
        'display: none' +

        '}'+

        '</style>';
    htmlToPrint += divToPrint.outerHTML;
    newWin = window.open("");

    newWin.document.write(htmlToPrint);
    newWin.print();
    newWin.close();
    }
</script>
<style>
.table-history>thead>tr>th, .table-history>tbody>tr>th, .table-history>tfoot>tr>th, .table-history>thead>tr>td, .table-history>tbody>tr>td, .table-history>tfoot>tr>td{
    border: 1px solid #9e9e9e;
}
.table-history>thead>tr>th, .table-history>tbody>tr>th, .table-history>tfoot>tr>th{
    background-color:#00bcd494;
}
</style>
