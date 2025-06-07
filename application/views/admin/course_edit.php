<?php
include "header.php";

// Decode existing key features from JSON
$existing_key_features = array();
if (!empty($course->key_features)) {
    $decoded_features = json_decode($course->key_features, true);
    if (is_array($decoded_features)) {
        $existing_key_features = $decoded_features;
    }
}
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
                        <h4 class="mb-sm-0">Edit Course</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Ecommerce</a></li>
                                <li class="breadcrumb-item"><a href="courses_admin">Courses</a></li>
                                <li class="breadcrumb-item active">Edit Course</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Course Basic Information -->
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="course-title-input">Course Title</label>
                                    <input type="text" class="form-control" id="course-title-input" name="title"
                                        value="<?php echo htmlspecialchars($course->title ?? ''); ?>"
                                        placeholder="Enter course title" required>
                                    <div class="invalid-feedback">Please Enter a course title.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="keywords-input">Keywords</label>
                                    <input type="text" class="form-control" id="keywords-input" name="keywords"
                                        value="<?php echo htmlspecialchars($course->keywords ?? ''); ?>"
                                        placeholder="Enter keywords (comma separated)">
                                </div>

                                <div>
                                    <label>About Course</label>
                                    <div id="ckeditor-classic">
                                        <textarea name="about_course" class="form-control" rows="6"
                                            placeholder="Enter course description"> <?php echo htmlspecialchars($course->about_course ?? ''); ?>
                                        </textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->

                        <!-- Course Media -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Course Media</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-4">
                                    <h5 class="fs-14 mb-1">Course Thumbnail</h5>
                                    <p class="text-muted">Add Course thumbnail image.</p>
                                    <div class="text-center">
                                        <div class="position-relative d-inline-block">
                                            <div class="position-absolute top-100 start-100 translate-middle">
                                                <label for="thumbnail-image-input" class="mb-0" data-bs-toggle="tooltip"
                                                    data-bs-placement="right" title="Select Image">
                                                    <div class="avatar-xs">
                                                        <div
                                                            class="avatar-title bg-light border rounded-circle text-muted cursor-pointer">
                                                            <i class="ri-image-fill"></i>
                                                        </div>
                                                    </div>
                                                </label>
                                                <input class="form-control d-none" id="thumbnail-image-input"
                                                    name="thumbnail_img" type="file"
                                                    accept="image/png, image/gif, image/jpeg">
                                            </div>
                                            <div class="avatar-lg">
                                                <div class="avatar-title bg-light rounded">
                                                    <?php if (!empty($course->thumbnail_img)): ?>
                                                        <img src="<?php echo base_url('uploads/thumbnails/' . $course->thumbnail_img); ?>"
                                                            id="course-thumbnail-img" class="avatar-md h-auto" />
                                                    <?php else: ?>
                                                        <img src="" id="course-thumbnail-img" class="avatar-md h-auto"
                                                            style="display: none;" />
                                                        <i class="ri-image-line fs-4 text-muted"></i>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="reference-video-input">Reference Video Link</label>
                                    <input type="url" class="form-control" id="reference-video-input"
                                        name="reference_video_link"
                                        value="<?php echo htmlspecialchars($course->course_trailer ?? ''); ?>"
                                        placeholder="Enter YouTube or video URL">
                                </div>
                            </div>
                        </div>
                        <!-- end card -->

                        <!-- Course Details -->
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#course-general-info"
                                            role="tab">
                                            General Info
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- end card header -->
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="course-general-info" role="tabpanel">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label"
                                                        for="instructors-input">Instructors</label>
                                                    <input type="text" class="form-control" id="instructors-input"
                                                        name="instructors"
                                                        value="<?php echo htmlspecialchars($course->by_instructor ?? ''); ?>"
                                                        placeholder="Enter instructor names">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="course-rating-input">Course
                                                        Rating</label>
                                                    <input type="number" class="form-control" id="course-rating-input"
                                                        name="course_rating"
                                                        value="<?php echo htmlspecialchars($course->rating ?? ''); ?>"
                                                        placeholder="Enter rating (0-5)" min="0" max="5" step="0.1">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end row -->

                                        <div class="row">
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="total-lessons-input">Total
                                                        Lessons</label>
                                                    <input type="number" class="form-control" id="total-lessons-input"
                                                        name="total_lessons"
                                                        value="<?php echo htmlspecialchars($course->total_lessons ?? ''); ?>"
                                                        placeholder="Total lessons" required>
                                                    <div class="invalid-feedback">Please Enter total lessons.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="selling-price-input">Selling
                                                        Price</label>
                                                    <div class="input-group has-validation mb-3">
                                                        <span class="input-group-text" id="selling-price-addon">$</span>
                                                        <input type="number" class="form-control"
                                                            id="selling-price-input" name="selling_price"
                                                            value="<?php echo htmlspecialchars($course->selling_price ?? ''); ?>"
                                                            placeholder="Enter selling price" aria-label="Price"
                                                            aria-describedby="selling-price-addon" required>
                                                        <div class="invalid-feedback">Please Enter selling price.</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="actual-price-input">Actual
                                                        Price</label>
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text" id="actual-price-addon">$</span>
                                                        <input type="number" class="form-control"
                                                            id="actual-price-input" name="cost"
                                                            value="<?php echo htmlspecialchars($course->actual_price ?? ''); ?>"
                                                            placeholder="Enter actual price" aria-label="cost"
                                                            aria-describedby="actual-price-addon">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="ending-date-input">Ending
                                                        Date</label>
                                                    <input type="date" class="form-control" id="ending-date-input"
                                                        name="ending_date"
                                                        value="<?php echo htmlspecialchars($course->ending_date ?? ''); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end row -->

                                        <!-- What You'll Learn Section -->
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="what-youll-learn-input">What You'll
                                                        Learn</label>
                                                    <textarea class="form-control" id="what-youll-learn-input"
                                                        name="what_youll_learn" rows="4"
                                                        placeholder="Enter what students will learn from this course">
<?php echo htmlspecialchars($course->learnings ?? ''); ?>
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end row -->
                                    </div>
                                    <!-- end tab-pane -->
                                </div>
                                <!-- end tab content -->
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <div class="text-end mb-3">
                            <button type="submit" name="update_course" class="btn btn-success w-sm">Update
                                Course</button>
                            <a href="courses_admin" class="btn btn-secondary w-sm ms-2">Cancel</a>
                        </div>
                    </div>
                    <!-- end col -->

                    <div class="col-lg-4">
                        <!-- Publish Settings -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="status-select" class="form-label">Status</label>
                                    <select class="form-select" id="status-select" name="status" data-choices
                                        data-choices-search-false>
                                        <option value="active" <?php echo ($course->status == 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ($course->status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                        <option value="draft" <?php echo ($course->status == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    </select>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <!-- Course Categories -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Course Category</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-2">
                                    <a href="#" class="float-end text-decoration-underline">Add New</a>
                                    Select course category
                                </p>
                                <select class="form-select" id="category-select" name="category" data-choices
                                    data-choices-search-false>
                                    <option value="">Select Category</option>
                                    <option value="Programming" <?php echo ($course->in_category == 'Programming') ? 'selected' : ''; ?>>Programming</option>
                                    <option value="Design" <?php echo ($course->in_category == 'Design') ? 'selected' : ''; ?>>Design</option>
                                    <option value="Business" <?php echo ($course->in_category == 'Business') ? 'selected' : ''; ?>>Business</option>
                                    <option value="Marketing" <?php echo ($course->in_category == 'Marketing') ? 'selected' : ''; ?>>Marketing</option>
                                    <option value="Photography" <?php echo ($course->in_category == 'Photography') ? 'selected' : ''; ?>>Photography</option>
                                    <option value="Music" <?php echo ($course->in_category == 'Music') ? 'selected' : ''; ?>>Music</option>
                                    <option value="Lifestyle" <?php echo ($course->in_category == 'Lifestyle') ? 'selected' : ''; ?>>Lifestyle</option>
                                    <option value="Health & Fitness" <?php echo ($course->in_category == 'Health & Fitness') ? 'selected' : ''; ?>>Health & Fitness</option>
                                </select>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <!-- Key Features -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Key Features</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-3">Select the key features of this course</p>

                                <?php
                                $available_features = [
                                    "54.5 hours on-demand video",
                                    "3 articles",
                                    "Mobile access",
                                    "Certificate of completion",
                                    "Lifetime access",
                                    "Full lifetime access",
                                    "Access on mobile and TV",
                                    "Assignments",
                                    "Closed captions",
                                    "30-Day Money-Back Guarantee"
                                ];

                                foreach ($available_features as $feature):
                                    $is_checked = in_array($feature, $existing_key_features) ? 'checked' : '';
                                    ?>
                                    <div class="form-check mb-2">
                                        <input type="checkbox" class="form-check-input"
                                            id="feature_<?php echo md5($feature); ?>" name="key_features[]"
                                            value="<?php echo htmlspecialchars($feature); ?>" <?php echo $is_checked; ?>>
                                        <label class="form-check-label" for="feature_<?php echo md5($feature); ?>">
                                            <?php echo htmlspecialchars($feature); ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <!-- Course Summary -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Course Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted">Course ID:</td>
                                                <td class="fw-medium">#<?php echo $course->id ?? 'N/A'; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Created:</td>
                                                <td class="fw-medium">
                                                    <?php echo date('M d, Y', strtotime($course->created_at ?? 'now')); ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Last Updated:</td>
                                                <td class="fw-medium">
                                                    <?php echo $course->last_updated ? date('M d, Y', strtotime($course->last_updated)) : 'Never'; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Current Status:</td>
                                                <td>
                                                    <span
                                                        class="badge bg-<?php echo ($course->status == 'active') ? 'success' : (($course->status == 'draft') ? 'warning' : 'danger'); ?>">
                                                        <?php echo ucfirst($course->status ?? 'active'); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
            </form>

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <!-- Success/Error Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('info')): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('info'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php include "footer.php"; ?>

    <script>
        // Handle thumbnail image preview
        document.getElementById('thumbnail-image-input').addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('course-thumbnail-img');

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        // Form validation
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Debug: Log selected key features
        document.addEventListener('DOMContentLoaded', function () {
            const checkboxes = document.querySelectorAll('input[name="key_features[]"]');
            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    const selected = Array.from(document.querySelectorAll('input[name="key_features[]"]:checked'))
                        .map(cb => cb.value);
                    console.log('Selected features:', selected);
                });
            });
        });
    </script>