<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Super_admin_authController extends CI_Controller
{
    public function  __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('email');
        $this->load->model('Super_adminModel');
    }
    public function index()
    {
        try {
            $email = $this->input->post('email');
            $password = $this->input->post('password');


            if (empty($email) || empty($password)) {
                $this->session->set_flashdata('error', 'Email and password are required.');
                redirect('login');
                return;
            }
            $super_admin = $this->Super_adminModel->getAdminByEmail($email);
            $user_id = $super_admin->id;

            // Password/code validation based on user type
            $pass_valid = false;

            $pass_valid = $this->Super_adminModel->validate_code($user_id, $password);


            $logged = $this->login_logs($user_id);
            $pass_valid = $this->Super_adminModel->validate_code($user_id, $password);

            if (!$super_admin) {
                $this->session->set_flashdata('error', 'This email is not registered with any account.');
                redirect('login');
                return;
            }

            if (!$pass_valid) {
                $this->session->set_flashdata('error', 'Invalid credentials or expired code for ' . ucfirst('Super Admin') . ' account.');
                redirect('login');
                return;
            }


            $this->session->set_userdata('temp_user_id', $user_id);
            $this->session->set_userdata('temp_email', $email);
            $this->session->set_userdata('temp_role', 'super_admin');


        } catch (Exception $e) {
            // Catch any unexpected errors
            log_message('error', 'Login Error: ' . $e->getMessage());
            $this->session->set_flashdata('error', 'An unexpected error occurred. Please try again.');
            redirect('login');
        }


        $this->load->view('index', $this->data);
    }

    private function login_logs($user_id)
    {
        $user_type = 'super_admin';
        $currentTime = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];

        // Get location via IP (basic external service)
        $location = 'Unknown';
        $response = @file_get_contents("http://ip-api.com/json/{$ip_address}");
        if ($response) {
            $details = json_decode($response);
            if ($details && $details->status === 'success') {
                $location = $this->db->escape_str($details->city . ', ' . $details->regionName . ', ' . $details->country);
            }
        }
        $this->session->set_userdata('temp_loginTime', $currentTime);
        // Build the SQL query with escaping to avoid SQL injection
        $loaded = $this->db->query("INSERT INTO login_log (user_id, user_type, login_time, ip_address, location, logout_time, activity_duration) VALUES (
        " . $this->db->escape($user_id) . ",
        " . $this->db->escape($user_type) . ",
        " . $this->db->escape($currentTime) . ",
        " . $this->db->escape($ip_address) . ",
        " . $this->db->escape($location) . ",
        NULL, NULL )");
        if (!$loaded) {
            return false;
        } else {
            return true;
        }
    }

    public function logout()
    {
        $user_id = $this->session->userdata('temp_user_id');
        $role = $this->session->userdata('temp_role');
        $loginTime = $this->session->userdata('temp_loginTime');

        $logoutTime = date('Y-m-d H:i:s');

        // Optional: Calculate session duration in minutes/hours
        $activity_duration = round((strtotime($logoutTime) - strtotime($loginTime)) / 60, 2) . ' minutes';

        $this->db->query("UPDATE login_log SET logout_time = " . $this->db->escape($logoutTime) . ", 
        activity_duration = " . $this->db->escape($activity_duration) . " WHERE user_id = " . $this->db->escape($user_id) . " AND logout_time IS NULL ORDER BY id DESC LIMIT 1 ");

        if ($user_id) {
            // Record logout timestamp in database
            $this->db->query("UPDATE login_log SET logout_time = NOW() WHERE user_id = $user_id AND user_type = '$role' AND logout_time IS NULL ORDER BY id DESC LIMIT 1");
        }

        // Destroy session
        $this->session->sess_destroy();

        // Load logout view
        $this->load->view('logout');
    }
    public function two_factor()
    {
        $this->load->view('two_factor_verify', $this->data);
    }
    // public function resend_otp()
    // {
    //     if (!$this->session->userdata('temp_user_id') || !$this->session->userdata('temp_email')) {
    //         redirect('login');
    //     }

    //     $user_id = $this->session->userdata('temp_user_id');
    //     $email = $this->session->userdata('temp_email');
    //     $role = $this->session->userdata('temp_role');

    //     // Generate new OTP and send again
    //     $this->generate_and_send_otp($user_id, $email, $role);
    // }



}
?>