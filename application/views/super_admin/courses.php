<?php
include "header.php";

$currency_icons = [
    'USD' => 'ri-money-dollar-circle-line',
    'INR' => 'ri-money-rupee-circle-line',
    'EUR' => 'ri-money-euro-circle-line',
    'GBP' => 'ri-money-pound-circle-line',
    'JPY' => 'ri-money-yen-circle-line',
    'AUD' => 'ri-money-dollar-circle-line',
    'CAD' => 'ri-money-dollar-circle-line',
    'CNY' => 'ri-money-cny-circle-line',
    'RUB' => 'ri-money-ruble-circle-line',
    'ZAR' => 'ri-money-cny-circle-line',
    'SGD' => 'ri-money-dollar-circle-line',
    'BRL' => 'ri-money-dollar-circle-line',
];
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
                        <h4 class="mb-sm-0">Courses</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Admin</a></li>
                                <li class="breadcrumb-item active">Courses</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Add New and Filters -->
            <div class="row g-4 mb-3">
                <div class="col-sm-auto">
                    <div>
                        <a href="<?= base_url('CourseController/index') ?>" class="btn btn-success">
                            <i class="ri-add-line align-bottom me-1"></i> Add New
                        </a>
                        <a href="<?= base_url('CourseController/list') ?>" class="btn btn-outline-primary ms-2">
                            <i class="ri-eye-line align-bottom me-1"></i> Active Only
                        </a>
                        <a href="<?= base_url('CourseController/list_all') ?>" class="btn btn-outline-secondary ms-2">
                            <i class="ri-list-check align-bottom me-1"></i> All Courses
                        </a>
                        <a href="<?= base_url('course_approval_s_admin') ?>" class="btn btn-warning ms-2">
                            <i class="ri-time-line align-bottom me-1"></i> Pending Approval
                        </a>
                        <a href="<?= base_url('courses_inactive_s_admin') ?>" class="btn btn-outline-danger ms-2">
                            <i class="ri-delete-bin-line align-bottom me-1"></i> Inactive Only
                        </a>
                    </div>
                </div>
            </div>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('info')): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('info') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <!-- Courses Grid -->
            <div class="row">
                <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $course): ?>
                        <div class="col-xxl-3 col-lg-4 col-md-6 col-sm-12 mb-4">
                            <div class="card card-height-100 h-100 ">
                                <div class="card-body" style="text-overflow: hidden;">
                                    <div class="d-flex flex-column h-100">
                                        <!-- Header with Date and Actions -->
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="flex-grow-1">
                                                <p class="text-muted mb-0 small">
                                                    Updated <?= date('d M, Y', strtotime($course->last_updated)) ?>
                                                </p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div class="dropdown">
                                                    <button class="btn btn-link text-muted p-1 fs-16" data-bs-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                        <i class="ri-more-2-fill"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <?php if ($course->status === 'active'): ?>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('CourseController/course_overview/' . $course->id) ?>">
                                                                <i class="ri-eye-fill align-bottom me-2 text-primary"></i> View
                                                            </a>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('CourseController/edit/' . $course->id) ?>">
                                                                <i class="ri-pencil-fill align-bottom me-2 text-success"></i> Edit
                                                            </a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('CourseController/delete/' . $course->id) ?>"
                                                                onclick="return confirm('Are you sure you want to delete this course?')">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i>
                                                                Delete
                                                            </a>
                                                        <?php else: ?>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('CourseController/restore/' . $course->id) ?>"
                                                                onclick="return confirm('Are you sure you want to restore this course?')">
                                                                <i class="ri-refresh-line align-bottom me-2 text-success"></i>
                                                                Restore
                                                            </a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('CourseController/permanent_delete/' . $course->id) ?>"
                                                                onclick="return confirm('Are you sure you want to permanently delete this course? This action cannot be undone!')">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i>
                                                                Delete Permanently
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Course Image and Title -->
                                        <div class="d-flex mb-3 align-items-start">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar-lg">
                                                    <div class="avatar-title bg-light rounded overflow-hidden">
                                                        <?php if (!empty($course->thumbnail_img) && file_exists('./uploads/thumbnails/' . $course->thumbnail_img)): ?>
                                                            <img src="<?= base_url('uploads/thumbnails/' . $course->thumbnail_img) ?>"
                                                                alt="<?= ($course->title) ?>" class="img-fluid rounded"
                                                                style="width: 60px; height: 60px; object-fit: cover;">
                                                        <?php else: ?>
                                                            <img src="<?= base_url('assets/images/course-placeholder.png') ?>"
                                                                alt="Default course image" class="img-fluid rounded"
                                                                style="width: 60px; height: 60px; object-fit: cover;">
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="mb-1 fs-16 " style="max-width: 200px;">
                                                    <a href="<?= base_url('CourseController/course_overview/' . $course->id) ?>"
                                                        class="text-body <?= $course->status === 'inactive' ? 'text-muted' : '' ?>"
                                                        title="<?= ($course->title) ?>">
                                                        <?= ($course->title) ?>
                                                    </a>
                                                </h5>
                                                <p class="text-muted mb-0 small" style="
                height: 45px;
                line-height: 1.2;
                overflow: hidden;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                word-break: break-word;
            ">
                                                    <?= word_limiter(strip_tags($course->about_course), 7) ?>
                                                </p>
                                            </div>
                                        </div>


                                        <!-- Course Details -->
                                        <div class="d-flex gap-3 mb-3 flex-wrap">
                                            <small class="text-muted">
                                                <i class="ri-star-fill text-warning me-1"></i>
                                                <?= number_format((float) $course->rating, 1) ?>
                                            </small>
                                            <?php if ((float) $course->selling_price > 0): ?>
                                                <small class="text-muted">
                                                    <?php $currency = $course->currency ?? 'USD';
                                                    $icon = $currency_icons[$currency] ?? 'ri-money-dollar-circle-line'; ?>
                                                    <i class="<?= $icon ?> me-1"></i>
                                                    <?= $currency ?>             <?= $course->selling_price ?>
                                                    <?php if (((float) $course->actual_price) > ((float) $course->selling_price)): ?>
                                                        <span class="text-decoration-line-through text-muted ms-1">
                                                            <?= $currency ?>                 <?= number_format((float) $course->actual_price) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </small>
                                            <?php else: ?>
                                                <small class="text-success">
                                                    <i class="ri-gift-line me-1"></i>
                                                    Free
                                                </small>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Course Meta Info -->
                                        <div class="mt-auto">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <small class="text-muted">
                                                    <i class="ri-book-3-line me-1"></i>
                                                    <?= $course->total_lessons ?> Lessons
                                                </small>
                                                <small class="text-muted">
                                                    <i class="ri-calendar-event-line me-1"></i>
                                                    <?= date('M d, Y', strtotime($course->created_at ?? $course->last_updated)) ?>
                                                </small>
                                            </div>



                                            <!-- Instructor and Category Info -->
                                            <?php if (!empty($course->by_instructor) || !empty($course->in_category)): ?>
                                                <div class="mb-3">
                                                    <?php if (!empty($course->by_instructor)): ?>
                                                        <small class="text-muted d-block">
                                                            <i class="ri-user-line me-1"></i>
                                                            Instructor: <?= $course->by_instructor ?>
                                                        </small>
                                                    <?php endif; ?>
                                                    <?php if (!empty($course->in_category)): ?>
                                                        <small class="text-muted d-block">
                                                            <i class="ri-folder-line me-1"></i>
                                                            Category: <?= $course->in_category ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div class="card-footer bg-transparent border-top py-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="flex-grow-1">

                                            <div class="mb-2">
                                                <?php
                                                $status = strtolower($course->status);
                                                if ($status === 'active') {
                                                    echo '<span class="badge bg-success">Active</span>';
                                                } elseif ($status === 'inactive') {
                                                    echo '<span class="badge bg-danger">Inactive</span>';
                                                } elseif ($status === 'PendingApproval') {
                                                    echo '<span class="badge bg-warning">Pending Approval</span>';
                                                } else {
                                                    echo '<span class="badge bg-secondary">' . ($course->status) . '</span>';
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <!-- Quick Action Buttons -->
                                        <div class="flex-shrink-0">
                                            <div class="btn-group" role="group">
                                                <?php if ($course->status === 'active'): ?>
                                                    <a href="<?= base_url('CourseController/course_overview/' . $course->id) ?>"
                                                        class="btn btn-sm btn-outline-primary" title="View Course">
                                                        <i class="ri-eye-line fs-14"></i>
                                                    </a>
                                                    <a href="<?= base_url('CourseController/edit/' . $course->id) ?>"
                                                        class="btn btn-sm btn-outline-success" title="Edit Course">
                                                        <i class="ri-pencil-line fs-14"></i>
                                                    </a>
                                                    <a href="<?= base_url('CourseController/delete/' . $course->id) ?>"
                                                        class="btn btn-sm btn-outline-danger" title="Delete Course"
                                                        onclick="return confirm('Are you sure you want to delete this course?')">
                                                        <i class="ri-delete-bin-line fs-14"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?= base_url('CourseController/restore/' . $course->id) ?>"
                                                        class="btn btn-sm btn-outline-success" title="Restore Course"
                                                        onclick="return confirm('Restore this course?')">
                                                        <i class="ri-refresh-line fs-14"></i>
                                                    </a>
                                                    <a href="<?= base_url('CourseController/permanent_delete/' . $course->id) ?>"
                                                        class="btn btn-sm btn-outline-danger" title="Delete Permanently"
                                                        onclick="return confirm('Permanently delete this course? This cannot be undone!')">
                                                        <i class="ri-delete-bin-2-line fs-14"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- No Courses Found -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <div class="mb-4">
                                    <i class="ri-book-3-line display-4 text-muted"></i>
                                </div>
                                <h5 class="mb-3">No Courses Found</h5>
                                <p class="text-muted mb-4">There are no courses available at the moment.</p>
                                <a href="<?= base_url('CourseController/index') ?>" class="btn btn-primary">
                                    <i class="ri-add-line me-1"></i>Add New Course
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <!-- end row -->

            <!-- Pagination -->
            <div class="row g-0 text-center text-sm-start align-items-center mb-4">
                <div class="col-sm-6">
                    <div>
                        <p class="mb-sm-0 text-muted">
                            Showing <span class="fw-semibold">
                                <?= ($current_page - 1) * 12 + 1 ?>
                            </span> to <span class="fw-semibold">
                                <?= min($current_page * 12, $total_courses) ?>
                            </span>
                            of <span class="fw-semibold text-decoration-underline">
                                <?= $total_courses ?>
                            </span> entries
                        </p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">
                        <li class="page-item <?= $current_page == 1 ? 'disabled' : '' ?>">
                            <a href="?page=<?= $current_page - 1 ?>" class="page-link">Previous</a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                                <a href="?page=<?= $i ?>" class="page-link"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $current_page == $total_pages ? 'disabled' : '' ?>">
                            <a href="?page=<?= $current_page + 1 ?>" class="page-link">Next</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

<!-- Confirmation Modal -->
<div id="confirmModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                    <div class="mt-4 pt-2 fs-15">
                        <h4>Are you Sure?</h4>
                        <p class="text-muted mx-4 mb-0">Are you sure you want to perform this action?</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmAction">Yes, Proceed!</button>
            </div>
        </div>
    </div>
</div>