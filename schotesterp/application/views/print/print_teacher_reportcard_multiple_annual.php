<?php
 // echo "<pre>";
 // print_r($report_card_data);
 // echo "</pre>";die();

?>
<html>
<head>
  <link href="<?php echo base_url(); ?>chart/morris.css" rel="stylesheet" />
  <script src="<?php echo base_url(); ?>chart/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>chart/Chart.min.js"></script>
</head>
<body>

<title><?php echo "Annual Teacher Performance Card"; ?> Session <?php echo $settinglist[0]['session']; ?></title>


<link rel="stylesheet" type="text/css" media="" href="<?php echo base_url(); ?>backend/marksheet/font.css">
<link rel="stylesheet" type="text/css" media="" href="<?php echo base_url(); ?>backend/marksheet/marksheet.css">

<style>
.marksheet-header-table td p {
line-height: 32px;
margin: 0;
}
.result-card td {
    border-style: solid;
    border-width: 1px;
    overflow: hidden;
    border-left: 1px;
    border-color: black;
    padding: 8px;
    width: 93px;
}
.signature {
    float: left;
    display: block;
    font-family: sans-serif;
    margin-bottom: -1080px;
}
.result-card th {
    border-style: solid;
    border-width: 1px;
    overflow: hidden;
    border-color: black;
    border-left: 1px solid;
}
.marksheet-header-table p strong {
    width: 204px;
    display: inline-block;
}
.college-progress-card .result-card table, th {
    font-size: 15px;
}
.college-progress-card .result-card table, td {
    font-size: 13px;
}

</style>

<?php $height=0;  foreach ($report_card_data as $key => $print_value) {



  ?>

 <div style="border: 2px solid #000; padding: 10; <?php if($height==0){echo 'height:1455px';}else{echo 'height:1464px';} ?> ;" >
       <div class="mainCon">
       <table class="marksheet-header-table" style="border: 0px solid #000;">
  <tbody><tr>
    <td class="sPhoto"><img width="100" height="90" src="<?php echo base_url(); ?>uploads/logo2.png"></td>
    <td style="text-align:center">
      <p>  </p><h1><?php echo strtoupper($settinglist[0]['name']); ?></h1><p></p>
     <p> <h2><?php echo $settinglist[0]['address']; ?></h2></p>
     <p><h4 style="margin-top: 5px;">Website:www.vbpscald.org | Email: <?php echo $settinglist[0]['email']; ?></h4></p>
     <p><h4 style=" margin-top: -10px;">Phone:<?php echo $settinglist[0]['phone']; ?> | Affilation No: <?php echo $settinglist[0]['dise_code']; ?></h4></p>


   </td>
    <td class="sPhoto" style="padding-left:1%"><img width="100" height="90" src="<?php echo base_url(); ?>backend/vbpsc_logo.png" alt="No Photo">
    </td>
  </tr>
</tbody></table>
<div class="mainCon" style="width:100%;">
 <h3 style="line-height:10px;margin-top:0%;">Annual Teacher Performance Card <?php echo $settinglist[0]['session']; ?></h3>
 </div>





  <!-- <h3 style="line-height:10px">Student Profile </h3> -->
</div>
<?php //echo "<pre>";print_r( $print_value['result']['exam_array']);echo "</pre>"; ?>
<table class="marksheet-header-table">
  <tbody><tr>
    <td style="width:14%"><img style="width:130px;height:150px;" src="<?php echo $print_value['teacher_image']; ?>"></td>
    <td style="width:47%">
    <p><strong></p>


      </td>
    <td style="padding-left:5px">
      <p><strong>Teacher Id</strong> <b>:</b> &nbsp;<strong><?php echo $print_value['teacher_detail']['employee_id']; ?></strong></p>
      <p ><strong>Name</strong> <b>:</b> &nbsp;<strong style="width: 200px;" ><?php echo $print_value['teacher_detail']['name']." ".$print_value['teacher_detail']['surname']; ?>  </strong></p>
        <p> <strong> Designation</strong> <b>:</b> &nbsp;Teacher </p>
      <p><strong>Session</strong> <b>:</b>  &nbsp;<?php echo $settinglist[0]['session']; ?></p>
      <p><strong>Mobile no.</strong> <b>:</b> &nbsp;<?php echo $print_value['teacher_detail']['contact_no']; ?></p>


       </td>
  </tr>
</tbody></table>
<div class="exam-wraper" style=" min-width: 1000px;">
<!-- <strong>PART-1 (Scholastic Area)</strong> -->

<div style=" min-width: 1000px;height: 700px;">
  <table class="result-card" style="width:98.2%;line-height:20px;margin-left:0px;">
  <tbody>
    <tr class="merit">
      <th width="270" colspan="2" style="text-align: left;padding-left: 10px;" >Scholastic Area</th>
      <th width="730" colspan="7">Term 2</th>
       <!-- <th width="250px" colspan="4">OVERALL RESULT	</th> -->

    </tr>
    <tr class="merit">
      <th width="200" style="text-align: left;padding-left: 10px;">Class</th>
      <th width="270" style="text-align: left;padding-left: 10px;">Subject&nbsp;Name</th>
      <th width="80">81-100</th>
      <th width="80">61-80</th>
      <th width="80">41-60</th>
      <th width="80">40-33</th>
      <th width="80">Fail</th>
      <th width="80">Pass</th>
      <th width="80">Total</th>


    </tr>
    <!-- <tr>
    </tr> -->
    <?php $obtain=0;$mm=0;  foreach ($print_value['table_data'] as $key => $m_value) { ?>


     <tr>
      <td style="text-align: left;padding-left: 10px;"><?php echo $m_value['class']?></td>
      <td style="text-align: left;padding-left: 10px;"><?php echo $m_value['subject']?></td>
      <td><?php echo $m_value['eighty']?></td>
      <td><?php echo $m_value['sixty']?></td>
      <td><?php echo $m_value['fourty']?></td>
      <td ><?php echo $m_value['thirty_3']?></td>
        <td><?php echo $m_value['fail']?></td>
        <td><?php echo $m_value['pass']?></td>
      <td><?php echo $m_value['fail']+$m_value['pass']?></td>


    </tr>
    <?php  $obtain=$obtain+ ($m_value['pass']); $mm=$mm+ ($m_value['fail']+$m_value['pass']); } ?>



    <!--<tr class="merit">
      <td width="250px"></td>
      <td colspan=2>Result Fail</td>
      <td colspan=2>G.Total 50/48 </td>
      <td colspan=0>Percentage 96.00</td>
      <td colspan=0>Grade A1</td>
  -->

  </tbody></table>
</br></br>
  <table class="result-card" style="width:98.2%">
     <tbody>
       <tr>
         <td style="width:250px" ><strong></strong></td>
         <td style="width:250px" ><strong>Total</strong></td>
         <td style="width:250px"><strong>Pass</strong></td>
         <td style="width:250px"><strong>Fail</strong></td>


   </tr>
   <tr>
     <td style="width:350px"><strong>No of student</strong></td>
     <td style="width:350px"><strong><?php echo $mm?></strong></td>
     <td style="width:350px"><strong><?php echo $obtain?></strong></td>
     <td style="width:350px"><strong><?php echo $mm - $obtain?></strong></td>



  </tr>
  <tr>
     <td style="width:350px"><strong>Percentage</strong></td>
     <td style="width:350px"><strong>100%</strong></td>
     <?php
     $pass_percen=0;
     $fail_per=0;
     if($mm!=0){
           $pass_percen=round(($obtain/$mm)*100);
           $fail_per=round((($mm - $obtain)/$mm)*100);
        }

          ?>

     <td style="width:350px"><strong><?php echo $pass_percen ?>%</strong></td>
     <td style="width:350px"><strong><?php echo $fail_per ?>%</strong></td>

 </tr>


  </tbody>
  </table>
</div>

</br></br></br></br></br></br></br></br></br></br>

                    <table  >
                       <tbody>
                         <tr>
                           <td style="width:1050px;text-align:left;"><strong>Place : </strong></td>
                        </tr>
                   </tbody>
                 </table>
<!-- <strong style="float:left">PART-2 (Co-Scholastic Area)</strong> -->

               <br><br><br><br>

              <div class="">
                <table class="signature">
                  <tbody><tr>
                    <td style="text-align:left;vertical-align: bottom;"> Date</td>
                    <td><img src="<?php echo base_url().'uploads/teacher_sign/principal.png'?>" style="height: 42px;width: 70;"><hr>Principal Signature</td>
                    <td><img src="<?php echo base_url().'uploads/teacher_sign/blank.jpg'?>" style="height: 42px;width: 70;"><hr>Managing Director</td>
                  </tr>
                </tbody>
              </table>
              </div>


          </div>
        </div>




          <?php $height++;} ?>

          <script>
          // setTimeout(function(){ window.print(); }, 2000);
          </script>

          </body></html>
