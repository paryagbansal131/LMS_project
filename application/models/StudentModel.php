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

    /**
     * Get all students from the database
     * 
     * @return array Array of student objects
     */
    public function getAllStudents()
    {
        return $this->db->get('students')->result();
    }

    /**
     * Get student by ID
     * 
     * @param int $id Student ID
     * @return object Student object
     */
    public function getStudentById($id)
    {
        return $this->db->where('id', $id)->get('students')->row();
    }

    /**
     * Get student by student ID (std_id)
     * 
     * @param string $std_id Student ID
     * @return object Student object
     */
    public function getStudentByStudentId($std_id)
    {
        return $this->db->where('std_id', $std_id)->get('students')->row();
    }

    /**
     * Get student by username
     * 
     * @param string $username Student username
     * @return object Student object
     */
    public function getStudentByUsername($username)
    {
        return $this->db->where('username', $username)->get('students')->row();
    }

    /**
     * Get student by email
     * 
     * @param string $email Student email
     * @return object Student object
     */
    public function getStudentByEmail($email)
    {
        return $this->db->where('email', $email)->get('students')->row();
    }

    /**
     * Add a new student
     * 
     * @param array $data Student data
     * @return int|bool ID of the inserted student or FALSE on failure
     */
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

    /**
     * Update student information
     * 
     * @param int $id Student ID
     * @param array $data Updated student data
     * @return boolean True on success, false on failure
     */
    public function updateStudent($id, $data)
    {
        // Clean up data to match database schema
        $student_data = [];

        if (isset($data['std_id']))
            $student_data['std_id'] = $data['std_id'];
        if (isset($data['f_name']))
            $student_data['f_name'] = $data['f_name'];
        if (isset($data['l_name']))
            $student_data['l_name'] = $data['l_name'];
        if (isset($data['username']))
            $student_data['username'] = $data['username'];
        if (isset($data['password']) && !empty($data['password']))
            $student_data['password'] = $data['password']; // Should be hashed
        if (isset($data['phone']))
            $student_data['phone'] = $data['phone'];
        if (isset($data['mobile_no']))
            $student_data['phone'] = $data['mobile_no'];
        if (isset($data['email']))
            $student_data['email'] = $data['email'];
        if (isset($data['father_name']))
            $student_data['father_name'] = $data['father_name'];
        if (isset($data['father_mobile_no']))
            $student_data['father_mobile_no'] = $data['father_mobile_no'];
        if (isset($data['category']))
            $student_data['category'] = $data['category'];
        if (isset($data['semester']))
            $student_data['semester'] = $data['semester'];
        if (isset($data['dob']) && !empty($data['dob']))
            $student_data['dob'] = $data['dob'];
        if (isset($data['date_of_admission']) && !empty($data['date_of_admission']))
            $student_data['date_of_admission'] = $data['date_of_admission'];
        if (isset($data['address']))
            $student_data['address'] = $data['address'];
        if (isset($data['city']))
            $student_data['city'] = $data['city'];
        if (isset($data['pincode']))
            $student_data['pincode'] = $data['pincode'];
        if (isset($data['state']))
            $student_data['state'] = $data['state'];
        if (isset($data['description']))
            $student_data['Description'] = $data['description'];

        if (empty($student_data)) {
            return FALSE; // No data to update
        }

        $this->db->where('id', $id);
        $this->db->update('students', $student_data);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Delete a student
     * 
     * @param int $id Student ID
     * @return boolean True on success, false on failure
     */
    public function deleteStudent($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('students');
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Get students by semester
     * 
     * @param int|array $semester Semester number or array of semester numbers
     * @return array Array of student objects
     */
    public function getStudentsBySemester($semester)
    {
        if (is_array($semester)) {
            $this->db->where_in('semester', $semester);
        } else {
            $this->db->where('semester', $semester);
        }
        return $this->db->get('students')->result();
    }

    /**
     * Promote students to next semester
     * 
     * @return boolean True on success, false on failure
     */
    public function promoteStudents()
    {
        // Promote students from semester 1 to 5
        $this->db->query("UPDATE students SET semester = semester + 1 WHERE semester >= 1 AND semester < 6");

        // Mark students in semester 6 as 'Passout'
        $this->db->query("UPDATE students SET semester = 'Passout' WHERE semester = '6'");

        return ($this->db->affected_rows() > 0);
    }

    /**
     * Update student password with verification
     * 
     * @param int $student_id Student ID
     * @param string $old_password Old password for verification
     * @param string $new_password New password to set
     * @return boolean True on success, false on failure
     */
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

    /**
     * Insert new query 
     * 
     * @param int $student_id Student ID
     * @param string $query Query message
     * @param string $subject Query subject
     * @return int|bool Query ID or FALSE on failure
     */
    public function insertQuery($student_id, $query, $subject = null)
    {
        $student = $this->getStudentById($student_id);

        // Prepare data for insertion
        $data = [
            'student_id' => $student_id,
            'name' => $student->f_name . ' ' . $student->l_name,
            'subject' => $subject,
            'contact_number' => $student->phone,
            'message' => $query,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('queries', $data);
        return $this->db->insert_id();
    }

    /**
     * Insert new feedback
     * 
     * @param int $student_id Student ID
     * @param string $feedback Feedback message
     * @param string $subject Feedback subject
     * @return int|bool Feedback ID or FALSE on failure
     */
    public function insertFeedback($student_id, $feedback, $subject = null)
    {
        $student = $this->getStudentById($student_id);

        // Prepare data for insertion
        $data = [
            'student_id' => $student_id,
            'std_sem' => $student->semester,
            'name' => $student->f_name . ' ' . $student->l_name,
            'subject' => $subject,
            'message' => $feedback,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('feedback', $data);
        return $this->db->insert_id();
    }

    /**
     * Get all queries for a specific student
     * 
     * @param int $student_id Student ID
     * @return array Array of query objects
     */
    public function getQueriesByStudentId($student_id)
    {
        $this->db->where('student_id', $student_id);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('queries')->result();
    }

    /**
     * Get a specific query by ID
     * 
     * @param int $query_id Query ID
     * @return object Query object
     */
    public function getQueryById($query_id)
    {
        $this->db->where('id', $query_id);
        return $this->db->get('queries')->row();
    }
}
