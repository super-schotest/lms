<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Examresult_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    /**
     * This funtion takes id as a parameter and will fetch the record.
     * If id is not provided, then it will fetch all the records form the table.
     * @param int $id
     * @return mixed
     */
    public function get($id = null) {
        $this->db->select()->from('exam_results');
        if ($id != null) {
            $this->db->where('id', $id);
        } else {
            $this->db->order_by('id');
        }
        $query = $this->db->get();
        if ($id != null) {
            return $query->row_array();
        } else {
            return $query->result_array();
        }
    }

    /**
     * This function will delete the record based on the id
     * @param $id
     */
    public function remove($id) {
        $this->db->where('id', $id);
        $this->db->delete('exam_results');
    }

    /**
     * This function will take the post data passed from the controller
     * If id is present, then it will do an update
     * else an insert. One function doing both add and edit.
     * @param $data
     */
    public function add($data) {
        if (isset($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('exam_results', $data);
        } else {
            $this->db->insert('exam_results', $data);
            return $this->db->insert_id();
        }
    }

    function add_exam_result($data) {
        $this->db->where('exam_schedule_id', $data['exam_schedule_id']);
        $this->db->where('student_id', $data['student_id']);
        $q = $this->db->get('exam_results');
        $result = $q->row();
        if ($q->num_rows() > 0) {
            $this->db->where('id', $result->id);
            $this->db->update('exam_results', $data);
            if ($result->get_marks != $data['get_marks']) {
                return $result->id;
            }
        } else {
            $this->db->insert('exam_results', $data);
            $insert_id = $this->db->insert_id();
            return $insert_id;
        }
        return false;
    }

    public function get_activity_exam_result($student_session_id = null,$activity_id = null,$exam_type = null) {
      $this->db->select()->from('activity_marks');  //  change table for half yearly and final exam
      $this->db->where('student_session_id', $student_session_id);
      $this->db->where('activity_point_id', $activity_id);
      $this->db->where('exam_type', $exam_type);
      $query = $this->db->get();
      if ($query->num_rows() > 0) {
          return $query->row();
      } else {
          $obj = new stdClass();
          $obj->marks = '0';
          $obj->id = "";

          return $obj;
      }
  }


  public function get_physical_edu9_exam_result($student_session_id = null,$activity_id = null) {
    $this->db->select()->from('grading_marks9');
    $this->db->where('student_session_id', $student_session_id);
    $this->db->where('activity_point_id', $activity_id);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row();
    } else {
        $obj = new stdClass();
        $obj->marks = '0';
  $obj->id = "";

        return $obj;
    }
}

    function add_grading_mark9_exam_result($data) {
          $this->db->where('activity_point_id', $data['activity_point_id']);
          $this->db->where('student_session_id', $data['student_session_id']);

          $q = $this->db->get('grading_marks9');
          $result = $q->row();
          if ($q->num_rows() > 0) {
              $this->db->where('id', $result->id);
              $this->db->update('grading_marks9', $data);
           return $result->id;

          } else {
              $this->db->insert('grading_marks9', $data);
              $insert_id = $this->db->insert_id();
              return $insert_id;
          }
          return false;
      }



  public function get_hly_remarks($student_session_id = null,$type = null) {
    $this->db->select()->from('teacher_remark2');
    $this->db->where('student_session_id', $student_session_id);
    $this->db->where('type', $type);

    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row();
    } else {
        $obj = new stdClass();
        $obj->remark_value = '';
        $obj->result_remark = 1;
        $obj->id = "";

        return $obj;
    }
}

public function get_height_weight($student_id = null) {
    $this->db->select()->from('students');
    $this->db->where('id', $student_id);

    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row();
    } else {
        $obj = new stdClass();
        $obj->height = '';
        $obj->weight = '';
        $obj->id = "";

        return $obj;
    }
}

public function get_hly_attendance($student_session_id = null,$type = null) {
  $this->db->select()->from('marksheet_attandence');
  $this->db->where('student_session_id', $student_session_id);
  $this->db->where('type', $type);

  $query = $this->db->get();
  if ($query->num_rows() > 0) {
      return $query->row();
  } else {
      $obj = new stdClass();
      $obj->attendance = 0;
      $obj->id = "";

      return $obj;
  }
}

public function get_remarks_name($remark_id = null) {
  $this->db->select()->from('remark_list_anuall_22');
  $this->db->where('id', $remark_id);


  $query = $this->db->get();
  if ($query->num_rows() > 0) {
      return $query->row();
  } else {
      $obj = new stdClass();
      $obj->remark_name = '';
      return $obj;
  }
}

public function get_result_remarks_name($remark_id = null) {
  $this->db->select()->from('result_remark_list');
  $this->db->where('id', $remark_id);


  $query = $this->db->get();
  if ($query->num_rows() > 0) {
      return $query->row();
  } else {
      $obj = new stdClass();
      $obj->remarks_name = '';
      return $obj;
  }
}



function add_activity_exam_result($data) {
       $this->db->where('activity_point_id', $data['activity_point_id']);
      $this->db->where('student_session_id', $data['student_session_id']);
      $this->db->where('exam_type', $data['exam_type']);

      $q = $this->db->get('activity_marks');
      $result = $q->row();
      if ($q->num_rows() > 0) {
          $this->db->where('id', $result->id);
          $this->db->update('activity_marks', $data);
    return $result->id;

      } else {
          $this->db->insert('activity_marks', $data);
          $insert_id = $this->db->insert_id();
          return $insert_id;
      }
      return false;
  }


       function add_hly_remarks($data) {

        $this->db->where('student_session_id', $data['student_session_id']);

        $q = $this->db->get('teacher_remark2');
        $result = $q->row();
        if ($q->num_rows() > 0) {
            $this->db->where('id', $result->id);
            $this->db->update('teacher_remark2', $data);
          return $result->id;

        } else {
            $this->db->insert('teacher_remark2', $data);
            $insert_id = $this->db->insert_id();
            return $insert_id;
        }
        return false;
    }

    function add_student_height_weight($data) {

        $this->db->where('id', $data['id']);

        $q = $this->db->get('students');
        $result = $q->row();
        if ($q->num_rows() > 0) {
            $this->db->where('id', $result->id);
            $this->db->update('students', $data);
          return $result->id;

        }
        return false;
    }

    function add_hly_attendance($data) {

     $this->db->where('student_session_id', $data['student_session_id']);
     $this->db->where('type', 'hly');

     $q = $this->db->get('marksheet_attandence');
     $result = $q->row();
     if ($q->num_rows() > 0) {
         $this->db->where('id', $result->id);
         $this->db->update('marksheet_attandence', $data);
       return $result->id;

     } else {
         $this->db->insert('marksheet_attandence', $data);
         $insert_id = $this->db->insert_id();
         return $insert_id;
     }
     return false;
 }



    public function get_exam_result($exam_schedule_id = null, $student_id = null) {
        $this->db->select()->from('exam_results');
        $this->db->where('exam_schedule_id', $exam_schedule_id);
        $this->db->where('student_id', $student_id);
        $query = $this->db->get();
       // print_r($query->row());die();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            $obj = new stdClass();
            $obj->attendence = 'pre';
            $obj->medical_leave = 'pre';
            $obj->get_marks = "";
            return $obj;
        }
    }

    public function get_result($exam_schedule_id = null, $student_id = null) {
        $this->db->select()->from('exam_results');
        $this->db->where('exam_schedule_id', $exam_schedule_id);
        $this->db->where('student_id', $student_id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {

        }
    }

    public function get_class($student_session_id) {
        $this->db->select()->from('student_session');
        $this->db->where('id', $student_session_id);

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            $obj = new stdClass();
            $obj->class_id = 0;
            return $obj;

        }
    }
    public function get_class_name($class_id) {
        $this->db->select()->from('classes');
        $this->db->where('id', $class_id);

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            $obj = new stdClass();
            $obj->class = "";
            return $obj;

        }
    }

    public function get_highest_marks($exam_schedule_id = null) {

          $sql = "SELECT MAX(get_marks) AS highest FROM exam_results WHERE exam_schedule_id='$exam_schedule_id'";
          $query = $this->db->query($sql);
          return $query->row_array();

    }

    public function get_average_marks($exam_schedule_id = null) {

          $sql = "SELECT AVG(get_marks) AS average FROM exam_results WHERE exam_schedule_id='$exam_schedule_id'";
          $query = $this->db->query($sql);
          return $query->row_array();

    }

    public function checkexamresultpreparebyexam($exam_id, $class_id, $section_id) {
        $query = $this->db->query("SELECT count(*) `counter` FROM `exam_results`,exam_schedules,student_session WHERE exam_results.exam_schedule_id=exam_schedules.id and student_session.student_id=exam_results.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and exam_schedules.session_id=" . $this->db->escape($this->current_session) . " and exam_schedules.exam_id=" . $this->db->escape($exam_id));
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
        return $query->result_array();
    }

    public function getStudentExamResultByStudent($exam_id, $student_id, $exam_schedule) {
        $sql = "SELECT exam_schedules.id as `exam_schedules_id`,exam_results.id as `exam_results_id`,exam_schedules.exam_id,exam_schedules.date_of_exam,exam_schedules.full_marks,exam_schedules.passing_marks,exam_results.student_id,exam_results.get_marks,students.firstname,students.lastname,students.guardian_phone,students.email ,exams.name as `exam_name` FROM `exam_schedules` INNER JOIN exams on exams.id=exam_schedules.exam_id INNER JOIN exam_results ON exam_results.exam_schedule_id=exam_schedules.id INNER JOIN students on students.id=exam_results.student_id WHERE exam_schedules.session_id =" . $this->db->escape($this->current_session) . " and exam_schedules.exam_id =" . $this->db->escape($exam_id) . " and exam_results.student_id =" . $this->db->escape($student_id) . " and exam_schedules.id in (" . $exam_schedule . ") ORDER BY `exam_results`.`id` ASC";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

}
