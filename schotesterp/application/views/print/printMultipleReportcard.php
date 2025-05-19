<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
//echo '<pre>';print_r( $gradeList); echo '<pre>';die();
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
       <!-- <title>Progress Card of <?php echo $student['firstname'].' '.$student['lastname'] .' Session '.$settinglist[0]['session']?></title> -->
<link rel="stylesheet" type="text/css" media="print" href="http://sms.w3developer.org/template/css/print.css" />
<link rel="stylesheet" type="text/css" media="" href="http://sms.w3developer.org/template/css/font.css" />
<link rel="stylesheet" type="text/css" media="" href="http://sms.w3developer.org/template/css/marksheet.css" />
    </head>
    <body>
    <?php
	//echo '<pre>';print_r( $examSchedule); echo '<pre>';die();
	?>
  <?php  foreach ($print as $key => $main_array) {

    // code...
  ?>
       <div class="mainCon">
       <img style="height:70px; " src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>">
  <h1><?php echo $settinglist[0]['name']?></h1>
  <h2><?php echo $settinglist[0]['address']?></h2>
  <h3><?php echo $exame_name." Exam "; ?> <?php echo $settinglist[0]['session']?></h3>
</div>
<table class="marksheet-header-table">
  <tr>
    <td class="sPhoto" ><img width="100" height="90" src="<?php echo base_url(); ?><?php echo $main_array->student_detail['image']; ?>" alt="No Photo"></td>
    <td><p><strong>Name</strong>: <strong><?php echo $main_array->student_detail['firstname'].' '.$main_array->student_detail['lastname']?></strong></p>
      <p><strong>Father's Name</strong>: <?php echo $main_array->student_detail['father_name']?></p>
      <p><strong>Mother's Name</strong>: <?php echo $main_array->student_detail['mother_name']?></p>
      <p><strong>Result Publish Date</strong>:  <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date("Y-m-d")));?></p></td>
     <td><p><strong>Class</strong>: <?php echo $main_array->student_detail['class']?></p>
      <p><strong>Section</strong>: <?php echo $main_array->student_detail['section']?></p>
      <p><strong>Roll</strong>: <?php echo $main_array->student_detail['roll_no']?></p>
      <p><strong>Session</strong>: <?php echo $settinglist[0]['session']?></p></td>
  </tr>
</table>
<div class="exam-wraper" style=" min-width: 800px;">
  <center>
  <table class="result-card" style="width:100%">
    <tr class="merit">
      <th width="500px" rowspan="2" >Subject&nbsp;Name</th>
      <th  width="250px" rowspan="2"  >Full Marks</th>
      <th width="250px" rowspan="2"  >Passing Marks</th>
      <th width="250px" rowspan="2"  >Obtain Marks</th>
      <th width="250px" rowspan="2" >Percentage (%)</th>
      <th width="250px" rowspan="2"  >Grade</th>
      <th  width="250px" rowspan="2" >Result</th>
    </tr>
    <tr>
    </tr>
    <?php
	$grand_total = 0;
	$total_obtain = 0;
	$percentage = 0;
	$final_result='Pass';
	$grade ='';
	$final_grade='';
	  foreach ($main_array->exam_result as $value)
	 {
		$single_percentage=0;
		$single_percentage=($value['get_marks']/$value['full_marks'])*100;
		$subject_result='';
		$grand_total = $grand_total+$value['full_marks'];
		$total_obtain = $total_obtain+$value['get_marks'];
		if($value['attendence']=="ABS" OR $value['medical_leave']=="ML")
		{
		$subject_result='Fail';
		$final_result='Fail';
		}
		if($value['attendence']=="pre" and $value['medical_leave']=="pre")
		{
			if($value['get_marks']>=$value['passing_marks'])
			{
				$subject_result='Pass';
			}
			else
			{
				$subject_result='Fail';
				$final_result='Fail';
			}
		}

		foreach ($gradeList as $value2)
	    {

			if(($single_percentage >= $value2['mark_from']) and   ($single_percentage <= $value2['mark_upto']))
			{
				$grade=$value2['name'];
			}
		}

		?>
    <tr>
      <td width="500px" ><?php echo $value['exam_name']?></td>
      <td><?php echo $value['full_marks']?></td>
      <td><?php echo $value['passing_marks']?></td>
      <td><?php if($value['attendence']=="ABS"){echo "ABS";}elseif ($value['medical_leave']=="ML") {
      echo "ML";
      }else{ echo $value['get_marks'];}?></td>
      <td><?php echo number_format($single_percentage, 2, '.', '') ?></td>
      <td><?php echo $grade;?></td>
      <td><?php echo $subject_result?></td>

    </tr>
	<?php }

	$percentage=($total_obtain/$grand_total)*100;
	foreach ($gradeList as $value3)
	    {

			if(($percentage >= $value3['mark_from']) and   ($percentage <= $value3['mark_upto']))
			{
				$final_grade=$value3['name'];
			}
		}
	?>


    <tr class="merit">
      <td width="250px"></td>
      <td colspan=2>Result <?php echo $final_result?></td>
      <td colspan=2>G.Total <?php echo $grand_total?>/<?php echo $total_obtain?> </td>
      <td colspan=0>Percentage <?php echo number_format($percentage, 2, '.', '')?></td>
      <td colspan=0>Grade <?php echo $final_grade?></td>
  </table>
  <table class="signature">
    <tr>
      <td><hr>
        Guardian Signature</td>
      <td><hr>
        Class Teacher Signature</td>
      <td><hr>
        Headmaster Signature</td>
    </tr>
  </table>
  <center>
</div>
<?php } ?>
<style>
.signature {
  margin-bottom: 100px;
/* bottom: 32px; */
}
</style>
    </body>
</html>
