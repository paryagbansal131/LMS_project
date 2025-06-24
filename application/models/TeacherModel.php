<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TeacherModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    
    public function getAllTeachers()
    {
        return $this->db->get('teachers')->result();
    }

    public function getTeacherById($id)
    {
        return $this->db->where('id', $id)->get('teachers')->row();
    }


    public function getTeacherByTeacherId($teacher_id)
    {
        return $this->db->where('teacher_id', $teacher_id)->get('teachers')->row();
    }

    public function getTeacherByUsername($username)
    {
        return $this->db->where('username', $username)->get('teachers')->row();
    }

  
    public function getTeacherByEmail($email)
    {
        return $this->db->where('email', $email)->get('teachers')->row();
    }

    public function addTeacher($data)
    {
        // Validate required fields
        if (
            !isset($data['f_name']) || !isset($data['l_name']) || !isset($data['username']) ||
            !isset($data['password']) || !isset($data['email'])
        ) {
            log_message('error', 'Missing required fields for teacher creation');
            return FALSE;
        }

        // Check if username or email already exists
        $existing_username = $this->getTeacherByUsername($data['username']);
        $existing_email = $this->getTeacherByEmail($data['email']);

        if ($existing_username) {
            log_message('error', 'Teacher username already exists: ' . $data['username']);
            return FALSE;
        }

        if ($existing_email) {
            log_message('error', 'Teacher email already exists: ' . $data['email']);
            return FALSE;
        }

        // Clean up data to match database schema
        $teacher_data = [
            'f_name' => $data['f_name'],
            'l_name' => $data['l_name'],
            'teacher_id' => isset($data['teacher_id']) ? $data['teacher_id'] : NULL,
            'username' => $data['username'],
            'password' => $data['password'], // Should be hashed before passing to this method
            'phone' => $data['phone'] ?? $data['mobile_no'] ?? '',
            'email' => $data['email'],
            'subject_specialization' => $data['specialization'] ?? $data['subject_specialization'] ?? '',
            'state' => $data['state'] ?? '',
            'Description' => $data['description'] ?? $data['Description'] ?? '',
            'dob' => isset($data['dob']) && !empty($data['dob']) ? $data['dob'] : date('Y-m-d'),
            'date_of_joining' => isset($data['date_join']) && !empty($data['date_join']) ? $data['date_join'] : date('Y-m-d'),
            'designation' => $data['designation'] ?? 'teacher',
        ];

        try {
            $this->db->insert('teachers', $teacher_data);
            if ($this->db->affected_rows() > 0) {
                return $this->db->insert_id();
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to add teacher: ' . $e->getMessage());
        }

        return FALSE;
    }

    public function updateTeacher($id, $data)
    {
        // Clean up data to match database schema
        $teacher_data = [];

        if (isset($data['f_name']))
            $teacher_data['f_name'] = $data['f_name'];
        if (isset($data['l_name']))
            $teacher_data['l_name'] = $data['l_name'];
        if (isset($data['teacher_id']))
            $teacher_data['teacher_id'] = $data['teacher_id'];
        if (isset($data['username']))
            $teacher_data['username'] = $data['username'];
        if (isset($data['password']) && !empty($data['password']))
            $teacher_data['password'] = $data['password']; // Should be hashed
        if (isset($data['phone']))
            $teacher_data['phone'] = $data['phone'];
        if (isset($data['mobile_no']))
            $teacher_data['phone'] = $data['mobile_no'];
        if (isset($data['email']))
            $teacher_data['email'] = $data['email'];
        if (isset($data['specialization']))
            $teacher_data['subject_specialization'] = $data['specialization'];
        if (isset($data['subject_specialization']))
            $teacher_data['subject_specialization'] = $data['subject_specialization'];
        if (isset($data['state']))
            $teacher_data['state'] = $data['state'];
        if (isset($data['description']))
            $teacher_data['Description'] = $data['description'];
        if (isset($data['Description']))
            $teacher_data['Description'] = $data['Description'];
        if (isset($data['dob']) && !empty($data['dob']))
            $teacher_data['dob'] = $data['dob'];
        if (isset($data['marital_status']) && !empty($data['marital_status']))
            $teacher_data['marital_status'] = $data['marital_status'];
        if (isset($data['date_of_joining']) && !empty($data['date_of_joining']))
            $teacher_data['date_of_joining'] = $data['date_of_joining'];
        if (isset($data['designation']))
            $teacher_data['designation'] = $data['designation'];
        if (isset($data['role']))
            $teacher_data['role'] = $data['role'];
        if (isset($data['profile_image']))
            $teacher_data['profile_image'] = $data['profile_image'];

        if (empty($teacher_data)) {
            return FALSE; // No data to update
        }

        // Make sure we're updating the correct record
        $existing_teacher = $this->getTeacherById($id);
        if (!$existing_teacher) {
            return FALSE; // Teacher doesn't exist
        }

        $this->db->where('id', $id);
        $this->db->update('teachers', $teacher_data);

        // Return true if changes were made or if no changes were needed (row affected can be 0)
        return TRUE;
    }

    public function deleteTeacher($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('teachers');
        return ($this->db->affected_rows() > 0);
    }

    public function getTeachersBySpecialization($specialization)
    {
        $this->db->like('specialization', $specialization);
        return $this->db->get('teachers')->result();
    }
   
    public function updateTeacherPassword($teacher_id, $old_password, $new_password)
    {
        // First get the teacher to verify the old password
        $teacher = $this->db->where('id', $teacher_id)->get('teachers')->row();
        if (!$teacher) {
            return FALSE;
        }

        // Verify that the old password matches
        if (!password_verify($old_password, $teacher->password)) {
            return FALSE;
        }

        // Hash the new password and update it
        $this->db->where('id', $teacher_id);
        $this->db->update('teachers', ['password' => password_hash($new_password, PASSWORD_BCRYPT)]);

        return ($this->db->affected_rows() > 0);
    }

    // ==================== TEACHER REVIEWS ====================
    public function getPendingReviews() {
        return $this->db->where('status', 'pending')->order_by('created_at', 'DESC')->get('teacher_reviews')->result();
    }
    public function getAllReviews($status = null) {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->order_by('created_at', 'DESC')->get('teacher_reviews')->result();
    }
    public function approveReview($review_id) {
        $this->db->where('id', $review_id);
        return $this->db->update('teacher_reviews', [
            'status' => 'approved',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    public function rejectReview($review_id) {
        $this->db->where('id', $review_id);
        return $this->db->update('teacher_reviews', [
            'status' => 'rejected',
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

}
