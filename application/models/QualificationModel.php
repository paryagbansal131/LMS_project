<?php
defined('BASEPATH') or exit('No direct script access allowed');

class QualificationModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Create new qualification
    public function create_qualification($data)
    {
        return $this->db->insert('teachers_qualifications', $data);
    }

    // Get all qualifications
    public function get_all_qualifications()
    {
        $query = $this->db->get('teachers_qualifications');
        return $query->result_array();
    }

    // Get qualification by ID
    public function get_qualification_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('teachers_qualifications');
        return $query->row();
    }

    // Get qualifications by teacher ID
    public function get_qualifications_by_teacher($teacher_id)
    {
        $this->db->where('teacher_id', $teacher_id);
        $query = $this->db->get('teachers_qualifications');
        return $query->result();
    }

    // Update qualification
    public function update_qualification($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('teachers_qualifications', $data);
    }

    // Delete qualification
    public function delete_qualification($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('teachers_qualifications');
    }

    // Check if qualification exists
    public function qualification_exists($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('teachers_qualifications');
        return $query->num_rows() > 0;
    }
    public function get_qualification_count($teacher_id)
    {
        return $this->db->where('teacher_id', $teacher_id)->count_all_results('teachers_qualifications');
    }

}
