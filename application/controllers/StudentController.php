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

    public function courses_detail(){}
    public function live_classes(){}
    public function certificates(){}
    public function support(){}
    public function profile_manage_student(){}
    public function password_reset(){}
}
