<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StudentModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database('mcb');
        $this->load->database('students');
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
        return $this->db->get('students')->result();
    }

    public function getStudentById($id)
    {
        return $this->db->where('id', $id)->get('students')->row();
    }

    public function getStudentByStudentId($std_id)
    {
        return $this->db->where('std_id', $std_id)->get('students')->row();
    }

    public function getStudentByUsername($username)
    {
        return $this->db->where('username', $username)->get('students')->row();
    }

    public function getStudentByEmail($email)
    {
        return $this->db->where('email', $email)->get('students')->row();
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

        $this->db->insert('students', $student_data);
        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        }
        return FALSE;
    }


    public function deleteStudent($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('students');
        return ($this->db->affected_rows() > 0);
    }


    public function updateStudentPassword($student_id, $old_password, $new_password)
    {
        // First get the student to verify the old password
        $student = $this->db->where('id', $student_id)->get('students')->row();
        if (!$student) {
            return FALSE;
        }

        // Verify that the old password matches
        if (!password_verify($old_password, $student->password)) {
            return FALSE;
        }

        // Hash the new password and update it
        $this->db->where('id', $student_id);
        $this->db->update('students', ['password' => password_hash($new_password, PASSWORD_BCRYPT)]);

        return ($this->db->affected_rows() > 0);
    }


    public function get_student_by_id($id) {
        return $this->db->get_where('students', ['id' => $id])->row();
    }

    public function update_student_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('students', ['status' => $status]);
    }
}
