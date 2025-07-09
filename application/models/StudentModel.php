<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StudentModel extends CI_Model
{

    private $second_db;
    public function __construct()
    {
        parent::__construct();
        $this->second_db = $this->load->database('second_db', TRUE);
    }

    /**
     * Check if the user is a student
     * 
     * @return boolean Returns true if the user is a student
     */
    public function is_student()
    {
        // In a real implementation, you would check session data
        // For now, we'll just return true to allow access to all pages
        return true;
    }

    public function getAllStudents()
    {
        return $this->second_db->get('students')->result();
    }

    public function getStudentById($id)
    {
        return $this->second_db->where('id', $id)->get('students')->row();
    }

    public function getStudentByStudentId($std_id)
    {
        return $this->second_db->where('std_id', $std_id)->get('students')->row();
    }

    public function getStudentByUsername($username)
    {
        return $this->second_db->where('username', $username)->get('students')->row();
    }

    public function getStudentByEmail($email)
    {
        return $this->second_db->where('email', $email)->get('students')->row();
    }

    public function addStudent($data)
    {
        // Clean up data to match database schema
        $student_data = [
            'std_id' => isset($data['std_id']) ? $data['std_id'] : NULL,
            'f_name' => $data['f_name'],
            'l_name' => $data['l_name'],
            'username' => $data['username'],
            'password' => $data['password'], // Should be hashed before passing to this method
            'phone' => $data['phone'] ?? $data['mobile_no'] ?? '',
            'email' => $data['email'],
            'father_name' => $data['father_name'] ?? '',
            'father_mobile_no' => $data['father_mobile_no'] ?? '',
            'category' => $data['category'] ?? '',
            'semester' => $data['semester'] ?? '1', // Default to first semester if not provided
            'dob' => isset($data['dob']) && !empty($data['dob']) ? $data['dob'] : NULL,
            'date_of_admission' => isset($data['date_join']) && !empty($data['date_join']) ? $data['date_join'] : NULL,
            'address' => $data['address'] ?? '',
            'city' => $data['city'] ?? '',
            'pincode' => isset($data['pincode']) && is_numeric($data['pincode']) ? $data['pincode'] : NULL,
            'state' => $data['state'] ?? '',
            'Description' => $data['description'] ?? ''
        ];

        $this->second_db->insert('students', $student_data);
        if ($this->second_db->affected_rows() > 0) {
            return $this->second_db->insert_id();
        }
        return FALSE;
    }


    public function deleteStudent($id)
    {
        $this->second_db->where('id', $id);
        $this->second_db->delete('students');
        return ($this->second_db->affected_rows() > 0);
    }


    public function updateStudentPassword($student_id, $old_password, $new_password)
    {
        // First get the student to verify the old password
        $student = $this->second_db->where('id', $student_id)->get('students')->row();
        if (!$student) {
            return FALSE;
        }

        // Verify that the old password matches
        if (!password_verify($old_password, $student->password)) {
            return FALSE;
        }

        // Hash the new password and update it
        $this->second_db->where('id', $student_id);
        $this->second_db->update('students', ['password' => password_hash($new_password, PASSWORD_BCRYPT)]);

        return ($this->second_db->affected_rows() > 0);
    }


    public function get_student_by_id($id) {
        return $this->second_db->get_where('students', ['id' => $id])->row();
    }

    public function update_student_status($id, $status) {
        $this->second_db->where('id', $id);
        return $this->second_db->update('students', ['status' => $status]);
    }

    public function update_student($id, $data)
    {
        $this->second_db->where('id', $id);
        return $this->second_db->update('students', $data);
    }

    public function get_students_paginated($limit, $offset)
    {
        return $this->second_db->limit($limit, $offset)->get('students')->result();
    }

    public function count_all_students()
    {
        return $this->second_db->count_all('students');
    }
    // In your StudentModel.php

public function count_students_by_ids($ids) {
    if (empty($ids)) {
        return 0;
    }
    $this->second_db->where_in('id', $ids); 
    return $this->second_db->count_all_results('students'); // 'students' is your table name
}

public function get_students_by_ids_paginated($ids, $limit, $offset) {
    if (empty($ids)) {
        return [];
    }
    $this->second_db->where_in('id', $ids);
    $this->second_db->limit($limit, $offset);
    $query = $this->second_db->get('students'); 
    return $query->result(); 
}
}
