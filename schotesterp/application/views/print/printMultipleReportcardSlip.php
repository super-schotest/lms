<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat();
//echo '<pre>';print_r( $gradeList); echo '<pre>';die();
?>


<!DOCTYPE html>
<html>
<head>
	<title><?php echo $exam_name." Exam For "; echo $class_name."/".$section_name?></title>
<!--| Required meta tags |-->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!--| Google Fonts API |-->
<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"/>
<!--| CDN for font-awesome icon |-->
<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous"/>
<!--| CDN for Bootstrap4 CSS |-->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<!--| Custom CSS |-->
<style type="text/css">
.table{
	width: 49%;
	margin: 5px;
	border: 2px solid #ccc;
	font-size:8.5px;
}
.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 8px;
    line-height: 1;
    vertical-align: top;
    border-top: 1px solid #ddd;
}
</style>
</head>
<body>
  <div class="container-fluid">
  	<div class="row">
    <?php
	//echo '<pre>';print_r( $examSchedule); echo '<pre>';die();
	?>
  <?php $height=1; foreach ($print as $key => $main_array) {

    // code...
  ?>
  <div class="col-md-6" style="float:left;width:49.5%;<?php if($height<=3){echo 'height:500px';}else{echo 'height:550px';$height=0;}?>" >


    <table class="table table-striped" style="width:100%">
        <thead>
              <tr >
              <th colspan="2" style="text-align:center;border-bottom:0px;font-size:15px" ><?php echo $settinglist[0]['name']?></th>
              <th rowspan="2" style="text-align:center"><img src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>" height="40" width="40"> </th>
              </tr>
              <tr>
              <td colspan="2" align="center" style="border-top:0px;font-size:11px"><?php echo $settinglist[0]['address']?>, <?php echo $settinglist[0]['name']?> </td>
              </tr>

               <tr>
            <th colspan="3" style="text-align:center"  ><b><?php echo $exame_name." Exam "; ?> <?php echo $settinglist[0]['session']?></b></th>
                </tr>
              <tr>
              <td colspan="1"><b>Name:</b> <?php echo $main_array->student_detail['firstname'].' '.$main_array->student_detail['lastname']?></td>
               <td colspan="2"> <b>Roll no.</b> <?php echo $main_array->student_detail['roll_no']?></td>

              </tr>
               <tr>
              <td colspan="1"><b>Father Name.</b> <?php echo $main_array->student_detail['father_name']?></td>

              <td colspan="2"><b>Class:</b> <?php echo $main_array->student_detail['class']?>  <?php echo $main_array->student_detail['section']?></td>
              </tr>
          <tr>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Subject Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">F.Marks</th>
            <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">O.Marks</th>
                  <!-- <th style="border-right: 1px solid #ddd;border-top: 1px solid #ff5722;">Paid</th>
            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Balance</th> -->
          </tr>
        </thead>
        <tbody>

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
            <td style="border-right: 1px solid #ddd;"><?php echo $value['exam_name']?></td>
            <td style="border-right: 1px solid #ddd;"><?php echo $value['full_marks']?></td>
            <td style="border-right: 1px solid #ddd;"><?php if($value['attendence']=="ABS"){echo "AB";}elseif ($value['medical_leave']=="ML") {
            echo "ML";
            }else{ echo $value['get_marks'];}?>
          </td>
                  <!-- <td style="border-right: 1px solid #ddd;">0</td>
            <td style="border-right: 1px solid #ddd;">2000</td> -->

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


          <tr>
            <th colspan="2" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">G.Total </th>

            <th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php echo $grand_total?>/<?php echo $total_obtain?> </th>
          </tr>

            <tr>
            <th colspan="2" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Result</th>
						<th colspan="" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php echo (round($percentage,2));?> %</th>

            <!--<th style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;"><?php echo $final_result?></th>-->
          </tr>

					<tr>
					<th colspan="3" style="border-right: 2px solid #ddd;border-top: 1px solid #ff5722;">Signature</th>

				</tr>





        </tbody>
    </table>
  </div>
<?php $height++; } ?>

    </body>
</html>
