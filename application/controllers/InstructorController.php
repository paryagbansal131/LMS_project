<?php
defined('BASEPATH') or exit('No direct script access allowed');

class InstructorController extends CI_Controller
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
        $data = $this->data;
        $this->load->view('instructor/index', $data);
    }

    public function courses()
    {
        $this->load->model('CourseModel');
        // Only show courses created by this instructor (assuming session id or name)
        $instructor = $this->session->userdata('username') ?? $this->data['name'];
        $data['courses'] = $this->CourseModel->get_courses_by_instructor($instructor);
        $this->load->view('instructor/courses', $data);
    }
    public function create_courses()
    {
        $this->load->model('CourseModel');
        $this->load->model('CategoryModel');
        if ($this->input->post('add_course')) {
            // Handle file upload and form data (similar to CourseController)
            $thumbnail = '';
            if (!empty($_FILES['thumbnail_img']['name'])) {
                $title = $this->input->post('title');
                $file_extension = pathinfo($_FILES['thumbnail_img']['name'], PATHINFO_EXTENSION);
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['file_name'] = strtolower(str_replace(' ', '_', $title)) . '.' . $file_extension;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('thumbnail_img')) {
                    $uploadData = $this->upload->data();
                    $thumbnail = $uploadData['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('create_courses_Instructor');
                }
            }
            $key_features = $this->input->post('key_features');
            $key_features_json = '';
            if ($key_features && is_array($key_features)) {
                $key_features_json = json_encode($key_features);
            }
            $data = array(
                'title' => $this->input->post('title'),
                'keywords' => $this->input->post('keywords'),
                'rating' => $this->input->post('course_rating'),
                'total_lessons' => $this->input->post('total_lessons'),
                'last_updated' => date('Y-m-d H:i:s'),
                'by_instructor' => $this->session->userdata('username') ?? $this->data['name'],
                'in_category' => $this->input->post('category'),
                'requirements' => '',
                'learnings' => $this->input->post('what_youll_learn'),
                'about_course' => $this->input->post('about_course'),
                'Content' => '',
                'selling_price' => $this->input->post('selling_price'),
                'actual_price' => $this->input->post('cost'),
                'course_trailer' => $this->input->post('reference_video_link'),
                'key_highlights' => $key_features_json,
                'status' => 'PendingApproval',
                'deleted_at' => null,
                'thumbnail_img' => $thumbnail,
                'created_at' => date('Y-m-d H:i:s'),
                'ending_date' => $this->input->post('ending_date'),
                'meta_title' => $this->input->post('meta_title'),
                'slug' => $this->input->post('slug'),
                'meta_keywords' => $this->input->post('meta_keywords'),
                'order' => $this->input->post('order'),
                'meta_description' => $this->input->post('meta_description'),
            );
            $result = $this->CourseModel->insert_course($data);
            if ($result) {
                $this->session->set_flashdata('success', 'Course submitted for approval.');
            } else {
                $this->session->set_flashdata('error', 'Failed to create course.');
            }
            redirect('courses_Instructor');
        }
        $data['categories'] = $this->CategoryModel->getAllCategories();
        $this->load->view('instructor/create_courses', $data);
    }
    public function edit_courses($id = null)
    {
        $this->load->model('CourseModel');
        $this->load->model('CategoryModel');
        $data['course'] = $this->CourseModel->get_course_by_id($id);
        $data['categories'] = $this->CategoryModel->getAllCategories();
        $data['existing_key_features'] = array();
        if (!empty($data['course']->key_highlights)) {
            $decoded_features = json_decode($data['course']->key_highlights, true);
            if (is_array($decoded_features)) {
                $data['existing_key_features'] = $decoded_features;
            }
        }
        if ($this->input->post('update_course')) {
            $thumbnail = $data['course']->thumbnail_img;
            if (!empty($_FILES['thumbnail_img']['name'])) {
                $title = $this->input->post('title');
                $file_extension = pathinfo($_FILES['thumbnail_img']['name'], PATHINFO_EXTENSION);
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['file_name'] = strtolower(str_replace(' ', '_', $title)) . '.' . $file_extension;
                $config['overwrite'] = TRUE;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('thumbnail_img')) {
                    $uploadData = $this->upload->data();
                    $new_thumbnail = $uploadData['file_name'];
                    if (!empty($data['course']->thumbnail_img) && $data['course']->thumbnail_img !== $new_thumbnail && file_exists('./uploads/thumbnails/' . $data['course']->thumbnail_img)) {
                        unlink('./uploads/thumbnails/' . $data['course']->thumbnail_img);
                    }
                    $thumbnail = $new_thumbnail;
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    $this->load->view('instructor/course_edit', $data);
                    return;
                }
            }
            $key_features = $this->input->post('key_features');
            $key_features_json = '';
            if ($key_features && is_array($key_features)) {
                $key_features_json = json_encode($key_features);
            }
            $update_data = array(
                'title' => $this->input->post('title'),
                'keywords' => $this->input->post('keywords'),
                'about_course' => $this->input->post('about_course'),
                'rating' => $this->input->post('course_rating'),
                'total_lessons' => $this->input->post('total_lessons'),
                'by_instructor' => $this->session->userdata('username') ?? $data['course']->by_instructor,
                'in_category' => $this->input->post('category'),
                'learnings' => $this->input->post('what_youll_learn'),
                'selling_price' => $this->input->post('selling_price'),
                'actual_price' => $this->input->post('cost'),
                'course_trailer' => $this->input->post('reference_video_link'),
                'thumbnail_img' => $thumbnail,
                'key_highlights' => $key_features_json,
                'ending_date' => $this->input->post('ending_date'),
                'last_updated' => date('Y-m-d H:i:s'),
                'meta_title' => $this->input->post('meta_title'),
                'slug' => $this->input->post('slug'),
                'meta_keywords' => $this->input->post('meta_keywords'),
                'order' => $this->input->post('order'),
                'meta_description' => $this->input->post('meta_description'),
            );
            $result = $this->CourseModel->update_course($id, $update_data);
            if ($result) {
                $this->session->set_flashdata('success', 'Course updated successfully.');
                redirect("edit_courses_Instructor/$id");
            } else {
                $this->session->set_flashdata('error', 'Failed to update course.');
                $this->load->view('instructor/course_edit', $data);
            }
        } else {
            $this->load->view('instructor/course_edit', $data);
        }
    }
    public function delete_course($id)
    {
        $this->load->model('CourseModel');
        $course = $this->CourseModel->get_course_by_id($id);
        if (!empty($course->thumbnail_img) && file_exists('./uploads/thumbnails/' . $course->thumbnail_img)) {
            unlink('./uploads/thumbnails/' . $course->thumbnail_img);
        }
        $this->CourseModel->delete_course($id);
        $this->session->set_flashdata('success', 'Course deleted successfully.');
        redirect('courses_Instructor');
    }
    public function course_overview($id)
    {
        $this->load->model('CourseModel');
        $course_data = $this->CourseModel->get_course_by_id($id);
        if (empty($course_data)) {
            show_error('Course not found', 404);
            return;
        }
        $data = array(
            'course_data' => $course_data,
            'page_title' => 'Course Overview - ' . $course_data->title
        );
        $this->load->view('instructor/course_overview', $data);
    }
    public function course_checkout_payments()
    {
        $this->load->view('instructor/course_checkout', $this->data);
    }
    public function users_students()
    {
        $this->load->view('instructor/user_manage_student', $this->data);
    }
    public function profile_manage_instructor()
    {
        $this->load->view('instructor/profile_settings_instructor', $this->data);
    }
    public function analytics()
    {
        $this->load->view('instructor/reports_analytics', $this->data);
    }
    public function earnings()
    {
        $this->load->view('instructor/earnings', $this->data);
    }
    public function live_classes()
    {
        $this->load->view('instructor/live_classes', $this->data);
    }
    public function password_reset()
    {
        $this->load->view('instructor/pass_reset', $this->data);
    }
    public function message()
    {
        $this->load->view('instructor/message', $this->data);
    }
}
