<html>
<head>
  <link href="<?php echo base_url(); ?>chart/morris.css" rel="stylesheet" />
  <script src="<?php echo base_url(); ?>chart/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>chart/Chart.min.js"></script>
</head>
<body>





<title><?php echo $class_name."/".$section_name; ?> Session <?php echo $settinglist[0]['session']; ?></title>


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
    width: 320px;
    display: inline-block;
}
</style>

<?php $height=0;  foreach ($page_data as $key => $print_value) {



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
     <p><h4 style=" margin-top: -10px;">Phone:<?php echo $settinglist[0]['phone']; ?> | Affilation No: <?php echo $settinglist[0]['dise_code']; ?> | School Code : 70026</h4></p>


   </td>
    <td class="sPhoto" style="padding-left:1%"><img width="100" height="90" src="<?php echo base_url(); ?>backend/vbpsc_logo.png" alt="No Photo">
    </td>
  </tr>
</tbody></table>
<div class="mainCon" style="width:100%;margin-top: -20px;">
 <h3 style="line-height:10px;margin-top:0%;">Annual Report Card For Session <?php echo $settinglist[0]['session']; ?></h3>
 </div>





  <!-- <h3 style="line-height:10px">Student Profile </h3> -->
</div>
<?php //echo "<pre>";print_r( $print_value['result']['exam_array']);echo "</pre>"; ?>
<table class="marksheet-header-table">
  <tbody>
    <tr>
    <td style="width:15%"><img style="width:130px;height:150px;" src="<?php echo $print_value['student_image']; ?>"></td>
    <td style="width:58%">
    <p><strong style="width: 150px;">Admission No</strong>: <strong><?php echo $print_value['std_info']['admission_no']; ?></strong></p>
    <p><strong style="width: 150px;">Name</strong>: <strong><?php echo $print_value['std_info']['firstname']." ".$print_value['std_info']['lastname']; ?></strong></p>
      <p><strong style="width: 150px;">Father's Name</strong>: <?php echo $print_value['std_info']['father_name']; ?></p>
      <p><strong style="width: 150px;">Mother's Name</strong>: <?php echo $print_value['std_info']['mother_name']; ?></p>
      <p><strong style="width: 150px;">Date of birth</strong>:  <?php echo date("d-m-Y",strtotime($print_value['std_info']['dob'])); ?></p>

      </td>
    <td style="padding-left:5px"><p><strong>Class</strong>: <?php echo $print_value['std_info']['class']; ?></p>
      <p><strong>Section</strong>: <?php echo $print_value['std_info']['section']; ?></p>
      <p><strong>Roll No</strong>: <?php echo $print_value['std_info']['roll_no']; ?></p>
      <p><strong>Session</strong>: <?php echo $settinglist[0]['session']; ?></p>
       <p><strong>Mobile no.</strong>: <?php echo $print_value['std_info']['mobileno']; ?></p>
       </td>
  </tr>
</tbody>

</table>
<div class="exam-wraper" style=" min-width: 1000px;">
<!-- <strong>PART-1 (Scholastic Area)</strong> -->

  <table class="result-card" style="width:98.2%;line-height:20px;margin-left:0px; ">
  <tbody>
    <tr class="merit">
      <th width="300" style="text-align: left;padding-left: 10px;font-size: 16px;" >Scholastic Area</th>
      <th width="730" style="font-size: 16px;" colspan="5">Term 1 (100 marks)</th>
      <th width="730" style="font-size: 16px;" colspan="5">Term 2 (100 marks)</th>
      <th width="100" style="font-size: 16px;" rowspan="2">Grand <br> Total <br> (200)</th>
       <!-- <th width="250px" colspan="4">OVERALL RESULT	</th> -->

    </tr>
    <tr class="merit">
      <th width="270" style="text-align: left;padding-left: 10px;">Subject&nbsp;Name</th>
      <th width="200">Per <br>  Test <br> (10)</th>
      <th width="200">Note <br> Book <br> (5)</th>
      <th width="125">Sub <br>  Enn <br> (5) </th>

      <th width="125">Half <br> Yearly <br> (80)</th>
       <th width="125">Total <br> (100)</th>
       <th width="200">Per <br> Test <br> (10)</th>
       <th width="200">Note <br> Book <br> (5)</th>
       <th width="125">Sub <br> Enn <br> (5) </th>

       <th width="125">Yearly <br> Exam  <br>(80)</th>
        <th width="125">Total <br> (100)</th>


    </tr>
    <!-- <tr>
    </tr> -->
    <?php $marks_key=0; $ph_name=""; $ph_grade="";   
    foreach ($print_value['result']['exam_array'] as $key => $m_value) {


     if($m_value['subject_id']==22){?>
        <!--<tr>-->
        <!--  <td style="text-align: left;padding-left: 10px;"><?php echo $m_value['exam_name']; ?></td>-->
        <!--  <td colspan="11" style="text-align: center;"><?php if(!empty($print_value['result_annual']['exam_array'][$marks_key]['grade'])){ echo  $print_value['result_annual']['exam_array'][$marks_key]['grade'];}else{echo $m_value['grade'];}?></td>-->
        <!--</tr>-->
        <?php  $ph_name=$m_value['exam_name'];
               if(!empty($print_value['result_annual']['exam_array'][$marks_key]['grade'])){
                   $ph_grade= $print_value['result_annual']['exam_array'][$marks_key]['grade'];
               }
               else{ $ph_grade= $m_value['grade'];}
        ?>
      <?php $marks_key++; }else {

         ?>

     <tr style="line-height: 16px;">
      <td style="text-align: left;padding-left: 8px;"><?php echo $m_value['exam_name']?></td>
      <td style=""><?php if($m_value['pre_periodic_attendance']=="pre"){echo $m_value['pre_periodic_marks'];}else{ echo $m_value['pre_periodic_attendance'];}?></td>
      <td><?php if($m_value['nb_periodic_attendance']=="pre"){echo $m_value['nb_periodic_marks'];}else{ echo $m_value['nb_periodic_attendance'];}?></td>
      <td><?php if($m_value['se_periodic_attendance']=="pre"){echo $m_value['se_periodic_marks'];}else{ echo $m_value['se_periodic_attendance'];}?></td>
      <td><?php if($m_value['periodic_attendance']=="pre"){echo $m_value['periodic_marks'];}else{ echo $m_value['periodic_attendance'];}?></td>
      <td style=""><?php echo $m_value['sub_marks']?></td>

      <td style=""><?php if($print_value['result_annual']['exam_array'][$marks_key]['pre_periodic_attendance']=="pre"){echo $print_value['result_annual']['exam_array'][$marks_key]['pre_periodic_marks'];}else{ echo $print_value['result_annual']['exam_array'][$marks_key]['pre_periodic_attendance'];}?></td>
      <td><?php if($print_value['result_annual']['exam_array'][$marks_key]['nb_periodic_attendance']=="pre"){echo $print_value['result_annual']['exam_array'][$marks_key]['nb_periodic_marks'];}else{ echo $print_value['result_annual']['exam_array'][$marks_key]['nb_periodic_attendance'];}?></td>
      <td><?php if($print_value['result_annual']['exam_array'][$marks_key]['se_periodic_attendance']=="pre"){echo $print_value['result_annual']['exam_array'][$marks_key]['se_periodic_marks'];}else{ echo $print_value['result_annual']['exam_array'][$marks_key]['se_periodic_attendance'];}?></td>
      <td><?php if($print_value['result_annual']['exam_array'][$marks_key]['periodic_attendance']=="pre"){echo $print_value['result_annual']['exam_array'][$marks_key]['periodic_marks'];}else{ echo $print_value['result_annual']['exam_array'][$marks_key]['periodic_attendance'];}?></td>
      <td style=""><?php echo $print_value['result_annual']['exam_array'][$marks_key]['sub_marks']?></td>
      <td><?php echo ($print_value['result_annual']['exam_array'][$marks_key]['sub_marks']+$m_value['sub_marks'])?></td>
      <!-- <td><?php echo $m_value['grade']?></td> -->
    </tr>
    <?php $marks_key++; } }?>
    <tr style="line-height: 16px;">
        <td style="text-align: left;padding-left: 10px;"><?php echo $ph_name; ?></td>
        <td colspan="11" style="text-align: center;"><?php echo $ph_grade;?></td>
      </tr>



    <!--<tr class="merit">
      <td width="250px"></td>
      <td colspan=2>Result Fail</td>
      <td colspan=2>G.Total 50/48 </td>
      <td colspan=0>Percentage 96.00</td>
      <td colspan=0>Grade A1</td>
  -->

  </tbody></table>
  <br>

           <table class="result-card" style="width:98.2%">
              <tbody>
                <tr>
                  <td style="width:250px"><strong>Total</strong></td>
                  <td style="width:1000px" colspan="6"><strong><?php echo ( $print_value['result']['marks_obtain']+$print_value['result_annual']['marks_obtain'])?>/<?php echo ($print_value['result']['max_marks']+$print_value['result_annual']['max_marks'])?></strong></td>

            </tr>
            <tr>
              <td style="width:350px"><strong>Percentage</strong></td>
              <td style="width:350px"><strong><?php echo round(($print_value['result']['percent']+$print_value['result_annual']['percent'])/2,2);?> %</strong></td>

          </tr>


          </tbody>
        </table>
          <br>

          <div class="mainCon" style="width:98.2%">
           <h3 style="line-height:10px;margin-top:0%">Graphical Analysis</h3>
           </div>

          <div class="mainCon" style="width:75.4%;">
             <canvas id="bar_chart<?php echo $print_value['std_info']['student_session_id'] ?>" style="height:495px;border:0px solid"> </canvas>
          </div>
          </div>
        </div>
         <div style="border: 2px solid #000; padding: 10;height:1464px;"  >

          <div style="height: 600px;">
           <table class="result-card" style="width:100%;line-height:15px;">

           <tbody
           <tr>
              <td style="width:750px"><b>Grading Subject</b> </td>
              <td style="width:300px"><b>Term-1</b></td>
              <td style="width:300px"><b>Term-2</b></td>
           </tr>
           <?php $grading_key=0;
            //echo "<pre>";print_r( $print_value);echo "</pre>";
            foreach ($print_value['annual_grading_subject_marks'] as $key => $gsm_value) {?>
             <tr>
              <td style="text-align:left;padding-left:10px"><?php echo $gsm_value['activity_name']; ?> </td>
              <td><?php if(!empty($print_value['grading_subject_marks'][$grading_key]['marks'])){ echo $print_value['grading_subject_marks'][$grading_key]['marks'];} else {
                echo "A";
              } ?> </td>
              <td><?php echo $gsm_value['marks'] ?> </td>
           </tr>
           <?php $grading_key++; } ?>

         </tbody>
       </table>
     </div>

       <br>

                <table class="result-card"  >
                   <tbody>
                     <tr>
                       <td style="width:300px;text-align:left;padding-left:10px"><strong>Class Teacher's remarks</strong></td>
                       <td style="width:900px;text-align:left;padding-left:10px" ><strong><?php echo $print_value['class_teacher_remark']['remarks_name']?></strong></td>

                    </tr>
                    <tr>
                      <td style="width:300px;text-align:left;padding-left:10px"><strong>Result remarks</strong></td>
                      <td style="width:900px;text-align:left;padding-left:10px" ><strong><?php echo $print_value['class_teacher_remark']['result_remarks_name']?></strong></td>

                   </tr>



               </tbody>
             </table>



 <br> <br><br><br><br>
             <table class="result-card">
                <tbody>
                  <tr >
                    <td style="width:1200px;text-align:center;padding-left:10px" colspan="2" ><strong>Attendance&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong></td>
                    <!--<td style="width:450px;text-align:center;;padding-left:10px" ><strong>Term-1</strong></td>-->
                    <!--<td style="width:450px;text-align:center;;padding-left:10px" ><strong>Term-2</strong></td>-->

                 </tr>

                 <tr>
                   <td style="width:300px;text-align:left;padding-left:10px">Working Days</td>
                   <td style="width:450px;text-align:center;;padding-left:10px"  >244</td>
                   
                </tr>
                <tr>
                  <td style="width:300px;text-align:left;padding-left:10px">Present Days</td>
                  
                  <td style="width:450px;text-align:center;;padding-left:10px"  ><?php echo $print_value['annual_attendance']['attendance']; ?></td>
               </tr>

            </tbody>
       <br>
       <!--   <table class="result-card">-->
       <!--      <tbody>-->
       <!--        <tr>-->
       <!--          <td rowspan="2" style="width:320px;text-align:left;padding-left:10px"><strong>Health Status &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong></td>-->
       <!--          <td style="width:450px;text-align:center;;padding-left:10px" ><strong>Height (Cm)</strong></td>-->
       <!--          <td style="width:450px;text-align:center;;padding-left:10px" ><strong>Weight (Kg)</strong></td>-->

       <!--       </tr>-->

       <!--       <tr>-->

       <!--         <td style="width:450px;text-align:center;;padding-left:10px" ><?php echo $print_value['std_info']['height'] ?></td>-->
       <!--         <td style="width:450px;text-align:center;;padding-left:10px" ><?php echo $print_value['std_info']['weight'] ?></td>-->
       <!--      </tr>-->


       <!--  </tbody>-->
       <!--</table>-->


          <br>


                   <table  >
                      <tbody>
                        <tr>
                          <td style="width:1050px;text-align:left;"><strong>Place : </strong></td>
                       </tr>
                  </tbody>
                </table>
          <!-- <strong style="float:left">PART-2 (Co-Scholastic Area)</strong> -->

          <br>



           <div class="">
             <table class="signature">
               <tbody><tr>
                 <td style="text-align:left;vertical-align: bottom;"> Date</td>
                 <td><img src="<?php echo $print_value['teacher_sign'];?>" style="height: 42px;width: 70;"><hr>Class Teacher Signature</td>
                 <td><img src="<?php echo base_url().'uploads/teacher_sign/principal.png'?>" style="height: 42px;width: 70;"><hr>Principal Signature</td>
               </tr>
             </tbody>
           </table>
           </div>

          <br></br></br></br></br></br>

          <div class="mainCon">
           <h3 style="line-height:10px;margin-top:0%">Instruction</h3>
           </div>


          <table class="result-card" style="width:100%;<?php if($height==0){echo 'line-height:16px';}else{echo 'line-height:16px';} ?>;" cellpadding="10">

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



          <!-- CORE SCRIPTS-->

          <!-- PAGE LEVEL SCRIPTS-->
         <?php //print_r($chart_data);
         $chart_lable="";
         $highest="";
         $avg="";
         $my="";
         foreach ($print_value['result_annual']['chart_data'] as $key => $chart_value) {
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


              var barData<?php echo $print_value['std_info']['student_session_id'] ?> = {
                  labels: [<?php echo $chart_lable; ?>],
                  datasets: [
                      {
                          label: "Highest Marks",
                          backgroundColor: '#3d4545', // '#30C8B3'
                          borderColor: "#000000",
                          setData : 29,
                          data: [<?php echo $highest; ?>,0]
                      },
                      {
                          label: "Average Marks",
                          //backgroundColor:'#84cac6',// 'rgba(26,179,148,0.5)',
                          backgroundColor: '#cacd1a', // '#30C8B3'
                          borderColor: "#000000",

                          data: [<?php echo $avg; ?>,0]
                      },
                      {
                          label: "Obtain Marks",
                          //backgroundColor:'#84cac6',// 'rgba(26,179,148,0.5)',
                          backgroundColor: '#d95c5c', // '#30C8B3'
                          borderColor: "#000000",

                          data: [<?php echo $my; ?>,0]
                      }
                  ]
              };


              var barOptions = {
                  responsive: true,
                  maintainAspectRatio: false
              };

              var ctx<?php echo $print_value['std_info']['student_session_id'] ?> = document.getElementById("bar_chart<?php echo $print_value['std_info']['student_session_id'] ?>").getContext("2d");
              new Chart(ctx<?php echo $print_value['std_info']['student_session_id'] ?>, {type: 'bar', data: barData<?php echo $print_value['std_info']['student_session_id'] ?>, options:barOptions});


          });

          </script>

          <?php $height++;} ?>

          <script>
          // setTimeout(function(){ window.print(); }, 2000);
          </script>

          </body></html>
