-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2025 at 07:18 AM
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
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `sub_category` varchar(50) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `icon` text DEFAULT NULL,
  `parent_id` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `sub_category`, `link`, `icon`, `parent_id`, `updated_at`) VALUES
(1, 'cat1', NULL, NULL, NULL, NULL, '2025-06-18 21:03:23'),
(2, 'cat2 ', NULL, NULL, NULL, NULL, '2025-06-18 21:03:23'),
(3, 'cat31', '1', NULL, NULL, '1', '2025-06-18 17:34:47'),
(7, 'cat test', '0', NULL, NULL, NULL, '2025-06-19 08:09:07'),
(9, 'cat32', '0', NULL, NULL, NULL, '2025-06-19 08:10:43'),
(13, 'catt', '0', NULL, NULL, NULL, '2025-06-19 08:12:09');

-- --------------------------------------------------------

--
-- Table structure for table `chapters`
--

CREATE TABLE `chapters` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `topic_id` int(11) DEFAULT NULL,
  `parent_chapter_id` int(11) DEFAULT NULL,
  `name_chapter` varchar(255) DEFAULT NULL,
  `material` longtext DEFAULT NULL,
  `chapter_order` varchar(100) DEFAULT NULL,
  `sub_chapter_order` int(11) DEFAULT NULL,
  `sub_chapter` enum('0','1') DEFAULT NULL,
  `sub_chapter_id` varchar(50) DEFAULT NULL,
  `chapter_formatting` varchar(255) DEFAULT NULL,
  `custom_type` varchar(255) DEFAULT NULL,
  `availability` varchar(255) DEFAULT NULL,
  `id_number` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chapters`
--

INSERT INTO `chapters` (`id`, `course_id`, `topic_id`, `parent_chapter_id`, `name_chapter`, `material`, `chapter_order`, `sub_chapter_order`, `sub_chapter`, `sub_chapter_id`, `chapter_formatting`, `custom_type`, `availability`, `id_number`) VALUES
(1, 2, 8, NULL, 'book testing shamboo', '<h4>HP Error was encountered</h4><p>Severity: Warning</p><p>Message: Undefined property: stdClass::$topic_id</p><p>Filename: controllers/CourseController.php</p><p>Line Number: 519</p><p>Backtrace:</p><p>File: C:\\xampp\\htdocs\\lms_project\\LMS_project\\application\\controllers\\CourseController.php</p><p>Line: 519</p><p>Function: _error_handler</p>', '1', NULL, NULL, NULL, '', NULL, 'one', '74125'),
(2, 2, 8, NULL, 'Atomic Structure', '<p>This chapter explores the basic components of an atom.</p>', '2', NULL, '', NULL, 'one', '1', 'Show', 'CHEM-ATOM'),
(3, 2, 5, 2, 'Protons and Neutrons', '<p>Content about the nucleus, protons, and neutrons.</p>', '2', 1, '0', '1', 'one', '0', 'Show', 'CHEM-ATOM-PN'),
(4, 2, 8, 2, 'Electron Shells', '<p>Content about how electrons orbit the nucleus.</p>', '2', 2, '0', '2', 'one', '0', 'Show', 'CHEM-ATOM-ES'),
(5, 2, 6, NULL, 'Chemical Bonds', '<p>Learn how atoms connect to form molecules.</p>', '3', NULL, '', NULL, 'one', '1', 'Hide', 'CHEM-BONDS'),
(6, 2, 2, 5, 'Ionic Bonds', '<p>Content about the transfer of electrons between atoms.</p>', '3', 1, '0', '1', 'one', '0', 'Show', 'CHEM-BONDS-ION'),
(7, 2, 2, NULL, 'The Periodic Table', '<p>An overview of the elements.</p>', '4', NULL, '', NULL, 'one', '1', 'Show', 'CHEM-PERIODIC'),
(8, 2, 4, NULL, 'Introduction to Chemistry', '<p>Welcome to the fundamentals of chemistry.</p>', '1', NULL, '', NULL, 'one', '1', 'Show', 'CHEM-INTRO'),
(9, 2, 4, 8, 'neural engine and subchapter', '<p>demo</p><h4>HP Error was encountere<strong><u>d</u></strong></h4><p><strong><u>Severity: Warning</u></strong></p><p><strong><u>Message: Undefined property: stdClass::$topic_id</u></strong></p><p><strong><u>Filename: controllers/CourseController.php</u></strong></p><p><strong><u>Line Number: 519</u></strong></p><p><strong><u>Backtrace:</u></strong></p><p><strong><u>File: C:\\xampp\\htdocs\\lms_project\\LMS_project\\application\\controllers\\CourseController.php</u></strong></p><p><strong><u>Line: 519</u></strong></p><p><strong><u>Function: _error_handler</u></strong></p>', '1', 1, NULL, NULL, '', 'on', 'one', '74127'),
(11, 3, 10, NULL, 'book for second course', '<p>material is here</p>', '1', NULL, NULL, NULL, '', NULL, 'one', '74125'),
(12, 3, 10, NULL, 'book testing ', '<p>thdndjskcinei fhifjeo ifjerfije</p>', '2', NULL, NULL, NULL, '', 'on', 'one', '74127'),
(13, 4, 24, NULL, 'boko 1', '<p>material for this</p>', '1', NULL, NULL, NULL, '', 'on', 'one', '74129'),
(14, 4, 24, NULL, 'Entry for 2 id chapter neural engine and subchapter', '<p>material</p>', '2', NULL, NULL, NULL, '', 'on', 'one', '74129'),
(18, 7, 27, NULL, 'book 1', '<p>material book 1</p>', '1', NULL, NULL, NULL, '', 'on', 'one', '74125');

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
(2, 'phijisne  w cw', ' JQuery | JavaScript | CSS ', '', NULL, '2025-06-07', 'Mark Williams', 'IT & Software', '', '<ul><li>Structure, Figma (Software), Prototype</li><li>Four Dashboards: Ecommerce, Analytics, Course etc.</li><li>Create calendar, chat and email app pages.</li><li>Add authentication pages</li><li>jh cuw wha is thi ds</li></ul>', '<p>Hello there,</p><p>The toolbar can be customized and it also supports callbacks like oninit, onfocus.</p><p>about this hwiw</p>', '', 'RS 2500', 'RS 5339', 'inwewnfile:///C:/xampp/htdocs/erricion/university/staff.html', '[\"54.5 hours on-demand video\",\"3 articles\",\"249 downloadable resources\",\"Access on mobile and TV\",\"Student community access\",\"Free preview available\",\"30-day money-back guarantee\",\"Multilingual subtitles\"]', 'active', NULL, 'phijisne__w_cw2.png', '2025-06-07 22:38:03', '2027-06-16 00:00:00'),
(3, 'Second course', 'Cks, laravel, key, word', NULL, NULL, '2025-06-10', 'Darline Williams', 'Teaching & Academics', '', '<p>&nbsp;</p><figure class=\"table\"><table><tbody><tr><td>1</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>7</td><td>&nbsp;</td></tr><tr><td>&nbsp;</td><td>2</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>6</td><td>&nbsp;</td><td>8</td></tr><tr><td>&nbsp;</td><td>&nbsp;</td><td>3</td><td>&nbsp;</td><td>5</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr><tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>4</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr></tbody></table></figure><p>&nbsp;</p><p><strong>this is second course</strong></p>', '<p>this si the sedoncuf coursd</p>', '', 'RS 5500', 'RS 1500', '<?phpdefined(\'BASEPATH\') or exit(\'No direct script access allowed\');class CourseController extends CI_Controller{    public function __construct()    {        parent::__construct();        $this->load->model(\'CourseModel\');    }    // Helper function to generate filename from title    private function generate_filename_from_title($title, $extension)    {        // Remove special characters and convert to lowercase        $clean_title = strtolower(preg_replace(\'/[^a-zA-Z0-9\\s]/\', \'\', $title));        // Replace spaces with underscores        $clean_title = str_replace(\' \', \'_\', $clean_title);        // Limit to first 30 characters to keep filename reasonable        $short_title = substr($clean_title, 0, 30);        // Remove trailing underscore if exists        $short_title = rtrim($short_title, \'_\');        // Return filename without timestamp        return $short_title . \'.\' . $extension;    }    // CREATE    public function index()    {        if (isset($_POST[\'add_course\'])) {            $thumbnail = \'\';  ', '[\"54.5 hours on-demand video\",\"3 articles\",\"249 downloadable resources\",\"Access on mobile and TV\",\"Lifetime access\",\"Instructor Q&A Support\",\"Free preview available\",\"Discount offers available\",\"Multilingual subtitles\"]', 'active', NULL, 'second_course.png', '2025-06-10 19:38:07', '2025-10-29 00:00:00'),
(7, 'zcd', 'javascript, js ', NULL, NULL, '2025-06-17', 'Sylvia Wright', 'Language Learning', '', '<p>wgfedf</p>', '<p>vrvedv</p>', '', 'RS 22000', 'RS 13390', 'inwewnfile:///C:/xampp/htdocs/erricion/university/staff.html', '[\"54.5 hours on-demand video\",\"3 articles\",\"249 downloadable resources\",\"Access on mobile and TV\",\"Quizzes and Assignments\",\"Student community access\",\"Free preview available\",\"Discount offers available\",\"30-day money-back guarantee\"]', 'active', NULL, '', '2025-06-17 10:13:51', '2025-06-01 00:00:00'),
(9, 'xcscsdvsd', 'javascript, js ', NULL, NULL, '2025-06-18', 'Ellen Smith', 'Teaching & Academics', '', '<p>what</p>', '<p>abot</p>', '', 'RS 2500', 'RS 1339', '<?phpdefined(\'BASEPATH\') or exit(\'No direct script access allowed\');class CourseController extends CI_Controller{    public function __construct()    {        parent::__construct();        $this->load->model(\'CourseModel\');    }    // Helper function to generate filename from title    private function generate_filename_from_title($title, $extension)    {        // Remove special characters and convert to lowercase        $clean_title = strtolower(preg_replace(\'/[^a-zA-Z0-9\\s]/\', \'\', $title));        // Replace spaces with underscores        $clean_title = str_replace(\' \', \'_\', $clean_title);        // Limit to first 30 characters to keep filename reasonable        $short_title = substr($clean_title, 0, 30);        // Remove trailing underscore if exists        $short_title = rtrim($short_title, \'_\');        // Return filename without timestamp        return $short_title . \'.\' . $extension;    }    // CREATE    public function index()    {        if (isset($_POST[\'add_course\'])) {            $thumbnail = \'\';  ', '[\"54.5 hours on-demand video\",\"3 articles\",\"249 downloadable resources\",\"Access on mobile and TV\",\"Quizzes and Assignments\",\"Student community access\",\"30-day money-back guarantee\",\"Multilingual subtitles\"]', 'active', NULL, 'xcscsdvsd.png', '2025-06-18 23:13:48', '2025-06-24 00:00:00');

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
  `insta_link` varchar(255) DEFAULT NULL,
  `github` varchar(255) NOT NULL,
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
  `zip_code` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `date_of_joining` date DEFAULT NULL,
  `designation` varchar(100) DEFAULT 'teacher',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `f_name`, `l_name`, `email`, `phone`, `current_addr`, `permanent_addr`, `profile_pic`, `linked_in_link`, `qualification`, `uploaded_resume`, `experience`, `rating`, `emergency_contact`, `reference_code`, `website`, `x_link`, `insta_link`, `github`, `description`, `achievements`, `specialties`, `status`, `marital_status`, `last_activity`, `teacher_id`, `username`, `password`, `subject_specialization`, `state`, `zip_code`, `dob`, `date_of_joining`, `designation`, `created_at`, `updated_at`) VALUES
(1, 'arun', 'jetli', 'dagek54337@evvgo.com', '8054030031', 'Purani Nabhi', 'Nabha', NULL, '', '', 'uploads/resumes/resume_jetli91_1749332683.pdf', '', '3', '7408521369', '10 years', 'https://paryagbansal131.xyz', '', NULL, '', 'this me ', 'trophies', 'php ', 'active', 'married', NULL, 'jetli91', 'arun.jetli', '$2y$10$bvpRPOlhPkc2omdNZGdD7eJfr1vBUDp7lV9oMFcN5jxxEBgGFwQAy', 'Coloud computing, ada, swimming', 'Punjab', NULL, '2025-02-10', '2025-06-23', 'Administrator', '2025-06-07 18:14:43', '2025-06-09 14:19:39'),
(2, 'Paryag', 'Bansal', 'paryag.bansal131@gmail.com', '8054030031', 'nabhi, nabha', 'nabha', 'uploads/profile/teacher_394_1749363010.png', 'linked in ', '', NULL, '', '3', '7418529631', '12 years', 'https://paryagbansal131.xyz', 'x link here', 'instagrammmm.sccs', 'githubbifew', 'i am here and i want you to be there description', 'kam krna hh', 'maths', 'active', 'unmarried', NULL, '394', 'paryag.bansal.131', '$2y$10$yTXeopks9kCKmTZn6hQoKuhmvW9/qVTqYwrnZh0CekW39GVzKo7Qq\n', 'pp, php, java, python , engish', 'punjab', '147201', '2025-06-26', '2025-06-09', 'senior teacher', '2025-06-08 02:40:10', '2025-06-18 08:49:03'),
(3, 'Paryag', 'Bansal', 'paryag.bansal131+teacher@gmail.com', '8054030031', 'Purani nabhi, Nabha, Patiala, 147201', 'Purani nabhi, Nabha, Patiala, 147201', 'uploads/profile/teacher_2022394_1749477794.png', 'https://lindedddd.innn', '10, 12, diploma', 'uploads/resumes/resume_2022394_1749477794.pdf', '1  ', '5', '9646800831', 'Pb131pb', 'https://paryagbansal131.xyz', 'https://twitter.pe ', NULL, '', 'Brief and deep study of myself is going on and new skill dvelopment ', 'attended tpc ', 'Good speaker, Good Guy', 'active', 'unmarried', NULL, '2022394', 'paryag.bansal', '$2y$10$1lbw24nJeY.YVexk5FixYe1PKLuoxRrQGlf8aF5gTCTfSZDdjyXI.', 'Don\'t, Know, till, now, but. finding', 'Punjab', NULL, '2006-11-17', '2022-08-08', 'Head Of department', '2025-06-09 10:33:14', '2025-06-10 20:14:36');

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

--
-- Dumping data for table `teachers_qualifications`
--

INSERT INTO `teachers_qualifications` (`id`, `teacher_id`, `school`, `degree`, `field_of_study`, `start_date`, `end_date`, `grade`, `description`) VALUES
(2, 394, 'SUMPS', '10th', 'matric', '2025-06-05', '2026-12-03', 'A+', 'descccc'),
(3, 2022394, 'SUMPS', '102th', 'matric', '2025-06-01', '2025-06-30', 'A+', 'xcfvf');

-- --------------------------------------------------------

--
-- Table structure for table `teachers_skills`
--

CREATE TABLE `teachers_skills` (
  `id` int(11) NOT NULL,
  `teacher_id` varchar(150) DEFAULT NULL,
  `skill` varchar(255) DEFAULT NULL,
  `done_at` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers_skills`
--

INSERT INTO `teachers_skills` (`id`, `teacher_id`, `skill`, `done_at`) VALUES
(1, '2022394', 'development', 'thapar '),
(2, '394', 'Php', 'thapar college'),
(4, 'jetli91', 'maths', 'thapar college'),
(7, '2022394', 'maths', 'thapar college'),
(8, '2022394', 'science', 'nabha'),
(9, '2022394', 'english', 'nabha'),
(10, '2022394', 'pubjabi', 'nabha'),
(11, '2022394', 'hindi', 'nabha'),
(12, '394', 'science', 'thapar college nabha'),
(13, '394', 'english', 'thapar college nabha'),
(14, '394', 'pubjabi', 'thapar college nabha'),
(15, '394', 'hindi', 'thapar college nabha');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_experiance`
--

CREATE TABLE `teacher_experiance` (
  `id` int(11) NOT NULL,
  `teacher_id` varchar(150) DEFAULT NULL,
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
  `how_find` varchar(255) DEFAULT NULL,
  `added_on` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_experiance`
--

INSERT INTO `teacher_experiance` (`id`, `teacher_id`, `position`, `career_break`, `break_location`, `break_start_date`, `break_end_date`, `break_description`, `job_title`, `emloyment_type`, `company`, `job_start_date`, `job_end_date`, `location`, `location_type`, `description`, `profile_header`, `how_find`, `added_on`) VALUES
(2, '394', NULL, '1', 'naba', '2025-06-12', '2025-06-04', 'bhyujnmkiol', 'jobbreak1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'jetli91', 'dhnc', NULL, NULL, NULL, NULL, NULL, 'Head', 'ful-time', 'nabha.cic', '2025-06-10', '2025-06-28', 'nah', 'reote', 'mknjbvgfcdxszaqweryuomk44bud ', 'headerrr', 'refer', '2025-06-09'),
(5, '2022394', 'heist planner', NULL, NULL, NULL, NULL, NULL, 'jailbreak1', NULL, 'jail breakers', '2025-06-01', '2025-06-05', 'pakistan', NULL, NULL, 'header fo rjail break', 'Referal', NULL),
(8, '2022394', NULL, '1', 'naba', '2025-06-10', '2025-06-20', 'xcxvxvx', 'job1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, '2022394', 'Engineer', NULL, NULL, NULL, NULL, NULL, 'job1', NULL, 'companyy', '2025-07-10', '2025-07-12', 'pakistan', NULL, NULL, 'header fo rjail break', 'Referal', NULL),
(11, '2022394', 'Engineer', NULL, NULL, NULL, NULL, NULL, 'job2', NULL, 'companyy', '2025-03-12', '2025-06-01', 'pakistan', NULL, NULL, 'header fo rjail break', 'Referal', NULL),
(12, '394', 'heist planner', NULL, NULL, NULL, NULL, NULL, 'job1', NULL, 'companyy', '2025-06-26', '2025-07-10', 'pakistan', NULL, NULL, 'header fo rjail break', '2', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `topic`
--

CREATE TABLE `topic` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `topic_name` longtext DEFAULT NULL,
  `topic_order` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `topic`
--

INSERT INTO `topic` (`id`, `course_id`, `topic_name`, `topic_order`) VALUES
(2, 2, 'nerual network in deeep see', 1),
(4, 2, 'nerual network in second see', 2),
(5, 2, 'nerual network in third see', 2),
(6, 2, 'nerual network in fourthsee', 2),
(8, 2, 'nerual network in deeep see last', 2),
(10, 3, 'second course 1', 1),
(11, 3, 'nerual network in deeep see', 1),
(12, 3, 'nerual network in second see', 1),
(14, 3, 'second course 1544', 1),
(15, 3, 'second course 1745454', 1),
(19, 3, 'nerual network in deeep see last48483065', 1),
(20, 3, 'nerual network in second see7254136xvcx', 1),
(21, 3, 'nerual network in second see', 1),
(22, 3, 'nerual network in second see', 1),
(23, 3, 'nerual network in second see', 1),
(24, 4, 'nerual network in second see', 1),
(25, 3, 'nerual network in deeep seek test ', 1),
(27, 7, 'zcddd ad mater ', 1);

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
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chapters`
--
ALTER TABLE `chapters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_chapter_id` (`parent_chapter_id`);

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
-- Indexes for table `teacher_experiance`
--
ALTER TABLE `teacher_experiance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `topic`
--
ALTER TABLE `topic`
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
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `chapters`
--
ALTER TABLE `chapters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teachers_qualifications`
--
ALTER TABLE `teachers_qualifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teachers_skills`
--
ALTER TABLE `teachers_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `teacher_experiance`
--
ALTER TABLE `teacher_experiance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `topic`
--
ALTER TABLE `topic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
