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
        $this->data = array('name'=> "Paryag",
        'id' => "349"
    );

    }
    public function index(){
        $data = $this->data;
        $this->load->view('admin/index',$data);
    }

    public function courses(){
        $this->load->view('admin/courses',$this->data);
    }
    public function create_courses(){
        $this->load->view('admin/create_courses',$this->data);
    }
    public function course_overview(){
        $this->load->view('admin/course_overview',$this->data);
    }
    public function edit_courses(){
        $this->load->view('admin/course_edit',$this->data);
    }
    public function course_checkout_payments(){
        $this->load->view('admin/course_checkout',$this->data);
    }
    public function users_teacher(){
        $this->load->view('admin/user_manage_teacher',$this->data); 
    }
    public function users_students(){
        $this->load->view('admin/user_manage_student',$this->data); 
    }
    public function profile_manage_admin(){
        $this->load->view('admin/profile_settings_admin',$this->data);
        
    }
    public function analytics(){
        $this->load->view('admin/reports_analytics',$this->data);
        
    }
    public function live_classes(){
        $this->load->view('admin/live_classes',$this->data);
    }
    public function site_settings(){
        $this->load->view('admin/site_settings',$this->data);
    }
    public function permissions(){
        $this->load->view('admin/permissions',$this->data);
    }
    public function permissions_successful(){
        $this->load->view('admin/permissions_success',$this->data);
    }
    public function message(){
        $this->load->view('admin/message',$this->data);
    }
    public function password_reset(){
        $this->load->view('admin/pass_reset',$this->data);
    }
    public function earnings(){
        $this->load->view('admin/earnings',$this->data);
    }
}
