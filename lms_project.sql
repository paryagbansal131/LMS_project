-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 08, 2025 at 11:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(50) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `unique_code` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `code_generated_on` datetime DEFAULT NULL,
  `enrollment_date` datetime DEFAULT NULL,
  `valid_for` varchar(100) DEFAULT NULL,
  `allowed` varchar(20) DEFAULT NULL,
  `last_logged_in` datetime DEFAULT NULL,
  `f_name` varchar(150) NOT NULL,
  `l_name` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `status` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `admin_id`, `username`, `unique_code`, `email`, `code_generated_on`, `enrollment_date`, `valid_for`, `allowed`, `last_logged_in`, `f_name`, `l_name`, `password`, `phone`, `status`) VALUES
(6, 'ADM-2025-758', 'admin3333', NULL, 'admin3@gmail.com', NULL, NULL, NULL, NULL, NULL, 'admin', '3', '$2y$10$wbPt3K8PW8pUqXunAuzUEeG7Gqt1y1cdEvoj7YVcJGS2R2mDY5NDi', '9632145870', NULL),
(7, '364 ', 'pb131', '1234-pary-4321', 'paryag.bansal131@gmail.com', '2025-06-07 19:46:52', '2025-06-04 19:46:52', '3_day', '1', '2025-06-06 19:46:52', 'Paryag', 'Bansal', 'Hello@131', '8054030031', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `keywords` varchar(255) DEFAULT NULL,
  `rating` varchar(50) DEFAULT NULL,
  `total_lessons` varchar(150) DEFAULT NULL,
  `last_updated` date DEFAULT NULL,
  `by_instructor` varchar(150) DEFAULT NULL,
  `in_category` varchar(255) DEFAULT NULL,
  `requirements` longtext DEFAULT NULL,
  `learnings` longtext DEFAULT NULL,
  `about_course` longtext DEFAULT NULL,
  `Content` longtext DEFAULT NULL,
  `selling_price` varchar(255) DEFAULT NULL,
  `actual_price` varchar(255) DEFAULT NULL,
  `course_trailer` longtext DEFAULT NULL,
  `key_highlights` longtext DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `deleted_at` varchar(20) DEFAULT NULL,
  `thumbnail_img` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `ending_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `keywords`, `rating`, `total_lessons`, `last_updated`, `by_instructor`, `in_category`, `requirements`, `learnings`, `about_course`, `Content`, `selling_price`, `actual_price`, `course_trailer`, `key_highlights`, `status`, `deleted_at`, `thumbnail_img`, `created_at`, `ending_date`) VALUES
(1, 'php Codeigniter 3 ', ' JQuery | HTML | AJAX | JavaScript | CSS ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Hello there,</p><p>The toolbar can be customized and it also supports callbacks</p><ul><li>&nbsp;like oninit, onfocus.</li><li>about ths course</li></ul>', NULL, 'RS 2500', 'RS 7451', '<?php\n\ndefined(\'BASEPATH\') or exit(\'No direct script access allowed\');\n\nclass CourseController extends CI_Controller\n{\n\n    public function __construct()\n    {\n        parent::__construct();\n        $this->load->model(\'CourseModel\');\n    }\n\n    // Helper function to generate filename from title\n    private function generate_filename_from_title($title, $extension)\n    {\n        // Remove special characters and convert to lowercase\n        $clean_title = strtolower(preg_replace(\'/[^a-zA-Z0-9\\s]/\', \'\', $title));\n\n        // Replace spaces with underscores\n        $clean_title = str_replace(\' \', \'_\', $clean_title);\n\n        // Limit to first 30 characters to keep filename reasonable\n        $short_title = substr($clean_title, 0, 30);\n\n        // Remove trailing underscore if exists\n        $short_title = rtrim($short_title, \'_\');\n\n        // Return filename without timestamp\n        return $short_title . \'.\' . $extension;\n    }\n\n    // CREATE\n    public function index()\n    {\n        if (isset($_POST[\'add_course\'])) {\n            $thumbnail = \'\';\n            if (!empty($_FILES[\'thumbnail_img\'][\'name\'])) {\n                $title = $this->input->post(\'title\');\n                $file_extension = pathinfo($_FILES[\'thumbnail_img\'][\'name\'], PATHINFO_EXTENSION);\n\n                $config[\'upload_path\'] = \'./uploads/thumbnails/\';\n                $config[\'allowed_types\'] = \'jpg|jpeg|png|webp\';\n                $config[\'file_name\'] = $this->generate_filename_from_title($title, $file_extension);\n                $this->upload->initialize($config);\n\n                if ($this->upload->do_upload(\'thumbnail_img\')) {\n                    $uploadData = $this->upload->data();\n                    $thumbnail = $uploadData[\'file_name\'];\n                } else {\n                    $this->session->set_flashdata(\'error\', $this->upload->display_errors());\n                    redirect(\'create_courses_admin\');\n                }\n            }\n\n            // Handle key features checkboxes\n            $key_features = $this->input->post(\'key_features\');\n            $key_features_json = \'\';\n            if ($key_features && is_array($key_features)) {\n                $key_features_json = json_encode($key_features);\n            }\n\n            // Data array matching your actual form field names to database columns\n            $data = array(\n                // Form: name=\"title\" -> DB: title\n                \'title\' => $this->input->post(\'title\'),\n                \n                // Form: name=\"keywords\" -> DB: keywords  \n                \'keywords\' => $this->input->post(\'keywords\'),\n                \n                // Form: name=\"course_rating\" -> DB: rating\n                \'rating\' => $this->input->post(\'course_rating\'),\n                \n                // Form: name=\"total_lessons\" -> DB: total_lessons\n                \'total_lessons\' => $this->input->post(\'total_lessons\'),\n                \n                // Keep existing fields that don\'t have form equivalents as empty/default\n                \'last_updated\' => date(\'Y-m-d H:i:s\'), // Auto-set to current date\n                \n                // Form: name=\"instructors\" -> DB: by_instructor\n                \'by_instructor\' => $this->input->post(\'instructors\'),\n                \n                // Form: name=\"category\" -> DB: in_category\n                \'in_category\' => $this->input->post(\'category\'),\n                \n                // No form field for requirements - keep empty or remove\n                \'requirements\' => \'\',\n                \n                // Form: name=\"what_youll_learn\" -> DB: learnings\n                \'learnings\' => $this->input->post(\'what_youll_learn\'),\n                \n                // Form: name=\"about_course\" -> DB: about_course\n                \'about_course\' => $this->input->post(\'about_course\'),\n                \n                // No form field for Content - keep empty or remove\n                \'Content\' => \'\',\n                \n                // Form: name=\"selling_price\" -> DB: selling_price\n                \'selling_price\' => $this->input->post(\'selling_price\'),\n                \n                // Form: name=\"cost\" -> DB: actual_price\n                \'actual_price\' => $this->input->post(\'cost\'),\n                \n                // Form: name=\"reference_video_link\" -> DB: course_trailer\n                \'course_trailer\' => $this->input->post(\'reference_video_link\'),\n                \n                // No form field for key_highlights - keep empty or remove\n                \'key_highlights\' => \'\',\n                \n                // Form: name=\"status\" -> DB: status (or default to active)\n                \'status\' => $this->input->post(\'status\') ? $this->input->post(\'status\') : \'active\',\n                \n                // Column 18: deleted_at (will be null for new records)\n                \'deleted_at\' => null,\n                \n                // Form: name=\"thumbnail_img\" (file) -> DB: thumbnail_img\n                \'thumbnail_img\' => $thumbnail,\n                \n                // Auto-set created_at\n                \'created_at\' => date(\'Y-m-d H:i:s\'),\n                \n                // Form: name=\"key_features[]\" -> Store as JSON\n                \'key_features\' => $key_features_json,\n                \n                // Additional field from form\n                \'ending_date\' => $this->input->post(\'ending_date\')\n            );\n\n            $result = $this->CourseModel->insert_course($data);\n            \n            if ($result) {\n                $this->session->set_flashdata(\'success\', \'Course added successfully.\');\n                // For debugging - show selected features\n                if ($key_features) {\n                    $features_text = implode(\', \', $key_features);\n                    $this->session->set_flashdata(\'info\', \'Selected features: \' . $features_text);\n                }\n            } else {\n                $this->session->set_flashdata(\'error\', \'Failed to add course.\');\n            }\n            \n            redirect(\'create_courses_admin\');\n        } \n          \n        $this->load->view(\'create_courses_admin\');\n    }\n\n    // READ - Only show active courses\n    public function list()\n    {\n        $data[\'courses\'] = $this->CourseModel->get_active_courses();\n        $this->load->view(\'courses_admin\', $data);\n    }\n\n    // READ - Show all courses including inactive (for admin panel)\n    public function list_all()\n    {\n        $data[\'courses\'] = $this->CourseModel->get_all_courses();\n        $this->load->view(\'courses_admin\', $data);\n    }\n\n    // UPDATE\n    public function edit($id)\n    {\n        $data[\'course\'] = $this->CourseModel->get_course_by_id($id);\n\n        if ($this->input->post(\'update_course\')) {\n            $thumbnail = $data[\'course\']->thumbnail_img;\n            if (!empty($_FILES[\'thumbnail_img\'][\'name\'])) {\n                $title = $this->input->post(\'title\');\n                $file_extension = pathinfo($_FILES[\'thumbnail_img\'][\'name\'], PATHINFO_EXTENSION);\n\n                $config[\'upload_path\'] = \'./uploads/thumbnails/\';\n                $config[\'allowed_types\'] = \'jpg|jpeg|png|webp\';\n                $config[\'file_name\'] = $this->generate_filename_from_title($title, $file_extension);\n                $this->upload->initialize($config);\n\n                if ($this->upload->do_upload(\'thumbnail_img\')) {\n                    $uploadData = $this->upload->data();\n                    $thumbnail = $uploadData[\'file_name\'];\n\n                    // Delete the old thumbnail file if it exists and is different\n                    if (\n                        !empty($data[\'course\']->thumbnail_img) &&\n                        $data[\'course\']->thumbnail_img !== $thumbnail &&\n                        file_exists(\'./uploads/thumbnails/\' . $data[\'course\']->thumbnail_img)\n                    ) {\n                        unlink(\'./uploads/thumbnails/\' . $data[\'course\']->thumbnail_img);\n                    }\n                }\n            }\n\n            // Handle key features for update\n            $key_features = $this->input->post(\'key_features\');\n            $key_features_json = \'\';\n            if ($key_features && is_array($key_features)) {\n                $key_features_json = json_encode($key_features);\n            }\n\n            $update_data = array(\n                // Form: name=\"title\" -> DB: title\n                \'title\' => $this->input->post(\'title\'),\n                \n                // Form: name=\"keywords\" -> DB: keywords\n                \'keywords\' => $this->input->post(\'keywords\'),\n                \n                // Form: name=\"course_rating\" -> DB: rating\n                \'rating\' => $this->input->post(\'course_rating\'),\n                \n                // Form: name=\"total_lessons\" -> DB: total_lessons\n                \'total_lessons\' => $this->input->post(\'total_lessons\'),\n                \n                // Auto-update last_updated\n                \'last_updated\' => date(\'Y-m-d H:i:s\'),\n                \n                // Form: name=\"instructors\" -> DB: by_instructor\n                \'by_instructor\' => $this->input->post(\'instructors\'),\n                \n                // Form: name=\"category\" -> DB: in_category\n                \'in_category\' => $this->input->post(\'category\'),\n                \n                // Keep existing or empty\n                \'requirements\' => \'\',\n                \n                // Form: name=\"what_youll_learn\" -> DB: learnings\n                \'learnings\' => $this->input->post(\'what_youll_learn\'),\n                \n                // Form: name=\"about_course\" -> DB: about_course\n                \'about_course\' => $this->input->post(\'about_course\'),\n                \n                // Keep existing or empty\n                \'Content\' => \'\',\n                \n                // Form: name=\"selling_price\" -> DB: selling_price\n                \'selling_price\' => $this->input->post(\'selling_price\'),\n                \n                // Form: name=\"cost\" -> DB: actual_price\n                \'actual_price\' => $this->input->post(\'cost\'),\n                \n                // Form: name=\"reference_video_link\" -> DB: course_trailer\n                \'course_trailer\' => $this->input->post(\'reference_video_link\'),\n                \n                // Keep existing or empty\n                \'key_highlights\' => \'\',\n                \n                // Form: name=\"thumbnail_img\" (file) -> DB: thumbnail_img\n                \'thumbnail_img\' => $thumbnail,\n                \n                // Form: name=\"key_features[]\" -> Store as JSON\n                \'key_features\' => $key_features_json,\n                \n                // Form: name=\"status\" -> DB: status\n                \'status\' => $this->input->post(\'status\') ? $this->input->post(\'status\') : \'active\',\n                \n                // Additional field from form\n                \'ending_date\' => $this->input->post(\'ending_date\')\n            );\n\n            $this->CourseModel->update_course($id, $update_data);\n            $this->session->set_flashdata(\'success\', \'Course updated successfully.\');\n            redirect(\'courses_admin\');\n        }\n\n        $this->load->view(\'edit_courses_admin\', $data);\n    }\n\n    // SOFT DELETE - Change status to inactive\n    public function delete($id)\n    {\n        $update_data = array(\n            \'status\' => \'inactive\',\n            \'deleted_at\' => date(\'Y-m-d H:i:s\')\n        );\n\n        $this->CourseModel->update_course($id, $update_data);\n        $this->session->set_flashdata(\'success\', \'Course deleted successfully.\');\n        redirect(\'courses_admin\');\n    }\n\n    // RESTORE - Change status back to active\n    public function restore($id)\n    {\n        $update_data = array(\n            \'status\' => \'active\',\n            \'deleted_at\' => null\n        );\n\n        $this->CourseModel->update_course($id, $update_data);\n        $this->session->set_flashdata(\'success\', \'Course restored successfully.\');\n        redirect(\'courses_admin\');\n    }\n\n    // HARD DELETE - Permanently delete course and its files\n    public function permanent_delete($id)\n    {\n        // Get course data to delete associated thumbnail file\n        $course = $this->CourseModel->get_course_by_id($id);\n\n        // Delete thumbnail file if exists\n        if (!empty($course->thumbnail_img) && file_exists(\'./uploads/thumbnails/\' . $course->thumbnail_img)) {\n            unlink(\'./uploads/thumbnails/\' . $course->thumbnail_img);\n        }\n\n        $this->CourseModel->delete_course($id);\n        $this->session->set_flashdata(\'success\', \'Course permanently deleted.\');\n        redirect(\'list_all\');\n    }\n\n    // Debug method to check posted data\n    public function debug_post()\n    {\n        if ($_POST) {\n            echo \"<h3>All POST Data:</h3>\";\n            echo \"<pre>\";\n            print_r($_POST);\n            echo \"</pre>\";\n\n            echo \"<h3>Key Features:</h3>\";\n            $key_features = $this->input->post(\'key_features\');\n            if ($key_features) {\n                echo \"<pre>\";\n                print_r($o \"JSON: \" . json_encode($key_features);\n            } else ', NULL, 'inactive', '2025-06-07 22:59:09', 'php_codeigniter_34.png', '2025-06-07 22:02:16', NULL),
(2, 'phijisne  w cw', ' JQuery | JavaScript | CSS ', '', NULL, '2025-06-07', 'Mark Williams', 'IT & Software', '', '<ul><li>Structure, Figma (Software), Prototype</li><li>Four Dashboards: Ecommerce, Analytics, Course etc.</li><li>Create calendar, chat and email app pages.</li><li>Add authentication pages</li><li>jh cuw wha is thi ds</li></ul>', '<p>Hello there,</p><p>The toolbar can be customized and it also supports callbacks like oninit, onfocus.</p><p>about this hwiw</p>', '', 'RS 2500', 'RS 5339', 'inwewnfile:///C:/xampp/htdocs/erricion/university/staff.html', '[\"54.5 hours on-demand video\",\"3 articles\",\"249 downloadable resources\",\"Access on mobile and TV\",\"Student community access\",\"Free preview available\",\"30-day money-back guarantee\",\"Multilingual subtitles\"]', 'active', NULL, 'phijisne__w_cw2.png', '2025-06-07 22:38:03', '2027-06-16 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `login_log`
--

CREATE TABLE `login_log` (
  `id` int(11) NOT NULL,
  `user_id` varchar(150) DEFAULT NULL,
  `user_type` varchar(100) DEFAULT NULL,
  `login_time` datetime DEFAULT NULL,
  `logout_time` datetime DEFAULT NULL,
  `ip_address` varchar(150) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `activity_duration` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_log`
--

INSERT INTO `login_log` (`id`, `user_id`, `user_type`, `login_time`, `logout_time`, `ip_address`, `location`, `activity_duration`) VALUES
(1, '1', 'admin', '2025-06-07 12:48:46', NULL, '::1', 'Unknown', NULL),
(2, '1', 'admin', '2025-06-07 12:50:50', NULL, '::1', 'Unknown', NULL),
(3, '1', 'admin', '2025-06-07 12:52:05', NULL, '::1', 'Unknown', NULL),
(4, '1', 'admin', '2025-06-07 14:23:04', NULL, '::1', 'Unknown', NULL),
(5, '1', 'admin', '2025-06-07 14:27:58', '2025-06-07 16:10:01', '::1', 'Unknown', '197.93 minutes');

-- --------------------------------------------------------

--
-- Table structure for table `super_admin`
--

CREATE TABLE `super_admin` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(100) DEFAULT NULL,
  `f_name` varchar(255) DEFAULT NULL,
  `l_name` varchar(50) DEFAULT NULL,
  `unique_code` varchar(255) DEFAULT NULL,
  `enrollment_date` datetime DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `generated_on` datetime DEFAULT NULL,
  `duration_for_validation` datetime DEFAULT NULL,
  `activity_duration` varchar(150) DEFAULT NULL,
  `status` enum('active','expired','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `super_admin`
--

INSERT INTO `super_admin` (`id`, `admin_id`, `f_name`, `l_name`, `unique_code`, `enrollment_date`, `email`, `generated_on`, `duration_for_validation`, `activity_duration`, `status`) VALUES
(1, '394', 'Paryag', 'Bansal', '1234-pary-4321', '2025-06-06 15:29:05', 'paryag.bansal131@gmail.com', '2025-06-07 15:29:05', '2025-06-10 15:29:05', NULL, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `f_name` varchar(150) DEFAULT NULL,
  `l_name` varchar(150) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `current_addr` longtext DEFAULT NULL,
  `permanent_addr` longtext DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `linked_in_link` varchar(255) DEFAULT NULL,
  `qualification` longtext DEFAULT NULL,
  `uploaded_resume` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `rating` varchar(50) DEFAULT NULL,
  `emergency_contact` varchar(15) DEFAULT NULL,
  `reference_code` varchar(150) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `x_link` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `achievements` longtext DEFAULT NULL,
  `specialties` longtext DEFAULT NULL,
  `status` enum('active','inactive','suspended','block') NOT NULL,
  `marital_status` enum('married','unmarried','widow','divorced') NOT NULL,
  `last_activity` datetime DEFAULT NULL,
  `teacher_id` varchar(50) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `subject_specialization` longtext DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `date_of_joining` date DEFAULT NULL,
  `designation` varchar(100) DEFAULT 'teacher',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `f_name`, `l_name`, `email`, `phone`, `current_addr`, `permanent_addr`, `profile_pic`, `linked_in_link`, `qualification`, `uploaded_resume`, `experience`, `rating`, `emergency_contact`, `reference_code`, `website`, `x_link`, `description`, `achievements`, `specialties`, `status`, `marital_status`, `last_activity`, `teacher_id`, `username`, `password`, `subject_specialization`, `state`, `dob`, `date_of_joining`, `designation`, `created_at`, `updated_at`) VALUES
(1, 'arun', 'jetli', 'dagek54337@evvgo.com', '8054030031', 'Purani Nabhi', 'Nabha', NULL, '', '', 'uploads/resumes/resume_jetli91_1749332683.pdf', '', '3', '7408521369', '10 years', 'https://paryagbansal131.xyz', '', 'this me ', 'trophies', 'php ', 'active', 'married', NULL, 'jetli91', 'arun.jetli', '$2y$10$bvpRPOlhPkc2omdNZGdD7eJfr1vBUDp7lV9oMFcN5jxxEBgGFwQAy', 'Coloud computing', 'Punjab', '2025-02-10', '2025-06-23', 'Administrator', '2025-06-07 18:14:43', '2025-06-08 06:42:16'),
(2, 'Paryag', 'Bansal', 'paryag.bansal131@gmail.com', '8054030031', 'nabha', 'nabha', 'uploads/profile/teacher_394_1749363010.png', '', '', NULL, '', '3', '7418529631', '12 years', 'https://paryagbansal131.xyz', '', 'i am here and i want you to be there', 'name kamya hh', 'maths', 'active', 'unmarried', NULL, '394', 'paryag.bansal', '$2y$10$cxEkzOqA1AfzZKRRwuMi1uPGMp5HJ2B261vnzvo1A8wBf6VMmIagm', 'pp', 'punjab', '2025-06-26', '2025-06-09', 'senior teacher', '2025-06-08 02:40:10', '2025-06-08 18:02:22');

-- --------------------------------------------------------

--
-- Table structure for table `teachers_qualifications`
--

CREATE TABLE `teachers_qualifications` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `school` varchar(255) DEFAULT NULL,
  `degree` varchar(255) DEFAULT NULL,
  `field_of_study` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teachers_skills`
--

CREATE TABLE `teachers_skills` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `skill` varchar(255) DEFAULT NULL,
  `done_at` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_experiance`
--

CREATE TABLE `teacher_experiance` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `career_break` varchar(255) DEFAULT NULL,
  `break_location` text DEFAULT NULL,
  `break_start_date` date DEFAULT NULL,
  `break_end_date` date DEFAULT NULL,
  `break_description` longtext DEFAULT NULL,
  `job_title` text DEFAULT NULL,
  `emloyment_type` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `job_start_date` date DEFAULT NULL,
  `job_end_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `location_type` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `profile_header` text DEFAULT NULL,
  `how_find` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_experiance`
--

INSERT INTO `teacher_experiance` (`id`, `teacher_id`, `position`, `career_break`, `break_location`, `break_start_date`, `break_end_date`, `break_description`, `job_title`, `emloyment_type`, `company`, `job_start_date`, `job_end_date`, `location`, `location_type`, `description`, `profile_header`, `how_find`) VALUES
(0, 394, 'Engineer', NULL, NULL, NULL, NULL, NULL, 'job1', 'Full time', 'companyy', '2001-12-03', '2001-12-28', 'punjab', 'Remote', 'this is a job that i have done and going to do', 'header', 'Referal'),
(1, 394, 'Engineer', NULL, NULL, NULL, NULL, NULL, 'job1', 'Full time', 'companyy', '2001-12-03', '2001-12-28', 'punjab', 'Remote', 'this is a job that i have done and going to do', 'header', 'Referal');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_log`
--
ALTER TABLE `login_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `super_admin`
--
ALTER TABLE `super_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_teacher_id` (`teacher_id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_last_activity` (`last_activity`);

--
-- Indexes for table `teachers_qualifications`
--
ALTER TABLE `teachers_qualifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers_skills`
--
ALTER TABLE `teachers_skills`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login_log`
--
ALTER TABLE `login_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `super_admin`
--
ALTER TABLE `super_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teachers_qualifications`
--
ALTER TABLE `teachers_qualifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teachers_skills`
--
ALTER TABLE `teachers_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
