<!doctype html>
<html lang="en" data-layout="horizontal" data-layout-style="detached" data-sidebar="light" data-topbar="dark"
    data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>Dashboard | TPC - Teacher Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?=base_url()?>assets/images/favicon.jpg">

    <!-- jsvectormap css -->
    <link href="<?=base_url()?>assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />

    <!--Swiper slider css-->
    <link href="<?=base_url()?>assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css" />

    <!-- Layout config Js -->
    <script src="<?=base_url()?>assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="<?=base_url()?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?=base_url()?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?=base_url()?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?=base_url()?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />
    <style>
        .dropzone {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            min-height: 200px;
            border: 2px dashed #ccc;
            padding: 20px;
        }
        .form-icon {
            position: relative;
        }
        .form-control-icon {
            padding-left: 2.5rem !important;
        }
        .form-icon i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #878a99;
        }
        .form-icon textarea.form-control-icon {
            padding-top: 1.5rem !important;
        }
        .form-icon i.textarea-icon {
            top: 25px;
        }
        .teacher-id {
        color: #695EEF;
        font-weight: 500;
    }
    </style>
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">

    <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="<?=base_url()?>teacher" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="<?=base_url()?>assets/images/logo-sm.png" alt="LOGO" height="50">
                                </span>
                            </a>

                            <a href="<?=base_url()?>teacher" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="<?=base_url()?>assets/images/logo-sm.png" alt="" height="50">
                                </span>
                                <span class="logo-lg">
                                    <img src="<?=base_url()?>assets/images/favicon.jpg" alt="" height="50">
                                </span>
                            </a>
                        </div>
                        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>
                        
                    </div>

                    <div class="d-flex align-items-center">

                        <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown" data-role="<?= isset($role) ? $role : '' ?>" data-userid="<?= isset($teacher->id) ? $teacher->id : (isset($teacher_id) ? $teacher_id : '') ?>">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                                id="page-header-notifications-dropdown" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                                <i class='bx bx-bell fs-22'></i>
                                <?php if (!empty($Notifications)): ?>
                                    <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">
                                        <?= count($Notifications) ?>
                                        <span class="visually-hidden">Messages</span>
                                    </span>
                                <?php endif; ?>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-notifications-dropdown">
                                <div class="dropdown-head bg-primary bg-pattern rounded-top">
                                    <div class="p-3">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h6 class="m-0 fs-16 fw-semibold text-white"> Notifications </h6>
                                            </div>
                                            <div class="col-auto dropdown-tabs">
                                                <span class="badge bg-light-subtle text-body fs-13"><?= count($Notifications) ?> New</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="py-2 ps-2" id="all-noti-tab" role="tabpanel">
                                    <div data-simplebar style="max-height: 300px;" class="pe-2">
                                        <?php if (!empty($Notifications)): ?>
                                            <?php foreach ($Notifications as $notification): ?>
                                                <div class="text-reset notification-item d-block dropdown-item position-relative">
                                                    <div class="d-flex">
                                                        <div class="avatar-xs me-3 flex-shrink-0">
                                                            <span class="avatar-title bg-info-subtle text-info rounded-circle fs-16">
                                                                <i class="bx bx-bell"></i>
                                                            </span>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <h6 class="mt-0 mb-2 lh-base"><?= htmlspecialchars($notification->message) ?></h6>
                                                            <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                                <span><i class="mdi mdi-clock-outline"></i>
                                                                    <?= date("d M Y, h:i A", strtotime($notification->created_at)) ?>
                                                                </span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="text-center p-3">
                                                <em>No new notifications</em>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <?php 
                                    $profile_image = isset($teacher->profile_image) && !empty($teacher->profile_image) 
                                        ? base_url() . $teacher->profile_image 
                                        : base_url() . 'assets/images/users/avatar-1.jpg';
                                    ?>
                                    <img class="rounded-circle header-profile-user avatar-sm"
                                        src="<?php echo $profile_image; ?>" alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text"><?php echo isset($teacher->username) ? $teacher->username : (isset($username) ? $username : 'Teacher'); ?></span>
                                        <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text"><?php echo isset($teacher->designation) ? $teacher->designation : 'Teacher'; ?></span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome <?php echo isset($teacher->f_name) ? $teacher->f_name : (isset($username) ? $username : 'Teacher'); ?>!</h6>
                                <a class="dropdown-item" href="<?=base_url()?>profile_setting_teacher"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Profile</span></a>
                                <a class="dropdown-item" href="<?=base_url()?>pass_reset_teacher"><i
                                        class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Reset Password</span></a>
                                <a class="dropdown-item" href="<?=base_url()?>logout"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>


    <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="<?=base_url()?>teacher" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="<?=base_url()?>assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="<?=base_url()?>assets/images/favicon.jpg" alt="" height="17">
                    </span>
                </a>
                <!-- Light Logo-->
                    <a href="<?=base_url()?>teacher" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="<?=base_url()?>assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="<?=base_url()?>assets/images/thapar-logo.png" alt="" height="50">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?=base_url()?>teacher">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                        
            
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?=base_url()?>student_registration_teacher">
                                <i class="ri-user-add-line"></i> <span data-key="t-stu-register">Student Registration</span>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?=base_url()?>syllabus_teacher">
                                <i class="ri-book-2-line"></i> <span data-key="t-subject">Subject</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?=base_url()?>query_feedback_show_teacher">
                                <i class="ri-book-2-line"></i> <span data-key="t-subject">Queries and Feedback</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle menu-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-briefcase-2-line"></i> <span data-key="t-more">More</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?=base_url()?>time_table_teacher"><i class="ri-time-line me-2"></i>Time Table</a></li>
                               
                                <li><a class="dropdown-item" href="<?=base_url()?>edit_syllabus_teacher"><i class="ri-book-2-line me-2"></i>Edit Syllabus</a></li>
                                
                                <li><a class="dropdown-item" href="<?=base_url()?>mst_teacher"><i class="ri-file-chart-line me-2"></i>MST's</a></li>
                     
                                <li><a class="dropdown-item" href="<?=base_url()?>assignments_teacher"><i class="ri-task-line me-2"></i>Assignments</a></li>
                       
                                <li><a class="dropdown-item" href="<?=base_url()?>results_teacher"><i class="ri-medal-line me-2"></i>Results</a></li>
                        
                            </ul>
                        </li>

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- Navbar responsive toggle for mobile view -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mb-2 mb-lg-0 d-lg-none">
                <li class="nav-item">
                    <a class="nav-link" href="<?=base_url()?>teacher">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=base_url()?>student_registration_teacher">Student Registration</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=base_url()?>syllabus_teacher">Syllabus</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=base_url()?>time_table_teacher">Time Table</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=base_url()?>results_teacher">Results</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=base_url()?>mst_teacher">MSTs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=base_url()?>assignments_teacher">Assignments</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
    // Set global JS variables from PHP
    window.currentUserRole = "<?= isset($role) ? $role : '' ?>";
    window.currentUserId = "<?= isset($teacher->id) ? $teacher->id : (isset($teacher_id) ? $teacher_id : '') ?>";
    var baseUrl = "<?= base_url() ?>";

    document.addEventListener("DOMContentLoaded", function () {
        const dropdown = document.getElementById("notificationDropdown");
        const userRole = window.currentUserRole || dropdown.getAttribute('data-role');
        const userId = window.currentUserId || dropdown.getAttribute('data-userid');
        let lastSeenUpdated = false;

        // Listen for clicks inside the dropdown only on .notification-item
        dropdown.addEventListener("click", function (event) {
            if (!event.target.closest(".notification-item")) return;

            if (lastSeenUpdated || !userRole || !userId) return;

            const xhr = new XMLHttpRequest();
            xhr.open("POST", baseUrl + "NotificationController/update_last_seen_ajax", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    lastSeenUpdated = true;

                    // Hide red badge bubble
                    const badge = dropdown.querySelector(".topbar-badge");
                    if (badge) badge.style.display = "none";

                    // Update "X New" badge text to 0
                    const countBadge = dropdown.querySelector(".dropdown-tabs .badge");
                    if (countBadge) countBadge.textContent = "0 New";
                }
            };

            xhr.send(`role=${encodeURIComponent(userRole)}&user_id=${encodeURIComponent(userId)}`);
        });
    });
</script>
