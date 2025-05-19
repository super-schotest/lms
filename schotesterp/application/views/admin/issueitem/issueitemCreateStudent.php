<style type="text/css">
    #div_avail{
        display: none;
    }
</style>
<?php



 $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); 
 
 ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1><i class="fa fa-building-o"></i> <?php echo $this->lang->line('inventory'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('issue_item'); ?> <span style="color:#F00" >Pending payment (<?php if(!empty($pending_payment)){echo $currency_symbol .' ' .$pending_payment;}else{echo $currency_symbol ."0";}?>)</span></h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->

                    <form  action="<?php echo site_url('admin/issueitem/add_student_item/'.$id) ?>"  id="issueitem" name="employeeform" method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <div class="row">
                                <?php if ($this->session->flashdata('msg')) { ?>
                                    <?php echo $this->session->flashdata('msg') ?>
                                <?php } ?>
                                <?php
                                if (isset($error_message)) {
                                    echo "<div class='alert alert-danger'>" . $error_message . "</div>";
                                }
                                ?>      
                                
                                <!-- <div class="clearfix"></div> -->
                               


                                
                                <!-- <div class="clearfix"></div> -->
                               

                               
                              



                               

                                <div class="col-md-12">
                                    <div class="row">
                                    
                                    <div class="form-group col-md-3 col-sm-3">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('issue_date'); ?></label>
                                    <input id="issue_date" name="issue_date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('issue_date'); ?>" readonly />
                                    <span class="text-danger"><?php echo form_error('issue_date'); ?></span>
                                </div>


                                        <div class="form-group col-sm-3">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('item_category'); ?></label>

                                            <select  id="item_category_id" name="item_category_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php
                                                foreach ($itemcatlist as $item_category) {
                                                    ?>
                                                    <option value="<?php echo $item_category['id'] ?>"<?php
                                                    if (set_value('item_category_id') == $item_category['id']) {
                                                        echo "selected = selected";
                                                    }
                                                    ?>><?php echo $item_category['item_category'] ?></option>

                                                    <?php
                                                }
                                                ?>
                                            </select>
                                            <span class="text-danger"><?php echo form_error('item_category_id'); ?></span>
                                        </div>
                                        <div class="form-group col-sm-3">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('item'); ?></label>

                                            <select  id="item_id" name="item_id" class="form-control" >
                                                <option value=""><?php echo $this->lang->line('select'); ?></option>

                                            </select>
                                            <span class="text-danger"><?php echo form_error('item_id'); ?></span>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label for="exampleInputEmail1"><?php echo $this->lang->line('quantity'); ?></label>
                                            <input  class="form-control" name="quantity"/>
                                            <div id="div_avail">
                                                <span>Available Quantity : </span>
                                                <span id="item_available_quantity">0</span>
                                                <input type="hidden"  name="unit_price" id="unit_price" />
                                            </div>
                                        </div>
                                    </div>
                                </div> 



                            </div>       
                        </div><!-- /.box-body -->

                        <div class="box-footer">

                            <button type="submit" class="allot-fees btn btn-primary btn-sm pull-right" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><?php echo $this->lang->line('submit'); ?>
                            </button>
                        </div>
                    </form>
                </div>

            </div><!--/.col (right) -->
        </div>
         <!-- /.row -->
    </section><!-- /.content -->
    
    <section class="content" style="margin-top: -48px;">
        <div class="row">
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('issue_item').' List';?> <span style="color:#F00" >Pending payment ( <?php if(!empty($pending_payment)){echo $currency_symbol .' '.$pending_payment;}else{echo $currency_symbol ."0";}?>)</span> </h3> 
                        
                          <span class="pull-right"> <a href="#"  class="btn btn-xs btn-info printSelected"><i class="fa fa-print"></i> <?php echo $this->lang->line('print_selected'); ?> </a></span>
                        
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
						<div class="download_label"><?php echo $this->lang->line('issue_item'); ?></div>
                            <table class="table table-hover table-striped table-bordered example">
                                <thead>
                                    <tr>
                                         <th>#</th>
                                        <th><?php echo $this->lang->line('item'); ?></th>
                                        <th><?php echo $this->lang->line('item_category'); ?></th>
                                        <th><?php echo $this->lang->line('issue') . " date" ; ?></th>
                                        
                                        
                                        <th><?php echo $this->lang->line('quantity'); ?></th>
                                        <th><?php echo $currency_symbol ." Unit Price";?></th>
                                        <th><?php echo $currency_symbol ." Amount";?></th>
                                        <th><?php echo $this->lang->line('status'); ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (empty($itemissueList)) {
                                        ?>

                                        <?php
                                    } else {
                                        foreach ($itemissueList as $item) {
                                            ?>
                                            <tr>
                                             <td><input class="checkbox" type="checkbox" name="fee_checkbox" data-issue_item_id="<?php echo $item['id'] ?>" data-student_id="<?php echo $id ?>" ></td>
                                             
                                                <td class="mailbox-name">
                                                    <a href="#" data-toggle="popover" class="detail_popover"><?php echo $item['name'] ?></a>

                                                    <div class="fee_detail_popover" style="display: none">
                                                        <?php
                                                        if ($item['description'] == "") {
                                                            ?>
                                                            <p class="text text-danger"><?php echo $this->lang->line('no_description'); ?></p>
                                                            <?php
                                                        } else {
                                                            ?>
                                                            <p class="text text-info"><?php echo $item['note']; ?></p>
                                                            <?php
                                                        }
                                                        ?>
                                                    </div>
                                                </td>
                                                <td class="mailbox-name">
                                                    <?php echo $item['item_category']; ?>
                                                </td>


                                                <td class="mailbox-name">
                                                    <?php
                                                   
                                                    echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($item['issue_date'])) ;
                                                    ?>
                                                </td>
                                               
                                               
                                                <td class="mailbox-name"><?php echo $item['quantity']; ?></td>
                                                 <td class="mailbox-name"><?php echo $item['current_unit_price']; ?></td>
                                                  <td class="mailbox-name"><?php echo $item['amount']; ?></td>
                                                <td class="mailbox-name"><?php
                                                    if ($item['paid_status'] == "Un Paid") {
                                                        ?>


                                                        <span class="label label-danger item_remove" data-item="<?php echo $item['id'] ?>" data-category="<?php echo $item['item_category'] ?>" data-item_name="<?php echo $item['name'] ?>" data-quantity="<?php echo $item['quantity'] ?>" data-unit_price="<?php echo $item['current_unit_price'] ?>" data-amount="<?php echo $item['amount'] ?>" data-toggle="modal" data-target="#confirm-delete"><?php echo "Click to pay"; ?></span>

                                                        <?php
                                                    } else {
                                                        ?>

                                                        <span class="label label-success"><?php echo "Paid"; ?></span>

                                                        <?php
                                                    }
                                                    ?></td>

                                                <td class="mailbox-date pull-right">


                                                    <a href="<?php echo base_url(); ?>admin/issueitem/delete_student_item/<?php echo $item['id'] ?>/<?=$id?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('Are you sure you want to delete this item?');">
                                                        <i class="fa fa-remove"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>

                                </tbody>
                            </table><!-- /.table -->
                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->
                </div>
            </div><!--/.col (right) -->
        </div>

    </section>
    
</div><!-- /.content-wrapper -->


<script type="text/javascript">

    $(document).ready(function () {
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';


        $('.date').datepicker({
            format: date_format,
            autoclose: true
        });
    });
    var base_url = '<?php echo base_url() ?>';
    function populateItem(item_id_post, item_category_id_post) {
        if (item_category_id_post != "") {
            $('#item_id').html("");
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "admin/itemstock/getItemByCategory",
                data: {'item_category_id': item_category_id_post},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var select = "";
                        if (item_id_post == obj.id) {
                            var select = "selected=selected";
                        }
                        div_data += "<option value=" + obj.id + " " + select + ">" + obj.name + "</option>";
                    });
                    $('#item_id').append(div_data);
                }

            });
        }
    }


    $(document).on('change', '#item_category_id', function (e) {
        $('#item_id').html("");
        var item_category_id = $(this).val();
        populateItem(0, item_category_id);
    });
    $(document).on('change', '#item_id', function (e) {
        $('#div_avail').hide();
        var item_id = $(this).val();
        availableQuantity(item_id);
		

    });

    function availableQuantity(item_id) {
		
        if (item_id != "") {
			
            $('#item_available_quantity').html("");
            var div_data = '';
            $.ajax({
                type: "GET",
                url: base_url + "admin/item/getAvailQuantity",
                data: {'item_id': item_id},
                dataType: "json",
                success: function (data) {

                    $('#item_available_quantity').html(data.available);
					$('#unit_price').val(data.unit_price);
                    $('#div_avail').show();
					
                }

            });
        }
    }

    $("input[name=account_type]:radio").change(function () {
        var user = $('input[name=account_type]:checked').val();
        getIssueUser(user);



    });
    function getIssueUser(usertype) {
        $('#issue_to').html("");
        var div_data = "";
        $.ajax({
            type: "POST",
            url: base_url + "admin/issueitem/getUser",
            data: {'usertype': usertype},
            dataType: "json",
            success: function (data) {

                $.each(data.result, function (i, obj)
                {
                    if (data.usertype == "admin") {
                        name = obj.username;
                    } else {
                        name = obj.name;

                    }
                    div_data += "<option value=" + obj.id + ">" + name + "</option>";
                });
                $('#issue_to').append(div_data);
            }

        });
    }

    $("#issueitem").submit(function (e)
    {
        var data = $(this).serializeArray();
        var issue_to = $('#issue_to option:selected').text();
        data.push({name: 'issue_to_name', value: issue_to});

        var $this = $('.allot-fees');
        $this.button('loading');
        e.preventDefault();
        var postData = data;
        var formURL = $(this).attr("action");
        $.ajax(
                {
                    url: formURL,
                    type: "POST",
                    data: postData,
                    dataType: 'Json',
                    success: function (data, textStatus, jqXHR)
                    {
                        if (data.status == "fail") {
                            var message = "";
                            $.each(data.error, function (index, value) {

                                message += value;
                            });
                            errorMsg(message);
                        } else {
                            $('#item_available_quantity').html("");
                            $('#div_avail').css('display','none');
                            document.getElementById("issueitem").reset();
                            successMsg(data.message);
							 var base_url = '<?php echo base_url() ?>admin/issueitem/issueitemCreateStudent/'+data.id;
							$(location).attr('href', base_url)
                        }

                        $this.button('reset');
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        $this.button('reset');
                    }
                });

    });
</script>
<script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/savemode.js"></script>

<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title" id="myModalLabel"><?php echo "Confirm Pay"; ?></h4>
            </div>

            <div class="modal-body">
                <input type="hidden" id="item_issue_id" name="item_issue_id" value="">
               

                <ul class="list2">
                    <li><?php echo $this->lang->line('item'); ?><span id="modal_item"></span></li>
                    <li><?php echo $this->lang->line('item_category'); ?><span id="modal_item_cat"></span></li>
                    <li><?php echo $this->lang->line('quantity'); ?><span id="modal_item_quantity"></span></li>
                    <li><?php echo "Unit Price"; ?><span id="modal_item_unit_price"></span></li>
                    <li><?php echo "Amount"; ?><span id="modal_item_amount"></span></li>
                </ul>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo $this->lang->line('cancel'); ?></button>
                <a class="btn cfees btn-ok" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Please Wait.."><?php echo "Pay"; ?></a>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript"> 

    $(document).ready(function () {
        $('#confirm-delete').on('show.bs.modal', function (e) {
            $('#item_issue_id').val("");
            $('.debug-url').html('');
            $('#modal_item_quantity,#modal_item,#modal_item_cat,#modal_item_unit_price,#modal_item_amount').text("");
            var item_issue_id = $(e.relatedTarget).data('item');
            var item_category = $(e.relatedTarget).data('category');
            var quantity = $(e.relatedTarget).data('quantity');
            var item_name = $(e.relatedTarget).data('item_name');
			
			 var current_price = $(e.relatedTarget).data('unit_price');
            var amount = $(e.relatedTarget).data('amount');
			
            $('#item_issue_id').val(item_issue_id);
            $('#modal_item_cat').text(item_category);
            $('#modal_item').text(item_name);
            $('#modal_item_quantity').text(quantity);
			
			 $('#modal_item_unit_price').text('₹ '+current_price);
            $('#modal_item_amount').text('₹ '+amount);

        });
        $("#confirm-delete").modal({
            backdrop: false,
            show: false

        });
        var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy',]) ?>';


        $('.date').datepicker({
            format: date_format,
            autoclose: true
        });



    });



    var base_url = '<?php echo base_url() ?>';

   


    $(document).on('click', '.btn-ok', function () {
        var $this = $('.btn-ok');
        $this.button('loading');
        var item_issue_id = $('#item_issue_id').val();
        $.ajax(
                {
                    url: "<?php echo site_url('admin/issueitem/item_payment') ?>",
                    type: "POST",
                    data: {'item_issue_id': item_issue_id},
                    dataType: 'Json',
                    success: function (data, textStatus, jqXHR)
                    {
                        if (data.status == "fail") {

                            errorMsg(data.message);
                        } else {
                            successMsg(data.message);
                            //  $("span[data-item='" + item_issue_id + "']").removeClass("label-danger").addClass("label-success").text("Returned");

                            $("#confirm-delete").modal('hide');
                            location.reload();
                        }

                        $this.button('reset');
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    {
                        $this.button('reset');
                    }
                });

    });


</script>

<!-- ------------------------ Print selected code------------------->

<script type="text/javascript">
    $(document).ready(function () {
		
        $(document).on('click', '.printSelected', function () {
            var array_to_print = [];
			var student_idd=0;
            $.each($("input[name='fee_checkbox']:checked"), function () {
                var issue_item_id = $(this).data('issue_item_id');
                var student_id = $(this).data('student_id');
               student_idd =$(this).data('student_id');
                item = {}
                item ["issue_item_id"] = issue_item_id;
                item ["student_id"] = student_id;
               

                array_to_print.push(item);
				
            });
			
            if (array_to_print.length == 0) {
                alert("no record selected");
				
            } else {
				
                $.ajax({
                    url: '<?php echo site_url("studentfee/printItemGroupArray") ?>',
                    type: 'post',
                    data: {'data': JSON.stringify(array_to_print),'id': student_idd},
                    success: function (response) {						
					  //alert(response)
                        Popup(response);
                    }
                });
            }
        });
    });
	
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
</script>