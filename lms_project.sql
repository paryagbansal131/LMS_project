-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 08:41 PM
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
  `status` enum('active','inactive','blocked','deleted') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `admin_id`, `username`, `unique_code`, `email`, `code_generated_on`, `enrollment_date`, `valid_for`, `allowed`, `last_logged_in`, `f_name`, `l_name`, `password`, `phone`, `status`) VALUES
(6, 'ADM-2025-758', 'admin3333', NULL, 'admin3@gmail.com', NULL, NULL, NULL, NULL, NULL, 'admin', '3', '$2y$10$wbPt3K8PW8pUqXunAuzUEeG7Gqt1y1cdEvoj7YVcJGS2R2mDY5NDi', '9632145870', 'inactive'),
(7, '364 ', 'pb131', '1234-pary-4321', 'paryag.bansal131@gmail.com', '2025-06-07 19:46:52', '2025-06-04 19:46:52', '3_day', '1', '2025-06-06 19:46:52', 'Paryag', 'Bansal', 'Hello@131', '8054030031', 'active'),
(8, 'ADM-2025-542', 'tarushi131', NULL, 'tarushibansal9@gmail.com', NULL, NULL, NULL, NULL, NULL, 'tarushi', 'Bansal', '$2y$10$h2DDGYQ/2X7uNx3vKigKHeXzKaAZxcRZu6Yl/p7OATTuAZj/ZVO9q', '8054030031', 'inactive');

-- --------------------------------------------------------

--
-- Table structure for table `backup_codes`
--

CREATE TABLE `backup_codes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('admin','teacher','student') NOT NULL,
  `code` varchar(10) NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `backup_codes`
--

INSERT INTO `backup_codes` (`id`, `user_id`, `user_type`, `code`, `is_used`, `used_at`, `created_at`) VALUES
(91, 7, 'admin', '3KM9NPLI', 0, NULL, '2025-06-24 11:52:59'),
(92, 7, 'admin', 'ANOASDL7', 0, NULL, '2025-06-24 11:52:59'),
(93, 7, 'admin', 'W3P6WYWE', 0, NULL, '2025-06-24 11:52:59'),
(94, 7, 'admin', 'H8OBQDS5', 0, NULL, '2025-06-24 11:52:59'),
(95, 7, 'admin', 'N0LG6EEI', 0, NULL, '2025-06-24 11:52:59'),
(96, 7, 'admin', '2CB7ERZG', 0, NULL, '2025-06-24 11:52:59'),
(97, 7, 'admin', 'BXQ199M9', 0, NULL, '2025-06-24 11:52:59'),
(98, 7, 'admin', '0QT55Z2V', 0, NULL, '2025-06-24 11:52:59'),
(99, 7, 'admin', '85A4NNS9', 0, NULL, '2025-06-24 11:52:59'),
(100, 7, 'admin', 'LM4RYWZ3', 0, NULL, '2025-06-24 11:52:59');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `blog_title` varchar(255) DEFAULT NULL,
  `upload_date` date DEFAULT NULL,
  `uploaded_by` varchar(255) DEFAULT NULL,
  `about` longtext DEFAULT NULL,
  `requirements` longtext DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `comments` varchar(255) DEFAULT NULL,
  `what_you_learn` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `meta_description` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `learn_image_1` varchar(255) DEFAULT NULL,
  `learn_image_2` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `blog_title`, `upload_date`, `uploaded_by`, `about`, `requirements`, `category`, `comments`, `what_you_learn`, `meta_title`, `slug`, `meta_keywords`, `order`, `meta_description`, `featured_image`, `learn_image_1`, `learn_image_2`) VALUES
(1, 'Mastering HTML Basics', '2025-06-01', 'Amit Sharma', 'This comprehensive blog introduces the foundational building blocks of the web — HTML. It covers essential tags, structure, formatting techniques, and practical examples to help readers build web pages from scratch. Beginners can expect a smooth learning curve with simple explanations and demos.', 'Basic understanding of computers, any modern web browser, and a willingness to experiment with code. No prior coding experience is required.', 'Web Development', '3', 'By the end of this blog, you will be able to structure a full webpage using HTML5, apply semantic tags properly, and validate your HTML using best practices and tools.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(3, 'Getting Started with JavaScript', '2025-06-03', 'paryag.bansal.131', 'Dive into the core programming language of the web. This blog covers JavaScript syntax, variables, data types, functions, loops, and basic DOM manipulation. Real-world code examples are included to help you build interactivity on web pages.', 'Basic HTML and CSS knowledge, code editor, and a browser with developer tools.', 'Web Development', NULL, 'Learn how to write JavaScript functions, handle events, modify the DOM, and create simple interactive features like form validation and content toggling.', '', '', '', 0, '', NULL, NULL, NULL),
(4, 'Top 10 Python Projects for Beginners', '2025-06-04', 'Sneha Rao', 'This post outlines 10 exciting Python projects that can help beginners move from theory to hands-on experience. Each project focuses on practical skills such as file handling, API usage, and GUI development.', 'Python installed, basic syntax understanding, willingness to work on mini-projects and debug errors independently.', 'cat2', '7', 'You will build a calculator, to-do list, number guessing game, weather app using API, and gain experience with libraries like Tkinter and Requests.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(5, 'UI/UX Trends in 2025', '2025-06-05', 'Neha Singh', 'Explore the evolving world of UI/UX design with a forecast into 2025 trends. This blog covers neumorphism, voice-enabled interfaces, micro-interactions, and AI-assisted design tools.', 'A basic understanding of design tools like Figma or Adobe XD and an interest in visual storytelling and usability.', 'Designing', '4', 'You will learn about cutting-edge trends, designing for accessibility, and practical tips to enhance user engagement through better interfaces.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(7, 'Understanding Git & GitHub', '2025-06-07', 'Divya Gupta', 'Version control is essential in modern development. This blog explains how to use Git for tracking code changes and GitHub for collaboration. Real-life examples demonstrate how branches, pull requests, and merges work.', 'Git installed, GitHub account, command-line familiarity, and access to a sample repository.', 'DevOps', '3', 'You will be able to commit code, manage branches, resolve merge conflicts, and contribute to open-source projects using pull requests.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(8, 'SEO for Beginners: Rank Your Website', '2025-06-08', 'Ravi Kapoor', 'SEO can make or break your website. This article explains the basics of SEO, from keyword research to on-page optimization, backlinks, and how to use Google tools effectively.', 'A website or blog, basic writing skills, access to tools like Google Search Console, and keyword planners.', 'cat2', '5', 'Learn to analyze site structure, improve page load speed, write SEO-friendly content, and track keyword rankings.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(9, 'Creating REST APIs with PHP', '2025-06-09', 'Anjali Mishra', 'REST APIs are the backbone of modern web applications. This blog shows how to create a RESTful API using PHP and MySQL with routing, JSON response formatting, and token-based authentication.', 'XAMPP/LAMP setup, PHP and MySQL installed, Postman or API testing tool, and understanding of CRUD operations.', 'Backend Development', '4', 'You will build API endpoints, return JSON responses, validate user input, and apply authentication logic.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(10, 'Freelancing as a Developer', '2025-06-10', 'Saurabh Yadav', 'The gig economy is booming, and developers are in demand. This post outlines how to start freelancing, where to find clients, and how to handle payments and client relationships professionally.', 'Basic portfolio site, internet access, PayPal or UPI payment setup, and confidence to communicate with clients.', 'Business', '6', 'You will learn to market your services, write proposals, negotiate contracts, and build long-term client relationships.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(11, 'Introduction to Cloud Computing', '2025-06-11', 'Amit Sharma', 'An introductory blog covering cloud service models, providers, and use-cases. It breaks down complex concepts into beginner-friendly explanations.', 'Internet connection, curiosity about cloud platforms, and some familiarity with basic IT infrastructure.', 'Cloud Computing', '2', 'You will understand the difference between SaaS, PaaS, and IaaS, and explore real-world examples from AWS, Azure, and GCP.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(12, 'How to Use Canva for Content Creation', '2025-06-12', 'Priya Verma', 'A beginner’s tutorial to create stunning visual content using Canva. Covers templates, brand kits, and export formats for social media and marketing.', 'A free Canva account, images or logos you may want to upload, and creative ideas for your brand.', 'Designing', '3', 'You will learn to use drag-and-drop tools, collaborate with teams, and create videos, posters, and infographics.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(13, 'Top Interview Questions for Web Developers', '2025-06-13', '4', 'This post compiles frequently asked interview questions categorized into HTML, CSS, JS, PHP, and MySQL. It also gives sample answers and coding tasks.', 'A resume, basic preparation, experience in web development tools, and understanding of MVC architecture.', 'Career Prep', '4', 'You will review conceptual questions, code samples, and behavioral answers to boost your interview performance.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(14, 'Database Normalization Explained', '2025-06-14', 'Divya Gupta', 'This blog post explains database normalization with examples and diagrams. It helps developers understand how to avoid redundancy and maintain data integrity.', 'MySQL or PostgreSQL setup, access to ER modeling tools, and basic DBMS knowledge.', 'Database Systems', '3', 'You will learn how to apply 1NF, 2NF, and 3NF rules, identify repeating groups, and restructure poorly designed schemas.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(15, 'Digital Marketing 101', '2025-06-15', '4', 'A complete beginner guide to digital marketing, including social media strategies, email marketing, PPC, and Google Analytics setup.', 'Email address, basic Excel knowledge, Canva for design, and internet access.', 'Marketing', '5', 'You will learn to create customer personas, set marketing goals, schedule content, and track conversion metrics effectively.', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(16, 'blog title', '2025-06-12', 'Paryag Bansal', 'cssdcss sd', 's ds d ', 'cs', NULL, 'svdv', NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL),
(17, 'Blog 1', '2025-06-22', '2', '\"\\\"this is very interesting blog and here you want to see about\\\"\"', '[\"[\\\"no requirement\\\"]\"]', 'cat31', NULL, '[\"[\\\"learnings are full of fun\",\"iuhifwuhiwh iw weiwhincuhw\\\"]\"]', 'meta title of this blog', 'blog-7-slugg', 'meta-keywordssss', 1, 'meta description ', 'b4b264b80ce2f9b501df70b24a6321f5.png', '13d40de100c4cd778b89ad09ac700d68.png', 'f21e40004ad9cf37af14e851aa22b3f1.png'),
(18, 'Ea nihil voluptas ad', '1991-10-25', '4', 'Nemo voluptatibus as', 'Dolor sit ullamco e', 'Est id debitis duis ', NULL, 'Vel do ut qui ipsam ', 'Ipsum ullam id labo', 'Iure rem aliqua Et ', 'Delectus aut tempor', 3, 'Mollit placeat quas', NULL, NULL, NULL),
(20, 'Getting Started with JavaScript', '2025-06-24', '4', 'about this blog', 'required by this course', 'category testinggggg 1', NULL, 'what i learn', 'course-9-meta', 'blog-1-slugg', 'Sit velit fuga Do', 1, '77959b kjnid soicosm', NULL, NULL, NULL),
(21, 'Eos cillum aliquid d', '2025-06-23', '1', '\"Illo consequatur tot\"', '[\"Dolores voluptas aut\",\"i8wgyfnu\",\"kjhwcniwheifuw\",\"iuhw8ef w\"]', 'cat1', NULL, '[\"Sit nihil exercitati\",\"inicreh uhf iwfusifuhi h inhis\"]', 'Soluta nihil esse co', 'Expedita cupidatat i', 'Maxime dolor quia eo', 27, 'Ex omnis repellendus', 'c7708d1f5a433024b16f18124bdfc2b9.png', NULL, NULL),
(22, 'Enim id ex aspernatu', '2025-06-23', '1', 'Explicabo Id non fu', 'Quia ducimus dignis', 'home Select', NULL, 'Sapiente esse molest', 'Consequatur Volupta', 'Soluta quis voluptat', 'Voluptas corporis re', 53, 'Exercitationem hic d', NULL, NULL, NULL),
(23, 'Deserunt fugiat nih', '2025-06-25', '2', 'Consequatur quia in wjh wehw uei hwiue w9ush ', '[\"Impedit qui ea quis\",\"nbiucwhin ojidjw\",\"mbuwyeybdmhw9edi\",\"owiuweij\"]', 'cat test', NULL, '[\"Temporibus necessita\",\"uujnwe icuhw icuhwi\",\"iuheweh\",\"ojdowij w9 adutf\"]', 'Inventore magni laud', 'Accusamus voluptatem', 'Et exercitation ad s', 59, 'Sunt voluptate sit', '1e92729bc5a7de79af89afa4676a5f10.png', NULL, NULL),
(24, 'Nam accusantium sunt', '2002-08-27', 'Quae ab deserunt rat', '\"Omnis ea aliquam qui\"', '[\"Non veritatis incidi\",\"iniwu 8wehw\"]', 'cat2', NULL, '[\"Error sed quis quia\",\"jnciwuhi uw\",\"ijcwu hw8e\",\"ij9h7we6t\"]', 'Rerum officia quia a', 'Fugiat quis eum hic', 'Nobis tempor rerum c', 7, 'Id id et eligendi mo', 'da68a645e4c09aae375069e56a71803a.png', '50ece655c144db8f6af1327e27fa1f96.png', '51029f579fda131a50ab2a0dc061c353.png');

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `meta_title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `meta_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`, `sub_category`, `link`, `icon`, `parent_id`, `updated_at`, `meta_title`, `slug`, `meta_keywords`, `order`, `meta_description`) VALUES
(1, 'cat1', NULL, NULL, ' ri-home-4-line', NULL, '2025-06-20 10:16:04', NULL, NULL, NULL, 0, NULL),
(2, 'cat2', '1', NULL, ' ri-home-4-line', '14', '2025-06-20 06:46:41', NULL, NULL, NULL, 0, NULL),
(3, 'cat31', '1', NULL, ' ri-home-4-line', '1', '2025-06-20 10:16:06', NULL, NULL, NULL, 0, NULL),
(7, 'cat test', '0', NULL, NULL, NULL, '2025-06-19 08:09:07', NULL, NULL, NULL, 0, NULL),
(9, 'cat32', '0', NULL, ' ri-home-4-line', NULL, '2025-06-20 10:16:08', NULL, NULL, NULL, 0, NULL),
(13, 'catt', '0', NULL, NULL, NULL, '2025-06-19 08:12:09', NULL, NULL, NULL, 0, NULL),
(14, 'home Select', '0', NULL, ' ri-home-4-line', NULL, '2025-06-20 10:12:38', NULL, NULL, NULL, 0, NULL),
(15, 'category testinggggg 1', '0', NULL, ' ri-chat-quote-line', NULL, '2025-06-21 17:05:18', 'meta title of this category', 'category-1-slugg', 'meta-keywordssss', 1, 'description and indijife'),
(20, 'Allegra Huff', '0', NULL, 'Basia Owen', NULL, '2025-06-24 16:25:53', 'Molestiae reprehende', 'Ut laboriosam offic', 'Quisquam aliquip adi', 21, 'Maxime illum do ill'),
(21, 'Vaughan Dixon', '0', NULL, 'Lani Rowland', NULL, '2025-06-24 16:33:13', 'Aliqua Eos illo lib', 'Quisquam aute aliqui', 'Dolore anim qui quo ', 42, 'Nam nulla laborum qu');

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
(18, 7, 27, NULL, 'book 1', '<p>material book 1</p>', '1', NULL, NULL, NULL, '', 'on', 'one', '74125'),
(23, 10, 29, NULL, 'teacher book 1', '<p>material going here and i am writing</p>', '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(24, 10, 29, 23, 'teacher book 1', '<p>1.1</p>', '1', 1, NULL, NULL, NULL, NULL, NULL, NULL),
(25, 12, 30, NULL, 'teacher book 1', '<p>futdtd rd</p>', '1', NULL, NULL, NULL, 'Choose..', 'on', 'Choose...', ''),
(26, 12, 30, 25, 'subfityf', '<p>gy</p>', '1', 1, NULL, NULL, 'Choose..', 'on', 'Choose...', ''),
(31, 13, 31, NULL, 'book 1', '<p>content&nbsp;<img alt=\"\" src=\"http://localhost/lms_project/LMS_project/uploads/ckeditor/17505993751891.png\" style=\"height:227px; width:400px\" /></p>\r\n', '1', NULL, NULL, NULL, 'one', 'on', 'one', '74125'),
(32, 0, 0, NULL, 'book 1', NULL, '1', NULL, NULL, NULL, 'two', NULL, NULL, '74125'),
(33, 0, 0, NULL, 'book 1', NULL, '2', NULL, NULL, NULL, 'two', NULL, NULL, '74125'),
(36, 13, 35, NULL, 'book 1.1', '<p>content&nbsp;</p>\r\n', '1', NULL, NULL, NULL, '', NULL, NULL, ''),
(38, 13, 31, 31, 'book 1.1', '<p>buciwuc x</p>\r\n', '1', 1, '1', NULL, 'two', 'on', 'two', '74127'),
(39, 13, 31, 36, 'book 2', '<p>conte uy sdc</p>\r\n', '2', NULL, NULL, NULL, '', 'on', 'one', '74129');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `blog_id` int(11) NOT NULL,
  `blog_title` varchar(255) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `comment` text NOT NULL,
  `status` enum('unposted','approved','posted') DEFAULT 'unposted',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `blog_id`, `blog_title`, `user_name`, `email`, `website`, `title`, `phone`, `comment`, `status`, `created_at`) VALUES
(1, 20, '', 'toxan', 'rezasoh@mailinator.com', NULL, 'Quaerat eum dolore r', '+1 (538) 381-2744', 'Doloremque consequat', 'posted', '2025-06-22 21:34:54'),
(2, 20, '', 'fuhomeku', 'kasinu@mailinator.com', NULL, 'Et ullamco aut esse', '+1 (709) 404-1709', 'Sit dolor similique ', 'approved', '2025-06-23 05:42:44'),
(4, 20, 'Getting Started with JavaScript', 'ryjacogano', 'tupoq@mailinator.com', NULL, 'Magni velit dolor l', '+1 (882) 733-8973', 'Sint magnam est hic ', 'unposted', '2025-06-23 06:29:38'),
(9, 20, 'Getting Started with JavaScript', 'koqagyzece', 'xaso@mailinator.com', NULL, 'Unde est corrupti ', '+1 (298) 932-5298', 'Ut sunt possimus e', 'unposted', '2025-06-23 06:41:47'),
(10, 15, 'Digital Marketing 101', 'fipymirabo', 'kyzurykir@mailinator.com', NULL, 'Minim assumenda enim', '+1 (364) 969-1302', 'Dolor animi dolorem', 'unposted', '2025-06-23 06:42:20'),
(12, 15, 'Digital Marketing 101', 'nowebelog', 'vywijap@mailinator.com', NULL, 'Ut in omnis optio v', '+1 (442) 901-9626', 'Aut duis cillum aut ', 'unposted', '2025-06-23 06:52:40'),
(13, 13, 'Top Interview Questions for Web Developers', 'noxyqoryc', 'picameryve@mailinator.com', NULL, 'Voluptate quo quas l', '+1 (767) 963-2881', 'Facere tempora simil', 'unposted', '2025-06-23 06:54:03'),
(14, 21, 'Eos cillum aliquid d', 'jadyg', 'kaza@mailinator.com', NULL, 'Corporis non laboris', '+1 (567) 569-1788', 'Consequuntur aute id', 'approved', '2025-06-23 09:40:12'),
(15, 21, 'Eos cillum aliquid d', 'kivizynapu', 'baloki@mailinator.com', NULL, 'Laborum Quis beatae', '+1 (518) 102-7151', 'Dolores eum rerum el', 'approved', '2025-06-23 09:56:25'),
(16, 17, 'Blog 1', 'jobadyk', 'zymolyrexy@mailinator.com', NULL, 'Eligendi ut consequa', '+1 (495) 241-8884', 'Deleniti placeat qu', 'unposted', '2025-06-23 11:34:09'),
(17, 23, 'Deserunt fugiat nih', 'ladiculo', 'juse@mailinator.com', NULL, 'Eaque cupiditate mag', '+1 (867) 191-1537', 'Consequatur sunt la', 'unposted', '2025-06-24 12:30:46'),
(18, 23, 'Deserunt fugiat nih', 'nixogah', 'wykupanytu@mailinator.com', NULL, 'Rerum placeat quisq', '+1 (191) 416-5288', 'Voluptatem exercitat', 'approved', '2025-06-24 12:41:04');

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
  `currency` varchar(10) DEFAULT 'USD',
  `course_trailer` longtext DEFAULT NULL,
  `key_highlights` longtext DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `deleted_at` varchar(20) DEFAULT NULL,
  `thumbnail_img` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `ending_date` datetime DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `meta_description` text DEFAULT NULL,
  `top_course` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `keywords`, `rating`, `total_lessons`, `last_updated`, `by_instructor`, `in_category`, `requirements`, `learnings`, `about_course`, `Content`, `selling_price`, `actual_price`, `currency`, `course_trailer`, `key_highlights`, `status`, `deleted_at`, `thumbnail_img`, `created_at`, `ending_date`, `meta_title`, `slug`, `meta_keywords`, `order`, `meta_description`, `top_course`) VALUES
(12, 'Et exercitationem ei', 'Consequat Qui moles', '0', NULL, '2025-06-22', '3', 'cat32', '<p>here come requiremens&nbsp;<img alt=\"\" src=\"http://localhost/lms_project/LMS_project/uploads/ckeditor/17506013842422.png\" style=\"height:129px; width:250px\" /></p>\r\n', '<p><img alt=\"\" src=\"http://localhost/lms_project/LMS_project/uploads/ckeditor/17505926055794.png\" style=\"height:82px; width:200px\" />&nbsp;<span style=\"color:#c0392b\">and this is very awesome things</span></p>\r\n', '<p><img alt=\"\" src=\"http://localhost/lms_project/LMS_project/uploads/ckeditor/17505926335989.png\" style=\"height:286px; width:500px\" /></p>\r\n', '', '277', '900', 'USD', 'Amet pariatur Proi', '[\"54.5 hours on-demand video\",\"3 articles\",\"Certificate of completion\",\"Lifetime access\",\"Access on mobile and TV\",\"Instructor Q&A Support\",\"Free preview available\",\"Discount offers available\",\"Multilingual subtitles\"]', 'active', NULL, 'et_exercitationem_ei.png', '2025-06-22 13:44:10', '2025-06-25 00:00:00', 'Officia ut earum des', 'Inventore rerum illu', 'Cupiditate est rati', 43, 'Impedit occaecat op', NULL),
(13, 'Ea qui adipisicing q', 'Repudiandae obcaecat', '0', NULL, '2025-06-24', '2', 'cat32', '<p><img alt=\"\" src=\"http://localhost/lms_project/LMS_project/uploads/ckeditor/17505963643324.png\" style=\"height:226px; width:400px\" /></p>\r\n', '<p style=\"text-align:justify\">tis ifieufiej lo wfeiwenfw iuoh w</p>\r\n', '<p>i8f ouewh fe</p>\r\n\r\n<table border=\"1\" cellpadding=\"1\" cellspacing=\"1\" style=\"width:500px\">\r\n	<tbody>\r\n		<tr>\r\n			<td>ucybuscs</td>\r\n			<td>&nbsp;ociusncun</td>\r\n		</tr>\r\n		<tr>\r\n			<td>micjsicisdoniduni</td>\r\n			<td>vtsinkcd</td>\r\n		</tr>\r\n		<tr>\r\n			<td>siucnisuns</td>\r\n			<td>osjd9cusdcnisduhcsiu</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n', '', '453', '751', 'USD', 'Assumenda est volupt', '[\"54.5 hours on-demand video\",\"3 articles\",\"Mobile access\",\"Lifetime access\",\"Quizzes and Assignments\",\"Student community access\",\"Free preview available\",\"Discount offers available\",\"30-day money-back guarantee\",\"Multilingual subtitles\"]', 'active', NULL, 'phijisne__w_cw.png', '2025-06-22 14:47:22', '2010-02-17 00:00:00', 'Quas voluptatem aut ', 'Nam aut delectus lo', 'Aspernatur doloremqu', 83, 'Non voluptas minus q', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `teacher_id` varchar(64) NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `document_type` varchar(64) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `certification_link` varchar(255) DEFAULT NULL,
  `uploaded_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `teacher_id`, `document_name`, `document_type`, `description`, `file_path`, `certification_link`, `uploaded_at`) VALUES
(2, '2022394', 'adher card', 'identification', '', NULL, NULL, '2025-06-22 20:41:38');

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
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `course_price` decimal(10,2) NOT NULL,
  `order_id` varchar(64) DEFAULT NULL,
  `payment_id` varchar(64) DEFAULT NULL,
  `processing_id` varchar(64) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `cart_created_at` datetime DEFAULT NULL,
  `last_status_change` datetime DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(64) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `course_id`, `course_name`, `course_price`, `order_id`, `payment_id`, `processing_id`, `status`, `cart_created_at`, `last_status_change`, `total_amount`, `payment_method`, `created_at`, `updated_at`) VALUES
(1, 1, 12, 'Et exercitationem ei', 277.00, 'ORD1750789040417', 'PAY1750789040217', 'PROC1750789040841', 1, '2025-06-24 20:16:27', '2025-06-24 20:17:20', 277.00, 'UPI', '2025-06-24 20:16:27', '2025-06-24 20:17:20'),
(3, 1, 13, 'Ea qui adipisicing q', 453.00, 'ORD1750789795461', 'PAY1750789795277', 'PROC1750789795924', 1, '2025-06-24 20:25:34', '2025-06-24 20:29:55', 453.00, 'UPI', '2025-06-24 20:25:34', '2025-06-24 20:29:55'),
(4, 1, 13, 'Ea qui adipisicing q', 453.00, 'ORD1750790018799', 'PAY1750790018209', 'PROC1750790018746', 1, '2025-06-24 20:33:01', '2025-06-24 20:33:38', 730.00, 'UPI', '2025-06-24 20:33:01', '2025-06-24 20:33:38'),
(5, 1, 12, 'Et exercitationem ei', 277.00, 'ORD1750790018799', 'PAY1750790018209', 'PROC1750790018746', 1, '2025-06-24 20:33:12', '2025-06-24 20:33:38', 730.00, 'UPI', '2025-06-24 20:33:12', '2025-06-24 20:33:38');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rating`
--

CREATE TABLE `rating` (
  `id` int(11) NOT NULL,
  `rating_title` varchar(255) DEFAULT NULL,
  `rated_to` varchar(255) DEFAULT NULL,
  `rated_by` varchar(255) DEFAULT NULL,
  `rated_to_id` varchar(255) DEFAULT NULL,
  `rated_by_id` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('string','integer','boolean','json') DEFAULT 'string',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'LMS System', 'string', 'Name of the LMS system', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(2, 'site_description', 'Learning Management System', 'string', 'Description of the LMS system', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(3, 'maintenance_mode', '0', 'boolean', 'Whether the site is in maintenance mode', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(4, 'registration_enabled', '1', 'boolean', 'Whether user registration is enabled', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(5, 'email_verification_required', '1', 'boolean', 'Whether email verification is required for new users', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(6, 'max_file_upload_size', '5242880', 'integer', 'Maximum file upload size in bytes (5MB)', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(7, 'allowed_file_types', 'jpg,jpeg,png,gif,pdf,doc,docx', 'string', 'Comma-separated list of allowed file types', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(8, 'session_timeout', '7200', 'integer', 'Session timeout in seconds', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(9, 'password_min_length', '8', 'integer', 'Minimum password length', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(10, 'password_require_special', '1', 'boolean', 'Whether passwords require special characters', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(11, 'two_factor_required', '0', 'boolean', 'Whether two-factor authentication is required for all users', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(12, 'backup_codes_count', '10', 'integer', 'Number of backup codes to generate', '2025-06-24 00:51:02', '2025-06-24 00:51:02'),
(13, 'backup_code_length', '8', 'integer', 'Length of backup codes', '2025-06-24 00:51:02', '2025-06-24 00:51:02');

-- --------------------------------------------------------

--
-- Table structure for table `smtp_settings`
--

CREATE TABLE `smtp_settings` (
  `id` int(11) NOT NULL,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_port` int(11) NOT NULL DEFAULT 587,
  `smtp_username` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_encryption` enum('tls','ssl','none') DEFAULT 'tls',
  `from_email` varchar(255) NOT NULL,
  `from_name` varchar(255) NOT NULL,
  `reply_to_email` varchar(255) DEFAULT NULL,
  `reply_to_name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `smtp_settings`
--

INSERT INTO `smtp_settings` (`id`, `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, `smtp_encryption`, `from_email`, `from_name`, `reply_to_email`, `reply_to_name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'smtp.gmail.com', 5871, 'paryag.bansal131@gmail.com', '741741', 'ssl', 'noreply@example.com', 'LMS System', 'othermail@gmail.com', 'someone', 1, '2025-06-24 00:51:02', '2025-06-23 22:18:42');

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
(1, 'Illo iure odit nemo ', 'Daryl', 'Mcdowell', 'zopog', '$2y$10$CdeRxFxs3MlAe7kGCxfTiOn.XIemZRwyfMnPgqvwuho0HSU80bJQu', '+1 (442) 773-2522', 'paryag.bansal131_student@gmail.com', '2006-11-17', 'Ipsam et nemo nesciu', 'Explicabo Neque vol', 'Nihil qui ab harum p', 'Voluptatem labore si', 'Sequi dolor reiciend', NULL, '2025-06-09 19:21:10', '2025-06-23 09:47:50', 'Facilis fuga Est it', 'Nisi sit debitis as', 'Sunt harum aliquam ', 'Vero cumque aliquid ', 'Labore at culpa ill', 'https://www.dasiqalocyjis.com.au', 'Totam maiores nostru');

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
  `status` enum('active','inactive','suspended','block') DEFAULT NULL,
  `marital_status` enum('married','unmarried','widow','divorced') DEFAULT NULL,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `best_instructor` varchar(150) DEFAULT NULL,
  `thumbnail_img` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `f_name`, `l_name`, `email`, `phone`, `current_addr`, `permanent_addr`, `profile_pic`, `linked_in_link`, `qualification`, `uploaded_resume`, `experience`, `rating`, `emergency_contact`, `reference_code`, `website`, `x_link`, `insta_link`, `github`, `description`, `achievements`, `specialties`, `status`, `marital_status`, `last_activity`, `teacher_id`, `username`, `password`, `subject_specialization`, `state`, `zip_code`, `dob`, `date_of_joining`, `designation`, `created_at`, `updated_at`, `best_instructor`, `thumbnail_img`) VALUES
(1, 'arun', 'jetli', 'dagek54337@evvgo.com', '8054030031', 'Purani Nabhi', 'Nabha', NULL, '', '', 'uploads/resumes/resume_jetli91_1749332683.pdf', '', '3', '7408521369', '10 years', 'https://paryagbansal131.xyz', '', NULL, '', 'this me ', 'trophies', 'php ', 'active', 'married', NULL, 'jetli91', 'arun.jetli', '$2y$10$bvpRPOlhPkc2omdNZGdD7eJfr1vBUDp7lV9oMFcN5jxxEBgGFwQAy', 'Coloud computing, ada, swimming', 'Punjab', NULL, '2025-02-10', '2025-06-23', 'Administrator', '2025-06-07 18:14:43', '2025-06-23 05:22:15', NULL, NULL),
(2, 'Paryag', 'Bansal', 'paryag.bansal131@gmail.com', '8054030031', 'nabhi, nabha', 'nabha', 'uploads/profile/teacher_394_1749363010.png', 'linked in ', '', NULL, '', '3', '7418529631', '12 years', 'https://paryagbansal131.xyz', 'x link here', 'instagrammmm.sccs', 'githubbifew', 'i am here and i want you to be there description', 'kam krna hh', 'maths', 'active', '', NULL, '394', 'paryag.bansal.131', '$2y$10$ub25kbUSf0PHcmhbSdavBOf5G1NSdkrazYQ3QDVkWdMhtPDeZ1Ifa', 'pp, php, java, python , engish', 'punjab', '147201', '2025-06-26', '2025-06-09', 'senior teacher', '2025-06-08 02:40:10', '2025-06-24 15:25:33', '1', NULL),
(3, 'Paryag', 'Bansal b', 'paryag.bansal131+teacher@gmail.com', '8054030031', 'Purani nabhi, Nabha, Patiala, 147201', 'Purani nabhi, Nabha, Patiala, 147201', 'uploads/profile/teacher_2022394_1749477794.png', 'https://lindedddd.innn', '10, 12, diploma', 'uploads/resumes/resume_2022394_1749477794.pdf', '1  ', '5', '9646800831', 'Pb131pb', 'https://paryagbansal131.xyz', 'https://twitter.pe ', NULL, '', 'Brief and deep study of myself is going on and new skill dvelopment ', 'attended tpc ', 'Good speaker, Good Guy', 'active', '', NULL, '2022/394', 'paryag.bansal', '$2y$10$yTXeopks9kCKmTZn6hQoKuhmvW9/qVTqYwrnZh0CekW39GVzKo7Qq', 'Don\'t, Know, till, now, but. finding', 'Punjab', NULL, '2006-11-17', '2022-08-08', 'Head Of department', '2025-06-09 10:33:14', '2025-06-24 11:57:05', NULL, NULL);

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
(3, 2022394, 'SUMPS', '102th', 'matric', '2025-06-01', '2025-06-30', 'A+', 'xcfvf'),
(4, 2022394, 'SUMPS', '12th', 'pplus 2', '2025-06-02', '2025-06-18', 'A+', ''),
(6, 0, 'Iure ex quam modi eu', 'Consequatur Qui id ', 'Ipsa rem illo minim', '2004-02-18', '1983-08-17', 'Est incididunt et ve', 'Esse possimus magna'),
(7, 0, 'Beatae sit natus nis', 'In nihil nesciunt o', 'Proident est vitae ', '2022-05-30', '1976-08-11', 'Perspiciatis id et ', 'Cum saepe aspernatur');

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
(4, 'jetli91', 'maths', 'thapar college'),
(20, 'jetli91', 'science', ''),
(21, 'jetli91', 'english', ''),
(22, 'jetli91', 'pubjabi', ''),
(23, 'jetli91', 'hindi', ''),
(39, '394', 'Php', '2025-06-24 17:24:54'),
(40, '394', 'science', '2025-06-24 17:24:54'),
(41, '394', 'english', '2025-06-24 17:24:54'),
(42, '394', 'pubjabi', '2025-06-24 17:24:54'),
(43, '394', 'hindi', '2025-06-24 17:24:54'),
(48, '2022394', 'science', '2025-06-24 17:25:52'),
(49, '2022394', 'science', '2025-06-24 17:25:52'),
(50, '2022394', 'english', '2025-06-24 17:25:52'),
(51, '2022394', 'pubjabi', '2025-06-24 17:25:52'),
(52, '2022/394', 'science', '2025-06-24 17:27:05'),
(53, '2022/394', 'science', '2025-06-24 17:27:05'),
(54, '2022/394', 'english', '2025-06-24 17:27:05'),
(55, '2022/394', 'pubjabi', '2025-06-24 17:27:05');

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
(3, 'jetli91', 'dhnc', NULL, NULL, NULL, NULL, NULL, 'Head', 'ful-time', 'nabha.cic', '2025-06-10', '2025-06-28', 'nah', 'reote', 'mknjbvgfcdxszaqweryuomk44bud ', 'headerrr', 'refer', '2025-06-09'),
(5, '2022394', 'heist planner', NULL, NULL, NULL, NULL, NULL, 'jailbreak1', NULL, 'jail breakers', '2025-06-01', '2025-06-05', 'pakistan', NULL, NULL, 'header fo rjail break', 'Referal', NULL),
(10, '2022394', 'Engineer', NULL, NULL, NULL, NULL, NULL, 'job1', NULL, 'companyy', '2025-07-10', '2025-07-12', 'pakistan', NULL, NULL, 'header fo rjail break', 'Referal', NULL),
(12, '394', 'heist planner', NULL, NULL, NULL, NULL, NULL, 'job1', NULL, 'companyy', '2025-06-26', '2025-07-10', 'pakistan', NULL, NULL, 'header fo rjail break', '2', NULL),
(13, '2022394', NULL, '1', 'naba', '2025-06-03', '2025-06-09', '', 'jobbreak1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, '2022394', 'Engineer', NULL, NULL, NULL, NULL, NULL, 'jobbreak1', NULL, 'jail breakers', '2025-06-17', '2047-08-29', 'pakistan', NULL, NULL, 'header fo rjail break', 'Referal', NULL),
(15, 'jetli91', NULL, '1', 'Aut aut nisi velit l', '1986-08-22', '2004-03-10', 'Quam rerum dolore ex', 'Nemo quia non ut qui', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 'jetli91', 'Est quis vero offici', NULL, NULL, NULL, NULL, NULL, 'Illo reprehenderit m', NULL, 'Webster Gallagher LLC', '2010-06-22', '2022-11-16', 'Omnis consectetur do', NULL, NULL, 'Eius blanditiis accu', 'How you got that job', NULL),
(18, '394', NULL, '1', 'Sit proident proide', '2000-10-03', '1983-01-24', 'Minus fugiat incidu', 'Autem unde velit dol', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_reviews`
--

CREATE TABLE `teacher_reviews` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `reviewer_name` varchar(100) NOT NULL,
  `reviewer_email` varchar(100) DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT 5.0,
  `comment` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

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
(27, 7, 'zcddd ad mater ', 1),
(28, 9, 'nerual network in deeep see', 1),
(29, 10, 'teacher course topic 1', 1),
(30, 12, 'corse topic 1', 1),
(31, 13, 'course 2 topic 1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `two_factor_auth`
--

CREATE TABLE `two_factor_auth` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('admin','teacher','student') NOT NULL,
  `is_enabled` tinyint(1) DEFAULT 0,
  `last_used` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `two_factor_auth`
--

INSERT INTO `two_factor_auth` (`id`, `user_id`, `user_type`, `is_enabled`, `last_used`, `created_at`, `updated_at`) VALUES
(1, 7, 'admin', 1, NULL, '2025-06-24 00:51:02', '2025-06-24 08:24:22');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Indexes for table `backup_codes`
--
ALTER TABLE `backup_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_code` (`user_id`,`user_type`,`code`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `chapters`
--
ALTER TABLE `chapters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_chapter_id` (`parent_chapter_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_id` (`blog_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `login_log`
--
ALTER TABLE `login_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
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
-- Indexes for table `teacher_reviews`
--
ALTER TABLE `teacher_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `topic`
--
ALTER TABLE `topic`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `two_factor_auth`
--
ALTER TABLE `two_factor_auth`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_auth` (`user_id`,`user_type`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `backup_codes`
--
ALTER TABLE `backup_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `chapters`
--
ALTER TABLE `chapters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login_log`
--
ALTER TABLE `login_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rating`
--
ALTER TABLE `rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `smtp_settings`
--
ALTER TABLE `smtp_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `super_admin`
--
ALTER TABLE `super_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teachers_qualifications`
--
ALTER TABLE `teachers_qualifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `teachers_skills`
--
ALTER TABLE `teachers_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `teacher_experiance`
--
ALTER TABLE `teacher_experiance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `teacher_reviews`
--
ALTER TABLE `teacher_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `topic`
--
ALTER TABLE `topic`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `two_factor_auth`
--
ALTER TABLE `two_factor_auth`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_reviews`
--
ALTER TABLE `teacher_reviews`
  ADD CONSTRAINT `teacher_reviews_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
