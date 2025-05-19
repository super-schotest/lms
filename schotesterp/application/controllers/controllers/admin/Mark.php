<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mark extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->helper('file');
        $this->lang->load('message', 'englishold');
        $this->load->library('smsgateway');
        $this->load->library('mailsmsconf');
    }

    function index() {
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'mark/index');
        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Marks';
        $data['exam_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('exam_id', 'Exam', 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/mark/markList', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $feecategory_id = $this->input->post('feecategory_id');
            $exam_id = $this->input->post('exam_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $data['exam_id'] = $exam_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $examSchedule = $this->examschedule_model->getDetailbyClsandSection($class_id, $section_id, $exam_id);
            $studentList = $this->student_model->searchByClassSection($class_id, $section_id);

            $class_name = $this->student_model->get_class_name_by_id($class_id);
            $section_name = $this->student_model->get_section_name_by_id($section_id);
            $exam_name = $this->student_model->get_exam_name_by_id($exam_id);

            $data['class_name'] =   $class_name['class'];
            $data['section_name'] =   $section_name['section'];
            $data['exam_name'] = $exam_name['name'];

			/*echo "<pre>";
			print_r($studentList);
			echo "</pre>";die();*/
            $data['examSchedule'] = array();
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
                    $array['mobileno'] = $stu_value['mobileno'];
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
                        $student_exam_result = $this->examresult_model->get_result($ex_value['id'], $stu_value['id']);

                        if (empty($student_exam_result)) {

                        } else {
                            $exam_array['attendence'] = $student_exam_result->attendence;
                            $exam_array['get_marks'] = $student_exam_result->get_marks;
                            $exam_array['medical_leave'] = $student_exam_result->medical_leave;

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
            } else {
                $s = array('status' => 'no');
                $data['examSchedule'] = $s;
            }
            // echo "<pre>";
      			// print_r($data);
      			// echo "</pre>";die();
            $this->load->view('layout/header', $data);
            $this->load->view('admin/mark/markList', $data);
            $this->load->view('layout/footer', $data);
        }
    }

	 function print_marklist() {

	   //---------------------------uri data fetch-----------
	    $student_id =    $this->input->post('stu_id');
        $exm_id =    $this->input->post('exam_id');
		$data['exame_name']='Half yearly exam';
		//echo 'zxczxc'.$student_id;die();
	   //--------------------------------------------------
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'mark/marklist');
        //$student_id = $this->customlib->getStudentSessionUserID();
		 $setting_result = $this->setting_model->get();
        $data['settinglist'] = $setting_result;
        $student = $this->student_model->get($student_id);
        $class_id = $student['class_id'];
        $section_id = $student['section_id'];
        $data['title'] = 'Student Details';
        $gradeList = $this->grade_model->get();
        $data['gradeList'] = $gradeList;

        $data['examSchedule'] = array();


                $array = array();
                $x = array();
                $exam_id = $exm_id;
                $exam_subjects = $this->examschedule_model->getresultByStudentandExam($exam_id, $student['id']);
				//echo '<pre>';print_r( $exam_subjects); echo '</pre>';die();
                foreach ($exam_subjects as $key => $value) {
                    $exam_array = array();
                    $exam_array['exam_schedule_id'] = $value['exam_schedule_id'];
                    $exam_array['exam_id'] = $value['exam_id'];
                    $exam_array['full_marks'] = $value['full_marks'];
                    $exam_array['passing_marks'] = $value['passing_marks'];
                    $exam_array['exam_name'] = $value['name'];
                    $exam_array['exam_type'] = $value['type'];
                    $exam_array['attendence'] = $value['attendence'];
                    $exam_array['get_marks'] = $value['get_marks'];
                    $x[] = $exam_array;


                $array['exam_result'] = $x;
                $new_array[] = $array;

            $data['exam_result'] = $array['exam_result'];
			//echo '<pre>';print_r( $array['exam_result']); echo '<pre>';die();

        }
       $data['student'] = $student;
		//echo '<pre>';print_r( $data); echo '<pre>';die();
       $this->load->view('print/printReportCard', $data);
    }


    function print_multiple_marks() {

    //  print_r($this->input->post("option1"));die();

 	   //---------------------------uri data fetch-----------
 	    $student_id =    $this->input->post("option1");
      $mexam_id =    $this->input->post('exam_id');
      $mclass_id =    $this->input->post('class_id');
      $msection_id =    $this->input->post('section_id');
      $mexam_name= $this->input->post('exam_name');
      $exam_name = $this->student_model->get_exam_name_by_id($mexam_id);

      $class_name = $this->student_model->get_class_name_by_id($mclass_id);
      $section_name = $this->student_model->get_section_name_by_id($msection_id);
      $exam_name = $this->student_model->get_exam_name_by_id($mexam_id);

      $data['class_name'] =   $class_name['class'];
      $data['section_name'] =   $section_name['section'];
      $data['exam_name'] = $exam_name['name'];


      $data['exame_name'] = $exam_name['name'];

 		//echo 'zxczxc'.$student_id;die();
 	   //--------------------------------------------------
         $this->session->set_userdata('top_menu', 'Examinations');
         $this->session->set_userdata('sub_menu', 'mark/marklist');
         //$student_id = $this->customlib->getStudentSessionUserID();
 		     $setting_result = $this->setting_model->get();
         $data['settinglist'] = $setting_result;
         $gradeList = $this->grade_model->get();
         $data['gradeList'] = $gradeList;
         $data['title'] = 'Student Details';
         if(!empty($student_id))
   		   {

         $student = $this->student_model->get_selected_student($student_id);
         $print = array();

         foreach ($student as $key => $value) {
           $obj= new stdClass();
          // echo $value['id'];
           $class_id = $value['class_id'];
           $section_id = $value['section_id'];
           $data['examSchedule'] = array();
           $array = array();
           $x = array();
           $exam_id = $mexam_id;
           $exam_subjects = $this->examschedule_model->getresultByStudentandExam($exam_id, $value['id']);
           $obj->student_detail=$value;
           //echo '<pre>';print_r( $exam_subjects); echo '</pre>';die();
                  foreach ($exam_subjects as $key => $value2) {
                        $exam_array = array();
                        //$exam_array['student'] = $value;
                        $exam_array['exam_schedule_id'] = $value2['exam_schedule_id'];
                        $exam_array['exam_id'] = $value2['exam_id'];
                        $exam_array['full_marks'] = $value2['full_marks'];
                        $exam_array['passing_marks'] = $value2['passing_marks'];
                        $exam_array['exam_name'] = $value2['name'];
                        $exam_array['exam_type'] = $value2['type'];
                        $exam_array['attendence'] = $value2['attendence'];
                        $exam_array['medical_leave'] = $value2['medical_leave'];
                        $exam_array['get_marks'] = $value2['get_marks'];
                        $x[] = $exam_array;
                        $array['exam_result'] = $x;
                        $new_array[] = $array;
                        $data['exam_result'] = $array['exam_result'];
    			//echo '<pre>';print_r( $array['exam_result']); echo '<pre>';die();

            }
            $obj->exam_result=$array['exam_result'];
            $print[]=$obj;

          //  $data['exam_result']=$array['exam_result'];
            //$data['student'] = $value;
         }
          $data['print']=$print;
        // echo '<pre>';print_r($student); echo '<pre>';die();
         //   foreach ($print as $key => $value) {
         //
         //    foreach ($value->exam_result as $value)
         //    {
         //       echo '<pre>';print_r($value['exam_name']); echo '<pre>';
         //    }
         //   echo '<pre>';print_r($value); echo '<pre>';
         // }
         // die();



 	   	  //echo '<pre>';print_r($data); echo '<pre>';die();
        $this->load->view('print/printMultipleReportcardSlip', $data);
      }

     }


    function view($id) {
        $data['title'] = 'Mark List';
        $mark = $this->mark_model->get($id);
        $data['mark'] = $mark;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/mark/markShow', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id) {
        $data['title'] = 'Mark List';
        $this->mark_model->remove($id);
        redirect('admin/mark/index');
    }

    function create() {
		$result = $this->customlib->getUserData();
					/*echo "<pre>";
						//print_r($result);
						echo "</pre>";
						echo $result['role_id'];
						die();*/
		$roll=$result['role_id'];
		$staff_id=$result['id'];
		$subject_id_arr='';
		$subject_array = array();

		if($roll==2)
		{
			$subject_id_arr = $this->exam_model->get_subject_list($staff_id);
			foreach ($subject_id_arr as $subject_id) {
				$subject_array[] =$subject_id['subject_id'];

			}
			/*echo "<pre>";
						print_r($subject_array);
						echo "</pre>";
						//echo $result['role_id'];
						die();*/
		}

        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Schedule';
        $data['exam_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('exam_id', 'Exam', 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/mark/markCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $feecategory_id = $this->input->post('feecategory_id');
            $exam_id = $this->input->post('exam_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $data['exam_id'] = $exam_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $examSchedule = $this->examschedule_model->getDetailbyClsandSection($class_id, $section_id, $exam_id);
            $studentList = $this->student_model->searchByClassSection($class_id, $section_id);
            $data['examSchedule'] = array();
            if (!empty($examSchedule)) {
                $new_array = array();
                foreach ($studentList as $stu_key => $stu_value) {
                    $array = array();
                    $array['student_id'] = $stu_value['id'];
                    $array['admission_no'] = $stu_value['admission_no'];
                    $array['roll_no'] = $stu_value['roll_no'];
                    $array['firstname'] = $stu_value['firstname'];
                    $array['lastname'] = $stu_value['lastname'];
                    $array['dob'] = $stu_value['dob'];
                    $array['father_name'] = $stu_value['father_name'];
                    $x = array();

                    foreach ($examSchedule as $ex_key => $ex_value) {
						if($roll==2)
		                {
					if(in_array($ex_value['subject_id'],$subject_array))
					{

						/*echo "<pre>";
						print_r($ex_value);
						echo "</pre>";*/

                        $exam_array = array();
                        $exam_array['exam_schedule_id'] = $ex_value['id'];
                        $exam_array['exam_id'] = $ex_value['exam_id'];
                        $exam_array['full_marks'] = $ex_value['full_marks'];
                        $exam_array['passing_marks'] = $ex_value['passing_marks'];
                        $exam_array['exam_name'] = $ex_value['name'];
                        $exam_array['exam_type'] = $ex_value['type'];
                        $student_exam_result = $this->examresult_model->get_exam_result($ex_value['id'], $stu_value['id']);
                        $exam_array['attendence'] = $student_exam_result->attendence;
                        $exam_array['medical_leave'] = $student_exam_result->medical_leave;
                        $exam_array['get_marks'] = $student_exam_result->get_marks;
                        $x[] = $exam_array;

						}
					}
						else
						{
						/*echo "<pre>";
						print_r($ex_value);
						echo "</pre>";*/

                        $exam_array = array();
                        $exam_array['exam_schedule_id'] = $ex_value['id'];
                        $exam_array['exam_id'] = $ex_value['exam_id'];
                        $exam_array['full_marks'] = $ex_value['full_marks'];
                        $exam_array['passing_marks'] = $ex_value['passing_marks'];
                        $exam_array['exam_name'] = $ex_value['name'];
                        $exam_array['exam_type'] = $ex_value['type'];
                        $student_exam_result = $this->examresult_model->get_exam_result($ex_value['id'], $stu_value['id']);
                        // echo "<pre>";
                        // print_r($student_exam_result);
                        // echo "</pre>";
                        $exam_array['attendence'] = $student_exam_result->attendence;
                        $exam_array['medical_leave'] = $student_exam_result->medical_leave;
                        $exam_array['get_marks'] = $student_exam_result->get_marks;
                        $x[] = $exam_array;
					}
                    }
                    $array['exam_array'] = $x;
                    $new_array[] = $array;
                }
                $data['examSchedule'] = $new_array;
            }
            if ($this->input->post('save_exam') == "save_exam") {
                $ex_array = array();
                $exam_id = $this->input->post('exam_id');
                $student_array = $this->input->post('student');
                $exam_array = $this->input->post('exam_schedule');
                foreach ($student_array as $key => $student) {
                    foreach ($exam_array as $key => $exam) {
                        $record['get_marks'] = 0;
                        $record['attendence'] = "pre";
                        $record['medical_leave'] = "pre";
                        if ($this->input->post('student_absent' . $student . "_" . $exam) == "" and $this->input->post('student_medical' . $student . "_" . $exam) == "") {
                            $record['get_marks'] = $this->input->post('student_number' . $student . "_" . $exam);
                        } else {
                            $record['attendence'] = $this->input->post('student_absent' . $student . "_" . $exam);
                            $record['medical_leave'] = $this->input->post('student_medical' . $student . "_" . $exam);
                        }


                        $record['exam_schedule_id'] = $exam;
                        $record['student_id'] = $student;
                        $inserted_id = $this->examresult_model->add_exam_result($record);


                        if ($inserted_id) {
                            $ex_array[$student] = $exam_id;
                        }
                    }
                }
                if (!empty($ex_array)) {
                    $this->mailsmsconf->mailsms('exam_result', $ex_array, NULL, $exam_array);
                }

                redirect('admin/mark');
            }
            $this->load->view('layout/header', $data);
            $this->load->view('admin/mark/markCreate', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function edit($id) {
        $data['title'] = 'Edit Mark';
        $data['id'] = $id;
        $mark = $this->mark_model->get($id);
        $data['mark'] = $mark;
        $this->form_validation->set_rules('name', 'Mark', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/mark/markEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'name' => $this->input->post('name'),
                'note' => $this->input->post('note'),
            );
            $this->mark_model->add($data);
            $this->session->set_flashdata('msg', '<div mark="alert alert-success text-center">Employee details added to Database!!!</div>');
            redirect('admin/mark/index');
        }
    }

}

?>
