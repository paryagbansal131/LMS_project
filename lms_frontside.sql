-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2025 at 09:43 PM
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
-- Database: `lms_frontside`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `std_id` varchar(255) DEFAULT NULL,
  `f_name` varchar(255) DEFAULT NULL,
  `l_name` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `courses_in` varchar(52) NOT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `linked_in_link` varchar(255) DEFAULT NULL,
  `insta_link` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `github_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `std_id`, `f_name`, `l_name`, `username`, `password`, `phone`, `email`, `dob`, `description`, `city`, `address`, `pincode`, `state`, `status`, `created_at`, `updated_at`, `courses_in`, `facebook_link`, `twitter_link`, `linked_in_link`, `insta_link`, `website`, `github_link`) VALUES
(1, 'STU20250269', 'Paryag ', 'Bansal', 'paryag.bansal.131', '$2y$10$QTg7H/5dlv9lkrQK3A.6P.MWIaF9yf1h/W7EVSpuo2o9/gM8l8/eK', '8054030031', 'paryag.bansal131_student@gmail.com', '2025-06-19', 'this is the student about section don\'t worry its dynamic and most valued', 'Nabha', 'purani nabhi', '147201', 'punjab', 'active', '2025-06-09 19:21:10', '2025-06-18 18:20:16', '74', 'facebook.com.oin', 'twitter.vcm', 'linkdin.sdfs', 'instagrammmm.s', 'website.vzx.in', 'githubbb.ino ');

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
  `best_instructor` varchar(150) DEFAULT NULL,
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
  `status` enum('active','inactive','suspended','block') DEFAULT NULL,
  `marital_status` enum('married','unmarried','widow','divorced') DEFAULT NULL,
  `last_activity` datetime DEFAULT NULL,
  `teacher_id` varchar(50) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `subject_specialization` longtext DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `date_of_joining` date DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `thumbnail_img` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `f_name`, `l_name`, `email`, `phone`, `current_addr`, `permanent_addr`, `best_instructor`, `profile_pic`, `linked_in_link`, `qualification`, `uploaded_resume`, `experience`, `rating`, `emergency_contact`, `reference_code`, `website`, `x_link`, `description`, `achievements`, `specialties`, `status`, `marital_status`, `last_activity`, `teacher_id`, `username`, `password`, `subject_specialization`, `state`, `dob`, `date_of_joining`, `designation`, `created_at`, `updated_at`, `thumbnail_img`) VALUES
(1, 'Paryag', 'Bansal', 'paryag.bansal131@gmail.com', '8054030031', 'purani nabhi, nabha,patiala', 'nabhi ali', NULL, NULL, 'https://linkedin.com', NULL, NULL, NULL, '5', NULL, NULL, NULL, NULL, 'description of any one is gone to be here so dont worry this is dynamic', NULL, NULL, 'active', NULL, NULL, 'TCH20250031', 'paryag_bansal_131', '$2y$10$yTXeopks9kCKmTZn6hQoKuhmvW9/qVTqYwrnZh0CekW39GVzKo7Qq', '', 'punjab', '2025-06-11', NULL, 'Teacher', '2025-06-11 12:28:53', '2025-06-11 12:28:53', NULL),
(2, 'Priya', 'Verma', 'priya.verma@example.com', '9876543211', 'Mumbai', 'Pune', '0', 'teacher_2022394_1749477794.png', 'https://linkedin.com/in/priyaverma', 'PhD', 'priya_resume.pdf', '10 years', '4.6', '8888888888', 'REF002', 'https://priyateaches.com', 'https://x.com/priyaverma', 'AI & ML specialist', 'Published 10 papers', 'Python, ML', 'active', 'married', '2025-06-20 09:47:21', 'T002', 'priyaverma', '$2y$10$demo2', 'Artificial Intelligence', 'Maharashtra', '1983-02-15', '2015-08-01', 'Assistant Professor', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'priya_thumb.jpg'),
(3, 'Rahul', 'Mehta', 'rahul.mehta@example.com', '9876543212', 'Chandigarh', 'Punjab', '1', 'teacher_2022394_1749477794.png', 'https://linkedin.com/in/rahulmehta', 'MCA', 'rahul_resume.pdf', '5 years', '4.9', '7777777777', 'REF003', 'https://rahulmehta.dev', 'https://x.com/rahulmehta', 'Web developer and trainer', 'Conducted 50+ workshops', 'PHP, JavaScript', 'active', '', '2025-06-20 09:47:21', 'T003', 'rahulmehta', '$2y$10$demo3', 'Web Development', 'Punjab', '1990-06-21', '2020-01-10', 'Lecturer', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'rahul_thumb.jpg'),
(4, 'Sneha', 'Rao', 'sneha.rao@example.com', '9876543213', 'Bangalore', 'Mysore', '0', 'sneha.jpg', 'https://linkedin.com/in/snehar', 'M.Sc', 'sneha_resume.pdf', '4 years', '4.4', '9998887777', 'REF004', 'https://snehar.in', 'https://x.com/snehar', 'Expert in Cloud Technologies', 'Microsoft Certified Trainer', 'AWS, Azure', 'active', '', '2025-06-20 09:47:21', 'T004', 'snehar', '$2y$10$demo4', 'Cloud Computing', 'Karnataka', '1992-07-30', '2019-03-12', 'Trainer', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'sneha_thumb.jpg'),
(5, 'Vikas', 'Kumar', 'vikas.kumar@example.com', '9876543214', 'Hyderabad', 'Lucknow', '0', 'vikas.jpg', 'https://linkedin.com/in/vikaskumar', 'B.Tech', 'vikas_resume.pdf', '3 years', '4.2', '7778889999', 'REF005', 'https://vikascode.com', 'https://x.com/vikaskumar', 'Passionate about app dev', 'Developed 10+ apps', 'Android, Flutter', 'active', '', '2025-06-20 09:47:21', 'T005', 'vikaskumar', '$2y$10$demo5', 'App Development', 'Uttar Pradesh', '1995-09-12', '2021-05-03', 'Junior Instructor', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'vikas_thumb.jpg'),
(6, 'Neha', 'Singh', 'neha.singh@example.com', '9876543215', 'Indore', 'Bhopal', '1', 'teacher_2022394_1749477794.png', 'https://linkedin.com/in/nehasingh', 'MCA', 'neha_resume.pdf', '6 years', '4.7', '8889990000', 'REF006', 'https://nehas.tech', 'https://x.com/nehasingh', 'UI/UX Design Mentor', 'UI Design Conference Speaker', 'Figma, Adobe XD', 'active', 'married', '2025-06-20 09:47:21', 'T006', 'nehasingh', '$2y$10$demo6', 'Design & UI/UX', 'Madhya Pradesh', '1989-12-01', '2017-10-15', 'Design Instructor', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'neha_thumb.jpg'),
(7, 'Ravi', 'Kapoor', 'ravi.kapoor@example.com', '9876543216', 'Jaipur', 'Ajmer', '0', 'ravi.jpg', 'https://linkedin.com/in/ravikapoor', 'BCA', 'ravi_resume.pdf', '2 years', '4.1', '6665554444', 'REF007', 'https://ravitech.in', 'https://x.com/ravikapoor', 'Entry level coder', 'Participated in Hackathons', 'HTML, CSS', 'active', '', '2025-06-20 09:47:21', 'T007', 'ravikapoor', '$2y$10$demo7', 'Front-End', 'Rajasthan', '1998-10-20', '2022-08-22', 'Intern Instructor', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'ravi_thumb.jpg'),
(8, 'Divya', 'Gupta', 'divya.gupta@example.com', '9876543217', 'Kolkata', 'Kolkata', '1', 'teacher_2022394_1749477794.png', 'https://linkedin.com/in/divyagupta', 'M.Tech', 'divya_resume.pdf', '8 years', '4.85', '9990001111', 'REF008', 'https://divyaclasses.com', 'https://x.com/divyagupta', 'Database & SQL Expert', 'Trained 1000+ students', 'SQL, MySQL', 'active', 'married', '2025-06-20 09:47:21', 'T008', 'divyagupta', '$2y$10$demo8', 'Database Systems', 'West Bengal', '1986-11-15', '2014-04-01', 'Senior Instructor', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'divya_thumb.jpg'),
(9, 'Saurabh', 'Yadav', 'saurabh.yadav@example.com', '9876543218', 'Patna', 'Patna', '0', 'saurabh.jpg', 'https://linkedin.com/in/saurabhyadav', 'B.Sc IT', 'saurabh_resume.pdf', '1 year', '3.9', '5556667777', 'REF009', 'https://saurabhteaches.in', 'https://x.com/saurabhyadav', 'Cybersecurity Beginner', 'Ethical Hacking Foundation', 'Networking, Linux', 'active', '', '2025-06-20 09:47:21', 'T009', 'saurabhyadav', '$2y$10$demo9', 'Cybersecurity', 'Bihar', '1999-03-18', '2023-07-01', 'Trainer', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'saurabh_thumb.jpg'),
(10, 'Anjali', 'Mishra', 'anjali.mishra@example.com', '9876543219', 'Nagpur', 'Nagpur', '0', 'anjali.jpg', 'https://linkedin.com/in/anjalimishra', 'M.Sc', 'anjali_resume.pdf', '3 years', '4.3', '3332221111', 'REF010', 'https://anjalimind.com', 'https://x.com/anjalimishra', 'Cloud & DevOps Educator', 'Certified Kubernetes Admin', 'Docker, Kubernetes', 'active', 'married', '2025-06-20 09:47:21', 'T010', 'anjalimishra', '$2y$10$demo10', 'DevOps', 'Maharashtra', '1994-01-05', '2020-02-20', 'Instructor', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'anjali_thumb.jpg'),
(12, 'Amit', 'Sharma', 'amit.sharma@example.com', '9876543210', 'Delhi', 'Delhi', '1', 'teacher_2022394_1749477794.png', 'https://linkedin.com/in/amitsharma', 'M.Tech', 'amit_resume.pdf', '7 years', '4.8', '9999999999', 'REF001', 'https://amitprof.com', 'https://x.com/amitsharma', 'Expert in Data Structures', 'Best Teacher Award 2022', 'C++, Java', 'active', '', '2025-06-20 09:47:21', 'T001', 'amitsharma', '$2y$10$demo1', 'Computer Science', 'Delhi', '1985-04-10', '2018-06-01', 'Senior Lecturer', '2025-06-20 09:47:21', '2025-06-20 09:47:21', 'amit_thumb.jpg'),
(22, 'testing ', 'teacherx', 'paryag.bansal131_teacher@gmail.com', '8054030031', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'kiwcuniwec', NULL, NULL, 'active', '', NULL, 'TCH20250108', 'teacher_test', '$2y$10$G11y8P3jgVGQlyKjl./djOPnM3CBtBnQ3pHEQ1utjVEQDP73rULaO', 'maths', 'Punjab', '2025-06-21', NULL, 'Teacher', '2025-06-21 13:22:59', '2025-06-21 13:22:59', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
