<?php

class Classteacher_model extends CI_Model {

    public function getClassTeacher($id = null) {

        if (!empty($id)) {

            $query = $this->db->select('staff.*,class_teacher.id as ctid,class_teacher.class_id,class_teacher.section_id,classes.class,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->where("class_teacher.id", $id)->get("class_teacher");

            return $query->row_array();
        } else {

            $query = $this->db->select('staff.*,class_teacher.id as ctid,classes.class,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->get("class_teacher");

            return $query->row_array();
        }
    }

    public function addClassTeacher($data) {

        if (isset($data["id"])) {

            $this->db->where("id", $data["id"])->update("class_teacher", $data);
        } else {

            $this->db->insert("class_teacher", $data);
        }
    }
    public function updateClassTeacher($data)
    {
        foreach ($data as $update_value) {
            if (isset($update_value["id"])) {

                $this->db->where("id", $update_value["id"])->update("class_teacher", $update_value);
            } else {

                $this->db->insert("class_teacher", $update_value);
            }
        }

    }

    function teacherByClassSection($class_id, $section_id=null) {
        $login_role = array_keys(session_get('admin')['roles']);
        if ($login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
            $this->db->where('staff.ro_id', $ro_id);
        } else if ($login_role[0] == "School Admin" || $login_role[0] == "Librarian") {
            $school_id = session_get('admin')['id'];
            $this->db->where('staff.school_id', $school_id);
        }
        if($section_id!=null)
        {
            $this->db->where("class_teacher.section_id", $section_id);
        }
        $query = $this->db->select('staff.*,class_teacher.id as ctid,class_teacher.class_id,class_teacher.section_id,classes.class,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->where("class_teacher.class_id", $class_id)->get("class_teacher");

        return $query->result_array();
    }

    public function getclassbyuser($id) {

        $query = $this->db->select("classes.*")->join("classes", "class_teacher.class_id = classes.id")->where("class_teacher.staff_id", $id)->get("class_teacher");

        return $query->result_array();
    }

    function classbysubjectteacher($id, $classes) {
        $query = $this->db->select("classes.*,teacher_subjects.subject_id")->join("class_sections", "class_sections.id = teacher_subjects.class_section_id")->join("classes", "class_sections.class_id = classes.id ")->where("teacher_subjects.teacher_id", $id)->where_not_in("class_sections.class_id", $classes)->group_by("class_sections.class_id")->get("teacher_subjects");

        return $query->result_array();
    }

    public function delete($class_id, $section_id, $array) {

        $this->db->where('class_id', $class_id);
        $this->db->where('section_id', $section_id);
        if (!empty($array)) {
            $this->db->where_in('staff_id', $array);
        }
        $this->db->delete('class_teacher');
        echo $this->db->last_query();
    }

    public function getsubjectbyteacher($id) {

        $query = $this->db->select("classes.*,teacher_subjects.subject_id")->join("class_sections", "class_sections.id = teacher_subjects.class_section_id")->join("classes", "class_sections.class_id = classes.id ")->where("teacher_subjects.teacher_id", $id)->group_by("class_sections.class_id")->get("teacher_subjects");
    }
    public function classteacherByClassSection($class_id, $section_id=null) {
        $login_role = array_keys(session_get('admin')['roles']);
        if ($login_role[0] == "Regional Admin") {
            $ro_id = session_get('admin')['id'];
            $this->db->where('staff.ro_id', $ro_id);
        } else if ($login_role[0] == "School Admin" || $login_role[0] == "Librarian") {
            $school_id = session_get('admin')['id'];
            $this->db->where('staff.school_id', $school_id);
        }
        if($section_id!=null)
        {
            $this->db->where("class_teacher.section_id", $section_id);
        }
        $query = $this->db->select('staff.*,class_teacher.id as ctid,class_teacher.class_id,class_teacher.section_id,classes.class,sections.section')->join("staff", "class_teacher.staff_id = staff.id")->join("classes", "class_teacher.class_id = classes.id")->join("sections", "class_teacher.section_id = sections.id")->where("class_teacher.class_id", $class_id)->get("class_teacher");

        return $query->result_array();
    }

}

?>