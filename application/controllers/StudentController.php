<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StudentController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->data = array('name'=> "Paryag",
        'id' => "349"
    );

    }
    public function index(){
        $data = $this->data;
        $this->load->view('student/index',$data);
    }

    public function courses(){
          $this->load->view('student/courses', $this->data);
    }
    public function courses2(){
          $this->load->view('student/courses2', $this->data);
    }
    public function course_overview(){
          $this->load->view('student/course_overview', $this->data);
    }
    public function course_checkout_payments(){
          $this->load->view('student/course_checkout', $this->data);
    }
    public function live_classes(){
          $this->load->view('student/live_classes', $this->data);
    }
    public function password_reset(){}
    public function message(){
          $this->load->view('student/pass_reset', $this->data);
    }
    public function certificates(){
          $this->load->view('student/certificates', $this->data);
    }
    public function support(){
          $this->load->view('student/support', $this->data);
    }
    public function profile_manage_student(){
          $this->load->view('student/profile_settings_student', $this->data);
    }
}
