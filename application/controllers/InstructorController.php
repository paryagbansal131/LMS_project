<?php
defined('BASEPATH') or exit('No direct script access allowed');

class InstructorController extends CI_Controller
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
        $this->load->view('instructor/index',$data);
    }

    public function courses_management(){}
    public function students_management(){}
    public function profile_manage_instructor(){}
    public function analytics(){}
    public function earnings(){}
    public function live_classes(){}
    public function password_reset(){}
}
