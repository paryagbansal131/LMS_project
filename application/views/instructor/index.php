<?php include "header.php"; ?>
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
                        <h4 class="mb-sm-0">Instructor Dashboard</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Instructor</a></li>
                                <li class="breadcrumb-item active">Instructor Dashboard</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-xl-6">
                    <div class="d-flex flex-column h-100">
                        <div class="row">
                            <div class="col-xl-6 col-md-6">
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120"
                                            width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-primary)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0"
                                                d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z" />
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3"> Total
                                                    Courses</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span
                                                        class="counter-value" data-target="354">0</span></h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div id="total_jobs" data-colors='["--vz-success"]' class="apex-charts"
                                                    dir="ltr"></div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!--end col-->
                            <div class="col-xl-6 col-md-6">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120"
                                            width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-primary)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0"
                                                d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z" />
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3"> New
                                                    Courses</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span
                                                        class="counter-value" data-target="129">0</span></h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div id="apply_jobs" data-colors='["--vz-success"]' class="apex-charts"
                                                    dir="ltr"></div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-6 col-md-6">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120"
                                            width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-primary)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0"
                                                d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z" />
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">New
                                                    Enrollments</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span
                                                        class="counter-value" data-target="435">0</span></h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div id="new_jobs_chart" data-colors='["--vz-success"]'
                                                    class="apex-charts" dir="ltr"></div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-6 col-md-6">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120"
                                            width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-primary)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0"
                                                d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z" />
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">
                                                    InterMediate Courses</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span
                                                        class="counter-value" data-target="93">0</span></h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div id="interview_chart" data-colors='["--vz-danger"]'
                                                    class="apex-charts" dir="ltr"></div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-6 col-md-6">
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120"
                                            width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-primary)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0"
                                                d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z" />
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3"> Old
                                                    Students
                                                </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span
                                                        class="counter-value" data-target="948">0</span></h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div id="hired_chart" data-colors='["--vz-success"]' class="apex-charts"
                                                    dir="ltr"></div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!--end col-->
                            <div class="col-xl-6 col-md-6">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120"
                                            width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-primary)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0"
                                                d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z" />
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">
                                                    Rejected Courses</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span
                                                        class="counter-value" data-target="40">0</span></h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div id="rejected_chart" data-colors='["--vz-danger"]'
                                                    class="apex-charts" dir="ltr"></div>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                        </div><!--end row-->
                    </div>
                </div><!--end col-->
                <div class="col-xl-6">
                    <div class="card card-height-100">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Authored Categories</h4>
                            <div class="flex-shrink-0">
                                <a href="#!" class="btn btn-soft-primary btn-sm">View All Categories <i
                                        class="ri-arrow-right-line align-bottom"></i></a>
                            </div>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <div class="table-responsive table-card">
                                <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-2 flex-shrink-0">
                                                        <div class="avatar-title bg-secondary-subtle rounded">
                                                            <img src="<?= base_url() ?>assets/images/companies/img-1.png"
                                                                alt="" height="16">
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-0">Force Medicines</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="ri-map-pin-2-line text-primary me-1 align-bottom"></i>
                                                Cullera, Spain
                                            </td>
                                            <td>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-secondary"><i
                                                                class="ri-facebook-fill"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-danger"><i
                                                                class="ri-mail-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-primary"><i
                                                                class="ri-global-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-info"><i
                                                                class="ri-twitter-line"></i></a>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td>
                                                <a href="#!" class="btn btn-link btn-sm">View More <i
                                                        class="ri-arrow-right-line align-bottom"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-2 flex-shrink-0">
                                                        <div class="avatar-title bg-warning-subtle rounded">
                                                            <img src="<?= base_url() ?>assets/images/companies/img-3.png"
                                                                alt="" height="16">
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-0">Syntyce Solutions</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="ri-map-pin-2-line text-primary me-1 align-bottom"></i>
                                                Mughairah, UAE
                                            </td>
                                            <td>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-secondary"><i
                                                                class="ri-facebook-fill"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-danger"><i
                                                                class="ri-mail-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-primary"><i
                                                                class="ri-global-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-info"><i
                                                                class="ri-twitter-line"></i></a>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td>
                                                <a href="#!" class="btn btn-link btn-sm">View More <i
                                                        class="ri-arrow-right-line align-bottom"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-2 flex-shrink-0">
                                                        <div class="avatar-title bg-primary-subtle rounded">
                                                            <img src="<?= base_url() ?>assets/images/companies/img-2.png"
                                                                alt="" height="16">
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-0">Moetic Fashion</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="ri-map-pin-2-line text-primary me-1 align-bottom"></i>
                                                Mughairah, UAE
                                            </td>
                                            <td>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-secondary"><i
                                                                class="ri-facebook-fill"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-danger"><i
                                                                class="ri-mail-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-primary"><i
                                                                class="ri-global-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-info"><i
                                                                class="ri-twitter-line"></i></a>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td>
                                                <a href="#!" class="btn btn-link btn-sm">View More <i
                                                        class="ri-arrow-right-line align-bottom"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-2 flex-shrink-0">
                                                        <div class="avatar-title bg-danger-subtle rounded">
                                                            <img src="<?= base_url() ?>assets/images/companies/img-4.png"
                                                                alt="" height="16">
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-0">Meta4Systems</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="ri-map-pin-2-line text-primary me-1 align-bottom"></i> Germany
                                            </td>
                                            <td>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-secondary"><i
                                                                class="ri-facebook-fill"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-danger"><i
                                                                class="ri-mail-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-primary"><i
                                                                class="ri-global-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-info"><i
                                                                class="ri-twitter-line"></i></a>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td>
                                                <a href="#!" class="btn btn-link btn-sm">View More <i
                                                        class="ri-arrow-right-line align-bottom"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-xs me-2 flex-shrink-0">
                                                        <div class="avatar-title bg-danger-subtle rounded">
                                                            <img src="<?= base_url() ?>assets/images/companies/img-5.png"
                                                                alt="" height="16">
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-0">Themesbrand</h6>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="ri-map-pin-2-line text-primary me-1 align-bottom"></i>
                                                Limestone, US
                                            </td>
                                            <td>
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-secondary"><i
                                                                class="ri-facebook-fill"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-danger"><i
                                                                class="ri-mail-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-primary"><i
                                                                class="ri-global-line"></i></a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="#!" class="link-info"><i
                                                                class="ri-twitter-line"></i></a>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td>
                                                <a href="#!" class="btn btn-link btn-sm">View More <i
                                                        class="ri-arrow-right-line align-bottom"></i></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="align-items-center mt-4 pt-2 justify-content-between d-flex">
                                <div class="flex-shrink-0">
                                    <div class="text-muted">
                                        Showing <span class="fw-semibold">5</span> of <span
                                            class="fw-semibold">25</span> Results
                                    </div>
                                </div>
                                <ul class="pagination pagination-separated pagination-sm mb-0">
                                    <li class="page-item disabled">
                                        <a href="#" class="page-link">←</a>
                                    </li>
                                    <li class="page-item">
                                        <a href="#" class="page-link">1</a>
                                    </li>
                                    <li class="page-item active">
                                        <a href="#" class="page-link">2</a>
                                    </li>
                                    <li class="page-item">
                                        <a href="#" class="page-link">3</a>
                                    </li>
                                    <li class="page-item">
                                        <a href="#" class="page-link">→</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div> <!-- .card-->
                </div><!--end col-->
            </div><!--end row-->

            <div class="row">
                <div class="col-xxl-8">
                    <div class="card card-height-100">
                        <div class="card-header border-0 align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Students Statistic</h4>
                            <div>
                                <button type="button" class="btn btn-soft-secondary btn-sm">
                                    ALL
                                </button>
                                <button type="button" class="btn btn-soft-secondary btn-sm">
                                    1M
                                </button>
                                <button type="button" class="btn btn-soft-secondary btn-sm">
                                    6M
                                </button>
                                <button type="button" class="btn btn-soft-primary btn-sm">
                                    1Y
                                </button>
                            </div>
                        </div><!-- end card header -->

                        <div class="card-header p-0 border-0 bg-light-subtle">
                            <div class="row g-0 text-center">
                                <div class="col-6 col-sm-3">
                                    <div class="p-3 border border-dashed border-start-0">
                                        <h5 class="mb-1"><span class="counter-value" data-target="3364">0</span></h5>
                                        <p class="text-muted mb-0">New Enrollments</p>
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-6 col-sm-3">
                                    <div class="p-3 border border-dashed border-start-0">
                                        <h5 class="mb-1"><span class="counter-value" data-target="2804">0</span></h5>
                                        <p class="text-muted mb-0">Inter-mediate Students</p>
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-6 col-sm-3">
                                    <div class="p-3 border border-dashed border-start-0">
                                        <h5 class="mb-1"><span class="counter-value" data-target="3402">0</span></h5>
                                        <p class="text-muted mb-0">Skilled One's</p>
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-6 col-sm-3">
                                    <div class="p-3 border border-dashed border-start-0 border-end-0">
                                        <h5 class="mb-1 text-success"><span class="counter-value"
                                                data-target="8">0</span>k</h5>
                                        <p class="text-muted mb-0">Total Students</p>
                                    </div>
                                </div>
                                <!--end col-->
                            </div>
                        </div><!-- end card header -->

                        <div class="card-body p-0 pb-2">
                            <div class="w-100">
                                <div id="line_chart_dashed"
                                    data-colors='["--vz-secondary", "--vz-info", "--vz-primary"]' class="apex-charts"
                                    dir="ltr"></div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
                <div class="col-xxl-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h6 class="card-title mb-0 flex-grow-1">Popular Candidates</h6>
                                <div class="flex-shrink-0">
                                    <a href="#" class="link-primary">View All <i class="ri-arrow-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="row g-0">
                            <div class="col-lg-6">
                                <div class="card-body border-end">
                                    <div class="search-box">
                                        <input type="text" class="form-control bg-light border-light" autocomplete="off"
                                            id="searchList" placeholder="Search candidate...">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                    <div data-simplebar style="max-height: 190px" class="px-3 mx-n3">
                                        <ul class="list-unstyled mb-0 pt-2" id="candidate-list">
                                            <li>
                                                <a href="javascript:void(0);" class="d-flex align-items-center py-2">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="avatar-xs">
                                                            <img src="<?= base_url() ?>assets/images/users/avatar-10.jpg"
                                                                alt="" class="img-fluid rounded-circle candidate-img">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="fs-13 mb-1 text-truncate"><span
                                                                class="candidate-name">Tonya Noble</span> <span
                                                                class="text-muted fw-normal">@tonya</span></h5>
                                                        <div class="d-none candidate-position">Web Developer</div>
                                                    </div>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="javascript:void(0);" class="d-flex align-items-center py-2">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="avatar-xs">
                                                            <img src="<?= base_url() ?>assets/images/users/avatar-1.jpg"
                                                                alt="" class="img-fluid rounded-circle candidate-img">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="fs-13 mb-1 text-truncate"><span
                                                                class="candidate-name">Nicholas Ball</span> <span
                                                                class="text-muted fw-normal">@nicholas</span></h5>
                                                        <div class="d-none candidate-position">Assistant / Store Keeper
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="d-flex align-items-center py-2">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="avatar-xs">
                                                            <img src="<?= base_url() ?>assets/images/users/avatar-9.jpg"
                                                                alt="" class="img-fluid rounded-circle candidate-img">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="fs-13 mb-1 text-truncate"><span
                                                                class="candidate-name">Zynthia Marrow</span> <span
                                                                class="text-muted fw-normal">@zynthia</span></h5>
                                                        <div class="d-none candidate-position">Full Stack Engineer</div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="d-flex align-items-center py-2">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="avatar-xs">
                                                            <img src="<?= base_url() ?>assets/images/users/avatar-2.jpg"
                                                                alt="" class="img-fluid rounded-circle candidate-img">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="fs-13 mb-1 text-truncate"><span
                                                                class="candidate-name">Cheryl Moore</span> <span
                                                                class="text-muted fw-normal">@Cheryl</span></h5>
                                                        <div class="d-none candidate-position">Product Designer</div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="d-flex align-items-center py-2">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="avatar-xs">
                                                            <img src="<?= base_url() ?>assets/images/users/avatar-5.jpg"
                                                                alt="" class="img-fluid rounded-circle candidate-img">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="fs-13 mb-1 text-truncate"><span
                                                                class="candidate-name">Jennifer Bailey</span> <span
                                                                class="text-muted fw-normal">@Jennifer</span></h5>
                                                        <div class="d-none candidate-position">Marketing Director</div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="d-flex align-items-center py-2">
                                                    <div class="flex-shrink-0 me-2">
                                                        <div class="avatar-xs">
                                                            <img src="<?= base_url() ?>assets/images/users/avatar-8.jpg"
                                                                alt="" class="img-fluid rounded-circle candidate-img">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h5 class="fs-13 mb-1 text-truncate"><span
                                                                class="candidate-name">Hadley Leonard</span> <span
                                                                class="text-muted fw-normal">@hadley</span></h5>
                                                        <div class="d-none candidate-position">Executive, HR Operations
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 ">
                                <div class="card-body text-center">
                                    <div class="avatar-md mb-3 mx-auto">
                                        <img src="<?= base_url() ?>assets/images/users/avatar-10.jpg" alt=""
                                            id="candidate-img" class="img-thumbnail rounded-circle shadow-none">
                                    </div>

                                    <h5 id="candidate-name" class="mb-0">Tonya Noble</h5>
                                    <p id="candidate-position" class="text-muted">Web Developer</p>

                                    <div class="d-flex gap-2 justify-content-center mb-3">
                                        <button type="button" class="btn avatar-xs p-0" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Google">
                                            <span class="avatar-title rounded-circle bg-light text-body">
                                                <i class="ri-google-line"></i>
                                            </span>
                                        </button>

                                        <button type="button" class="btn avatar-xs p-0" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Linkedin">
                                            <span class="avatar-title rounded-circle bg-light text-body">
                                                <i class="ri-linkedin-line"></i>
                                            </span>
                                        </button>
                                        <button type="button" class="btn avatar-xs p-0" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Dribbble">
                                            <span class="avatar-title rounded-circle bg-light text-body">
                                                <i class="ri-dribbble-fill"></i>
                                            </span>
                                        </button>
                                    </div>

                                    <div>
                                        <button type="button" class="btn btn-info custom-toggle w-100"
                                            data-bs-toggle="button" aria-pressed="false">
                                            <span class="icon-on"><i class="ri-add-line align-bottom me-1"></i>
                                                Follow</span>
                                            <span class="icon-off"><i
                                                    class="ri-user-unfollow-line align-bottom me-1"></i> Unfollow</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end card -->
                    <!-- <div class="card overflow-hidden shadow-none">
                        <div class="card-body bg-danger-subtle">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-sm">
                                        <div
                                            class="avatar-title bg-danger bg-opacity-10 text-danger rounded-circle fs-17">
                                            <i class="ri-gift-line"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fs-16">Invite your friends to Velzon</h6>
                                    <p class="text-muted mb-0">Nor again is there anyone who loves or pursues or desires
                                        to obtain pain of itself, because it is pain, but because occasionally.</p>
                                </div>
                            </div>
                            <div class="mt-3 text-end">
                                <a href="#!" class="btn btn-danger">Invite Friends</a>
                            </div>
                        </div>
                    </div> -->
                </div><!-- end col -->
            </div><!--end row-->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row g-4 align-items-center">
                                <div class="col-sm-auto">
                                    <div>
                                        <h4 class="card-title mb-0 flex-grow-1">Courses Authored</h4>
                                    </div>
                                </div>
                                <div class="col-sm">
                                    <div class="d-flex justify-content-sm-end">
                                        <div class="search-box ms-2">
                                            <input type="text" class="form-control" id="searchResultList"
                                                placeholder="Search for jobs...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="recomended-jobs" class="table-card"></div>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    <?php include "footer.php"; ?>