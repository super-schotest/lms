<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>

<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">  
            <form id='feesforward' action="<?php echo site_url('admin/feesforward/generate_demand') ?>"  method="post" accept-charset="utf-8">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header with-border">

                            <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                            <div class="box-tools pull-right">
                            </div>
                        </div>

                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-12">                                   
                                    <?php if ($this->session->flashdata('msg')) { ?>
                                        <?php echo $this->session->flashdata('msg') ?>
                                    <?php } ?>
                                </div>
                                <div class="col-md-4">                                   
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                        <select  id="class_id" name="class_id" class="form-control"  >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>"<?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""   ><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                 <div class="col-sm-4">
                                            <div class="form-group">
                                                <label><?php echo "Month";//$this->lang->line('class'); ?></label><small class="req"> *</small>
                                                <select autofocus="" id="month1" name="month1" class="form-control" >
                                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                    <?php
                                                    foreach ($month_list as $month) {
                                                        ?>
                                                        <option value="<?php echo $month['id'] ?>" <?php if (set_value('month1') == $month['id']) echo "selected=selected" ?>><?php echo $month['month'] ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('month1'); ?></span>
                                            </div> 
                                        </div>
                                          
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" name="action" value ="search" class="btn btn-primary pull-right"><?php echo $this->lang->line('search'); ?></button>
                        </div>
                    </div>
                    <?php
					
                    if (isset($student_Array)) {
                        
						// echo "<pre>"; print_r($student_Array); echo "</pre>";	die();
						?>
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title titlefix"><?php echo "Demand For ".$month_name." Month"//$this->lang->line('previous_session_balance_fees'); ?></h3>
                                <a href="#" style="float:right" class="btn btn-xs btn-info printSelected" onclick="printa()"><i class="fa fa-print"></i> <?php echo "Print";//$this->lang->line('print_selected'); ?> </a>
                                  
                            </div>
                            <div class="box-body">
                                <?php
								
                                if (!empty($student_Array))
								 {
                                    ?>

                                    <div class="row">
                                        
                                        <div class="row col-xs-12">
                                        <?php 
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
                                            <div class="col-md-4 table-responsive">
                                            <?php // echo $due_fee_value->name
											
											if($due_fee_value->month!=1)
											{
											?>
                                               <table border="1" cellpadding="5px" cellspacing="5px" class="table table-striped example">
                                               <tr >
                                               <td colspan="5">Name: <?php echo $due_fee_value->name;;?> </td>
                                               </tr>
                                               <tr>
                                               <th>Fee Head</th>
                                               <th>Total</th>
                                               <th>Dis.</th>
                                               <th>Paid</th>
                                               <th>Balance</th>
                                               
                                               </tr>
                                              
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
                                               <td><?php echo $current_fee['type'] ?></td>
                                               <td><?php echo $current_fee['total_fees'] ?></td>
                                               <td><?php echo $current_fee['total_dis_available'] ?></td>
                                               <td><?php echo $current_fee['total_fees_paid'] ?></td>
                                               <td><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
                                               
                                               </tr>
                                               
                                               <?php }?>
                                               
                                               <tr>
                                               <th>Total</th>
                                               <th>&nbsp;&nbsp;--</th>
                                               <th>&nbsp;&nbsp;--</th>
                                               <th>&nbsp;&nbsp;--</th>
                                               <th><?php echo ($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid) ?></th>
                                               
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
                                               <th>Back Dues</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
											  
												echo $back_dues-$current_dues+$due_fee_value->total_stationary_value;   
											   ?>
											  </th>
                                               
                                               </tr>  
                                                </table>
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
                                               <table border="1" cellpadding="5px" cellspacing="5px" class="table table-striped example">
                                                <tr >
                                               <td colspan="5">Name: <?php echo $due_fee_value->name;;?> </td>
                                               </tr>
                                               <tr>
                                               <th>Fee Head</th>
                                               <th>Total</th>
                                               <th>Dis.</th>
                                               <th>Paid</th>
                                               <th>Balance</th>
                                               
                                               </tr>
                                              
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
                                               <td><?php echo $current_fee['type'] ?></td>
                                               <td><?php echo $current_fee['total_fees'] ?></td>
                                               <td><?php echo $current_fee['total_dis_available'] ?></td>
                                               <td><?php echo $current_fee['total_fees_paid'] ?></td>
                                               <td><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
                                               
                                               </tr>
                                               
                                               <?php }?>
                                                <tr>
                                               <td>Stationary payment</td>
                                               <td><?php echo $due_fee_value->total_purchase; ?></td>
                                               <td><?php echo $due_fee_value->total_item_dis; ?></td>
                                               <td><?php echo $due_fee_value->total_item_paid; ?></td>
                                               <td><?php echo $due_fee_value->total_stationary_value; ?></td>
                                               
                                               </tr>
                                               <tr>
                                               <th>Total</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th><?php echo ($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid)) ?></th>
                                               
                                               </tr>
                                               <?php 
											  $current_dues= ($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid));  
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
                                               <th>Back Dues</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
												echo $back_dues-$current_dues;   
											   ?>
											  </th>
                                               
                                               </tr>  
                                                </table>
                                               <?php
                                               
												
											}
											//===========================END April Month demand==================
											//===========================End April Month demand==================
											//===========================End April Month demand==================
											?>
                                              
                                               
                                          
                                             
                                             
                                            </div>
                                            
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
                                            <div class="col-md-4 table-responsive">
                                            <?php // echo $due_fee_value->name
											
											if($due_fee_value->month!=1)
											{
											?>
                                               <table border="1" cellpadding="5px" cellspacing="5px" class="table table-striped example">
                                                <tr >
                                               <td colspan="5">Name: <?php echo $due_fee_value->name;;?> </td>
                                               </tr>
                                               <tr>
                                               <th>Fee Head</th>
                                               <th>Total</th>
                                               <th>Dis.</th>
                                               <th>Paid</th>
                                               <th>Balance</th>
                                               
                                               </tr>
                                              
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
                                               <td><?php echo $current_fee['type'] ?></td>
                                               <td><?php echo $current_fee['total_fees'] ?></td>
                                               <td><?php echo $current_fee['total_dis_available'] ?></td>
                                               <td><?php echo $current_fee['total_fees_paid'] ?></td>
                                               <td><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
                                               
                                               </tr>
                                               
                                               <?php }?>
                                               
                                               <tr>
                                               <th>Total</th>
                                               <th>&nbsp;&nbsp;--</th>
                                               <th>&nbsp;&nbsp;--</th>
                                               <th>&nbsp;&nbsp;--</th>
                                               <th><?php echo ($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid) ?></th>
                                               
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
                                               <th>Back Dues</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
											 
												echo $back_dues-$current_dues+$due_fee_value->total_stationary_value;   
											   ?>
											  </th>
                                               
                                               </tr>  
                                                </table>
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
                                               <table border="1" cellpadding="5px" cellspacing="5px" class="table table-striped example">
                                                <tr >
                                               <td colspan="5">Name: <?php echo $due_fee_value->name;?> </td>
                                               </tr>
                                               <tr>
                                               <th>Fee Head</th>
                                               <th>Total</th>
                                               <th>Dis.</th>
                                               <th>Paid</th>
                                               <th>Balance</th>
                                               
                                               </tr>
                                              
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
                                               <td><?php echo $current_fee['type'] ?></td>
                                               <td><?php echo $current_fee['total_fees'] ?></td>
                                               <td><?php echo $current_fee['total_dis_available'] ?></td>
                                               <td><?php echo $current_fee['total_fees_paid'] ?></td>
                                               <td><?php echo ($current_fee['total_fees']+$current_fee['total_fine'])-($current_fee['total_dis_available']+$current_fee['total_fees_paid']+$current_fee['total_fine_paid']) ?></td>
                                               
                                               </tr>
                                               
                                               <?php }}?>
                                                  <tr>
                                               <td>Stationary payment</td>
                                               <td><?php echo $due_fee_value->total_purchase; ?></td>
                                               <td><?php echo $due_fee_value->total_item_dis; ?></td>
                                               <td><?php echo $due_fee_value->total_item_paid; ?></td>
                                               <td><?php echo $due_fee_value->total_stationary_value; ?></td>
                                               
                                               </tr>
                                               <tr>
                                               <th>Total</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th><?php echo ($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid)) ?></th>
                                               </tr>
                                               <?php 
											  $current_dues= ($due_fee_value->total_stationary_value) +(($current_total_fees+$current_total_fine)-($current_total_dis_available+$current_total_fees_paid+$current_total_fine_paid)) ;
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
                                               <th>Back Dues</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th>&nbsp;</th>
                                               <th><?php
											   $back_dues=($total_fees+$total_fine)-($total_dis_available+$total_fees_paid+$total_fine_paid);
											  
												echo $back_dues-$current_dues;   
											   ?>
											  </th>
                                               
                                               </tr>  
                                                </table>
                                               <?php
                                               
												
											}
											//===========================END April Month demand==================
											//===========================End April Month demand==================
											//===========================End April Month demand==================
											?>
                                             
                                            </div>
                                            
                                            <?php 
											
											 
											
											}//=========================
											
											} ?>

                                        </div>

                                        
                                    </div>
                                    

                                    <?php
                                } else {
                                    ?>
                                    <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>

                        </div>
                        <?php
                    }
                    ?>

                </div>
            </form>
        </div>
    </section>
</div>


<script type="text/javascript">


    $(document).ready(function () {

        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id', 0) ?>';
        var hostel_id = $('#hostel_id').val();
        var hostel_room_id = '<?php echo set_value('hostel_room_id', 0) ?>';

        getSectionByClass(class_id, section_id);
    });

    $(document).on('change', '#class_id', function (e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        getSectionByClass(class_id, 0);
    });





    function getSectionByClass(class_id, section_id) {

        if (class_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                beforeSend: function () {
                    $('#section_id').addClass('dropdownloading');
                },
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                },
                complete: function () {
                    $('#section_id').removeClass('dropdownloading');
                }
            });
        }
    }



</script>



<script type="text/javascript">
    $(document).ready(function () {
        $.extend($.fn.dataTable.defaults, {
            searching: true,
            ordering: true,
            paging: false,
            retrieve: true,
            destroy: true,
            info: false
        });
    });
    $(document).ready(function () {
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';


        $('.date').datepicker({
            format: date_format,
            autoclose: true
        });
    });

</script>

<script>
function printa()
{
	
	a=document.getElementById("class_id").value;
	b=document.getElementById("section_id").value;
	c=document.getElementById("month1").value;
	
	 var array_to_print = [];
	  item = {}
	  item ["class_ida"] = a;
	  item ["section_id_s"] = b;
	  item ["month_id_a"] = c;  
				
      array_to_print.push(item);
	 
	  $.ajax({
                    url: '<?php echo site_url("admin/feesforward/print_demand") ?>',
                    type: 'post',
                    data: {'data': JSON.stringify(array_to_print)},
                    success: function (response) {
						//alert(response)
                        Popup(response);
						/*var win = window.open("", "Title", "toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=780,height=200,top="+(screen.height-400)+",left="+(screen.width-840));
win.document.body.innerHTML = response;*/
						
						
                    }
                });
	
}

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

</script>
