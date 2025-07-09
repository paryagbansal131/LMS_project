<?php
defined('BASEPATH') or exit('No direct script access allowed');

class super_adminController extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('email');
        $this->load->model('super_adminModel');
        $this->load->model('AdminModel');
        $this->load->model('TeacherModel');
        $this->load->model('StudentModel');
        $this->load->model('ExperienceModel');
        $this->load->model('CourseModel');
        $this->load->model('CategoryModel');
        $this->load->model('SkillModel');
        $this->load->model('PaymentModel');
        $this->load->model('OrderModel');
        $this->load->model('QualificationModel');
        $this->load->model('DocumentModel');
        $this->load->model('RoleModel');
        $this->load->model('FeatureModel');
        $this->load->model('SiteSettingsModel');
        $this->load->library('upload');

        $this->user_id = $this->session->userdata('temp_user_id');
        //$this->user_id = 1;
        $this->role = $this->session->userdata('temp_role');
        $this->email = $this->session->userdata('temp_email');

        if (!$this->user_id || !$this->role) {
            redirect('login');
        }

        // Load user data based on role
        if ($this->role === 'super_admin') {
            //$user = $this->super_adminModel->getAdminByAdminId(1);
            $user = $this->super_adminModel->getAdminByAdminId($this->user_id);
        }


        // Unified data array for all views
        $this->data = [
            'user' => $user,
            'role' => 'super_admin',
            'username' => $user->username ?? ($user->f_name . ' ' . $user->l_name),
            'email' => $user->email,
            'f_name' => $user->f_name ?? '',
            'l_name' => $user->l_name ?? '',
            'phone' => $user->phone ?? ''
        ];
    }


    public function index()
    {
        $this->load->view('super_admin/index', $this->data);
    }

    public function courses()
    {
        $this->load->view('super_admin/courses', $this->data);
    }
    public function create_courses()
    {
        $this->load->view('super_admin/create_courses', $this->data);
    }
    public function course_overview()
    {
        $this->load->view('super_admin/course_overview', $this->data);
    }
    public function edit_courses()
    {
        $this->load->view('super_admin/course_edit', $this->data);
    }
    public function course_checkout_payments()
    {
        $this->load->view('super_admin/course_checkout', $this->data);
    }
    public function users_teacher()
    {
        $this->load->view('super_admin/user_manage_teacher', $this->data);
    }

    private function get_student_ids_by_teacher($teacher_id = null)
    {
        $student_ids = [];

        $courses = $this->CourseModel->get_courses_by_instructor($teacher_id);
        foreach ($courses as $course) {
            $orders = $this->OrderModel->get_order_by_course_id($course->id);
            foreach ($orders as $order) {
                $student_ids[] = $order->user_id;
            }
        }

        return array_unique($student_ids);
    }

    public function teachers_student($teacher_id = null)
    {
        $data = $this->data;
        $relevant_student_ids = $this->get_student_ids_by_teacher($teacher_id);
        $limit = 12;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1) {
            $page = 1;
        }
        $offset = ($page - 1) * $limit;
        $total_students = $this->StudentModel->count_students_by_ids($relevant_student_ids);
        $total_pages = ceil($total_students / $limit);
        $data['students'] = $this->StudentModel->get_students_by_ids_paginated($relevant_student_ids, $limit, $offset);

        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['total_students'] = $total_students;
        $data['teacher_id'] = $teacher_id;

        $this->load->view('super_admin/user_manage_student', $data);
    }
    private function get_student_ids_by_admin($admin_id = null)
    {
        $student_ids = [];

        $teachers = $this->AdminModel->getTeachersAdmin($admin_id);
        foreach ($teachers as $teacher) {
            $courses = $this->CourseModel->get_courses_by_instructor($teacher->id);
            $total_course = count($teachers);
            foreach ($courses as $course) {
                $orders = $this->OrderModel->get_order_by_course_id($course->id);
                $total_order = count($teachers);
                foreach ($orders as $order) {
                    $student_ids[] = $order->user_id;
                }
            }
        }
        $total_teachers = count($teachers);

        $limit_data = array(
            'total_crs' => $total_course,
            'total_std' => $total_order,
            'total_tchr' => $total_teachers
        );
        $this->super_adminModel->update_admin_limits($admin_id, $limit_data);
              
        // update_admin_limits
        return array_unique($student_ids);
    }


    public function user_manage_student($admin_id = null)
    {
        $data = $this->data;
        $relevant_student_ids = $this->get_student_ids_by_admin($admin_id);
        $limit = 12;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1) {
            $page = 1;
        }
        $offset = ($page - 1) * $limit;
        $total_students = $this->StudentModel->count_students_by_ids($relevant_student_ids);
        $total_pages = ceil($total_students / $limit);
        $data['students'] = $this->StudentModel->get_students_by_ids_paginated($relevant_student_ids, $limit, $offset);

        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['total_students'] = $total_students;
        $data['admin_id'] = $admin_id;

        $this->load->view('super_admin/user_manage_student', $data);
    }


    public function block_student($id)
    {
        $data = $this->data;
        $this->load->model('StudentModel');
        $student = $this->StudentModel->get_student_by_id($id);
        if ($student) {
            $new_status = ($student->status == 'active') ? 'inactive' : 'active';
            $this->StudentModel->update_student_status($id, $new_status);
            $this->session->set_flashdata('success', 'Student status updated.');
        } else {
            $this->session->set_flashdata('error', 'Student not found.');
        }
        redirect('manage_admin');
    }
    public function student_overview_admin($id)
    {
        $data = $this->data;
        $this->load->model('StudentModel');
        $data['student'] = $this->StudentModel->get_student_by_id($id);
        $this->load->view('super_admin/student_overview_admin', $data);
    }
    public function edit_student($id)
    {
        $data = $this->data;
        $this->load->model('StudentModel');
        $student = $this->StudentModel->get_student_by_id($id);
        if (!$student) {
            $this->session->set_flashdata('error', 'Student not found.');
            redirect('user_manage_student');
        }
        $data = $this->data;
        $data['student'] = $student;
        $this->load->view('super_admin/student_edit', $data);
    }
    public function update_student($id)
    {
        $this->load->model('StudentModel');
        $student = $this->StudentModel->get_student_by_id($id);
        if (!$student) {
            $this->session->set_flashdata('error', 'Student not found.');
            redirect('user_manage_student');
        }
        $update_data = [
            'std_id' => $this->input->post('std_id'),
            'f_name' => $this->input->post('f_name'),
            'l_name' => $this->input->post('l_name'),
            'username' => $this->input->post('username'),
            'phone' => $this->input->post('phone'),
            'email' => $this->input->post('email'),
            'dob' => $this->input->post('dob'),
            'description' => $this->input->post('description'),
            'city' => $this->input->post('city'),
            'address' => $this->input->post('address'),
            'pincode' => $this->input->post('pincode'),
            'state' => $this->input->post('state'),
            'status' => $this->input->post('status'),
            'courses_in' => $this->input->post('courses_in'),
            'facebook_link' => $this->input->post('facebook_link'),
            'twitter_link' => $this->input->post('twitter_link'),
            'linked_in_link' => $this->input->post('linked_in_link'),
            'insta_link' => $this->input->post('insta_link'),
            'website' => $this->input->post('website'),
            'github_link' => $this->input->post('github_link'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        // Password update (optional)
        if ($this->input->post('password')) {
            $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }
        // Profile image upload
        if (!empty($_FILES['profile_image']['name'])) {
            $config['upload_path'] = './uploads/profile/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['file_name'] = 'student_' . $id . '_' . time();
            $this->load->library('upload', $config);
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }
            $this->upload->initialize($config);
            if ($this->upload->do_upload('profile_image')) {
                $upload_data = $this->upload->data();
                $update_data['profile_pic'] = 'uploads/profile/' . $upload_data['file_name'];
                // Optionally delete old image
                if (!empty($student->profile_image) && file_exists('./' . $student->profile_image)) {
                    unlink('./' . $student->profile_image);
                }
            } else {
                $this->session->set_flashdata('error', 'Profile image upload failed: ' . $this->upload->display_errors());
                redirect('edit_student_admin/' . $id);
                return;
            }
        }
        $result = $this->StudentModel->update_student($id, $update_data);
        if ($result) {
            $this->session->set_flashdata('success', 'Student updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update student.');
        }
        redirect('edit_student_admin/' . $id);
    }


    // adin controles
    public function profile_manage_super_admin()
    {
        $data = $this->data;
        $data['super_admin'] = $this->super_adminModel->getAdminByAdminId($this->user_id);
          if (isset($_POST['update_profile'])) {

            $id = $this->input->post('id');
            $f_name = $this->input->post('f_name');
            $l_name = $this->input->post('l_name');
            $username = $this->input->post('username');

            $data = array(

                // 'website' => $this->input->post('website'),
                // 'x_link' => $this->input->post('x_link'),
                // 'insta_link' => $this->input->post('insta_link'),
                // 'linked_in_link' => $this->input->post('linked_in_link'),
                // 'github' => $this->input->post('github'),

                'f_name' => $this->input->post('f_name'),
                'l_name' => $this->input->post('l_name'),
                'username' => $this->input->post('username'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                // 'achievements' => $this->input->post('achievement'),
                'date_of_joining' => $this->input->post('date_of_joining'),
                'zip_code' => $this->input->post('zip_code'),
                'addr' => $this->input->post('current_addr'),
                'state' => $this->input->post('state'),
                'description' => $this->input->post('description'),
                // 'dob' => $this->input->post('dob'),
                'updated_at' => date('Y-m-d H:i:s')
            );

            $result = $this->super_adminModel->updateAdmin($id, $data);

            if ($result) {
                $this->session->set_flashdata('success', 'Profile updated successfully.');

                if ($this->session->userdata('user_id') == $id) {
                    $this->session->set_userdata([
                        'f_name' => $f_name,
                        'l_name' => $l_name,
                        'username' => $username
                    ]);
                }

            } else {
                $this->session->set_flashdata('error', 'Failed to update profile. Please try again.');
            }

            redirect('profile_manage_super_admin');
            return;

        }
        if (isset($_POST['update_password'])) {

            $id = $this->input->post('id');
            $current_password = $this->input->post('old_password');
            $new_pass = $this->input->post('new_password');
            $repeat_new_pass = $this->input->post('confirm_password');


            if (empty($current_password) || empty($new_pass) || empty($repeat_new_pass)) {
                $this->session->set_flashdata('error', 'All password fields are required.');
                redirect('profile_manage_super_admin');
                return;
            }

            if ($repeat_new_pass !== $new_pass) {
                $this->session->set_flashdata('error', 'New passwords do not match. Please try again.');
                redirect('profile_manage_super_admin');
                return;
            }

            // Validate password strength (minimum 6 characters)
            if (strlen($new_pass) < 6) {
                $this->session->set_flashdata('error', 'Password must be at least 6 characters long.');
                redirect('profile_manage_super_admin');
                return;
            }

            // $user = $this->super_adminModel->getAdminByAdminId($this->user_id);

            // $hashed_password = $user->unique_code;

            // if (!password_verify($current_password, $hashed_password)) {
            //     $this->session->set_flashdata('error', 'Current password is incorrect.');
            //     redirect('profile_manage_super_admin');
            //     return;
            // }

            $password_data = array(
                // 'unique_code' => password_hash($new_pass, PASSWORD_BCRYPT),
                'unique_code' => $new_pass,
                'updated_at' => date('Y-m-d H:i:s')
            );

            $result = $this->super_adminModel->updateAdmin($id, $password_data);

            if ($result) {
                $this->session->set_flashdata('success', 'Password updated successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to update password. Please try again.');
            }

            redirect('profile_manage_super_admin');
            return;


        }
        $this->load->view('super_admin/profile_settings_admin', $data);
    }
    public function Manage_admins()
    {
        $data = $this->data;

        // Load admin data
        $data['admins'] = $this->AdminModel->getAllAdmins();

        // If form is submitted to add or update admin
        if (isset($_POST['admin_add']) || isset($_POST['admin_update'])) {
            // Validate required fields
            if (empty($this->input->post('f_name')) || empty($this->input->post('l_name')) || empty($this->input->post('email')) || empty($this->input->post('username'))) {
                $this->session->set_flashdata('error', 'All required fields must be filled');
                redirect('manage_admin');
                return;
            }

            // Create admin data array from form
            $admin_data = [
                'f_name' => $this->input->post('f_name'),
                'l_name' => $this->input->post('l_name'),
                'email' => $this->input->post('email'),
                'username' => $this->input->post('username'),
                'phone' => $this->input->post('phone'),
                'company_name' => $this->input->post('company_n'),
                'company_logo' => $this->input->post('logo_c'),
                'max_courses' => $this->input->post('l_courses'),
                'max_teachers' => $this->input->post('l_teacher'),
                'max_students' => $this->input->post('l_student'),
                'admin_type' => $this->input->post('type')
            ];

            $current_logo = $this->input->post('current_logo'); // Get current logo name from hidden field

            // --- File Upload Handling ---
            $logo_upload_successful = true;
            $upload_data = [];

            // Check if a new file has been selected for upload
            if (!empty($_FILES['logo_c']['name'])) {
                $config['upload_path'] = './uploads/company_logos/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size'] = 2048;
                $config['encrypt_name'] = TRUE;

                $this->upload->initialize($config); // Initialize with new config

                if ($this->upload->do_upload('logo_c')) {
                    $upload_data = $this->upload->data();
                    $admin_data['company_logo'] = $upload_data['file_name'];

                    // If updating and a new logo is uploaded, delete the old one
                    if (isset($_POST['admin_update']) && !empty($current_logo) && $current_logo !== $upload_data['file_name']) {
                        $old_logo_path = './uploads/logos/' . $current_logo;
                        if (file_exists($old_logo_path)) {
                            unlink($old_logo_path); // Delete old logo file
                        }
                    }
                } else {
                    $this->session->set_flashdata('error', 'Logo upload failed: ' . $this->upload->display_errors());
                    redirect('manage_admin');
                    return;
                }
            } else {

                if (isset($_POST['admin_update'])) {
                    $admin_data['company_logo'] = $current_logo;
                } else {
                    $admin_data['company_logo'] = null;
                }
            }
            if ($this->input->post('password') && !empty($this->input->post('password'))) {
                $admin_data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            }
            try {
                if (isset($_POST['admin_update'])) {
                    // Update existing admin
                    $admin_id = $this->input->post('admin_id');
                    if (empty($admin_id)) {
                        $this->session->set_flashdata('error', 'Admin ID is missing');
                        redirect('manage_admin');
                        return;
                    }


                    $result = $this->AdminModel->updateAdmin($admin_id, $admin_data);
                    if ($result) {
                        $this->session->set_flashdata('success', 'Administrator updated successfully');
                    } else {
                        // Check if the admin exists
                        $admin = $this->AdminModel->getAdminByAdminId($admin_id);
                        if (!$admin) {
                            $this->session->set_flashdata('error', 'Administrator not found with ID: ' . $admin_id);
                        } else {
                            $this->session->set_flashdata('error', 'No changes were made to the administrator record');
                        }
                    }

                } else if (isset($_POST['admin_add'])) {

                    // Add new admin - password is required for new admins
                    if (empty($this->input->post('password'))) {
                        $this->session->set_flashdata('error', 'Password is required for new administrators');
                        redirect('manage_admin');
                        return;
                    }

                    // Create admin data array from form
                    $admin_data = [
                        'f_name' => $this->input->post('f_name'),
                        'l_name' => $this->input->post('l_name'),
                        'email' => $this->input->post('email'),
                        'username' => $this->input->post('username'),
                        'phone' => $this->input->post('phone'),
                        'company_name' => $this->input->post('company_n'),
                        'company_logo' => $this->input->post('logo_c'),
                        'max_courses' => $this->input->post('l_courses'),
                        'max_teachers' => $this->input->post('l_teacher'),
                        'max_students' => $this->input->post('l_student'),
                        'admin_type' => $this->input->post('type')
                    ];

                    // Generate an admin_id if not provided
                    if (!isset($admin_data['admin_id'])) {
                        $admin_data['admin_id'] = 'ADM-' . date('Y') . '-' . sprintf('%03d', rand(1, 999));
                    }


                    // Hash the password
                    $admin_data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);

                    $result = $this->AdminModel->addAdmin($admin_data);
                    if ($result) {
                        $this->session->set_flashdata('success', 'Administrator added successfully');
                    } else {
                        // Check if there might be a duplicate email or username
                        $existing_email = $this->AdminModel->getAdminByEmail($admin_data['email']);
                        $existing_username = $this->AdminModel->getAdminByUsername($admin_data['username']);

                        if ($existing_email) {
                            $this->session->set_flashdata('error', 'An administrator with this email already exists');
                        } else if ($existing_username) {
                            $this->session->set_flashdata('error', 'An administrator with this username already exists');
                        } else {
                            $this->session->set_flashdata('error', 'Failed to add administrator. Please try again.');
                        }
                    }
                }
            } catch (Exception $e) {
                $this->session->set_flashdata('error', 'Error processing request: ' . $e->getMessage());
            }


            redirect('manage_admin');
            return;
        }

        $this->load->view('super_admin/manage_profile', $data);
    }
    public function delete_selected_admins()
    {
        // Get selected admin IDs from POST data
        $selected_ids = $this->input->post('selected_ids');

        if (empty($selected_ids) || !is_array($selected_ids)) {
            $this->session->set_flashdata('error', 'No administrators selected for deletion');
            redirect('manage_profile_admin');
            return;
        }

        $updated_count = 0;

        // Loop through each selected ID and mark admin as inactive (soft delete)
        foreach ($selected_ids as $id) {
            if ($this->super_adminModel->softDeleteAdmin($id)) {
                $updated_count++;
            }
        }

        if ($updated_count > 0) {
            $this->session->set_flashdata('success', $updated_count . ' administrator(s) deactivated successfully');
        } else {
            $this->session->set_flashdata('error', 'Error deactivating administrators');
        }

        redirect('manage_admin');
    }
    public function limits_admin()
    {
        $data = $this->data;
        $data['admins'] = $this->AdminModel->getAllAdmins();
        if (isset($_POST['update_limits'])) {

            $admin_id = $this->input->post('admin_id');
            $data = array(
                'max_courses' => $this->input->post('l_courses'),
                'max_teachers' => $this->input->post('l_teachers'),
                'max_students' => $this->input->post('l_students')
            );

            if ($this->super_adminModel->update_admin_limits($admin_id, $data)) {
                $this->session->set_flashdata('success', 'Administrator limits updated successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to update administrator limits. Please try again.');
            }

            redirect('limits_admin');
        }

        $this->load->view('super_admin/limits', $data);
    }


    public function analytics()
    {
        $this->load->view('super_admin/reports_analytics', $this->data);
    }
    public function live_classes()
    {
        $this->load->view('super_admin/live_classes', $this->data);
    }
    // ==================== SITE SETTINGS METHODS ====================
    public function site_settings()
    {
        $data = $this->data;


        // Get 2FA status for current admin
        $two_factor_status = $this->SiteSettingsModel->isTwoFactorEnabled($this->user_id, 'admin');
        $data['two_factor_enabled'] = $two_factor_status;


        // Get SMTP settings
        $data['smtp_settings'] = $this->SiteSettingsModel->getSmtpSettings();


        $this->load->view('super_admin/site_settings', $data);
    }
    public function smtp_settings()
    {
        $data = $this->data;
        $data['smtp_settings'] = $this->SiteSettingsModel->getSmtpSettings();


        $this->load->view('super_admin/smtp_settings', $data);
    }
    public function update_smtp_settings()
    {
        if ($this->input->method() == 'post') {
            $smtp_data = [
                'smtp_host' => $this->input->post('smtp_host'),
                'smtp_port' => $this->input->post('smtp_port'),
                'smtp_username' => $this->input->post('smtp_username'),
                'smtp_password' => $this->input->post('smtp_password'),
                'smtp_encryption' => $this->input->post('smtp_encryption'),
                'from_email' => $this->input->post('from_email'),
                'from_name' => $this->input->post('from_name'),
                'reply_to_email' => $this->input->post('reply_to_email'),
                'reply_to_name' => $this->input->post('reply_to_name'),
                'is_active' => $this->input->post('is_active') ? 1 : 0,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->SiteSettingsModel->updateSmtpSettings($smtp_data);


            if ($result) {
                $this->session->set_flashdata('success', 'SMTP settings updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update SMTP settings.');
            }
        }


        redirect('Super_adminController/smtp_settings');
    }

    public function test_smtp_connection()
    {
        if ($this->input->method() == 'post') {
            $smtp_data = [
                'smtp_host' => $this->input->post('smtp_host'),
                'smtp_port' => $this->input->post('smtp_port'),
                'smtp_username' => $this->input->post('smtp_username'),
                'smtp_password' => $this->input->post('smtp_password'),
                'smtp_encryption' => $this->input->post('smtp_encryption'),
                'from_email' => $this->input->post('from_email'),
                'from_name' => $this->input->post('from_name')
            ];

            $result = $this->SiteSettingsModel->testSmtpConnection($smtp_data);


            if ($result) {
                $this->session->set_flashdata('success', 'SMTP connection test successful!');
            } else {
                $this->session->set_flashdata('error', 'SMTP connection test failed. Please check your settings.');
            }
        }


        redirect('Super_adminController/smtp_settings');
    }
    public function enable_two_factor()
    {
        $result = $this->SiteSettingsModel->enableTwoFactorAuth($this->user_id, 'admin', '', '');


        if ($result) {
            $this->session->set_flashdata('success', 'Two-factor authentication enabled successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to enable two-factor authentication.');
        }


        redirect('Super_adminController/site_settings');
    }
    public function disable_two_factor()
    {
        $result = $this->SiteSettingsModel->disableTwoFactorAuth($this->user_id, 'admin');


        if ($result) {
            $this->session->set_flashdata('success', 'Two-factor authentication disabled successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to disable two-factor authentication.');
        }


        redirect('Super_adminController/site_settings');
    }
    public function generate_backup_codes()
    {
        // Check if 2FA is enabled
        if (!$this->SiteSettingsModel->isTwoFactorEnabled($this->user_id, 'admin')) {
            $this->session->set_flashdata('error', 'Two-factor authentication must be enabled before generating backup codes.');
            redirect('Super_adminController/site_settings');
        }


        // Generate backup codes
        $backup_codes = $this->SiteSettingsModel->generateBackupCodes($this->user_id, 'admin', 10, 8);


        $data = $this->data;
        $data['backup_codes'] = $backup_codes;


        $this->load->view('super_admin/backup_codes', $data);
    }
    public function verify_two_factor_code()
    {
        if ($this->input->is_ajax_request()) {
            $code = $this->input->post('code');
            $result = $this->SiteSettingsModel->verifyTwoFactorCode($this->user_id, 'admin', $code);


            echo json_encode(['success' => $result]);
        }
    }
    public function get_two_factor_status()
    {
        if ($this->input->is_ajax_request()) {
            $status = $this->SiteSettingsModel->isTwoFactorEnabled($this->user_id, 'admin');
            echo json_encode(['enabled' => $status]);
        }
    }
    public function permissions($role_id = null)
    {
        $data = $this->data;

        // Load all possible features to show as permissions checkboxes
        $data['features'] = $this->FeatureModel->get_all_features();

        $assigned = $this->RoleModel->check_role_assigned($role_id);

        if (empty($assigned)) {
            $data['selected_role_id'] = $role_id;
            $data['assigned_permissions'] = [];
            $data['role_edit'] = $this->RoleModel->get_role_by_id($role_id);
            $data['page_mode'] = 'create';
        } else {
            $data['selected_role_id'] = $role_id;

            $assigned_permissions_string = $this->RoleModel->get_features_by_roleid($role_id);

            $data['assigned_permissions'] = [];
            // if (!empty($assigned_permissions_string)) {
            //     $data['assigned_permissions'] = explode(',', $assigned_permissions_string);
            // }

            $data['assigned_permissions'] = $assigned_permissions_string;
            $data['role_edit'] = $this->RoleModel->get_role_by_id($role_id);
            $data['page_mode'] = 'edit';
        }
        // print_r($assigned_permissions_string);
        // print_r($data['assigned_permissions']);

        $this->load->view('super_admin/permissions', $data);
    }

    public function permissions_successful($role_id)
    {
        $data = $this->data;
        $data['role_id'] = $role_id;
        $this->load->view('super_admin/permissions_success', $data);
    }
    public function message()
    {
        $this->load->view('super_admin/message', $this->data);
    }
    public function password_reset()
    {
        $this->load->view('super_admin/pass_reset', $this->data);
    }
    public function earnings()
    {
        $this->load->view('super_admin/earnings', $this->data);
    }


    // teacher controles
    public function view_teachers($admin_id = null)
    {
        $limit = 12;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1)
            $page = 1;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get filters from GET
        $filters = [];
        $filters['teacher_id'] = $this->input->get('teacher_id', true);
        $filters['search'] = $this->input->get('search', true);
        $skills = $this->input->get('skills', true);
        if (!empty($skills)) {
            // If skills is a comma-separated string, convert to array
            if (is_string($skills)) {
                $filters['skills'] = explode(',', $skills);
            } else if (is_array($skills)) {
                $filters['skills'] = $skills;
            }
        }

        // Get teachers with advanced filter
        $teachers = $this->AdminModel->getTeachersAdvanced($filters, $limit, $offset, $admin_id);
        // For pagination, count total filtered teachers
        $total_teachers = count($teachers);
        $total_pages = ceil($total_teachers / $limit);

        $data = $this->data;
        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['teachers'] = $teachers;
        $data['teachers'] = $teachers;
        $data['total_teachers'] = $total_teachers;



        $data['all_skills'] = $this->SkillModel->get_unique_skills();
        $data['selected_skills'] = $filters['skills'] ?? [];
        $data['selected_teacher_id'] = $filters['teacher_id'] ?? '';
        $data['search'] = $filters['search'] ?? '';
        $this->load->view('super_admin/user_manage_teacher', $data);
    }
    public function instructor_overwiew($id)
    {
        $data = $this->data;
        $teacher = $this->AdminModel->getTeacherById($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('Super_adminController/view_teachers');
        }

        $data['course_count'] = $this->CourseModel->count_courses_by_instructor($teacher->id);
        $data['courses_teacher'] = $this->CourseModel->get_courses_by_instructor($teacher->id);
        $data['skills'] = $this->SkillModel->get_skills_by_teacher($teacher->teacher_id);
        $data['qualifications'] = $this->QualificationModel->get_qualifications_by_teacher($teacher->teacher_id);
        $data['documents'] = $this->DocumentModel->get_documents_by_teacher($teacher->teacher_id);
        // These counts can be from model functions
        $qualification_count = $this->QualificationModel->get_qualification_count($teacher->teacher_id);
        $experience_count = $this->ExperienceModel->get_experience_count($teacher->teacher_id);
        $skills_count = $this->SkillModel->get_skills_count($teacher->teacher_id);


        $data['profile_completion'] = $this->calculate_profile_completion($teacher, $qualification_count, $experience_count, $skills_count);


        $data['teacher'] = $teacher;
        $data['active_tab'] = $this->input->get('tab') ?? '';
        $this->load->view('super_admin/instructor_overwiew', $data);
    }
    private function calculate_profile_completion($teacher, $qualification_count, $experience_count, $skills_count)
    {
        $fields = [
            'f_name',
            'l_name',
            'email',
            'phone',
            'dob',
            'marital_status',
            'current_addr',
            'permanent_addr',
            'state',
            'zip_code',
            'profile_pic',
            'thumbnail_img',
            'linked_in_link',
            'github',
            'insta_link',
            'websitex_link',
            'description',
            'uploaded_resume',
            'reference_code',
            'emergency_contact',
            'designation',
            'subject_specialization'
        ];

        $filled = 0;

        foreach ($fields as $field) {
            if (!empty($teacher->$field)) {
                $filled++;
            }
        }
        $total_fields = count($fields) + 3;
        $total_fields = count($fields) + 3;

        if ($qualification_count > 0)
            $filled++;
        if ($experience_count > 0)
            $filled++;
        if ($skills_count > 0)
            $filled++;

        return round(($filled / $total_fields) * 100);
    }
    public function profile_teacher()
    {
        $data = $this->data;
        if (isset($_POST['teacher_add'])) {
            // Prepare teacher data
            $teacher_data = array(
                'f_name' => $this->input->post('f_name'),
                'l_name' => $this->input->post('l_name'),
                'teacher_id' => $this->input->post('teacher_id'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'dob' => $this->input->post('dob') ? $this->input->post('dob') : null,
                'marital_status' => $this->input->post('marital_status'),
                'emergency_contact' => $this->input->post('emergency_contact'),
                'website' => $this->input->post('website'),
                'current_addr' => $this->input->post('current_addr'),
                'permanent_addr' => $this->input->post('permanent_addr'),
                'state' => $this->input->post('state'),
                'designation' => $this->input->post('designation'),
                'date_of_joining' => $this->input->post('date_of_joining') ? $this->input->post('date_of_joining') : null,
                'subject_specialization' => $this->input->post('subject_specialization'),
                'specialties' => $this->input->post('specialties'),
                'qualification' => $this->input->post('qualification'),
                'experience' => $this->input->post('experience'),
                'achievements' => $this->input->post('achievements'),
                'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
                'reference_code' => $this->input->post('reference_code'),
                'linked_in_link' => $this->input->post('linked_in_link'),
                'x_link' => $this->input->post('x_link'),
                'description' => $this->input->post('description'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            // Handle profile image upload
            if (!empty($_FILES['profile_pic']['name'])) {
                $profile_pic = $this->uploadProfileImage($teacher_data['teacher_id']);
                if ($profile_pic) {
                    $teacher_data['profile_pic'] = $profile_pic;
                }
            }
            // Handle resume upload
            if (!empty($_FILES['uploaded_resume']['name'])) {
                $resume = $this->uploadResume($teacher_data['teacher_id']);
                if ($resume) {
                    $teacher_data['uploaded_resume'] = $resume;
                }
            }
            // Insert teacher record
            $result = $this->AdminModel->addTeacher($teacher_data);
            if ($result) {
                // Insert skills
                $skills_string = $this->input->post('skillsInput');
                $skills_array = preg_split('/[,;|]+/', $skills_string);
                foreach ($skills_array as $skill) {
                    $skill = trim($skill);
                    if ($skill !== '') {
                        $this->SkillModel->insert_skill([
                            'teacher_id' => $teacher_data['teacher_id'],
                            'skill' => $skill,
                            'done_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
                $this->session->set_flashdata('success', 'Teacher registered successfully!');
                redirect('Super_adminController/view_teachers');
            } else {
                $this->session->set_flashdata('error', 'Failed to register teacher. Please try again.');
            }
        }
        $this->load->view('super_admin/teacher_create', $data);
    }
    public function edit_teacher_admin($id = null)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid teacher ID.');
            redirect('Super_adminController/view_teachers');
        }
        $this->load->model('SkillModel');
        $data = $this->data;
        $teacher = $this->AdminModel->getTeacherById($id);
        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('Super_adminController/view_teachers');
        }
        $teacher_skills = array_map(function ($s) {
            return $s->skill;
        }, $this->SkillModel->get_skills_by_teacher($teacher->teacher_id));
        $teacher_skills = array_map(function ($s) {
            return $s->skill;
        }, $this->SkillModel->get_skills_by_teacher($teacher->teacher_id));
        $data['teacher'] = $teacher;
        $data['teacher_skills'] = $teacher_skills;
        if ($this->input->post('update_teacher')) {
            $update_data = array(
                'f_name' => $this->input->post('f_name'),
                'l_name' => $this->input->post('l_name'),
                'teacher_id' => $this->input->post('teacher_id'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'username' => $this->input->post('username'),
                'dob' => $this->input->post('dob'),
                'marital_status' => $this->input->post('marital_status'),
                'emergency_contact' => $this->input->post('emergency_contact'),
                'website' => $this->input->post('website'),
                'current_addr' => $this->input->post('current_addr'),
                'permanent_addr' => $this->input->post('permanent_addr'),
                'state' => $this->input->post('state'),
                'designation' => $this->input->post('designation'),
                'date_of_joining' => $this->input->post('date_of_joining'),
                'subject_specialization' => $this->input->post('subject_specialization'),
                'specialties' => $this->input->post('specialties'),
                'qualification' => $this->input->post('qualification'),
                'experience' => $this->input->post('experience'),
                'achievements' => $this->input->post('achievements'),
                'reference_code' => $this->input->post('reference_code'),
                'linked_in_link' => $this->input->post('linked_in_link'),
                'x_link' => $this->input->post('x_link'),
                'description' => $this->input->post('description'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            if (!empty($_FILES['profile_pic']['name'])) {
                $profile_pic = $this->uploadProfileImage($update_data['teacher_id']);
                if ($profile_pic) {
                    $update_data['profile_pic'] = $profile_pic;
                }
            }
            if (!empty($_FILES['uploaded_resume']['name'])) {
                $resume = $this->uploadResume($update_data['teacher_id']);
                if ($resume) {
                    $update_data['uploaded_resume'] = $resume;
                }
            }
            $this->AdminModel->updateTeacher($id, $update_data);
            // Update skills
            $skills_string = $this->input->post('skillsInput');
            $skills_array = preg_split('/[,;|]+/', $skills_string);
            $this->SkillModel->delete_skills_by_teacher($update_data['teacher_id']);
            foreach ($skills_array as $skill) {
                $skill = trim($skill);
                if ($skill !== '') {
                    $this->SkillModel->insert_skill([
                        'teacher_id' => $update_data['teacher_id'],
                        'skill' => $skill,
                        'done_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }
            $this->session->set_flashdata('success', 'Teacher updated successfully!');
            redirect("edit_teacher_admin/$teacher->created_by_admin");
        }
        $this->load->view('super_admin/edit_teacher', $data);
    }
    public function delete_teacher($id = null)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid teacher ID.');
            redirect('Super_adminController/view_teachers');
        }

        $teacher = $this->AdminModel->getTeacherById($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('Super_adminController/view_teachers');
        }

        // Delete associated files
        if ($teacher->profile_pic && file_exists('./' . $teacher->profile_pic)) {
            unlink('./' . $teacher->profile_pic);
        }
        if ($teacher->uploaded_resume && file_exists('./' . $teacher->uploaded_resume)) {
            unlink('./' . $teacher->uploaded_resume);
        }

        // Delete teacher record
        $result = $this->AdminModel->deleteTeacher($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Teacher deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete teacher. Please try again.');
        }

        redirect('Super_adminController/view_teachers');
    }
    public function bulk_delete_teachers()
    {
        $teacher_ids = $this->input->post('teacher_ids');

        if (empty($teacher_ids)) {
            $this->session->set_flashdata('error', 'No teachers selected for deletion.');
            redirect('Super_adminController/view_teachers');
        }

        $deleted_count = 0;
        foreach ($teacher_ids as $id) {
            $teacher = $this->AdminModel->getTeacherById($id);
            if ($teacher) {
                // Delete associated files
                if ($teacher->profile_pic && file_exists('./' . $teacher->profile_pic)) {
                    unlink('./' . $teacher->profile_pic);
                }
                if ($teacher->uploaded_resume && file_exists('./' . $teacher->uploaded_resume)) {
                    unlink('./' . $teacher->uploaded_resume);
                }

                // Delete teacher record
                if ($this->AdminModel->deleteTeacher($id)) {
                    $deleted_count++;
                }
            }
        }

        if ($deleted_count > 0) {
            $this->session->set_flashdata('success', $deleted_count . ' teacher(s) deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete teachers.');
        }

        redirect('Super_adminController/view_teachers');
    }
    public function update_teacher_status($id, $status)
    {
        if (!$id || !in_array($status, ['active', 'inactive', 'suspended', 'block'])) {
            $this->session->set_flashdata('error', 'Invalid parameters.');
            redirect('Super_adminController/view_teachers');
        }

        $teacher = $this->AdminModel->getTeacherById($id);
        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('Super_adminController/view_teachers');
        }

        $update_data = array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $result = $this->AdminModel->updateTeacher($id, $update_data);

        if ($result) {
            $this->session->set_flashdata('success', 'Teacher status updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update teacher status.');
        }

        redirect('Super_adminController/view_teachers/' . $teacher->created_by_admin);
    }
    private function uploadProfileImage($teacher_id)
    {
        if (!is_dir('./uploads/profile/')) {
            mkdir('./uploads/profile/', 0777, true);
        }

        $config['upload_path'] = './uploads/profile/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['max_size'] = 2048; // 2MB
        $config['file_name'] = 'teacher_' . $teacher_id . '_' . time();
        $config['encrypt_name'] = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('profile_pic')) {
            $upload_data = $this->upload->data();
            return 'uploads/profile/' . $upload_data['file_name'];
        } else {
            $this->session->set_flashdata('error', 'Profile image upload failed: ' . $this->upload->display_errors());
            return false;
        }
    }
    private function uploadResume($teacher_id)
    {
        if (!is_dir('./uploads/resumes/')) {
            mkdir('./uploads/resumes/', 0777, true);
        }

        $config['upload_path'] = './uploads/resumes/';
        $config['allowed_types'] = 'pdf|doc|docx';
        $config['max_size'] = 5120; // 5MB
        $config['file_name'] = 'resume_' . $teacher_id . '_' . time();
        $config['encrypt_name'] = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('uploaded_resume')) {
            $upload_data = $this->upload->data();
            return 'uploads/resumes/' . $upload_data['file_name'];
        } else {
            $this->session->set_flashdata('error', 'Resume upload failed: ' . $this->upload->display_errors());
            return false;
        }
    }
    public function check_email_unique($email, $teacher_id)
    {
        if ($this->AdminModel->checkUniqueEmail($email, $teacher_id)) {
            $this->form_validation->set_message('check_email_unique', 'This email is already registered.');
            return FALSE;
        }
        return TRUE;
    }
    public function check_username_unique($username, $teacher_id)
    {
        if ($this->AdminModel->checkUniqueUsername($username, $teacher_id)) {
            $this->form_validation->set_message('check_username_unique', 'This username is already taken.');
            return FALSE;
        }
        return TRUE;
    }
    public function check_teacher_id()
    {
        $teacher_id = $this->input->post('teacher_id');
        $id = $this->input->post('id'); // For edit mode

        if ($this->AdminModel->checkTeacherIdExists($teacher_id, $id)) {
            echo json_encode(['exists' => true]);
        } else {
            echo json_encode(['exists' => false]);
        }
    }
    public function get_teacher_data($id)
    {
        $teacher = $this->AdminModel->getTeacherById($id);
        if ($teacher) {
            // Remove sensitive data
            unset($teacher->password);
            echo json_encode(['success' => true, 'data' => $teacher]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Teacher not found']);
        }
    }
    public function export_teachers()
    {
        $teachers = $this->AdminModel->getAllTeachers();

        $filename = 'teachers_export_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // CSV Headers
        $headers = [
            'ID',
            'Teacher ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Username',
            'DOB',
            'Marital Status',
            'Emergency Contact',
            'Current Address',
            'Permanent Address',
            'State',
            'Designation',
            'Date of Joining',
            'Subject Specialization',
            'Specialties',
            'Qualification',
            'Experience',
            'Achievements',
            'Rating',
            'Status',
            'Created At'
        ];
        fputcsv($output, $headers);

        // CSV Data
        foreach ($teachers as $teacher) {
            $row = [
                $teacher->id,
                $teacher->teacher_id,
                $teacher->f_name,
                $teacher->l_name,
                $teacher->email,
                $teacher->phone,
                $teacher->username,
                $teacher->dob,
                $teacher->marital_status,
                $teacher->emergency_contact,
                $teacher->current_addr,
                $teacher->permanent_addr,
                $teacher->state,
                $teacher->designation,
                $teacher->date_of_joining,
                $teacher->subject_specialization,
                $teacher->specialties,
                $teacher->qualification,
                $teacher->experience,
                $teacher->achievements,
                $teacher->rating,
                $teacher->status,
                $teacher->created_at
            ];
            fputcsv($output, $row);
        }

        fclose($output);
    }

    // experience controls
    public function instructor_experience($id = 2)
    {

        $data = $this->data;

        // Get teacher basic info
        $id_teacher = $this->AdminModel->getTeacherById($id);

        // Check if teacher exists
        if (!$id_teacher) {
            show_404(); // or handle error appropriately
            return;
        }

        $this->table_teacher_id = $id_teacher->id;

        // Get all experiences for this teacher
        $all_experiences = $this->ExperienceModel->read_by_teacher_id($id_teacher->teacher_id);

        // Initialize arrays for different experience types
        $job_experiences = [];
        $career_breaks = [];

        // Separate experiences by type based on career_break field
        if (!empty($all_experiences) && is_array($all_experiences)) {
            foreach ($all_experiences as $experience) {
                // Ensure experience is an object and has the career_break property
                if (is_object($experience)) {
                    // Check if career_break field is 1 (career break)
                    if (isset($experience->career_break) && $experience->career_break == 1) {
                        $career_breaks[] = $experience;
                    } else {
                        // All other records go to job experiences (career_break is 0, NULL, or empty)
                        $job_experiences[] = $experience;
                    }
                }
            }
        }


        $data['teacher'] = $id_teacher;
        $data['job_experiences'] = $job_experiences;
        $data['career_breaks'] = $career_breaks;
        $data['all_experiences'] = $all_experiences;

        $this->load->view('super_admin/instructor_experience_edit', $data);
    }
    public function create_teacher_experience()
    {
        $teacher = $this->AdminModel->getTeacherByTeacherId($_POST['teacher_id']);
        try {
            // Prepare data for insertion
            $data = [
                'teacher_id' => $this->input->post('teacher_id'),
                'position' => $this->input->post('position'),
                'career_break' => $this->input->post('career_break'),
                'break_location' => $this->input->post('break_location'),
                'break_start_date' => $this->input->post('break_start_date'),
                'break_end_date' => $this->input->post('break_end_date'),
                'break_description' => $this->input->post('break_description'),
                'job_title' => $this->input->post('job_title'),
                'employment_type' => $this->input->post('employment_type'),
                'company' => $this->input->post('company'),
                'job_start_date' => $this->input->post('job_start_date'),
                'job_end_date' => $this->input->post('job_end_date'),
                'location' => $this->input->post('location'),
                'location_type' => $this->input->post('location_type'),
                'description' => $this->input->post('description'),
                'profile_header' => $this->input->post('profile_header'),
                'how_find' => $this->input->post('how_find')
            ];
            $data['added_on'] = date('Y-m-d');

            $insert_id = $this->ExperienceModel->create($data);

            if ($insert_id) {
                $this->session->set_flashdata('success', 'Teacher experience created successfully and insert id is: ' . $insert_id);
                redirect('instructor_experience_admin/' . $teacher->id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create teacher experience: ' . $this->ExperienceModel->get_error());
                redirect('instructor_experience_admin/' . $teacher->id);
            }



        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(('instructor_experience_admin/' . $teacher->id));
        }
    }
    public function delete_teacher_experience($id = null)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                $this->session->set_flashdata('error', 'Valid ID is required');
                redirect(base_url('instructor_experience_admin' . $id));
            } else {
                // Check if record exists
                $existing = $this->ExperienceModel->read($id);
                $teacher = $this->AdminModel->getTeacherByTeacherId($existing->teacher_id);

                if (!$existing) {
                    $this->session->set_flashdata('error', 'Teacher experience not found');
                    redirect(base_url('instructor_experience_admin' . $teacher->id));
                } else {
                    if ($this->ExperienceModel->delete($id)) {
                        $this->session->set_flashdata('success', 'Teacher experience deleted successfully');
                        redirect(base_url('instructor_experience_admin/' . $teacher->id));
                    } else {
                        $this->session->set_flashdata('error', 'Failed to delete teacher experience: ' . $this->ExperienceModel->get_error());
                        redirect(base_url('instructor_experience_admin/' . $teacher->id));
                    }
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('instructor_experience_admin' . $id));
        }
    }
    // Create skill
    public function create_skill()
    {
        $skills_string = $this->input->post('skill');
        $skills_array = preg_split('/[,;|]+/', $skills_string);

        $teacher_id = $this->input->post('teacher_id');
        $table_teacher_id = $this->input->post('table_teacher_id');
        $done_at = $this->input->post('done_at');

        $success_count = 0;
        $skill_count = count($skills_array);
        foreach ($skills_array as $skill) {
            $skill = trim($skill);
            if (!empty($skill)) {
                $data = array(
                    'teacher_id' => $teacher_id,
                    'skill' => $skill,
                    'done_at' => $done_at
                );

                if ($this->SkillModel->insert_skill($data)) {
                    $success_count++;
                }
            }
        }

        if (($success_count > 0) == $skill_count) {
            $this->session->set_flashdata('success', $success_count . ' skill(s) added successfully!');
            redirect('Super_adminController/instructor_overwiew/' . $table_teacher_id);
            redirect('Super_adminController/instructor_overwiew/' . $table_teacher_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to add skill!');
            $data['title'] = 'Add New Skill';
            redirect('Super_adminController/instructor_overwiew/' . $table_teacher_id);
        }
    }
    public function delete_skill($id)
    {
        if (!$this->SkillModel->skill_exists($id)) {
            show_404();
        }


        $teacher = $this->SkillModel->get_teacher_by_skill_id($id);
        $teacher1 = $this->AdminModel->getTeacherByTeacherId($teacher->teacher_id);
        $teacher_id = $teacher1->id;
        if ($this->SkillModel->delete_skill($id)) {
            $this->session->set_flashdata('success', 'Skill deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete skill!');
        }

        redirect('view_instructor_admin/' . $teacher_id);
    }

    // Qualifucation Controls
    public function create_qualification_teacher() // Create new qualification
    {
        if ($this->input->method() == 'post' && isset($_POST['add_qualification'])) {
            $teacher = $this->AdminModel->getTeacherByTeacherId($_POST['teacher_id']);
            // Set validation rules
            $data = array(
                'teacher_id' => $this->input->post('teacher_id'),
                'school' => $this->input->post('school'),
                'degree' => $this->input->post('degree'),
                'field_of_study' => $this->input->post('field_of_study'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => $this->input->post('end_date'),
                'grade' => $this->input->post('grade'),
                'description' => $this->input->post('description')
            );

            if ($this->QualificationModel->create_qualification($data)) {
                $this->session->set_flashdata('success', 'Qualification created successfully');
                redirect('Super_adminController/instructor_overwiew/' . $teacher->id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create qualification');
                redirect('Super_adminController/instructor_overwiew/' . $teacher->id);
                redirect('Super_adminController/instructor_overwiew/' . $teacher->id);
            }
        }
    }
    public function delete_qualification_teacher($id = null)
    {
        if (!$id || !$this->QualificationModel->qualification_exists($id)) {
            show_404();
        }
        $quali = $this->QualificationModel->get_qualification_by_id($id);
        $teacher = $this->AdminModel->getTeacherByTeacherId($quali->teacher_id);

        if ($this->QualificationModel->delete_qualification($id)) {
            $this->session->set_flashdata('success', 'Qualification deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete qualification');
        }

        redirect('view_instructor_admin/' . $teacher->id);
    }


}
