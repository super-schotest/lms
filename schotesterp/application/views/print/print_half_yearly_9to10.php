<?php //print_r($settinglist);
//echo "<pre>";
//print_r($examSchedule['result'][0]['exam_array']);
 ?>

<html>
<head>
  <link href="<?php echo base_url(); ?>chart/morris.css" rel="stylesheet" />

</head>
<body>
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
        height: 100%;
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



<title>Half Yearly Reportcard of <?php echo $student['firstname']." ".$student['lastname']; ?> Session <?php echo $settinglist[0]['session']; ?></title>

<link rel="stylesheet" type="text/css" media="" href="<?php echo base_url(); ?>backend/marksheet/font.css">
<link rel="stylesheet" type="text/css" media="" href="<?php echo base_url(); ?>backend/marksheet/marksheet.css">

<style>
.college-progress-card .result-card table, td {
    font-size: 14px;
}
.result-card td {
    border-style: solid;
    border-width: 1px;
    overflow: hidden;
    border-left: 1px;
    border-color: black;
    padding: 4px;
    width: 93px;
     border-left: 1px solid black;
}
.marksheet-header-table td p {
    line-height: 30px;
    margin: 0;
}
.result-card {
    border-collapse: collapse;
    border-spacing: 0;
    border-color: black;
    border-left: 0px solid black;
}
.result-card th {
    border-style: solid;
    border-width: 1px;
    overflow: hidden;
    border-color: black;
    border-left: 1;
}
.signature {
    float: left;
    display: block;
    font-family: sans-serif;
    margin-bottom: -1040px;
}
</style>


 <div style="border: 2px solid #000; padding: 10; height:1456px;" >
       <div class="mainCon">

       <table class="marksheet-header-table" style="border: 0px solid #000;">
  <tbody><tr>
    <td class="sPhoto"><img width="100" height="90" src="<?php echo base_url(); ?>uploads/logo2.png">
    </td>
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
 <h3 style="line-height:10px;margin-top:0%;">Half Yearly Report Card <?php echo $settinglist[0]['session']; ?></h3>
 </div>





  <!-- <h3 style="line-height:10px">Student Profile </h3> -->
</div>

<table class="marksheet-header-table">
  <tbody><tr>
    <td style="width:18%"><img style="width:130px;height:145px;" src="<?php echo $student_image; ?>"></td>
    <td style="width:50%">
    <p><strong>Admission No</strong>: <strong><?php echo $student['admission_no']; ?></strong></p>
    <p><strong>Name</strong>: <strong><?php echo $student['firstname']." ".$student['lastname']; ?></strong></p>
      <p><strong>Father's Name</strong>: <?php echo $student['father_name']; ?></p>
      <p><strong>Mother's Name</strong>: <?php echo $student['mother_name']; ?></p>
      <p><strong>Date of birth</strong>:  <?php echo date("d-m-Y",strtotime($student['dob'])); ?></p>

      </td>
    <td style="padding-left:5px"><p><strong>Class</strong>: <?php echo $student['class']; ?></p>
      <p><strong>Section</strong>: <?php echo $student['section']; ?></p>
      <p><strong>Roll No</strong>: <?php echo $student['roll_no']; ?></p>
      <p><strong>Session</strong>: <?php echo $settinglist[0]['session']; ?></p>
       <p><strong>Mobile no.</strong>: <?php echo $student['mobileno']; ?></p>
       </td>
  </tr>
</tbody></table>
<div class="exam-wraper" style=" min-width: 1000px;">
<!-- <strong>PART-1 (Scholastic Area)</strong> -->

  <table class="result-card" style="width:98.2%;line-height:27px;margin-left:1px">
  <tbody>
    <tr class="merit">
      <th width="270" style="text-align: left;padding-left: 10px;" >Scholastic Area</th>
      <th width="700" colspan="6">Term 1</th>
       <!-- <th width="250px" colspan="4">OVERALL RESULT	</th> -->

    </tr>
    <tr class="merit">
      <th width="280" style="text-align: left;padding-left: 10px;">Subject&nbsp;Name</th>
      <th width="180">Pre-Periodic Marks(10)</th>
      <th width="200">Note Book Marks (5)</th>
      <th width="125">Subject Enrichment Marks(5) </th>

      <th width="125">Periodic Exam Marks(80)</th>
       <th width="125">Marks Obtain (100)</th>
       <th width="115">GRADE</th>

    </tr>
    <!-- <tr>
    </tr> -->
    <?php $sgrade=""; $sname="";  foreach ($examSchedule['result'][0]['exam_array'] as $key => $m_value) {

      if($m_value['subject_id']==22)
      {
       $sgrade=$m_value['grade'];
       $sname=$m_value['exam_name'];
      }

      else {
       ?>


     <tr>
      <td style="text-align: left;padding-left: 10px;"><?php echo $m_value['exam_name']?></td>
      <td style="text-align: left;padding-left: 70px;"><?php if($m_value['pre_periodic_attendance']=="pre"){echo $m_value['pre_periodic_marks'];}else{ echo $m_value['pre_periodic_attendance'];}?></td>
      <td><?php if($m_value['nb_periodic_attendance']=="pre"){echo $m_value['nb_periodic_marks'];}else{ echo $m_value['nb_periodic_attendance'];}?></td>
      <td><?php if($m_value['se_periodic_attendance']=="pre"){echo $m_value['se_periodic_marks'];}else{ echo $m_value['se_periodic_attendance'];}?></td>
      <td><?php if($m_value['periodic_attendance']=="pre"){echo $m_value['periodic_marks'];}else{ echo $m_value['periodic_attendance'];}?></td>
      <td style="text-align: left;padding-left: 45px;"><?php echo $m_value['sub_marks']?></td>
      <td><?php echo $m_value['grade']?></td>
    </tr>
  <?php }
      }?>

      <?php   if( $sname!=""){  ?>
        <tr>
          <td style="text-align: left;padding-left: 10px;"><?php echo $sname; ?></td>
          <td colspan="6" style="text-align: center;"><?php echo $sgrade;?></td>
        </tr>
      <?php }?>



    <!--<tr class="merit">
      <td width="250px"></td>
      <td colspan=2>Result Fail</td>
      <td colspan=2>G.Total 50/48 </td>
      <td colspan=0>Percentage 96.00</td>
      <td colspan=0>Grade A1</td>
  -->

  </tbody></table>
  <br>

           <table class="result-card" style="width:98.2%;line-height: 25px;">
              <tbody>
                <tr>
                  <td style="width:250px"><strong>Total</strong></td>
                  <td style="width:1000px" colspan="6"><strong><?php echo $marks_obtain ?>/<?php echo $max_marks?></strong></td>

            </tr>
            <tr>
              <td style="width:350px"><strong>Percentage</strong></td>
              <td style="width:350px"><strong><?php echo $percent?></strong></td>

          </tr>


          </tbody>
        </table>
          <br>
          <br>

          <div class="mainCon" style="width:98.2%">
           <h3 style="line-height:10px;margin-top:0%">Graphical Analysis</h3>
           </div>

          <div class="mainCon" style="width:75.4%;">
             <canvas id="bar_chart" style="height:570px;width: 78%;border:0px solid"> </canvas>
          </div>
          </div>
        </div>
         <div style="border: 2px solid #000; padding: 10;height:1456px;" >


           <table class="result-card" style="width:100%;line-height:25px;height:235px">

           <tbody
           <tr>
              <td style="width:750px"><b>Grading Subject</b> </td>
              <td style="width:300px"><b>Term-1</b></td>
           </tr>
           <?php foreach ($grading_subject_marks as $key => $gsm_value) {?>
             <tr>
              <td style="text-align:left;padding-left:10px"><?php echo $gsm_value['activity_name'] ?> </td>
              <td><?php echo $gsm_value['marks'] ?> </td>
           </tr>
           <?php } ?>

         </tbody>
       </table>

       <br>

                <table class="result-card" style="height:100px;line-height:25px"  >
                   <tbody>
                     <tr>
                       <td style="width:200px;text-align:left;padding-left:10px;border-left: 1px solid black;"><strong>Class Teacher's remarks</strong></td>
                       <td style="width:900px;text-align:left;padding-left:10px" ><strong><?php echo $class_teacher_remark['remarks_name']?></strong></td>

                    </tr>



               </tbody>
             </table>

 <br>
             <table class="result-card" style="line-height:25px">
                <tbody>
                  <tr>
                    <td style="width:200px;text-align:left;padding-left:10px"><strong>Attendance</strong></td>
                    <td style="width:900px;text-align:center;;padding-left:10px" ><strong>Term-1</strong></td>

                 </tr>

                 <tr>
                   <td style="width:200px;text-align:left;padding-left:10px">Working Days</td>
                   <td style="width:900px;text-align:center;;padding-left:10px" >175</td>
                </tr>
                <tr>
                  <td style="width:200px;text-align:left;padding-left:10px">Present Days</td>
                  <td style="width:900px;text-align:center;;padding-left:10px" ><?php echo $attendance['attendance']; ?></td>
               </tr>

            </tbody>
          </table>

          <br>  <br> <br><br> <br> <br>    <br> <br>  <br> <br>


          <br>
          <br>

                   <table  >
                      <tbody>
                        <tr>
                          <td style="width:1050px;text-align:left;"><strong>Place : </strong></td>
                       </tr>
                  </tbody>
                </table>
          <!-- <strong style="float:left">PART-2 (Co-Scholastic Area)</strong> -->

          <br> <br><br> <br> <br>  <br>

           <div class="">
             <table class="signature" style="position: absolute; bottom: 10px;">
               <tbody><tr>
                 <td style="text-align:left;vertical-align: bottom;"> Date</td>
                 <td><img src="<?php echo $teacher_sign?>" style="height: 42px;width: 70;"><hr>Class Teacher Signature</td>
                 <td><img src="<?php echo base_url().'uploads/teacher_sign/principal.jpg'?>" style="height: 42px;width: 70;"><hr>Principal Signature</td>
               </tr>
             </tbody></table>
           </div>

          <br></br></br>  <br></br></br></br></br><br></br></br><br></br>

          <div class="mainCon">
           <h3 style="line-height:10px;margin-top:0%">Instruction</h3>
           </div>


          <table class="result-card" style="width:100%;line-height:27px;" cellpadding="10">

            <tbody>
              <tr>
              <td colspan="2" style="width:1050px;text-align:left" ><strong>Grading Scale For Scholastic Area : </strong> Grades are awarded on 8-point grading scale as followes</td>
            </tr>

            <tr>
              <td><strong>Grade</strong></td>
               <td><strong>Marks Range</strong></td>

            </tr>
             <tr>
              <td>A1</td>
              <td>91-100</td>

            </tr>
             <tr>
              <td>A2</td>
              <td>81-90</td>

            </tr>

             <tr>
              <td>B1</td>
              <td>71-80</td>

            </tr>

             <tr>
              <td>B2</td>
              <td>61-70</td>

            </tr>

             <tr>
              <td>C1</td>
              <td>51-60</td>

            </tr>

             <tr>
              <td>C2</td>
              <td>41-50</td>

            </tr>

             <tr>
              <td>D</td>
              <td>33-40</td>

            </tr>

            <tr>
              <td> E (Need Improvement)</td>
             <td>32 &amp; below</td>

            </tr>

          </tbody>
        </table>


          </div>

          <script src="<?php echo base_url(); ?>chart/jquery.min.js"></script>

          <!-- PAGE LEVEL PLUGINS-->
          <script src="<?php echo base_url(); ?>chart/Chart.min.js"></script>
          <!-- CORE SCRIPTS-->

          <!-- PAGE LEVEL SCRIPTS-->
         <?php //print_r($chart_data);
         $chart_lable="";
         $highest="";
         $avg="";
         $my="";
         foreach ($chart_data as $key => $chart_value) {
          $chart_lable=$chart_lable.'"'.$chart_value->subject.'"'.',';
          $highest=$highest.$chart_value->highest.',';
          $avg=$avg.$chart_value->average.',';
          $my=$my.$chart_value->my_marks.',';
         }
         $chart_lable= substr($chart_lable, 0, -1);
         $highest= substr($highest, 0, -1);
         $avg= substr($avg, 0, -1);
         $my= substr($my, 0, -1);
          ?>
          <script>

          $(function() {


              var barData = {
                  labels: [<?php echo $chart_lable; ?>],
                  datasets: [
                      {
                          label: "Highest Marks",
                          backgroundColor: '#3d4545', // '#30C8B3'
                          borderColor: "#000000",
                          setData : 29,
                          data: [<?php echo $highest; ?>]
                      },
                      {
                          label: "Average Marks",
                          //backgroundColor:'#84cac6',// 'rgba(26,179,148,0.5)',
                          backgroundColor: '#cacd1a', // '#30C8B3'
                          borderColor: "#000000",

                          data: [<?php echo $avg; ?>]
                      },
                      {
                          label: "Obtain Marks",
                          //backgroundColor:'#84cac6',// 'rgba(26,179,148,0.5)',
                          backgroundColor: '#d95c5c', // '#30C8B3'
                          borderColor: "#000000",

                          data: [<?php echo $my; ?>]
                      }
                  ]
              };


              var barOptions = {
                  responsive: true,
                  maintainAspectRatio: false
              };

              var ctx = document.getElementById("bar_chart").getContext("2d");
              new Chart(ctx, {type: 'bar', data: barData, options:barOptions});

          });


          </script>
          <script>
           setTimeout(function(){ window.print(); }, 2000);
          </script>



          </body></html>
