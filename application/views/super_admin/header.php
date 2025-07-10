<!doctype html>
<html lang="en" data-layout="horizontal" data-layout-style="" data-layout-position="fixed" data-topbar="dark">

<head>

    <meta charset="utf-8" />
    <title>Dashboard | super_admin Dashboard </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose super_admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url() ?>assets/images/favicon.ico">

    <!-- jsvectormap css -->
    <link href="<?= base_url() ?>assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />

    <!-- gridjs css -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/libs/gridjs/theme/mermaid.min.css">

    <!--Swiper slider css-->
    <link href="<?= base_url() ?>assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css" />
    <!-- glightbox css -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/libs/glightbox/css/glightbox.min.css">
    <!-- Layout config Js -->
    <script src="<?= base_url() ?>assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="<?= base_url() ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url() ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url() ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?= base_url() ?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />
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
                            <a href="<?= base_url() ?>super_admin" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="<?= base_url() ?>assets/images/logo-sm.png" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="<?= base_url() ?>assets/images/logo-dark.png" alt="" height="17">
                                </span>
                            </a>

                            <a href="<?= base_url() ?>super_admin" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="<?= base_url() ?>assets/images/logo-sm.png" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="<?= base_url() ?>assets/images/logo-light.png" alt="" height="17">
                                </span>
                            </a>
                        </div>

                        <button type="button"
                            class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                            id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>

                    </div>

                    <div class="d-flex align-items-center">

                        <!-- user image  -->
                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user"
                                        src="<?= base_url() ?>assets/images/users/avatar-1.jpg" alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-semibold user-name-text"><?php echo isset($super_admin->username) ? $super_admin->username : (isset($username) ? $username : 'super_admin'); ?></span>
                                        <span class="d-none d-xl-block ms-1 fs-13 user-name-sub-text"><?php echo $role;?></span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome <?php echo $f_name; ?></h6>
                                <a class="dropdown-item" href="<?= base_url() ?>profile_manage_super_admin"><i
                                        class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle">Profile</span></a>
                                <a class="dropdown-item" href="<?= base_url() ?>message_super_admin"><i
                                        class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Messages</span></a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?= base_url() ?>logout"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>


        <!-- removeNotificationModal -->
        <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="NotificationModalbtn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mt-2 text-center">
                            <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                            <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                <h4>Are you sure ?</h4>
                                <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                            <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete
                                It!</button>
                        </div>
                    </div>

                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">

            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        <li class="nav-item">
                            <a class="nav-link " href="<?= base_url() ?>super_admin" role="button" aria-expanded="false"
                                aria-controls="sidebarDashboards">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>

                            </a>
                        </li> <!-- end Dashboard  -->

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?= base_url() ?>courses_admin" role="button"
                                aria-expanded="false" aria-controls="sidebarCourses">
                                <i class="ri-apps-2-line"></i> <span data-key="t-apps">Courses</span>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?= base_url() ?>manage_admin" role="button"
                                aria-expanded="false" aria-controls="sidebarUsers">
                                <i class="ri-account-circle-line"></i>Users
                            </a>
                            
                        </li>

                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="< ?= base_url() ?>report_analytics_super_admin" role="button"
                                aria-expanded="false" aria-controls="sidebarAuth">
                                <i class="ri-file-list-3-line"></i> <span data-key="t-authentication">Reports and
                                    Analytics</span>
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?= base_url() ?>site_settings_super_admin" role="button"
                                aria-expanded="false" aria-controls="sidebarAuth">
                                <i class="ri-file-list-3-line"></i> <span data-key="t-authentication">Site Settings</span>
                            </a>
                        </li>

                        <li class="menu-title"><i class="ri-more-fill"></i> <span
                                data-key="t-components">Components</span></li>

                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarSiteSettings" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarSiteSettings">
                                <i class="ri-pages-line"></i> <span data-key="t-multi-level">More Settings</span>
                             </a>
                            <div class="collapse menu-dropdown" id="sidebarSiteSettings">
                                <ul class="nav nav-sm flex-column">
                                   
                                    <li class="nav-item">
                                        <a href="< ?= base_url() ?>permissions_super_admin" class="nav-link"
                                            data-key="t-level-1.1"> Permissions </a>
                                    </li>
                                    <li>
                                        <a href="< ?= base_url() ?>permissions_successful_super_admin" class="nav-link"
                                            data-key="t-level-1.2"> Successful </a>
                                    </li>
                                </ul>
                        </li> -->

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?= base_url() ?>features" role="button"
                                aria-expanded="false" aria-controls="sidebarEarnings">
                                <i class=" ri-auction-line"></i> <span data-key="t-pages">Features settings</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?= base_url() ?>roles" d role="button"
                                aria-expanded="false" aria-controls="sidebarLiveClasses">
                                <i class="ri-stack-line"></i> <span data-key="t-advance-ui">Role management</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="<?= base_url() ?>access_codes_admin" d role="button"
                                aria-expanded="false" aria-controls="sidebarLiveClasses">
                                <i class="ri-admin-line"></i> <span data-key="t-advance-ui">Access Codes Admin</span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
           
            </div>
            <!-- Sidebar -->
        </div>

        <div class="sidebar-background"></div>
    </div>
    <!-- Left Sidebar End -->
    <!-- Vertical Overlay-->
    <div class="vertical-overlay"></div>