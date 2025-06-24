<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'AdminController';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


// Authentication Routes
$route['login'] = 'AuthController/index';
$route['index'] = 'AuthController/index';
$route['two_factor'] = 'AuthController/two_factor';

$route['logout'] = 'AuthController/logout';

$route['Super_auth'] = 'Super_admin_authController/index';
$route['Admin_auth'] = 'Admin_authController/index';
$route['Teacher_auth'] = 'Teacher_authController/index';
$route['Student_auth'] = 'Student_authController/index';


$route['Student_auth'] = 'Student_authController/index';


// Super Admin Routes
$route['super_admin'] = 'Super_adminController/index';
$route['super_admin_dashboard'] = 'Super_adminController/index';
$route['courses_super_admin'] = 'Super_adminController/courses';
$route['users_instructor_super_admin'] = 'Super_adminController/users_teacher';
$route['users_student_super_admin'] = 'Super_adminController/users_students';
$route['profile_manage_super_admin'] = 'Super_adminController/profile_manage_super_admin';
$route['report_analytics_super_admin'] = 'Super_adminController/analytics';
$route['live_classes_super_admin'] = 'Super_adminController/live_classes';
$route['manage_admin'] = 'Super_adminController/Manage_admins';
$route['password_reset_super_admin'] = 'Super_adminController/password_reset';
$route['message_super_admin'] = 'Super_adminController/password_reset';
$route['pass_reset_super_admin'] = 'Super_adminController/password_reset';
$route['password_reset_super_admin'] = 'Super_adminController/password_reset';
$route['create_courses_super_admin'] = 'Super_adminController/create_courses';
$route['edit_courses_super_admin'] = 'Super_adminController/edit_courses';
$route['site_settings_super_admin'] = 'Super_adminController/site_settings';
$route['course_overview_super_admin'] = 'Super_adminController/course_overview';
$route['course_checkout_super_admin'] = 'Super_adminController/course_checkout_payments';
$route['permissions_super_admin'] = 'Super_adminController/permissions';
$route['permissions_successful_super_admin'] = 'Super_adminController/permissions_successful';
$route['message_super_admin'] = 'Super_adminController/message';
$route['earnings_super_admin'] = 'Super_adminController/earnings';



// Admin
$route['admin'] = 'AdminController/index';
$route['admin_dashboard'] = 'AdminController/index';

// admin handelin teacher route
$route['users_instructor_admin'] = 'AdminController/view_teachers';
$route['view_instructor_admin/(:any)'] = 'AdminController/instructor_overwiew/$1';
$route['instructor_experience_admin/(:any)'] = 'AdminController/instructor_experience/$1';
$route['delete_experience_admin/(:any)'] = 'AdminController/delete_teacher_experience/$1';
// $route['users_instructor_admin'] = 'AdminController/users_teacher';
$route['edit_teacher_admin/(:any)'] = 'AdminController/edit_teacher_admin/$1';
$route['add_teacher_admin'] = 'AdminController/profile_teacher';
$route['teacher_review_approvals'] = 'AdminController/teacher_review_approvals';

// blogs admin controller 
$route['blogs_admin'] = 'BlogController/index';
$route['blog/(:num)'] = 'BlogController/view/$1';
$route['create_blog_admin'] = 'BlogController/create';
$route['blog_edit_admin/(:num)'] = 'BlogController/edit/$1';
$route['blog_delete_admin/(:num)'] = 'BlogController/delete/$1';

// course admin routes
$route['course_checkout_admin'] = 'AdminController/course_checkout_payments';
/* $route['create_courses2_admin'] = 'AdminController/create_courses2';
$route['course_overview_admin'] = 'AdminController/course_overview'; */
$route['create_courses_admin'] = 'AdminController/create_courses';
$route['edit_courses_admin'] = 'AdminController/edit_courses';
// permissions admin controller
$route['permissions_admin'] = 'AdminController/permissions';
$route['permissions_successful_admin'] = 'AdminController/permissions_successful';
$route['message_admin'] = 'AdminController/message';
$route['earnings_admin'] = 'AdminController/earnings';
// other routes admin
$route['see_courses_admin'] = 'AdminController/courses';
$route['site_settings'] = 'AdminController/site_settings';
$route['users_student_admin'] = 'AdminController/users_students';
$route['profile_manage_admin'] = 'AdminController/profile_manage_admin';
$route['report_analytics_admin'] = 'AdminController/analytics';
$route['live_classes_admin'] = 'AdminController/live_classes';
$route['password_reset_admin'] = 'AdminController/password_reset';
$route['message_admin'] = 'AdminController/password_reset';
$route['pass_reset_admin'] = 'AdminController/password_reset';
$route['password_reset_admin'] = 'AdminController/password_reset';
// admin user student management
$route['user_manage_student'] = 'AdminController/user_manage_student';
$route['edit_student_admin/(:any)'] = 'AdminController/edit_student/$1';
$route['admin/block_student/(:num)'] = 'AdminController/block_student/$1';
$route['admin/student_overview_admin/(:num)'] = 'AdminController/student_overview_admin/$1';
$route['AdminController/update_student/(:num)'] = 'AdminController/update_student/$1';



// Instructor Routes
$route['Instructor'] = 'InstructorController/index';
$route['Instructor_dashboard'] = 'InstructorController/index';
$route['courses_Instructor'] = 'InstructorController/courses';
$route['users_student_Instructor'] = 'InstructorController/users_students';
$route['profile_manage_Instructor'] = 'InstructorController/profile_manage_instructor';
$route['report_analytics_Instructor'] = 'InstructorController/analytics';
$route['live_classes_Instructor'] = 'InstructorController/live_classes';
$route['message_Instructor'] = 'InstructorController/message';
$route['pass_reset_Instructor'] = 'InstructorController/password_reset';
$route['create_courses_Instructor'] = 'InstructorController/create_courses';
$route['edit_courses_Instructor'] = 'InstructorController/edit_courses';
$route['course_overview_Instructor'] = 'InstructorController/course_overview';
$route['course_checkout_Instructor'] = 'InstructorController/course_checkout_payments';
$route['message_Instructor'] = 'InstructorController/message';
$route['earnings_Instructor'] = 'InstructorController/earnings';



// Student Routes
$route['student'] = 'StudentController/index';
$route['student_dashboard'] = 'StudentController/index';
$route['courses_student'] = 'StudentController/courses';
$route['courses2_student'] = 'StudentController/courses2';
$route['course_overview_student'] = 'StudentController/course_overview';
$route['course_checkout_student'] = 'StudentController/course_checkout_payments';
$route['live_classes_student'] = 'StudentController/live_classes';
$route['pass_reset_student'] = 'StudentController/password_reset';
$route['message_student'] = 'StudentController/message';
$route['certificates_student'] = 'StudentController/certificates';
$route['support_student'] = 'StudentController/support';
$route['profile_manage_student'] = 'StudentController/profile_manage_student';


// course controller for handeling the courses
$route['create_course_a'] = 'CourseController/index';
$route['courses_admin'] = 'CourseController/list_all';
$route['courses_inactive_admin'] = 'CourseController/list_inactive';
$route['course_overview_admin'] = 'CourseController/course_overview';
$route['book_material_admin/(:num)'] = 'CourseController/book_material/$1';
$route['list_chapters/(:num)'] = 'CourseController/list_chapters/$1';
$route['edit_chapter/(:num)'] = 'CourseController/edit_chapter/$1';
$route['edit_course/(:num)'] = 'CourseController/edit/$1';
$route['delete_chapter/(:num)'] = 'CourseController/delete_chapter/$1';
$route['add_topic_admin/(:num)'] = 'CourseController/add_topic/$1';
$route['add_material_admin/(:num)'] = 'CourseController/add_material/$1';
// $route['edit_topics_admin/(:num)'] = 'CourseController/edit_topic/$1';
$route['delete_topic_admin/(:num)'] = 'CourseController/delete_topic/$1';

// categories page
$route['categories'] = 'CategoryController/index';
$route['category_icon'] = 'CategoryController/category_icon';
$route['create_category'] = 'CategoryController/create';
$route['update_category/(:num)'] = 'CategoryController/update/$1';
$route['delete_category/(:num)'] = 'CategoryController/delete/$1';

// Course Approval and Pending Approval Overview (Admin)
$route['course_approval_admin'] = 'CourseController/course_approval';
$route['approve_course_admin/(:num)'] = 'CourseController/approve_course/$1';
$route['reject_course_admin/(:num)'] = 'CourseController/reject_course/$1';
$route['course_overview_pending_approval_admin/(:num)'] = 'CourseController/course_overview_pending_approval/$1';

// Instructor CRUD for Courses (using CourseController for logic)
$route['instructor/courses'] = 'CourseController/list_instructor';
$route['instructor/create_course'] = 'CourseController/create_instructor';
$route['instructor/edit_course/(:num)'] = 'CourseController/edit_instructor/$1';
$route['instructor/delete_course/(:num)'] = 'CourseController/delete_instructor/$1';
$route['instructor/course_overview/(:num)'] = 'CourseController/course_overview_instructor/$1';


/* CKEditor Routes */
$route['ckeditor/file-upload'] = 'CKEditor/file_upload';