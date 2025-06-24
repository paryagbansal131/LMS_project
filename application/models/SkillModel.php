<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SkillModel extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all skills
    public function get_all_skills() {
        $query = $this->db->get('teachers_skills');
        return $query->result_array();
    }

    // Get skill by ID
    public function get_skill_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('teachers_skills');
        return $query->row_array();
    }

    // Get skills by teacher ID
    public function get_skills_by_teacher($teacher_id) {
        $this->db->where('teacher_id', $teacher_id);
        $query = $this->db->get('teachers_skills');
        return $query->result();
    }
    public function get_teacher_by_skill_id($skill_id) {
        $this->db->where('id', $skill_id);
        $query = $this->db->get('teachers_skills');
        return $query->row();
    }

    // Insert new skill
    public function insert_skill($data) {
        $skill_data = array(
            'teacher_id' => $data['teacher_id'],
            'skill' => $data['skill'],
            'done_at' => $data['done_at']
        );
        
        return $this->db->insert('teachers_skills', $skill_data);
    }
    
    // Update skill
    public function update_skill($id, $data) {
        $skill_data = array(
            'teacher_id' => $data['teacher_id'],
            'skill' => $data['skill'],
            'done_at' => $data['done_at']
        );
        
        $this->db->where('id', $id);
        return $this->db->update('teachers_skills', $skill_data);
    }

    // Delete skill
    public function delete_skill($id) {
        $this->db->where('id', $id);
        return $this->db->delete('teachers_skills');
    }

    // Check if skill exists
    public function skill_exists($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('teachers_skills');
        return $query->num_rows() > 0;
    }

    // Get total count of skills
    public function count_all_skills() {
        return $this->db->count_all('skills');
    }

    // Get skills with pagination
    public function get_skills_with_pagination($limit, $offset) {
        $this->db->limit($limit, $offset);
        $query = $this->db->get('teachers_skills');
        return $query->result_array();
    }

    public function get_skills_count($teacher_id)
{
    return $this->db->where('teacher_id', $teacher_id)->count_all_results('teachers_skills');
}

    // Get all unique skills (for dropdown)
    public function get_unique_skills() {
        $this->db->distinct();
        $this->db->select('skill');
        $this->db->from('teachers_skills');
        $this->db->order_by('skill', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Delete all skills for a teacher
    public function delete_skills_by_teacher($teacher_id) {
        $this->db->where('teacher_id', $teacher_id);
        return $this->db->delete('teachers_skills');
    }

}