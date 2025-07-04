<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FeatureController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FeatureModel');
        $this->load->library('session');
        // Removed: $this->load->library('form_validation');
        $this->load->model('super_adminModel');

        // Assuming user data is always loaded for the header/footer
        $user = $this->super_adminModel->getAdminByAdminId(1); // Hardcoding for example

        // Unified data array for all views
        $this->data = [
            'user' => $user,
            'role' => 'super_admin',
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
        $data['features'] = $this->FeatureModel->get_all_features();
        $this->load->view('super_admin/Features', $data);
    }

    public function create()
    {
        $data = [
            'feature_name' => $this->input->post('feature_name'),
            'status' => $this->input->post('status')
        ];

        $feature_id = $this->FeatureModel->add_feature($data);

        if ($feature_id) {
            $this->session->set_flashdata('success', 'Feature added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to add feature. Feature name might already exist.');
        }
        redirect('features'); // Redirect to feature list
    }
    public function edit($id)
    {
        $data = $this->data; // Include user data in the view
        $data['feature'] = $this->FeatureModel->get_feature_by_id($id);

        if (!$data['feature']) {
            $this->session->set_flashdata('error', 'Feature not found.');
            redirect('features');
        }

        $this->load->view('super_admin/Features', $data);
    }

    public function update($id)
    {
        // Removed form validation
        $data = [
            'feature_name' => $this->input->post('feature_name'),
            'status' => $this->input->post('status')
        ];

        if ($this->FeatureModel->update_feature($id, $data)) {
            $this->session->set_flashdata('success', 'Feature updated successfully.');
            redirect('features');
        } else {
            $this->session->set_flashdata('error', 'Failed to update feature. Feature name might be a duplicate.');
          
        }
    }


    public function delete($id)
    {
        if ($this->FeatureModel->delete_feature($id)) {
            $this->session->set_flashdata('success', 'Feature deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete feature.');
        }
        redirect('features');
    }

}