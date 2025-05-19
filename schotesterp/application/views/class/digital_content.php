<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?>     </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">

                <div class="col-md-4">
                    <!-- Horizontal Form -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo "Add Content"; ?></h3>
                        </div><!-- /.box-header -->
                        <form id="form1" action="<?php echo base_url() ?>admin/timetable/digital_content"  method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php if ($this->session->flashdata('msg')) { ?>
                                    <?php echo $this->session->flashdata('msg') ?>
                                <?php } ?>
                                <?php
                                if (isset($error_message)) {
                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                }
                                ?>
                                <?php echo $this->customlib->getCSRF(); ?>
                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                    <select class="form-control" name="class_id" id="class_id" >
                                        <option value=''><?php echo $this->lang->line('select') ?></option>
                                        <?php
                                        foreach ($classlist as $class_key => $class_value) {
                                            ?>

                                            <option value="<?php echo $class_value['id'] ?>" <?php if (set_value('class_id') == $class_value['id']) echo "selected=selected"; ?>><?php echo $class_value['class'] ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>

                                    <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                </div>

                                <!-- <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>


                                    <select class="form-control" id="section_id" name="section_id" >
                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                    </select>

                                    <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                </div> -->


                                  <div class="form-group">
                                      <label for="exampleInputEmail1"><?php echo $this->lang->line('subject'); ?></label>
                                      <select  id="subject_id" name="subject_id" class="form-control" >
                                          <option value=""><?php echo $this->lang->line('select'); ?></option>
                                      </select>
                                      <span class="text-danger"><?php echo form_error('subject_id'); ?></span>
                                  </div>

                                  <div class="form-group">
                                      <label for="exampleInputEmail1"><?php echo "Chapter"; ?></label>
                                      <select  id="chapter_id" name="chapter_id" class="form-control" >
                                          <option value=""><?php echo $this->lang->line('select'); ?></option>
                                      </select>
                                      <span class="text-danger"><?php echo form_error('chapter_id'); ?></span>
                                  </div>

                                  <div class="form-group">
                                      <label for="exampleInputEmail1"><?php echo "Topic Name"; ?></label>
                                      <input type="text"  id="topic_name" name="topic_name" class="form-control" >

                                      <span class="text-danger"><?php echo form_error('topic_name'); ?></span>
                                  </div>

                                  <div class="form-group">
                                      <label for="exampleInputEmail1"><?php echo "Video Link"; ?></label>
                                      <input type="text"  id="video_link" name="video_link" class="form-control" >

                                      <span class="text-danger"><?php echo form_error('video_link'); ?></span>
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

                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo "Content List"; ?></h3>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo "Content List"; ?></div>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>

                                        <th><?php echo $this->lang->line('class'); ?>
                                        </th>
                                         <th><?php echo $this->lang->line('section'); ?>
                                        </th>
                                        <th><?php echo "Subject"; ?>
                                        </th>
                                        <th><?php echo "Chapter"; ?>
                                        </th>
                                        <th ><?php echo "Topic"; ?>
                                        </th>


                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;

                                    foreach ($content_list as $chapter) {
                                        ?>
                                        <tr>
                                            <td class="mailbox-name">
                                                <?php echo $chapter["class"]; ?>

                                            </td>


                                             <td>

                                                <?php echo $chapter["section"]; ?>

                                            </td>
                                            <td>
                                                <?php echo $chapter["name"]; ?>
                                            </td>
                                            <td>
                                                <?php echo $chapter["chapter_name"]; ?>
                                            </td>
                                            <td >
                                              <a href="<?php echo $chapter["youtube_link"]; ?>" target="_blank">  <?php echo $chapter["topic_name"]; ?></a>
                                            </td>


                                        </tr>
                                        <?php
                                        $i++;
                                    }
                                    ?>

                                </tbody>
                            </table>



                        </div>
                    </div>
                </div>
            </div>
            <!-- right column -->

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
    $(document).ready(function () {
        // $(document).on('change', '#class_id', function (e) {
        //     $('#section_id').html("");
        //     $('#subject_id').html("");
        //       $('#chapter_id').html("");
        //     var class_id = $(this).val();
        //     var base_url = '<?php echo base_url() ?>';
        //     var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
        //     $.ajax({
        //         type: "GET",
        //         url: base_url + "sections/getByClass",
        //         data: {'class_id': class_id},
        //         dataType: "json",
        //         success: function (data) {
        //             $.each(data, function (i, obj)
        //             {
        //                 div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
        //             });
        //
        //             $('#section_id').append(div_data);
        //         }
        //     });
        // });
        $(document).on('change', '#class_id', function (e) {
            $('#subject_id').html("");
              $('#chapter_id').html("");
            // var section_id = $(this).val();
            var class_id = $('#class_id').val();
            var base_url = '<?php echo base_url() ?>';
            var myarray = [];
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/teacher/getSubjctByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {

                        // alert(myarray);
                        // alert(obj.subject_id);
                        if(jQuery.inArray(obj.subject_id, myarray) !== -1) {
                      //  alert("Yes");
                        }
                        else {
                          div_data += "<option value=" + obj.subject_id + ">" + obj.name + " (" + obj.type + ")" + "</option>";
                            myarray.push(obj.subject_id);
                        }

                    });

                    $('#subject_id').append(div_data);
                }
            });
        });

        $(document).on('change', '#subject_id', function (e) {

            $('#chapter_id').html("");
            var section_id = 2;
            var class_id = $('#class_id').val();
            var subject_id = $('#subject_id').val();

            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/teacher/getChapterByClassandSection",
                data: {'class_id': class_id, 'section_id': section_id, 'subject_id': subject_id},
                dataType: "json",
                success: function (data) {
                //  alert(data);
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.id + ">" + obj.chapter_name  + "</option>";
                    });

                    $('#chapter_id').append(div_data);
                }
            });
        });
    });
</script>


<script>



    // $(document).ready(function () {
    //
    //     var class_id = '<?php echo $class_id; ?>';
    //     var section_id = '<?php echo $section_id; ?>';
    //     var subject_id = '<?php echo $subject_id; ?>';
    //     alert(section_id);
    //     getSectionByClass(class_id, section_id);
    //     getSubjectByClassandSection(class_id, section_id, subject_id);
    // });

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        // var section_id = '<?php echo set_value('section_id') ?>';
        var subject_id = '<?php echo set_value('subject_id') ?>';
        var chapter_id = '<?php echo set_value('chapter_id') ?>';
        // getSectionByClass(class_id, section_id);
        getSubjectByClassandSection(class_id, subject_id);
        getChapterByClassandSection(class_id, 2, subject_id, chapter_id );
    });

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

    function getSubjectByClassandSection(class_id, subject_id) {
        console.log("rrrr");
        if (class_id != ""  && subject_id != "") {
            $('#subject_id').html("");
            var class_id = $('#class_id').val();
            var base_url = '<?php echo base_url() ?>';
            var myarray = [];
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/teacher/getSubjctByClass",
                data: {'class_id': class_id},
                dataType: "json",

                  success: function (data) {
                      $.each(data, function (i, obj)
                      {
                          var sel = "";

                          if(jQuery.inArray(obj.subject_id, myarray) !== -1) {
                        //  alert("Yes");
                          }

                          else {
                            if (subject_id == obj.subject_id) {
                                sel = "selected";
                            }

                            div_data += "<option value=" + obj.subject_id + " " + sel + ">" + obj.name + " (" + obj.type + ")" + "</option>";
                              myarray.push(obj.subject_id);
                          }
                      });

                      $('#subject_id').append(div_data);
                  }
            });
        }
    }
    function getChapterByClassandSection(class_id, section_id, subject_id,chapter_id) {

        console.log("rrrr");
        if (class_id != "" && section_id != "" && subject_id != "" && chapter_id != "") {
            $('#chapter_id').html("");
            var class_id = $('#class_id').val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/teacher/getChapterByClassandSection",
                data: {'class_id': class_id, 'section_id': section_id, 'subject_id': subject_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (chapter_id == obj.id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.id + " " + sel + ">" + obj.chapter_name + "</option>";
                    });

                    $('#chapter_id').append(div_data);
                }
            });
        }
    }
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>
