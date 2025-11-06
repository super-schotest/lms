
 <aside class="main-sidebar" id="alert2">
 <?php if ($this->rbac->hasPrivilege('student', 'can_view')) { ?>
                        <form class="navbar-form navbar-left search-form2" role="search"  action="<?php echo site_url('admin/admin/search'); ?>" method="POST">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <!-- <div class="input-group ">

                                <input type="text"  name="search_text" class="form-control search-form" placeholder="<?php echo $this->lang->line('search_by_student_name'); ?>">
                                <span class="input-group-btn">
                                    <button type="submit" name="search" id="search-btn" style="padding: 3px 12px !important;border-radius: 0px 30px 30px 0px; background: #fff;" class="btn btn-flat"><i class="fa fa-search"></i></button>
                                </span>
                            </div> -->
                        </form>
                    <?php } ?>
                <section class="sidebar" id="sibe-box" style="background-color:#00275b">
      <?php $this->load->view('layout/top_sidemenu'); ?>
                    <ul class="sidebar-menu verttop">
                        <?php



                                       if ($this->module_lib->hasActive('student_information')) {
                                       if (($this->rbac->hasPrivilege('student', 'can_view') ||
                                            $this->rbac->hasPrivilege('student', 'can_add') ||
                                            $this->rbac->hasPrivilege('student_history', 'can_view') ||
                                            $this->rbac->hasPrivilege('student_categories', 'can_view') ||
                                            $this->rbac->hasPrivilege('student_houses', 'can_view') ||
                                            $this->rbac->hasPrivilege('disable_student', 'can_view') ||
                                            $this->rbac->hasPrivilege('student_report', 'can_add') ||
                                            $this->rbac->hasPrivilege('guardian_report', 'can_view'))) {
                                               ?>


                                               <li class="treeview <?php echo set_Topmenu('Student Information'); ?>">
                                                   <a href="#">
                                                       <i class="fa fa-user-plus"></i> <span>Student Management</span> <i class="fa fa-angle-left pull-right"></i>
                                                   </a>
                                                   <ul class="treeview-menu">

                                                           <?php





               									    if ($this->rbac->hasPrivilege('student', 'can_add')) {
                                                           ?>

                                                           <li class="<?php echo set_Submenu('student/create'); ?>"><a href="<?php echo base_url(); ?>student/create"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student_admission'); ?></a></li>

                                                           <?php
                                                       }
                                                      if ($this->rbac->hasPrivilege('student', 'can_view')) { ?>

                                                           <li class="<?php echo set_Submenu('student/search'); ?>"><a href="<?php echo base_url(); ?>student/search"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student_details'); ?></a></li>

                                                           <?php
                                                       }

                                                       if ($this->rbac->hasPrivilege('student', 'can_view')) { ?>

                                                           <li class="<?php echo set_Submenu('student/height_weight'); ?>"><a href="<?php echo base_url(); ?>admin/mark/student_height_weight"><i class="fa fa-angle-double-right"></i> <?php echo "Update Height Weight"; ?></a></li>

                                                           <?php
                                                       }

                                                       if ($this->rbac->hasPrivilege('student_report', 'can_add')) {
                                                           ?>

                                                       <!-- <li class="<?php echo set_Submenu('student/studentreport'); ?>"><a href="<?php echo base_url(); ?>student/studentreport"><i class="fa fa-angle-double-right"></i>
                                                               <?php echo $this->lang->line('student_report'); ?></a></li> -->

                                                       <?php }
                                                       if ($this->rbac->hasPrivilege('guardian_report', 'can_view')) {
                                                           ?>
                                                           <li class="<?php echo set_Submenu('student/allot_roll_no'); ?>"><a href="<?php echo base_url(); ?>student/allot_roll_no"><i class="fa fa-angle-double-right"></i> <?php echo "Allot Rollno";//$this->lang->line('guardian_report'); ?></a></li>


                                                           <?php
                                                       }

                                                       if ($this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
                                                           ?>

               <li class="<?php echo set_Submenu('admin/users/logindetailreport'); ?>">
                   <a href="<?php echo base_url(); ?>admin/users/logindetailreport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('login_credential'); ?></a></li>

                                                       <?php }

                                                       if ($this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
                                                           ?>



                                                       <?php }


                                                       if ($this->rbac->hasPrivilege('student_categories', 'can_view')) {
                                                           ?>

                                                           <li class="<?php echo set_Submenu('category/index'); ?>"><a href="<?php echo base_url(); ?>category"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student_categories'); ?></a></li>

                                                           <?php
                                                       }
                                                       if ($this->rbac->hasPrivilege('student_houses', 'can_view')) {
                                                           ?>
                                                           <li class="<?php echo set_Submenu('admin/schoolhouse'); ?>"><a href="<?php echo base_url(); ?>admin/schoolhouse"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('house'); ?></a></li>
                                                           <?php
                                                       }
                                                       if ($this->rbac->hasPrivilege('disable_student', 'can_view')) {
                                                           ?>
                                                           <li class="<?php echo set_Submenu('student/disablestudentslist'); ?>"><a href="<?php echo base_url(); ?>student/disablestudentslist"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('disabled_students'); ?></a></li>

                                                            <!--<li class="<?php echo set_Submenu('student/searchforidcard'); ?>"><a href="<?php echo base_url(); ?>student/searchforidcard"><i class="fa fa-angle-double-right"></i> <?php echo "Print Id Card"; ?></a></li>


                                                             <li class="<?php echo set_Submenu('student/searchforcharactercertificate'); ?>"><a href="<?php echo base_url(); ?>student/searchforcharactercertificate"><i class="fa fa-angle-double-right"></i> <?php echo "Print Character Cert."; ?></a></li>-->
                                                           <?php
                                                       }

               ?>

                                                   </ul>
                                               </li>
                                               <?php
                                           }
                                       }

                                       if ($this->module_lib->hasActive('academics')) {
                                  if (($this->rbac->hasPrivilege('class_timetable', 'can_view') ||
                                   $this->rbac->hasPrivilege('assign_class_teacher', 'can_view') ||
                                    $this->rbac->hasPrivilege('subject', 'can_view') ||
                                     $this->rbac->hasPrivilege('assign_class_teacher', 'can_view') ||
                                      $this->rbac->hasPrivilege('class', 'can_view') ||
                                       $this->rbac->hasPrivilege('section', 'can_view'))) {
                                      ?>
                                      <li class="treeview <?php echo set_Topmenu('Academics'); ?>">
                                          <a href="#">
                                              <i class="fa fa-mortar-board"></i> <span><?php echo $this->lang->line('academics'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                          </a>
                                          <ul class="treeview-menu">
                                              <?php if ($this->rbac->hasPrivilege('class_timetable', 'can_view')) { ?>



                                                  <li class="<?php echo set_Submenu('timetable/index'); ?>"><a href="<?php echo base_url(); ?>admin/timetable"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('class_timetable'); ?></a></li>
                                                    <!-- <li class="<?php echo set_Submenu('timetable/weekly'); ?>"><a href="<?php echo base_url(); ?>admin/timetable/weekly"><i class="fa fa-angle-double-right"></i> <?php echo "Weekly Planner"; ?></a></li>
                                                    <li class="<?php echo set_Submenu('timetable/early_planner'); ?>"><a href="<?php echo base_url(); ?>admin/timetable/early_planner"><i class="fa fa-angle-double-right"></i> <?php echo "Yearly Planner"; ?></a></li> -->
                                                  <?php
                                              }
                                              if ($this->rbac->hasPrivilege('assign_class_teacher', 'can_view')) {
                                                  ?>
                                                  <li class="<?php echo set_Submenu('admin/teacher/assign_class_teacher'); ?>"><a href="<?php echo base_url(); ?>admin/teacher/assign_class_teacher"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('assign_class_teacher'); ?></a></li>
                                                  <?php
                                              }
                                              if ($this->rbac->hasPrivilege('assign_subject', 'can_view')) {
                                                  ?>
                                                  <li class="<?php echo set_Submenu('admin/teacher/viewassignteacher'); ?>"><a href="<?php echo base_url(); ?>admin/teacher/viewassignteacher"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('assign_subjects'); ?></a></li>
                                                  <?php
                                              }
                                              if ($this->rbac->hasPrivilege('promote_student', 'can_view')) {
                                                  ?>

                                                  <li class="<?php echo set_Submenu('stdtransfer/index'); ?>"><a href="<?php echo base_url(); ?>admin/stdtransfer"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('promote_students'); ?></a></li>
                                                  <?php
                                              }
                                              if ($this->rbac->hasPrivilege('subject', 'can_view')) {
                                                  ?>
                                                  <li class="<?php echo set_Submenu('subject/index'); ?>"><a href="<?php echo base_url(); ?>admin/subject"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('subjects'); ?></a></li>
                                                  <?php
                                              }

                                              if ($this->rbac->hasPrivilege('class', 'can_view')) {
                                                  ?>
                                                  <li class="<?php echo set_Submenu('classes/index'); ?>"><a href="<?php echo base_url(); ?>classes"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('class'); ?></a></li>
                                                  <?php
                                              }
                                              if ($this->rbac->hasPrivilege('section', 'can_view')) {
                                                  ?>
                                                  <li class="<?php echo set_Submenu('sections/index'); ?>"><a href="<?php echo base_url(); ?>sections"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('sections'); ?></a></li>
                                                  <?php
                                              }
                                              ?>
                                          </ul>
                                      </li>
                                      <?php
                                  }
                              }


                          if ($this->module_lib->hasActive('fees_collection')) {
                            if (($this->rbac->hasPrivilege('collect_fees', 'can_view') ||
                             $this->rbac->hasPrivilege('search_fees_payment', 'can_view') ||
                              $this->rbac->hasPrivilege('search_due_fees', 'can_view') ||
                               $this->rbac->hasPrivilege('fees_statement', 'can_view') ||
                                $this->rbac->hasPrivilege('balance_fees_report', 'can_view') ||
                                 $this->rbac->hasPrivilege('fees_carry_forward', 'can_view') ||
                                 $this->rbac->hasPrivilege('fees_master', 'can_view') ||
                                 $this->rbac->hasPrivilege('fees_group', 'can_view') ||
                                  $this->rbac->hasPrivilege('fees_type', 'can_view') ||
                                   $this->rbac->hasPrivilege('fees_discount', 'can_view') ||
                                    $this->rbac->hasPrivilege('accountants', 'can_view'))) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Fees Collection'); ?>">
                                    <a href="#">
                                        <i class="fa fa-money"></i> <span> <?php echo $this->lang->line('fees_collection'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('studentfee/index'); ?>"><a  href="<?php echo base_url(); ?>studentfee"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('collect_fees'); ?></a></li>

                                            <li class="<?php echo set_Submenu('feesforward/generate_demand'); ?>"><a href="<?php echo base_url('admin/feesforward/generate_demand'); ?>"><i class="fa fa-angle-double-right"></i> <?php echo "Generate Demand";//$this->lang->line('fees_carry_forward'); ?></a></li>



                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('search_fees_payment', 'can_view')) {
                                            ?>
                                            <!--<li class="<?php echo set_Submenu('studentfee/searchpayment'); ?>"><a "" studentfee/searchpayment"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('search_fees_payment'); ?></a></li>-->
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('search_due_fees', 'can_view')) {
                                            ?>
                                             <li class="<?php echo set_Submenu('feesforward/fee_colection_rpt'); ?>"><a href="<?php echo base_url(); ?>admin/feesforward/fee_colection_rpt"><i class="fa fa-angle-double-right"></i> <?php echo "Fee Collection RPT ";//$this->lang->line('fees_carry_forward'); ?></a></li>
                                            <!--<li class="<?php echo set_Submenu('studentfee/feesearch'); ?>"><a "" studentfee/feesearch"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('search_due_fees'); ?> </a></li>-->
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('fees_statement', 'can_view')) {
                                            ?>
                                            <!--<li class="<?php echo set_Submenu('studentfee/reportbyname'); ?>"><a "" studentfee/reportbyname"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('fees_statement'); ?></a></li>  -->
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('balance_fees_report', 'can_view')) {
                                            ?>
                                            <!--<li class="<?php echo set_Submenu('transaction/studentacademicreport'); ?>"><a "" admin/transaction/studentacademicreport"><i class="fa fa-angle-double-right"></i>
                                                    <?php echo $this->lang->line('balance_fees_report'); ?></a></li>-->


                                             <!-- <li class="<?php echo set_Submenu('transaction/student_fee_report_by_group'); ?>"><a href="<?php echo base_url(); ?>admin/transaction/student_fee_report_by_group"><i class="fa fa-angle-double-right"></i>
                                                    <?php echo $this->lang->line('monthly_bal_fee_rpt'); ?></a></li>

                                             <li class="<?php echo set_Submenu('transaction/yearlyBalanceFeeReport'); ?>"><a href="<?php echo base_url(); ?>admin/transaction/yearlyBalanceFeeReport"><i class="fa fa-angle-double-right"></i>
                                                    <?php echo $this->lang->line('yearly_bal_fee_rpt'); ?></a></li> -->


                                            <?php
                                        }
                      if ($this->rbac->hasPrivilege('fees_type', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('feetype/index'); ?>"><a href="<?php echo base_url(); ?>admin/feetype"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('fees_type'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('fees_master', 'can_view')) {
                                            ?>
                                    <!-- <li class="<?php echo set_Submenu('admin/feemaster/'); ?>"><a href="<?php echo base_url(); ?>admin/feemaster"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('fees_master'); ?></a></li> -->

                                               <li class="<?php echo set_Submenu('admin/feemaster/feesetup'); ?>"><a href="<?php echo base_url(); ?>admin/feemaster/feesetup"><i class="fa fa-angle-double-right"></i> <?php echo "Fee Setup"; ?></a></li>

                                       <li class="<?php echo set_Submenu('admin/feemaster/fee_config'); ?>"><a href="<?php echo base_url(); ?>admin/feemaster/fee_config"><i class="fa fa-angle-double-right"></i> <?php echo "Fee Config"; ?></a></li>
                                          <?php
                                        }
                                        if ($this->rbac->hasPrivilege('fees_group', 'can_view')) {
                                            ?>
                                           <!-- <li class="<?php echo set_Submenu('admin/feegroup'); ?>"><a href="<?php echo base_url(); ?>admin/feegroup"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('fees_group'); ?></a></li> -->
                                            <?php
                                        }



                                        if ($this->rbac->hasPrivilege('fees_discount', 'can_view')) {
                                            ?>
                                           <!-- <li class="<?php echo set_Submenu('admin/feemaster/cheque_payment'); ?>"><a href="<?php echo base_url(); ?>admin/feemaster/cheque_payment"><i class="fa fa-angle-double-right"></i> <?php echo "Cheque Payment"; ?></a></li> -->
                                             <li class="<?php echo set_Submenu('admin/feediscount/new_Fee_dis'); ?>"><a href="<?php echo base_url(); ?>admin/feediscount"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('fees_discount'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('fees_carry_forward', 'can_view')) {
                                            ?>
                                            <!--<li class="<?php echo set_Submenu('feesforward/index'); ?>"><a href="<?php echo base_url('admin/feesforward'); ?>"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('fees_carry_forward'); ?></a></li>-->
                                             <li class="<?php echo set_Submenu('feesforward/feereminder'); ?>"><a href="<?php echo base_url('admin/feesforward/assign_dis'); ?>"><i class="fa fa-angle-double-right"></i> <?php echo "Assign Discount";//$this->lang->line('fees_carry_forward'); ?></a></li>

                                              <!-- <li class="<?php echo set_Submenu('admin/feemaster/feereminder'); ?>"><a href="<?php echo base_url('admin/feemaster/feereminder'); ?>"><i class="fa fa-angle-double-right"></i> <?php echo "Fee Reminder";//$this->lang->line('fees_carry_forward'); ?></a></li> -->

                                            <?php
                                        }
                                        ?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }
                        if ($this->module_lib->hasActive('income')) {
                            if (($this->rbac->hasPrivilege('income', 'can_view') ||
                                $this->rbac->hasPrivilege('search_income', 'can_view') ||
                                 $this->rbac->hasPrivilege('income_head', 'can_view'))) {
                                ?>

                                <li class="treeview <?php echo set_Topmenu('Income'); ?>">
                                    <a href="#">
                                        <i class="fa fa-usd"></i> <span><?php echo $this->lang->line('income'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('income', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('income/index'); ?>"><a href="<?php echo base_url(); ?>admin/income"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('add_income'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('search_income', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('income/incomesearch'); ?>"><a href="<?php echo base_url(); ?>admin/income/incomesearch"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('search_income'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('income_head', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('incomeshead/index'); ?>"><a href="<?php echo base_url(); ?>admin/incomehead"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('income_head'); ?></a></li>
                                        <?php } ?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }
                        if ($this->module_lib->hasActive('expense')) {
                            if (($this->rbac->hasPrivilege('expense', 'can_view') ||
                             $this->rbac->hasPrivilege('search_expense', 'can_view') ||
                             $this->rbac->hasPrivilege('expense_head', 'can_view'))) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Expenses'); ?>">
                                    <a href="#">
                                        <i class="fa fa-credit-card"></i> <span><?php echo $this->lang->line('expenses'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('expense', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('expense/index'); ?>"><a href="<?php echo base_url(); ?>admin/expense"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('add_expense'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('search_expense', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('expense/expensesearch'); ?>"><a href="<?php echo base_url(); ?>admin/expense/expensesearch"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('search_expense'); ?></a></li>
                                            <li class="<?php echo set_Submenu('expense/expenseRpt'); ?>"><a href="<?php echo base_url(); ?>admin/expense/expenseRpt"><i class="fa fa-angle-double-right"></i> <?php echo "Expence RPT";//$this->lang->line('search_expense'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('expense_head', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('expenseshead/index'); ?>"><a href="<?php echo base_url(); ?>admin/expensehead"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('expense_head'); ?></a></li>
                                        <?php } ?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }



                        if ($this->module_lib->hasActive('student_attendance')) {
                            if (($this->rbac->hasPrivilege('student_attendance', 'can_view') ||
                             $this->rbac->hasPrivilege('student_attendance_report', 'can_view') ||
                              $this->rbac->hasPrivilege('attendance_report', 'can_view'))) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Attendance'); ?>">
                                    <a href="#">
                                        <i class="fa fa-calendar-check-o"></i> <span><?php echo $this->lang->line('attendance'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('student_attendance', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('stuattendence/index'); ?>"><a href="<?php echo base_url(); ?>admin/stuattendence"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student_attendance'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('attendance_by_date', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('stuattendence/attendenceReport'); ?>"><a href="<?php echo base_url(); ?>admin/stuattendence/attendencereport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('attendance_by_date'); ?></a></li>
                                        <?php } if ($this->rbac->hasPrivilege('student_attendance_report', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('stuattendence/classattendencereport'); ?>"><a href="<?php echo base_url(); ?>admin/stuattendence/classattendencereport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('attendance_report'); ?></a></li>
                                        <?php } ?>
                                        <?php if ($this->rbac->hasPrivilege('student_attendance', 'can_view')) { ?>
                                            <!-- <li class="<?php echo set_Submenu('stuattendence/half_yearly_attendance'); ?>"><a href="<?php echo base_url(); ?>admin/stuattendence/half_yearly_attendance"><i class="fa fa-angle-double-right"></i> <?php echo "Exam Attendance";  ?></a></li> -->
                                            <?php
                                        }?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }
                        if ($this->module_lib->hasActive('examination')) {
                            if (($this->rbac->hasPrivilege('exam', 'can_view') ||
                             $this->rbac->hasPrivilege('exam_schedule', 'can_view') ||
                              $this->rbac->hasPrivilege('marks_register', 'can_view') ||
                               $this->rbac->hasPrivilege('marks_grade', 'can_view'))) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Examinations'); ?>">
                                    <a href="#">
                                        <i class="fa fa-map-o"></i> <span><?php echo $this->lang->line('examinations'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('exam', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('exam/index'); ?>"><a href="<?php echo base_url(); ?>admin/exam"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('exam_list'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('exam_schedule', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('examschedule/index'); ?>"><a href="<?php echo base_url(); ?>admin/examschedule"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('exam_schedule'); ?></a></li>
                                            <?php
                                        }

                                       if ($this->rbac->hasPrivilege('exam_schedule', 'can_view')) {
                                            ?>
                                            <!-- <li class="<?php echo set_Submenu('examschedule/searchforAdmitcard'); ?>"><a href="<?php echo base_url(); ?>student/searchforAdmitcard"><i class="fa fa-angle-double-right"></i> <?php echo "Print Admit Card"; ?></a></li> -->
                                            <?php
                                        }


                                        if ($this->rbac->hasPrivilege('marks_register', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('mark/index'); ?>"><a href="<?php echo base_url(); ?>admin/mark"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('marks_register'); ?></a></li>


                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('exam', 'can_view')) { ?>
                                            <!-- <li class="<?php echo set_Submenu('exam/physical_education_grade'); ?>"><a "" admin/mark/physical_education_grade"><i class="fa fa-angle-double-right"></i> <?php echo "PH.Edu Grading Marks 9"; ?></a></li> -->
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('marks_register', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('mark/activity_create'); ?>"><a href="<?php echo base_url(); ?>admin/mark/activity_create"><i class="fa fa-angle-double-right"></i> <?php echo "Grading Marks Entry";//$this->lang->line('marks_register'); ?></a></li>
                                            <?php
                                        }


                                        if ($this->rbac->hasPrivilege('marks_register', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('mark/half_yearly_teacher_remarks'); ?>"><a href="<?php echo base_url(); ?>admin/mark/half_yearly_teacher_remarks"><i class="fa fa-angle-double-right"></i> <?php echo "Teacher Remarks";//$this->lang->line('exam_list'); ?></a></li>
                                            <?php
                                        }



                                        if ($this->rbac->hasPrivilege('exam', 'can_view')) { ?>
                                            <!-- <li class="<?php echo set_Submenu('mark/final_exam_10'); ?>"><a "" admin/mark/final_exam_10"><i class="fa fa-angle-double-right"></i> <?php echo "Pre Board Class 10";//$this->lang->line('exam_list'); ?></a></li> -->
                                            <?php
                                        }


                                        if ($this->rbac->hasPrivilege('marks_grade', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('grade/index'); ?>"><a href="<?php echo base_url(); ?>admin/grade"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('marks_grade'); ?></a></li> <?php } ?>

                                    </ul>
                                </li>
                                <?php
                            }
                        }



                         if ($this->module_lib->hasActive('certificate')) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Digital Content'); ?>">
                                    <a href="#">
                                        <i class="fa fa-map-o"></i> <span><?php echo "Digital Content"; ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('marks_register', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('timetable/chapter'); ?>"><a href="<?php echo base_url(); ?>admin/timetable/chapter_create"><i class="fa fa-angle-double-right"></i> <?php echo "Chapter"; ?></a></li>
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('marks_register', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('timetable/digital_content'); ?>"><a href="<?php echo base_url(); ?>admin/timetable/digital_content"><i class="fa fa-angle-double-right"></i> <?php echo "Digital Content"; ?></a></li>
                                            <?php
                                        }
                                            ?>


                                    </ul>
                                </li>
                                <?php
                         }

                                if (($this->rbac->hasPrivilege('exam', 'can_view') ))

                                                        {
                                                           ?>
                                                           <li class="treeview <?php echo set_Topmenu('HLY_result'); ?>">
                                                               <a href="#">
                                                                   <i class="fa fa-trophy"></i> <span><?php echo "Reportcard"; ?></span> <i class="fa fa-angle-left pull-right"></i>
                                                               </a>
                                                               <ul class="treeview-menu">
                                                                   <?php if ($this->rbac->hasPrivilege('exam', 'can_view')) { ?>
                                                                       <li class="<?php echo set_Submenu('HLY_result/euro'); ?>"><a href="<?php echo base_url(); ?>admin/mark/half_yearly_exam_euro"><i class="fa fa-angle-double-right"></i> <?php echo "Euro Result"; ?></a></li>
                                                                       <?php
                                                                   }
                                                                   if ($this->rbac->hasPrivilege('exam', 'can_view')) {
                                                                       ?>
                                                                       <li class="<?php echo set_Submenu('HLY_result/1_to_5'); ?>"><a href="<?php echo base_url(); ?>admin/mark/half_yearly_exam_1to5"><i class="fa fa-angle-double-right"></i> <?php echo "1 To 5 Result"; ?></a></li>

                                                                      <?php }

                                                                      if ($this->rbac->hasPrivilege('exam', 'can_view')) {
                                                                          ?>
                                                                          <li class="<?php echo set_Submenu('HLY_result/6_to_8'); ?>"><a href="<?php echo base_url(); ?>admin/mark/half_yearly_exam_6to8"><i class="fa fa-angle-double-right"></i> <?php echo "6 To 8 Result"; ?></a></li>

                                                                         <?php }

                                                                   if ($this->rbac->hasPrivilege('exam', 'can_view')) {
                                                                       ?>
                                                                       <li class="<?php echo set_Submenu('HLY_result/9_to_10'); ?>"><a href="<?php echo base_url(); ?>admin/mark/half_yearly_exam_9to10"><i class="fa fa-angle-double-right"></i> <?php echo "9 To 10 Result"; ?></a></li>

                                                                      <?php }

                                                                    if ($this->rbac->hasPrivilege('exam', 'can_view')) {
                                                                        ?>
                                                                        <li class="<?php echo set_Submenu('HLY_result/11_to_12'); ?>"><a href="<?php echo base_url(); ?>admin/mark/half_yearly_exam_11to12"><i class="fa fa-angle-double-right"></i> <?php echo "11 To 12 Result"; ?></a></li>

                                                                       <?php }

                                                                      ?>
                                                               </ul>
                                                           </li>
                                                           <?php
                                                       }

                            $login_role = array_keys(session_get('admin')['roles']);
                            if($login_role[0]!=="Teacher")
                            {
                                if (($this->rbac->hasPrivilege('exam', 'can_view') ||
                                 $this->rbac->hasPrivilege('exam_schedule', 'can_view') ||
                                  $this->rbac->hasPrivilege('marks_register', 'can_view') ||
                                   $this->rbac->hasPrivilege('marks_grade', 'can_view'))) {
                                    ?>
                                    <li class="treeview <?php echo set_Topmenu('Teacherperformance'); ?>">
                                        <a href="#">
                                            <i class="fa fa-map-o"></i> <span><?php echo "Teacher Performance"; ?></span> <i class="fa fa-angle-left pull-right"></i>
                                        </a>
                                        <ul class="treeview-menu">
                                            <?php if ($this->rbac->hasPrivilege('exam', 'can_view')) { ?>
                                                <li class="<?php echo set_Submenu('Teacherperformance/halfyerly'); ?>"><a href="<?php echo base_url(); ?>admin/mark/teacher_report_card"><i class="fa fa-angle-double-right"></i> <?php echo "Teacher Performance"; ?></a></li>
                                                <?php
                                            }
                                            if ($this->rbac->hasPrivilege('exam_schedule', 'can_view')) {
                                                ?>
                                                <!-- <li class="<?php echo set_Submenu('Teacherperformance/annual'); ?>"><a href="<?php echo base_url(); ?>admin/mark/teacher_report_card_annual"><i class="fa fa-angle-double-right"></i> <?php echo "Annual Performance"; ?></a></li> -->

                                               <?php } ?>

                                        </ul>
                                    </li>
                                    <?php
                                }
                            }  




                        if ($this->module_lib->hasActive('human_resource')) {
                            if (($this->rbac->hasPrivilege('staff', 'can_view') ||
                             $this->rbac->hasPrivilege('staff_attendance', 'can_view') ||
                              $this->rbac->hasPrivilege('staff_attendance_report', 'can_view') ||
                               $this->rbac->hasPrivilege('staff_payroll', 'can_view') ||
                                $this->rbac->hasPrivilege('payroll_report', 'can_view'))) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('HR'); ?>">
                                    <a href="#">
                                        <i class="fa fa-sitemap"></i> <span><?php echo $this->lang->line('human_resource'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('staff', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('admin/staff'); ?>"><a href="<?php echo base_url(); ?>admin/staff"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('staff_directory'); ?></a></li>

                                            <!--<li class="<?php echo set_Submenu('admin/staff/advance_salery'); ?>"><a "" admin/staff/advance_salery"><i class="fa fa-angle-double-right"></i> <?php echo "Advance salery"; ?></a></li>-->

                                            <?php
                                        }

                     if ($this->rbac->hasPrivilege('staff_attendance', 'can_view')) {
                                            ?>


                                           <li class="<?php echo set_Submenu('admin/users/staff/logindetailreport'); ?>">
    <a href="<?php echo base_url(); ?>admin/users/stafflogindetailreport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('staff'); ?> <?php echo $this->lang->line('login_credential'); ?></a></li>
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('staff_attendance', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/staffattendance'); ?>"><a href="<?php echo base_url(); ?>admin/staffattendance"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('staff_attendance'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('staff_attendance_report', 'can_view')) {
                                            ?>

                                            <li class="<?php echo set_Submenu('admin/staffattendance/attendancereport'); ?>"><a href="<?php echo base_url(); ?>admin/staffattendance/attendancereport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('staff_attendance_report'); ?></a></li>
                                            <?php
                                        }


                                        if ($this->rbac->hasPrivilege('approve_leave_request', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/leaverequest/leaverequest'); ?>"><a href="<?php echo base_url(); ?>admin/leaverequest/leaverequest"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('approve_leave_request'); ?></a></li>

                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('apply_leave', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/staff/leaverequest'); ?>"><a href="<?php echo base_url(); ?>admin/staff/leaverequest"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('apply_leave'); ?></a></li>
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('apply_leave', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/staffattendance/my_attendance'); ?>"><a href="<?php echo base_url(); ?>admin/staffattendance/my_attendance"><i class="fa fa-angle-double-right"></i> <?php echo "My Attendance"; ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('leave_types', 'can_view')) {
                                            ?>

                                            <li class="<?php echo set_Submenu('admin/leavetypes'); ?>"><a href="<?php echo base_url(); ?>admin/leavetypes"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('leave_type'); ?></a></li>

                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('department', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/department/department'); ?>"><a href="<?php echo base_url(); ?>admin/department/department"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('department'); ?></a></li>

                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('designation', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/designation/designation'); ?>"><a href="<?php echo base_url(); ?>admin/designation/designation"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('designation'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('disable_staff', 'can_view')) {
                                            ?>

                                            <li class="<?php echo set_Submenu('admin/staff/disablestafflist'); ?>"><a href="<?php echo base_url(); ?>admin/staff/disablestafflist"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('disabled_staff'); ?></a></li>
                                        <?php } ?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }
                        if($this->module_lib->hasActive('homework'))
                        {
                              if (($this->rbac->hasPrivilege('homework', 'can_view') ||   $this->rbac->hasPrivilege('homework_evaluation', 'can_view') ||
                              $this->rbac->hasPrivilege('homework_report', 'can_view'))) {
                                ?>
                                  <li class = "treeview <?php echo set_Topmenu('Homework'); ?>">
                                    <a href = "#">
                                        <i class = "fa fa-bullhorn"></i> <span><?php echo $this->lang->line('homework');
                                ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('homework', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('homework/index'); ?>"><a href="<?php echo base_url(); ?>homework/index"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('homework'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('homework_report', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('homework/evaluation_report'); ?>"><a href="<?php echo base_url(); ?>homework/evaluation_report"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('homework_report'); ?></a></li>
                                            <?php
                                        }
                                           
                                          ?>
                                    </ul>
                                </li>
                       <?php } } 
                        if ($this->module_lib->hasActive('communicate')) {
                            if (($this->rbac->hasPrivilege('notice_board', 'can_view') ||
                             $this->rbac->hasPrivilege('email_sms', 'can_view') ||
                              $this->rbac->hasPrivilege('email_sms_log', 'can_view'))) {
                                ?>
                                <li class = "treeview <?php echo set_Topmenu('Communicate'); ?>">
                                    <a href = "#">
                                        <i class = "fa fa-bullhorn"></i> <span><?php echo $this->lang->line('communicate');
                                ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('notice_board', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('notification/index'); ?>"><a href="<?php echo base_url(); ?>admin/notification"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('notice_board'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('email_sms', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('notification/add'); ?>"><a href="<?php echo base_url(); ?>admin/notification/add"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('send_message'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('email_sms', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('mailsms/compose'); ?>"><a href="<?php echo base_url(); ?>admin/mailsms/compose"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('send_email_/_sms'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('email_sms_log', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('mailsms/index'); ?>"><a href="<?php echo base_url(); ?>admin/mailsms/index"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('email_/_sms_log'); ?></a></li>
                                        <?php } ?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }
                        if ($this->module_lib->hasActive('download_center')) {
                            if (($this->rbac->hasPrivilege('upload_content', 'can_view'))) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Download Center'); ?>">
                                    <a href="#">
                                        <i class="fa fa-download"></i> <span><?php echo $this->lang->line('download_center'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('upload_content', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('admin/content'); ?>"><a href="<?php echo base_url(); ?>admin/content"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('upload_content'); ?></a></li>
                                            <!-- <li class="<?php echo set_Submenu('admin/content/upload_tc'); ?>"><a "" admin/content/upload_tc"><i class="fa fa-angle-double-right"></i> <?php echo "Upload TC"; ?></a></li> -->
                                        <?php } ?>
                                       <li class="<?php echo set_Submenu('content/assignment'); ?>"><a href="<?php echo base_url(); ?>admin/content/assignment"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('assignments'); ?></a></li>
                                        <li class="<?php echo set_Submenu('content/studymaterial'); ?>"><a href="<?php echo base_url(); ?>admin/content/studymaterial"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('study_material'); ?></a></li>
                                        <li class="<?php echo set_Submenu('content/syllabus'); ?>"><a href="<?php echo base_url(); ?>admin/content/syllabus"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('syllabus'); ?></a></li>
                                        <li class="<?php echo set_Submenu('content/other'); ?>"><a href="<?php echo base_url(); ?>admin/content/other"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('other_downloads'); ?></a></li>
                                    </ul>
                                </li>
                                <?php
                            }
                        }


                        if ($this->module_lib->hasActive('transport')) {
                            if (($this->rbac->hasPrivilege('routes', 'can_view') ||
                             $this->rbac->hasPrivilege('vehicle', 'can_view') ||
                              $this->rbac->hasPrivilege('assign_vehicle', 'can_view') ||
                               $this->rbac->hasPrivilege('assign_vehicle', 'can_view'))) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Transport'); ?>">
                                    <a href="#">
                                        <i class="fa fa-bus"></i> <span><?php echo $this->lang->line('transport'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('routes', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('route/index'); ?>"><a href="<?php echo base_url(); ?>admin/route"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('routes'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('vehicle', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('vehicle/index'); ?>"><a href="<?php echo base_url(); ?>admin/vehicle"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('vehicles'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('assign_vehicle', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('vehroute/index'); ?>"><a href="<?php echo base_url(); ?>admin/vehroute"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('assign_vehicle'); ?></a></li>
                                            <?php
                                        }
                                        if ($this->rbac->hasPrivilege('student_transport_report', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/route/studenttransportdetails'); ?>"><a href="<?php echo base_url(); ?>admin/route/studenttransportdetails"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student_transport_report'); ?></a></li>
                                        <?php } ?>


                                    </ul>
                                </li>


                                <?php
                            }
                        }

                        if ($this->module_lib->hasActive('library')) {
                            if (($this->rbac->hasPrivilege('books', 'can_view') ||
                             $this->rbac->hasPrivilege('books', 'can_add') ||
                            $this->rbac->hasPrivilege('issue_return_student', 'can_view') ||
                                 $this->rbac->hasPrivilege('add_staff_member', 'can_view') ||
                                  $this->rbac->hasPrivilege('add_student', 'can_view')
                             )) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Library'); ?>">
                                    <a href="#">
                                        <i class="fa fa-book"></i> <span><?php echo $this->lang->line('library'); ?> Management</span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php if ($this->rbac->hasPrivilege('books', 'can_add')) { ?>
                                            <li class="<?php echo set_Submenu('book/index'); ?>"><a href="<?php echo base_url(); ?>admin/book"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('add_book'); ?></a></li>
                                        <?php } if ($this->rbac->hasPrivilege('books', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('book/getall'); ?>">
                                                <a href="<?php echo base_url(); ?>admin/book/getall"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('book_list'); ?></a></li>
                                        <?php } if ($this->rbac->hasPrivilege('issue_return_student', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('member/index'); ?>"><a href="<?php echo base_url(); ?>admin/member"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('issue_return'); ?></a></li>
                                        <?php } ?>
                                        <?php if ($this->rbac->hasPrivilege('add_student', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('member/student'); ?>"><a href="<?php echo base_url(); ?>admin/member/student"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('add_student'); ?></a></li>
                                        <?php } ?>
                                        <?php if ($this->rbac->hasPrivilege('add_staff_member', 'can_view')) { ?>
                                            <li class="<?php echo set_Submenu('member/teacher'); ?>"><a href="<?php echo base_url(); ?>admin/member/teacher"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('add_staff_member'); ?></a></li>
                                        <?php } ?>


                                    </ul>
                                </li>
                                <?php
                            }
                        }

                        if ($this->module_lib->hasActive('certificate')) {
                            if (($this->rbac->hasPrivilege('student_certificate', 'can_view') ||
                             $this->rbac->hasPrivilege('generate_certificate', 'can_view') ||
                              $this->rbac->hasPrivilege('student_id_card', 'can_view') ||
                               $this->rbac->hasPrivilege('generate_id_card', 'can_view'))) {
                                ?>


                                <li class="treeview <?php echo set_Topmenu('Certificate'); ?>">
                                    <a href="">
                                        <i class="fa fa-newspaper-o"></i> <span><?php echo $this->lang->line('certificate'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('student_certificate', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/certificate'); ?>"><a href="<?php echo base_url(); ?>admin/certificate"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('certificate'); ?></a></li>
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('generate_certificate', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/generatecertificate'); ?>"><a href="<?php echo base_url(); ?>admin/generatecertificate"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('generate'); ?> <?php echo $this->lang->line('certificate'); ?></a></li>
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('student_id_card', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/studentidcard'); ?>"><a href="<?php echo base_url('admin/studentidcard/'); ?>"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('icard'); ?></a></li>
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('generate_id_card', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/generateidcard'); ?>"><a href="<?php echo base_url('admin/generateidcard/'); ?>"><i class="fa fa-angle-double-right"></i><?php echo $this->lang->line('generate'); ?> <?php echo $this->lang->line('icard'); ?></a></li>




                                              <!--<li class="<?php echo set_Submenu('student/searchforidcard'); ?>"><a "" student/searchforidcard"><i class="fa fa-angle-double-right"></i> <?php echo "Print Id Card"; ?></a></li>
                                            -->

                                              <li class="<?php echo set_Submenu('student/searchforcharactercertificate'); ?>"><a href="<?php echo base_url(); ?>student/searchforcharactercertificate"><i class="fa fa-angle-double-right"></i> <?php echo "Print Character Cert."; ?></a></li>
                                        <?php } ?>


                                    </ul>
                                </li>
                                <?php
                            }
                        }

                        if ($this->module_lib->hasActive('reports')) {
                            if (($this->rbac->hasPrivilege('transaction_report', 'can_view') ||
                             $this->rbac->hasPrivilege('user_log', 'can_view') )) {
                                ?>
                                <li class="treeview <?php echo set_Topmenu('Reports'); ?>">
                                    <a href="#">
                                        <i class="fa fa-line-chart"></i> <span><?php echo $this->lang->line('reports'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
<?php if ($this->rbac->hasPrivilege('student_report', 'can_view')) {
                                            ?>
                                        <!-- <li class="<?php echo set_Submenu('student/studentreport'); ?>"><a href="<?php echo base_url(); ?>student/studentreport"><i class="fa fa-angle-double-right"></i>
                                                <?php echo $this->lang->line('student_report'); ?></a></li> -->

                                        <?php }


                                        if ($this->rbac->hasPrivilege('student_login_credential', 'can_view')) {
                                            ?>

                                            <li class="<?php echo set_Submenu('admin/users/logindetailreport'); ?>"><a href="<?php echo base_url(); ?>admin/users/logindetailreport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student'); ?> <?php echo $this->lang->line('login_credential'); ?></a></li>

                                         <?php
                                        }


                                        if ($this->rbac->hasPrivilege('fees_statement', 'can_view')) {
                                            ?>
                                        <li class="<?php echo set_Submenu('reportbyname/index'); ?>"><a href="<?php echo base_url(); ?>admin/feesforward/fee_colection_rpt"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('fees_statement'); ?></a></li>
<?php
                                        }


                                        if ($this->rbac->hasPrivilege('balance_fees_report', 'can_view')) {
                                            ?>

                                        <li class="<?php echo set_Submenu('transaction/studentacademicreport'); ?>"><a href="<?php echo base_url(); ?>admin/feesforward/generate_demand"><i class="fa fa-angle-double-right"></i>
                                                <?php echo $this->lang->line('balance_fees_report'); ?></a></li>

                                        <?php }
                                        if ($this->rbac->hasPrivilege('transaction_report', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('transaction/searchtransaction'); ?>"> <a href="<?php echo base_url(); ?>admin/transaction/searchtransaction"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('transaction_report'); ?></a></li>
                                              <li class="<?php echo set_Submenu('transaction/search_headwise_transaction'); ?>"> <a href="<?php echo base_url(); ?>admin/transaction/search_headwise_transaction"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('transaction_report')."<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Head Wise"; ?></a></li>
                                       <?php }
                                        if ($this->rbac->hasPrivilege('attendance_report', 'can_view')) {
                                            ?>
                                        <li class="<?php echo set_Submenu('stuattendence/classattendencereport'); ?>"><a href="<?php echo base_url(); ?>admin/stuattendence/classattendencereport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('attendance_report'); ?></a></li>
                                        <?php }



                                        if ($this->rbac->hasPrivilege('staff_attendance_report', 'can_view')) {
                                            ?>

                                            <li class="<?php echo set_Submenu('admin/staffattendance/attendancereport'); ?>"><a href="<?php echo base_url(); ?>admin/staffattendance/attendancereport"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('staff_attendance_report'); ?></a></li>
                                            <?php
                                        }





                                        if ($this->rbac->hasPrivilege('student_transport_report', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/route/studenttransportdetails'); ?>"><a href="<?php echo base_url(); ?>admin/route/studenttransportdetails"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('student_transport_report'); ?></a></li>
                                            <?php
                                        }

                                        if ($this->rbac->hasPrivilege('user_log', 'can_view')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('userlog/index'); ?>"><a href="<?php echo base_url(); ?>admin/userlog"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('user_log'); ?></a></li>
                                        <?php }
                                        ?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }


                        if ($this->module_lib->hasActive('system_settings')) {
                            if (($this->rbac->hasPrivilege('general_setting', 'can_edit') ||
                             $this->rbac->hasPrivilege('session_setting', 'can_view') ||
                              $this->rbac->hasPrivilege('notification_setting', 'can_edit') ||
                               $this->rbac->hasPrivilege('sms_setting', 'can_edit') ||
                                $this->rbac->hasPrivilege('email_setting', 'can_edit') ||
                                 $this->rbac->hasPrivilege('payment_methods', 'can_edit') ||
                                  $this->rbac->hasPrivilege('languages', 'can_view') ||
                                   $this->rbac->hasPrivilege('languages', 'can_add') ||
                                    $this->rbac->hasPrivilege('backup_restore', 'can_view') ||
                                     $this->rbac->hasPrivilege('front_cms_setting', 'can_edit'))) {
                                ?>

                                <li class="treeview <?php echo set_Topmenu('System Settings'); ?>">
                                    <a href="#">
                                        <i class="fa fa-gears"></i> <span><?php echo $this->lang->line('system_settings'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                    </a>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('general_setting', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('sessions/index'); ?>"><a href="<?php echo base_url(); ?>sessions"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('session'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('session_setting', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('schsettings/index'); ?>"><a href="<?php echo base_url(); ?>schsettings"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('general_settings'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('roles', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/roles'); ?>"><a href="<?php echo base_url(); ?>admin/roles"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('roles_permissions'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('email_setting', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('emailconfig/index'); ?>"><a href="<?php echo base_url(); ?>Emailconfig"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('email_setting'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('payment_methods', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/paymentsettings'); ?>"><a href="<?php echo base_url(); ?>admin/paymentsettings"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('payment_methods'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('languages', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/language'); ?>"><a href="<?php echo base_url(); ?>admin/language"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('languages'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('module_manage', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/module'); ?>"><a href="<?php echo base_url(); ?>admin/module"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('module_manage'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                    <ul class="treeview-menu">
                                        <?php
                                        if ($this->rbac->hasPrivilege('front_cms_setting', 'can_edit')) {
                                            ?>
                                            <li class="<?php echo set_Submenu('admin/frontcms'); ?>"><a href="<?php echo base_url(); ?>admin/frontcms"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('front_cms_setting'); ?></a></li>
                                            <?php
                                        }

                                        ?>
                                    </ul>
                                </li>
                                <?php
                            }
                        }

                        ?>


                    </ul>
                </section>
            </aside>

            <style>
			.slimScrollBar{
				display:block;}
			</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize - open active menu on page load
    $('.treeview.active').addClass('menu-open');
    $('.treeview.active').find('.treeview-menu').show();
    
    // Handle menu clicks - single click to open/close
    $('.sidebar-menu').on('click', '.treeview > a', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var $parentLi = $(this).parent();
        var $submenu = $parentLi.find('.treeview-menu');
        var isActive = $parentLi.hasClass('menu-open');
        
        // Close all other menus
        $('.treeview').not($parentLi).removeClass('menu-open');
        $('.treeview-menu').not($submenu).slideUp();
        
        // Toggle current menu
        if (!isActive) {
            $parentLi.addClass('menu-open');
            $submenu.slideDown();
        } else {
            $parentLi.removeClass('menu-open');
            $submenu.slideUp();
        }
    });
    
    // Handle direct links (non-treeview items)
    $('.sidebar-menu li:not(.treeview) > a').on('click', function(e) {
        // Allow normal link behavior
    });
});
</script>
<style>
/* Ensure treeview menus are hidden by default */
.treeview-menu {
    display: none;
}

/* Show menus when parent has menu-open class */
.treeview.menu-open > .treeview-menu {
    display: block;
}

/* Rotate caret when menu is open */
.treeview.menu-open > a > .fa-angle-left {
    transform: rotate(-90deg);
    transition: transform 0.2s ease;
}

/* Add some visual feedback */
.treeview > a {
    cursor: pointer;
}
.treeview > a:hover {
    background: rgba(255,255,255,0.1);
}
</style>