<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminController extends CI_Controller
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
        $this->load->view('admin/index',$data);
    }

    public function courses(){
        $this->load->view('admin/courses',$this->data);
    }
    public function users(){
        $this->load->view('admin/user_manage',$this->data);
        
    }
    public function profile_manage_admin(){
        $this->load->view('admin/profile_settings_admin',$this->data);
        
    }
    public function analytics(){
        $this->load->view('admin/reports_analytics',$this->data);
        
    }
    public function site_settings(){
        $this->load->view('admin/site_settings',$this->data);
        
    }
    public function live_classes(){
        $this->load->view('admin/live_classes',$this->data);
        
    }
    public function password_reset(){
        $this->load->view('admin/pass_reset',$this->data);

    }
}
