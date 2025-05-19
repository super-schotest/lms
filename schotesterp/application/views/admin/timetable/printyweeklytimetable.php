
<?php 
//echo "<pre>";
//echo "asdasdasdas";
//print_r($record);
//print_r($section_id);
//echo "</pre>";
//die();

?>
<style>
.attachment-block
{
padding:10%;
background-color:#bfea8d;
height:100px;
width:120px;
}
</style>
<div class="box box-info" id="timetable">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-users"></i> <?php echo  " Weekly Planner For ".$class_name." / ".$section_name ?></h3>
                         
                        </div>
                        <div class="table-responsive">
								
                                    <table class="table table-bordered example">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <?php echo $this->lang->line('subject'); ?>
                                                </th>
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
                                            <?php foreach ($result_array as $key => $timetable) {
                                                ?>
                                                <tr>
                                                    <th><?php echo $key; ?></th>
                                                    <?php
                                                    foreach ($timetable as $key => $value) {
                                                        $status = $value->status;
                                                        if ($status == "Yes") {
                                                            ?>
                                                            <td class="text text-center">
                                                                <div class="attachment-block clearfix">
                                                                    <?php
                                                                    if ($value->start_time != "" && $value->end_time != "") {
                                                                        ?>
                                                                        <?php if($value->date != '0000-00-00')
																		{?>
                                                                        <strong class="text-green"><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value->date)); ?></strong><br />
                                                                        <?php 
																		}
																		else
																		{?>
                                                                        <strong class="text-green"><?php echo "" ?></strong>
																		<?php }
																		
																		?>
																			
																	
                                                                        
                                                                        <strong class="text-green"><?php echo substr($value->start_time,0,5); ?></strong>
                                                                        <b class="text text-center">-</b>
                                                                        <strong class="text-green"><?php echo $value->end_time; ?></strong><br/><hr style="margin-top: 5px;
    margin-bottom: 5px;
    border: 0;
    border-top: 2px solid #FF5722;" />
                                                                        
                                                                        <strong class="text-green"><?php echo "";/*$this->lang->line('room_no');*/ ?> <?php echo $value->room_no; ?></strong>
                                                                        <?php
                                                                    } else {
                                                                        ?>
                                                                        <b class="text text-center"><?php echo $this->lang->line('not'); ?> <br/><?php echo $this->lang->line('scheduled'); ?></b><br/>
                                                                        <strong class="text-green"></strong>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </td>
                                                            <?php
                                                        } else {
                                                            ?>
                                                            <td class="text text-center">
                                                                <div class="attachment-block clearfix">
                                                                    <strong class="text-red"><?php echo $value->start_time; ?></strong>
                                                                </div>
                                                            </td>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                    </div>