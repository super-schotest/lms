
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> Download  Result <small><?php echo $this->lang->line('student_fee1'); ?></small> </h1>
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
                            <!-- <a href="<?php echo base_url(); ?>admin/mark/create" class="btn btn-primary btn-sm"  data-toggle="tooltip" title="<?php echo $this->lang->line('add'); ?>" >
                                <i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?>
                            </a> -->
                        </div>
                       <p>
                        <p><a href="<?php echo base_url(); ?>class11result/Class 11 English.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                            <i class="fa fa-download"></i> Download Class 11 English result
                        </a><p>
                          <p><a href="<?php echo base_url(); ?>class11result/Class 11 Hindi.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                              <i class="fa fa-download"></i> Download Class 11 Hindi result
                          </a><p>

                            <p><a href="<?php echo base_url(); ?>class11result/Class 11 Maths.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                <i class="fa fa-download"></i> Download Class 11 Math result
                            </a><p>
                              <p><a href="<?php echo base_url(); ?>class11result/Class 11 Physics.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                  <i class="fa fa-download"></i> Download Class 11 Physics result
                              </a><p>
                                <p><a href="<?php echo base_url(); ?>class11result/Class 11 Chemistry.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                    <i class="fa fa-download"></i> Download Class 11 Chemistry result
                                </a><p>
                                  <p><a href="<?php echo base_url(); ?>class11result/Class 11 Biology.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                      <i class="fa fa-download"></i> Download Class 11 Biology result
                                  </a><p>
                                    <p><a href="<?php echo base_url(); ?>class11result/Class 11 Computer.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                        <i class="fa fa-download"></i> Download Class 11 Computer result
                                    </a><p>
                                      <p><a href="<?php echo base_url(); ?>class11result/Class 11 Business studies.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                          <i class="fa fa-download"></i> Download Class 11 Business Studies result
                                      </a><p>
                                        <p><a href="<?php echo base_url(); ?>class11result/Class 11 Accounts.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                            <i class="fa fa-download"></i> Download Class 11 Accounts result
                                        </a><p>
                                          <p><a href="<?php echo base_url(); ?>class11result/Class 11 physical education.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                              <i class="fa fa-download"></i> Download Class 11 Physical Education result
                                          </a><p>
                                            <p><a href="<?php echo base_url(); ?>class11result/Class 11 Economics.xlsx" download class="btn btn-primary btn-sm"  data-toggle="tooltip" title="Download" >
                                                <i class="fa fa-download"></i> Download Class 11 Economics result
                                            </a><p>
                    </div>

                </div>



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
<?php $print_url = base_url().'admin/mark/print_marklist'?>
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
						Popup(response)
						/*var win = window.open("", "Title", "toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=1200,height=700,top="+(screen.height-400)+",left="+(screen.width-840));
win.document.body.innerHTML = response;*/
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
    $(document).on('change', '#section_id', function (e) {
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
