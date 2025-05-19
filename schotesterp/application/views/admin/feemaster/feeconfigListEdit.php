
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
                    <?php //echo "<pre>"; print_r($feeconfigEditList); echo "</pre>";die(); ?>
                    <form i action="<?php echo base_url() ?>admin/feemaster/fee_config_edit/<?=$fc_id?>"  id="feemasterform" name="feemasterform" method="post" accept-charset="utf-8">
                    <input type="text" name="fc_id" id="fc_id" value="<?=$fc_id?>"/>
                    
                    
                    
                        <div class="box-body">
                            <?php if ($this->session->flashdata('msg')) { ?>
                                <?php echo $this->session->flashdata('msg') ?>
                            <?php } ?>

                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-12">

                                    <div class="form-group">
                                       <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label>

                                        <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php if ($feeconfigEditList[0]["class"] == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                                <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                    
                                    
                                    
                                    <div class="form-group">
                                         <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value="<?=$feeconfigEditList[0]["section"]?>"><?=$feeconfigEditList[0]["section_name"]?></option>
                                        </select>
                                       <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                    
                                     <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('fees_type'); ?></label>

                                        <select autofocus="" id="fee_type_id" name="fee_type_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($feetypeList as $feetype) {
                                                ?>
                                                <option value="<?php echo $feetype['id'] ?>"<?php
                                                if ($feeconfigEditList[0]["fee_type"] == $feetype['id']) {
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
                                        <label for="exampleInputEmail1"><?php echo "Amount"; ?></label> 
                                       <input id="amount" name="amount" placeholder="" type="text" class="form-control"  value="<?=$feeconfigEditList[0]["amount"]?>" />
                                        <span class="text-danger"><?php echo form_error('amount'); ?></span>
                                    </div>

                                    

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
                        <h3 class="box-title titlefix"><?php echo "Fee config Master List " . $this->setting_model->getCurrentSessionName();;//$this->lang->line('fees_type') . " Master List : " . $this->setting_model->getCurrentSessionName(); ?></h3>

                    </div><!-- /.box-header -->

                    <div class="box-body">
                        <div class="download_label"><?php echo $this->lang->line('fees_type') . " : " . $this->setting_model->getCurrentSessionName(); ?></div>
                        <div class="table-responsive mailbox-messages">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo "Class";//$this->lang->line('fees_type'); ?></th>
                                        <th><?php echo "Section"; ?></th>
                                        <th><?php echo "Fee Type"; ?></th>
                                         <th><?php echo "Amount"; ?></th>

                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
									//echo "<pre>"; print_r($feesetupList); echo "</pre>";
                                    foreach ($feeconfigList as $feegroup) {
                                        ?>
                                        <tr>
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup['class_name']; ?></a>

                                            </td>
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup['section_name']; ?></a>


                                            </td>
                                            
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup['type']; ?></a>

                                            </td>
                                            
                                            <td class="mailbox-name">
                                                <a href="#" data-toggle="popover" class="detail_popover"><?php echo $feegroup['amount']; ?></a>
                                            </td>

                                            <td class="mailbox-date pull-right">
                                                <a href="<?php echo base_url(); ?>admin/feemaster/fee_config_edit/<?php echo $feegroup['id'] ?>" > 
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


<script>

                     
                $(document).ready(function () {
                    $(document).on('change', '#class_id', function (e) {
                        $('#section_id').html("");
                        var class_id = $(this).val();
                        var base_url = '<?php echo base_url() ?>';
                        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                        $.ajax({
                            type: "GET",
                            url: base_url + "sections/getByClass",
                            data: {'class_id': class_id},
                            dataType: "json",
                            success: function (data) {
                                $.each(data, function (i, obj)
                                {
                                    div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                                });

                                $('#section_id').append(div_data);
                            }
                        });
                    });
                   
                });
		
		
</script>