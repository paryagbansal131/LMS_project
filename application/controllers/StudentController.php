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

    public function courses(){}
    public function course_overview(){}
    public function course_checkout_payments(){}
    public function live_classes(){}
    public function password_reset(){}
    public function message(){}
    public function certificates(){}
    public function support(){}
    public function profile_manage_student(){}
}
