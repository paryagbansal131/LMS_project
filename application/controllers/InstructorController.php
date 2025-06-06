<?php
defined('BASEPATH') or exit('No direct script access allowed');

class InstructorController extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('email');
        $this->data = array(
            'name' => "Paryag",
            'id' => "349"
        );

    }
    public function index()
    {
        $data = $this->data;
        $this->load->view('instructor/index', $data);
    }

    public function courses()
    {
        $this->load->view('instructor/courses', $this->data);
    }
    public function create_courses()
    {
        $this->load->view('instructor/create_courses', $this->data);
    }
    public function edit_courses()
    {
        $this->load->view('instructor/course_edit', $this->data);
    }
    public function course_overview()
    {
        $this->load->view('instructor/course_overview', $this->data);
    }
    public function course_checkout_payments()
    {
        $this->load->view('instructor/course_checkout', $this->data);
    }
    public function users_students()
    {
        $this->load->view('instructor/user_manage_student', $this->data);
    }
    public function profile_manage_instructor()
    {
        $this->load->view('instructor/profile_settings_instructor', $this->data);
    }
    public function analytics()
    {
        $this->load->view('instructor/reports_analytics', $this->data);
    }
    public function earnings()
    {
        $this->load->view('instructor/earnings', $this->data);
    }
    public function live_classes()
    {
        $this->load->view('instructor/live_classes', $this->data);
    }
    public function password_reset()
    {
        $this->load->view('instructor/pass_reset', $this->data);
    }
    public function message()
    {
        $this->load->view('instructor/message', $this->data);
    }
}
