<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); 

//echo '<pre>';print_r( $examSchedule); echo '<pre>';

?>

<style type="text/css">

    @media print {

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

       <title>Progress Card of <?php echo $student['firstname'].' '.$student['lastname'] .' Session '.$settinglist[0]['session']?></title>

<link rel="stylesheet" type="text/css" media="print" href="http://sms.w3developer.org/template/css/print.css" />

<link rel="stylesheet" type="text/css" media="" href="http://sms.w3developer.org/template/css/font.css" />

<link rel="stylesheet" type="text/css" media="" href="http://sms.w3developer.org/template/css/marksheet.css" />

    </head>

    <body> 

    <?php 

	//echo '<pre>';print_r( $examSchedule); echo '<pre>';die();

	?>      

       <div class="mainCon">

       <img style="height:70px; " src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>">

  <h1><?php echo $settinglist[0]['name']?></h1>

  <h2><?php echo $settinglist[0]['address']?></h2>

  <h3>Admit Card <?php echo $settinglist[0]['session']?></h3>

</div>

<table class="marksheet-header-table">

  <tr>

    <td class="sPhoto" ><img width="100" height="90" src="<?php echo base_url(); ?><?php echo $student['image']; ?>" alt="No Photo"></td>

    <td>
    <p><strong>Admission No.</strong>: <?php echo $student['admission_no']?></p>
    <p><strong>Name</strong>: <strong><?php echo $student['firstname'].' '.$student['lastname']?></strong></p>

      <p><strong>Father's Name</strong>: <?php echo $student['father_name']?></p>

      <p><strong>Mother's Name</strong>: <?php echo $student['mother_name']?></p>

     </td>

    <td><p><strong>Class</strong>: <?php echo $student['class']?></p>

      <p><strong>Section</strong>: <?php echo $student['section']?></p>

      <p><strong>Roll</strong>: <?php echo $student['roll_no']?></p>

      </td>

  </tr>

</table>

<div class="exam-wraper" style=" min-width: 800px;">

  

  <table class="result-card" style="width:100%">

    <tr class="merit">

      <th width="300px"  >Subject&nbsp;Name</th>

      <th  width="200px"  >Date</th>

      <th  width="110px"  >Start Time</th>

      <th width="110px"   >End Time</th>

      <th width="100px"  >Room</th>

      <th width="100px"  >Full Marks</th>

      <th width="100px"  >Passing Marks</th>

    </tr>

   
   

   
   <?php 
   
   foreach ($examSchedule as $value)

	 {?>
   
    <tr class="merit">

       <td ><?php echo $value['name'].'('.$value['type'].')'?></td>

      <td ><?php echo date("d-M-Y",strtotime($value['date_of_exam'])); ?></td>

      <td><?php echo $value['start_to']?></td>

      <td><?php echo $value['end_from']?></td>

      <td><?php echo $value['room_no']?></td>

      <td><?php  echo $value['full_marks']?></td>

      <td ><?php echo $value['passing_marks']?></td>

    </tr>
    <?php } ?>
    </table>

  

</div>

    </body>

</html>

