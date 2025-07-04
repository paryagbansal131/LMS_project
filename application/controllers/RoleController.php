<?php
defined('BASEPATH') or exit('No direct script access allowed');

class RoleController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('RoleModel'); // Make sure this is the updated model name
        $this->load->library('session');
        $this->load->library('form_validation'); // Added for server-side validation
        $this->load->model('super_adminModel');

        // Assuming user data is always loaded for the header/footer
        $user = $this->super_adminModel->getAdminByAdminId(1); // Hardcoding for example

        $this->data = [
            'user' => $user,
            'role' => 'super_admin', // Example, replace with dynamic if needed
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
        $data['role_assignments'] = $this->RoleModel->get_all_roles(); // Get all role assignments
        $this->load->view('super_admin/Role', $data); // Load the main view
    }

    public function create()
    {
        // Set validation rules for add operation
        $this->form_validation->set_rules('user_id', 'User ID', 'required|numeric');
        $this->form_validation->set_rules('role_name', 'Role Name', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed, set flashdata errors and redirect back to index
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $data = [
                'user_id' => $this->input->post('user_id'),
                'role' => $this->input->post('role_name'),
                'status' => $this->input->post('status')
            ];

            $assignment_id = $this->RoleModel->add_role($data);

            if ($assignment_id) {
                $this->session->set_flashdata('success', 'Role assignment created successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to create role assignment. It might already exist for this user/role combination.');
            }
        }
        redirect('roles'); // Always redirect to the list view after operation
    }

    public function update($id)
    {
         $data = [
                'user_id' => $this->input->post('user_id'),
                'role' => $this->input->post('role_name'),
                'status' => $this->input->post('status')
            ];

        if ($this->RoleModel->update_role($id, $data)) {
            $this->session->set_flashdata('success', 'Role assignment updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update role assignment.');
        }
        redirect('roles'); // Always redirect to the list view after operation
    }

    public function delete($id)
    {
        if ($this->RoleModel->delete_role($id)) {
            $this->session->set_flashdata('success', 'Role assignment deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete role assignment.');
        }
        redirect('roles'); // Always redirect to the list view after operation
    }

    public function delete_selected()
    {
        $selected_ids = $this->input->post('selected_ids');
        if (!empty($selected_ids)) {
            $deleted_count = 0;
            foreach ($selected_ids as $id) {
                if ($this->RoleModel->delete_role($id)) {
                    $deleted_count++;
                }
            }
            if ($deleted_count > 0) {
                $this->session->set_flashdata('success', $deleted_count . ' role assignment(s) deleted successfully.');
            } else {
                $this->session->set_flashdata('error', 'No role assignments were deleted.');
            }
        } else {
            $this->session->set_flashdata('error', 'No role assignments selected for deletion.');
        }
        redirect('roles');
    }
}