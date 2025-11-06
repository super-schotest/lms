<?php

/**
 * 
 */
class Homework_model extends CI_model {

    public function add($data) {

        if (isset($data["id"])) {

            $this->db->where("id", $data["id"])->update("homework", $data);
        } else {

            $this->db->insert("homework", $data);
            return $this->db->insert_id();
        }
    }

    public function get($id = null) {

        if (!empty($id)) {

            $query = $this->db->where("id", $id)->get("homework");
            return $query->row_array();
        } else {

            $query = $this->db->select("homework.*,homework_evaluation.date,classes.class,sections.section,subjects.name")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id", "left")->join("homework_evaluation", "homework.id = homework_evaluation.homework_id", "left")->group_by("homework.id")->get("homework");

            return $query->result_array();
        }
    }
public function insert_homework($data) {
    return $this->db->insert('homework', $data);
}
   public function getForClassmoblie($class_id)
{
    $this->db->select('DISTINCT(subject_id) as subject_id');
    $this->db->from('homework');
    $this->db->where('class_id', $class_id);
    $this->db->where('subject_id IS NOT NULL', null, false); // keep raw SQL
    $this->db->where('subject_id !=', 0);
    $query = $this->db->get();

    // Debug: uncomment to check the generated SQL
    // echo $this->db->last_query(); die;

    return $query->result_array();
}

//change in this function that subject_id
public function search_homework($class_id, $section_id,$subject_id)
{
    if (!empty($class_id)) {
        $this->db->where('homework.class_id', $class_id);
    }
    if (!empty($section_id)) {
        $this->db->where('homework.section_id', $section_id);
    }
    if (!empty($subject_id)) {
        $this->db->where('homework.section_id', $subject_id);
    }

    $query = $this->db
        ->select("
            homework.*,
            classes.class,
            sections.section,
            subjects.name AS subject_name
        ")
        ->from("homework")
        ->join("classes", "classes.id = homework.class_id")
        ->join("sections", "sections.id = homework.section_id")
        ->join("subjects", "subjects.id = homework.subject_id", "left")
        ->get();

    return $query->result_array();
}



    public function getRecord($id = null) {

        $query = $this->db->select("homework.*,classes.class,sections.section,subjects.name")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id", "left")->where("homework.id", $id)->get("homework");

        return $query->row_array();
    }

    public function getStudents($class_id, $section_id) {

        $query = $this->db->select("students.id,students.firstname,students.lastname,students.admission_no")->join("student_session", "students.id = student_session.student_id")->where(array('student_session.class_id' => $class_id, 'student_session.section_id' => $section_id, 'students.is_active' => "yes"))->group_by("student_session.student_id")->get("students");

        return $query->result_array();
    }

    public function delete($id) {

        $this->db->where("id", $id)->delete("homework");

        $this->db->where("homework_id", $id)->delete("homework_evaluation");
    }

    public function addEvaluation($data) {

        $this->db->insert("homework_evaluation", $data);
    }

    public function searchHomeworkEvaluation($class_id, $section_id, $subject_id) {

        if ((!empty($class_id)) && (!empty($section_id)) && (!empty($subject_id))) {

            $this->db->where(array('homework.class_id' => $class_id, 'homework.section_id' => $section_id, 'homework.subject_id' => $subject_id));
        } else if ((!empty($class_id)) && (empty($section_id)) && (empty($subject_id))) {

            $this->db->where(array('homework.class_id' => $class_id));
        } else if ((!empty($class_id)) && (!empty($section_id)) && (empty($subject_id))) {

            $this->db->where(array('homework.class_id' => $class_id, 'homework.section_id' => $section_id));
        }
        $query = $this->db->select("homework.*,classes.class,sections.section,subjects.name")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id", "left")->join("homework_evaluation", "homework.id = homework_evaluation.homework_id")->group_by("homework.id")->get("homework");

        return $query->result_array();
    }

    public function getEvaluationReport($id) {

        $query = $this->db->select("homework.*,homework_evaluation.student_id,homework_evaluation.id as evalid,homework_evaluation.date,homework_evaluation.status,classes.class,subjects.name,sections.section")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id")->join("homework_evaluation", "homework.id = homework_evaluation.homework_id")->where("homework.id", $id)->get("homework");

        return $query->result_array();
    }

    public function getEvaStudents($id, $class_id, $section_id) {

        $query = $this->db->select("students.*,homework_evaluation.student_id,homework_evaluation.date,homework_evaluation.status,classes.class,subjects.name,sections.section")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id")->join("homework_evaluation", "homework.id = homework_evaluation.homework_id")->join("students", "students.id = homework_evaluation.student_id", "left")->where("homework.id", $id)->get("homework");
        return $query->result_array();
    }

    public function delete_evaluation($prev_students) {

        if (!empty($prev_students)) {

            $this->db->where_in("id", $prev_students)->delete("homework_evaluation");
        }
    }

    public function count_students($class_id, $section_id) {

        $query = $this->db->select("*")->join("student_session", "students.id = student_session.student_id")->where(array('student_session.class_id' => $class_id, 'student_session.section_id' => $section_id, 'students.is_active' => "yes"))->group_by("student_session.student_id")->get("students");

        return $query->num_rows();
    }

    public function count_evalstudents($id, $class_id, $section_id) {

        $query = $this->db->select("students.*,homework_evaluation.student_id,homework_evaluation.date,homework_evaluation.status,classes.class,subjects.name,sections.section")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id")->join("homework_evaluation", "homework.id = homework_evaluation.homework_id")->join("students", "students.id = homework_evaluation.student_id", "left")->where("homework.id", $id)->get("homework");
        return $query->num_rows();
    }

    public function getStudentHomework($class_id, $section_id) {

        $query = $this->db->select("homework.*,subjects.name,sections.section,classes.class")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id")->where(array('homework.class_id' => $class_id, 'homework.section_id' => $section_id))->get("homework");
        return $query->result_array();
    }

    public function getEvaluationReportForStudent($id, $student_id) {

        $query = $this->db->select("homework.*,homework_evaluation.student_id,homework_evaluation.id as evalid,homework_evaluation.date,homework_evaluation.status,classes.class,subjects.name,sections.section")->join("classes", "classes.id = homework.class_id")->join("sections", "sections.id = homework.section_id")->join("subjects", "subjects.id = homework.subject_id")->join("homework_evaluation", "homework.id = homework_evaluation.homework_id")->where("homework.id", $id)->where("homework_evaluation.student_id", $student_id)->get("homework");
        return $query->result_array();
    }

public function get_teacher_class_section_subject($staff_id ) {
    $this->db->select('class_id, section_id, subject_id,sections.section,classes.class,subjects.name, sch_settings.session_id,class_sections.class_id,class_sections.section_id ');
    $this->db->from('teacher_subjects');
    $this->db->join('sch_settings', 'sch_settings.staff_id = teacher_subjects.teacher_id');
    $this->db->join('class_sections', 'class_sections.id = teacher_subjects.class_section_id');
    $this->db->join('sections','sections.id = class_sections.section_id ');
    $this->db->join('classes','classes.id = class_sections.class_id ');
    $this->db->join('subjects','subjects.id = teacher_subjects.subject_id ');
    $this->db->where('teacher_subjects.teacher_id', $staff_id);
    // $this->db->where('sch_settings.school_id', $school_id);  // fixed this line
    return $this->db->get()->result_array();
}

}

?>