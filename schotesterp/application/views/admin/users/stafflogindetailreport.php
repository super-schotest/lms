<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    /*REQUIRED*/
    .carousel-row {
        margin-bottom: 10px;
    }
    .slide-row {
        padding: 0;
        background-color: #ffffff;
        min-height: 150px;
        border: 1px solid #e7e7e7;
        overflow: hidden;
        height: auto;
        position: relative;
    }
    .slide-carousel {
        width: 20%;
        float: left;
        display: inline-block;
    }
    .slide-carousel .carousel-indicators {
        margin-bottom: 0;
        bottom: 0;
        background: rgba(0, 0, 0, .5);
    }
    .slide-carousel .carousel-indicators li {
        border-radius: 0;
        width: 20px;
        height: 6px;
    }
    .slide-carousel .carousel-indicators .active {
        margin: 1px;
    }
    .slide-content {
        position: absolute;
        top: 0;
        left: 20%;
        display: block;
        float: left;
        width: 80%;
        max-height: 76%;
        padding: 1.5% 2% 2% 2%;
        overflow-y: auto;
    }
    .slide-content h4 {
        margin-bottom: 3px;
        margin-top: 0;
    }
    .slide-footer {
        position: absolute;
        bottom: 0;
        left: 20%;
        width: 78%;
        height: 20%;
        margin: 1%;
    }
    /* Scrollbars */
    .slide-content::-webkit-scrollbar {
        width: 5px;
    }
    .slide-content::-webkit-scrollbar-thumb:vertical {
        margin: 5px;
        background-color: #999;
        -webkit-border-radius: 5px;
    }
    .slide-content::-webkit-scrollbar-button:start:decrement,
    .slide-content::-webkit-scrollbar-button:end:increment {
        height: 5px;
        display: block;
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">

    <section class="content-header">
        <h1>
            <i class="fa fa-line-chart"></i> <?php echo $this->lang->line('reports'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                </div>
            </div>

             <form role="form" name="smsform" action="<?php echo site_url('admin/users/stafflogindetailsend') ?>" method="post" class="">
            <div class="box box-info" style="padding:5px;">
                <div class="box-header ptbnull">
                  <?php echo $this->session->flashdata('msg'); ?>
                    <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('login_credential'); ?> <?php echo $this->lang->line('report'); ?></h3>
                     <button type="submit" name="send_sms_all" value="send_sms" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-sms"></i> <?php echo "Send Sms"; //$this->lang->line('sendsms'); ?></button>
                </div>
                <div class="box-body table-responsive">
                    <div class="download_label"><?php echo $this->lang->line('login_credential'); ?> <?php echo $this->lang->line('report'); ?></div>
                    <table class="table table-striped table-bordered table-hover example">
                        <thead>
                            <tr>
                              <th><input id="checkAll" type="button" value="Check All"></th>
                                           <th><?php echo $this->lang->line('staff_id'); ?></th>
                                            <th><?php echo $this->lang->line('name'); ?></th>
                                             <th><?php echo $this->lang->line('role'); ?></th>

                                            <th><?php echo $this->lang->line('department'); ?></th>
                                            <th><?php echo $this->lang->line('designation'); ?></th>
                                            <th> <?php echo $this->lang->line('username'); ?></th>
                                            <th><?php echo $this->lang->line('password'); ?></th>




                            </tr>
                        </thead>
                        <tbody>
                            <?php
							/*echo "<pre>";
							print_r($resultlist);*/
                            if (empty($resultlist)) {
                                ?>
                              <tr <?php
                                   echo "class='danger'";

                                    ?>>
                                    <td colspan="7"> Staff Does not Exist.... </td>
                                    </tr>

                                <?php
                            } else {

                                foreach ($resultlist  as $key => $student ) {
                                    $designation_id=0;
                                    $department_id=0;
                                    ?>
                                    <tr >
                                        <td><input class="first" id="<?php echo $student->id; ?>"  name="option1[]" type="checkbox" value="<?php echo $student->id; ?>"></td>
                                        <td><?php echo $student->employee_id; ?></td>

                                        <td>
                                           <?php echo $student->name . " " . $student->surname; ?>

                                        </td>
                                          <td><?php
                                            if (isset($student->role_id)) {
                                                echo $roles[$student->role_id];
                                            }
                                            ?></td>

                                        <td><?php
                                            if ($student->department !== '' && $student->department !== 'select') {
    $department_id = $student->department;
    if (isset($department[$department_id])) {
        echo $department[$department_id];
    } else {
        echo '-';
    }
} else {
    echo '-';
}
                                            ?></td>
                                        <td><?php
                                            if ($student->designation!=='') {
                                                $designation_id=$student->designation;
                                                echo $staff_designation[$designation_id];
                                            }
                                            ?></td>

                                        <td><?php
                                         if (isset( $student->email)) {
                                          echo $student->email;
                                          }
                                            ?></td>

                                        <td><?php
                                    if (isset( $student->app_password)) {
                                        echo $student->app_password;
                                    }
                                    ?></td>


                                    </tr>
        <?php


}}
?>
                        </tbody>
                    </table>
                    </form>
                </div>
            </div>
        </div>
</div>
</section>
</div>


<script type="text/javascript">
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
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        getSectionByClass(class_id, section_id);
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
