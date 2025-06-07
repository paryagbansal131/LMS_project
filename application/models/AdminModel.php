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


    // this is for instructor registration page 
    public function getTeachers()
    {
        return $this->db->get('teachers')->result();
    }

    public function getTeachersById($id)
    {
        return $this->db->where('id', $id)->get('teachers')->row();
    }

    public function addTeacher($data)
    {
        // Insert the data directly
        $this->db->insert('teachers', $data);

        // Check if insertion was successful
        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        } else {
            return FALSE;
        }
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
        if (isset($data['date_join']) && !empty($data['date_join']))
            $teacher_data['date_of_joining'] = $data['date_join'];
        if (isset($data['marital_status']))
            $teacher_data['marital_status'] = $data['marital_status'];
        if (isset($data['role']))
            $teacher_data['role'] = $data['role'];
        if (isset($data['profile_image']))
            $teacher_data['profile_image'] = $data['profile_image'];

        if (empty($teacher_data)) {
            return FALSE; // No data to update
        }

        $this->db->where('id', $id);
        $this->db->update('teachers', $teacher_data);
        return ($this->db->affected_rows() > 0);
    }

    public function deleteTeacher($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('teachers');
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
            $student_data['Description'] = $data['description'];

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

}
