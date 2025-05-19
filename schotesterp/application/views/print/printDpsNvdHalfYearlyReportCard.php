<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat();


?>
<style type="text/css">

#footer {
    position: absolute;
    bottom: 5px;
    width: 100%;
}
.footer {

	position:fixed;
    left: 0;
    bottom: 1;
    width: 100%;

    color: #000;
    text-align: center;
}

    @media print {
		 html, body {
        height: 99%;
    }

        .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
            float: left;
        }
        .col-sm-12 {
            width: 100%;
        }
        .col-sm-11 {
            width: 91.66666667%;
        }
        .col-sm-10 {
            width: 83.33333333%;
        }
        .col-sm-9 {
            width: 75%;
        }
        .col-sm-8 {
            width: 66.66666667%;
        }
        .col-sm-7 {
            width: 58.33333333%;
        }
        .col-sm-6 {
            width: 50%;
        }
        .col-sm-5 {
            width: 41.66666667%;
        }
        .col-sm-4 {
            width: 33.33333333%;
        }
        .col-sm-3 {
            width: 25%;
        }
        .col-sm-2 {
            width: 16.66666667%;
        }
        .col-sm-1 {
            width: 8.33333333%;
        }
        .col-sm-pull-12 {
            right: 100%;
        }
        .col-sm-pull-11 {
            right: 91.66666667%;
        }
        .col-sm-pull-10 {
            right: 83.33333333%;
        }
        .col-sm-pull-9 {
            right: 75%;
        }
        .col-sm-pull-8 {
            right: 66.66666667%;
        }
        .col-sm-pull-7 {
            right: 58.33333333%;
        }
        .col-sm-pull-6 {
            right: 50%;
        }
        .col-sm-pull-5 {
            right: 41.66666667%;
        }
        .col-sm-pull-4 {
            right: 33.33333333%;
        }
        .col-sm-pull-3 {
            right: 25%;
        }
        .col-sm-pull-2 {
            right: 16.66666667%;
        }
        .col-sm-pull-1 {
            right: 8.33333333%;
        }
        .col-sm-pull-0 {
            right: auto;
        }
        .col-sm-push-12 {
            left: 100%;
        }
        .col-sm-push-11 {
            left: 91.66666667%;
        }
        .col-sm-push-10 {
            left: 83.33333333%;
        }
        .col-sm-push-9 {
            left: 75%;
        }
        .col-sm-push-8 {
            left: 66.66666667%;
        }
        .col-sm-push-7 {
            left: 58.33333333%;
        }
        .col-sm-push-6 {
            left: 50%;
        }
        .col-sm-push-5 {
            left: 41.66666667%;
        }
        .col-sm-push-4 {
            left: 33.33333333%;
        }
        .col-sm-push-3 {
            left: 25%;
        }
        .col-sm-push-2 {
            left: 16.66666667%;
        }
        .col-sm-push-1 {
            left: 8.33333333%;
        }
        .col-sm-push-0 {
            left: auto;
        }
        .col-sm-offset-12 {
            margin-left: 100%;
        }
        .col-sm-offset-11 {
            margin-left: 91.66666667%;
        }
        .col-sm-offset-10 {
            margin-left: 83.33333333%;
        }
        .col-sm-offset-9 {
            margin-left: 75%;
        }
        .col-sm-offset-8 {
            margin-left: 66.66666667%;
        }
        .col-sm-offset-7 {
            margin-left: 58.33333333%;
        }
        .col-sm-offset-6 {
            margin-left: 50%;
        }
        .col-sm-offset-5 {
            margin-left: 41.66666667%;
        }
        .col-sm-offset-4 {
            margin-left: 33.33333333%;
        }
        .col-sm-offset-3 {
            margin-left: 25%;
        }
        .col-sm-offset-2 {
            margin-left: 16.66666667%;
        }
        .col-sm-offset-1 {
            margin-left: 8.33333333%;
        }
        .col-sm-offset-0 {
            margin-left: 0%;
        }
        .visible-xs {
            display: none !important;
        }
        .hidden-xs {
            display: block !important;
        }
        table.hidden-xs {
            display: table;
        }
        tr.hidden-xs {
            display: table-row !important;
        }
        th.hidden-xs,
        td.hidden-xs {
            display: table-cell !important;
        }
        .hidden-xs.hidden-print {
            display: none !important;
        }
        .hidden-sm {
            display: none !important;
        }
        .visible-sm {
            display: block !important;
        }
        table.visible-sm {
            display: table;
        }
        tr.visible-sm {
            display: table-row !important;
        }
        th.visible-sm,
        td.visible-sm {
            display: table-cell !important;
        }
    }
</style>

<html lang="en">
    <head>
       <title>Progress Card of <?php   $student['firstname'].' '.$student['lastname'] .' Session '.$settinglist[0]['session']?></title>
<link rel="stylesheet" type="text/css" media="print" href="http://sms.w3developer.org/template/css/print.css" />
<link rel="stylesheet" type="text/css" media="" href="http://sms.w3developer.org/template/css/font.css" />
<link rel="stylesheet" type="text/css" media="" href="<?php echo base_url();  ?>marksheet.css" />
<link rel="stylesheet" type="text/css" media="" href="<?php echo base_url();  ?>font.css" />
    </head>
    <body>
    <?php
	//echo '<pre>';print_r( $examSchedule); echo '<pre>';die();
	?>
       <div class="mainCon">

       <table class="marksheet-header-table" style="border: 0px solid #000;">
  <tr>
    <td class="sPhoto" ><img width="100" height="90" src="<?php echo base_url(); ?>/Cbse-logo.png">
    </td>
    <td style="text-align:center">
      <p >  <h1><?php echo $settinglist[0]['name']?></h1></p>
     <p> <h2><?php echo $settinglist[0]['address']?></h2></p>
      <p><h2><strong>Report Card <?php  echo $settinglist[0]['session']?></h2></strong>
      <p> </p>
   </td>
    <td class="sPhoto" style="padding-left:1%" ><img width="100" height="90" src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>" alt="No Photo">
    </td>
  </tr>
</table>





  <h3 style="line-height:10px">Half Yearly Exan </h3>
</div>



<table class="marksheet-header-table">
  <tr>
    <td  style="width:15%" ><img  style="width:100px" height="90" src="<?php echo base_url(); ?><?php echo $student['image']; ?>" alt="No Photo"></td>
    <td style="width:50%">
    <p><strong>Admission No</strong>: <strong><?php echo $student['admission_no']?></strong></p>
    <p><strong>Name</strong>: <strong><?php echo $student['firstname'].' '.$student['lastname']?></strong></p>
      <p><strong>Father's Name</strong>: <?php echo $student['father_name']?></p>
      <p><strong>Mother's Name</strong>: <?php echo $student['mother_name']?></p>
      <p><strong>Date of birth</strong>:  <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat( $student['dob']));?></p>

      </td>
    <td style="padding-left:5px"><p><strong>Class</strong>: <?php echo $student['class']?></p>
      <p><strong>Section</strong>: <?php echo $student['section']?></p>
      <p><strong>Roll</strong>: <?php echo $student['roll_no']?></p>
      <p><strong>Session</strong>: <?php echo $settinglist[0]['session']?></p>
       <p><strong>Mobile no.</strong>: <?php echo $student['mobileno']?></p>
       </td>
  </tr>
</table>
<div class="exam-wraper" style=" min-width: 800px;">
<strong>PART-1 (Scholastic Area)</strong>
  <center>
  <table class="result-card" style="width:100%;line-height:18px">
  <tr class="merit">
      <th width="500px" colspan="3" >PT-1</th>
      <th  width="250px" colspan="4"  >Term 1</th>
       <th  width="250px" colspan="4"  >OVERALL RESULT	</th>

    </tr>
    <tr class="merit">
      <th width="500px" >Subject&nbsp;Name</th>
      <th  width="250px" >WRITTEN</th>
      <th width="250px">M.O</th>
      <th width="250px">WRITTEN </th>

      <th width="250px" >M.O</th>
       <th width="250px" >COPY CHECKING(5)</th>
        <th width="250px" >SUBJECT ENRICHMENT(5)</th>
       <th width="250px" >TOTAL (100)</th>

      <th width="250px"  >(%)</th>
      <th width="250px"   >GRADE</th>
      <th  width="250px"  >RESULT</th>
    </tr>
    <tr>
    </tr>
    <?php



		?>

     <tr>
      <td width="500px" ><?php echo "Exam name";?></td>
      <td>W.Mark</td>
      <td>MO</td>

       <td>WM 5</td>
      <td>WMO 4</td>
      <td>T1CC</td>
      <td>T1se</td>
      <td>ttl</td>
      <td>per</td>
      <td>A</td>
      <td>P</td>

    </tr>

    <tr>
     <td width="500px" ><?php echo "Exam name";?></td>
     <td>W.Mark</td>
     <td>MO</td>

      <td>WM 5</td>
     <td>WMO 4</td>
     <td>T1CC</td>
     <td>T1se</td>
     <td>ttl</td>
     <td>per</td>
     <td>A</td>
     <td>P</td>

   </tr>
   <tr>
    <td width="500px" ><?php echo "Exam name";?></td>
    <td>W.Mark</td>
    <td>MO</td>

     <td>WM 5</td>
    <td>WMO 4</td>
    <td>T1CC</td>
    <td>T1se</td>
    <td>ttl</td>
    <td>per</td>
    <td>A</td>
    <td>P</td>

  </tr>
  <tr>
   <td width="500px" ><?php echo "Exam name";?></td>
   <td>W.Mark</td>
   <td>MO</td>

    <td>WM 5</td>
   <td>WMO 4</td>
   <td>T1CC</td>
   <td>T1se</td>
   <td>ttl</td>
   <td>per</td>
   <td>A</td>
   <td>P</td>

 </tr>
 <tr>
  <td width="500px" ><?php echo "Exam name";?></td>
  <td>W.Mark</td>
  <td>MO</td>

   <td>WM 5</td>
  <td>WMO 4</td>
  <td>T1CC</td>
  <td>T1se</td>
  <td>ttl</td>
  <td>per</td>
  <td>A</td>
  <td>P</td>

</tr>
<tr>
 <td width="500px" ><?php echo "Exam name";?></td>
 <td>W.Mark</td>
 <td>MO</td>

  <td>WM 5</td>
 <td>WMO 4</td>
 <td>T1CC</td>
 <td>T1se</td>
 <td>ttl</td>
 <td>per</td>
 <td>A</td>
 <td>P</td>

</tr>
<tr>
 <td width="500px" ><?php echo "Exam name";?></td>
 <td>W.Mark</td>
 <td>MO</td>

  <td>WM 5</td>
 <td>WMO 4</td>
 <td>T1CC</td>
 <td>T1se</td>
 <td>ttl</td>
 <td>per</td>
 <td>A</td>
 <td>P</td>

</tr>
<tr>
 <td width="500px" ><?php echo "Exam name";?></td>
 <td>W.Mark</td>
 <td>MO</td>

  <td>WM 5</td>
 <td>WMO 4</td>
 <td>T1CC</td>
 <td>T1se</td>
 <td>ttl</td>
 <td>per</td>
 <td>A</td>
 <td>P</td>

</tr>
<tr>
 <td width="500px" ><?php echo "Exam name";?></td>
 <td>W.Mark</td>
 <td>MO</td>

  <td>WM 5</td>
 <td>WMO 4</td>
 <td>T1CC</td>
 <td>T1se</td>
 <td>ttl</td>
 <td>per</td>
 <td>A</td>
 <td>P</td>

</tr>





    <!--<tr class="merit">
      <td width="250px"></td>
      <td colspan=2>Result <?php echo $final_result?></td>
      <td colspan=2>G.Total <?php echo $grand_total?>/<?php echo $total_obtain?> </td>
      <td colspan=0>Percentage <?php echo number_format($percentage, 2, '.', '')?></td>
      <td colspan=0>Grade <?php echo $final_grade?></td>
  -->

  </table>
  <br>

 <table class="result-card"  style="width:100%">
    <tr >

  <tr >
    <td  rowspan="2" style="width:350px" ><p><strong>Attendance</strong></p>
    </td>
     <td style="width:350px"  ><strong>Total Working Days</strong>
    </td>
     <td style="width:345px"   ><strong>Total attendance</strong>
    </td>

  </tr>
  <tr>

     <td  ><?= $total_attendence?>
    </td>
     <td  ><?= $total_present ?>
    </td>

  </tr>

</table>
<br>
<strong style="float:left">PART-2 (Co-Scholastic Area)</strong>
<br>


  <table class="result-card"  style="width:100%;line-height:18px">

  <!--<tr >
    <td  colspan="2" style="width:350px" ><p><strong>Term 1 </strong></p> </td>
 </tr>-->
  <tr>
     <td style="width:525px"  ><strong>Activities</strong></td>
     <td style="width:525px"   ><strong>Grade</strong></td>
  </tr>
  <?php
  foreach ($exam_activity as $key => $value)
	 {


  ?>
  <tr>
     <td><?php echo $value['activity_name'];?> </td>
     <td><?php echo $value['marks'];?></td>
  </tr>
  <?php }?>



</table>




 <br>
<div class="mainCon">
 <h3 style="line-height:10px;margin-top:0%">Grading System</h3>
 </div>
<table class="result-card" style="width:45%;float:left;line-height:18px;" cellpadding="10"  >

  <tr >
    <td colspan="3" style="width:500px"   ><strong>Scholastic Area Part 1 <p style="margin-top:1px">(Grading on 8 Point)</p></strong></td>
  </tr>

  <tr >
    <td  ><strong>Grade</strong></td>
     <td ><strong>Marks Range</strong></td>

  </tr>
   <tr >
    <td  >A1</td>
    <td >91-100</td>

  </tr>
   <tr >
    <td  >A2</td>
    <td >81-90</td>

  </tr>

   <tr >
    <td  >B1</td>
    <td >71-80</td>

  </tr>

   <tr >
    <td  >B2</td>
    <td >61-70</td>

  </tr>

   <tr >
    <td  >C1</td>
    <td >51-60</td>

  </tr>

   <tr >
    <td  >C2</td>
    <td >41-50</td>

  </tr>

   <tr >
    <td  >D</td>
    <td >33-40</td>

  </tr>

  <tr >
    <td  > E (Need Improvement)</td>
   <td >32 & below</td>

  </tr>

</table>



 <table class="result-card"  cellpadding="10" style="width:50%;float:right;line-height:18px;"  >


  <tr >
    <td colspan="3" style="width:550px"  ><strong>Co-Scholastic Activity Part 2 <p style="margin-top:1px">(Grading on 3 Point Scale)</p></strong></td>
  </tr>

  <tr >
    <td  ><strong>Grade</strong></td>
     <td ><strong>Grade Point</strong></td>
     <td ><strong>Grade Achievements</strong></td>

  </tr>
   <tr >
    <td  >A</td>
    <td >3</td>
      <td >Outstanding</td>

  </tr>
   <tr >
    <td  >B</td>
    <td >2</td>
     <td >Very Good</td>

  </tr>

   <tr >
    <td  >C</td>
    <td >1</td>
     <td >Good</td>

  </tr>




</table>



<div class="">
  <table class="signature" style="position: absolute;
    bottom: 10px;" >
    <tr>
      <td><hr>
        Guardian Signature</td>
      <td><hr>
        Class Teacher Signature</td>
      <td><hr>
        Principal Signature</td>
    </tr>
  </table>
</div>


  <center>
</div>
    </body>
</html>
