<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
/*echo '<pre>';
print_r($stuarray);
echo '</pre>';
*/
 ?>
<!DOCTYPE html>
<html>
<head>
<style>
table, th, td {
   border: 0px solid #00b0ff30;
   font-size:8px;
   
}
</style>

</head>
<body>
<?php foreach ($stuarray as $key => $stuList) {
		 
		  ?>
<table   class="table" style="background-color:#FFF; color:#000; float:left; margin-right:10px; margin-bottom:33px;width:23% ; height:230px;box-shadow: 0 4px 8px 0 rgba(33, 150, 243, 0.41);" cellspacing="0" cellpadding="0">
  <tbody>
  <tr>

   <!-- <td width="16%" style="padding-left:22px">
    <?php
                  if ($settinglist[0]['image'] != "") {                                    ?>
                     <img src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>" height="60" width="60">
                     <?php
                     }
                     ?>
   </td>-->
    <td width="100%" colspan="2" align="center" style="background-color: #222222ed" >
    <table style="border: 0px solid #00b0ff30;">
    <tr height="10" style="border: 0px solid #00b0ff30;"><td align="center" style="border: 0px solid #00b0ff30;color: #FFF;" ><h3 style="height: 0px;margin-top: 0px;"><?php echo strtoupper($settinglist[0]['name'])?></h3></td></tr>
    <tr><td align="center" style="border: 0px solid #00b0ff30;color: #FFF;"><h7><?php echo $settinglist[0]['address']?></h7></td></tr>
     <tr><td align="center" style="border: 0px solid #00b0ff30;color: #FFF;"><h7>Ph.<?php echo $settinglist[0]['phone']?></h7></td></tr>
   </table>
   </td>

  </tr>
  <!--<tr> 
    <td width="100%" colspan="2" align="center" >
   <?php echo $settinglist[0]['session']?>
   </td>
  </tr>-->
  
   <tr>
    <td width="100%" colspan="2"  align="center" >
 <img src="<?php echo base_url(); ?>/<?php echo $stuList->image; ?>" height="60" width="55" style="padding-top:5px">
   </td>

  </tr>
  <tr>
    <td width="100%" colspan="2"  align="center" style="color: #d6573f;" >
 <h2><?=strtoupper($stuList->firstname .' '.$stuList->lastname)?></h2>
   </td>

  </tr>
  
   <tr>
    <td style="width:23%;padding-left:5px" >&nbsp;&nbsp;F.Name</td>
    <td style="width:77%;padding-left:5px" ><?=$stuList->father_name ?></td>
   </tr>
  <tr>
  
  <tr>
    <td style="padding-left:5px;" >&nbsp;&nbsp;Class</td>
    <td style="padding-left:5px;" ><?=$stuList->class.' ('.$stuList->section.')' ?> &nbsp;&nbsp;&nbsp;Adm.No :<?=$stuList->admission_no ?></td>
   </tr>
  <tr>
  
  <tr>
    <td style="vertical-align: top;padding-left:5px;" >&nbsp;&nbsp;Address</td>
   <td style="padding-left:5px;"> <?=$stuList->current_address ?></td>
   </tr>
   
    <tr>
    <td style="padding-left:5px;">&nbsp;&nbsp;Session</td>
   <td style="padding-left:5px;"><?=$settinglist[0]['session']?>  &nbsp;&nbsp;&nbsp: PH. <?php echo $stuList->father_phone ?> </td>
   </tr>
  
</tbody></table>
<?php }?>


</body>
</html> 
