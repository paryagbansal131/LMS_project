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
        $this->load->model('ExperienceModel');
        $this->load->model('CourseModel');
        $this->load->model('SkillModel');
        $this->load->model('QualificationModel');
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
                // 'rating' => $this->input->post('rating'),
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
                $profile_pic = $this->uploadProfileImage($teacher_data['teacher_id']);
                if ($profile_pic) {
                    $teacher_data['profile_pic'] = $profile_pic;
                }
            }

            // Handle resume upload
            if (!empty($_FILES['uploaded_resume']['name'])) {
                $resume = $this->uploadResume($teacher_data['teacher_id']);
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

        $this->load->view('admin/user_manage_teacher', $data);
    }

    public function users_teacher()
    {
        $this->load->view('admin/user_manage_teacher', $this->data);
    }

    // READ - View Single Teacher
    public function instructor_overwiew($id)
    {
        $data = $this->data;
        $teacher = $this->AdminModel->getTeacherById($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('AdminController/view_teachers');
        }

        $data['skills'] = $this->SkillModel->get_skills_by_teacher($teacher->teacher_id);

        $data['teacher'] = $teacher;
        $this->load->view('admin/instructor_overwiew', $data);
    }
    public function instructor_experience($id = 2)
    {

        $data = $this->data;

        // Get teacher basic info
        $id_teacher = $this->AdminModel->getTeacherById($id);

        // Check if teacher exists
        if (!$id_teacher) {
            show_404(); // or handle error appropriately
            return;
        }

        $this->table_teacher_id = $id_teacher->id;

        // Get all experiences for this teacher
        $all_experiences = $this->ExperienceModel->read_by_teacher_id($id_teacher->teacher_id);

        // Initialize arrays for different experience types
        $job_experiences = [];
        $career_breaks = [];

        // Separate experiences by type based on career_break field
        if (!empty($all_experiences) && is_array($all_experiences)) {
            foreach ($all_experiences as $experience) {
                // Ensure experience is an object and has the career_break property
                if (is_object($experience)) {
                    // Check if career_break field is 1 (career break)
                    if (isset($experience->career_break) && $experience->career_break == 1) {
                        $career_breaks[] = $experience;
                    } else {
                        // All other records go to job experiences (career_break is 0, NULL, or empty)
                        $job_experiences[] = $experience;
                    }
                }
            }
        }


        $data['teacher'] = $id_teacher;
        $data['job_experiences'] = $job_experiences;
        $data['career_breaks'] = $career_breaks;
        $data['all_experiences'] = $all_experiences;

        $this->load->view('admin/instructor_experience_edit', $data);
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

                    $profile_pic = $this->uploadProfileImage($teacher->teacher_id);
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

                    $resume = $this->uploadResume($teacher->teacher_id);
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


    // Upload Profile Image
    private function uploadProfileImage($teacher_id)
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
    private function uploadResume($teacher_id)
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

    public function course_overview($course_id = null)
    {
        // // Validate course ID
        // if (empty($course_id) || !is_numeric($course_id)) {
        //     show_404();
        //     return;
        // }

        // // Get course data
        // $data['course_data'] = $this->Course_model->get_course_by_id($course_id);

        // if (empty($data['course_data'])) {
        //     show_404();
        //     return;
        // }

        // // Get additional course statistics
        // $data['enrollment_count'] = $this->Course_model->get_enrollment_count($course_id);
        // $data['total_reviews'] = $this->Course_model->get_review_count($course_id);

        // // Get course reviews (limit to recent 10)
        // $data['course_reviews'] = $this->Review_model->get_course_reviews($course_id, 10);

        // // Get additional course images if any
        // $data['course_images'] = $this->Course_model->get_course_images($course_id);

        // // Page title and breadcrumb
        // $data['page_title'] = 'Course Overview - ' . $data['course_data']->title;
        // $data['breadcrumb'] = [
        //     'Courses' => base_url('admin/courses'),
        //     'Course Overview' => ''
        // ];

        // // Load view
        // $this->load->view('admin/header', $data);

        // Get course data


        // Validate course ID
        if (empty($course_id) || !is_numeric($course_id)) {
            show_error('Invalid course ID provided', 404);
            return;
        }

        // Load the course model
        $this->load->model('CourseModel');

        // Get course data
        $course_data = $this->CourseModel->get_course_by_id($course_id);

        if (empty($course_data)) {
            show_error('Course not found', 404);
            return;
        }

        // Prepare data for the view
        $data = array(
            'course_data' => $course_data,
            'enrollment_count' => 0, // Set default or get from database
            'course_reviews' => array(), // Set default or get from database
            'total_reviews' => 0,
            'course_images' => array(), // Additional course images
            'page_title' => 'Course Overview - ' . $course_data->title
        );

        $this->load->view('admin/course_overview', $data);
    }



    private function get_course_images($course_id)
    {
        try {
            // Check if you have a course_images table
            if ($this->db->table_exists('course_images')) {
                $this->db->select('image_path');
                $this->db->from('course_images');
                $this->db->where('course_id', $course_id);
                $this->db->where('status', 'active');
                $this->db->order_by('sort_order', 'ASC');
                $query = $this->db->get();

                $images = array();
                foreach ($query->result() as $row) {
                    $images[] = $row->image_path;
                }
                return $images;
            }
            return array();
        } catch (Exception $e) {
            log_message('error', 'Error getting course images: ' . $e->getMessage());
            return array();
        }
    }




    public function edit_courses()
    {
        $this->load->view('admin/course_edit', $this->data);
    }
    public function course_checkout_payments()
    {
        $this->load->view('admin/course_checkout', $this->data);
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


    // experience controls

    /**
     * Create new teacher experience
     */
    public function create_teacher_experience()
    {
        try {

            // $teacher_id = $this->input->post('teacher_id');
            // $this->teacher_id = $teacher_id;
            // Prepare data for insertion
            $data = [
                'teacher_id' => $this->input->post('teacher_id'),
                'position' => $this->input->post('position'),
                'career_break' => $this->input->post('career_break'),
                'break_location' => $this->input->post('break_location'),
                'break_start_date' => $this->input->post('break_start_date'),
                'break_end_date' => $this->input->post('break_end_date'),
                'break_description' => $this->input->post('break_description'),
                'job_title' => $this->input->post('job_title'),
                'employment_type' => $this->input->post('employment_type'),
                'company' => $this->input->post('company'),
                'job_start_date' => $this->input->post('job_start_date'),
                'job_end_date' => $this->input->post('job_end_date'),
                'location' => $this->input->post('location'),
                'location_type' => $this->input->post('location_type'),
                'description' => $this->input->post('description'),
                'profile_header' => $this->input->post('profile_header'),
                'how_find' => $this->input->post('how_find')
            ];
            $data['added_on'] = date('Y-m-d');

            $insert_id = $this->ExperienceModel->create($data);

            if ($insert_id) {
                $this->session->set_flashdata('success', 'Teacher experience created successfully and insert id is: ' . $insert_id);
                redirect(('instructor_experience_admin/' . $this->table_teacher_id));
            } else {
                $this->session->set_flashdata('error', 'Failed to create teacher experience: ' . $this->ExperienceModel->get_error());
                redirect(('instructor_experience_admin/' . $this->table_teacher_id));
            }



        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(('instructor_experience_admin/' . $this->table_teacher_id));
        }
    }

    /**
     * Read single teacher experience by ID
     */
    public function read_teacher_experience($id = null)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                $this->session->set_flashdata('error', 'Valid ID is required');
                redirect(base_url('admin/list'));
            } else {
                $teacher = $this->ExperienceModel->read($id);

                if ($teacher) {
                    return $teacher; // Return array for view
                } else {
                    $this->session->set_flashdata('error', 'Teacher experience not found');
                    redirect(base_url('admin/list'));
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url(''));
        }
    }

    /**
     * Read teacher experience by teacher_id
     */
    public function read_teacher_experience_by_teacher_id($teacher_id = null)
    {
        try {
            if (empty($teacher_id)) {
                $this->session->set_flashdata('error', 'Teacher ID is required');
                redirect(base_url('admin/list'));
            } else {
                $teacher = $this->ExperienceModel->read_by_teacher_id($teacher_id);

                if ($teacher) {
                    return $teacher; // Return array for view
                } else {
                    $this->session->set_flashdata('error', 'Teacher experience not found');
                    redirect(base_url('admin/list'));
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/list'));
        }
    }

    /**
     * Read all teacher experiences with filters and pagination
     */
    public function read_all_teacher_experiences()
    {
        try {
            // Get filters from GET parameters
            $filters = [
                'position' => $this->input->get('position'),
                'employment_type' => $this->input->get('employment_type'),
                'company' => $this->input->get('company'),
                'location' => $this->input->get('location'),
                'career_break' => $this->input->get('career_break'),
                'break_location' => $this->input->get('break_location'),
                'job_title' => $this->input->get('job_title'),
                'location_type' => $this->input->get('location_type'),
                'how_find' => $this->input->get('how_find')
            ];

            // Get pagination parameters
            $limit = $this->input->get('limit') ? (int) $this->input->get('limit') : 10;
            $offset = $this->input->get('offset') ? (int) $this->input->get('offset') : 0;

            // Get data
            $teachers = $this->ExperienceModel->read_all($filters, $limit, $offset);
            $total_count = $this->ExperienceModel->count_records($filters);

            $result = (object) [
                'teachers' => $teachers,
                'pagination' => (object) [
                    'total' => $total_count,
                    'limit' => $limit,
                    'offset' => $offset,
                    'has_more' => ($offset + $limit) < $total_count
                ]
            ];

            return $result; // Return object for view

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/list'));
        }
    }

    /**
     * Update teacher experience by ID
     */
    public function update_teacher_experience($id = null)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                $this->session->set_flashdata('error', 'Some error occured');
                redirect(base_url('view_teachers'));
            } else {

                // Prepare update data
                $data = [
                    'position' => $this->input->post('position'),
                    'career_break' => $this->input->post('career_break'),
                    'break_location' => $this->input->post('break_location'),
                    'break_start_date' => $this->input->post('break_start_date'),
                    'break_end_date' => $this->input->post('break_end_date'),
                    'break_description' => $this->input->post('break_description'),
                    'job_title' => $this->input->post('job_title'),
                    'employment_type' => $this->input->post('employment_type'),
                    'company' => $this->input->post('company'),
                    'job_start_date' => $this->input->post('job_start_date'),
                    'job_end_date' => $this->input->post('job_end_date'),
                    'location' => $this->input->post('location'),
                    'location_type' => $this->input->post('location_type'),
                    'description' => $this->input->post('description'),
                    'profile_header' => $this->input->post('profile_header'),
                    'how_find' => $this->input->post('how_find')
                ];

                // Remove empty values to avoid overwriting with nulls
                $data = array_filter($data, function ($value) {
                    return $value !== null && $value !== '';
                });

                if ($this->ExperienceModel->update($id, $data)) {
                    $this->session->set_flashdata('success', 'Teacher experience updated successfully');
                    redirect(base_url('instructor_experience_admin/' . $this->table_teacher_id));
                } else {
                    $this->session->set_flashdata('error', 'Failed to update teacher experience: ' . $this->ExperienceModel->get_error());
                    redirect(base_url('admin/edit/' . $id));
                }

            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/instructor_experience_admin/' . $id));
        }
    }

    /**
     * Update teacher experience by teacher_id
     */
    public function update_teacher_experience_by_teacher_id($teacher_id = null)
    {
        try {
            if (empty($teacher_id)) {
                $this->session->set_flashdata('error', 'Teacher ID is required');
                redirect(base_url('admin/list'));
            } else {
                // Check if record exists
                // $existing = $this->ExperienceModel->read_by_teacher_id($teacher_id);
                if (0) {
                    $this->session->set_flashdata('error', 'Teacher experience not found');
                    redirect(base_url('admin/list'));
                } else {
                    // Prepare update data
                    $data = [
                        'position' => $this->input->post('position'),
                        'career_break' => $this->input->post('career_break'),

                        'break_location' => $this->input->post('break_location'),

                        'break_start_date' => $this->input->post('break_start_date'),

                        'break_end_date' => $this->input->post('break_end_date'),

                        'break_description' => $this->input->post('break_description'),

                        'job_title' => $this->input->post('job_title'),

                        'employment_type' => $this->input->post('employment_type'),

                        'company' => $this->input->post('company'),

                        'job_start_date' => $this->input->post('job_start_date'),

                        'job_end_date' => $this->input->post('job_end_date'),

                        'location' => $this->input->post('location'),

                        'location_type' => $this->input->post('location_type'),

                        'description' => $this->input->post('description'),

                        'profile_header' => $this->input->post('profile_header'),

                        'how_find' => $this->input->post('how_find')
                    ];

                    // Remove empty values to avoid overwriting with nulls
                    $data = array_filter($data, function ($value) {
                        return $value !== null && $value !== '';
                    });

                    if ($this->ExperienceModel->update_by_teacher_id($teacher_id, $data)) {
                        $this->session->set_flashdata('success', 'Teacher experience updated successfully');
                        redirect(base_url('admin/view_instructor_admin/' . $teacher_id));
                    } else {
                        $this->session->set_flashdata('error', 'Failed to update teacher experience: ' . $this->ExperienceModel->get_error());
                        redirect(base_url('admin/instructor_experience_admin/' . $teacher_id));
                    }
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/instructor_experience_admin/' . $teacher_id));
        }
    }

    /**
     * Delete teacher experience by ID
     */
    public function delete_teacher_experience($id = null)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                $this->session->set_flashdata('error', 'Valid ID is required');
                redirect(base_url('admin/list'));
            } else {
                // Check if record exists
                $existing = $this->ExperienceModel->read($id);
                if (!$existing) {
                    $this->session->set_flashdata('error', 'Teacher experience not found');
                    redirect(base_url('admin/list'));
                } else {
                    if ($this->ExperienceModel->delete($id)) {
                        $this->session->set_flashdata('success', 'Teacher experience deleted successfully');
                        redirect(base_url('admin/list'));
                    } else {
                        $this->session->set_flashdata('error', 'Failed to delete teacher experience: ' . $this->ExperienceModel->get_error());
                        redirect(base_url('admin/view/' . $id));
                    }
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/view/' . $id));
        }
    }

    /**
     * Delete teacher experience by teacher_id
     */
    public function delete_teacher_experience_by_teacher_id($teacher_id = null)
    {
        try {
            if (empty($teacher_id)) {
                $this->session->set_flashdata('error', 'Teacher ID is required');
                redirect(base_url('admin/list'));
            } else {
                // Check if record exists
                $existing = $this->ExperienceModel->read_by_teacher_id($teacher_id);
                if (!$existing) {
                    $this->session->set_flashdata('error', 'Teacher experience not found');
                    redirect(base_url('admin/list'));
                } else {
                    if ($this->ExperienceModel->delete_by_teacher_id($teacher_id)) {
                        $this->session->set_flashdata('success', 'Teacher experience deleted successfully');
                        redirect(base_url('admin/list'));
                    } else {
                        $this->session->set_flashdata('error', 'Failed to delete teacher experience: ' . $this->ExperienceModel->get_error());
                        redirect(base_url('admin/view_by_teacher/' . $teacher_id));
                    }
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/view_by_teacher/' . $teacher_id));
        }
    }

    /**
     * Search teacher experiences
     */
    public function search_teacher_experiences()
    {
        try {
            $keyword = $this->input->get('keyword');

            if (empty($keyword)) {
                $this->session->set_flashdata('error', 'Search keyword is required');
                redirect(base_url('admin/list'));
            } else {
                $results = $this->ExperienceModel->search($keyword);

                $search_result = (object) [
                    'results' => $results,
                    'count' => count($results),
                    'keyword' => $keyword
                ];

                return $search_result; // Return object for view
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/list'));
        }
    }

    /**
     * Batch create multiple teacher experiences
     */
    public function batch_create_teacher_experiences()
    {
        try {
            $batch_data = $this->input->post('batch_data'); // Expects array of teacher records

            if (empty($batch_data) || !is_array($batch_data)) {
                $this->session->set_flashdata('error', 'Valid batch data is required');
                redirect(base_url('admin/batch_create'));
            } else {
                if ($this->ExperienceModel->batch_create($batch_data)) {
                    $this->session->set_flashdata('success', 'Teacher experiences created successfully in batch');
                    redirect(base_url('admin/list'));
                } else {
                    $this->session->set_flashdata('error', 'Failed to create teacher experiences: ' . $this->ExperienceModel->get_error());
                    redirect(base_url('admin/batch_create'));
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('admin/batch_create'));
        }
    }

    /**
     * Check if teacher_id exists (for AJAX validation)
     */
    public function check_teacher_id_exists($teacher_id = null, $exclude_id = null)
    {
        try {
            if (empty($teacher_id)) {
                return false;
            }

            $exists = $this->ExperienceModel->exists($teacher_id, $exclude_id);
            return $exists;

        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Get count of records with filters
     */
    public function get_records_count()
    {
        try {
            // Get filters from GET parameters
            $filters = [
                'position' => $this->input->get('position'),
                'employment_type' => $this->input->get('employment_type'),
                'company' => $this->input->get('company'),
                'location' => $this->input->get('location'),
                'career_break' => $this->input->get('career_break'),
                'break_location' => $this->input->get('break_location'),
                'job_title' => $this->input->get('job_title'),
                'location_type' => $this->input->get('location_type'),
                'how_find' => $this->input->get('how_find')
            ];

            $count = $this->ExperienceModel->count_records($filters);
            return $count;

        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Display view methods for frontend
     */

    // View single teacher experience
    public function view_teacher_experience($id = null)
    {
        $data['teacher_experience'] = $this->read_teacher_experience($id);
        $this->load->view('admin/view', $data);
    }

    // View teacher experience by teacher_id
    public function view_teacher_experience_by_teacher_id($teacher_id = null)
    {
        $data['teacher_experience'] = $this->read_teacher_experience_by_teacher_id($teacher_id);
        $this->load->view('admin/view', $data);
    }

    // List all teacher experiences
    public function list_teacher_experiences()
    {
        $data['result'] = $this->read_all_teacher_experiences();
        $this->load->view('admin/list', $data);
    }

    // Search results view
    public function search_results()
    {
        $data['search_result'] = $this->search_teacher_experiences();
        $this->load->view('admin/search_results', $data);
    }

    // Show create form
    public function create_form()
    {
        $this->load->view('admin/create');
    }

    // Show edit form
    public function edit_form($id = null)
    {
        $data['teacher_experience'] = $this->read_teacher_experience($id);
        $this->load->view('admin/edit', $data);
    }

    // Show edit form by teacher_id
    public function edit_form_by_teacher_id($teacher_id = null)
    {
        $data['teacher_experience'] = $this->read_teacher_experience_by_teacher_id($teacher_id);
        $this->load->view('admin/edit', $data);
    }

    // Show batch create form
    public function batch_create_form()
    {
        $this->load->view('admin/batch_create');
    }


    // Skills  

    // Read all skills
    public function read_all_skills()
    {
        $data['skills'] = $this->SkillModel->get_all_skills();
        $data['title'] = 'All Skills';

        $this->load->view('admin/index', $data);
    }

    // Read skill by ID
    public function read_skill_by_id($id)
    {
        $data['skill'] = $this->SkillModel->get_skill_by_id($id);

        if (empty($data['skill'])) {
            show_404();
        }

        $data['title'] = 'Skill Details';
        $this->load->view('admin/show', $data);
    }

    // Create skill
    public function create_skill()
    {

        $skills_string = $this->input->post('skill');
        $skills_array = preg_split('/[,;|]+/', $skills_string);

        $teacher_id = $this->input->post('teacher_id');
        $table_teacher_id = $this->input->post('table_teacher_id');
        $done_at = $this->input->post('done_at');

        $success_count = 0;
        $skill_count = count($skills_array);
        foreach ($skills_array as $skill) {
            $skill = trim($skill);
            if (!empty($skill)) {
                $data = array(
                    'teacher_id' => $teacher_id,
                    'skill' => $skill,
                    'done_at' => $done_at
                );

                if ($this->SkillModel->insert_skill($data)) {
                    $success_count++;
                }
            }
        }

        if (($success_count > 0) == $skill_count) {
            $this->session->set_flashdata('success', $success_count . ' skill(s) added successfully!');
            redirect(base_url('view_instructor_admin/' . $table_teacher_id));
        } else {
            $this->session->set_flashdata('error', 'Failed to add skill!');
            $data['title'] = 'Add New Skill';
            redirect(base_url('view_instructor_admin/' . $table_teacher_id));
        }

    }

    // Update skill
    public function update_skill($id)
    {
        // Check if skill exists
        if (!$this->SkillModel->skill_exists($id)) {
            show_404();
        }

        $data = array(
            'teacher_id' => $this->input->post('teacher_id'),
            'skill' => $this->input->post('skill'),
            'done_at' => $this->input->post('done_at')
        );

        if ($this->SkillModel->update_skill($id, $data)) {
            $this->session->set_flashdata('success', 'Skill updated successfully!');
            redirect('admin/read_all_skills');
        } else {
            $this->session->set_flashdata('error', 'Failed to update skill!');
            $data['skill'] = $this->SkillModel->get_skill_by_id($id);
            $data['title'] = 'Edit Skill';
            $this->load->view('admin/edit', $data);
        }

    }

    // Delete skill
    public function delete_skill($id)
    {
        if (!$this->SkillModel->skill_exists($id)) {
            show_404();
        }

        if ($this->SkillModel->delete_skill($id)) {
            $this->session->set_flashdata('success', 'Skill deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete skill!');
        }

        redirect('admin/read_all_skills');
    }


    // Qualifucation Controls

    // Create new qualification
    public function create_qualification_teacher()
    {
        if ($this->input->method() == 'post' && isset($_POST['add_qualification'])) {
            // Set validation rules
            $data = array(
                'teacher_id' => $this->input->post('teacher_id'),
                'school' => $this->input->post('school'),
                'degree' => $this->input->post('degree'),
                'field_of_study' => $this->input->post('field_of_study'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => $this->input->post('end_date'),
                'grade' => $this->input->post('grade'),
                'description' => $this->input->post('description')
            );

            if ($this->QualificationModel->create_qualification($data)) {
                $this->session->set_flashdata('success', 'Qualification created successfully');
                redirect('admin/view_qualification_teacher');
            } else {
                $this->session->set_flashdata('error', 'Failed to create qualification');
            }
        }

        $this->load->view('admin/create');
    }

    // View all qualifications
    public function view_qualification_teacher()
    {
        $data['qualifications'] = $this->QualificationModel->get_all_qualifications();
        $this->load->view('admin/view', $data);
    }

    // View single qualification
    public function show_qualification_teacher($id)
    {
        if (!$this->QualificationModel->qualification_exists($id)) {
            show_404();
        }

        $data['qualification'] = $this->QualificationModel->get_qualification_by_id($id);
        $this->load->view('admin/show', $data);
    }

    // Edit qualification
    public function edit_qualification_teacher($id = null)
    {
        if (!$id || !$this->QualificationModel->qualification_exists($id)) {
            show_404();
        }

        if ($this->input->method() == 'post') {
            // Set validation rules
            $this->form_validation->set_rules('teacher_id', 'Teacher ID', 'required|numeric');
            $this->form_validation->set_rules('school', 'School', 'required|max_length[255]');
            $this->form_validation->set_rules('degree', 'Degree', 'required|max_length[255]');
            $this->form_validation->set_rules('field_of_study', 'Field of Study', 'required|max_length[255]');
            $this->form_validation->set_rules('start_date', 'Start Date', 'required');
            $this->form_validation->set_rules('end_date', 'End Date', 'required');
            $this->form_validation->set_rules('grade', 'Grade', 'max_length[255]');

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'teacher_id' => $this->input->post('teacher_id'),
                    'school' => $this->input->post('school'),
                    'degree' => $this->input->post('degree'),
                    'field_of_study' => $this->input->post('field_of_study'),
                    'start_date' => $this->input->post('start_date'),
                    'end_date' => $this->input->post('end_date'),
                    'grade' => $this->input->post('grade'),
                    'description' => $this->input->post('description')
                );

                if ($this->QualificationModel->update_qualification($id, $data)) {
                    $this->session->set_flashdata('success', 'Qualification updated successfully');
                    redirect('admin/view_qualification_teacher');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update qualification');
                }
            }
        }

        $data['qualification'] = $this->QualificationModel->get_qualification_by_id($id);
        $this->load->view('admin/edit', $data);
    }

    // Delete qualification
    public function delete_qualification_teacher($id = null)
    {
        if (!$id || !$this->QualificationModel->qualification_exists($id)) {
            show_404();
        }

        if ($this->QualificationModel->delete_qualification($id)) {
            $this->session->set_flashdata('success', 'Qualification deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete qualification');
        }

        redirect('admin/view_qualification_teacher');
    }

    // Get qualifications by teacher ID
    public function get_teacher_qualifications($teacher_id)
    {
        if (!$teacher_id) {
            $this->session->set_flashdata('error', 'Teacher ID is required');
            redirect('admin/view_qualification_teacher');
            return;
        }

        $data['qualifications'] = $this->QualificationModel->get_qualifications_by_teacher($teacher_id);
        $data['teacher_id'] = $teacher_id;

        if (empty($data['qualifications'])) {
            $this->session->set_flashdata('info', 'No qualifications found for this teacher');
        }

        $this->load->view('admin/teacher_qualifications', $data);
    }
}
