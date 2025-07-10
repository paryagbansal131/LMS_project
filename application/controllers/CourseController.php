<?php

defined('BASEPATH') or exit('No direct script access allowed');

class CourseController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('CourseModel');
        $this->load->model('CategoryModel');
        $this->load->model('Super_adminModel');

        // $this->user_id = $this->session->userdata('temp_user_id');
        $this->user_id = 1;
        $this->role = $this->session->userdata('temp_role');
        $this->email = $this->session->userdata('temp_email');

        // if (!$this->user_id || !$this->role) {
        //     redirect('login');
        // }

        // Load user data based on role
        // if ($this->role === 'super_admin') {
            $user = $this->Super_adminModel->getAdminByAdminId($this->user_id);
        // }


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
    private function generate_filename_from_title($title, $extension)
    {
        // Remove special characters and convert to lowercase
        $clean_title = strtolower(preg_replace('/[^a-zA-Z0-9\s]/', '', $title));

        // Replace spaces with underscores
        $clean_title = str_replace(' ', '_', $clean_title);

        // Limit to first 30 characters to keep filename reasonable
        $short_title = substr($clean_title, 0, 30);

        // Remove trailing underscore if exists
        $short_title = rtrim($short_title, '_');

        // Return filename without timestamp
        return $short_title . '.' . $extension;
    }

    // CREATE
    public function index()
    {
        $data = $this->data;
        if (isset($_POST['add_course'])) {
            $thumbnail = '';
            if (!empty($_FILES['thumbnail_img']['name'])) {
                $title = $this->input->post('title');
                $file_extension = pathinfo($_FILES['thumbnail_img']['name'], PATHINFO_EXTENSION);

                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['file_name'] = $this->generate_filename_from_title($title, $file_extension);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('thumbnail_img')) {
                    $uploadData = $this->upload->data();
                    $thumbnail = $uploadData['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('create_courses_s_admin');
                }
            }

            // Handle key features checkboxes
            $key_features = $this->input->post('key_features');
            $key_features_json = '';
            if ($key_features && is_array($key_features)) {
                $key_features_json = json_encode($key_features);
            }

            // Data array matching your actual form field names to database columns
            $data = array(
                // Form: name="title" -> DB: title
                'title' => $this->input->post('title'),

                // Form: name="keywords" -> DB: keywords  
                'keywords' => $this->input->post('keywords'),

                // Form: name="course_rating" -> DB: rating
                'rating' => $this->input->post('course_rating'),

                // Form: name="total_lessons" -> DB: total_lessons
                'total_lessons' => $this->input->post('total_lessons'),

                // Keep existing fields that don't have form equivalents as empty/default
                'last_updated' => date('Y-m-d H:i:s'), // Auto-set to current date

                // Form: name="instructors" -> DB: by_instructor
                'by_instructor' => $this->input->post('instructors'),

                // Form: name="category" -> DB: in_category
                'in_category' => $this->input->post('category'),

                // No form field for requirements - keep empty or remove

                'requirements' => $this->input->post('requirements'),

                // Form: name="what_youll_learn" -> DB: learnings
                'learnings' => $this->input->post('what_youll_learn'),

                // Form: name="about_course" -> DB: about_course
                'about_course' => $this->input->post('about_course'),

                // No form field for Content - keep empty or remove
                'Content' => '',

                // Form: name="selling_price" -> DB: selling_price
                'selling_price' => $this->input->post('selling_price'),

                // Form: name="cost" -> DB: actual_price
                'actual_price' => $this->input->post('cost'),

                // Form: name="reference_video_link" -> DB: course_trailer
                'course_trailer' => $this->input->post('reference_video_link'),

                // No form field for key_highlights - keep empty or remove
                'key_highlights' => $key_features_json,

                // Form: name="status" -> DB: status (or default to active)
                'status' => 'PendingApproval',

                // Column 18: deleted_at (will be null for new records)
                'deleted_at' => null,

                // Form: name="thumbnail_img" (file) -> DB: thumbnail_img
                'thumbnail_img' => $thumbnail,

                // Auto-set created_at
                'created_at' => date('Y-m-d H:i:s'),

                // Additional field from form
                'ending_date' => $this->input->post('ending_date'),

                // New fields
                'meta_title' => $this->input->post('meta_title'),
                'slug' => $this->input->post('slug'),
                'meta_keywords' => $this->input->post('meta_keywords'),
                'order' => $this->input->post('order'),
                'meta_description' => $this->input->post('meta_description'),
                'currency' => $this->input->post('currency'),
            );

            $result = $this->CourseModel->insert_course($data);

            if ($result) {
                $this->session->set_flashdata('success', 'Course added successfully.');
                // For debugging - show selected features
                if ($key_features) {
                    $features_text = implode(', ', $key_features);
                    $this->session->set_flashdata('info', 'Selected features: ' . $features_text);
                }
            } else {
                $this->session->set_flashdata('error', 'Failed to add course.');
            }

            redirect('create_courses_s_admin');
        }

        $data['all_categories'] = $this->CategoryModel->getAllCategories();

        $this->load->view('super_admin/create_courses', $data);
    }

    public function get_categories_ajax()
{
    $this->load->model('Category_model');
    $data = $this->data;
    $categories = $this->CategoryModel->getAllCategories();

    // Return only category_name field
    $result = [];
    foreach ($categories as $cat) {
        $result[] = ['category_name' => $cat->category_name];
    }

    echo json_encode($result);
}


    // READ - Only show active courses
    public function list()
    {
        $data = $this->data;
        $this->load->model('CourseModel');
        $limit = 12;
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;
        $total_courses = $this->CourseModel->count_courses('active');
        $total_pages = ceil($total_courses / $limit);
        $data['courses'] = $this->CourseModel->get_courses_paginated($limit, $offset, 'active');
        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['total_courses'] = $total_courses;
        $this->load->view('super_admin/courses', $data);
    }

    // READ - Show all courses including inactive (for admin panel)
    public function list_all()
    {
        $data = $this->data;
        $this->load->model('CourseModel');
        $limit = 12;
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;
        $total_courses = $this->CourseModel->count_all_courses();
        $total_pages = ceil($total_courses / $limit);
        $data['courses'] = $this->CourseModel->get_courses_paginated_admin($limit, $offset);
        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['total_courses'] = $total_courses;
        
        $this->load->view('super_admin/courses', $data);
    }

    // READ - Show only inactive courses (for admin panel)
    public function list_inactive()
    {
        $data = $this->data;
        $this->load->model('CourseModel');
        $limit = 12;
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;
        $total_courses = $this->CourseModel->count_courses('inactive');
        $total_pages = ceil($total_courses / $limit);
        $data['courses'] = $this->CourseModel->get_courses_paginated($limit, $offset, 'inactive');
        $data['current_page'] = $page;
        $data['total_pages'] = $total_pages;
        $data['total_courses'] = $total_courses;
        $this->load->view('super_admin/courses', $data);
    }

    public function course_overview($course_id = null)
    {

        $data = $this->data;
        // Validate course ID
        if (empty($course_id) || !is_numeric($course_id)) {
            show_error('Invalid course ID provided', 404);
            return;
        }

        // Load the course model
        $this->load->model('CourseModel');

        $course_data = $this->CourseModel->get_course_by_id($course_id);
        $chapters = $this->CourseModel->get_chapters_for_listing_by_course($course_id);

        // Check if course exists
        if (empty($course_data)) {
            show_error('Course not found', 404);
            return;
        }

        $chapter_tree = [];
        foreach ($chapters as $chapter) {
            if ($chapter->parent_chapter_id === NULL) {
                $chapter_tree[$chapter->id] = [
                    'chapter' => $chapter,
                    'subchapters' => []
                ];
            } else {
                if (!isset($chapter_tree[$chapter->parent_chapter_id])) {
                    $chapter_tree[$chapter->parent_chapter_id] = [
                        'chapter' => null,
                        'subchapters' => []
                    ];
                }
                $chapter_tree[$chapter->parent_chapter_id]['subchapters'][] = $chapter;
            }
        }

        // Prepare data for the view
        $data = array(
            'course_data' => $course_data,
            'chapter_tree' => $chapter_tree,
            'enrollment_count' => 0,
            'course_reviews' => array(),
            'total_reviews' => 0,
            'course_images' => array(),
            'page_title' => 'Course Overview - ' . $course_data->title
        );

        $this->load->view('super_admin/course_overview', $data);
    }

    public function edit($id)
    {
        // Load required libraries
        $this->load->library('upload');
        $data = $this->data;

        // Get course data
        $data['course'] = $this->CourseModel->get_course_by_id($id);
        $data['categories'] = $this->CategoryModel->getAllCategories();

        // Decode key_highlights for checked features
        $data['existing_key_features'] = array();
        if (!empty($data['course']->key_highlights)) {
            $decoded_features = json_decode($data['course']->key_highlights, true);
            if (is_array($decoded_features)) {
                $data['existing_key_features'] = $decoded_features;
            }
        }

        // Check if course exists
        if (!$data['course']) {
            $this->session->set_flashdata('error', 'Course not found.');
            redirect('courses_s_admin');
            return;
        }

        // Handle form submission
        if ($this->input->post('update_course')) {



            // Handle thumbnail upload
            $thumbnail = $data['course']->thumbnail_img; // Keep existing thumbnail by default

            if (!empty($_FILES['thumbnail_img']['name'])) {
                $title = $this->input->post('title');
                $file_extension = pathinfo($_FILES['thumbnail_img']['name'], PATHINFO_EXTENSION);

                // Configure upload settings
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['max_size'] = 5120; // 5MB max
                $config['file_name'] = $this->generate_filename_from_title($title, $file_extension);
                $config['overwrite'] = TRUE;

                $this->upload->initialize($config);

                if ($this->upload->do_upload('thumbnail_img')) {
                    $uploadData = $this->upload->data();
                    $new_thumbnail = $uploadData['file_name'];

                    // Delete the old thumbnail file if it exists and is different
                    if (
                        !empty($data['course']->thumbnail_img) &&
                        $data['course']->thumbnail_img !== $new_thumbnail &&
                        file_exists('./uploads/thumbnails/' . $data['course']->thumbnail_img)
                    ) {
                        unlink('./uploads/thumbnails/' . $data['course']->thumbnail_img);
                    }

                    $thumbnail = $new_thumbnail;
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    $this->load->view('edit_courses_s_admin', $data);
                    return;
                }
            }

            // Handle key features checkboxes
            $key_features = $this->input->post('key_features');
            $key_features_json = '';
            if ($key_features && is_array($key_features)) {
                $key_features_json = json_encode($key_features);
            }

            // Prepare update data array - matching all database columns
            $update_data = array(
                // Basic course information
                'title' => $this->input->post('title'),
                'keywords' => $this->input->post('keywords') ? $this->input->post('keywords') : '',
                'about_course' => $this->input->post('about_course') ? $this->input->post('about_course') : '',

                // Course metrics and details
                'rating' => $this->input->post('course_rating') ? $this->input->post('course_rating') : 0,
                'total_lessons' => $this->input->post('total_lessons'),
                'by_instructor' => $this->input->post('instructors') ? $this->input->post('instructors') : '',
                'in_category' => $this->input->post('category') ? $this->input->post('category') : '',

                // Learning content
                'learnings' => $this->input->post('what_youll_learn') ? $this->input->post('what_youll_learn') : '',
                'requirements' => $this->input->post('requirements') ? $this->input->post('requirements') : '',
                'Content' => '', // Not in form - keep empty or existing

                // Pricing
                'selling_price' => $this->input->post('selling_price'),
                'actual_price' => $this->input->post('cost') ? $this->input->post('cost') : 0,

                // Media and features
                'course_trailer' => $this->input->post('reference_video_link') ? $this->input->post('reference_video_link') : '',
                'thumbnail_img' => $thumbnail,
                'key_highlights' => $key_features_json,

                // Status and dates
                'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
                'ending_date' => $this->input->post('ending_date') ? $this->input->post('ending_date') : null,
                'last_updated' => date('Y-m-d H:i:s'),

                // 'created_at' - Don't update this
                // 'deleted_at' - Don't update this unless restoring/deleting

                // New fields
                'meta_title' => $this->input->post('meta_title'),
                'slug' => $this->input->post('slug'),
                'meta_keywords' => $this->input->post('meta_keywords'),
                'order' => $this->input->post('order'),
                'meta_description' => $this->input->post('meta_description'),
                'currency' => $this->input->post('currency'),
            );

            // Update the course
            $result = $this->CourseModel->update_course($id, $update_data);

            if ($result) {
                $this->session->set_flashdata('success', 'Course updated successfully.');
                redirect("edit_course/$id");
            } else {
                $this->session->set_flashdata('error', 'Failed to update course.');
                $this->load->view('edit_courses_s_admin', $data);
            }
        } else {
            $this->load->view('super_admin/course_edit', $data);
        }
    }

    // Additional helper method for better error handling
    private function handle_upload_error($errors)
    {
        $error_messages = array(
            'upload_userfile_not_set' => 'No file was uploaded.',
            'upload_file_exceeds_limit' => 'The uploaded file exceeds the maximum allowed size.',
            'upload_file_exceeds_form_limit' => 'The uploaded file exceeds the form limit.',
            'upload_file_partial' => 'The file was only partially uploaded.',
            'upload_no_temp_dir' => 'Missing a temporary folder.',
            'upload_cant_write' => 'Failed to write file to disk.',
            'upload_stopped_by_extension' => 'File upload stopped by extension.',
            'upload_no_file_selected' => 'No file was selected for upload.',
            'upload_invalid_filetype' => 'The filetype you are attempting to upload is not allowed.',
            'upload_invalid_filesize' => 'The file you are attempting to upload is larger than the permitted size.',
        );

        foreach ($error_messages as $key => $message) {
            if (strpos($errors, $key) !== false) {
                return $message;
            }
        }

        return $errors; // Return original error if no match found
    }
    // SOFT DELETE - Change status to inactive
    public function delete($id)
    {
        $update_data = array(
            'status' => 'inactive',
            'deleted_at' => date('Y-m-d H:i:s')
        );

        $this->CourseModel->update_course($id, $update_data);
        $this->session->set_flashdata('success', 'Course deleted successfully.');
        redirect('courses_s_admin');
    }

    // RESTORE - Change status back to active
    public function restore($id)
    {
        $update_data = array(
            'status' => 'active',
            'deleted_at' => null
        );

        $this->CourseModel->update_course($id, $update_data);
        $this->session->set_flashdata('success', 'Course restored successfully.');
        redirect('courses_s_admin');
    }

    // HARD DELETE - Permanently delete course and its files
    public function permanent_delete($id)
    {
        // Get course data to delete associated thumbnail file
        $course = $this->CourseModel->get_course_by_id($id);

        // Delete thumbnail file if exists
        if (!empty($course->thumbnail_img) && file_exists('./uploads/thumbnails/' . $course->thumbnail_img)) {
            unlink('./uploads/thumbnails/' . $course->thumbnail_img);
        }

        $this->CourseModel->delete_course($id);
        $this->session->set_flashdata('success', 'Course permanently deleted.');
        redirect('courses_s_admin');
    }

    // Debug method to check posted data
    public function debug_post()
    {
        if ($_POST) {
            echo "<h3>All POST Data:</h3>";
            echo "<pre>";
            print_r($_POST);
            echo "</pre>";

            echo "<h3>Key Features:</h3>";
            $key_features = $this->input->post('key_features');
            if ($key_features) {
                echo "<pre>";
                print_r($key_features);
                echo "</pre>";
                echo "JSON: " . json_encode($key_features);
            } else {
                echo "No key features selected";
            }
        }
    }

    public function add_topic($course_id = null)
    {
        $data = $this->data;
        $data['course'] = $this->CourseModel->get_course_by_id($course_id);
        $data['topics'] = $this->CourseModel->get_topics_by_course_id($course_id);

        if (isset($_POST['add_topic'])) {

            $next_order = $this->CourseModel->get_next_topic_order($course_id);

            $data = array(
                'course_id' => $this->input->post('course_id'),
                'topic_name' => $this->input->post('topic_name'),
                'topic_order' => $next_order
            );

            // Insert the topic
            $result = $this->CourseModel->insert_topic($data);

            if ($result) {
                $this->session->set_flashdata('success', 'Topic added successfully!');
                redirect("add_topic_admin/" . $data['course_id']);
            } else {
                $this->session->set_flashdata('error', 'Failed to add topic.');
                redirect(base_url("add_topic_admin/$course_id"));
            }
        }

        $this->load->view('super_admin/add_topics', $data);
    }
    public function delete_topic($topic_id = null)
    {
        if (!$this->CourseModel->topic_exists($topic_id)) {
            $this->session->set_flashdata('error', 'Topic not found.');
            redirect(base_url() . 'add_topic_s_admin');
        }

        $topic = $this->CourseModel->get_topic_by_id($topic_id);
        $course_id = $topic->course_id;

        if ($this->CourseModel->delete_topic($topic_id)) {
            $this->session->set_flashdata('success', 'Topic deleted successfully.');
            redirect(base_url() . 'add_topic_admin/' . $course_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to delete topic.');
            redirect(base_url() . 'add_topic_admin/' . $course_id);
        }

    }
    public function book_material($course_id = NULL)
    {
        $data = $this->data;
        $data['course'] = $this->CourseModel->get_course_by_id($course_id);
        $data['topics'] = $this->CourseModel->get_topics_by_course_id($course_id);

        // echo $course_data;
        $this->load->view('super_admin/book_material', $data);
    }

    public function add_material($course_id = null)
    {
        $data = $this->data;
        $data['course'] = $this->CourseModel->get_course_by_id($course_id);
        $data['topic'] = $this->CourseModel->get_topic_by_id($course_id); // Assuming this gets a single topic

        // Fetch main chapters of the topic to populate the 'Parent Chapter' dropdown
        $data['main_chapters'] = $this->CourseModel->get_main_chapters_by_topic($data['topic']->id);

        if (isset($_POST['add_material'])) {
            $topic_id = $this->input->post('topic_id');
            $parent_id = $this->input->post('parent_chapter_id');

            $insert_data = [
                'course_id' => $this->input->post('course_id'),
                'topic_id' => $topic_id,
                'name_chapter' => $this->input->post('book_name'),
                'material' => $this->input->post('book_material'),
                'chapter_formatting' => $this->input->post('chapter_formatting'),
                'custom_type' => $this->input->post('custom_tile'),
                'availability' => $this->input->post('availablity_setting'),
                'id_number' => $this->input->post('id_number'),
            ];

            // Check if it's a subchapter by seeing if a parent was selected
            if (!empty($parent_id)) {
                // It's a SUBCHAPTER
                $parent_chapter = $this->CourseModel->get_chapter_by_id($parent_id);
                $insert_data['parent_chapter_id'] = $parent_id;
                $insert_data['chapter_order'] = $parent_chapter->chapter_order; // Inherit parent's main order
                $insert_data['sub_chapter_order'] = $this->CourseModel->get_next_sub_chapter_order($parent_id);
            } else {
                // It's a MAIN CHAPTER
                $insert_data['parent_chapter_id'] = NULL;
                $insert_data['chapter_order'] = $this->CourseModel->get_next_chapter_order($topic_id);
                $insert_data['sub_chapter_order'] = NULL;
            }

            if ($this->CourseModel->insert_chapter($insert_data)) {
                $this->session->set_flashdata('success', 'Chapter added successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to add chapter.');
            }
            redirect(base_url("list_chapters/$topic_id"));
        }
        $this->load->view('super_admin/add_material', $data);
    }
    public function list_chapters($topic_id)
    {
        $data = $this->data;
        // Get all chapters for the given topic, ordered for listing
        $data['chapters'] = $this->CourseModel->get_chapters_for_listing($topic_id);
        $data['topic_id'] = $topic_id; // Still useful to pass the topic ID

        // Fetch topic details
        $topic = $this->CourseModel->get_topic_by_id($topic_id);

        $data['topic_name'] = null;
        $data['course_name'] = null;
        $data['course_id'] = null;

        if ($topic) {
            $data['topic_name'] = $topic->topic_name; // Assuming 'topic_name' is a column in your 'topic' table
            $data['course_id'] = $topic->course_id;

            // Fetch course details using the course_id from the topic
            $course = $this->CourseModel->get_course_by_id($topic->course_id);
            if ($course) {
                $data['course_name'] = $course->title; // Assuming 'title' is the course name column in your 'courses' table
            }
        }

        // Load the view with all the prepared data
        $this->load->view('super_admin/book_material', $data);
    }
    public function edit_chapter($id)
    {
        $data['chapter'] = $this->CourseModel->get_chapter_by_id($id);
$data = $this->data;
        if (isset($_POST['update_material'])) {
            $update_data = [
                'name_chapter' => $this->input->post('book_name'),
                'material' => $this->input->post('book_material'),
                'chapter_formatting' => $this->input->post('chapter_formatting'),
                'custom_type' => $this->input->post('custom_type'),
                'availability' => $this->input->post('availability'),
                'id_number' => $this->input->post('id_number'),
            ];

            $this->CourseModel->update_chapter($id, $update_data);
            $this->session->set_flashdata('success', 'Chapter updated successfully!');
            redirect('list_chapters/' . $data['chapter']->topic_id);
        }

        $this->load->view('super_admin/edit_material', $data); // Can reuse the add view for editing
    }
    public function delete_chapter($id)
    {
        $chapter = $this->CourseModel->get_chapter_by_id($id);
        if ($chapter) {
            $this->CourseModel->delete_chapter_and_children($id);
            $this->session->set_flashdata('success', 'Chapter and its sub-topics deleted.');
            redirect('list_chapters/' . $chapter->topic_id);
        } else {
            $this->session->set_flashdata('error', 'Chapter not found.');
            redirect('your_default_course_page'); // Fallback redirect
        }
    }

    private function get_next_chapter_order($topic_id)
    {
        $this->db->select_max('chapter_order');
        $this->db->where('topic_id', $topic_id);
        $query = $this->db->get('chapter');
        $max = $query->row()->chapter_order;
        return ($max !== null) ? $max + 1 : 1;
    }

    public function course_approval()
    {
        $data = $this->data;
        $this->load->model('CourseModel');
        $data['pending_courses'] = $this->CourseModel->get_courses_by_status('PendingApproval');
        $this->load->view('super_admin/course_approval', $data);
    }
    public function approve_course($id)
    {
        $this->CourseModel->update_course($id, ['status' => 'active']);
        $this->session->set_flashdata('success', 'Course approved and activated.');
        redirect('CourseController/course_approval');
    }
    public function reject_course($id)
    {
        $this->CourseModel->update_course($id, ['status' => 'inactive']);
        $this->session->set_flashdata('error', 'Course rejected and set to inactive.');
        redirect('CourseController/course_approval');
    }
    public function course_overview_pending_approval($course_id)
    {
        $this->load->model('CourseModel');
        $data = $this->data;
        $course_data = $this->CourseModel->get_course_by_id($course_id);
        if (empty($course_data)) {
            show_error('Course not found', 404);
            return;
        }
        $data = array(
            'course_data' => $course_data,
            'page_title' => 'Pending Approval Course Overview - ' . $course_data->title
        );
        $this->load->view('super_admin/course_overview_pending_approval', $data);
    }

}