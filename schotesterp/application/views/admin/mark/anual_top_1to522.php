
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
                        <div class="box-tools pull-right">
                            <a href="<?php echo base_url(); ?>admin/mark/create" class="btn btn-primary btn-sm"  data-toggle="tooltip" title="<?php echo $this->lang->line('add'); ?>" >
                                <i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?>
                            </a>
                        </div>
                    </div>
                    <form action="<?php echo site_url('admin/mark/annual_markList_top_1to5_22') ?>"  method="post" accept-charset="utf-8" id="schedule-form">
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
                                </div><!-- /.col -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Top or bottom</label>
                                        <select  id="top_bottom_id" name="top_bottom_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <option value="top" <?php if ($top_bottom_id == "top") {  echo "selected =selected"; }?>>Top Student</option>
                                            <option value="bottom" <?php if ($top_bottom_id == "bottom") {  echo "selected =selected"; }?>>Bottom Student</option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('top_bottom_id'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <?php
                  if (!empty($top_bottom_result)) {
                    ?>
                    <form role="form" id="" class="" method="post" action="<?php echo site_url('admin/mark/multiple_annual_euro_main_22') ?>" target="_blank">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">
                                  <i class="fa fa-list"></i> <?php echo $exam_name." Exam For "; echo $class_name." ".$section_name?> Total student : <?php echo $total_std; ?></h3>
                                <!-- <button type="submit" name="send_sms_all" value="send_sms" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-print"></i> <?php echo "Print"; //$this->lang->line('sendsms'); ?></button> -->
                        </div>
                        <div class="box-body">
                            <?php
                           
                            if (!empty($top_bottom_result)) {
                                ?>


                                    <?php echo $this->customlib->getCSRF(); ?>

                                    <div class="table-responsive">
									                  <div class="download_label"><?php echo $exam_name." Exam For "; echo $class_name." ".$section_name?></div>
                                        <table class="table table-striped table-bordered table-hover example2">
                                            <thead>
                                                <tr>
                                                  <!-- <th colspan="2"><input id="checkAll" type="button" value="Check All"></th> -->

                                                    <th>
                                                        <?php echo $this->lang->line('admission_no'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo $this->lang->line('student'); ?>
                                                    </th>
                                                    <th>
                                                        <?php echo $this->lang->line('father_name'); ?>
                                                    </th>
                                                    <th>
                                                        CLass
                                                    </th>
                                                    <th>
                                                        <?php echo "Mobile No"; ?>
                                                    </th>

                                                    <th><?php echo "Term 1" ?> (<?php echo $total_subject*100; ?>)</th>
                                                    <th><?php echo "Term 2" ?> (<?php echo $total_subject*100; ?>)</th>
                                                    <th><?php echo $this->lang->line('grand_total'); ?>(<?php echo $total_subject*200; ?>)</th>
                                                    <th><?php echo $this->lang->line('percent') . ' (%)'; ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            <?php
                                            $ito=0;

                                            foreach ($top_bottom_result as $key => $student) {
                                            // if ($ito == 15) {
                                            //     break;
                                            //   }    




                                                ?>
                                                <tr>


                                                    <td>
                                                        <?php echo $student['admission_no'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $student['firstname'] . " " . $student['lastname']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $student['father_name'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $student['class_section'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $student['mobileno'] ?>
                                                    </td>

                                                    <td>
                                                        <?php echo $student['term1'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $student['term2'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $student['marks_obtain'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $student['percent'] ?>
                                                    </td>

                                                          </tr>
                                                        <?php $ito++; } ?>



                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                                <?php
                            } else {
                                ?>
                                <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                                <?php
                            }
                            ?>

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
      <?php $print_url = base_url().'admin/mark/print_hly_marklist_euro'?>
      function print_result(sid)
      {
      	exam_id=document.getElementById('exam_id').value

      	//alert(exam_id)
      	           $.ajax({
                          url: '<?php echo $print_url ?>',
                          type: 'post',
                          data: {"stu_id" : sid,"exam_id" : exam_id,"exam_id" : exam_id},
                          success: function (response) {
      						//alert(response)
      						//Popup(response)
      						var win = window.open("", "Title", "toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=700,top="+(screen.height-400)+",left="+(screen.width-840));
      win.document.body.innerHTML = response;
                          }
                      });
      }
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
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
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
    $(document).on('change', '#top_bottom_id', function (e) {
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
