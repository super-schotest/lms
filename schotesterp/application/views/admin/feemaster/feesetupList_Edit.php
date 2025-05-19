
<style type="text/css">
    .liststyle1 {
        margin: 0;
        list-style: none;
        line-height: 28px;
    }
</style>

<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?></h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo "Add ".$this->lang->line('fees_type') . " : " . $this->setting_model->getCurrentSessionName(); ?></h3>
                    </div><!-- /.box-header -->
                    <form  action="<?php echo base_url() ?>admin/feemaster/fee_setup_edit/<?php echo $fsid?>"  id="feemasterform" name="feemasterform" method="post" accept-charset="utf-8">
                    
                  <input id="fsid" name="fsid" placeholder="" type="hidden" class="form-control"  value="<?php echo $fsid;?>" />
                        <div class="box-body">
                        
                            <?php if ($this->session->flashdata('msg')) { ?>
                                <?php echo $this->session->flashdata('msg') ?>
                            <?php } ?>

                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-12">
                                
                                <?php //echo "<pre>"; print_r($feesetupEditList);echo "</pre>";?>

                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_type'); ?></label>

                                        <select autofocus="" id="fee_type_id" name="fee_type_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($feetypeList as $feetype) {
                                                ?>
                                                <option value="<?php echo $feetype['id'] ?>"<?php
                                                if ($feesetupEditList[0]['fee_type'] == $feetype['id']) {
                                                    echo "selected =selected";
                                                }
                                                ?>><?php echo $feetype['type'] ?></option>

                                                <?php
                                               
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('fee_type_id'); ?></span>
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo "Fee Category";//$this->lang->line('fees_type'); ?></label>

                                        <select  id="fee_cat_id" name="fee_cat_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($feecategoryList as $feecat) {
                                                ?>
                                                <option value="<?php echo $feecat['id'] ?>"<?php
                                                if ($feesetupEditList[0]['fee_category'] == $feecat['id']) {
                                                    echo "selected =selected";
                                                }
                                                ?>><?php echo $feecat['category'] ?></option>

                                                <?php
                                             
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('fee_cat_id'); ?></span>
                                    </div>
                                  
                                    
                                    <div class="form-group" >
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('due_date'); ?></label>
                                        <input id="due_date" name="due_date" placeholder="" type="text" class="form-control"  value="<?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($feesetupEditList[0]['due_date'])); ?>" readonly="readonly"/>
                                        <span class="text-danger"><?php echo form_error('due_date'); ?></span>
                                    </div>
                                    
                                     <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo "Fine"; ?></label> (amount will be  charge per day after due date )
                                       <input id="fine" name="fine" placeholder="" type="text" class="form-control"  value="<?php echo $feesetupEditList[0]['fine']?>" />
                                        <span class="text-danger"><?php echo form_error('fine'); ?></span>
                                    </div>
                                    
                                    
                                                                           
                                                                           <input type="checkbox" id="is_transport" name="is_transport"    value="1" <?php if($feesetupEditList[0]['is_transport']==1){echo 'checked="checked"';}?>   /> Is transport fees  &nbsp;&nbsp;
                                                                           
                                                                            <input type="checkbox" id="is_backduse" name="is_backduse"  value="1"  <?php if($feesetupEditList[0]['is_backduse']==1){echo 'checked="checked"';}?>/> Is Back dues
                                       
                                   
                                    

                                </div>
                                <div class="col-md-6">

                                </div>
                            </div>

                        </div><!-- /.box-body -->

                        <div class="box-footer">

                            <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                        </div>
                    </form>
                </div>

            </div><!--/.col (right) -->
            <!-- left column -->

            <div class="col-md-8">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('fees_type') . " Master List : " . $this->setting_model->getCurrentSessionName(); ?></h3>

                    </div><!-- /.box-header -->

                    <div class="box-body">
                        <div class="download_label"><?php echo $this->lang->line('fees_type') . " : " . $this->setting_model->getCurrentSessionName(); ?></div>
                        <div class="table-responsive mailbox-messages">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('fees_type'); ?></th>
                                        <th><?php echo "Fee Category"; ?></th>
                                        <th><?php echo "Due Date"; ?></th>
                                         <th><?php echo "Fine"; ?></th>

                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
									//echo "<pre>"; print_r($feesetupList); echo "</pre>";
                                    foreach ($feesetupList as $feegroup) {
                                        ?>
                                        <tr>
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup['type']; ?></a>

                                            </td>
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup['category']; ?></a>


                                            </td>
                                            
                                            <td class="mailbox-name">
                                            <a href="#" data-toggle="popover" class="detail_popover"><?php
											echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($feegroup['due_date'])); ?></a>
                                                 


                                            </td>
                                            
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup['fine']; ?></a>
                                            </td>

                                            <td class="mailbox-date pull-right">
                                                <a href="<?php echo base_url(); ?>admin/feemaster/fee_setup_edit/<?php echo $feegroup['id'] ?>" >
                                                   
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                               <!-- <a href="<?php echo base_url(); ?>admin/feemaster/deletegrp/<?php echo $feegroup->id ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('Are you sure you want to delete this item?');">
                                                    <i class="fa fa-remove"></i>-->
                                                </a>

                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>

                                </tbody>
                            </table><!-- /.table -->
                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->


                    </form>
                </div>

            </div><!--/.col (right) -->
            <!-- left column -->


        </div>
        <div class="row">
            <!-- left column -->

            <!-- right column -->
            <div class="col-md-12">

            </div><!--/.col (right) -->
        </div>   <!-- /.row -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
<script type="text/javascript">
function validate(){
    var remember = document.getElementById('is_transport');
    if (remember.checked){
        //alert("checked") ;
	    document.getElementById("amount_div").style.display = "none";
		document.getElementById("amount").value= 0;
    }else{
       //alert("You didn't check it! Let me check it for you.")
	    document.getElementById("amount").value= '';
		document.getElementById("amount_div").style.display = "block";
    }
}
</script>

<script type="text/javascript">
function validate_previous(){
	
    var remember = document.getElementById('is_previous_dues');
    if (remember.checked){
        //alert("checked") ;
	    document.getElementById("amount_div").style.display = "none";
		document.getElementById("amount").value= 0;
    }else{
       //alert("You didn't check it! Let me check it for you.")
	    document.getElementById("amount").value= '';
		document.getElementById("amount_div").style.display = "block";
    }
}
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
    });


</script>