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

        // $this->user_id = $this->session->userdata('temp_user_id');
        // $this->role = $this->session->userdata('temp_role');

        // if (!$this->user_id || !$this->role) {
        //     redirect('login');
        // }

        // Load user data based on role
        // if ($this->role === 'super_admin') {
        $user = $this->super_adminModel->getAdminByAdminId(1);
        // $user = $this->super_adminModel->getAdminByAdminId($this->user_id);
        // } 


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
    public function users_students()
    {
        $this->load->view('super_admin/user_manage_student', $this->data);
    }
    public function profile_manage_super_admin()
    {
        $this->load->view('super_admin/profile_settings_admin', $this->data);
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
                'phone' => $this->input->post('phone')
            ];

            // If password is provided, hash it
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
                        'phone' => $this->input->post('phone')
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

    public function analytics()
    {
        $this->load->view('super_admin/reports_analytics', $this->data);
    }
    public function live_classes()
    {
        $this->load->view('super_admin/live_classes', $this->data);
    }
    public function site_settings()
    {
        $this->load->view('super_admin/site_settings', $this->data);
    }
    public function permissions()
    {
        $this->load->view('super_admin/permissions', $this->data);
    }
    public function permissions_successful()
    {
        $this->load->view('super_admin/permissions_success', $this->data);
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
}
