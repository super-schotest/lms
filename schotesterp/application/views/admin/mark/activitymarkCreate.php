<div class="content-wrapper" style="min-height: 946px;">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?> <small><?php echo $this->lang->line('student_fee1'); ?></small>  </h1>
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
                    </div>
                    <form action="<?php echo site_url('admin/mark/activity_create') ?>"  method="post" accept-charset="utf-8" id="schedule-form">
                        <div class="box-body">
                            <?php if ($this->session->flashdata('msg')) { ?>
                                <?php echo $this->session->flashdata('msg') ?>
                            <?php } ?>
                            <div class="row">
                                <input type="hidden" name="save_exam" value="search" >
                                <?php echo $this->customlib->getCSRF(); ?>
                                <!-- /.col -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label>
                                        <select  id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php
                                                if ($class_id == $class['id']) {
                                                    echo "selected =selected";
                                                }
                                                ?>><?php echo $class['class'] ?></option>

                                                <?php
                                                //$count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div><!-- /.col -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo "Grading List"; ?></label>
                                        <!-- <select autofocus="" id="exam_id" name="exam_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($examlist as $exam) {
                                                ?>
                                                <option value="<?php echo $exam['id'] ?>" <?php
                                                if ($exam_id == $exam['id']) {
                                                    echo "selected =selected";
                                                }
                                                ?>><?php echo $exam['activity_name'] ?></option>
                                                        <?php
                                                       // $count++;
                                                    }
                                                    ?>
                                        </select> -->
                                        <select  id="exam_id" name="exam_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>

                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php  echo "Exam Type"; ?></label>

                                        <select  id="exam_type" name="exam_type" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                              <option value="hly" <?php
                                              if ($exam_type == "hly") {
                                                  echo "selected =selected";
                                              }
                                              ?>>Half yearly</option>
                                                <option value="annual" <?php
                                                if ($exam_type == "annual") {
                                                    echo "selected =selected";
                                                }
                                                ?>>Annual</option>
                                        </select>

                                        <span class="text-danger"><?php echo form_error('exam_type'); ?></span>
                                    </div>
                                </div>

                                <!-- /.col -->
                            </div><!-- /.row -->
                        </div><!-- /.box-body -->
                    </form>
                </div>
                <?php
                if (isset($studentList)) {
                    ?>
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-users"></i> <?php echo $this->lang->line('fill_mark'); ?></h3>
                        </div>
                        <div class="box-body">
                            <?php
                            if (!empty($studentList)) {
                                ?>
                                <form role="form" id=""  class="addmarks-form"  method="post" action="<?php echo site_url('admin/mark/activity_create') ?>">
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                                    <input type="hidden" name="section_id" value="<?php echo $section_id; ?>">
                                    <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
                                    <input type="hidden" name="exam_type" value="<?php echo $exam_type; ?>">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <?php echo $this->lang->line('admission_no'); ?>
                                                    </th>
                                                    <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                    <th>
                                                        <?php echo $this->lang->line('student'); ?>
                                                    </th>

                                                    <th>
                                                        <?php echo "Grade"; ?>
                                                    </th>

                                                </tr>
                                            </thead>
                                            <tbody>


                                            <?php foreach ($studentList as $key => $student) {
												?>
                          <input type="hidden" name="student[]" value="<?php echo $student['student_id'] ?>">
                                                <tr>
                                                    <td>     <?php echo $student['admission_no'] ?></td>
                                                    <td>     <?php echo $student['roll_no'] ?></td>
                                                    <td>     <?php echo $student['firstname'] . " " . $student['lastname']; ?> </td>
                                                     <td>
                                                       <!-- <input type="text" name="student_number<?php echo $student['student_id']?>" class="form-control input-sm" id="student_number<?php echo $student['student_id']?>" value="<?php if($student['marks']==''){echo "0";}else{ echo $student['marks'];} ?>" placeholder="Enter Activity Marks"> -->

                                                       <select class="form-control input-sm" name="student_number<?php echo $student['student_id']?>" class="form-control input-sm" id="student_number<?php echo $student['student_id']?>">
                                                         <option value="" <?php if($student['marks']==""){echo "selected";} ?>>Select Grade</option>
                                                         <option value="A" <?php if($student['marks']=="A"){echo "selected";} ?>>A</option>
                                                         <option value="B" <?php if($student['marks']=="B"){echo "selected";} ?>>B</option>
                                                         <option value="C" <?php if($student['marks']=="C"){echo "selected";} ?>>C</option>
                                                         <option value="D" <?php if($student['marks']=="D"){echo "selected";} ?>>D</option>
                                                         <option value="E" <?php if($student['marks']=="E"){echo "selected";} ?>>E</option>
                                                         <option value="AB" <?php if($student['marks']=="AB"){echo "selected";} ?>>AB</option>
                                                         <option value="ML" <?php if($student['marks']=="ML"){echo "selected";} ?>>ML</option>
                                                       </select>

                                                     <input type="hidden" name="student_session<?php echo $student['student_id']?>" class="form-control input-sm" id="student_session<?php echo $student['student_id']?>" value="<?php if($student['student_session_id']==''){echo "0";}else{ echo $student['student_session_id'];} ?>" placeholder="Enter session_id Marks">
                       <input type="hidden" name="record_ide<?php echo $student['id']?>" class="form-control input-sm" id="record_ide<?php echo $student['id']?>" value="<?php echo $student['id']; ?>" placeholder="Enter id">
                                                       </td>


                                                </tr>
                                                <?php
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <button type="submit" class="btn btn-primary pull-right" name="" value="save"><?php echo $this->lang->line('save'); ?></button>
                                </form>
                                <?php
                            } else {
                                ?>

                                <div class="alert alert-info">
                                    <?php echo $this->lang->line('no_record_found'); ?>
                                </div>


                                <?php
                            }
                            ?>
                        </div><!---./end box-body--->
                    </div>
                </div>

            </div>   <!-- /.row -->
            <?php
        } else {

        }
        ?>

    </section><!-- /.content -->
</div>
<script type="text/javascript">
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
        $(document).on('change', '#feecategory_id', function (e) {
            $('#feetype_id').html("");
            var feecategory_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "feemaster/getByFeecategory",
                data: {'feecategory_id': feecategory_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.id + ">" + obj.type + "</option>";
                    });

                    $('#feetype_id').append(div_data);
                }
            });
        });
    });


    $(document).on('change', '#section_id', function (e) {
      get_exam_list()
    });

    $(document).on('change', '#exam_type', function (e) {
        $("form#schedule-form").submit();
    });

    function get_exam_list()
    {

      var class_id = $("#class_id").val();
        //alert(class_id);
      var base_url = '<?php echo base_url() ?>';
        var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
      $.ajax({
          type: "GET",
          url: base_url + "sections/getExamByClass",
          data: {'class_id': class_id},
          dataType: "json",
          success: function (data) {

              $.each(data, function (i, obj)
              {
                  div_data += "<option value=" + obj.id + ">" + obj.activity_name + "</option>";
              });

              $('#exam_id').html("");

              $('#exam_id').append(div_data);

          }
      });
    }
</script>
<script src="<?php echo base_url(); ?>backend/custom/jquery.validate.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>backend/custom/bootstrap-datepicker.js"></script>
<script>
    $('.sandbox-container').datepicker({
        autoclose: true,
        format: "dd-mm-yyyy"
    });
    $(function () {
        $('.addmarks-form').validate({

            submitHandler: function (form) {
                form.submit();
            }
        });

        $('input[id^="subject_"]').each(function () {
            $(this).rules('add', {
                required: true,
                messages: {
                    required: "Required"
                }
            });
        });
    });
    var class_id = $('#class_id').val();
    var section_id = '<?php echo set_value('section_id') ?>';
    var exam_id = '<?php echo set_value('exam_id') ?>';
    getSectionByClass(class_id, section_id);
    getExamByClass(class_id, exam_id);
    function getSectionByClass(class_id, section_id) {
        if (class_id != "" && section_id != "") {
            $('#section_id').html("");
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
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";

                    });

                    $('#section_id').append(div_data);
                }
            });
        }
    }

    function getExamByClass(class_id, exam_id) {
        if (class_id != "" && exam_id != "") {
            $('#exam_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getExamByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {

                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (exam_id == obj.id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.id + " " + sel + ">" + obj.activity_name + "</option>";

                    });
                    $('#exam_id').html("");
                    $('#exam_id').append(div_data);
                }
            });
        }
    }
</script>
