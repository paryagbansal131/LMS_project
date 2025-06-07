<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminController extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('email');
        $this->load->model('Super_adminModel');
        $this->load->model('AdminModel');

        // $this->user_id = $this->session->userdata('temp_user_id');
        // $this->role = $this->session->userdata('temp_role');
        
        $this->user_id = 7;
        $this->role = 'admin';

        // if (!$this->user_id || !$this->role) {
        //     redirect('login');
        // }


        // Load user data based on role
        if ($this->role === 'admin') {
        $user = $this->AdminModel->getAdminByAdminId($this->user_id);
        }

        // Unified data array for all views
        $this->data = [
            'user' => $user,
            'role' => $this->role,
            'username' => $user->username,
            'email' => $user->email,
            'f_name' => $user->f_name ?? '',
            'l_name' => $user->l_name ?? '',
            'phone' => $user->phone ?? ''
        ];
    }

    // Helper: Only allow super_admin

    public function index()
    {
        $this->load->view('admin/index', $this->data);
    }

    public function courses()
    {
        $this->load->view('admin/courses', $this->data);
    }
    public function create_courses()
    {
        $this->load->view('admin/create_courses', $this->data);
    }
    // public function create_courses2()
    // {
    //     $this->load->view('admin/create_courses', $this->data);
    // }
    public function course_overview()
    {
        $this->load->view('admin/course_overview', $this->data);
    }
    public function edit_courses()
    {
        $this->load->view('admin/course_edit', $this->data);
    }
    public function course_checkout_payments()
    {
        $this->load->view('admin/course_checkout', $this->data);
    }
    public function users_teacher()
    {
        $this->load->view('admin/user_manage_teacher', $this->data);
    }
    public function users_students()
    {
        $this->load->view('admin/user_manage_student', $this->data);
    }
    public function profile_manage_admin()
    {
        $this->load->view('admin/profile_settings_admin', $this->data);
    }
    public function analytics()
    {
        $this->load->view('admin/reports_analytics', $this->data);
    }
    public function live_classes()
    {
        $this->load->view('admin/live_classes', $this->data);
    }
    public function site_settings()
    {
 
        $this->load->view('admin/site_settings', $this->data);
    }
    public function permissions()
    {        $this->load->view('admin/permissions', $this->data);
    }
    public function permissions_successful()
    {
        $this->load->view('admin/permissions_success', $this->data);
    }
    public function message()
    {
        $this->load->view('admin/message', $this->data);
    }
    public function password_reset()
    {
        $this->load->view('admin/pass_reset', $this->data);
    }
    public function earnings()
    {
        $this->load->view('admin/earnings', $this->data);
    }
}
