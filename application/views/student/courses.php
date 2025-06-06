<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h3 class="mb-sm-0">Courses</h3>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Student</a></li>
                                <li class="breadcrumb-item active">Courses</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <!-- Add New -->
            <div class="row g-4 mb-3">
                <div class="col-sm-auto">
                    <div>
                       <button type="button" class="btn btn-success w-lg" disabled>New Courses</button>
                    </div>
                </div>
                <!-- Search bar -->
                <div class="col-sm">
                    <div class="d-flex justify-content-sm-end gap-2">
                        <div class="search-box ms-2">
                            <input type="text" class="form-control" placeholder="Search...">
                            <i class="ri-search-line search-icon"></i>
                        </div>

                        <select class="form-control w-md" data-choices data-choices-search-false>
                            <option value="All">All</option>
                            <option value="Today">Today</option>
                            <option value="Yesterday" selected>Yesterday</option>
                            <option value="Last 7 Days">Last 7 Days</option>
                            <option value="Last 30 Days">Last 30 Days</option>
                            <option value="This Month">This Month</option>
                            <option value="Last Year">Last Year</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- ELements for show -->
            <div class="row">
                <!-- Item 1 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 3hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-warning-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/slack.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Slack brand logo design</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Brand logo
                                            design for a velzon student.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                18/42</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="34"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 34%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Darline Williams">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-2.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 10 Jul, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 2 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 08 May</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">

                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-danger-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dribbble.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Redesign - Landing page</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Resign a landing page
                                            design. as per abc minimal design.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                22/56</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="54"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 54%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Brent Gonzalez">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-3.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Sylvia Wright">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-secondary">
                                                    S
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Ellen Smith">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-4.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 18 May, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 3 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 2hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-success-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/mail_chimp.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Chat Application</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Chat
                                            application for business messaging needs. Collaborate efficiently
                                            with secure direct messages and group chats.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                14/20</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 65%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Jeffrey Salazar">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-5.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mark Williams">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-warning">
                                                    M
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 21 Feb, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- Item 4 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 21 Jun</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-info-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dropbox.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Project App</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a project
                                            application for a project management and task management.</p>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                20/34</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="78"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 78%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Kristin Turpin">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-info">
                                                    K
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mary Leavitt">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-danger">
                                                    M
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 03 Aug, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
            <!-- ELements for show -->
            <div class="row">
                <!-- Item 1 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 3hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-warning-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/slack.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Slack brand logo design</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Brand logo
                                            design for a velzon student.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                18/42</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="34"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 34%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Darline Williams">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-2.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 10 Jul, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 2 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 08 May</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">

                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-danger-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dribbble.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Redesign - Landing page</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Resign a landing page
                                            design. as per abc minimal design.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                22/56</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="54"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 54%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Brent Gonzalez">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-3.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Sylvia Wright">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-secondary">
                                                    S
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Ellen Smith">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-4.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 18 May, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 3 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 2hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-success-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/mail_chimp.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Chat Application</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Chat
                                            application for business messaging needs. Collaborate efficiently
                                            with secure direct messages and group chats.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                14/20</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 65%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Jeffrey Salazar">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-5.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mark Williams">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-warning">
                                                    M
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 21 Feb, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- Item 4 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 21 Jun</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-info-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dropbox.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Project App</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a project
                                            application for a project management and task management.</p>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                20/34</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="78"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 78%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Kristin Turpin">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-info">
                                                    K
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mary Leavitt">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-danger">
                                                    M
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 03 Aug, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
            <!-- ELements for show -->
            <div class="row">
                <!-- Item 1 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 3hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-warning-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/slack.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Slack brand logo design</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Brand logo
                                            design for a velzon student.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                18/42</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="34"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 34%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Darline Williams">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-2.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 10 Jul, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 2 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 08 May</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">

                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-danger-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dribbble.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Redesign - Landing page</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Resign a landing page
                                            design. as per abc minimal design.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                22/56</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="54"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 54%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Brent Gonzalez">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-3.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Sylvia Wright">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-secondary">
                                                    S
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Ellen Smith">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-4.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 18 May, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 3 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 2hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-success-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/mail_chimp.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Chat Application</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Chat
                                            application for business messaging needs. Collaborate efficiently
                                            with secure direct messages and group chats.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                14/20</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 65%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Jeffrey Salazar">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-5.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mark Williams">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-warning">
                                                    M
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 21 Feb, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- Item 4 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 21 Jun</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-info-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dropbox.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Project App</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a project
                                            application for a project management and task management.</p>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                20/34</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="78"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 78%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Kristin Turpin">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-info">
                                                    K
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mary Leavitt">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-danger">
                                                    M
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 03 Aug, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
            <!-- ELements for show -->
            <div class="row">
                <!-- Item 1 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 3hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-warning-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/slack.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Slack brand logo design</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Brand logo
                                            design for a velzon student.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                18/42</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="34"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 34%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Darline Williams">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-2.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 10 Jul, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 2 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 08 May</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">

                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-danger-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dribbble.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Redesign - Landing page</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Resign a landing page
                                            design. as per abc minimal design.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                22/56</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="54"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 54%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Brent Gonzalez">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-3.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Sylvia Wright">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-secondary">
                                                    S
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Ellen Smith">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-4.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 18 May, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 3 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 2hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-success-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/mail_chimp.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Chat Application</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Chat
                                            application for business messaging needs. Collaborate efficiently
                                            with secure direct messages and group chats.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                14/20</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 65%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Jeffrey Salazar">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-5.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mark Williams">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-warning">
                                                    M
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 21 Feb, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- Item 4 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 21 Jun</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-info-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dropbox.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Project App</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a project
                                            application for a project management and task management.</p>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                20/34</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="78"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 78%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Kristin Turpin">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-info">
                                                    K
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mary Leavitt">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-danger">
                                                    M
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 03 Aug, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
            <!-- ELements for show -->
            <div class="row">
                <!-- Item 1 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 3hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-warning-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/slack.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Slack brand logo design</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Brand logo
                                            design for a velzon student.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                18/42</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="34"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 34%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Darline Williams">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-2.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 10 Jul, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 2 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 08 May</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">

                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-danger-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dribbble.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Redesign - Landing page</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Resign a landing page
                                            design. as per abc minimal design.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                22/56</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="54"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 54%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Brent Gonzalez">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-3.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Sylvia Wright">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-secondary">
                                                    S
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Ellen Smith">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-4.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 18 May, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- item 3 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Updated 2hrs ago</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-success-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/mail_chimp.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Chat Application</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a Chat
                                            application for business messaging needs. Collaborate efficiently
                                            with secure direct messages and group chats.</p>
                                    </div>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                14/20</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="65"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 65%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Jeffrey Salazar">
                                            <div class="avatar-xxs">
                                                <img src="<?= base_url() ?>assets/images/users/avatar-5.jpg" alt=""
                                                    class="rounded-circle img-fluid">
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mark Williams">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-warning">
                                                    M
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 21 Feb, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->

                <!-- Item 4 -->
                <div class="col-xxl-3 col-sm-6 project-card">
                    <div class="card card-height-100">
                        <div class="card-body">
                            <div class="d-flex flex-column h-100">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="text-muted mb-4">Last update : 21 Jun</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="d-flex gap-1 align-items-center">
                                            <p class="text-muted mb-4">By teacher??</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-info-subtle rounded p-2">
                                                <img src="<?= base_url() ?>assets/images/brands/dropbox.png" alt=""
                                                    class="img-fluid p-1">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fs-16"><a href="<?= base_url() ?>course_overview_student"
                                                class="text-body">Project App</a></h5>
                                        <p class="text-muted text-truncate-two-lines mb-3">Create a project
                                            application for a project management and task management.</p>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <div class="d-flex mb-2">
                                        <div class="flex-grow-1">
                                            <div>Tasks</div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div><i class="ri-list-check align-bottom me-1 text-muted"></i>
                                                20/34</div>
                                        </div>
                                    </div>
                                    <div class="progress progress-sm animated-progress">
                                        <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="78"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 78%;"></div>
                                        <!-- /.progress-bar -->
                                    </div><!-- /.progress -->
                                </div>
                            </div>

                        </div>
                        <!-- end card body -->
                        <div class="card-footer bg-transparent border-top-dashed py-2">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="avatar-group">
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Kristin Turpin">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-info">
                                                    K
                                                </div>
                                            </div>
                                        </a>
                                        <a href="javascript: void(0);" class="avatar-group-item"
                                            data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top"
                                            title="Mary Leavitt">
                                            <div class="avatar-xxs">
                                                <div class="avatar-title rounded-circle bg-danger">
                                                    M
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        <i class="ri-calendar-event-fill me-1 align-bottom"></i> 03 Aug, 2021
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!-- end card footer -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->

            <!-- Pagination -->
            <div class="row g-0 text-center text-sm-start align-items-center mb-4">
                <div class="col-sm-6">
                    <div>
                        <p class="mb-sm-0 text-muted">Showing <span class="fw-semibold">1</span> to <span
                                class="fw-semibold">10</span> of <span
                                class="fw-semibold text-decoration-underline">12</span> entries</p>
                    </div>
                </div>
                <!-- end col -->
                <div class="col-sm-6">
                    <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">
                        <li class="page-item disabled">
                            <a href="#" class="page-link">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a href="#" class="page-link">1</a>
                        </li>
                        <li class="page-item ">
                            <a href="#" class="page-link">2</a>
                        </li>
                        <li class="page-item">
                            <a href="#" class="page-link">3</a>
                        </li>
                        <li class="page-item">
                            <a href="#" class="page-link">4</a>
                        </li>
                        <li class="page-item">
                            <a href="#" class="page-link">5</a>
                        </li>
                        <li class="page-item">
                            <a href="#" class="page-link">Next</a>
                        </li>
                    </ul>
                </div><!-- end col -->
            </div><!-- end row -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <?php
    include "footer.php";
    ?>
