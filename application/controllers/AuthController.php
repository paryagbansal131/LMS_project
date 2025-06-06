<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AuthController extends CI_Controller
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
        $this->load->view('index', $this->data);
    }
    public function logout()
    {
        $this->load->view('logout');
    }
    public function two_factor()
    {
        $this->load->view('two_factor_verify', $this->data);
    }
}