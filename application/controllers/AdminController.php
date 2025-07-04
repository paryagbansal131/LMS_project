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
        $this->load->model('StudentModel');
        $this->load->model('ExperienceModel');
        $this->load->model('CourseModel');
        $this->load->model('CategoryModel');
        $this->load->model('SkillModel');
        $this->load->model('PaymentModel');
        $this->load->model('OrderModel');
        $this->load->model('QualificationModel');
        $this->load->model('DocumentModel');
        $this->load->model('SiteSettingsModel');
        $this->load->library('upload');

        // teacher controles from line from 215 to 1390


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
    public function course_overview($course_id = null)
    {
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
    // public function users_students()
    // {
    //     $this->load->view('admin/user_manage_student', $this->data);
    // }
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
        $data = $this->data;


        // Get 2FA status for current admin
        $two_factor_status = $this->SiteSettingsModel->isTwoFactorEnabled($this->user_id, 'admin');
        $data['two_factor_enabled'] = $two_factor_status;


        // Get SMTP settings
        $data['smtp_settings'] = $this->SiteSettingsModel->getSmtpSettings();


        $this->load->view('admin/site_settings', $data);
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



    // teacher controles
// READ - View All Teachers
    public function view_teachers()
    {
        $this->load->model('AdminModel');
        $this->load->model('SkillModel');
        $limit = 12;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1)
            $page = 1;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;

        // Get filters from GET
        $filters = [];
        $filters['teacher_id'] = $this->input->get('teacher_id', true);
        $filters['search'] = $this->input->get('search', true);
        $skills = $this->input->get('skills', true);
        if (!empty($skills)) {
            // If skills is a comma-separated string, convert to array
            if (is_string($skills)) {
                $filters['skills'] = explode(',', $skills);
            } else if (is_array($skills)) {
                $filters['skills'] = $skills;
            }
        }

        // Get teachers with advanced filter
        $teachers = $this->AdminModel->getTeachersAdvanced($filters, $limit, $offset);
        // For pagination, count total filtered teachers
        $total_teachers = count($teachers); // For filtered, you may want to use a count query
        $total_pages = ceil($total_teachers / $limit);

        $data = $this->data;
        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['teachers'] = $teachers;
        $data['teachers'] = $teachers;
        $data['total_teachers'] = $total_teachers;
        $data['all_skills'] = $this->SkillModel->get_unique_skills();
        $data['selected_skills'] = $filters['skills'] ?? [];
        $data['selected_teacher_id'] = $filters['teacher_id'] ?? '';
        $data['search'] = $filters['search'] ?? '';
        $this->load->view('admin/user_manage_teacher', $data);
    }
    public function instructor_overwiew($id)
    {
        $data = $this->data;
        $teacher = $this->AdminModel->getTeacherById($id);

        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('AdminController/view_teachers');
        }

        $data['course_count'] = $this->CourseModel->count_courses_by_instructor($teacher->id);
        $data['courses_teacher'] = $this->CourseModel->get_courses_by_instructor($teacher->id);
        $data['skills'] = $this->SkillModel->get_skills_by_teacher($teacher->teacher_id);
        $data['qualifications'] = $this->QualificationModel->get_qualifications_by_teacher($teacher->teacher_id);
        $data['documents'] = $this->DocumentModel->get_documents_by_teacher($teacher->teacher_id);
        // These counts can be from model functions
        $qualification_count = $this->QualificationModel->get_qualification_count($teacher->teacher_id);
        $experience_count = $this->ExperienceModel->get_experience_count($teacher->teacher_id);
        $skills_count = $this->SkillModel->get_skills_count($teacher->teacher_id);


        $data['profile_completion'] = $this->calculate_profile_completion($teacher, $qualification_count, $experience_count, $skills_count);


        $data['teacher'] = $teacher;
        $data['active_tab'] = $this->input->get('tab') ?? '';
        $this->load->view('admin/instructor_overwiew', $data);
    }

    private function calculate_profile_completion($teacher, $qualification_count, $experience_count, $skills_count)
    {
        $fields = [
            'f_name',
            'l_name',
            'email',
            'phone',
            'dob',
            'marital_status',
            'current_addr',
            'permanent_addr',
            'state',
            'zip_code',
            'profile_pic',
            'thumbnail_img',
            'linked_in_link',
            'github',
            'insta_link',
            'websitex_link',
            'description',
            'uploaded_resume',
            'reference_code',
            'emergency_contact',
            'designation',
            'subject_specialization'
        ];

        $filled = 0;

        foreach ($fields as $field) {
            if (!empty($teacher->$field)) {
                $filled++;
            }
        }
        $total_fields = count($fields) + 3;
        $total_fields = count($fields) + 3;

        if ($qualification_count > 0)
            $filled++;
        if ($experience_count > 0)
            $filled++;
        if ($skills_count > 0)
            $filled++;

        return round(($filled / $total_fields) * 100);
    }

    public function users_teacher()// READ - View Single Teacher
    {
        $this->load->view('admin/user_manage_teacher', $this->data);
    }
    public function profile_teacher()
    {
        $data = $this->data;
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
                // Insert skills
                $skills_string = $this->input->post('skillsInput');
                $skills_array = preg_split('/[,;|]+/', $skills_string);
                foreach ($skills_array as $skill) {
                    $skill = trim($skill);
                    if ($skill !== '') {
                        $this->SkillModel->insert_skill([
                            'teacher_id' => $teacher_data['teacher_id'],
                            'skill' => $skill,
                            'done_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
                $this->session->set_flashdata('success', 'Teacher registered successfully!');
                redirect('AdminController/view_teachers');
            } else {
                $this->session->set_flashdata('error', 'Failed to register teacher. Please try again.');
            }
        }
        $this->load->view('admin/teacher_create', $data);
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


    // experience controls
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

    public function create_teacher_experience()
    {
        $teacher = $this->AdminModel->getTeacherByTeacherId($_POST['teacher_id']);
        try {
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
                redirect('instructor_experience_admin/' . $teacher->id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create teacher experience: ' . $this->ExperienceModel->get_error());
                redirect('instructor_experience_admin/' . $teacher->id);
            }



        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(('instructor_experience_admin/' . $teacher->id));
        }
    }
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
    // public function update_teacher_experience($id = null)
    // {
    //     try {
    //         if (empty($id) || !is_numeric($id)) {
    //             $this->session->set_flashdata('error', 'Some error occured');
    //             redirect(base_url('view_teachers'));
    //         } else {
    //             $teacher_id = $this->input->post('teacher_id');
    //             // Prepare update data
    //             $data = [
    //                 'position' => $this->input->post('position'),
    //                 'career_break' => $this->input->post('career_break'),
    //                 'break_location' => $this->input->post('break_location'),
    //                 'break_start_date' => $this->input->post('break_start_date'),
    //                 'break_end_date' => $this->input->post('break_end_date'),
    //                 'break_description' => $this->input->post('break_description'),
    //                 'job_title' => $this->input->post('job_title'),
    //                 'employment_type' => $this->input->post('employment_type'),
    //                 'company' => $this->input->post('company'),
    //                 'job_start_date' => $this->input->post('job_start_date'),
    //                 'job_end_date' => $this->input->post('job_end_date'),
    //                 'location' => $this->input->post('location'),
    //                 'location_type' => $this->input->post('location_type'),
    //                 'description' => $this->input->post('description'),
    //                 'profile_header' => $this->input->post('profile_header'),
    //                 'how_find' => $this->input->post('how_find')
    //             ];

    //             // Remove empty values to avoid overwriting with nulls
    //             $data = array_filter($data, function ($value) {
    //                 return $value !== null && $value !== '';
    //             });

    //             if ($this->ExperienceModel->update($id, $data)) {
    //                 $this->session->set_flashdata('success', 'Teacher experience updated successfully');
    //             } else {
    //                 $this->session->set_flashdata('error', 'Failed to update teacher experience: ' . $this->ExperienceModel->get_error());
    //             }
    //             redirect(base_url('instructor_experience_admin/' . $teacher_id));

    //         }

    //     } catch (Exception $e) {
    //         $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
    //         redirect(base_url('admin/instructor_experience_admin/' . $id));
    //     }
    // }

    public function delete_teacher_experience($id = null)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                $this->session->set_flashdata('error', 'Valid ID is required');
                redirect(base_url('instructor_experience_admin' . $id));
            } else {
                // Check if record exists
                $existing = $this->ExperienceModel->read($id);
                $teacher = $this->AdminModel->getTeacherByTeacherId($existing->teacher_id);

                if (!$existing) {
                    $this->session->set_flashdata('error', 'Teacher experience not found');
                    redirect(base_url('instructor_experience_admin' . $teacher->id));
                } else {
                    if ($this->ExperienceModel->delete($id)) {
                        $this->session->set_flashdata('success', 'Teacher experience deleted successfully');
                        redirect(base_url('instructor_experience_admin/' . $teacher->id));
                    } else {
                        $this->session->set_flashdata('error', 'Failed to delete teacher experience: ' . $this->ExperienceModel->get_error());
                        redirect(base_url('instructor_experience_admin/' . $teacher->id));
                    }
                }
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url('instructor_experience_admin' . $id));
        }
    }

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
    public function view_teacher_experience($id = null) // View single teacher experience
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
            redirect('AdminController/instructor_overwiew/' . $table_teacher_id);
            redirect('AdminController/instructor_overwiew/' . $table_teacher_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to add skill!');
            $data['title'] = 'Add New Skill';
            redirect('AdminController/instructor_overwiew/' . $table_teacher_id);
        }
    }

    // Delete skill
    public function delete_skill($id)
    {
        if (!$this->SkillModel->skill_exists($id)) {
            show_404();
        }


        $teacher = $this->SkillModel->get_teacher_by_skill_id($id);
        $teacher1 = $this->AdminModel->getTeacherByTeacherId($teacher->teacher_id);
        $teacher_id = $teacher1->id;
        if ($this->SkillModel->delete_skill($id)) {
            $this->session->set_flashdata('success', 'Skill deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete skill!');
        }

        redirect('view_instructor_admin/' . $teacher_id);
    }


    // Qualifucation Controls

    public function create_qualification_teacher() // Create new qualification
    {
        if ($this->input->method() == 'post' && isset($_POST['add_qualification'])) {
            $teacher = $this->AdminModel->getTeacherByTeacherId($_POST['teacher_id']);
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
                redirect('AdminController/instructor_overwiew/' . $teacher->id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create qualification');
                redirect('AdminController/instructor_overwiew/' . $teacher->id);
                redirect('AdminController/instructor_overwiew/' . $teacher->id);
            }
        }
    }

    // Delete qualification
    public function delete_qualification_teacher($id = null)
    {
        if (!$id || !$this->QualificationModel->qualification_exists($id)) {
            show_404();
        }
        $quali = $this->QualificationModel->get_qualification_by_id($id);
        $teacher = $this->AdminModel->getTeacherByTeacherId($quali->teacher_id);

        if ($this->QualificationModel->delete_qualification($id)) {
            $this->session->set_flashdata('success', 'Qualification deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete qualification');
        }

        redirect('view_instructor_admin/' . $teacher->id);
    }
    // Get qualifications by teacher ID



    public function user_manage_student()
    {
        $this->load->model('StudentModel');
        $limit = 12;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1)
            $page = 1;
        $page = $this->input->get('page') ? (int) $this->input->get('page') : 1;
        if ($page < 1)
            $page = 1;
        $offset = ($page - 1) * $limit;
        $total_students = $this->StudentModel->count_all_students();
        $total_pages = ceil($total_students / $limit);
        $data['students'] = $this->StudentModel->get_students_paginated($limit, $offset);
        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['total_students'] = $total_students;
        $this->load->view('admin/user_manage_student', $data);
    }
    public function block_student($id)
    {
        $this->load->model('StudentModel');
        $student = $this->StudentModel->get_student_by_id($id);
        if ($student) {
            $new_status = ($student->status == 'active') ? 'inactive' : 'active';
            $this->StudentModel->update_student_status($id, $new_status);
            $this->session->set_flashdata('success', 'Student status updated.');
        } else {
            $this->session->set_flashdata('error', 'Student not found.');
        }
        redirect('user_manage_student');
    }
    public function student_overview_admin($id)
    {
        $this->load->model('StudentModel');
        $data['student'] = $this->StudentModel->get_student_by_id($id);
        $this->load->view('admin/student_overview_admin', $data);
    }

    public function upload_document()
    {
    public function upload_document()
    {
        $teacher_id = $this->input->post('teacher_id');
        $table_teacher_id = $this->input->post('table_teacher_id');
        $document_name = $this->input->post('document_name');
        $document_type = $this->input->post('document_type');
        $description = $this->input->post('description');
        $certification_link = $this->input->post('certification_link');
        $file_path = null;



        if (!empty($_FILES['document_file']['name'])) {

            $config['upload_path'] = "./uploads/docments";

            $config['upload_path'] = "./uploads/docments";
            $config['allowed_types'] = 'pdf|jpg|jpeg|png|doc|docx|svg|webp|gif|bmp|tiff|txt|xls|xlsx|ppt|pptx';
            $config['max_size'] = 9216; // 9 MB
            $config['file_name'] = 'doc_' . $teacher_id . '_' . time();
            $config['encrypt_name'] = FALSE;

            $config['max_size'] = 9216; // 9 MB
            $config['file_name'] = 'doc_' . $teacher_id . '_' . time();
            $config['encrypt_name'] = FALSE;

            $this->load->library('upload', $config);


            if ($this->upload->do_upload('document_file')) {
                $upload_data = $this->upload->data();
                $file_path = 'uploads/documents/' . $upload_data['file_name'];
            } else {
                $error = $this->upload->display_errors();
                log_message('error', 'Upload error: ' . $error);
                $this->session->set_flashdata('error', 'Document upload failed: ' . $error);
                redirect('AdminController/instructor_overwiew/' . $table_teacher_id);
                return;
            }
        }



        $data = [
            'teacher_id' => $teacher_id,
            'document_name' => $document_name,
            'document_type' => $document_type,
            'description' => $description,
            'file_path' => $file_path,
            'certification_link' => $document_type === 'certification' ? $certification_link : null
        ];
        $this->DocumentModel->insert_document($data);
        $this->session->set_flashdata('success', 'Document uploaded successfully!');
        redirect('AdminController/instructor_overwiew/' . $table_teacher_id);
        redirect('AdminController/instructor_overwiew/' . $table_teacher_id);
    }

    public function delete_document($id, $teacher_id)
    {
    public function delete_document($id, $teacher_id)
    {
        $doc = $this->DocumentModel->get_document($id);
        if ($doc && $doc->file_path && file_exists('./' . $doc->file_path)) {
            unlink('./' . $doc->file_path);
        }
        $this->DocumentModel->delete_document($id);
        $this->session->set_flashdata('success', 'Document deleted successfully!');
        redirect('AdminController/instructor_overwiew/' . $teacher_id);
        redirect('AdminController/instructor_overwiew/' . $teacher_id);
    }

    public function edit_student($id)
    {
        $this->load->model('StudentModel');
        $student = $this->StudentModel->get_student_by_id($id);
        if (!$student) {
            $this->session->set_flashdata('error', 'Student not found.');
            redirect('user_manage_student');
        }
        $data = $this->data;
        $data['student'] = $student;
        $this->load->view('admin/student_edit', $data);
    }

    public function update_student($id)
    {
        $this->load->model('StudentModel');
        $student = $this->StudentModel->get_student_by_id($id);
        if (!$student) {
            $this->session->set_flashdata('error', 'Student not found.');
            redirect('user_manage_student');
        }
        $update_data = [
            'std_id' => $this->input->post('std_id'),
            'f_name' => $this->input->post('f_name'),
            'l_name' => $this->input->post('l_name'),
            'username' => $this->input->post('username'),
            'phone' => $this->input->post('phone'),
            'email' => $this->input->post('email'),
            'dob' => $this->input->post('dob'),
            'description' => $this->input->post('description'),
            'city' => $this->input->post('city'),
            'address' => $this->input->post('address'),
            'pincode' => $this->input->post('pincode'),
            'state' => $this->input->post('state'),
            'status' => $this->input->post('status'),
            'courses_in' => $this->input->post('courses_in'),
            'facebook_link' => $this->input->post('facebook_link'),
            'twitter_link' => $this->input->post('twitter_link'),
            'linked_in_link' => $this->input->post('linked_in_link'),
            'insta_link' => $this->input->post('insta_link'),
            'website' => $this->input->post('website'),
            'github_link' => $this->input->post('github_link'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        // Password update (optional)
        if ($this->input->post('password')) {
            $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }
        // Profile image upload
        if (!empty($_FILES['profile_image']['name'])) {
            $config['upload_path'] = './uploads/profile/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size'] = 2048;
            $config['file_name'] = 'student_' . $id . '_' . time();
            $this->load->library('upload', $config);
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }
            $this->upload->initialize($config);
            if ($this->upload->do_upload('profile_image')) {
                $upload_data = $this->upload->data();
                $update_data['profile_image'] = 'uploads/profile/' . $upload_data['file_name'];
                // Optionally delete old image
                if (!empty($student->profile_image) && file_exists('./' . $student->profile_image)) {
                    unlink('./' . $student->profile_image);
                }
            } else {
                $this->session->set_flashdata('error', 'Profile image upload failed: ' . $this->upload->display_errors());
                redirect('edit_student_admin/' . $id);
                return;
            }
        }
        $result = $this->StudentModel->update_student($id, $update_data);
        if ($result) {
            $this->session->set_flashdata('success', 'Student updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update student.');
        }
        redirect('edit_student_admin/' . $id);
    }

    // ==================== SITE SETTINGS METHODS ====================

    public function smtp_settings()
    {
        $data = $this->data;
        $data['smtp_settings'] = $this->SiteSettingsModel->getSmtpSettings();


        $this->load->view('admin/smtp_settings', $data);
    }



    public function update_smtp_settings()
    {
        if ($this->input->method() == 'post') {
            $smtp_data = [
                'smtp_host' => $this->input->post('smtp_host'),
                'smtp_port' => $this->input->post('smtp_port'),
                'smtp_username' => $this->input->post('smtp_username'),
                'smtp_password' => $this->input->post('smtp_password'),
                'smtp_encryption' => $this->input->post('smtp_encryption'),
                'from_email' => $this->input->post('from_email'),
                'from_name' => $this->input->post('from_name'),
                'reply_to_email' => $this->input->post('reply_to_email'),
                'reply_to_name' => $this->input->post('reply_to_name'),
                'is_active' => $this->input->post('is_active') ? 1 : 0,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->SiteSettingsModel->updateSmtpSettings($smtp_data);


            if ($result) {
                $this->session->set_flashdata('success', 'SMTP settings updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update SMTP settings.');
            }
        }


        redirect('AdminController/smtp_settings');
    }

    /**
     * Test SMTP connection
     */
    public function test_smtp_connection()
    {
        if ($this->input->method() == 'post') {
            $smtp_data = [
                'smtp_host' => $this->input->post('smtp_host'),
                'smtp_port' => $this->input->post('smtp_port'),
                'smtp_username' => $this->input->post('smtp_username'),
                'smtp_password' => $this->input->post('smtp_password'),
                'smtp_encryption' => $this->input->post('smtp_encryption'),
                'from_email' => $this->input->post('from_email'),
                'from_name' => $this->input->post('from_name')
            ];

            $result = $this->SiteSettingsModel->testSmtpConnection($smtp_data);


            if ($result) {
                $this->session->set_flashdata('success', 'SMTP connection test successful!');
            } else {
                $this->session->set_flashdata('error', 'SMTP connection test failed. Please check your settings.');
            }
        }


        redirect('AdminController/smtp_settings');
    }

    /**
     * Enable two-factor authentication
     */
    public function enable_two_factor()
    {
        $result = $this->SiteSettingsModel->enableTwoFactorAuth($this->user_id, 'admin', '', '');


        if ($result) {
            $this->session->set_flashdata('success', 'Two-factor authentication enabled successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to enable two-factor authentication.');
        }


        redirect('AdminController/site_settings');
    }

    /**
     * Disable two-factor authentication
     */
    public function disable_two_factor()
    {
        $result = $this->SiteSettingsModel->disableTwoFactorAuth($this->user_id, 'admin');


        if ($result) {
            $this->session->set_flashdata('success', 'Two-factor authentication disabled successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to disable two-factor authentication.');
        }


        redirect('AdminController/site_settings');
    }

    /**
     * Generate backup codes
     */
    public function generate_backup_codes()
    {
        // Check if 2FA is enabled
        if (!$this->SiteSettingsModel->isTwoFactorEnabled($this->user_id, 'admin')) {
            $this->session->set_flashdata('error', 'Two-factor authentication must be enabled before generating backup codes.');
            redirect('AdminController/site_settings');
        }


        // Generate backup codes
        $backup_codes = $this->SiteSettingsModel->generateBackupCodes($this->user_id, 'admin', 10, 8);


        $data = $this->data;
        $data['backup_codes'] = $backup_codes;


        $this->load->view('admin/backup_codes', $data);
    }

    /**
     * AJAX method to verify 2FA code
     */
    public function verify_two_factor_code()
    {
        if ($this->input->is_ajax_request()) {
            $code = $this->input->post('code');
            $result = $this->SiteSettingsModel->verifyTwoFactorCode($this->user_id, 'admin', $code);


            echo json_encode(['success' => $result]);
        }
    }

    /**
     * AJAX method to get 2FA status
     */
    public function get_two_factor_status()
    {
        if ($this->input->is_ajax_request()) {
            $status = $this->SiteSettingsModel->isTwoFactorEnabled($this->user_id, 'admin');
            echo json_encode(['enabled' => $status]);
        }
    }

    // ==================== TEACHER REVIEW APPROVAL ====================
    public function teacher_review_approvals()
    {
    public function teacher_review_approvals()
    {
        $data = $this->data;
        $data['pending_reviews'] = $this->TeacherModel->getPendingReviews();
        $this->load->view('admin/teacher_review_approvals', $data);
    }
    public function approve_teacher_review($review_id)
    {
    public function approve_teacher_review($review_id)
    {
        $this->TeacherModel->approveReview($review_id);
        $this->session->set_flashdata('success', 'Review approved successfully.');
        redirect('AdminController/teacher_review_approvals');
    }
    public function reject_teacher_review($review_id)
    {
    public function reject_teacher_review($review_id)
    {
        $this->TeacherModel->rejectReview($review_id);
        $this->session->set_flashdata('success', 'Review rejected.');
        redirect('AdminController/teacher_review_approvals');
    }

    public function edit_teacher_admin($id = null)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid teacher ID.');
            redirect('AdminController/view_teachers');
        }
        $this->load->model('SkillModel');
        $data = $this->data;
        $teacher = $this->AdminModel->getTeacherById($id);
        if (!$teacher) {
            $this->session->set_flashdata('error', 'Teacher not found.');
            redirect('AdminController/view_teachers');
        }
        $teacher_skills = array_map(function ($s) {
            return $s->skill;
        }, $this->SkillModel->get_skills_by_teacher($teacher->teacher_id));
        $teacher_skills = array_map(function ($s) {
            return $s->skill;
        }, $this->SkillModel->get_skills_by_teacher($teacher->teacher_id));
        $data['teacher'] = $teacher;
        $data['teacher_skills'] = $teacher_skills;
        if ($this->input->post('update_teacher')) {
            $update_data = array(
                'f_name' => $this->input->post('f_name'),
                'l_name' => $this->input->post('l_name'),
                'teacher_id' => $this->input->post('teacher_id'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'username' => $this->input->post('username'),
                'dob' => $this->input->post('dob'),
                'marital_status' => $this->input->post('marital_status'),
                'emergency_contact' => $this->input->post('emergency_contact'),
                'website' => $this->input->post('website'),
                'current_addr' => $this->input->post('current_addr'),
                'permanent_addr' => $this->input->post('permanent_addr'),
                'state' => $this->input->post('state'),
                'designation' => $this->input->post('designation'),
                'date_of_joining' => $this->input->post('date_of_joining'),
                'subject_specialization' => $this->input->post('subject_specialization'),
                'specialties' => $this->input->post('specialties'),
                'qualification' => $this->input->post('qualification'),
                'experience' => $this->input->post('experience'),
                'achievements' => $this->input->post('achievements'),
                'reference_code' => $this->input->post('reference_code'),
                'linked_in_link' => $this->input->post('linked_in_link'),
                'x_link' => $this->input->post('x_link'),
                'description' => $this->input->post('description'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            if (!empty($_FILES['profile_pic']['name'])) {
                $profile_pic = $this->uploadProfileImage($update_data['teacher_id']);
                if ($profile_pic) {
                    $update_data['profile_pic'] = $profile_pic;
                }
            }
            if (!empty($_FILES['uploaded_resume']['name'])) {
                $resume = $this->uploadResume($update_data['teacher_id']);
                if ($resume) {
                    $update_data['uploaded_resume'] = $resume;
                }
            }
            $this->AdminModel->updateTeacher($id, $update_data);
            // Update skills
            $skills_string = $this->input->post('skillsInput');
            $skills_array = preg_split('/[,;|]+/', $skills_string);
            $this->SkillModel->delete_skills_by_teacher($update_data['teacher_id']);
            foreach ($skills_array as $skill) {
                $skill = trim($skill);
                if ($skill !== '') {
                    $this->SkillModel->insert_skill([
                        'teacher_id' => $update_data['teacher_id'],
                        'skill' => $skill,
                        'done_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }
            $this->session->set_flashdata('success', 'Teacher updated successfully!');
            redirect("edit_teacher_admin/$id");
        }
        $this->load->view('admin/edit_teacher', $data);
    }


    // Payment Settings Methods
    public function payment_settings()
    {
        // Fetch bank account details
        $data['account_details'] = $this->PaymentModel->get_account_details();

        // Fetch payment gateways and API keys for the tables
        $data['payment_gateways'] = $this->PaymentModel->get_all_gateways();
        $data['api_keys'] = $this->PaymentModel->get_all_api_keys();

        $this->load->view('admin/payment_settings', $data); // Load your view file
    }
    public function updateAccountDetails()
    {
        $id = $this->input->post('account_id');
        $data = array(
            'holder_name' => $this->input->post('h_name'),
            'account_nb' => $this->input->post('accont_nb'),
            'ifsc_code' => $this->input->post('ifsc'),
            'bank_name' => $this->input->post('b_name'),
            'branch' => $this->input->post('brnh'),
            'city' => $this->input->post('city'),
            'address' => $this->input->post('address'),
            'status' => $this->input->post('account_Status'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if (empty($id)) { // If no ID is passed, it's a new entry
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['for_method'] = 'N/A';

            $direct = array(
                'method' => 'direct_transfer',
                'status' => $data['status'],
                'gateway_name' => 'direct_transfer gateway',
                'gateway_type' => 'direct_transfer',
                'gateway_created_at' => date('Y-m-d H:i:s')
            );

            $this->PaymentModel->update_or_insert_direct_transfer($direct);

            if ($this->PaymentModel->update_or_insert_account_details($data)) {
                $this->session->set_flashdata('success', 'Account details added successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to add account details.');
            }
        } else { // Update existing
            $direct = array(
                'method' => 'direct_transfer',
                'status' => $data['status'],
                'gateway_updated_at' => date('Y-m-d H:i:s')
            );
            $this->PaymentModel->update_or_insert_direct_transfer($direct, 'direct_transfer');
            if ($this->PaymentModel->update_or_insert_account_details($data, $id)) {
                $this->session->set_flashdata('success', 'Account details updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update account details.');
            }
        }

        redirect(base_url() . 'payment_settings'); // Redirect back to the settings page
    }

    public function saveGateway()
    {
        $id = $this->input->post('gateway_id');
        $data = array(
            'gateway_name' => $this->input->post('gatename'),
            'gateway_type' => $this->input->post('gatetype'),
            'method' => $this->input->post('mthd'),
            'status' => $this->input->post('gatestatus'),
            'gateway_updated_at' => date('Y-m-d H:i:s')
        );

        if (empty($id)) {
            $data['gateway_created_at'] = date('Y-m-d H:i:s');
            if ($this->PaymentModel->add_gateway($data)) {
                $this->session->set_flashdata('success', 'Payment gateway added successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to add payment gateway.');
            }
        } else { // Update existing gateway
            if ($this->PaymentModel->update_gateway($id, $data)) {
                $this->session->set_flashdata('success', 'Payment gateway updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update payment gateway.');
            }
        }

        redirect(base_url() . 'payment_settings');
    }
    public function deleteGateway($id)
    {
        if ($this->PaymentModel->delete_gateway($id)) {
            $this->session->set_flashdata('success', 'Payment gateway deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete payment gateway.');
        }
        redirect(base_url() . 'payment_settings');
    }
    public function saveApiKey()
    {
        $id = $this->input->post('api_key_id');
        $data = array(
            'gateway' => $this->input->post('gate'),
            'api_key' => $this->input->post('api'),
            'api_secret' => $this->input->post('secret'),
            'status' => $this->input->post('api_key_status'),
            'key_updated_at' => date('Y-m-d H:i:s')
        );

        if (empty($id)) { // Add new API key
            $data['key_created_at'] = date('Y-m-d H:i:s');
            if ($this->PaymentModel->add_api_key($data)) {
                $this->session->set_flashdata('success', 'API Key added successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to add API Key.');
            }
        } else { // Update existing API key
            if ($this->PaymentModel->update_api_key($id, $data)) {
                $this->session->set_flashdata('success', 'API Key updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update API Key.');
            }
        }

        redirect(base_url() . 'payment_settings');
    }
    public function deleteApiKey($id)
    {
        if ($this->PaymentModel->delete_api_key($id)) {
            $this->session->set_flashdata('success', 'API Key deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete API Key.');
        }
        redirect(base_url() . 'payment_settings');
    }


    // ordere approval methods
    public function admin_order_approval()
    {
        $this->load->model('OrderModel');
        $data['pending_orders'] = $this->OrderModel->get_pending_orderd();
        $data['approved_orders'] = $this->OrderModel->get_approved_orderd();
        $data['rejected_orders'] = $this->OrderModel->get_rejected_orderd();

        $this->load->view('admin/admin_order_approval', $data);
    }
    public function approve_order($order_id)
    {
        if (!$order_id) {
            $this->session->set_flashdata('error', 'Invalid order ID.');
            redirect('admin_order_approval');
        }

        $this->load->model('OrderModel');
        if ($this->OrderModel->approveOrder($order_id)) {
            $this->session->set_flashdata('success', 'Order approved and course access granted (if applicable).');
        } else {
            $this->session->set_flashdata('error', 'Failed to approve order.');
        }
        redirect('admin_order_approval');
    }
    public function reject_order($order_id)
    {
        if (!$order_id) {
            $this->session->set_flashdata('error', 'Invalid order ID.');
            redirect('admin_order_approval');
        }

        $this->load->model('OrderModel');
        if ($this->OrderModel->rejectOrder($order_id)) {
            $this->session->set_flashdata('success', 'Order rejected successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to reject order.');
        }
        redirect('admin_order_approval');
    }



    // Site Settings Methods
    public function site_image_settings()
    {
        $data['settings'] = $this->SiteSettingsModel->getSiteAppearanceSettings();
        $this->load->view('admin/icon_upload', $data);
    }

    public function upload_site_image()
    {
        $setting_type = $this->input->post('setting_type'); // 'site_logo', 'animation_icon', 'favicon'
        $field_name = $this->input->post('field_name'); // 'site_logo_path'

        if (empty($setting_type) || empty($field_name)) {
            $this->session->set_flashdata('error', 'Invalid setting type or field name.');
            redirect('AdminController/site_image_settings');
        }

        // --- Upload Configuration ---
        $config['upload_path'] = './uploads/site_images/';
        $config['allowed_types'] = 'gif|jpg|png|svg|ico';
        $config['max_size'] = 2048;
        $config['max_width'] = 2000; // Max width 
        $config['max_height'] = 2000; // Max height
        $config['file_name'] = $setting_type . '_' . time();

        $this->upload->initialize($config);

        if (!$this->upload->do_upload($setting_type)) {
            $error = $this->upload->display_errors();
            $this->session->set_flashdata('error', 'Upload failed for ' . $setting_type . ': ' . $error);
        } else {
            $upload_data = $this->upload->data();
            $file_path = 'uploads/site_images/' . $upload_data['file_name'];

            // Save the file path to the database
            if ($this->SiteSettingsModel->updateSetting($field_name, $file_path)) {
                $this->session->set_flashdata('success', ucfirst(str_replace('_', ' ', $setting_type)) . ' updated successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to save ' . $setting_type . ' path to database.');
            }
        }

        redirect('AdminController/site_image_settings');
    }
    public function earnings()
    {

        $data = $this->data;
        $orders = $this->OrderModel->get_all_orders();
        $total_profit = $total_earnings = 0;

        foreach ($orders as $order) {
            $total_earnings += $order->course_price;

            if ($order->status == '1') {
                $platform_fee = 0.10 * $order->course_price;
                $total_profit +=  $platform_fee;
            }

        }
        $data['orders'] = $orders;
        $data['total_profit'] = $total_profit;
        $data['total_earnings'] = $total_earnings;
        $data['total_orders'] = count($orders);
        // $data['total_pending_orders'] = $this->OrderModel->get_pending_orders();

        $this->load->view('admin/earnings', $data);
    }
}

