<?php include "header.php"; ?>
<?php $teacher_name = strtoupper(($teacher->f_name . " " . $teacher->l_name)) ?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <div class="profile-foreground position-relative mx-n4 mt-n4">
                <div class="profile-wid-bg">
                    <img src="<?= base_url() ?>assets/images/profile-bg.jpg" alt="" class="profile-wid-img" />
                </div>
            </div>
            <div class="pt-4 mb-4 mb-lg-3 pb-lg-4 profile-wrapper">
                <div class="row g-4">
                    <div class="col-auto">
                        <div class="avatar-lg">
                            <?php if (!empty($teacher->profile_pic) && file_exists($teacher->profile_pic)): ?>
                                <img src="<?= base_url($teacher->profile_pic) ?>" alt="" class="img-fluid rounded-circle">
                            <?php else: ?>
                                <img src="<?= base_url('assets/images/users/avatar-8.jpg') ?>" alt="Default image"
                                    class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                    </div>
                    <!--end col-->
                    <div class="col">
                        <div class="p-2">
                            <h3 class="text-white mb-1"><?= $teacher->f_name ? $teacher_name : $teacher->f_name ?></h3>
                            <p class="text-white text-opacity-75">
                                <?= $teacher->designation ? $teacher->designation : $designation ?>
                            </p>
                            <div class="hstack text-white-50 gap-1">
                                <div class="me-2"><i
                                        class="ri-map-pin-user-line me-1 text-white text-opacity-75 fs-16 align-middle"></i><?= $teacher->current_addr ? $teacher->current_addr : $current_addr ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                    <div class="col-12 col-lg-auto order-last order-lg-0">
                        <div class="row text text-white-50 text-center">
                            <div class="col-lg-6 col-4">
                                <div class="p-2">
                                    <h4 class="text-white mb-1">24.3K</h4>
                                    <p class="fs-14 mb-0">Courses</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-4">
                                <div class="p-2">
                                    <h4 class="text-white mb-1">1.3K</h4>
                                    <p class="fs-14 mb-0">Students</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end col-->

                </div>
                <!--end row-->
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <div class="d-flex profile-wrapper">
                            <!-- Nav tabs -->
                            <ul class="nav nav-pills animation-nav profile-nav gap-2 gap-lg-3 flex-grow-1"
                                role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link fs-14 active" data-bs-toggle="tab" href="#overview-tab"
                                        role="tab">
                                        <i class="ri-profile-line d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Overview</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14" data-bs-toggle="tab" href="#courses" role="tab">
                                        <i class="ri-price-tag-line d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Courses</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14" data-bs-toggle="tab" href="#documents" role="tab">
                                        <i class="ri-folder-4-line d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Documents</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14" data-bs-toggle="tab" href="#skills" role="tab">
                                        <i class=" ri-medal-line d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Skills</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14" data-bs-toggle="tab" href="#qualifications" role="tab">
                                        <i class="ri-pencil-line d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Qualifications</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14"
                                        href="<?= base_url() ?>instructor_experience_admin/<?= $teacher->id ?>"
                                        role="tab">
                                        <i class=" ri-medal-2-fill d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Experience</span>
                                    </a>
                                </li>
                            </ul>

                        </div>
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success mt-4 mb-4">
                                <?php echo $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger mt-4 mb-4">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>
                        <!-- Tab panes -->
                        <div class="tab-content pt-4 text-muted">
                            <div class="tab-pane active" id="overview-tab" role="tabpanel">
                                <div class="row">
                                    <div class="col-xxl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title mb-5">Complete Your Profile</h5>
                                                <div class="progress animated-progress custom-progress progress-label">
                                                    <div class="progress-bar bg-info" role="progressbar"
                                                        style="width: 30%" aria-valuenow="30" aria-valuemin="0"
                                                        aria-valuemax="100">
                                                        <div class="label">30%</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title mb-3">Info</h5>
                                                <div class="table-responsive">
                                                    <table class="table table-borderless mb-0">
                                                        <tbody>
                                                            <tr>
                                                                <th class="ps-0" scope="row">Full Name :</th>

                                                                <td class="text-muted">
                                                                    <?= $teacher->f_name ? $teacher_name : $teacher->f_name ?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th class="ps-0" scope="row">Mobile :</th>
                                                                <td class="text-muted">
                                                                    <?= $teacher->phone ? $teacher->phone : $phone ?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th class="ps-0" scope="row">E-mail :</th>
                                                                <td class="text-muted">
                                                                    <?= $teacher->email ? $teacher->email : $email ?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th class="ps-0" scope="row">Current Address:</th>
                                                                <td class="text-muted">
                                                                    <?= $teacher->current_addr ? $teacher->current_addr : $current_addr ?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th class="ps-0" scope="row">Date of birth:</th>
                                                                <td class="text-muted">
                                                                    <?= $teacher->dob ? $teacher->dob : $dob ?>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div><!-- end card body -->
                                        </div><!-- end card -->

                                    </div>
                                    <!--end col-->
                                    <div class="col-xxl-9">
                                        <div class="card">
                                            <div class="card-body">
                                                <h4 class="mb-4 me-3">Teacher Id:
                                                    <?= $teacher->teacher_id ? $teacher->teacher_id : $teacher_id ?>
                                                </h4>
                                                <h5 class="card-title mb-1">About</h5>
                                                <p><?= $teacher->description ? $teacher->description : $description ?>
                                                </p>

                                                <div class="col-6 col-md-4 mt-4">
                                                    <div class="d-flex mt-4">
                                                        <h4 class="mb-4 me-3">Speciality</h4>
                                                        <div class="d-flex flex-wrap gap-2 fs-15">
                                                            <?php
                                                            if (!empty($teacher->subject_specialization)) {
                                                                // Handle multiple possible separators (comma, semicolon, pipe)
                                                                $specializations = preg_split('/[,;|]+/', $teacher->subject_specialization);

                                                                foreach ($specializations as $specialization) {
                                                                    $specialization = trim($specialization);
                                                                    if (!empty($specialization)) {
                                                                        echo '<a href="javascript:void(0);" class="badge bg-primary-subtle text-primary">' .
                                                                            htmlspecialchars($specialization) . '</a>' . "\n";
                                                                    }
                                                                }
                                                            } else {
                                                                echo '<span class="text-muted">No specializations listed</span>';
                                                            }
                                                            ?>
                                                        </div>
                                                    </div><!-- end card body -->
                                                </div><!-- end card -->

                                                <div class="row">
                                                    <div class="col-6 col-md-4">
                                                        <div class="d-flex mt-4">
                                                            <div class="flex-shrink-0 avatar-xs align-self-center me-3">
                                                                <div
                                                                    class="avatar-title bg-light rounded-circle fs-16 text-primary">
                                                                    <i class="ri-user-2-fill"></i>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1 overflow-hidden">
                                                                <p class="mb-1">Designation :</p>
                                                                <h6 class="text-truncate mb-0">
                                                                    <?= $teacher->designation ? $teacher->designation : $designation ?>
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 col-md-4">
                                                        <div class="d-flex mt-4">
                                                            <div class="flex-grow-1 overflow-hidden">
                                                                <h6 class="mb-1 text-warning">
                                                                    <?= number_format($teacher->rating, 1) ?>
                                                                    <i class="ri-star-fill fs-12"></i>
                                                                </h6>
                                                                <p class="text-muted mb-0 fs-13">Rating</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <div class="col-6 col-md-4">
                                                        <div class="d-flex mt-4">
                                                            <div class="flex-shrink-0 avatar-xs align-self-center me-3">
                                                                <div
                                                                    class="avatar-title bg-light rounded-circle fs-16 text-primary">
                                                                    <i class="ri-global-line"></i>
                                                                </div>
                                                            </div>

                                                            <div class="flex-grow-1 overflow-hidden">
                                                                <p class="mb-1">Linked In :</p>
                                                                <a href="<?=$teacher->linked_in_link?>"
                                                                    class="fw-semibold"><?= $teacher->linked_in_link ? $teacher->linked_in_link : "" ?></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->
                                                </div>
                                                <!--end row-->
                                            </div>
                                            <!--end card-body-->
                                        </div><!-- end card -->




                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </div>
                            <div class="tab-pane fade" id="courses" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <?php if (!empty($courses) && is_array($courses)): ?>
                                                <?php foreach ($courses as $course): ?>
                                                    <?php
                                                    $statusBadge = getCourseStatusBadge($course['status']);
                                                    $formattedDate = formatCourseDate($course['created_at']);
                                                    $thumbnailUrl = !empty($course['thumbnail_img']) ? base_url('uploads/courses/' . $course['thumbnail_img']) : base_url('assets/images/default-course.jpg');
                                                    ?>

                                                    <!-- Course Card -->
                                                    <div class="col-xxl-3 col-sm-6">
                                                        <div
                                                            class="card profile-project-card shadow-none profile-project-success">
                                                            <div class="card-body p-4">
                                                                <!-- Course Thumbnail -->
                                                                <div class="mb-3">
                                                                    <img src="<?= $thumbnailUrl ?>"
                                                                        alt="<?= htmlspecialchars($course['title']) ?>"
                                                                        class="img-fluid rounded"
                                                                        style="width: 100%; height: 120px; object-fit: cover;">
                                                                </div>

                                                                <!-- Course Header -->
                                                                <div class="d-flex">
                                                                    <div class="flex-grow-1 text-muted overflow-hidden">
                                                                        <h5 class="fs-14 text-truncate">
                                                                            <a href="<?= base_url('courses/view/' . $course['id']) ?>"
                                                                                class="text-body">
                                                                                <?= htmlspecialchars($course['title']) ?>
                                                                            </a>
                                                                        </h5>
                                                                        <p class="text-muted text-truncate mb-0">
                                                                            Created: <span
                                                                                class="fw-semibold text-body"><?= $formattedDate ?></span>
                                                                        </p>
                                                                    </div>
                                                                    <div class="flex-shrink-0 ms-2">
                                                                        <div class="badge <?= $statusBadge['class'] ?> fs-10">
                                                                            <?= $statusBadge['text'] ?>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- Course Details -->
                                                                <div class="mt-3">
                                                                    <!-- Rating -->
                                                                    <?php if (!empty($course['rating']) && $course['rating'] > 0): ?>
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <div class="rating-stars">
                                                                                <?= displayRating($course['rating']) ?>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>

                                                                    <!-- Price -->
                                                                    <div
                                                                        class="d-flex align-items-center justify-content-between">
                                                                        <div class="price-section">
                                                                            <?php if (!empty($course['selling_price'])): ?>
                                                                                <h6 class="text-primary mb-0 fw-bold">
                                                                                    ₹<?= number_format($course['selling_price'], 2) ?>
                                                                                </h6>
                                                                                <?php if (!empty($course['actual_price']) && $course['actual_price'] > $course['selling_price']): ?>
                                                                                    <small
                                                                                        class="text-muted text-decoration-line-through">
                                                                                        ₹<?= number_format($course['actual_price'], 2) ?>
                                                                                    </small>
                                                                                <?php endif; ?>
                                                                            <?php else: ?>
                                                                                <h6 class="text-success mb-0 fw-bold">Free</h6>
                                                                            <?php endif; ?>
                                                                        </div>

                                                                        <!-- Action Button -->
                                                                        <div>
                                                                            <a href="<?= base_url('courses/view/' . $course['id']) ?>"
                                                                                class="btn btn-sm btn-primary">
                                                                                View Course
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- end card body -->
                                                        </div>
                                                        <!-- end card -->
                                                    </div>
                                                    <!--end col-->

                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <!-- No Courses Found -->
                                                <div class="col-12">
                                                    <div class="card">
                                                        <div class="card-body text-center py-5">
                                                            <div class="mb-3">
                                                                <i class="ri-book-line display-4 text-muted"></i>
                                                            </div>
                                                            <h5 class="text-muted">No Courses Found</h5>
                                                            <p class="text-muted mb-0">There are no courses available at the
                                                                moment.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Additional CSS for better styling -->
                                        <style>
                                            .rating-stars {
                                                font-size: 0.875rem;
                                            }

                                            .rating-stars i {
                                                margin-right: 1px;
                                            }

                                            .card:hover {
                                                transform: translateY(-2px);
                                                transition: all 0.3s ease;
                                                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;
                                            }

                                            .price-section {
                                                display: flex;
                                                flex-direction: column;
                                                gap: 2px;
                                            }

                                            @media (max-width: 576px) {
                                                .col-xxl-3 {
                                                    margin-bottom: 1rem;
                                                }
                                            }
                                        </style>
                                        <!--end row-->
                                    </div>
                                    <!--end card-body-->
                                </div>
                                <!--end card-->
                            </div>
                            <div class="tab-pane fade" id="skills" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="d-flex align-items-center mb-4">
                                                <h5 class="card-title flex-grow-1 mb-0">Skills</h5>
                                                <div class="flex-shrink-0">
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#SkillEditModel">
                                                        Add Skills
                                                    </button>

                                                </div>
                                                <!-- courses -->
                                            </div>
                                            <?php if (!empty($skills)): ?>
                                                <?php foreach ($skills as $skl): ?>
                                                    <div class="col-xxl-3 col-sm-6">
                                                        <div
                                                            class="card profile-project-card shadow-none profile-project-warning">
                                                            <div class="card-body p-4">
                                                                <div class="d-flex">
                                                                    <div class="flex-grow-1 text-muted overflow-hidden">
                                                                        <h5 class="fs-14 text-truncate">
                                                                            <a href="#"
                                                                                class="text-body"><?= htmlspecialchars($skl->skill) ?></a>
                                                                        </h5>
                                                                        <p class="text-muted text-truncate mb-0">Done From :
                                                                            <span class="fw-semibold text-body">
                                                                                <?= $skl->done_at ?>
                                                                            </span>
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <!-- Optional: Action buttons -->
                                                                <div class="d-flex mt-3 gap-2">
                                                                    <a href="<?= base_url('AdminController/delete_skill/' . $skl->id) ?>"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        onclick="return confirm('Are you sure you want to delete this skill?')">Delete</a>
                                                                </div>
                                                            </div>
                                                            <!-- end card body -->
                                                        </div>
                                                        <!-- end card -->
                                                    </div>
                                                <?php endforeach; ?>

                                                <!-- If no skills found -->
                                            <?php else: ?>
                                                <div class="col-12">
                                                    <div class="text-center py-5">
                                                        <h5 class="text-muted">No skills found</h5>
                                                        <p class="text-muted mb-3">Start by adding some skills for your
                                                            teachers.</p>

                                                    </div>
                                                </div>
                                            <?php endif; ?>


                                            <!--end col-->
                                            <!-- <div class="col-lg-12">
                                                <div class="mt-4">
                                                    <ul
                                                        class="pagination pagination-separated justify-content-center mb-0">
                                                        <li class="page-item disabled">
                                                            <a href="javascript:void(0);" class="page-link"><i
                                                                    class="mdi mdi-chevron-left"></i></a>
                                                        </li>
                                                        <li class="page-item active">
                                                            <a href="javascript:void(0);" class="page-link">1</a>
                                                        </li>
                                                        <li class="page-item">
                                                            <a href="javascript:void(0);" class="page-link">2</a>
                                                        </li>
                                                        <li class="page-item">
                                                            <a href="javascript:void(0);" class="page-link">3</a>
                                                        </li>
                                                        <li class="page-item">
                                                            <a href="javascript:void(0);" class="page-link">4</a>
                                                        </li>
                                                        <li class="page-item">
                                                            <a href="javascript:void(0);" class="page-link">5</a>
                                                        </li>
                                                        <li class="page-item">
                                                            <a href="javascript:void(0);" class="page-link"><i
                                                                    class="mdi mdi-chevron-right"></i></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div> -->
                                        </div>
                                        <!--end row-->
                                    </div>
                                    <!--end card-body-->
                                </div>
                                <!--end card-->
                            </div>
                            <!--end tab-pane-->
                            <div class="tab-pane fade" id="qualifications" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-4">
                                            <h5 class="card-title flex-grow-1 mb-0">Qualifications</h5>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#signupModals">Add Your Qualification</button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <?php if (!empty($qualifications)): ?>
                                                            <div class="table-responsive">
                                                                <table class="table table-borderless align-middle mb-0">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th scope="col">Degree</th>
                                                                            <th scope="col">Field of Study</th>
                                                                            <th scope="col">School/College</th>
                                                                            <th scope="col">Duration</th>
                                                                            <th scope="col">Grade</th>
                                                                            <th scope="col">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php foreach ($qualifications as $qualification): ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <div class="d-flex align-items-center">
                                                                                        <div class="avatar-sm">
                                                                                            <div
                                                                                                class="avatar-title bg-primary-subtle text-primary rounded fs-20">
                                                                                                <i
                                                                                                    class="ri-graduation-cap-line"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="ms-3 flex-grow-1">
                                                                                            <h6 class="fs-15 mb-0">
                                                                                                <span
                                                                                                    class="text-body"><?= htmlspecialchars($qualification->degree) ?></span>
                                                                                            </h6>
                                                                                            <?php if (!empty($qualification->description)): ?>
                                                                                                <small
                                                                                                    class="text-muted"><?= htmlspecialchars(substr($qualification->description, 0, 50)) ?>...</small>
                                                                                            <?php endif; ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <span
                                                                                        class="badge bg-info-subtle text-info">
                                                                                        <?= htmlspecialchars($qualification->field_of_study) ?>
                                                                                    </span>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <h6 class="fs-14 mb-0">
                                                                                            <?= htmlspecialchars($qualification->school) ?>
                                                                                        </h6>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <span class=" fs-13">
                                                                                            <?= date('M Y', strtotime($qualification->start_date)) ?>
                                                                                            -
                                                                                            <?= !empty($qualification->end_date) ? date('M Y', strtotime($qualification->end_date)) : 'Present' ?>
                                                                                        </span>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <?php if (!empty($qualification->grade)): ?>
                                                                                        <span
                                                                                            class="badge bg-success-subtle text-success">
                                                                                            <?= htmlspecialchars($qualification->grade) ?>
                                                                                        </span>
                                                                                    <?php else: ?>
                                                                                        <span class="text-muted">-</span>
                                                                                    <?php endif; ?>
                                                                                </td>
                                                                                <td>
                                                                                    <div class="dropdown">
                                                                                        <a class="dropdown-item text-danger"
                                                                                            href="<?= base_url('AdminController/delete_qualification_teacher/' . $qualification->id) ?>"
                                                                                            onclick="return confirm('Are you sure you want to delete this qualification?')">
                                                                                            <i
                                                                                                class="ri-delete-bin-5-line me-2 align-middle"></i>Delete
                                                                                        </a>

                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                        <?php else: ?>
                                                            <div class="text-center py-5">
                                                                <div class="avatar-lg mx-auto mb-4">
                                                                    <div
                                                                        class="avatar-title bg-light text-muted rounded-circle fs-40">
                                                                        <i class="ri-graduation-cap-line"></i>
                                                                    </div>
                                                                </div>
                                                                <h5 class="mb-3">No Qualifications Found</h5>
                                                                <p class="text-muted mb-4">Start by adding your educational
                                                                    qualifications to build your profile.</p>
                                                                <!-- <button type="button" class="btn btn-primary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#addQualificationModal">
                                                                    <i class="ri-add-line me-1"></i>Add First Qualification
                                                                </button> -->
                                                            </div>
                                                        <?php endif; ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="documents" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-4">
                                            <h5 class="card-title flex-grow-1 mb-0">Documents</h5>
                                            <div class="flex-shrink-0">
                                                <input class="form-control d-none" type="file" id="formFile">
                                                <label for="formFile" class="btn btn-primary"><i
                                                        class="ri-upload-2-fill me-1 align-bottom"></i> Upload
                                                    File</label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table class="table table-borderless align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th scope="col">File Name</th>
                                                                <th scope="col">Type</th>
                                                                <th scope="col">Size</th>
                                                                <th scope="col">Upload Date</th>
                                                                <th scope="col">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-primary-subtle text-primary rounded fs-20">
                                                                                <i class="ri-file-zip-fill"></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h6 class="fs-15 mb-0"><a
                                                                                    href="javascript:void(0)"
                                                                                    class="text-body">Artboard-documents.zip</a>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>Zip File</td>
                                                                <td>4.57 MB</td>
                                                                <td>12 Dec 2021</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-light btn-icon"
                                                                            id="dropdownMenuLink15"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="true">
                                                                            <i class="ri-equalizer-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            aria-labelledby="dropdownMenuLink15">
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-eye-fill me-2 align-middle text-muted"></i>View</a>
                                                                            </li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-download-2-fill me-2 align-middle text-muted"></i>Download</a>
                                                                            </li>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-delete-bin-5-line me-2 align-middle text-muted"></i>Delete</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-danger-subtle text-danger rounded fs-20">
                                                                                <i class="ri-file-pdf-fill"></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h6 class="fs-15 mb-0"><a
                                                                                    href="javascript:void(0);"
                                                                                    class="text-body">Bank Management
                                                                                    System</a></h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>PDF File</td>
                                                                <td>8.89 MB</td>
                                                                <td>24 Nov 2021</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-light btn-icon"
                                                                            id="dropdownMenuLink3"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="true">
                                                                            <i class="ri-equalizer-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            aria-labelledby="dropdownMenuLink3">
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-eye-fill me-2 align-middle text-muted"></i>View</a>
                                                                            </li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-download-2-fill me-2 align-middle text-muted"></i>Download</a>
                                                                            </li>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-delete-bin-5-line me-2 align-middle text-muted"></i>Delete</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-secondary-subtle text-secondary rounded fs-20">
                                                                                <i class="ri-video-line"></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h6 class="fs-15 mb-0"><a
                                                                                    href="javascript:void(0);"
                                                                                    class="text-body">Tour-video.mp4</a>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>MP4 File</td>
                                                                <td>14.62 MB</td>
                                                                <td>19 Nov 2021</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-light btn-icon"
                                                                            id="dropdownMenuLink4"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="true">
                                                                            <i class="ri-equalizer-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            aria-labelledby="dropdownMenuLink4">
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-eye-fill me-2 align-middle text-muted"></i>View</a>
                                                                            </li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-download-2-fill me-2 align-middle text-muted"></i>Download</a>
                                                                            </li>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-delete-bin-5-line me-2 align-middle text-muted"></i>Delete</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-success-subtle text-success rounded fs-20">
                                                                                <i class="ri-file-excel-fill"></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h6 class="fs-15 mb-0"><a
                                                                                    href="javascript:void(0);"
                                                                                    class="text-body">Account-statement.xsl</a>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>XSL File</td>
                                                                <td>2.38 KB</td>
                                                                <td>14 Nov 2021</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-light btn-icon"
                                                                            id="dropdownMenuLink5"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="true">
                                                                            <i class="ri-equalizer-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            aria-labelledby="dropdownMenuLink5">
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-eye-fill me-2 align-middle text-muted"></i>View</a>
                                                                            </li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-download-2-fill me-2 align-middle text-muted"></i>Download</a>
                                                                            </li>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-delete-bin-5-line me-2 align-middle text-muted"></i>Delete</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-info-subtle text-info rounded fs-20">
                                                                                <i class="ri-folder-line"></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h6 class="fs-15 mb-0"><a
                                                                                    href="javascript:void(0);"
                                                                                    class="text-body">Project
                                                                                    Screenshots Collection</a></h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>Floder File</td>
                                                                <td>87.24 MB</td>
                                                                <td>08 Nov 2021</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-light btn-icon"
                                                                            id="dropdownMenuLink6"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="true">
                                                                            <i class="ri-equalizer-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            aria-labelledby="dropdownMenuLink6">
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-eye-fill me-2 align-middle"></i>View</a>
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-download-2-fill me-2 align-middle"></i>Download</a>
                                                                            </li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-delete-bin-5-line me-2 align-middle"></i>Delete</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-danger-subtle text-danger rounded fs-20">
                                                                                <i class="ri-image-2-fill"></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h6 class="fs-15 mb-0"><a
                                                                                    href="javascript:void(0);"
                                                                                    class="text-body">Velzon-logo.png</a>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>PNG File</td>
                                                                <td>879 KB</td>
                                                                <td>02 Nov 2021</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-light btn-icon"
                                                                            id="dropdownMenuLink7"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="true">
                                                                            <i class="ri-equalizer-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            aria-labelledby="dropdownMenuLink7">
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-eye-fill me-2 align-middle"></i>View</a>
                                                                            </li>
                                                                            <li><a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-download-2-fill me-2 align-middle"></i>Download</a>
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item"
                                                                                    href="javascript:void(0);"><i
                                                                                        class="ri-delete-bin-5-line me-2 align-middle"></i>Delete</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-center mt-3">
                                                    <a href="javascript:void(0);" class="text-info"><i
                                                            class="mdi mdi-loading mdi-spin fs-20 align-middle me-2"></i>
                                                        Load more </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end tab-pane-->
                        </div>
                        <!--end tab-content-->
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->

        </div><!-- container-fluid -->
    </div><!-- End Page-content -->


    <div class="modal fade" id="SkillEditModel" tabindex="-1" aria-labelledby="SkillEditModelLabel" aria-modal="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="SkillEditModelLabel">Add Skills</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url() ?>AdminController/create_skill" method="POST">
                        <div class="row g-3">
                            <input type="hidden" name="teacher_id" value="<?= $teacher->teacher_id; ?>">
                            <input type="hidden" name="table_teacher_id" value="<?= $teacher->id; ?>">
                            <div class="col-lg-12">
                                <label for="skillsInput1" class="form-label">Skills</label>

                                <input type="text" class="form-control"
                                    placeholder="Skills: PHP, HTML, CSS, JavaScript, Python" name="skill"
                                    id="skillsInput1">
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <label for="DoneAt" class="form-label">Done At</label>
                                <input type="text" class="form-control" placeholder="From where you have studied"
                                    name="done_at" id="done_at">
                            </div><!--end col-->

                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" name="add_skill" value="1"
                                        class="btn btn-primary">Submit</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Qualification Model -->
    <div id="signupModals" class="modal fade" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 overflow-hidden">
                <div class="modal-header p-3">
                    <h4 class="card-title mb-0">Qualifications</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- <div class="alert alert-success  rounded-0 mb-0">
                    <p class="mb-0">Up to <span class="fw-semibold">50% OFF</span>, Hurry up before the stock ends</p>
                </div> -->
                <div class="modal-body">
                    <form method="POST" action="<?= base_url() ?>AdminController/create_qualification_teacher">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="school" class="form-label">School</label>
                                    <input type="text" class="form-control" placeholder="Enter your School/College"
                                        name="school" id="school">
                                    <input type="hidden" name="teacher_id" value="<?php echo $teacher->teacher_id; ?>">
                                </div>
                            </div><!--end col-->
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="degree" class="form-label">Degree</label>
                                    <input type="text" class="form-control" placeholder="Enter the Degree" name="degree"
                                        id="degree">
                                </div>
                            </div><!--end col-->
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="field_of_study" class="form-label">Field of Study</label>
                                    <input type="text" class="form-control" placeholder="Enter field of study"
                                        name="field_of_study" id="field_of_study">
                                </div>
                            </div><!--end col-->
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="grade" class="form-label">Grade</label>
                                    <input type="text" class="form-control" placeholder="Enter your grades" name="grade"
                                        id="grade">
                                </div>
                            </div><!--end col-->

                            <div class="col-6">
                                <div class="mb-3">

                                    <label class="form-label" for="start_date">Start
                                        Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date"
                                        data-provider="flatpickr" data-date-format="Y-m-d"
                                        data-default-date="2001-12-25">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">

                                    <label class="form-label" for="end_date">Ending
                                        Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date"
                                        data-provider="flatpickr" data-date-format="Y-m-d"
                                        data-default-date="2001-12-25">
                                </div>
                            </div>
                            <div class="col-12">

                                <div class="mb-3">
                                    <label for="message-text" class="form-label col-form-label">Description:</label>
                                    <textarea class="form-control" name="description" id="message-text"></textarea>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="text-end">
                                    <button type="submit" name="add_qualification" value="1"
                                        class="btn btn-primary">Submit</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->


    <?php include "footer.php"; ?>