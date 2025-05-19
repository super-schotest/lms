<style>
.attachment-block
{
padding:10%;
background-color:#bfea8d;
height:70px;
width:90px;
}
</style>
<div class="box box-info" id="timetable">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-users"></i> <?php echo $subject_name." ".$month_name." Month Planner For ".$class_name." / ".$section_name ?></h3>
                         
                        </div>
                        <div class="box-body">
                            <div class="row print" >
                                <div class="col-md-12">
                                    <div class="col-md-offset-4 col-md-4">
                                     
                                    </div>
                                </div>
                            </div>
                            <?php
                            if (!empty($result_array)) {
                                ?>
                                 
                                <div class="table-responsive">
								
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
                                                  <td class="text text-center"   >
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
                                                  <td class="text text-center"   >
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
                                                  <td class="text text-center"   >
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
                                                  <td class="text text-center"   >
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
                                                  <td class="text text-center"   >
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
                                                  <td class="text text-center" style="padding:15px" >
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
                                                  <td class="text text-center"   >
                                                                                                                   
                                                  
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