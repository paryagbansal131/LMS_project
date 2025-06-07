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
        $this->load->model('Super_adminModel');
        $this->load->model('AdminModel');
        $this->load->model('TeacherModel');
        $this->load->library('upload');



        // $this->user_id = $this->session->userdata('temp_user_id');
        // $this->role = $this->session->userdata('temp_role');

        $this->user_id = 7;
        $this->role = 'admin';

        // if (!$this->user_id || !$this->role) {
        //     redirect('login');
        // }


        // Load user data based on role
        if ($this->role === 'admin') {
            $user = $this->AdminModel->getAdminByAdminId($this->user_id);
        }

        // Unified data array for all views
        $this->data = [
            'user' => $user,
            'role' => $this->role,
            'username' => $user->username,
            'email' => $user->email,
            'f_name' => $user->f_name ?? '',
            'l_name' => $user->l_name ?? '',
            'phone' => $user->phone ?? ''
        ];
    }

    // Helper: Only allow super_admin

    public function index()
    {
        $this->load->view('admin/index', $this->data);
    }

    public function courses()
    {
        $this->load->view('admin/courses', $this->data);
    }
    public function create_courses()
    {
        $this->load->view('admin/create_courses', $this->data);
    }

    public function profile_teacher()
    {
        $data = $this->data;
        $data['teachers'] = $this->AdminModel->getTeachers();

        // Check if form is submitted
        if (isset($_POST['teacher_add'])) {

            // Prepare teacher data
            $teacher_data = array(
                'f_name' => $this->input->post('f_name'),
                'l_name' => $this->input->post('l_name'),
                'teacher_id' => $this->input->post('teacher_id'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'dob' => $this->input->post('dob') ? $this->input->post('dob') : null,
                'marital_status' => $this->input->post('marital_status'),
                'emergency_contact' => $this->input->post('emergency_contact'),
                'website' => $this->input->post('website'),
                'current_addr' => $this->input->post('current_addr'),
                'permanent_addr' => $this->input->post('permanent_addr'),
                'state' => $this->input->post('state'),
                'designation' => $this->input->post('designation'),
                'date_of_joining' => $this->input->post('date_of_joining') ? $this->input->post('date_of_joining') : null,
                'subject_specialization' => $this->input->post('subject_specialization'),
                'specialties' => $this->input->post('specialties'),
                'qualification' => $this->input->post('qualification'),
                'experience' => $this->input->post('experience'),
                'achievements' => $this->input->post('achievements'),
                'rating' => $this->input->post('rating'),
                'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
                'reference_code' => $this->input->post('reference_code'),
                'linked_in_link' => $this->input->post('linked_in_link'),
                'x_link' => $this->input->post('x_link'),
                'description' => $this->input->post('description'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            );

            // Handle profile image upload
            if (!empty($_FILES['profile_pic']['name'])) {
                $profile_pic = $this->uploadProfileImage($_FILES['profile_pic'], $teacher_data['teacher_id']);
                if ($profile_pic) {
                    $teacher_data['profile_pic'] = $profile_pic;
                }
            }

            // Handle resume upload
            if (!empty($_FILES['uploaded_resume']['name'])) {
                $resume = $this->uploadResume($_FILES['uploaded_resume'], $teacher_data['teacher_id']);
                if ($resume) {
                    $teacher_data['uploaded_resume'] = $resume;
                }
            }

            // Insert teacher record
            $result = $this->AdminModel->addTeacher($teacher_data);

            if ($result) {
                $this->session->set_flashdata('success', 'Teacher registered successfully!');
                redirect('AdminController/profile_teacher');
            } else {
                $this->session->set_flashdata('error', 'Failed to register teacher. Please try again.');
            }
        }

        $this->load->view('admin/teacher_create', $data);
    }

    // READ - View All Teachers
    public function view_teachers()
    {
        $data = $this->data;

        // Get search parameters
        $search = $this->input->get('search');
        $status = $this->input->get('status');
        $page = $this->input->get('page') ? intval($this->input->get('page')) : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Get teachers with pagination and filters
        $filters = array();
        if ($search) {
            $filters['search'] = $search;
        }
        if ($status) {
            $filters['status'] = $status;
        }

        $data['teachers'] = $this->AdminModel->getTeachers($filters, $limit, $offset);
        $data['total_teachers'] = $this->AdminModel->countTeachers($filters);
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($data['total_teachers'] / $limit);
        $data['search'] = $search;
        $data['status_filter'] = $status;

        $this->load->view('admin/teachers_list', $data);
    }

    // READ - View Single Teacher
    public function view_teacher($id)
    {
        $data = $this->data;
        $teacher = $this->AdminModel->getTeacherById($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('AdminController/view_teachers');
        }

        $data['teacher'] = $teacher;
        $this->load->view('admin/teacher_detail', $data);
    }

    // UPDATE - Edit Teacher
    public function edit_teacher($id = null)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid teacher ID.');
            redirect('AdminController/view_teachers');
        }

        $data = $this->data;
        $teacher = $this->AdminModel->getTeacherById($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('AdminController/view_teachers');
        }

        $data['teacher'] = $teacher;

        // Check if form is submitted
        if (isset($_POST['teacher_update'])) {
            // Set validation rules (excluding unique checks for current record)
            $this->form_validation->set_rules('f_name', 'First Name', 'required|trim');
            $this->form_validation->set_rules('l_name', 'Last Name', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('phone', 'Phone', 'required|trim|min_length[10]|max_length[15]');
            $this->form_validation->set_rules('username', 'Username', 'required|trim');

            // Check for unique email (excluding current record)
            $email_check = $this->AdminModel->checkUniqueEmail($this->input->post('email'), $id);
            if ($email_check) {
                $this->form_validation->set_rules('email', 'Email', 'required|valid_email|callback_check_email_unique[' . $id . ']');
            }

            // Check for unique username (excluding current record)
            $username_check = $this->AdminModel->checkUniqueUsername($this->input->post('username'), $id);
            if ($username_check) {
                $this->form_validation->set_rules('username', 'Username', 'required|trim|callback_check_username_unique[' . $id . ']');
            }

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
            } else {
                // Prepare update data
                $update_data = array(
                    'f_name' => $this->input->post('f_name'),
                    'l_name' => $this->input->post('l_name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'username' => $this->input->post('username'),
                    'dob' => $this->input->post('dob') ? $this->input->post('dob') : null,
                    'marital_status' => $this->input->post('marital_status'),
                    'emergency_contact' => $this->input->post('emergency_contact'),
                    'website' => $this->input->post('website'),
                    'current_addr' => $this->input->post('current_addr'),
                    'permanent_addr' => $this->input->post('permanent_addr'),
                    'state' => $this->input->post('state'),
                    'designation' => $this->input->post('designation'),
                    'date_of_joining' => $this->input->post('date_of_joining') ? $this->input->post('date_of_joining') : null,
                    'subject_specialization' => $this->input->post('subject_specialization'),
                    'specialties' => $this->input->post('specialties'),
                    'qualification' => $this->input->post('qualification'),
                    'experience' => $this->input->post('experience'),
                    'achievements' => $this->input->post('achievements'),
                    'rating' => $this->input->post('rating'),
                    'status' => $this->input->post('status'),
                    'reference_code' => $this->input->post('reference_code'),
                    'linked_in_link' => $this->input->post('linked_in_link'),
                    'x_link' => $this->input->post('x_link'),
                    'description' => $this->input->post('description'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                // Update password only if provided
                if ($this->input->post('password') && trim($this->input->post('password')) != '') {
                    $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
                }

                // Handle profile image upload
                if (!empty($_FILES['profile_pic']['name'])) {
                    // Delete old profile image
                    if ($teacher->profile_pic && file_exists('./' . $teacher->profile_pic)) {
                        unlink('./' . $teacher->profile_pic);
                    }

                    $profile_pic = $this->uploadProfileImage($_FILES['profile_pic'], $teacher->teacher_id);
                    if ($profile_pic) {
                        $update_data['profile_pic'] = $profile_pic;
                    }
                }

                // Handle resume upload
                if (!empty($_FILES['uploaded_resume']['name'])) {
                    // Delete old resume
                    if ($teacher->uploaded_resume && file_exists('./' . $teacher->uploaded_resume)) {
                        unlink('./' . $teacher->uploaded_resume);
                    }

                    $resume = $this->uploadResume($_FILES['uploaded_resume'], $teacher->teacher_id);
                    if ($resume) {
                        $update_data['uploaded_resume'] = $resume;
                    }
                }

                // Update teacher record
                $result = $this->AdminModel->updateTeacher($id, $update_data);

                if ($result) {
                    $this->session->set_flashdata('success', 'Teacher updated successfully!');
                    redirect('AdminController/view_teacher/' . $id);
                } else {
                    $this->session->set_flashdata('error', 'Failed to update teacher. Please try again.');
                }
            }
        }

        $this->load->view('admin/teacher_edit', $data);
    }

    // DELETE - Delete Teacher
    public function delete_teacher($id = null)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid teacher ID.');
            redirect('AdminController/view_teachers');
        }

        $teacher = $this->AdminModel->getTeacherById($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('AdminController/view_teachers');
        }

        // Delete associated files
        if ($teacher->profile_pic && file_exists('./' . $teacher->profile_pic)) {
            unlink('./' . $teacher->profile_pic);
        }
        if ($teacher->uploaded_resume && file_exists('./' . $teacher->uploaded_resume)) {
            unlink('./' . $teacher->uploaded_resume);
        }

        // Delete teacher record
        $result = $this->AdminModel->deleteTeacher($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Teacher deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete teacher. Please try again.');
        }

        redirect('AdminController/view_teachers');
    }

    // BULK DELETE - Delete Multiple Teachers
    public function bulk_delete_teachers()
    {
        $teacher_ids = $this->input->post('teacher_ids');

        if (empty($teacher_ids)) {
            $this->session->set_flashdata('error', 'No teachers selected for deletion.');
            redirect('AdminController/view_teachers');
        }

        $deleted_count = 0;
        foreach ($teacher_ids as $id) {
            $teacher = $this->AdminModel->getTeacherById($id);
            if ($teacher) {
                // Delete associated files
                if ($teacher->profile_pic && file_exists('./' . $teacher->profile_pic)) {
                    unlink('./' . $teacher->profile_pic);
                }
                if ($teacher->uploaded_resume && file_exists('./' . $teacher->uploaded_resume)) {
                    unlink('./' . $teacher->uploaded_resume);
                }

                // Delete teacher record
                if ($this->AdminModel->deleteTeacher($id)) {
                    $deleted_count++;
                }
            }
        }

        if ($deleted_count > 0) {
            $this->session->set_flashdata('success', $deleted_count . ' teacher(s) deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete teachers.');
        }

        redirect('AdminController/view_teachers');
    }

    // UPDATE STATUS - Change Teacher Status
    public function update_teacher_status($id, $status)
    {
        if (!$id || !in_array($status, ['active', 'inactive', 'suspended', 'block'])) {
            $this->session->set_flashdata('error', 'Invalid parameters.');
            redirect('AdminController/view_teachers');
        }

        $teacher = $this->AdminModel->getTeacherById($id);
        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('AdminController/view_teachers');
        }

        $update_data = array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );

        $result = $this->AdminModel->updateTeacher($id, $update_data);

        if ($result) {
            $this->session->set_flashdata('success', 'Teacher status updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update teacher status.');
        }

        redirect('AdminController/view_teachers');
    }

    // UTILITY FUNCTIONS

    // Upload Profile Image
    private function uploadProfileImage($file, $teacher_id)
    {
        if (!is_dir('./uploads/profile/')) {
            mkdir('./uploads/profile/', 0777, true);
        }

        $config['upload_path'] = './uploads/profile/';
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['max_size'] = 2048; // 2MB
        $config['file_name'] = 'teacher_' . $teacher_id . '_' . time();
        $config['encrypt_name'] = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('profile_pic')) {
            $upload_data = $this->upload->data();
            return 'uploads/profile/' . $upload_data['file_name'];
        } else {
            $this->session->set_flashdata('error', 'Profile image upload failed: ' . $this->upload->display_errors());
            return false;
        }
    }

    // Upload Resume
    private function uploadResume($file, $teacher_id)
    {
        if (!is_dir('./uploads/resumes/')) {
            mkdir('./uploads/resumes/', 0777, true);
        }

        $config['upload_path'] = './uploads/resumes/';
        $config['allowed_types'] = 'pdf|doc|docx';
        $config['max_size'] = 5120; // 5MB
        $config['file_name'] = 'resume_' . $teacher_id . '_' . time();
        $config['encrypt_name'] = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('uploaded_resume')) {
            $upload_data = $this->upload->data();
            return 'uploads/resumes/' . $upload_data['file_name'];
        } else {
            $this->session->set_flashdata('error', 'Resume upload failed: ' . $this->upload->display_errors());
            return false;
        }
    }

    // Custom validation callbacks
    public function check_email_unique($email, $teacher_id)
    {
        if ($this->AdminModel->checkUniqueEmail($email, $teacher_id)) {
            $this->form_validation->set_message('check_email_unique', 'This email is already registered.');
            return FALSE;
        }
        return TRUE;
    }

    public function check_username_unique($username, $teacher_id)
    {
        if ($this->AdminModel->checkUniqueUsername($username, $teacher_id)) {
            $this->form_validation->set_message('check_username_unique', 'This username is already taken.');
            return FALSE;
        }
        return TRUE;
    }

    // AJAX Functions

    // Check if teacher ID exists
    public function check_teacher_id()
    {
        $teacher_id = $this->input->post('teacher_id');
        $id = $this->input->post('id'); // For edit mode

        if ($this->AdminModel->checkTeacherIdExists($teacher_id, $id)) {
            echo json_encode(['exists' => true]);
        } else {
            echo json_encode(['exists' => false]);
        }
    }

    // Get teacher data for AJAX
    public function get_teacher_data($id)
    {
        $teacher = $this->AdminModel->getTeacherById($id);
        if ($teacher) {
            // Remove sensitive data
            unset($teacher->password);
            echo json_encode(['success' => true, 'data' => $teacher]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Teacher not found']);
        }
    }

    // Export teachers to CSV
    public function export_teachers()
    {
        $teachers = $this->AdminModel->getAllTeachers();

        $filename = 'teachers_export_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // CSV Headers
        $headers = [
            'ID',
            'Teacher ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Username',
            'DOB',
            'Marital Status',
            'Emergency Contact',
            'Current Address',
            'Permanent Address',
            'State',
            'Designation',
            'Date of Joining',
            'Subject Specialization',
            'Specialties',
            'Qualification',
            'Experience',
            'Achievements',
            'Rating',
            'Status',
            'Created At'
        ];
        fputcsv($output, $headers);

        // CSV Data
        foreach ($teachers as $teacher) {
            $row = [
                $teacher->id,
                $teacher->teacher_id,
                $teacher->f_name,
                $teacher->l_name,
                $teacher->email,
                $teacher->phone,
                $teacher->username,
                $teacher->dob,
                $teacher->marital_status,
                $teacher->emergency_contact,
                $teacher->current_addr,
                $teacher->permanent_addr,
                $teacher->state,
                $teacher->designation,
                $teacher->date_of_joining,
                $teacher->subject_specialization,
                $teacher->specialties,
                $teacher->qualification,
                $teacher->experience,
                $teacher->achievements,
                $teacher->rating,
                $teacher->status,
                $teacher->created_at
            ];
            fputcsv($output, $row);
        }

        fclose($output);
    }
    public function course_overview()
    {
        $this->load->view('admin/course_overview', $this->data);
    }
    public function edit_courses()
    {
        $this->load->view('admin/course_edit', $this->data);
    }
    public function course_checkout_payments()
    {
        $this->load->view('admin/course_checkout', $this->data);
    }
    public function users_teacher()
    {
        $this->load->view('admin/user_manage_teacher', $this->data);
    }
    public function users_students()
    {
        $this->load->view('admin/user_manage_student', $this->data);
    }
    public function profile_manage_admin()
    {
        $this->load->view('admin/profile_settings_admin', $this->data);
    }
    public function analytics()
    {
        $this->load->view('admin/reports_analytics', $this->data);
    }
    public function live_classes()
    {
        $this->load->view('admin/live_classes', $this->data);
    }
    public function site_settings()
    {

        $this->load->view('admin/site_settings', $this->data);
    }
    public function permissions()
    {
        $this->load->view('admin/permissions', $this->data);
    }
    public function permissions_successful()
    {
        $this->load->view('admin/permissions_success', $this->data);
    }
    public function message()
    {
        $this->load->view('admin/message', $this->data);
    }
    public function password_reset()
    {
        $this->load->view('admin/pass_reset', $this->data);
    }
    public function earnings()
    {
        $this->load->view('admin/earnings', $this->data);
    }
}
