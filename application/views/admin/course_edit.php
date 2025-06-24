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
                        <h4 class="mb-sm-0">Edit Course</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="courses_admin">Courses</a></li>
                                <li class="breadcrumb-item active">Edit Course</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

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

            <form action="<?= base_url() ?>CourseController/edit/<?= $course->id ?>" method="POST"
                enctype="multipart/form-data" class="needs-validation" novalidate>
                <input type="hidden" name="course_id" value="<?= htmlspecialchars($course->id ?? '') ?>">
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
                                <!-- What You'll Learn Section -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label" for="what-youll-learn-input">What You'll
                                                Learn</label>
                                            <textarea class="form-control" id="what-youll-learn-input"
                                                name="what_youll_learn" rows="4"
                                                placeholder="Enter what students will learn from this course"> <?php echo htmlspecialchars($course->learnings ?? ''); ?>
                                            </textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Requirements this Course -->
                                <div>
                                    <label class="form-label" for="requirements">Requirements</label>
                                    <div id="ckeditor-classic">
                                        <textarea name="requirements" id="requirements" class="ckeditor" required>
                                        <?= $course->requirements ?>
                                    </textarea>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="meta_title">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                        value="<?= htmlspecialchars($course->meta_title ?? '') ?>"
                                        placeholder="Enter Meta Title">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="slug">Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug"
                                        value="<?= htmlspecialchars($course->slug ?? '') ?>"
                                        placeholder="Enter Slug (URL)">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="meta_keywords">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                                        value="<?= htmlspecialchars($course->meta_keywords ?? '') ?>"
                                        placeholder="Enter Meta Keywords (comma separated)">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="order">Order of Representation</label>
                                    <input type="number" class="form-control" id="order" name="order"
                                        value="<?= htmlspecialchars($course->order ?? '') ?>"
                                        placeholder="Enter Order (number)">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="meta_description">Meta Description</label>
                                    <textarea class="form-control" id="meta_description" name="meta_description"
                                        rows="2"
                                        placeholder="Enter Meta Description"><?= htmlspecialchars($course->meta_description ?? '') ?></textarea>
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

                                        </div>
                                        <!-- end row -->

                                        <div class="row">

                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="selling-price-input">Selling
                                                        Price</label>
                                                    <div class="input-group has-validation mb-3">
                                                        <!-- <span class="input-group-text"
                                                            id="selling-price-addon">Rs</span> -->
                                                        <input type="text" class="form-control" id="selling-price-input"
                                                            name="selling_price"
                                                            value="<?= htmlspecialchars($course->selling_price ?? '') ?>"
                                                            placeholder="Enter selling price" required>
                                                        <div class="invalid-feedback">Please Enter selling price.</div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="actual-price-input">Actual
                                                        Price</label>
                                                    <div class="input-group mb-3">
                                                        <!-- <span class="input-group-text" id="actual-price-addon">Rs</span> -->
                                                        <input type="text" class="form-control" id="actual-price-input"
                                                            name="cost"
                                                            value="<?= htmlspecialchars($course->actual_price ?? '') ?>"
                                                            placeholder="Enter actual price">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="currency-select">Currency</label>
                                                    <select class="form-select" id="currency-select" name="currency" required>
                                                        <?php
                                                        $currencies = [
                                                            'USD' => 'US Dollar',
                                                            'INR' => 'Indian Rupee',
                                                            'EUR' => 'Euro',
                                                            'GBP' => 'British Pound',
                                                            'JPY' => 'Japanese Yen',
                                                            'AUD' => 'Australian Dollar',
                                                            'CAD' => 'Canadian Dollar',
                                                            'CNY' => 'Chinese Yuan',
                                                            'RUB' => 'Russian Ruble',
                                                            'ZAR' => 'South African Rand',
                                                            'SGD' => 'Singapore Dollar',
                                                            'BRL' => 'Brazilian Real',
                                                        ];
                                                        foreach ($currencies as $code => $label):
                                                            $selected = ($course->currency ?? 'USD') === $code ? 'selected' : '';
                                                            echo "<option value='$code' $selected>$code - $label</option>";
                                                        endforeach;
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="ending-date-input">Ending
                                                        Date</label>
                                                    <input type="date" class="form-control" id="ending-date-input"
                                                        name="ending_date"
                                                        value="<?php echo htmlspecialchars(date('Y-m-d', strtotime($course->ending_date))); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end row -->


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
                            <button type="submit" name="update_course" value="1" class="btn btn-success w-sm">Update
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
                                        <?php
                                        $status_options = [
                                            'active' => 'Active',
                                            'inactive' => 'Inactive',
                                            'draft' => 'Draft',
                                            'New' => 'New',
                                            'Inprogress' => 'In Progress - Upgrading',
                                            'Published' => 'Published',
                                            'PendingApproval' => 'Pending Approval',
                                            'Rejected' => 'Rejected',
                                            'Archived' => 'Archived',
                                            'Completed' => 'Completed',
                                            'Suspended' => 'Suspended',
                                            'Discontinued' => 'Discontinued',
                                        ];
                                        foreach ($status_options as $value => $label): ?>
                                            <option value="<?= $value ?>" <?= ($course->status == $value) ? 'selected' : '' ?>>
                                                <?= $label ?>
                                            </option>
                                        <?php endforeach; ?>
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
                                    <a href="<?= base_url() ?>create_category" target="_blank"
                                        class="float-end text-decoration-underline">Add New</a>
                                    Select course category
                                </p>
                                <select class="form-select" id="category-select" name="category" data-choices
                                    data-choices-search-false required>
                                    <option value="">Select Category</option>
                                    <?php if (!empty($categories)): ?>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= htmlspecialchars($cat->category_name) ?>"
                                                <?= ($course->in_category == $cat->category_name) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cat->category_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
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
                                $icons = [
                                    "ri-video-line me-1 text-primary",
                                    "ri-article-line me-1 text-success",
                                    "ri-download-line me-1 text-info",
                                    "ri-medal-line me-1 text-danger",
                                    "ri-infinity-line me-1 text-secondary",
                                    "ri-questionnaire-line me-1 text-dark",
                                    "ri-customer-service-line me-1 text-info",
                                    "ri-group-line me-1 text-success",
                                    "ri-eye-line me-1 text-warning",
                                    "ri-price-tag-3-line me-1 text-primary",
                                    "ri-refund-2-line me-1 text-danger",
                                    "ri-translate-2 me-1 text-secondary"
                                ];
                                $available_features = [
                                    "54.5 hours on-demand video",
                                    "3 articles",
                                    "Mobile access",
                                    "Certificate of completion",
                                    "Lifetime access",
                                    "Quizzes and Assignments",
                                    "Instructor Q&A Support",
                                    "Student community access",
                                    "Free preview available",
                                    "Discount offers available",
                                    "30-day money-back guarantee",
                                    "Multilingual subtitles"
                                ];

                                foreach ($available_features as $i => $feature):
                                    $is_checked = in_array($feature, $existing_key_features) ? 'checked' : '';
                                    $icon = isset($icons[$i]) ? $icons[$i] : '';
                                    ?>
                                    <div class="form-check mb-2">
                                        <input type="checkbox" class="form-check-input"
                                            id="feature_<?= $i ?>" name="key_features[]"
                                            value="<?= htmlspecialchars($feature) ?>" <?= $is_checked ?>>
                                        <label class="form-check-label" for="feature_<?= $i ?>">
                                            <i class="<?= $icon ?>"></i> <?= htmlspecialchars($feature) ?>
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

    <?php include "footer.php"; ?>
    <script>

        CKEDITOR.replace('about_course', {
            filebrowserUploadUrl: "<?= base_url() ?>ckeditor/file-upload",
            filebrowserUploadMethod: 'form'
        });

        CKEDITOR.replace('what_youll_learn', {
            filebrowserUploadUrl: "<?= base_url() ?>ckeditor/file-upload",
            filebrowserUploadMethod: 'form'
        });

        CKEDITOR.replace('requirements', {
            filebrowserUploadUrl: "<?= base_url() ?>ckeditor/file-upload",
            filebrowserUploadMethod: 'form'
        });

        // Listen for message from add category window
        window.addEventListener('message', function(event) {
            if (event.data && event.data.category) {
                // AJAX to reload categories
                fetch('<?= base_url('CourseController/get_categories_ajax') ?>')
                    .then(response => response.json())
                    .then(data => {
                        var select = document.getElementById('category-select');
                        if (!select) return;
                        select.innerHTML = '<option value="">Select Category</option>';
                        data.forEach(function(cat) {
                            var selected = (cat.category_name === event.data.category) ? 'selected' : '';
                            select.innerHTML += `<option value="${cat.category_name}" ${selected}>${cat.category_name}</option>`;
                        });
                        // Optionally, trigger change event if needed
                        select.dispatchEvent(new Event('change'));
                    });
            }
        });
    </script>