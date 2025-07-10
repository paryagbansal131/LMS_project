<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database('admin');

        // $this->username = 'Admin';
        // $this->role = 'Admin Student';
        // $this->password = 'Admin';
        // $this->db->where('email', 'paryag.bansal131@gmail.com')->get('admin')->row();

    }

    public function getAllAdmins()
    {
        return $this->db->get('admin')->result();
    }

    public function getAdminByAdminId($admin_id)
    {
        return $this->db->where('id', $admin_id)->get('admin')->row();
    }

    public function getAdminByUsername($username)
    {
        return $this->db->where('username', $username)->get('admin')->row();
    }

    public function getAdminByEmail($email)
    {
        return $this->db->where('email', $email)->get('admin')->row();
    }


    public function searchAdmins($search_term)
    {
        $this->db->like('f_name', $search_term);
        $this->db->or_like('l_name', $search_term);
        $this->db->or_like('email', $search_term);
        return $this->db->get('admin')->result();
    }



    // CREATE - Add new teacher
    public function addTeacher($data)
    {
        $this->db->insert('teachers', $data);

        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        } else {
            return FALSE;
        }
    }

    // READ - Get all teachers with optional filters and pagination
    public function getTeachers($filters = array(), $limit = null, $offset = null)
    {
        $this->db->select('*')->from('teachers');

        // Apply search filter
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $this->db->group_start();
            $this->db->like('f_name', $search);
            $this->db->or_like('l_name', $search);
            $this->db->or_like('teacher_id', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('phone', $search);
            $this->db->or_like('username', $search);
            $this->db->or_like('subject_specialization', $search);
            $this->db->or_like('designation', $search);
            $this->db->group_end();
        }

        // Apply status filter
        if (isset($filters['status']) && !empty($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }

        // Apply ordering
        $this->db->order_by('created_at', 'DESC');

        // Apply pagination
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get all teachers without pagination (for export)


    // READ - Get teacher by ID
    public function getTeacherById($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('teachers');
        return $query->row();
    }

    // READ - Get teacher by teacher_id
    public function getTeacherByTeacherId($teacher_id)
    {
        $this->db->where('teacher_id', $teacher_id);
        $query = $this->db->get('teachers');
        return $query->row();
    }

    // COUNT - Count total teachers with filters
    public function countTeachers($filters = array())
    {
        $this->db->from('teachers');

        // Apply search filter
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $this->db->group_start();
            $this->db->like('f_name', $search);
            $this->db->or_like('l_name', $search);
            $this->db->or_like('teacher_id', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('phone', $search);
            $this->db->or_like('username', $search);
            $this->db->or_like('subject_specialization', $search);
            $this->db->or_like('designation', $search);
            $this->db->group_end();
        }

        // Apply status filter
        if (isset($filters['status']) && !empty($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }

        return $this->db->count_all_results();
    }

    // UPDATE - Update teacher information
    public function updateTeacher($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('teachers', $data);

        return ($this->db->affected_rows() > 0);
    }

    // DELETE - Delete teacher
    public function deleteTeacher($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('teachers');

        return ($this->db->affected_rows() > 0);
    }

    // VALIDATION HELPERS

    // Check if teacher_id exists (for uniqueness validation)
    public function checkTeacherIdExists($teacher_id, $exclude_id = null)
    {
        $this->db->where('teacher_id', $teacher_id);

        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }

        $query = $this->db->get('teachers');
        return ($query->num_rows() > 0);
    }

    // Check if email exists (for uniqueness validation)
    public function checkUniqueEmail($email, $exclude_id = null)
    {
        $this->db->where('email', $email);

        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }

        $query = $this->db->get('teachers');
        return ($query->num_rows() > 0);
    }

    // Check if username exists (for uniqueness validation)
    public function checkUniqueUsername($username, $exclude_id = null)
    {
        $this->db->where('username', $username);

        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }

        $query = $this->db->get('teachers');
        return ($query->num_rows() > 0);
    }

    // STATISTICS AND REPORTING

    // Get teacher statistics
    public function getTeacherStats()
    {
        $stats = array();

        // Total teachers
        $stats['total'] = $this->db->count_all('teachers');

        // Active teachers
        $this->db->where('status', 'active');
        $stats['active'] = $this->db->count_all_results('teachers');

        // Inactive teachers
        $this->db->where('status', 'inactive');
        $stats['inactive'] = $this->db->count_all_results('teachers');

        // Suspended teachers
        $this->db->where('status', 'suspended');
        $stats['suspended'] = $this->db->count_all_results('teachers');

        // Blocked teachers
        $this->db->where('status', 'block');
        $stats['blocked'] = $this->db->count_all_results('teachers');

        // Recently added (last 30 days)
        $this->db->where('created_at >=', date('Y-m-d H:i:s', strtotime('-30 days')));
        $stats['recent'] = $this->db->count_all_results('teachers');

        return $stats;
    }

    // Get teachers by status
    public function getTeachersByStatus($status)
    {
        $this->db->where('status', $status);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('teachers');
        return $query->result();
    }

    // Get teachers by subject specialization
    public function getTeachersBySubject($subject)
    {
        $this->db->where('subject_specialization', $subject);
        $this->db->where('status', 'active');
        $this->db->order_by('f_name', 'ASC');
        $query = $this->db->get('teachers');
        return $query->result();
    }

    // Get recently added teachers
    public function getRecentTeachers($limit = 5)
    {
        $this->db->select('id, f_name, l_name, teacher_id, email, status, created_at');
        $this->db->from('teachers');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);

        $query = $this->db->get();
        return $query->result();
    }

    // ADVANCED QUERIES

    // Get teachers with experience filter
    public function getTeachersByExperience($min_experience = null, $max_experience = null)
    {
        if ($min_experience !== null) {
            $this->db->where('experience >=', $min_experience);
        }

        if ($max_experience !== null) {
            $this->db->where('experience <=', $max_experience);
        }

        $this->db->where('status', 'active');
        $this->db->order_by('experience', 'DESC');

        $query = $this->db->get('teachers');
        return $query->result();
    }

    // Get teachers with rating filter
    public function getTeachersByRating($min_rating = null)
    {
        if ($min_rating !== null) {
            $this->db->where('rating >=', $min_rating);
        }

        $this->db->where('status', 'active');
        $this->db->order_by('rating', 'DESC');

        $query = $this->db->get('teachers');
        return $query->result();
    }

    // Get subject specializations list
    public function getSubjectSpecializations()
    {
        $this->db->select('subject_specialization');
        $this->db->distinct();
        $this->db->from('teachers');
        $this->db->where('subject_specialization IS NOT NULL');
        $this->db->where('subject_specialization !=', '');
        $this->db->order_by('subject_specialization', 'ASC');

        $query = $this->db->get();
        return $query->result();
    }

    // Get designations list
    public function getDesignations()
    {
        $this->db->select('designation');
        $this->db->distinct();
        $this->db->from('teachers');
        $this->db->where('designation IS NOT NULL');
        $this->db->where('designation !=', '');
        $this->db->order_by('designation', 'ASC');

        $query = $this->db->get();
        return $query->result();
    }

    // BULK OPERATIONS

    // Bulk update teacher status
    public function bulkUpdateStatus($teacher_ids, $status)
    {
        if (empty($teacher_ids)) {
            return FALSE;
        }

        $update_data = array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where_in('id', $teacher_ids);
        $this->db->update('teachers', $update_data);

        return ($this->db->affected_rows() > 0);
    }

    // Bulk delete teachers
    public function bulkDeleteTeachers($teacher_ids)
    {
        if (empty($teacher_ids)) {
            return FALSE;
        }

        $this->db->where_in('id', $teacher_ids);
        $this->db->delete('teachers');

        return ($this->db->affected_rows() > 0);
    }

    // AUTHENTICATION RELATED

    // Get teacher by email and password (for login)
    public function getTeacherByEmailPassword($email, $password)
    {
        $this->db->where('email', $email);
        $this->db->where('status', 'active');
        $query = $this->db->get('teachers');

        if ($query->num_rows() == 1) {
            $teacher = $query->row();
            if (password_verify($password, $teacher->password)) {
                return $teacher;
            }
        }

        return FALSE;
    }

    // Get teacher by username and password (for login)
    public function getTeacherByUsernamePassword($username, $password)
    {
        $this->db->where('username', $username);
        $this->db->where('status', 'active');
        $query = $this->db->get('teachers');

        if ($query->num_rows() == 1) {
            $teacher = $query->row();
            if (password_verify($password, $teacher->password)) {
                return $teacher;
            }
        }

        return FALSE;
    }

    // Update teacher password
    public function updateTeacherPassword($id, $new_password)
    {
        $update_data = array(
            'password' => password_hash($new_password, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where('id', $id);
        $this->db->update('teachers', $update_data);

        return ($this->db->affected_rows() > 0);
    }

    // Update teacher last login
    public function updateLastLogin($id)
    {
        $update_data = array(
            'last_login' => date('Y-m-d H:i:s')
        );

        $this->db->where('id', $id);
        $this->db->update('teachers', $update_data);

        return ($this->db->affected_rows() > 0);
    }

    // this is for student registration page
    public function getStudents()
    {
        return $this->db->get('students')->result();
    }


    public function getStudentById($id)
    {
        return $this->db->where('id', $id)->get('students')->row();
    }

    public function addStudent($data)
    {
        // Insert the data directly
        $this->db->insert('students', $data);

        // Check if insertion was successful
        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        } else {
            return FALSE;
        }
    }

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
        if (isset($data['date_join']) && !empty($data['date_join']))
            $student_data['date_of_admission'] = $data['date_join'];
        if (isset($data['address']))
            $student_data['address'] = $data['address'];
        if (isset($data['city']))
            $student_data['city'] = $data['city'];
        if (isset($data['pincode']))
            $student_data['pincode'] = $data['pincode'];
        if (isset($data['state']))
            $student_data['state'] = $data['state'];
        if (isset($data['description']))
            if (empty($student_data)) {
                return FALSE; // No data to update
            }

        $this->db->where('id', $id);
        $this->db->update('students', $student_data);
        return ($this->db->affected_rows() > 0);
    }

    public function deleteStudent($id)
    {
        $this->db->where('id', $id)->delete('students');
        return ($this->db->affected_rows() > 0);
    }


    // this is for manage admin part 
    public function addAdmin($data)
    {
        // Validate required fields
        if (
            !isset($data['f_name']) || !isset($data['l_name']) || !isset($data['username']) ||
            !isset($data['password']) || !isset($data['email'])
        ) {
            return FALSE;
        }

        // Clean up data to match database schema
        $admin_data = [
            'admin_id' => isset($data['admin_id']) ? $data['admin_id'] : '',
            'f_name' => $data['f_name'],
            'l_name' => $data['l_name'],
            'username' => $data['username'],
            'password' => $data['password'], // Should be hashed before passing to this method
            'phone' => $data['phone'] ?? '',
            'email' => $data['email'],
            'company_name' => $data['company_name'],
            'company_logo' => $data['company_logo'],
            'max_courses' => $data['l_courses'],
            'max_teachers' => $data['l_teacher'],
            'max_students' => $data['l_student'],
            'admin_type' => $data['type']

        ];

        // Check if username or email already exists
        $existing_username = $this->getAdminByUsername($admin_data['username']);
        $existing_email = $this->getAdminByEmail($admin_data['email']);

        if ($existing_username || $existing_email) {
            return FALSE; // Username or email already exists
        }

        try {
            $this->db->insert('admin', $admin_data);
            if ($this->db->affected_rows() > 0) {
                return $this->db->insert_id();
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to add admin: ' . $e->getMessage());
        }

        return FALSE;
    }

    public function updateAdmin($id, $data)
    {
        // Clean up data to match database schema
        $admin_data = [];

        if (isset($data['admin_id']))
            $admin_data['admin_id'] = $data['admin_id'];
        if (isset($data['f_name']))
            $admin_data['f_name'] = $data['f_name'];
        if (isset($data['l_name']))
            $admin_data['l_name'] = $data['l_name'];
        if (isset($data['username']))
            $admin_data['username'] = $data['username'];
        if (isset($data['password']) && !empty($data['password']))
            $admin_data['password'] = $data['password']; // Should be hashed
        if (isset($data['phone']))
            $admin_data['phone'] = $data['phone'];
        if (isset($data['email']))
            $admin_data['email'] = $data['email'];
        if (isset($data['department']))
            $admin_data['department'] = $data['department'];
        if (isset($data['hod_sem']))
            $admin_data['hod_sem'] = $data['hod_sem'];
        if (isset($data['joining_date']) && !empty($data['joining_date']))
            $admin_data['joining_date'] = $data['joining_date'];
        if (isset($data['dob']) && !empty($data['dob']))
            $admin_data['dob'] = $data['dob'];
        if (isset($data['designation']))
            $admin_data['designation'] = $data['designation'];
        if (isset($data['city']))
            $admin_data['city'] = $data['city'];
        if (isset($data['state']))
            $admin_data['state'] = $data['state'];
        if (isset($data['address']))
            $admin_data['address'] = $data['address'];
        if (isset($data['description']))
            $admin_data['description'] = $data['description'];
        if (isset($data['profile_image']))
            $admin_data['profile_image'] = $data['profile_image'];
        if (isset($data['company_name']))
            $admin_data['company_name'] = $data['company_name'];
        if (isset($data['company_logo']))
            $admin_data['company_logo'] = $data['company_logo'];
        if (isset($data['admin_type']))
            $admin_data['admin_type'] = $data['admin_type'];
        if (isset($data['max_courses']))
            $admin_data['max_courses'] = $data['max_courses'];
        if (isset($data['max_teachers']))
            $admin_data['max_teachers'] = $data['max_teachers'];
        if (isset($data['max_students']))
            $admin_data['max_students'] = $data['max_students'];

        if (empty($admin_data)) {
            return FALSE; // No data to update
        }

        // Make sure we're updating the correct record
        $existing_admin = $this->getAdminByAdminId($id);
        if (!$existing_admin) {
            return FALSE; // Admin doesn't exist
        }

        $this->db->where('id', $id);
        $this->db->update('admin', $admin_data);

        // Return true if changes were made or if no changes were needed (row affected can be 0)
        return TRUE;
    }

    public function deleteAdmin($id)
    {
        $this->db->where('id', $id)->delete('admin');
        return ($this->db->affected_rows() > 0);
    }


    public function updateAdminPassword($admin_id, $old_password, $new_password)
    {
        // First get the admin to verify the old password
        $admin = $this->db->where('id', $admin_id)->get('admin')->row();
        if (!$admin) {
            return FALSE;
        }

        // Verify that the old password matches
        if (!password_verify($old_password, $admin->password)) {
            return FALSE;
        }

        // Hash the new password and update it
        $this->db->where('id', $admin_id);
        $this->db->update('admin', ['password' => password_hash($new_password, PASSWORD_BCRYPT)]);

        return ($this->db->affected_rows() > 0);
    }

    // Validate admin password by email
    public function validate_password($email, $password)
    {
        $admin = $this->getAdminByEmail($email);
        if ($admin && isset($admin->password)) {
            return password_verify($password, $admin->password);
        }
        return false;
    }

    public function get_teachers_paginated($limit, $offset)
    {
        return $this->db->limit($limit, $offset)->get('teachers')->result();
    }
    public function count_all_teachers()
    {
        return $this->db->count_all('teachers');
    }

    /**
     * Get all unique skills from teachers_skills table
     */
    public function getAllSkills()
    {
        $this->db->distinct();
        $this->db->select('skill');
        $this->db->from('teachers_skills');
        $this->db->order_by('skill', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get teachers filtered by skills and/or teacher_id
     * @param array $filters (keys: 'skills', 'teacher_id', 'search', ...)
     * @param int|null $limit
     * @param int|null $offset
     * @return array
     */
    public function getTeachersAdvanced($filters = array(), $limit = null, $offset = null, $admin_id = null)
    {
        $this->db->select('teachers.*');
        $this->db->from('teachers');
        $this->db->where('created_by_admin', $admin_id);
        // Dynamic search
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $this->db->group_start();
            $this->db->like('teachers.f_name', $search);
            $this->db->or_like('teachers.l_name', $search);
            $this->db->or_like('teachers.email', $search);
            $this->db->or_like('teachers.phone', $search);
            $this->db->or_like('teachers.username', $search);
            $this->db->or_like('teachers.subject_specialization', $search);
            $this->db->or_like('teachers.designation', $search);
            // If search is numeric or contains numbers, search teacher_id
            if (preg_match('/\d/', $search)) {
                $this->db->or_like('teachers.teacher_id', $search);
            }
            // Join with skills for skill search
            $this->db->or_where("teachers.teacher_id IN (SELECT teacher_id FROM teachers_skills WHERE skill LIKE '%" . $this->db->escape_like_str($search) . "%')");
            $this->db->group_end();
        }
        $this->db->order_by('teachers.created_at', 'DESC');
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function getTeachersAdmin($admin_id)
    {
        $this->db->select('*');
        $this->db->from('teachers');
        $this->db->where('created_by_admin', $admin_id);

        $query = $this->db->get();
        return $query->result();
    }

}
