<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Timetable extends Admin_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model("classteacher_model");
    }

    function index() {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'timetable/index');
        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Marks';
        $data['exam_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        //    if(($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")){
        //  $data["classlist"] =   $this->customlib->getClassbyteacher($userdata["id"]);
        // }
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableList', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $result_subjects = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id);
            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $final_array = array();
            if (!empty($result_subjects)) {
                foreach ($result_subjects as $subject_k => $subject_v) {
                    $result_array = array();
                    foreach ($getDaysnameList as $day_key => $day_value) {
                        $where_array = array(
                            'teacher_subject_id' => $subject_v['id'],
                            'day_name' => $day_value
                        );
                        $result = $this->timetable_model->get($where_array);
                        if (!empty($result)) {
                            $obj = new stdClass();
                            $obj->status = "Yes";
                            $obj->start_time = $result[0]['start_time'];
                            $obj->end_time = $result[0]['end_time'];
                            $obj->room_no = $result[0]['room_no'];
                            $result_array[$day_value] = $obj;
                        } else {
                            $obj = new stdClass();
                            $obj->status = "No";
                            $obj->start_time = "N/A";
                            $obj->end_time = "N/A";
                            $obj->room_no = "N/A";
                            $result_array[$day_value] = $obj;
                        }
                    }
                    $final_array[$subject_v['name']] = $result_array;
                }
            }
            $data['result_array'] = $final_array;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableList', $data);
            $this->load->view('layout/footer', $data);
        }
    }


	function weekly() {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'timetable/weekly');
        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Class Time Tabel';
        $data['exam_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableListWeekly', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $result_subjects = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id);
            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $final_array = array();
            if (!empty($result_subjects)) {
                foreach ($result_subjects as $subject_k => $subject_v) {
                    $result_array = array();
                    foreach ($getDaysnameList as $day_key => $day_value) {
                        $where_array = array(
                            'teacher_subject_id' => $subject_v['id'],
                            'day_name' => $day_value
                        );
                        $result = $this->timetable_model->get($where_array);
                        if (!empty($result)) {
                            $obj = new stdClass();
                            $obj->status = "Yes";
                            $obj->start_time = $result[0]['start_time'];
                            $obj->end_time = $result[0]['end_time'];
                            $obj->room_no = $result[0]['room_no'];
							$obj->date = $result[0]['date'];
                            $result_array[$day_value] = $obj;
                        } else {
                            $obj = new stdClass();
                            $obj->status = "No";
                            $obj->start_time = "N/A";
                            $obj->end_time = "N/A";
                            $obj->room_no = "N/A";
							$obj->date = "No date";
                            $result_array[$day_value] = $obj;
                        }
                    }
                    $final_array[$subject_v['name']] = $result_array;
                }
            }
            $data['result_array'] = $final_array;
			/*echo "<pre>";
			print_r($final_array);
			echo "</pre>";die();*/
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableListWeekly', $data);
            $this->load->view('layout/footer', $data);
        }
    }


    function view($id) {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_view')) {
            access_denied();
        }
        $data['title'] = 'Mark List';
        $mark = $this->mark_model->get($id);
        $data['mark'] = $mark;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/timetable/timetableShow', $data);
        $this->load->view('layout/footer', $data);
    }

    function delete($id) {
        $data['title'] = 'Mark List';
        $this->mark_model->remove($id);
        redirect('admin/timetable/index');
    }

    function create() {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_add')) {
            access_denied();
        }
        $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Schedule';
        $data['subject_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get('', $classteacher = 'yes');
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $userdata = $this->customlib->getUserData();
        //   if(($userdata["role_id"] == 2) && ($userdata["class_teacher"] == "yes")){
        //  $data["classlist"] =   $this->customlib->getclassteacher($userdata["id"]);
        // }
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('subject_id', 'Subject', 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $feecategory_id = $this->input->post('feecategory_id');
            $subject_id = $this->input->post('subject_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $data['subject_id'] = $subject_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $array = array();
            $data['timetableSchedule'] = array();
            foreach ($getDaysnameList as $key => $value) {
                $where_array = array(
                    'teacher_subject_id' => $subject_id,
                    'day_name' => $value
                );
                $result = $this->timetable_model->get($where_array);
                if (empty($result)) {
                    $obj = new stdClass();
                    $obj->starting_time = "";
                    $obj->post_id = 0;
                    $obj->ending_time = "";
                    $obj->room_no = "";
                } else {
                    $obj = new stdClass();
                    $obj->starting_time = $result[0]['start_time'];
                    $obj->post_id = $result[0]['id'];
                    $obj->ending_time = $result[0]['end_time'];
                    $obj->room_no = $result[0]['room_no'];
                }
                $array[$value] = $obj;
            }
            $data['timetableSchedule'] = $array;
            if ($this->input->post('save_exam') == "save_exam") {
                $loop = $this->input->post('i');
                foreach ($loop as $key => $value) {
                    $data = array(
                        'day_name' => $value,
                        'teacher_subject_id' => $this->input->post('subject_id'),
                        'start_time' => $this->input->post('stime_' . $value),
                        'end_time' => $this->input->post('etime_' . $value),
                        'room_no' => $this->input->post('room_' . $value),
                        'id' => $this->input->post('edit_' . $value),
                    );
                    $this->timetable_model->add($data);
                }
                 $this->session->set_flashdata('msg', '<div class="alert alert-success">Time Table added Successfully</div>');
                redirect('admin/timetable/create');
            }
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableCreate', $data);
            $this->load->view('layout/footer', $data);
        }
    }


	 function weekly_create() {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_add')) {
            access_denied();
        }
         $session = $this->setting_model->getCurrentSession();
        $data['title'] = 'Exam Schedule';
        $data['subject_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('subject_id', 'Subject', 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableCreateWeekly', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $feecategory_id = $this->input->post('feecategory_id');
            $subject_id = $this->input->post('subject_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $data['subject_id'] = $subject_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $array = array();
            $data['timetableSchedule'] = array();
            foreach ($getDaysnameList as $key => $value) {
                $where_array = array(
                    'teacher_subject_id' => $subject_id,
                    'day_name' => $value
                );
                $result = $this->timetable_model->get($where_array);
                if (empty($result)) {
                    $obj = new stdClass();
                    $obj->starting_time = "";
                    $obj->post_id = 0;
                    $obj->ending_time = "";
                    $obj->room_no = "";
					$obj->date = "";
                } else {
                    $obj = new stdClass();
                    $obj->starting_time = $result[0]['start_time'];
                    $obj->post_id = $result[0]['id'];
                    $obj->ending_time = $result[0]['end_time'];
                    $obj->room_no = $result[0]['room_no'];
					$obj->date = $result[0]['date'];
                }
                $array[$value] = $obj;
            }
            $data['timetableSchedule'] = $array;
            if ($this->input->post('save_exam') == "save_exam") {
                $loop = $this->input->post('i');
                foreach ($loop as $key => $value) {
                    $data = array(
                        'day_name' => $value,
                        'teacher_subject_id' => $this->input->post('subject_id'),
                        'start_time' => $this->input->post('stime_' . $value),
                        'end_time' => $this->input->post('etime_' . $value),
                        'room_no' => $this->input->post('room_' . $value),
						'date' => $this->input->post('date_' . $value),
                        'id' => $this->input->post('edit_' . $value),
                    );
					/*echo "<pre>";
					print_r($data);
					echo "</pre>";die();*/
                    $this->timetable_model->add($data);
                }
                redirect('admin/timetable');
            }
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableCreateWeekly', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    function chapter_create() {

         $this->session->set_userdata('top_menu', 'Digital Content');
         $this->session->set_userdata('sub_menu', 'timetable/chapter');
          $session = $this->setting_model->getCurrentSession();
         $data['title'] = 'Chapter';
         $data['subject_id'] = "";
         $data['class_id'] = "";
         $data['section_id'] = "";
         $class = $this->class_model->get();
          $data['classlist'] = $class;
           $data['chapter_list'] = array();
        $chapterresult = $this->examschedule_model->chapter_list(); //add comment when you want to hide/show chapter list
         $data['chapter_list'] = $chapterresult;



         // echo "<pre>";
         // print_r($chapterresult);
         // echo "</pre>";die();

         $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
         // $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
         $this->form_validation->set_rules('subject_id', 'Subject', 'trim|required|xss_clean');

         $this->form_validation->set_rules(
								 'chapter_name', 'Chapter Name', array('required', 'trim',
						 array('name_exist', array($this->examschedule_model, 'check_unique_chapter'))
								 )
				 );
         if ($this->form_validation->run() == FALSE) {

             //echo validation_errors();
             // echo "<pre>";
             // print_r($chapterresult);
             // echo "</pre>";die();
             $this->load->view('layout/header', $data);
             $this->load->view('class/chapter_create', $data);
             $this->load->view('layout/footer', $data);
         } else {
             // echo "asas";die();
             $subject_id = $this->input->post('subject_id');
             $class_id = $this->input->post('class_id');
             $section_id = $this->input->post('section_id');
             $data['subject_id'] = $subject_id;
             $data['class_id'] = $class_id;
             $data['section_id'] = $section_id;

             $chapter_data = array(
                 'id' => 0,
                 'class_id' => $this->input->post('class_id'),
                 'section_id' => 2,
                 'subject_id' => $this->input->post('subject_id'),
                 'chapter_name' => $this->input->post('chapter_name'),
                 'date_time' => date("Y-m-d h:i:s"),
             );
             $this->timetable_model->add_chapter($chapter_data);

                 $class = $this->class_model->get();
                 $data['classlist'] = $class;
                           $data['classlist'] = $class;
        $chapterresult = $this->examschedule_model->chapter_list(); //remove comment when you want to hide/show chapter list
         $data['chapter_list'] = $chapterresult;
        // $data['chapter_list'] = array();
                 $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Chapter Added Successfully</div>');
                 redirect('admin/timetable/chapter_create');
                 $this->load->view('layout/header', $data);
                 $this->load->view('class/chapter_create', $data);
                 $this->load->view('layout/footer', $data);
                 }

             }


             function digital_content() {

                  $this->session->set_userdata('top_menu', 'Digital Content');
                  $this->session->set_userdata('sub_menu', 'timetable/digital_content');
                  $session = $this->setting_model->getCurrentSession();
                  $data['title'] = 'Chapter';
                  $data['subject_id'] = "";
                  $data['class_id'] = "";
                  $data['section_id'] = "";
                  $data['chapter'] = "";
                  $class = $this->class_model->get();
                  $data['classlist'] = $class;
                  $content_list = array();
                  $content_list = $this->examschedule_model->content_list();

                  $data['content_list'] = $content_list;
                    $userdata = $this->customlib->getUserData();

                  // echo "<pre>";
                  // print_r(  $data['content_list']);
                  // echo "</pre>";die();

                  $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
                  // $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
                  $this->form_validation->set_rules('subject_id', 'Subject', 'trim|required|xss_clean');
                  $this->form_validation->set_rules('chapter_id', 'Chapter', 'trim|required|xss_clean');
                  $this->form_validation->set_rules('topic_name', 'Topic Name', 'trim|required|xss_clean');
                  $this->form_validation->set_rules('video_link', 'Video Link', 'trim|required|xss_clean');

                 //  $this->form_validation->set_rules(
         					// 			 'chapter_name', 'Chapter Name', array('required', 'trim',
         					// 	 array('name_exist', array($this->examschedule_model, 'check_unique_chapter'))
         					// 			 )
         				 // );
                  if ($this->form_validation->run() == FALSE) {

                      //echo validation_errors();
                      // echo "<pre>";
                      // print_r($chapterresult);
                      // echo "</pre>";die();
                      $this->load->view('layout/header', $data);
                      $this->load->view('class/digital_content', $data);
                      $this->load->view('layout/footer', $data);
                  } else {
                      // echo "asas";die();
                      $subject_id = $this->input->post('subject_id');
                      $class_id = $this->input->post('class_id');
                      $section_id = $this->input->post('section_id');
                      $data['subject_id'] = $subject_id;
                      $data['class_id'] = $class_id;
                      $data['section_id'] = $section_id;



                      $chapter_data = array(
                          'id' => 0,
                          'class_id' => $this->input->post('class_id'),
                          'section_id' => 2,
                          'subject_id' => $this->input->post('subject_id'),
                          'chapter_id' => $this->input->post('chapter_id'),
                          'topic_name' => $this->input->post('topic_name'),
                          'teacher_id' => $userdata['id'],
                          'teacher_name' => $userdata['name']." " .$userdata['surname'],
                          'youtube_link' => $this->input->post('video_link'),
                          'date_time' => date("Y-m-d h:i:s"),
                      );
                      $this->timetable_model->add_content($chapter_data);
                       $content_list = array();
                      $class = $this->class_model->get();
                      $data['classlist'] = $class;
                      $content_list = $this->examschedule_model->content_list();

                      $data['content_list'] = $content_list;
                      $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Content Added Successfully</div>');
                      redirect('admin/timetable/digital_content');
                      $this->load->view('layout/header', $data);
                      $this->load->view('class/digital_content', $data);
                      $this->load->view('layout/footer', $data);
                      }

                      }



     function weeklyprint() {
      $record = $this->input->post('data');
	  $data['record']=$record;

		  $record_array = json_decode($record);
		  $temp_str= $record ;
		  $temp_str=substr($temp_str,0,-2);
		  $temp_str=substr($temp_str,2);
		  $temp_array=explode(',',$temp_str);
		  $temp_array_class_id=explode(':',$temp_array[0]);
		  $temp_array_section_id=explode(':',$temp_array[1]);

		   $session = $this->setting_model->getCurrentSession();

       //print_r($record_array);


           /* $class_id = $this->$record_array[0]->class_id;
            $section_id = $record_array[0]->section_id;*/
			 $class_id = trim($temp_array_class_id[1],'"');
            $section_id = trim($temp_array_section_id[1],'"');

            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;


			$c_nam= $this->teachersubject_model->get_class_name($class_id);
			$sec_name=$this->teachersubject_model->get_sec_name($section_id);

         $data['class_name'] = $c_nam[0]['class'];
          $data['section_name'] = $sec_name[0]['section'];



		  $result_subjects = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id);
            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $final_array = array();
            if (!empty($result_subjects)) {
                foreach ($result_subjects as $subject_k => $subject_v) {
                    $result_array = array();
                    foreach ($getDaysnameList as $day_key => $day_value) {
                        $where_array = array(
                            'teacher_subject_id' => $subject_v['id'],
                            'day_name' => $day_value
                        );
                        $result = $this->timetable_model->get($where_array);
                        if (!empty($result)) {
                            $obj = new stdClass();
                            $obj->status = "Yes";
                            $obj->start_time = $result[0]['start_time'];
                            $obj->end_time = $result[0]['end_time'];
                            $obj->room_no = $result[0]['room_no'];
							$obj->date = $result[0]['date'];
                            $result_array[$day_value] = $obj;
                        } else {
                            $obj = new stdClass();
                            $obj->status = "No";
                            $obj->start_time = "N/A";
                            $obj->end_time = "N/A";
                            $obj->room_no = "N/A";
							$obj->date = "No date";
                            $result_array[$day_value] = $obj;
                        }
                    }
                    $final_array[$subject_v['name']] = $result_array;
                }
            }
            $data['result_array'] = $final_array;






		/*echo "<pre>";
			print_r($record_array);
			echo "</pre>";die(); */
		//$data['record_array']=$record_array ;




           $this->load->view('admin/timetable/printyweeklytimetable', $data);
    }

    function edit($id) {
        if (!$this->rbac->hasPrivilege('class_timetable', 'can_edit')) {
            access_denied();
        }
        $data['title'] = 'Edit Mark';
        $data['id'] = $id;
        $mark = $this->mark_model->get($id);
        $data['mark'] = $mark;
        $this->form_validation->set_rules('name', 'Mark', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/timetableEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'id' => $id,
                'name' => $this->input->post('name'),
                'note' => $this->input->post('note'),
            );
            $this->mark_model->add($data);
            $this->session->set_flashdata('msg', '<div mark="alert alert-success text-center">Employee added successfully</div>');
            redirect('admin/timetable/index');
        }
    }

	//============================================  Old erp module==========================
	//============================================  Old erp module==========================
	//============================================  Old erp module==========================
	//============================================  Old erp module==========================
	//============================================  Old erp module==========================
	//============================================  Old erp module==========================

	 function early_planner() {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'timetable/early_planner');
        $session = $this->setting_model->getCurrentSession();

		$month='';
        $data['title'] = 'Class Timetable';
        $data['subject_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
		$data['month'] = "";
		$data['session'] = $session;
        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
		$this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
		$this->form_validation->set_rules('month', 'Month', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/earlytimetableList', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $subject_id = $this->input->post('subject_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
			$month= $this->input->post('month');
            $data['subject_id'] = $subject_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
			$data['month'] = $month;



            $result_subjects = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id);
			/*echo "<pre>";
			print_r($result_subjects);
			echo "</pre>";die();*/

            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;

             $where_array = array(
                    'teacher_subject_id' => $subject_id,
                    'month' => $month,
					'session' => $session
                );
			$result = $this->timetable_model->get_yearly($where_array);
			/*echo "<pre>";
			print_r($result);
			echo "</pre>";die();*/
            $data['result_array'] = $result;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/earlytimetableList', $data);
            $this->load->view('layout/footer', $data);
        }
    }



   function yearly_create() {

        $session = $this->setting_model->getCurrentSession();
		$month='';
        $data['title'] = 'Class Timetable';
        $data['subject_id'] = "";
        $data['class_id'] = "";
        $data['section_id'] = "";
		$data['month'] = "";
		$data['session'] = $session;

        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;
        $this->form_validation->set_rules('subject_id', 'Subject', 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', 'Class', 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', 'Section', 'trim|required|xss_clean');
		$this->form_validation->set_rules('month', 'Month', 'trim|required|xss_clean');
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/earlytimetableCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $feecategory_id = $this->input->post('feecategory_id');
            $subject_id = $this->input->post('subject_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
			$month= $this->input->post('month');
            $data['subject_id'] = $subject_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
			$data['month'] = $month;

			$current_year=date("Y");
	    	$days=cal_days_in_month(CAL_GREGORIAN,$month,$current_year);
			$data['days']=$days;

			//echo $days;die();



            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;
            $array = array();
            $data['timetableSchedule'] = array();

			    $where_array = array(
                    'teacher_subject_id' => $subject_id,
                    'month' => $month,
					'session' => $session
                );
			$result = $this->timetable_model->get_yearly($where_array);

			/*echo "<pre>";
			print_r($result);
			echo "</pre>";die();*/

            /*foreach ($getDaysnameList as $key => $value) {

                $result = $this->timetable_model->get($where_array);
                if (empty($result)) {
                    $obj = new stdClass();
                    $obj->starting_time = "";
                    $obj->post_id = 0;
                    $obj->ending_time = "";
                    $obj->room_no = "";
					$obj->date = "";
                } else {
                    $obj = new stdClass();
                    $obj->starting_time = $result[0]['start_time'];
                    $obj->post_id = $result[0]['id'];
                    $obj->ending_time = $result[0]['end_time'];
                    $obj->room_no = $result[0]['room_no'];
					$obj->date = $result[0]['date'];
                }
                $array[$value] = $obj;
            }*/
            $data['timetableSchedule'] = $result;
            if ($this->input->post('save_exam') == "save_exam") {
				$year = date("Y");
				$start_date = "01-".$month."-".$year;
				$start_time = strtotime($start_date);
                $loop = $this->input->post('i');

                foreach ($loop as $key => $value) {
					$mydate = date('Y-m-d', $start_time);

                      $data = array(
                        'day_name' => date('l', strtotime($mydate)),
                        'teacher_subject_id' => $this->input->post('subject_id'),
                        'start_time' => $this->input->post('stime_' . $value),
                        'end_time' => $this->input->post('etime_' . $value),
                        'room_no' => $this->input->post('room_' . $value),
						'date' => $this->input->post('hdate_' . $value),
						'month' => $this->input->post('month'),
						'session' => $session,
                        'id' => $this->input->post('edit_' . $value),
                    );

					$start_time=  $start_time+ 86400;
					/*echo "<pre>";
					print_r($data);
					echo "</pre>";die();*/
                    $this->timetable_model->earlyadd($data);
                }
                redirect('admin/timetable/early_planner');
            }
            $this->load->view('layout/header', $data);
            $this->load->view('admin/timetable/earlytimetableCreate', $data);
            $this->load->view('layout/footer', $data);
        }
    }

	 function early_planner_print() {

		$record = $this->input->post('data');

		 $record_array = json_decode($record);
		$data['record_array']=$record_array ;





        $session = $this->setting_model->getCurrentSession();

		$month='';
        $data['title'] = 'Class Timetable';


        $exam = $this->exam_model->get();
        $class = $this->class_model->get();
        $data['examlist'] = $exam;
        $data['classlist'] = $class;
        $feecategory = $this->feecategory_model->get();
        $data['feecategorylist'] = $feecategory;


            $subject_id = $record_array[0]->subject_id;
            $class_id = $record_array[0]->class_id;
            $section_id = $record_array[0]->section_id;
			$month= $record_array[0]->month;
            $data['subject_id'] = $subject_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
			$data['month'] = $month;
			$data['session'] = $session;

			$c_nam= $this->teachersubject_model->get_class_name($class_id);
			$sec_name=$this->teachersubject_model->get_sec_name($section_id);
			$sub_name=$this->teachersubject_model->get_sub_name($subject_id);

			$data['subject_name'] = $sub_name[0]['name'];
          $data['class_name'] = $c_nam[0]['class'];
          $data['section_name'] = $sec_name[0]['section'];


			if($month==4)$data['month_name']="April";
			if($month==5)$data['month_name']="May";
			if($month==6)$data['month_name']="June";
			if($month==7)$data['month_name']="July";
			if($month==8)$data['month_name']="August";
			if($month==9)$data['month_name']="September";
			if($month==10)$data['month_name']="October";
			if($month==11)$data['month_name']="November";
			if($month==12)$data['month_name']="December";
			if($month==1)$data['month_name']="January";
			if($month==2)$data['month_name']="February";
			if($month==3)$data['month_name']="March";



            $result_subjects = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id);
			/*echo "<pre>";
			print_r($result_subjects);
			echo "</pre>";die();*/

            $getDaysnameList = $this->customlib->getDaysname();
            $data['getDaysnameList'] = $getDaysnameList;

             $where_array = array(
                    'teacher_subject_id' => $subject_id,
                    'month' => $month,
					'session' => $session
                );
			$result = $this->timetable_model->get_yearly($where_array);
		 /* echo "<pre>";
		  print_r($result);
		  echo "</pre>";die();*/
            $data['result_array'] = $result;
            $this->load->view('admin/timetable/printyearlytimetable', $data);

    }

}

?>
