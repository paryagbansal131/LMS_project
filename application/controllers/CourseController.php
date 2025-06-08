<?php

defined('BASEPATH') or exit('No direct script access allowed');

class CourseController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('CourseModel');
    }
    /*
       // CREATE
       public function create()
       {
           if ($this->input->post('add_course')) {
               $thumbnail = '';
               if (!empty($_FILES['thumbnail_img']['name'])) {
                   $config['upload_path']   = './uploads/thumbnails/';
                   $config['allowed_types'] = 'jpg|jpeg|png|webp';
                   $config['file_name']     = time() . '_' . $_FILES['thumbnail_img']['name'];
                   $this->upload->initialize($config);

                   if ($this->upload->do_upload('thumbnail_img')) {
                       $uploadData = $this->upload->data();
                       $thumbnail = $uploadData['file_name'];
                   } else {
                       $this->session->set_flashdata('error', $this->upload->display_errors());
                       redirect('courses_admin');
                   }
               }

               $data = array(
                   'title' => $this->input->post('title'),
                   'keywords' => $this->input->post('keywords'),
                   'rating' => $this->input->post('rating'),
                   'total_lessons' => $this->input->post('total_lessons'),
                   'last_updated' => $this->input->post('last_updated'),
                   'by_instructor' => $this->input->post('by_instructor'),
                   'in_category' => $this->input->post('in_category'),
                   'requirements' => $this->input->post('requirements'),
                   'learnings' => $this->input->post('learnings'),
                   'about_course' => $this->input->post('about_course'),
                   'Content' => $this->input->post('Content'),
                   'selling_price' => $this->input->post('selling_price'),
                   'actual_price' => $this->input->post('actual_price'),
                   'course_trailer' => $this->input->post('course_trailer'),
                   'key_highlights' => $this->input->post('key_highlights'),
                   'thumbnail_img' => $thumbnail
               );

               $this->CourseModel->insert_course($data);
               $this->session->set_flashdata('success', 'Course added successfully.');
               redirect('courses_admin');
           } else {
               $this->load->view('create_courses_admin');
           }
       }

       // READ
       public function list()
       {
           $data['courses'] = $this->CourseModel->get_all_courses();
           $this->load->view('courses_admin', $data);
       }

       // UPDATE
       public function edit($id)
       {
           $data['course'] = $this->CourseModel->get_course_by_id($id);

           if ($this->input->post('update_course')) {
               $thumbnail = $data['course']->thumbnail_img;
               if (!empty($_FILES['thumbnail_img']['name'])) {
                   $config['upload_path'] = './uploads/thumbnails/';
                   $config['allowed_types'] = 'jpg|jpeg|png|webp';
                   $config['file_name'] = time() . '_' . $_FILES['thumbnail_img']['name'];
                   $this->upload->initialize($config);
                   if ($this->upload->do_upload('thumbnail_img')) {
                       $uploadData = $this->upload->data();
                       $thumbnail = $uploadData['file_name'];
                   }
               }

               $data = array(
                   'title' => $this->input->post('title'),
                   'keywords' => $this->input->post('keywords'),
                   'rating' => $this->input->post('rating'),
                   'total_lessons' => $this->input->post('total_lessons'),
                   'last_updated' => $this->input->post('last_updated'),
                   'by_instructor' => $this->input->post('by_instructor'),
                   'in_category' => $this->input->post('in_category'),
                   'requirements' => $this->input->post('requirements'),
                   'learnings' => $this->input->post('learnings'),
                   'about_course' => $this->input->post('about_course'),
                   'Content' => $this->input->post('Content'),
                   'selling_price' => $this->input->post('selling_price'),
                   'actual_price' => $this->input->post('actual_price'),
                   'course_trailer' => $this->input->post('course_trailer'),
                   'key_highlights' => $this->input->post('key_highlights'),
                   'thumbnail_img' => $thumbnail
               );

               $this->CourseModel->update_course($id, $data);
               $this->session->set_flashdata('success', 'Course updated successfully.');
               redirect('courses_admin');
           }

           $this->load->view('courses_admin', $data);
       }

       // DELETE
       public function delete($id)
       {
           $this->CourseModel->delete_course($id);
           $this->session->set_flashdata('success', 'Course deleted successfully.');
           redirect('courses_admin');
       }
   } */


    // Helper function to generate filename from title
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
                    redirect('create_courses_admin');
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
                'requirements' => '',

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
                'status' => $this->input->post('status') ? $this->input->post('status') : 'active',

                // Column 18: deleted_at (will be null for new records)
                'deleted_at' => null,

                // Form: name="thumbnail_img" (file) -> DB: thumbnail_img
                'thumbnail_img' => $thumbnail,

                // Auto-set created_at
                'created_at' => date('Y-m-d H:i:s'),

                // Additional field from form
                'ending_date' => $this->input->post('ending_date')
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

            redirect('create_courses_admin');
        }

        $this->load->view('admin/create_courses');
    }

    // READ - Only show active courses
    public function list()
    {
        $data['courses'] = $this->CourseModel->get_active_courses();
        $this->load->view('admin/courses', $data);
    }

    // READ - Show all courses including inactive (for admin panel)
    public function list_all()
    {
        $data['courses'] = $this->CourseModel->get_all_courses();
        $this->load->view('admin/courses', $data);
    }

    // UPDATE
    // public function edit($id)
    // {
    //     $data['course'] = $this->CourseModel->get_course_by_id($id);

    //     if ($this->input->post('update_course')) {
    //         $thumbnail = $data['course']->thumbnail_img;
    //         if (!empty($_FILES['thumbnail_img']['name'])) {
    //             $title = $this->input->post('title');
    //             $file_extension = pathinfo($_FILES['thumbnail_img']['name'], PATHINFO_EXTENSION);

    //             $config['upload_path'] = './uploads/thumbnails/';
    //             $config['allowed_types'] = 'jpg|jpeg|png|webp';
    //             $config['file_name'] = $this->generate_filename_from_title($title, $file_extension);
    //             $this->upload->initialize($config);

    //             if ($this->upload->do_upload('thumbnail_img')) {
    //                 $uploadData = $this->upload->data();
    //                 $thumbnail = $uploadData['file_name'];

    //                 // Delete the old thumbnail file if it exists and is different
    //                 if (
    //                     !empty($data['course']->thumbnail_img) &&
    //                     $data['course']->thumbnail_img !== $thumbnail &&
    //                     file_exists('./uploads/thumbnails/' . $data['course']->thumbnail_img)
    //                 ) {
    //                     unlink('./uploads/thumbnails/' . $data['course']->thumbnail_img);
    //                 }
    //             }
    //         }

    //         // Handle key features for update
    //         $key_features = $this->input->post('key_features');
    //         $key_features_json = '';
    //         if ($key_features && is_array($key_features)) {
    //             $key_features_json = json_encode($key_features);
    //         }

    //         $update_data = array(
    //             // Form: name="title" -> DB: title
    //             'title' => $this->input->post('title'),

    //             // Form: name="keywords" -> DB: keywords
    //             'keywords' => $this->input->post('keywords'),

    //             // Form: name="course_rating" -> DB: rating
    //             'rating' => $this->input->post('course_rating'),

    //             // Form: name="total_lessons" -> DB: total_lessons
    //             'total_lessons' => $this->input->post('total_lessons'),

    //             // Auto-update last_updated
    //             'last_updated' => date('Y-m-d H:i:s'),

    //             // Form: name="instructors" -> DB: by_instructor
    //             'by_instructor' => $this->input->post('instructors'),

    //             // Form: name="category" -> DB: in_category
    //             'in_category' => $this->input->post('category'),

    //             // Keep existing or empty
    //             'requirements' => '',

    //             // Form: name="what_youll_learn" -> DB: learnings
    //             'learnings' => $this->input->post('what_youll_learn'),

    //             // Form: name="about_course" -> DB: about_course
    //             'about_course' => $this->input->post('about_course'),

    //             // Keep existing or empty
    //             'Content' => '',

    //             // Form: name="selling_price" -> DB: selling_price
    //             'selling_price' => $this->input->post('selling_price'),

    //             // Form: name="cost" -> DB: actual_price
    //             'actual_price' => $this->input->post('cost'),

    //             // Form: name="reference_video_link" -> DB: course_trailer
    //             'course_trailer' => $this->input->post('reference_video_link'),

    //             // Keep existing or empty
    //             'key_highlights' => '',

    //             // Form: name="thumbnail_img" (file) -> DB: thumbnail_img
    //             'thumbnail_img' => $thumbnail,

    //             // Form: name="key_features[]" -> Store as JSON
    //             'key_features' => $key_features_json,

    //             // Form: name="status" -> DB: status
    //             'status' => $this->input->post('status') ? $this->input->post('status') : 'active',

    //             // Additional field from form
    //             'ending_date' => $this->input->post('ending_date')
    //         );

    //         $this->CourseModel->update_course($id, $update_data);
    //         $this->session->set_flashdata('success', 'Course updated successfully.');
    //         redirect('courses_admin');
    //     }

    //     $this->load->view('edit_courses_admin', $data);
    // }
// UPDATE
    public function edit($id)
    {
        // Load required libraries
        $this->load->library('upload');
        $this->load->library('form_validation');

        // Get course data
        $data['course'] = $this->CourseModel->get_course_by_id($id);

        // Check if course exists
        if (!$data['course']) {
            $this->session->set_flashdata('error', 'Course not found.');
            redirect('courses_admin');
            return;
        }

        // Handle form submission
        if ($this->input->post('update_course')) {

            // Set form validation rules
            $this->form_validation->set_rules('title', 'Course Title', 'required|trim');
            $this->form_validation->set_rules('total_lessons', 'Total Lessons', 'required|numeric');
            $this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric');

            if ($this->form_validation->run() == FALSE) {
                // Validation failed - reload form with errors
                $this->load->view('edit_courses_admin', $data);
                return;
            }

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
                    $this->load->view('edit_courses_admin', $data);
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
                'requirements' => '', // Not in form - keep empty or existing
                'Content' => '', // Not in form - keep empty or existing

                // Pricing
                'selling_price' => $this->input->post('selling_price'),
                'actual_price' => $this->input->post('cost') ? $this->input->post('cost') : 0,

                // Media and features
                'course_trailer' => $this->input->post('reference_video_link') ? $this->input->post('reference_video_link') : '',
                'thumbnail_img' => $thumbnail,
                'key_features' => $key_features_json,

                // Status and dates
                'status' => $this->input->post('status') ? $this->input->post('status') : 'active',
                'ending_date' => $this->input->post('ending_date') ? $this->input->post('ending_date') : null,
                'last_updated' => date('Y-m-d H:i:s'),

                // 'created_at' - Don't update this
                // 'deleted_at' - Don't update this unless restoring/deleting
            );

            // Update the course
            $result = $this->CourseModel->update_course($id, $update_data);

            if ($result) {
                $this->session->set_flashdata('success', 'Course updated successfully.');

                // Debug info for key features (optional - remove in production)
                if ($key_features && is_array($key_features)) {
                    $features_text = implode(', ', $key_features);
                    $this->session->set_flashdata('info', 'Updated features: ' . $features_text);
                }

                redirect('courses_admin');
            } else {
                $this->session->set_flashdata('error', 'Failed to update course.');
                $this->load->view('edit_courses_admin', $data);
            }
        } else {
            // Just loading the edit form - no POST data
            $this->load->view('admin/course_edit', $data);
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
        redirect('courses_admin');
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
        redirect('courses_admin');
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
        redirect('list_all');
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
}