<style type="text/css">
    @media print
    {
        .no-print, .no-print *
        {
            display: none !important;
        }
    }
    .print, .print *
    {
        display: none;
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">  
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?> <small><?php echo $this->lang->line('student_fees1'); ?></small></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">       
            <div class="col-md-12">            
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo base_url(); ?>admin/timetable/yearly_create" class="btn btn-primary btn-sm"  data-toggle="tooltip" title="<?php echo $this->lang->line('add_timetable'); ?>" >
                                <i class="fa fa-plus"></i> <?php echo $this->lang->line('add'); ?>
                            </a>
                        </div>
                    </div>
                    <form action="<?php echo site_url('admin/timetable/early_planner') ?>"  method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-3">                                   
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('class'); ?></label>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected"; ?>><?php echo $class['class'] ?></option>
                                                <?php
                                                $count++;
                                            }
                                            ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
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
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('subject'); ?></label>
                                        <select  id="subject_id" name="subject_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('subject_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1"><?php echo "Month"; ?></label>
                                        <select  id="month" name="month" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                           
                                             <option value="4" <?php if (set_value('month') == 4) echo "selected=selected"; ?>> <?php echo "April"; ?></option>
                                              <option value="5" <?php if (set_value('month') == 5) echo "selected=selected"; ?>><?php echo "May"; ?></option>
                                               <option value="6" <?php if (set_value('month') == 6) echo "selected=selected"; ?>><?php echo "June"; ?></option>
                                                <option value="7" <?php if (set_value('month') == 7) echo "selected=selected"; ?>><?php echo "July"; ?></option>
                                                 <option value="8" <?php if (set_value('month') == 8) echo "selected=selected"; ?>><?php echo "August"; ?></option>
                                                  <option value="9" <?php if (set_value('month') == 9) echo "selected=selected"; ?>><?php echo "Semtember"; ?></option>
                                                   <option value="10" <?php if (set_value('month') == 10) echo "selected=selected"; ?>><?php echo "October"; ?></option>
                                                   <option value="11" <?php if (set_value('month') == 11) echo "selected=selected"; ?>><?php echo "November"; ?></option>
                                                   <option value="12" <?php if (set_value('month') == 12) echo "selected=selected"; ?>><?php echo "December"; ?></option>
                                                   <option value="1" <?php if (set_value('month') == 1) echo "selected=selected"; ?>><?php echo "January"; ?></option>
                                                   <option value="2" <?php if (set_value('month') == 2) echo "selected=selected"; ?>><?php echo "Febraury"; ?></option>
                                                    <option value="3" <?php if (set_value('month') == 3) echo "selected=selected"; ?>><?php echo "March"; ?></option>
                                                  
                                        </select>
                                        <span class="text-danger"><?php echo form_error('month'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                        </div>
                    </form>
                </div>
                <?php
                if (isset($result_array)) {
                    ?>
                  
                    <div class="box box-info" id="timetable">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-users"></i> <?php echo "Yearly Planner" ?></h3>
                           <?php  if (!empty($result_array)) {
                                ?> <span style="float:right"><a href="#"  class="btn btn-xs btn-info printSelected"><i class="fa fa-print"></i> <?php echo "Print Planner"; ?> </a></span>
                                <?php }?>
                        </div>
                        <div class="box-body">
                            <div class="row print" >
                                <div class="col-md-12">
                                    <div class="col-md-offset-4 col-md-4">
                                        <center><b><?php echo $this->lang->line('class'); ?>: </b> <span class="cls"></span></center> 
                                    </div>
                                </div>
                            </div>
                            <?php
                            if (!empty($result_array)) {
                                ?>
                                  <input type="hidden" id="prt_class_id" value="<?php echo set_value('class_id')?>" />
                     <input type="hidden" id="prt_section_id" value="<?php echo set_value('section_id')?>" />
                      <input type="hidden" id="prt_subject_id" value="<?php echo set_value('subject_id')?>" />
                       <input type="hidden" id="prt_month" value="<?php echo set_value('month')?>" />
                                <div class="table-responsive">
								<div class="download_label"><?php echo $this->lang->line('class_timetable'); ?> </div>
                                    <table class="table table-bordered example">
                                        <thead>
                                            <tr>
                                               
                                                <?php foreach ($getDaysnameList as $key => $value) {
                                                    ?>
                                                    <th class="text text-center">
                                                        <?php echo $value; ?>
                                                    </th>
                                                <?php }
                                                ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                            <?php 
											$temp_result_array=$result_array;
											
											 $r=7;
											    $year = date("Y");
												$start_date = "01-".$month."-".$year;
												$start_time = strtotime($start_date);
												$month_start_day=date('l', $start_time);
												//echo $month_start_day;	die();
												$status=0;
												$temp_status=0;
																						 
											 foreach ($temp_result_array as $key => $timetable) {
                                               
											   if($r==7)
											   {?>
												<tr>   
											   <?php }
											   
											    ?>
                                               <?php if($status==0){?>
                                                  <td class="text text-center" >
                                                   <?php if(date('l', strtotime($timetable['date']))=="Monday" ){?>                                                                
                                                  
                                                 <div class="attachment-block clearfix" >
                                                    <strong class="text-green"><?php echo  date("d-m-Y",strtotime($timetable['date']));  ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php   echo  $timetable['room_no']; ?></strong>
                                                    </div>
                                                    <?php $status=1; }?>
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                   
                                                 
                                                 
                                                  <?php if($status==0){?>
                                                  <td class="text text-center" >
                                                   <?php if(date('l', strtotime($timetable['date']))=="Tuesday" ){?>                                                                
                                                  
                                                 <div class="attachment-block clearfix" >
                                                    <strong class="text-green"><?php echo  date("d-m-Y",strtotime($timetable['date']));   ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php  echo  $timetable['room_no']; ?></strong>
                                                    </div>
                                                    <?php $status=1; }?>
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                   <?php if($status==0){?>
                                                  <td class="text text-center" >
                                                   <?php if(date('l', strtotime($timetable['date']))=="Wednesday" ){?>                                                                
                                                  
                                                 <div class="attachment-block clearfix" >
                                                    <strong class="text-green"><?php echo date("d-m-Y",strtotime($timetable['date']));   ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php  echo  $timetable['room_no']; ?></strong>
                                                    </div>
                                                    <?php $status=1; }?>
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                   <?php if($status==0){?>
                                                  <td class="text text-center" >
                                                   <?php if(date('l', strtotime($timetable['date']))=="Thursday" ){?>                                                                
                                                  
                                                 <div class="attachment-block clearfix" >
                                                    <strong class="text-green"><?php echo date("d-m-Y",strtotime($timetable['date']));   ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php echo  $timetable['room_no']; ?></strong>
                                                    </div>
                                                    <?php $status=1; }?>
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                   <?php if($status==0){?>
                                                  <td class="text text-center" >
                                                   <?php if(date('l', strtotime($timetable['date']))=="Friday" ){?>                                                                
                                                  
                                                 <div class="attachment-block clearfix" >
                                                    <strong class="text-green"><?php echo date("d-m-Y",strtotime($timetable['date']));   ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php   echo  $timetable['room_no']; ?></strong>
                                                    </div>
                                                    <?php $status=1; }?>
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                   <?php if($status==0){?>
                                                  <td class="text text-center" >
                                                   <?php if(date('l', strtotime($timetable['date']))=="Saturday" ){?>                                                                
                                                  
                                                 <div class="attachment-block clearfix" >
                                                    <strong class="text-green"><?php echo date("d-m-Y",strtotime($timetable['date']));   ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php   echo  $timetable['room_no']; ?></strong>
                                                    </div>
                                                    <?php $status=1; }?>
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                   <?php if($status==0){?>
                                                  <td class="text text-center" >
                                                   <?php if(date('l', strtotime($timetable['date']))=="Sunday" ){?>                                                                
                                                  
                                                 <div class="attachment-block clearfix" style="background-color:#F9F" >
                                                    <strong class="text-green"><?php echo date("d-m-Y",strtotime($timetable['date']));   ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php  $timetable['room_no']; ?></strong>
                                                    </div>
                                                    <?php $status=1; }?>
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                   
                                                   <?php if($temp_status==1){?>
                                                  <td class="text text-center" >
                                                                                                                   
                                                  
                                                 <div class="attachment-block clearfix" <?php if(date('l', strtotime($timetable['date']))=="Sunday" ){ echo 'style="background-color:#F9F"';}?>  >
                                                    <strong class="text-green"><?php echo date("d-m-Y",strtotime($timetable['date']));   ?></strong><br/>               <hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />                              
                                                    <strong class="text-green"><?php //echo $r;/*$this->lang->line('room_no');*/ ?> <?php  echo  $timetable['room_no']; ?></strong>
                                                    </div>
                                                   
                                                  </td>
                                                   <?php  $r--;  }?>
                                                   
                                                  
                                                   <?php
												if($r==0 )
											   {?>
												</tr>   
											   <?php $r=7;  }
											    
							               $temp_status=1 ; }
                                                
                                                    ?>
                                               
                                                <?php
                                          
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php
                            } else {
                                ?>
                                <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div> 
            </div>  
            <?php
        } else {
            
        }
        ?>
    </section>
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
        $(document).on('change', '#section_id', function (e) {
            $('#subject_id').html("");
            var section_id = $(this).val();
            var class_id = $('#class_id').val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/teacher/getSubjctByClassandSection",
                data: {'class_id': class_id, 'section_id': section_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.id + ">" + obj.name + " (" + obj.type + ")" + "</option>";
                    });

                    $('#subject_id').append(div_data);
                }
            });
        });
    });
</script>

<link rel="stylesheet" href="<?php echo base_url() ?>backend/plugins/timepicker/bootstrap-timepicker.min.css">
<script src="<?php echo base_url() ?>backend/plugins/timepicker/bootstrap-timepicker.min.js"></script>
<script>
    $(function () {

        $(".timepicker").timepicker({
			 showInputs: false,
            defaultTime: false,
            explicitMode: false,
            minuteStep: 1
        });
    });
	
                   

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo set_value('section_id') ?>';
        var subject_id = '<?php echo set_value('subject_id') ?>';
        getSectionByClass(class_id, section_id);
        getSubjectByClassandSection(class_id, section_id, subject_id);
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

    function getSubjectByClassandSection(class_id, section_id, subject_id) {
        console.log("rrrr");
        if (class_id != "" && section_id != "" && subject_id != "") {
            $('#subject_id').html("");
            var class_id = $('#class_id').val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "POST",
                url: base_url + "admin/teacher/getSubjctByClassandSection",
                data: {'class_id': class_id, 'section_id': section_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (subject_id == obj.id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.id + " " + sel + ">" + obj.name + " (" + obj.type + ")" + "</option>";
                    });

                    $('#subject_id').append(div_data);
                }
            });
        }
    }
</script>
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
	
	$("#checkAll").click(function () {
     $('input:checkbox').not(this).prop('checked', this.checked);
    });
	
    $(document).ready(function () {
		
		
        $(document).on('click', '.printSelected', function () {
				   
			var class_id=document.getElementById('prt_class_id').value	
			var section_id=document.getElementById('prt_section_id').value	
			var subject_id=document.getElementById('prt_subject_id').value	
			var month=document.getElementById('prt_month').value
			
			//alert(month)		   
			
            var array_to_print = [];
			item = {}
			item ["class_id"] = class_id;
			item ["section_id"] = section_id;
			item ["subject_id"] = subject_id;
			item ["month"] = month;
			array_to_print.push(item);
			
			$.ajax({
                    url: '<?php echo site_url("admin/timetable/early_planner_print") ?>',
                    type: 'post',
                    data: {'data': JSON.stringify(array_to_print)},
                    success: function (response) {
						//alert(response)
					<!--	var win = window.open("", "Title", "toolbar=no,location=no,directories=no,status=no,-->
					<!--	menubar=no,scrollbars=yes,resizable=yes,width=780,height=200,-->
						<!--top="+(screen.height-800)+",left="+(screen.width-840));-->
<!--win.document.body.innerHTML = response;
-->                       
                           Popup(response);
                    }
                });
			
               
           
        });
    });
	
	
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>
