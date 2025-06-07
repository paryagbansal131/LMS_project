<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SyllabusModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database('');
    }

    // Insert into course table
    public function insertcourse($data)
    {
        // Check if entry already exists
        $existing = $this->db->where('course_code', $data['course_code'])
                           ->where('course', $data['course'])
                           ->get('course')
                           ->row();
        
        if ($existing) {
            // Update existing record
            return $this->db->where('course_code', $data['course_code'])->where('course', $data['course'])->update('course', $data);
        } else {
            // Insert new record
            return $this->db->insert('course', $data);
        }
    }


    // Get all course records
    public function getAllcourses()
    {
        return $this->db->get('course')->result();
    }

    // Get all syllabus records
    public function getAllSyllabus() {
        return $this->db->get('syllabus')->result();
    }
    
    // Get syllabus by ID
    public function getSyllabusById($id)
    {
        return $this->db->where('id', $id)
                        ->get('syllabus')
                        ->row();
    }
    
    // Get syllabus by course
    public function getSyllabusBycourse($course) {
        return $this->db->where('in_sem', $course)
                       ->get('syllabus')
                       ->result();
    }
    
    // Get syllabus ordered by course
    public function getSyllabusOrderedBycourse() {
        return $this->db->order_by('in_sem', 'ASC')
                       ->get('syllabus')
                       ->result();
    }
    
    // Get syllabus by department
    public function getSyllabusByDepartment($department)
    {
        return $this->db->where('of_department', $department)
                        ->get('syllabus')
                        ->result();
    }
    
    // Get syllabus by department and course
    public function getSyllabusByDeptAndSem($department, $course) {
        return $this->db->where('of_department', $department)
                       ->where('in_sem', $course)
                       ->get('syllabus')
                       ->result();
    }
    
    // Get syllabus by course code
    public function getSyllabusByCourseCode($course_code) {
        return $this->db->where('course_code', $course_code)
                       ->get('syllabus')
                       ->result();
    }
    
    // Get syllabus with subject details
    public function getSyllabusWithSubjectDetails() {
        return $this->db->select('course_code, c_name, subject_name, subject_code, of_department, in_sem, total_marks')
                       ->get('syllabus')
                       ->result();
    }
    
    // Insert new syllabus record
    public function insertSyllabus($data)
    {
        // Check if this subject entry already exists
        $existing = $this->db->where('course_code', $data['course_code'])
                           ->where('subject_code', $data['subject_code'])
                           ->where('in_sem', $data['in_sem'])
                           ->get('syllabus')
                           ->row();
        
        if ($existing) {
            // Update existing record
            return $this->db->where('id', $existing->id)
                          ->update('syllabus', $data);
        } else {
            // Insert new record
            return $this->db->insert('syllabus', $data);
        }
    }
    
    // Update existing syllabus record
    public function updateSyllabus($id, $data)
    {
        return $this->db->where('id', $id)
                        ->update('syllabus', $data);
    }
    
    // Delete syllabus record
    public function deleteSyllabus($course_id)
    {
        $this->db->where('in_sem', $course_id);
        $this->db->delete('syllabus');
        
        // Return true if rows were affected, false otherwise
        return ($this->db->affected_rows() > 0);
    }
    
    // Get unique courses list
    public function getUniquecourses() {
        return $this->db->distinct()
                       ->select('in_sem')
                       ->order_by('in_sem', 'ASC')
                       ->get('syllabus')
                       ->result();
    }
    
    // Get all subjects for dropdown lists
    public function getAllSubjects()
    {
        // Get unique subjects from the syllabus table
        $this->db->select('DISTINCT(subject_name), subject_code');
        $this->db->from('syllabus');
        $this->db->order_by('subject_name', 'ASC');
        return $this->db->get()->result();
    }
    
    // Get subjects by course
    public function getSubjectsBycourse($course)
    {
        $this->db->where('in_sem', $course);
        $this->db->order_by('subject_name', 'ASC');
        return $this->db->get('syllabus')->result();
    }
    
    // Get subjects by department
    public function getSubjectsByDepartment($department)
    {
        $this->db->where('of_department', $department);
        $this->db->order_by('subject_name', 'ASC');
        return $this->db->get('syllabus')->result();
    }
    
    // Get elective subjects by course
    public function getElectivesBycourse($course)
    {
        $this->db->where('in_sem', $course);
        $this->db->where('elective', 1);
        $this->db->order_by('subject_name', 'ASC');
        return $this->db->get('syllabus')->result();
    }
    
    // Delete subjects by course code and course
    public function deleteSubjectsByCourseAndcourse($course_code, $course)
    {
        return $this->db->where('course_code', $course_code)
                      ->where('in_sem', $course)
                      ->delete('syllabus');
    }
    
    // Get unique departments from syllabus table
    public function getUniqueDepartments()
    {
        return $this->db->distinct()
                        ->select('of_department')
                        ->order_by('of_department', 'ASC')
                        ->get('syllabus')
                        ->result();
    }
    
    // Check if a subject exists by code
    public function subjectExists($subject_code)
    {
        return $this->db->where('subject_code', $subject_code)
                       ->count_all_results('syllabus') > 0;
    }
    
    // Get course details from course table
    public function getCourseDetails($course_code)
    {
        return $this->db->where('course_code', $course_code)
                       ->get('course')
                       ->row();
    }
    
    // Get course by course code
    public function getcourseByCourseCode($course_code)
    {
        return $this->db->where('course_code', $course_code)
                       ->get('course')
                       ->result();
    }
    
    // Get all course data
    public function get_all($sem) {
        return $this->db->where('course', $sem)->select('*')->result();
    }
}