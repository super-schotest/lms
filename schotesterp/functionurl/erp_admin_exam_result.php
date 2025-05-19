<?php
require "connection_erp.php";

$school_id = $_REQUEST["school_id"];
//$school_id = 'F683412134';
$session_id = $_REQUEST["session_id"];
//$session_id = '11';
$exam_id = $_REQUEST["exam_id"];
//$exam_id = '1';
$class_id = $_REQUEST["class_id"];
//$class_id = '1';
$section_id = $_REQUEST["section_id"];
//$section_id = '1';

            
$exame_status='';
$response = array();

          $examSchedule = getDetailbyClsandSection($class_id, $section_id, $exam_id, $session_id);
		    mysqli_num_rows($examSchedule);
		   
		    $studentList = searchByClassSection($class_id, $section_id,$session_id);
			
			
			
			 if (!empty($examSchedule)) {
                $new_array = array();
                $data['examSchedule']['status'] = "yes";
                foreach ($studentList as $stu_key => $stu_value) {
                    $array = array();
                    $array['student_id'] = $stu_value['id'];
                    $array['roll_no'] = $stu_value['roll_no'];
                    $array['firstname'] = $stu_value['firstname'];
                    $array['lastname'] = $stu_value['lastname'];
                    $array['admission_no'] = $stu_value['admission_no'];
                    $array['dob'] = $stu_value['dob'];
                    $array['father_name'] = $stu_value['father_name'];
                    $x = array();
                    foreach ($examSchedule as $ex_key => $ex_value) {
                        $exam_array = array();
                        $exam_array['exam_schedule_id'] = $ex_value['id'];
                        $exam_array['exam_id'] = $ex_value['exam_id'];
                        $exam_array['full_marks'] = $ex_value['full_marks'];
                        $exam_array['passing_marks'] = $ex_value['passing_marks'];
                        $exam_array['exam_name'] = $ex_value['name'];
                        $exam_array['exam_type'] = $ex_value['type'];
                        $student_exam_result = get_result($ex_value['id'], $stu_value['id']);
					     mysqli_num_rows($student_exam_result );

                        if (empty($student_exam_result)) {
                            
                        } else {
							$row=mysqli_fetch_array($student_exam_result);
                            $exam_array['attendence'] = $row['attendence'];
                            $exam_array['get_marks'] = $row['get_marks'];
                        }
                        $x[] = $exam_array;
                    }
                    if (empty($x)) {
                        $data['examSchedule']['status'] = "no";
                    }
					
                    $array['exam_array'] = $x;
                    $new_array[] = $array;
                }

                $data['examSchedule']['result'] = $new_array;
            } 
			else {
                $s = array('status' => 'no');
                $data['examSchedule'] = $s;
            }
          
			  
			  
			                         foreach ($data['examSchedule']['result'] as $key => $student) {
                                                $total_marks = 0;
                                                $obtain_marks = "0";
                                                $result = "Pass";
												$per='';
												$grade='';
												 
											
											 
											 $stu_exam_id='';
											 	//echo  "asd".$ancor_tag;die();
												
												
                                                
                                                    if (!empty($student['exam_array'])) {
                                                        count($student['exam_array']);
                                                        $s = 0;
                                                        foreach ($student['exam_array'] as $key => $exam_schedule) {
                                                            $total_marks = (int)$total_marks + (int)$exam_schedule['full_marks'];
															$stu_exam_id=$exam_schedule['exam_id'];
                                                            
                                                                if (!isset($exam_schedule['attendence'])) {
                                                                    
                                                                    $result = "N/A";
                                                                } else {
                                                                    if ($exam_schedule['attendence'] == "pre") {
                                                                         $get_marks_student = $exam_schedule['get_marks'];
                                                                        $passing_marks_student = $exam_schedule['passing_marks'];
                                                                        if ($result == "Pass") {
                                                                            if ($get_marks_student < $passing_marks_student) {
                                                                                $result = "Fail";
                                                                            }
                                                                        }
                                                                        $obtain_marks = $obtain_marks + $exam_schedule['get_marks'];
                                                                    } else {
                                                                        $result = "Fail";
                                                                        $s++;
                                                                        ($exam_schedule['attendence']);
                                                                    }
                                                                }
                                                                
                                                        }
                                                        if ($s == count($student['exam_array'])) {
                                                            $obtain_marks = 0;
                                                        }
                                                           $per = $obtain_marks * 100 / $total_marks;
                                                            $per= number_format($per, 2, '.', '');
															$q="select * from grades where mark_from<='".$per."' and mark_upto >= '".$per."' ";
															$grade_row=mysqli_fetch_array(mysqli_query($con,$q));
															$grade=$grade_row['name'];
                                                          
                                                            
                                                            
                                                    } 
													
												array_push($response,
												array('student_name'=>$student['roll_no'].'-'.$student['firstname'] . " " . $student['lastname'],
												'grand_total'=>$obtain_marks."/".$total_marks,
												'exam_percent'=>$per,
												'exam_result'=>$result,
												'exam_grade'=>$grade

												));
                                                    
                                            }
											
											echo json_encode(array("erp_admin_exam_result_array"=>$response));
			  
			  
			
			
	//----------------------Model
	
	
	  function getDetailbyClsandSection($class_id, $section_id, $exam_id, $session_id) {
		require "connection_erp.php";  
        $query = "SELECT exam_schedules.*,subjects.name,subjects.type FROM exam_schedules,teacher_subjects,exams,class_sections,subjects WHERE exam_schedules.teacher_subject_id = teacher_subjects.id and exam_schedules.exam_id =exams.id and class_sections.id =teacher_subjects.class_section_id and teacher_subjects.subject_id=subjects.id and class_sections.class_id =" . $class_id . " and class_sections.section_id=" . $section_id . " and exam_id =" . $exam_id . " and exam_schedules.session_id='" . $session_id."'";
        
		return mysqli_query($con,$query);
    }
	
	
	
	
	  function searchByClassSection($class_id = null, $section_id = null,$session_id) {
		 require "connection_erp.php";   
		  $query="select a.* from  students a ,  student_session b where a.id=b.student_id and b.class_id='$class_id' and b.section_id='$section_id' and b.session_id='$session_id'";
		
		  return mysqli_query($con,$query);
      
    }
	
	  function get_result($exam_schedule_id = null, $student_id = null) {
		  require "connection_erp.php";   
		   $query="select * from exam_results where student_id='$student_id' and exam_schedule_id='$exam_schedule_id'";
          return mysqli_query($con,$query);
            
        }
    
?>