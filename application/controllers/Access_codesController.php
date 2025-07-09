<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Access_codesController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Access_code_model');
        $this->load->model('super_adminModel');
        $this->load->library('session');
        $this->load->helper('form');

        $user = $this->super_adminModel->getAdminByAdminId(1);

        $this->data = [
            'user' => $user,
            'role' => 'super_admin', // Assuming this controller is for super_admin
            'username' => $user->username ?? ($user->f_name . ' ' . $user->l_name),
            'email' => $user->email,
            'f_name' => $user->f_name ?? '',
            'l_name' => $user->l_name ?? '',
            'phone' => $user->phone ?? ''
        ];

    }

    public function index()
    {
        $data = $this->data;
        $data['access_codes'] = $this->Access_code_model->get_all_access_codes();
        $this->load->view('super_admin/Access_codes', $data);
    }
    public function create()
    {

        $random_string = uniqid(mt_rand(), true);
        $generated_access_code = md5($random_string);

        $data = [
            'admin_id' => $this->input->post('admin_id'),
            'admin_name' => $this->input->post('admin_name'),
            'admin_status' => $this->input->post('admin_status'),
            'access_code' => $generated_access_code,
            'expiry' => $this->input->post('expiry'),
        ];

        if (empty($data['admin_id'])) {
            $this->session->set_flashdata('error', 'Admin ID is required.');
            redirect('access_codes_admin');
        }

        $access_code_id = $this->Access_code_model->add_access_code($data);

        if ($access_code_id) {
            $this->session->set_flashdata('success', 'Access code added successfully. Generated code: ' . $generated_access_code);
        } else {
            $this->session->set_flashdata('error', 'Failed to add access code. It might already exist or a database error occurred.');
        }
        redirect('access_codes_admin');
    }
    public function update($id)
    {
        $data = [
            'admin_id' => $this->input->post('admin_id'),
            'admin_name' => $this->input->post('admin_name'),
            'admin_status' => $this->input->post('admin_status'),
            'expiry' => $this->input->post('expiry')
        ];

        if (empty($data['admin_id']) || empty($data['access_code'])) {
            $this->session->set_flashdata('error', 'Admin ID and Access Code are required for update.');
            redirect('access_codes_admin');
        }

        if ($this->Access_code_model->update_access_code($id, $data)) {
            $this->session->set_flashdata('success', 'Access code updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update access code. It might be a duplicate or a database error occurred.');
        }
        redirect('access_codes_admin');
    }

    public function delete($id)
    {

        if ($this->Access_code_model->delete_access_code($id)) {
            $this->session->set_flashdata('success', 'Access code deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete access code.');
        }
        redirect('access_codes_admin');
    }

    public function update_last_access($id)
    {
        $data = ['last_access' => date('Y-m-d H:i:s')];
        if ($this->Access_code_model->update_access_code($id, $data)) {
            $this->session->set_flashdata('success', 'Access code matched and admin logged in successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to match the user code.');
        }
    }
}