<?php
/*echo "<pre>";
print_r($student_Array);
echo "</pre>";*/
?>

<!DOCTYPE html>
<html>
<head>
<title>Demand</title>
<!--| Required meta tags |-->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!--| Google Fonts API |-->
<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"/>
<!--| CDN for font-awesome icon |-->
<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous"/>
<!--| CDN for Bootstrap4 CSS |-->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<!--| Custom CSS |-->
<style type="text/css">
.table {
	width: 49%;
	margin: 5px;
	border: 2px solid #ccc;
	font-size:11px;
}
</style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <?php 

      if (!empty($student_Array))
	  {
		 
		 foreach ($student_Array as $due_fee_key => $due_fee_value)
			{
				
											  if($due_fee_value->hostel_id!='') 
									          {	
											//echo "<pre>"; print_r($due_fee_value->hostel_id); echo "</pre>";	
											$current_total_fees=0;
											$current_total_fees_paid=0;
											$current_total_dis_available=0;
											$current_total_dis_paid=0;
											$current_total_fine=0;
											$current_total_fine_paid=0;
											
											$total_fees=0;
											$total_fees_paid=0;
											$total_dis_available=0;
											$total_dis_paid=0;
											$total_fine=0;
											$total_fine_paid=0;
											
											?>
    <?php // echo $due_fee_value->name
											
											if($due_fee_value->month!=1)
											{
											?>
    <div class="col-md-6" style="float:left;width:49.5%;margin-bottom:2%;height:520px" >
      <table class="table table-striped" style="width:100%">
        <thead>
          <tr >
            <th rowspan="2" ><img src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>" height="50" width="50"> </th>
            <th colspan="4" style="text-align:center;border-bottom:0px;font-size:15px" ><span style="margin-left:-40px"><?php echo $settinglist[0]['name']; ?></span> </th>
          </tr>
          <tr>
            <td colspan="4" align="center" style="border-top:0px;font-size:9px"><span style="margin-left:-55px"><?php echo $settinglist[0]['address']; ?> <?php echo "Ph. "; ?>: <?php echo $settinglist[0]['phone']; ?></span></td>
          </tr>
          <tr>
            <th colspan="5" style="text-align:center"  >Demand for the month of <?php echo $month_name ?></th>
          </tr>
          <tr>
            <td colspan="3" style="font-size:9px">Name: <?php echo $due_fee_value->name?></td>
            <td colspan="2" style="font-size:9px"> Roll no. <?php echo $due_fee_value->roll_no?></td>
          </tr>
          <tr>
            <td colspan="3" style="font-size:9px">Admission no. <?php echo $due_fee_value->admission_no?></td>
            <td colspan="2" style="font-size:9px">Class: <?php echo $due_fee_value->class?>/<?php echo $due_fee_value->section?></td>
          </tr>
          <tr>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">FeeHead&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Total</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Adj.</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Paid</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Balance</th>
          </tr>
        </thead>
        <tbody>
          <?php 
											//	echo "<pre>"; print_r($due_fee_value->current_month); echo"</pre>";
                                            foreach ($due_fee_value->current_month as  $current_fee)
											{
										   $current_total_fees=$current_total_fees+$current_fee['total_fees'];
										   $current_total_fees_paid=$current_total_fees_paid+$current_fee['total_fees_paid'];
										   $current_total_dis_available=$current_total_dis_available+$current_fee['total_dis_available'];
											$current_total_dis_paid=$current_total_dis_paid+$current_fee['toal_dis_paid'];;
											$current_total_fine=$current_total_fine+$current_fee['total_fine'];;
											$current_total_fine_paid=$current_total_fine_paid+$current_fee['total_fine_paid'];	
											?>
          <tr>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['type'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_dis_available'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees_paid'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
          </tr>
          <?php }?>
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Total </th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php echo $total= ($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid) ?></th>
          </tr>
          <?php 
											  $current_dues= ($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid);  
											 foreach ($due_fee_value->fee_array as  $backdues_fee)
											{
											
												
										   $total_fees=$total_fees+$backdues_fee['total_fees'];
										   $total_fees_paid=$total_fees_paid+$backdues_fee['total_fees_paid'];
										   $total_dis_available=$total_dis_available+$backdues_fee['total_dis_available'];
										   $total_dis_paid=$total_dis_paid+$backdues_fee['toal_dis_paid'];;
										   $total_fine=$total_fine+$current_fee['total_fine'];;
										   $total_fine_paid=$total_fine_paid+$backdues_fee['total_fine_paid'];	
											}
											?>
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Back Dues</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
											 
												echo $back_dues-$current_dues+$due_fee_value->total_stationary_value; ;   
											   ?></th>
          </tr>
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Grand Total (amount payable)</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											  echo $back_dues+$due_fee_value->total_stationary_value; ;
											  ?>
            </th>
          </tr>
           <tr>
          <td colspan="5"> <span style="font-size:10px"><b>Note:</b> In case of any doubt please come with old payment receipt.</span></td>
          </tr>
        </tbody>
          </tbody>
        
      </table>
    
    </div>
    <?php
                                               
											}
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================				
											if($due_fee_value->month==1)
											{
											
											?>
    <div class="col-md-6" style="float:left;width:49.5%;margin-bottom:2%;height:520px" >
      <table class="table table-striped" style="width:100%">
        <thead>
          <tr >
            <th rowspan="2" ><img src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>" height="50" width="50"> </th>
            <th colspan="4" style="text-align:center;border-bottom:0px;font-size:15px" ><span style="margin-left:-40px"><?php echo $settinglist[0]['name']; ?></span> </th>
          </tr>
          <tr>
            <td colspan="4" align="center" style="border-top:0px;font-size:9px"><span style="margin-left:-55px"><?php echo $settinglist[0]['address']; ?> <?php echo "Ph. "; ?>: <?php echo $settinglist[0]['phone']; ?></span></td>
          </tr>
          <tr>
            <th colspan="5" style="text-align:center"  >Demand for the month of <?php echo $month_name ?></th>
          </tr>
          <tr>
            <td colspan="3" style="font-size:9px">Name: <?php echo $due_fee_value->name?></td>
            <td colspan="2" style="font-size:9px"> Roll no. <?php echo $due_fee_value->roll_no?></td>
          </tr>
          <tr>
            <td colspan="3" style="font-size:9px">Admission no. <?php echo $due_fee_value->admission_no?></td>
            <td colspan="2" style="font-size:9px">Class: <?php echo $due_fee_value->class?>/<?php echo $due_fee_value->section?></td>
          </tr>
          <tr>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">FeeHead&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Total</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Adj.</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Paid</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Balance</th>
          </tr>
        </thead>
        <tbody>
          <?php 
											//	echo "<pre>"; print_r($due_fee_value->current_month); echo"</pre>";
                                            foreach ($due_fee_value->fee_array as  $current_fee)
											{
										   $current_total_fees=$current_total_fees+$current_fee['total_fees'];
										   $current_total_fees_paid=$current_total_fees_paid+$current_fee['total_fees_paid'];
										   $current_total_dis_available=$current_total_dis_available+$current_fee['total_dis_available'];
											$current_total_dis_paid=$current_total_dis_paid+$current_fee['toal_dis_paid'];;
											$current_total_fine=$current_total_fine+$current_fee['total_fine'];;
											$current_total_fine_paid=$current_total_fine_paid+$current_fee['total_fine_paid'];	
											?>
          <tr>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['type'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_dis_available'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees_paid'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
          </tr>
          <?php }?>
            <tr>
            <td style="border-right: 1px solid #ddd;">Stationary payment</td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_purchase; ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_item_dis; ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_item_paid; ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_stationary_value; ?></td>
          </tr>
          
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Grand Total (amount payable) </th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php echo  $total= ($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid))?></th>
          </tr>
          <?php 
											  $current_dues=($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid));  
											 foreach ($due_fee_value->fee_array as  $backdues_fee)
											{
											
												
										   $total_fees=$total_fees+$backdues_fee['total_fees'];
										   $total_fees_paid=$total_fees_paid+$backdues_fee['total_fees_paid'];
										   $total_dis_available=$total_dis_available+$backdues_fee['total_dis_available'];
										   $total_dis_paid=$total_dis_paid+$backdues_fee['toal_dis_paid'];;
										   $total_fine=$total_fine+$current_fee['total_fine'];;
										   $total_fine_paid=$total_fine_paid+$backdues_fee['total_fine_paid'];	
											}
											?>
          <!--<tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Back Dues</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
											  
												//echo $back_dues-$current_dues;   
											   ?></th>
          </tr>-->
         <!-- <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Grand Total (amount payable)</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											 // echo $back_dues+$due_fee_value->total_stationary_value;
											  ?>
            </th>
          </tr>-->
           <tr>
          <td colspan="5"> <span style="font-size:10px"><b>Note:</b> In case of any doubt please come with old payment receipt.</span></td>
          </tr>
        </tbody>
      </table>
      
    </div>
    <?php
                                               
												
											}
											//===========================END April Month demand==================
											//===========================End April Month demand==================
											//===========================End April Month demand==================
											?>
    <?php 
											}
											else
							                {//=========================
											
											
												
											//echo "<pre>"; print_r($due_fee_value->hostel_id); echo "</pre>";	
											$current_total_fees=0;
											$current_total_fees_paid=0;
											$current_total_dis_available=0;
											$current_total_dis_paid=0;
											$current_total_fine=0;
											$current_total_fine_paid=0;
											
											$total_fees=0;
											$total_fees_paid=0;
											$total_dis_available=0;
											$total_dis_paid=0;
											$total_fine=0;
											$total_fine_paid=0;
											
											?>
    <?php // echo $due_fee_value->name
											
											if($due_fee_value->month!=1)
											{
											?>
    <div class="col-md-6" style="float:left;width:49.5%;margin-bottom:2%;height:520px" >
      <table class="table table-striped" style="width:100%">
        <thead>
          <tr >
            <th rowspan="2" ><img src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>" height="50" width="50"> </th>
            <th colspan="4" style="text-align:center;border-bottom:0px;font-size:15px" ><span style="margin-left:-40px"><?php echo $settinglist[0]['name']; ?></span> </th>
          </tr>
          <tr>
            <td colspan="4" align="center" style="border-top:0px;font-size:9px"><span style="margin-left:-55px"><?php echo $settinglist[0]['address']; ?> <?php echo "Ph. "; ?>: <?php echo $settinglist[0]['phone']; ?></span></td>
          </tr>
          <tr>
            <th colspan="5" style="text-align:center"  >Demand for the month of <?php echo $month_name ?></th>
          </tr>
           <tr>
            <td colspan="3" style="font-size:9px">Name: <?php echo $due_fee_value->name?></td>
            <td colspan="2" style="font-size:9px"> Roll no. <?php echo $due_fee_value->roll_no?></td>
          </tr>
          <tr>
            <td colspan="3" style="font-size:9px">Admission no. <?php echo $due_fee_value->admission_no?></td>
            <td colspan="2" style="font-size:9px">Class: <?php echo $due_fee_value->class?>/<?php echo $due_fee_value->section?></td>
          </tr>
          <tr>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">FeeHead&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Total</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Adj.</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Paid</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Balance</th>
          </tr>
        </thead>
        <tbody>
          <?php 
											//	echo "<pre>"; print_r($due_fee_value->current_month); echo"</pre>";
                                            foreach ($due_fee_value->current_month as  $current_fee)
											{
											if($current_fee['fee_head_id']!=8)	
										   $current_total_fees=$current_total_fees+$current_fee['total_fees'];
										   $current_total_fees_paid=$current_total_fees_paid+$current_fee['total_fees_paid'];
										   $current_total_dis_available=$current_total_dis_available+$current_fee['total_dis_available'];
											$current_total_dis_paid=$current_total_dis_paid+$current_fee['toal_dis_paid'];;
											$current_total_fine=$current_total_fine+$current_fee['total_fine'];;
											$current_total_fine_paid=$current_total_fine_paid+$current_fee['total_fine_paid'];	
											?>
          <tr>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['type'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_dis_available'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees_paid'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
          </tr>
          <?php }?>
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Total </th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php echo  $total=($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid) ?></th>
          </tr>
          <?php 
											  $current_dues= ($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid);  
											 foreach ($due_fee_value->fee_array as  $backdues_fee)
											{
											
											if($backdues_fee['fee_head_id']!=8)
											{		
										   $total_fees=$total_fees+$backdues_fee['total_fees'];
										   $total_fees_paid=$total_fees_paid+$backdues_fee['total_fees_paid'];
										   $total_dis_available=$total_dis_available+$backdues_fee['total_dis_available'];
										   $total_dis_paid=$total_dis_paid+$backdues_fee['toal_dis_paid'];;
										   $total_fine=$total_fine+$current_fee['total_fine'];;
										   $total_fine_paid=$total_fine_paid+$backdues_fee['total_fine_paid'];	
											}}
											?>
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Back Dues</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
											   
												echo $back_dues-$current_dues+$due_fee_value->total_stationary_value;  
											   ?></th>
          </tr>
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Grand Total (amount payable)</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											   echo $back_dues+$due_fee_value->total_stationary_value;
											  ?>
            </th>
          </tr>
           <tr>
         <td colspan="5"> <span style="font-size:10px"><b>Note:</b> In case of any doubt please come with old payment receipt.</span></td>
          </tr>
        </tbody>
          </tbody>
        
      </table>
   
    </div>
    <?php
                                               
											}
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================
							//================================April MOnth Demand=====================				
											if($due_fee_value->month==1)
											{
											
											?>
    <div class="col-md-6" style="float:left;width:49.5%;margin-bottom:2%;height:520px" >
      <table class="table table-striped" style="width:100%">
        <thead>
          <tr >
            <th rowspan="2" ><img src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>" height="50" width="50"> </th>
            <th colspan="4" style="text-align:center;border-bottom:0px;font-size:15px" ><span style="margin-left:-40px"><?php echo $settinglist[0]['name']; ?></span> </th>
          </tr>
          <tr>
            <td colspan="4" align="center" style="border-top:0px;font-size:9px"><span style="margin-left:-55px"><?php echo $settinglist[0]['address']; ?> <?php echo "Ph. "; ?>: <?php echo $settinglist[0]['phone']; ?></span></td>
          </tr>
          <tr>
            <th colspan="5" style="text-align:center"  >Demand for the month of <?php echo $month_name ?></th>
          </tr>
           <tr>
            <td colspan="3" style="font-size:9px">Name: <?php echo $due_fee_value->name?></td>
            <td colspan="2" style="font-size:9px"> Roll no. <?php echo $due_fee_value->roll_no?></td>
          </tr>
          <tr>
            <td colspan="3" style="font-size:9px">Admission no. <?php echo $due_fee_value->admission_no?></td>
            <td colspan="2" style="font-size:9px">Class: <?php echo $due_fee_value->class?>/<?php echo $due_fee_value->section?></td>
          </tr>
          <tr>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">FeeHead&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Total</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Adj.</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Paid</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Balance</th>
          </tr>
        </thead>
        <tbody>
          <?php 
											//	echo "<pre>"; print_r($due_fee_value->current_month); echo"</pre>";
                                            foreach ($due_fee_value->fee_array as  $current_fee)
											{
											if($current_fee['fee_head_id']!=8)
											{
										   $current_total_fees=$current_total_fees+$current_fee['total_fees'];
										   $current_total_fees_paid=$current_total_fees_paid+$current_fee['total_fees_paid'];
										   $current_total_dis_available=$current_total_dis_available+$current_fee['total_dis_available'];
											$current_total_dis_paid=$current_total_dis_paid+$current_fee['toal_dis_paid'];;
											$current_total_fine=$current_total_fine+$current_fee['total_fine'];;
											$current_total_fine_paid=$current_total_fine_paid+$current_fee['total_fine_paid'];	
											?>
          <tr>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['type'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_dis_available'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $current_fee['total_fees_paid'] ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
          </tr>
          <?php }}?>
          
           <tr>
            <td style="border-right: 1px solid #ddd;">Stationary payment</td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_purchase; ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_item_dis; ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_item_paid; ?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $due_fee_value->total_stationary_value; ?></td>
          </tr>
          <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Grand Total (amount payable) </th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php echo  $total=($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid))?></th>
          </tr>
          <?php 
											  $current_dues=($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid));  
											 foreach ($due_fee_value->fee_array as  $backdues_fee)
											{
											if($backdues_fee['fee_head_id']!=8)
											{
												
										   $total_fees=$total_fees+$backdues_fee['total_fees'];
										   $total_fees_paid=$total_fees_paid+$backdues_fee['total_fees_paid'];
										   $total_dis_available=$total_dis_available+$backdues_fee['total_dis_available'];
										   $total_dis_paid=$total_dis_paid+$backdues_fee['toal_dis_paid'];;
										   $total_fine=$total_fine+$current_fee['total_fine'];;
										   $total_fine_paid=$total_fine_paid+$backdues_fee['total_fine_paid'];	
											}}
											?>
         <!-- <tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Back Dues</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
											  
												//echo $back_dues-$current_dues;  
											   ?></th>
          </tr>-->
          <!--<tr>
            <th colspan="4" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Grand Total (amount payable)</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php
											// echo $back_dues+$due_fee_value->total_stationary_value;
											  ?>
            </th>
          </tr>-->
          <tr>
         <td colspan="5"> <span style="font-size:10px"><b>Note:</b> In case of any doubt please come with old payment receipt.</span></td>
          </tr>
        </tbody>
          </tbody>
        
      </table>
      
    </div>
    <?php
                                               
												
											}
											//===========================END April Month demand==================
											//===========================End April Month demand==================
											//===========================End April Month demand==================
											?>
    <?php 
											
											 
											
											}//=========================
											
											
			}
		  
		  
		  
	  }
	  else {
	  ?>
    <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?> </div>
    <?php
          }

?>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script> 
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> 
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>
</html>