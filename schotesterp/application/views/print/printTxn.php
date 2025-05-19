<?php

/*echo "<pre>";

print_r($record);

echo "</pre>";*/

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
            <?php echo $this->lang->line('class'); ?>: <?php echo $student['class'] . " (" . $student['section'] . ")"; ?>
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
            <?php //echo rtrim($fee_month_string,',');?>
            </strong>
            </address>
          </div>
        </div>
        <hr style="margin-top: 0px;margin-bottom: 0px;" />
        <div class="row">
          <?php
								$sum=0;
								$discount=0;
								 if(!empty($fees_array))
									{?>
          <table class="table table-striped table-responsive" style="font-size: 8pt;">
            <thead style="background-color:#8bc34a">
            <th><?php echo "Fee Head"; ?></th>
             <th style="text-align: right;"><?php echo "Discount"; ?></th>
              <th style="text-align: right;"><?php echo "Paid"; ?></th>
                </thead>
            <tbody>
<?php 
				foreach ($fees_array as $ex_key => $fee_list_value)
				{
				$sum=$sum+$fee_list_value['amount'];
				$discount=$discount+$fee_list_value['dis'];
										
			    ?>
              <tr  class="dark-gray">
                <td><?php echo $fee_list_value['fee_head'] ;?></td>
                <td align="right"><?php echo  $fee_list_value['dis'] ;?></td>
                <td align="right"><?php echo  $fee_list_value['amount'] ;?></td>
                
                
              </tr>
              <?php }?>
            </tbody>
          </table>
          <table class="table table-striped table-responsive" style="font-size: 8pt;">
            <thead>
            <th><?php echo "Grand Total"; ?></th>
           <!-- <th style="text-align: right;"><?php echo $discount; ?></th>-->
             <th style="text-align: right;"><?php echo $sum; ?></th>
              
                </thead>
          </table>
          <table class="table table-striped table-responsive" style="font-size: 8pt;">
            <!--<tr>
              <th style="width: 75%;"></th>
              <th  ><?php echo "Late Payment"; ?></th>
              <th style="text-align: right;" ><?php echo $gt_fine; ?></th>
            </tr>
            <tr>
              <th style="width: 75%;"></th>
              <th ><?php echo "Cheque Bounce"; ?></th>
              <th style="text-align: right;" >0.00</th>
            </tr>-->
            <!--<tr>
              <th style="width: 75%;"></th>
              <th  ><?php echo "Previous month dues"; ?></th>
              <th style="text-align: right;" ><?php if($dues<0){ echo -($dues);}else{ $dues;} ?></th>
            </tr>-->
            <!--<tr>
              <th style="width: 50%;"></th>
              <th  ><?php echo "Discount(-)"; ?></th>
              <th style="text-align: right;" ><?php echo $discount; ?></th>
            </tr>-->
          </table>
          <hr style="margin-top: 0px;margin-bottom: 0px;" />
          
          <table class="table table-striped table-responsive" style="font-size: 8pt;">
            <thead>
            <th><?php echo "Recipt No/Month"; ?></th>
              <th><?php echo "Mode of Payment"; ?></th>
              <th><?php echo "Cheque No"; ?></th>
             <!-- <th style="text-align:right"><?php echo "Amount Paid"; ?></th>-->
                </thead>
            <tr>
              <td><?php echo $invoice_striing;?> <br> <?php echo " ". $month_name;?></td>
              <td><?php echo $fee_list_value['payment_mode'];?></td>
              <td><?php echo "";;?></td>
              
            </tr>
            <!--<tr>
              <th> Balance Pending amount</th>
              <td></td>
              <td></td>
              <td align="right"><?php $tem_bpa= (($sum+$gt_fine)-$gt_discount)-$gt_paid_amount;  if($dues<0){  if($tem_bpa>0){echo $tem_bpa-($dues);} else{echo -($dues);}} else{ if($tem_bpa>0){echo $tem_bpa;} else{echo "0.00";}}?></td>
            </tr>-->
          </table>
          <br>
          &nbsp; Signature
          <hr style="margin-top: 0px;margin-bottom: 0px;" />
          <br />
          <table class="table table-striped table-responsive" style="font-size: 10pt;">
            <thead>
            <th style="width:50px"><?php echo "Note"; ?></th>
              <th> ALL FEES ONCE PAID WILL NOT BE REFUNDABLE <br></th>
                </thead>
          </table>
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

