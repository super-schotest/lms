<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Examschedule_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function getDetailbyClsandSection($class_id, $section_id, $exam_id) {
        $query = $this->db->query("SELECT exam_schedules.*,subjects.name,subjects.id as subject_id,subjects.type,subjects.code FROM exam_schedules,teacher_subjects,exams,class_sections,subjects WHERE exam_schedules.teacher_subject_id = teacher_subjects.id and exam_schedules.exam_id =exams.id and class_sections.id =teacher_subjects.class_section_id and teacher_subjects.subject_id=subjects.id and class_sections.class_id =" . $this->db->escape($class_id) . " and class_sections.section_id=" . $this->db->escape($section_id) . " and exam_id =" . $this->db->escape($exam_id) . " and exam_schedules.session_id=" . $this->db->escape($this->current_session));
        return $query->result_array();
    }

    public function getDetailbyClsandSection_11($class_id, $section_id, $exam_id,$not_in) {

      //echo $not_in;

        $query = $this->db->query("SELECT exam_schedules.*,subjects.name,subjects.id as subject_id,subjects.type,subjects.code FROM exam_schedules,teacher_subjects,exams,class_sections,subjects WHERE exam_schedules.teacher_subject_id = teacher_subjects.id and exam_schedules.exam_id =exams.id and class_sections.id =teacher_subjects.class_section_id  and teacher_subjects.subject_id=subjects.id
          and subjects.id NOT IN($not_in) and class_sections.class_id =" . $this->db->escape($class_id) . " and class_sections.section_id=" . $this->db->escape($section_id) . " and exam_id =" . $this->db->escape($exam_id) . " and exam_schedules.session_id=" . $this->db->escape($this->current_session));

        //echo $this->db->last_query();die();
        return $query->result_array();
    }

    public function getDetailbyClsandSection_11_excleude($class_id, $section_id, $exam_id,$not_in) {

      //echo $not_in;

        $query = $this->db->query("SELECT exam_schedules.*,subjects.name,subjects.id as subject_id,subjects.type,subjects.code FROM exam_schedules,teacher_subjects,exams,class_sections,subjects WHERE exam_schedules.teacher_subject_id = teacher_subjects.id and exam_schedules.exam_id =exams.id and class_sections.id =teacher_subjects.class_section_id  and teacher_subjects.subject_id=subjects.id
          and subjects.id IN($not_in) and class_sections.class_id =" . $this->db->escape($class_id) . " and class_sections.section_id=" . $this->db->escape($section_id) . " and exam_id =" . $this->db->escape($exam_id) . " and exam_schedules.session_id=" . $this->db->escape($this->current_session));

        //echo $this->db->last_query();die();
        return $query->result_array();
    }

    public function getTeacherSubjects($class_id, $section_id, $id) {

        $query = $this->db->select("teacher_subjects.subject_id")->join("class_sections", "class_sections.id = teacher_subjects.class_section_id")->where(array("class_sections.class_id" => $class_id, "class_sections.section_id" => $section_id, "teacher_subjects.teacher_id" => $id))->get("teacher_subjects");

        return $query->result_array();
    }

    public function getGradingMarks($student_session_id) {

        $query = $this->db->query("SELECT a.marks,b.activity_name from activity_marks a ,activity_point b where a.activity_point_id=b.id and a.student_session_id='$student_session_id'");

        return $query->result_array();
    }

    public function get_teacher_list_subject_wise($session_id,$class_id) {

          $query = $this->db->query("SELECT distinct(a.teacher_id), b.* from teacher_subjects a ,staff b, class_sections c where a.teacher_id=b.id and a.class_section_id=c.id and c.class_id='$class_id' and a.session_id='$session_id'");

        return $query->result_array();
    }
    public function get_all_teacher_list_subject_wise($session_id) {

          $query = $this->db->query("SELECT distinct(a.teacher_id), c.class_id,b.* from teacher_subjects a ,staff b, class_sections c where a.teacher_id=b.id and a.class_section_id=c.id and a.session_id='$session_id'");

        return $query->result_array();
    }

    public function class_subject_list($session_id,$teacher_id,$class_id) {

  $query = $this->db->query("SELECT a.id as teacher_subject_id, a.teacher_id,a.class_section_id,b.id as cs_id,c.name as subject_name,d.section,e.class from teacher_subjects a,class_sections b,subjects c,sections d, classes e WHERE a.class_section_id=b.id and b.class_id=e.id and b.section_id=d.id  and a.class_section_id=b.id and b.class_id='$class_id'  and a.subject_id=c.id and a.teacher_id ='$teacher_id' and a.session_id ='$session_id'");

        return $query->result_array();
    }

    public function getTeacherRemark($student_session_id) {

        $query = $this->db->query("SELECT * FROM teacher_remark where `student_session_id`='$student_session_id' and type='hly'");

        return $query->row_array();
    }

    public function exam_schedule_for_teacher($session,$teacher_subject_id,$exam_id) {

        $query = $this->db->query("SELECT * FROM exam_schedules where session_id='$session' and exam_id='$exam_id' and teacher_subject_id='$teacher_subject_id'");

        return $query->row_array();
    }

    public function count_no_of_student($exam_schedule_id,$from,$to) {

        $query = $this->db->query("SELECT count(id) as total FROM exam_results where exam_schedule_id='$exam_schedule_id' and  get_marks < '$from' and get_marks >= '$to' and attendence='pre' ");
      // echo $this->db->last_query(); die();
        return $query->row_array();
    }

    public function get_teacher_detail($staff_id) {

        $query = $this->db->query("SELECT * FROM staff where id='$staff_id'");

        return $query->row_array();
    }

    public function getAttendance($student_session_id) {

        $query = $this->db->query("SELECT * FROM marksheet_attandence_hly where `student_session_id`='$student_session_id' and type='hly'");

        return $query->row_array();
    }



    public function getannual_Attendance($student_session_id) {

        $query = $this->db->query("SELECT * FROM  marksheet_attandence where `student_session_id`='$student_session_id' and type='hly'");

        return $query->row_array();
    }

    public function grading_subject_marks($student_session_id,$exam_type=null) {

        $query = $this->db->query("SELECT a.activity_name,b.marks from activity_point2022 a, activity_marks b WHERE b.activity_point_id=a.id and b.student_session_id='$student_session_id' and exam_type='$exam_type' order by b.activity_point_id");

        return $query->result_array();
    }

    public function phed_grading_subject_marks_9($activity_point_id,$student_session_id) {

        $query = $this->db->query("SELECT b.marks from grading_marks9 b WHERE b.activity_point_id='$activity_point_id' and b.student_session_id='$student_session_id'");
        //echo $this->db->last_query();die();
        return $query->row_array();
    }

    public function grading_subject_marks_annual($student_session_id) {

        $query = $this->db->query("SELECT a.activity_name,b.marks from activity_point2 a,activity_marks2 b WHERE b.activity_point_id=a.id and b.student_session_id='$student_session_id' order by b.activity_point_id");

        return $query->result_array();
    }

    public function grading_subject_marks_annual21($student_session_id) {

        $query = $this->db->query("SELECT a.activity_name,b.marks from activity_point2021 a,activity_marks2021 b WHERE b.activity_point_id=a.id and b.student_session_id='$student_session_id' order by b.activity_point_id");

        return $query->result_array();
    }

    public function grading_subject_marks_annual22($student_session_id) {

        $query = $this->db->query("SELECT a.activity_name,b.marks from activity_point2022 a,activity_marks_final_2022 b WHERE b.activity_point_id=a.id and b.student_session_id='$student_session_id' order by b.activity_point_id");

        return $query->result_array();
    }

    public function class_teacher_remark($student_session_id) {

        $query = $this->db->query("SELECT remarks_name from teacher_remarks_hly where student_session_id='$student_session_id'");

        return $query->row_array();
    }

    public function class_teacher_remark_annual($student_session_id) {

      $query = $this->db->query("SELECT remarks_name,result_remarks_name from teacher_remark2 where student_session_id='$student_session_id'");

        return $query->row_array();
    }


    public function class_teacher_signature($class_id,$section_id) {

        $query = $this->db->query("SELECT staff_id from class_teacher where class_id='$class_id' and section_id='$section_id'");

        return $query->row_array();
    }


    public function getExamByClassandSection($class_id, $section_id) {

        $sql = "SELECT * FROM exams INNER JOIN (SELECT exam_schedules.*,teacher_subjects.class_id,teacher_subjects.class_name ,teacher_subjects.section_id,teacher_subjects.section_name FROM `exam_schedules` INNER JOIN (SELECT teacher_subjects.*,classes.id as `class_id`,classes.class as `class_name` ,sections.id as `section_id`,sections.section as `section_name` FROM `class_sections`
        INNER JOIN teacher_subjects on teacher_subjects.class_section_id=class_sections.id
        INNER JOIN classes on classes.id=class_sections.class_id
        INNER JOIN sections on sections.id=class_sections.section_id
        WHERE class_sections.class_id =" . $this->db->escape($class_id) . " and class_sections.section_id=" . $this->db->escape($section_id) . " and teacher_subjects.session_id=" . $this->db->escape($this->current_session) . ") as teacher_subjects on teacher_subjects.id=teacher_subject_id group by exam_schedules.exam_id) as exam_schedules on exams.id=exam_schedules.exam_id";



        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getresultByStudentandExam($exam_id, $student_id) {
        $query = $this->db->query("SELECT exam_schedules.id as `exam_schedule_id`,exam_schedules.full_marks,exam_schedules.exam_id as `exam_id`,
            exam_schedules.passing_marks,exam_results.attendence,exam_results.medical_leave,exam_results.get_marks,exam_results.note, subjects.name,subjects.code,subjects.type  FROM `exam_schedules` INNER JOIN teacher_subjects ON teacher_subjects.id=exam_schedules.teacher_subject_id  INNER JOIN exam_results ON exam_results.exam_schedule_id=exam_schedules.id INNER JOIN subjects ON teacher_subjects.subject_id=subjects.id  WHERE exam_schedules.exam_id=" . $this->db->escape($exam_id) . " and teacher_subjects.session_id=" . $this->db->escape($this->current_session) . " and exam_results.student_id=" . $this->db->escape($student_id) . " and teacher_subjects.session_id=" . $this->db->escape($this->current_session));
        return $query->result_array();
    }

    public function getclassandsectionbyexam($exam_id) {
        $query = $this->db->query("SELECT exam_schedules.exam_id,classes.id as `class_id`,sections.id as `section_id`,classes.class as `class`,sections.section as `section` FROM `exam_schedules`,`teacher_subjects`,`class_sections`,classes,sections WHERE exam_schedules.teacher_subject_id = teacher_subjects.id and class_sections.id =teacher_subjects.class_section_id and class_sections.class_id =classes.id and class_sections.section_id=sections.id and exam_schedules.exam_id=" . $this->db->escape($exam_id) . " and exam_schedules.session_id=" . $this->db->escape($this->current_session) . " group by exam_schedules.exam_id");
        return $query->result_array();
    }

    public function getactivityresultByStudentandExam($student_session_id) {

       $query = $this->db->query("SELECT activity_point.activity_name ,activity_marks.marks from activity_point,activity_marks where activity_point.id=activity_marks.activity_point_id and
   activity_marks.student_session_id='".$student_session_id."'");

      return $query->result_array();

   }



    public function getresultByStudentandExam_half_yearly($exam_id, $student_id) {

          $query = $this->db->query("SELECT exam_schedules.id as `exam_schedule_id`,exam_schedules.full_marks,exam_schedules.exam_id as `exam_id`,

              exam_schedules.passing_marks,exam_results.attendence,exam_results.get_marks,exam_results.copy_checking,exam_results.subject_enrichment,exam_results.practical,exam_results.oral_marks,exam_results.note, subjects.name,subjects.code,subjects.type,subjects.id as sub_id  FROM `exam_schedules` INNER JOIN teacher_subjects ON teacher_subjects.id=exam_schedules.teacher_subject_id
               INNER JOIN exam_results ON exam_results.exam_schedule_id=exam_schedules.id INNER JOIN subjects ON teacher_subjects.subject_id=subjects.id  WHERE
               exam_schedules.exam_id=" . $this->db->escape($exam_id) . " and teacher_subjects.session_id=" . $this->db->escape($this->current_session) . " and exam_results.student_id=" . $this->db->escape($student_id) . " and teacher_subjects.session_id=" . $this->db->escape($this->current_session));

          return $query->result_array();

      }

      public function chapter_list() {

          $query = $this->db->query("SELECT a.class,b.section,c.name,d.chapter_name from  classes a,sections b, subjects c,  chapter d where d.class_id=a.id and d.section_id=b.id and d.subject_id=c.id");
        //  echo $this->db->last_query();die();
          return $query->result_array();
      }

      public function content_list() {

          $query = $this->db->query("SELECT a.class,b.section,c.name,d.chapter_name,e.topic_name  ,e.youtube_link from  classes a,sections b, subjects c,  chapter d, digital_content e where e.class_id=a.id and e.section_id=b.id and e.subject_id=c.id and e.chapter_id=d.id");
        //  echo $this->db->last_query();die();
          return $query->result_array();
      }



      public function check_unique_chapter($str) {
        $subject_id = $this->input->post('subject_id');
        $class_id = $this->input->post('class_id');
        // $section_id = $this->input->post('section_id');
        $name = $this->input->post('chapter_name');

          if ($this->check_chapter_exists($subject_id, $class_id,$name)) {
              $this->form_validation->set_message('name_exist', 'Chapter already exists');
              return FALSE;
          } else {
              return TRUE;
          }
      }

      function check_chapter_exists($subject_id, $class_id,$name) {
        $this->db->select('*');
        $this->db->from('chapter');
        $this->db->where('class_id', $class_id);
        $this->db->where('subject_id', $subject_id);
        $this->db->where('chapter_name', $name);
        $query = $this->db->get();
       if ($query->num_rows() > 0) {
           return TRUE;
       } else {
           return FALSE;
       }
       }

}
