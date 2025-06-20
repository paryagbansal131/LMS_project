-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2025 at 10:33 AM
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
  `what_you_learn` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `blog_title`, `upload_date`, `uploaded_by`, `about`, `requirements`, `category`, `comments`, `what_you_learn`) VALUES
(1, 'Mastering HTML Basics', '2025-06-01', 'Amit Sharma', 'This comprehensive blog introduces the foundational building blocks of the web — HTML. It covers essential tags, structure, formatting techniques, and practical examples to help readers build web pages from scratch. Beginners can expect a smooth learning curve with simple explanations and demos.', 'Basic understanding of computers, any modern web browser, and a willingness to experiment with code. No prior coding experience is required.', 'Web Development', '3', 'By the end of this blog, you will be able to structure a full webpage using HTML5, apply semantic tags properly, and validate your HTML using best practices and tools.'),
(3, 'Getting Started with JavaScript', '2025-06-03', 'Rahul Mehta', 'Dive into the core programming language of the web. This blog covers JavaScript syntax, variables, data types, functions, loops, and basic DOM manipulation. Real-world code examples are included to help you build interactivity on web pages.', 'Basic HTML and CSS knowledge, code editor, and a browser with developer tools.', 'Web Development', '5', 'Learn how to write JavaScript functions, handle events, modify the DOM, and create simple interactive features like form validation and content toggling.'),
(4, 'Top 10 Python Projects for Beginners', '2025-06-04', 'Sneha Rao', 'This post outlines 10 exciting Python projects that can help beginners move from theory to hands-on experience. Each project focuses on practical skills such as file handling, API usage, and GUI development.', 'Python installed, basic syntax understanding, willingness to work on mini-projects and debug errors independently.', 'Programming', '7', 'You will build a calculator, to-do list, number guessing game, weather app using API, and gain experience with libraries like Tkinter and Requests.'),
(5, 'UI/UX Trends in 2025', '2025-06-05', 'Neha Singh', 'Explore the evolving world of UI/UX design with a forecast into 2025 trends. This blog covers neumorphism, voice-enabled interfaces, micro-interactions, and AI-assisted design tools.', 'A basic understanding of design tools like Figma or Adobe XD and an interest in visual storytelling and usability.', 'Designing', '4', 'You will learn about cutting-edge trends, designing for accessibility, and practical tips to enhance user engagement through better interfaces.'),
(6, 'Build Your First Android App', '2025-06-06', 'Vikas Kumar', 'This beginner guide introduces mobile development using Android Studio. Readers will build a simple note-taking app while learning the Android activity lifecycle, layout creation, and data persistence.', 'Android Studio installed, basic programming skills (preferably in Java or Kotlin), and a smartphone for testing.', 'App Development', '6', 'You will learn how to create Android layouts, write Kotlin code, use RecyclerViews, and understand how to launch and debug your app.'),
(7, 'Understanding Git & GitHub', '2025-06-07', 'Divya Gupta', 'Version control is essential in modern development. This blog explains how to use Git for tracking code changes and GitHub for collaboration. Real-life examples demonstrate how branches, pull requests, and merges work.', 'Git installed, GitHub account, command-line familiarity, and access to a sample repository.', 'DevOps', '3', 'You will be able to commit code, manage branches, resolve merge conflicts, and contribute to open-source projects using pull requests.'),
(8, 'SEO for Beginners: Rank Your Website', '2025-06-08', 'Ravi Kapoor', 'SEO can make or break your website. This article explains the basics of SEO, from keyword research to on-page optimization, backlinks, and how to use Google tools effectively.', 'A website or blog, basic writing skills, access to tools like Google Search Console, and keyword planners.', 'Marketing', '5', 'Learn to analyze site structure, improve page load speed, write SEO-friendly content, and track keyword rankings.'),
(9, 'Creating REST APIs with PHP', '2025-06-09', 'Anjali Mishra', 'REST APIs are the backbone of modern web applications. This blog shows how to create a RESTful API using PHP and MySQL with routing, JSON response formatting, and token-based authentication.', 'XAMPP/LAMP setup, PHP and MySQL installed, Postman or API testing tool, and understanding of CRUD operations.', 'Backend Development', '4', 'You will build API endpoints, return JSON responses, validate user input, and apply authentication logic.'),
(10, 'Freelancing as a Developer', '2025-06-10', 'Saurabh Yadav', 'The gig economy is booming, and developers are in demand. This post outlines how to start freelancing, where to find clients, and how to handle payments and client relationships professionally.', 'Basic portfolio site, internet access, PayPal or UPI payment setup, and confidence to communicate with clients.', 'Business', '6', 'You will learn to market your services, write proposals, negotiate contracts, and build long-term client relationships.'),
(11, 'Introduction to Cloud Computing', '2025-06-11', 'Amit Sharma', 'An introductory blog covering cloud service models, providers, and use-cases. It breaks down complex concepts into beginner-friendly explanations.', 'Internet connection, curiosity about cloud platforms, and some familiarity with basic IT infrastructure.', 'Cloud Computing', '2', 'You will understand the difference between SaaS, PaaS, and IaaS, and explore real-world examples from AWS, Azure, and GCP.'),
(12, 'How to Use Canva for Content Creation', '2025-06-12', 'Priya Verma', 'A beginner’s tutorial to create stunning visual content using Canva. Covers templates, brand kits, and export formats for social media and marketing.', 'A free Canva account, images or logos you may want to upload, and creative ideas for your brand.', 'Designing', '3', 'You will learn to use drag-and-drop tools, collaborate with teams, and create videos, posters, and infographics.'),
(13, 'Top Interview Questions for Web Developers', '2025-06-13', 'Rahul Mehta', 'This post compiles frequently asked interview questions categorized into HTML, CSS, JS, PHP, and MySQL. It also gives sample answers and coding tasks.', 'A resume, basic preparation, experience in web development tools, and understanding of MVC architecture.', 'Career Prep', '4', 'You will review conceptual questions, code samples, and behavioral answers to boost your interview performance.'),
(14, 'Database Normalization Explained', '2025-06-14', 'Divya Gupta', 'This blog post explains database normalization with examples and diagrams. It helps developers understand how to avoid redundancy and maintain data integrity.', 'MySQL or PostgreSQL setup, access to ER modeling tools, and basic DBMS knowledge.', 'Database Systems', '3', 'You will learn how to apply 1NF, 2NF, and 3NF rules, identify repeating groups, and restructure poorly designed schemas.'),
(15, 'Digital Marketing 101', '2025-06-15', 'Sneha Rao', 'A complete beginner guide to digital marketing, including social media strategies, email marketing, PPC, and Google Analytics setup.', 'Email address, basic Excel knowledge, Canva for design, and internet access.', 'Marketing', '5', 'You will learn to create customer personas, set marketing goals, schedule content, and track conversion metrics effectively.'),
(16, 'blog title', '2025-06-12', 'Paryag Bansal', 'cssdcss sd', 's ds d ', 'cs', 'sdsd', 'svdv');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
