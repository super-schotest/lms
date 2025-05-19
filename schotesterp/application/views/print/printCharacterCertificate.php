<?php

//echo "<pre>";
//print_r(max($fees_session_grp_array));
//print_r($stuarray);
//echo $stuarray->image;die();
//print_r($feetypeList);
//print_r($student);
//echo $student_due_fee[0]->fee_session_group_id;
//echo "</pre>";


                                       
   
									      
                                         
									
$currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<link href="https://fonts.googleapis.com/css?family=Cookie" rel="stylesheet">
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
th.hidden-xs,  td.hidden-xs {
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
th.visible-sm,  td.visible-sm {
	display: table-cell !important;
}
td, th {
	width: 40px;
}
h1 {
	font-family: 'Cookie', cursive;
	font-size: 33px;
	font-style: normal;
	font-variant: small-caps;
	font-weight: 700;
	line-height: 66px;
}
}
</style>
<html lang="en">
<head>
<title> Character Certificate </title>
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/AdminLTE.min.css">
<link href="https://fonts.googleapis.com/css?family=Cookie" rel="stylesheet">
<?php // die(); ?>
</head>
<body>
<div class="container">
  <div class="row">
    <div id="content" class="col-lg-12 col-sm-12 ">
      <div class="invoice">
        <div class="row header text-center">
          <div class="col-sm-2">
            <?php
			if($stuarray->image!='')
			{?>
           <img width="115" height="115" class="round5" src="<?php echo base_url() . $stuarray->image ?>" alt="No Image">
            <?php }
			else
			{?>
            <img style="height:70px; " src="<?php echo base_url(); ?>/uploads/school_content/logo/<?php echo $settinglist[0]['image']; ?>">
            <?php
            }
		    ?>
          </div>
          <div class="col-sm-10"> <strong style="font-size: 40px; font-family: Cookie;"><u>T0 WHOM IT MAY CONCERN </u></strong><br>
          </div>
          <!--/col--> 
        </div>
        <div class="row header ">
          <div class="col-sm-12" style="padding: 30px; font-size:20px"> 
            
             This is to certify that <strong><?php echo  strtoupper($stuarray->firstname . " " . $stuarray->lastname); ?></strong> son/daughter of <strong> Mr. <?php echo  strtoupper($stuarray->father_name ); ?></strong> resident of <strong><?php echo  strtoupper($stuarray->current_address ); ?></strong> is studiying in our institution in <strong><?php echo strtoupper($stuarray->class);?> <?php echo strtoupper($stuarray->section) ;?></strong>.
             <br/>
             <br/>
             <br/>
             
             
             His date of birth recorded in our database is :
              <br/>
               
             
             <table style="line-height:2;font-size:20px">
             <tr>
             <th>In Words</th>
             <td style="width:15px;">&nbsp;&nbsp;:&nbsp;</td>
             <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($stuarray->dob));
                                        ?></td>
             </tr>
             <tr>
             <th>Date of Admission</th>
              <td width="10">&nbsp;&nbsp;:&nbsp;</td>
             <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($stuarray->admission_date));
                                        ?></td>
             </tr>
             <tr>
             <th>Admission No</th>
             <td width="10">&nbsp;&nbsp;:&nbsp;</td>
             <td><?php $stuarray->admission_no;?></td>
             </tr>
             </table>
          
           <br/>
           <br/>
          He is of good charactor and studious.
           <br/>
         
           We wish him every success in his future endeavour.
          </div>
          <div class="col-sm-6" style="padding: 30px; font-size:20px">
          
          <br/>
          <br/>
          <br/>
         
         
          <strong>Date</strong> : <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date("Y-m-d")));
                                        ?> 
          </div>
          
          <div class="col-sm-6" style="padding: 30px; font-size:20px;text-align:center"> 
           <br/>
          <br/>
          <br/>
          <span style="float:right" ><strong>Principal</strong>
          <br>
          <?php echo $settinglist[0]['name'] ?>
          </span>
          </div>
        </div>
     
        
      </div>
    </div>
  </div>
</div>
<div class="clearfix"></div>
<footer> </footer>
</body>
</html>