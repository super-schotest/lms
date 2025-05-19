
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?> <small><?php echo $this->lang->line('student_fee1'); ?></small> </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                        <!-- <div class="box-tools pull-right">
                            <a href="<?php echo base_url(); ?>admin/mark/create" class="btn btn-primary btn-sm"  data-toggle="tooltip" title="<?php echo $this->lang->line('add'); ?>" >
                                <i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?>
                            </a>
                        </div> -->
                    </div>
                    <form action="<?php echo site_url('admin/mark/teacher_report_card_annual') ?>"  method="post" accept-charset="utf-8" id="schedule-form">
                        <div class="box-body">
                            <div class="row">
                                <input type="hidden" name="save_exam" value="search" >
                                <?php echo $this->customlib->getCSRF(); ?>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label>
                                        <select  id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                              if (in_array($class['id'], $allow_class))
                                              {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php
                                                if ($class_id == $class['id']) {
                                                    echo "selected =selected";
                                                }
                                                ?>><?php echo $class['class'] ?></option>

                                                <?php
                                                $count++;
                                              }
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </form>
                </div>
                <?php
                 if(!empty($teacher_data))
                 {
                    ?>
                    <form role="form" id="" class="" method="post" action="<?php echo site_url('admin/mark/print_teacher_report_card_annual') ?>" target="_blank">

                      <input name="class_id" type="hidden" value="<?php echo  $class_id; ?>"
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">
                                <i class="fa fa-list"></i> Teacher Assessment Compile  <?php print_r($class_name) ; ?> Class </h3>
                                <button type="submit" name="send_sms_all" value="send_sms" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-print"></i> <?php echo "Print"; //$this->lang->line('sendsms'); ?></button>
                        </div>
                        <div class="box-body">

                                    <div class="table-responsive">
									                  <div class="download_label"> Teacher Assessment Compile <?php echo $class_name; ?> Class</div>
                                        <table class="table table-striped table-bordered table-hover example2">
                                            <thead>
                                                <tr>
                                                  <th><input id="checkAll" type="button" value="Check All"></th>
                                                    <th>
                                                        <?php echo "Employee Id"; ?>
                                                    </th>
                                                    <th>
                                                        <?php echo "Teacher Name"; ?>
                                                    </th>
                                                    <th>
                                                        <?php echo "Mobile No"; ?>
                                                    </th>
                                                    <th>
                                                        <?php echo "Total"; ?>
                                                    </th>
                                                    <th>
                                                        <?php echo "Pass"; ?>
                                                    </th>
                                                    <th>
                                                        <?php echo "Pass %"; ?>
                                                    </th>
                                                    <th>
                                                        <?php echo "Fail"; ?>
                                                    </th>
                                                    <th>
                                                        <?php echo "Fail %"; ?>
                                                    </th>
                                                    <th>
                                                         Class / Subject
                                                    </th>

                                                </tr>
                                            </thead>
                                            <tbody>

                                            <?php

                                            foreach ($teacher_data as $key => $teacher_value) {

                                                ?>
                                            <tr>
                                            <td><input class="first" id="<?php echo $teacher_value['teacher_id']; ?>"  name="option1[]" type="checkbox" value="<?php echo $teacher_value['teacher_id']; ?>"></td>
                                            <td> <?php echo $teacher_value['emp_id'] ?> </td>
                                            <td> <?php echo $teacher_value['name'] ?> </td>

                                            <td> <?php echo $teacher_value['phone'] ?> </td>
                                            <td> <?php echo $teacher_value['total_std'] ?> </td>
                                            <td> <?php echo $teacher_value['pass'] ?> </td>
                                            <td> <?php echo $teacher_value['pass_per'] ?> </td>
                                            <td> <?php echo $teacher_value['fail'] ?> </td>
                                            <td> <?php echo $teacher_value['fail_per'] ?> </td>



                                            <td><?php echo $teacher_value['class_subject'] ?></td>
                                            </tr>

                                          <?php } ?>



                                            </tbody>
                                        </table>
                                    </div>
                                </form>


                        <?php }
                        else {
                            ?>
                            <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                          <?php } ?>
                        </div><!---./end box-body--->
                    </div>
                </div>
                <!-- right column -->
            </div>   <!-- /.row -->
            <?php

        ?>
    </section><!-- /.content -->
</div>
<script type="text/javascript">

    $(document).on('change', '#class_id', function (e) {
        $("form#schedule-form").submit();
    });

    var $checkboxes = $('.first');
    var $selectAllCheckbox = $('#checkAll');

    $selectAllCheckbox.on('click', function() {

      var $this = $(this);
      var allChecked = true;

      if ($this.hasClass('checked-all')) {
        $this.removeClass('checked-all');
        allChecked = false;
      } else {
        $this.addClass('checked-all');
      }

      $checkboxes.prop('checked', allChecked);
    });

    // Maintain the state if the checkbox is
    // checked individually
    $('.first').on('change', function() {
        var isChecked = true;
        $.each($checkboxes, function(i, checkbox) {
            if(!$(checkbox).is(':checked')) {
               isChecked = false;
            }
        });

         isChecked ? $selectAllCheckbox.addClass('checked-all')
                    : $selectAllCheckbox.removeClass('checked-all');
    });

</script>
