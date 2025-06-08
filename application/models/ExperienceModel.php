<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ExperienceModel extends CI_Model {

    private $table = 'teacher_experiance';
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Create new teacher record
     * @param array $data
     * @return int|bool - Returns insert ID on success, FALSE on failure
     */
    public function create($data) {
        if (empty($data['teacher_id'])) {
            return false;
        }

        $insert_data = $this->prepare_data($data);
        
        if ($this->db->insert($this->table, $insert_data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * Read single teacher by ID
     * @param int $id
     * @return array|null
     */
    public function read($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    /**
     * Read teacher by teacher_id
     * @param int $teacher_id
     * @return array|null
     */
    public function read_by_teacher_id($teacher_id) {
        return $this->db->get_where($this->table, ['teacher_id' => $teacher_id])->row_array();
    }

    /**
     * Read all teachers with optional filters and pagination
     * @param array $filters
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function read_all($filters = [], $limit = null, $offset = null) {
        $this->db->from($this->table);
        
        // Apply filters
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if ($value !== null && $value !== '') {
                    // Use LIKE for text search fields
                    if (in_array($key, ['position', 'career_break', 'break_location', 'job_title', 
                                      'employment_type', 'company', 'location', 'location_type', 'how_find'])) {
                        $this->db->like($key, $value);
                    } else {
                        $this->db->where($key, $value);
                    }
                }
            }
        }
        
        // Apply pagination
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Update teacher record by ID
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        if (empty($id) || !is_numeric($id)) {
            return false;
        }

        $update_data = $this->prepare_data($data);
        return $this->db->update($this->table, $update_data, ['id' => $id]);
    }

    /**
     * Update teacher by teacher_id
     * @param int $teacher_id
     * @param array $data
     * @return bool
     */
    public function update_by_teacher_id($teacher_id, $data) {
        if (empty($teacher_id)) {
            return false;
        }

        $update_data = $this->prepare_data($data);
        return $this->db->update($this->table, $update_data, ['teacher_id' => $teacher_id]);
    }

    /**
     * Delete teacher record by ID
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        if (empty($id) || !is_numeric($id)) {
            return false;
        }

        return $this->db->delete($this->table, ['id' => $id]);
    }

    /**
     * Delete teacher by teacher_id
     * @param int $teacher_id
     * @return bool
     */
    public function delete_by_teacher_id($teacher_id) {
        if (empty($teacher_id)) {
            return false;
        }

        return $this->db->delete($this->table, ['teacher_id' => $teacher_id]);
    }

    /**
     * Count total records with optional filters
     * @param array $filters
     * @return int
     */
    public function count_records($filters = []) {
        $this->db->from($this->table);
        
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if ($value !== null && $value !== '') {
                    if (in_array($key, ['position', 'career_break', 'break_location', 'job_title', 
                                      'employment_type', 'company', 'location', 'location_type', 'how_find'])) {
                        $this->db->like($key, $value);
                    } else {
                        $this->db->where($key, $value);
                    }
                }
            }
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Search teachers by keyword across multiple fields
     * @param string $keyword
     * @return array
     */
    public function search($keyword) {
        $this->db->from($this->table);
        $this->db->group_start();
        $this->db->like('position', $keyword);
        $this->db->or_like('job_title', $keyword);
        $this->db->or_like('company', $keyword);
        $this->db->or_like('location', $keyword);
        $this->db->or_like('description', $keyword);
        $this->db->group_end();
        $this->db->order_by('id', 'DESC');
        
        return $this->db->get()->result_array();
    }

    /**
     * Check if teacher_id already exists
     * @param int $teacher_id
     * @param int $exclude_id - Exclude this ID from check (for updates)
     * @return bool
     */
    public function exists($teacher_id, $exclude_id = null) {
        $this->db->from($this->table);
        $this->db->where('teacher_id', $teacher_id);
        
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        
        return $this->db->count_all_results() > 0;
    }

    /**
     * Batch insert multiple teacher records
     * @param array $data - Array of teacher records
     * @return bool
     */
    public function batch_create($data) {
        if (empty($data) || !is_array($data)) {
            return false;
        }

        $insert_data = [];
        foreach ($data as $record) {
            $insert_data[] = $this->prepare_data($record);
        }

        return $this->db->insert_batch($this->table, $insert_data);
    }

    /**
     * Prepare and sanitize data for database operations
     * @param array $data
     * @return array
     */
    private function prepare_data($data) {
        $allowed_fields = [
            'teacher_id', 'position', 'career_break', 'break_location',
            'break_start_date', 'break_end_date', 'break_description',
            'job_title', 'employment_type', 'company', 'job_start_date',
            'job_end_date', 'location', 'location_type', 'description',
            'profile_header', 'how_find'
        ];

        $prepared_data = [];

        foreach ($allowed_fields as $field) {
            if (isset($data[$field])) {
                // Handle date fields
                if (in_array($field, ['break_start_date', 'break_end_date', 'job_start_date', 'job_end_date'])) {
                    $prepared_data[$field] = !empty($data[$field]) ? date('Y-m-d', strtotime($data[$field])) : null;
                } else {
                    // Handle text fields
                    $prepared_data[$field] = trim($data[$field]);
                }
            }
        }

        return $prepared_data;
    }

    /**
     * Get last database error message
     * @return string
     */
    public function get_error() {
        $db_error = $this->db->error();
        return $db_error['message'];
    }
}
?>