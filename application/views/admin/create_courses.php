<?php include "header.php"; ?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success" role="alert">
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Create Course</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Courses</a></li>
                                <li class="breadcrumb-item active">Create Course</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <form action="<?= base_url() ?>CourseController/index" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="Course-title-input">Course Title</label>
                                    <input type="text" class="form-control" name="title" id="Course-title-input"
                                        placeholder="Web Development using PHP" required>
                                </div>

                                <div>
                                    <label for="keyword" class="form-label">Keywords</label>
                                    <input type="text" class="form-control" name="keywords" id="keyword"
                                        placeholder="JQuery | HTML | AJAX | JavaScript | CSS" required>
                                </div>

                                <div class="mb-3 mt-3">
                                    <label class="form-label" for="Course-thumbnail-img">Thumbnail Image</label>
                                    <input class="form-control" id="Course-thumbnail-img" type="file"
                                        name="thumbnail_img" accept="image/png, image/gif, image/jpeg">
                                </div>


                                <!-- What You'll Learn -->
                                <div class="mb-3">
                                    <label class="form-label" for="what_youll_learn">What you'll learn</label>
                                    <textarea name="what_youll_learn" id="what_youll_learn" class="ckeditor"
                                        required> </textarea>
                                </div>

                                <!-- About this Course -->
                                <div class="mb-3">
                                    <label class="form-label" for="about_course">About this Course</label>
                                    <textarea name="about_course" id="about_course" class="ckeditor" required>

                                    </textarea>
                                </div>
                                <!-- Requirements this Course -->
                                <div class="mb-3">
                                    <label class="form-label" for="requirements">Requirements</label>
                                    <textarea name="requirements" id="requirements" class="ckeditor" required>

                                    </textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                        placeholder="Enter Meta Title">
                                </div>
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug"
                                        placeholder="Enter Slug (URL)">
                                </div>
                                <div class="mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                                        placeholder="Enter Meta Keywords (comma separated)">
                                </div>
                                <div class="mb-3">
                                    <label for="order" class="form-label">Order of Representation</label>
                                    <input type="number" class="form-control" id="order" name="order"
                                        placeholder="Enter Order (number)">
                                </div>
                                <div class="mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control" id="meta_description" name="meta_description"
                                        rows="2" placeholder="Enter Meta Description"></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-lg-0">
                                            <label for="reference_video_link" class="form-label">Referance
                                                link</label>
                                            <input type="text" class="form-control" name="reference_video_link"
                                                id="reference_video_link" required
                                                placeholder="https://www.youtube.com/watch?v=m70d24MiCPA">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-lg-0">
                                            <label for="choices-status-input" class="form-label">Status</label>
                                            <select class="form-select" name="status" data-choices required
                                                data-choices-search-false id="choices-status-input">
                                                <option value="New" selected>New</option>
                                                <option value="Inprogress">In Progress - Upgrading</option>
                                                <option value="Published">Published</option>
                                                <option value="Draft">Draft</option>
                                                <option value="PendingApproval">Pending Approval</option>
                                                <option value="Rejected">Rejected</option>
                                                <option value="Archived">Archived</option>
                                                <option value="Completed">Completed</option>
                                                <option value="Suspended">Suspended</option>
                                                <option value="Discontinued">Discontinued</option>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div>
                                            <label for="datepicker-deadline-input" class="form-label">Ending
                                                Date</label>
                                            <input type="date" class="form-control" id="datepicker-deadline-input"
                                                required name="ending_date" placeholder="" data-provider="flatpickr">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Pricing</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <label for="choices-text-input" class="form-label">Selling</label>
                                    <input class="form-control" id="choices-text-input" name="selling_price" required
                                        data-choices-limit="Required Limit" placeholder="Enter the selling price"
                                        type="text" value="RS 2500" />
                                </div>

                                <div class="mt-2">
                                    <label for="choices-text-input" class="form-label">Actual</label>
                                    <input class="form-control" id="choices-text-input" name="cost" required
                                        data-choices-limit="Required Limit" placeholder="Enter your cost" type="text"
                                        value="RS 1339" />
                                </div>
                                <div class="mt-2">
                                    <label for="currency-select" class="form-label">Currency</label>
                                    <select class="form-select" id="currency-select" name="currency" required>
                                        <option value="USD" data-icon="ri-money-dollar-circle-line">USD - US Dollar
                                        </option>
                                        <option value="INR" data-icon="ri-money-rupee-circle-line">INR - Indian Rupee
                                        </option>
                                        <option value="EUR" data-icon="ri-money-euro-circle-line">EUR - Euro</option>
                                        <option value="GBP" data-icon="ri-money-pound-circle-line">GBP - British Pound
                                        </option>
                                        <option value="JPY" data-icon="ri-money-yen-circle-line">JPY - Japanese Yen
                                        </option>
                                        <option value="AUD" data-icon="ri-money-dollar-circle-line">AUD - Australian
                                            Dollar</option>
                                        <option value="CAD" data-icon="ri-money-dollar-circle-line">CAD - Canadian
                                            Dollar</option>
                                        <option value="CNY" data-icon="ri-money-cny-circle-line">CNY - Chinese Yuan
                                        </option>
                                        <option value="RUB" data-icon="ri-money-ruble-circle-line">RUB - Russian Ruble
                                        </option>
                                        <option value="ZAR" data-icon="ri-money-cny-circle-line">ZAR - South African
                                            Rand</option>
                                        <option value="SGD" data-icon="ri-money-dollar-circle-line">SGD - Singapore
                                            Dollar</option>
                                        <option value="BRL" data-icon="ri-money-dollar-circle-line">BRL - Brazilian Real
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <!-- end card body -->

                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Key Elements</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <p class="text-muted mb-2">
                                        <a href="<?= base_url() ?>create_category" target="_blank"
                                            class="float-end text-decoration-underline">Add New</a>
                                        Select course category
                                    </p>
                                    <label for="choices-categories-input" class="form-label">Categories</label>
                                    <select class="form-select" name="category" data-choices data-choices-search-false
                                        required id="choices-categories-input">
                                        <?php if (!empty($all_categories)): ?>
                                            <?php foreach ($all_categories as $cat): ?>
                                                <option value="<?= $cat->category_name ?>" <?= ($cat == $cat->category_name) ? 'selected' : '' ?>>
                                                    <?= $cat->category_name ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Key Features</label>

                                    <div class="form-check form-check-primary mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureVideo"
                                            name="key_features[]" value="54.5 hours on-demand video" checked>
                                        <label class="form-check-label" for="featureVideo">
                                            <i class="ri-video-line me-1 text-primary"></i> 54.5 hours on-demand
                                            video
                                        </label>
                                    </div>

                                    <div class="form-check form-check-success mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureArticles"
                                            name="key_features[]" value="3 articles" checked>
                                        <label class="form-check-label" for="featureArticles">
                                            <i class="ri-article-line me-1 text-success"></i> 3 articles
                                        </label>
                                    </div>

                                    <div class="form-check form-check-info mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureResources"
                                            name="key_features[]" value="249 downloadable resources" checked>
                                        <label class="form-check-label" for="featureResources">
                                            <i class="ri-download-line me-1 text-info"></i> 249 downloadable
                                            resources
                                        </label>
                                    </div>

                                    <div class="form-check form-check-warning mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureAccess"
                                            name="key_features[]" value="Access on mobile and TV" checked>
                                        <label class="form-check-label" for="featureAccess">
                                            <i class="ri-smartphone-line me-1 text-warning"></i> Access on mobile
                                            and TV
                                        </label>
                                    </div>

                                    <div class="form-check form-check-secondary mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureLifetime"
                                            name="key_features[]" value="Lifetime access">
                                        <label class="form-check-label" for="featureLifetime">
                                            <i class="ri-infinity-line me-1 text-secondary"></i> Lifetime access
                                        </label>
                                    </div>

                                    <div class="form-check form-check-danger mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureCertificate"
                                            name="key_features[]" value="Certificate of completion">
                                        <label class="form-check-label" for="featureCertificate">
                                            <i class="ri-medal-line me-1 text-danger"></i> Certificate of completion
                                        </label>
                                    </div>

                                    <div class="form-check form-check-dark mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureAssignments"
                                            name="key_features[]" value="Quizzes and Assignments">
                                        <label class="form-check-label" for="featureAssignments">
                                            <i class="ri-questionnaire-line me-1 text-dark"></i> Quizzes and
                                            Assignments
                                        </label>
                                    </div>

                                    <div class="form-check form-check-info mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureSupport"
                                            name="key_features[]" value="Instructor Q&A Support">
                                        <label class="form-check-label" for="featureSupport">
                                            <i class="ri-customer-service-line me-1 text-info"></i> Instructor Q&A
                                            Support
                                        </label>
                                    </div>

                                    <div class="form-check form-check-success mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureCommunity"
                                            name="key_features[]" value="Student community access">
                                        <label class="form-check-label" for="featureCommunity">
                                            <i class="ri-group-line me-1 text-success"></i> Student community access
                                        </label>
                                    </div>

                                    <div class="form-check form-check-warning mb-2">
                                        <input class="form-check-input" type="checkbox" id="featurePreview"
                                            name="key_features[]" value="Free preview available">
                                        <label class="form-check-label" for="featurePreview">
                                            <i class="ri-eye-line me-1 text-warning"></i> Free preview available
                                        </label>
                                    </div>

                                    <div class="form-check form-check-outline form-check-primary mb-2">
                                        <input class="form-check-input" type="checkbox" id="featurePromo"
                                            name="key_features[]" value="Discount offers available">
                                        <label class="form-check-label" for="featurePromo">
                                            <i class="ri-price-tag-3-line me-1 text-primary"></i> Discount offers
                                            available
                                        </label>
                                    </div>

                                    <div class="form-check form-check-outline form-check-danger mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureMoneyBack"
                                            name="key_features[]" value="30-day money-back guarantee">
                                        <label class="form-check-label" for="featureMoneyBack">
                                            <i class="ri-refund-2-line me-1 text-danger"></i> 30-day money-back
                                            guarantee
                                        </label>
                                    </div>

                                    <div class="form-check form-check-outline form-check-secondary mb-2">
                                        <input class="form-check-input" type="checkbox" id="featureMultilingual"
                                            name="key_features[]" value="Multilingual subtitles">
                                        <label class="form-check-label" for="featureMultilingual">
                                            <i class="ri-translate-2 me-1 text-secondary"></i> Multilingual
                                            subtitles
                                        </label>
                                    </div>
                                </div>

                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Members</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="choices-lead-input" class="form-label">Team Lead</label>
                                    <select class="form-select" name="instructors" data-choices required
                                        data-choices-search-false id="choices-lead-input">
                                        <option value="Brent Gonzalez" selected>Brent Gonzalez</option>
                                        <option value="Darline Williams">Darline Williams</option>
                                        <option value="Sylvia Wright">Sylvia Wright</option>
                                        <option value="Ellen Smith">Ellen Smith</option>
                                        <option value="Jeffrey Salazar">Jeffrey Salazar</option>
                                        <option value="Mark Williams">Mark Williams</option>
                                    </select>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                        <div class="text-end mb-4">
                            <button type="reset" class="btn btn-primary w-sm">Reset</button>
                            <button type="submit" name="add_course" value="1"
                                class="btn btn-success btn-label waves-effect waves-light"><i
                                    class="ri-check-double-line label-icon align-middle fs-16 me-2"></i> Create
                                Course</button>
                        </div>
                    </div>
                    <!-- end col -->
                    <!-- end row -->
                </div>
            </form>
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->



    <!-- Modal -->
    <div class="modal fade" id="inviteMembersModal" tabindex="-1" aria-labelledby="inviteMembersModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header p-3 ps-4 bg-success-subtle">
                    <h5 class="modal-title" id="inviteMembersModalLabel">Members</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="search-box mb-3">
                        <input type="text" class="form-control bg-light border-light" placeholder="Search here...">
                        <i cla"ri-search-line search-icon"></i>
                    </div>

                    <div class="mb-4 d-flex align-items-center">
                        <div class="me-2">
                            <h5 class="mb-0 fs-13">Members :</h5>
                        </div>
                        <div class="avatar-group justify-content-center">
                            <a href="javascript: void(0);" class="avatar-group-item" data-bs-toggle="tooltip"
                                data-bs-trigger="hover" data-bs-placement="top" title="Brent Gonzalez">
                                <div class="avatar-xs">
                                    <img src="<?= base_url() ?>assets/images/users/avatar-3.jpg" alt=""
                                        class="rounded-circle img-fluid">
                                </div>
                            </a>
                            <a href="javascript: void(0);" class="avatar-group-item" data-bs-toggle="tooltip"
                                data-bs-trigger="hover" data-bs-placement="top" title="Sylvia Wright">
                                <div class="avatar-xs">
                                    <div class="avatar-title rounded-circle bg-secondary">
                                        S
                                    </div>
                                </div>
                            </a>
                            <a href="javascript: void(0);" class="avatar-group-item" data-bs-toggle="tooltip"
                                data-bs-trigger="hover" data-bs-placement="top" title="Ellen Smith">
                                <div class="avatar-xs">
                                    <img src="<?= base_url() ?>assets/images/users/avatar-4.jpg" alt=""
                                        class="rounded-circle img-fluid">
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="mx-n4 px-4" data-simplebar style="max-height: 225px;">
                        <div class="vstack gap-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <img src="<?= base_url() ?>assets/images/users/avatar-2.jpg" alt=""
                                        class="img-fluid rounded-circle">
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">Nancy Martino</a>
                                    </h5>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-light btn-sm">Add</button>
                                </div>
                            </div>
                            <!-- end member item -->
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <div class="avatar-title bg-danger-subtle text-danger rounded-circle">
                                        HB
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">Henry Baird</a>
                                    </h5>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-light btn-sm">Add</button>
                                </div>
                            </div>
                            <!-- end member item -->
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <img src="<?= base_url() ?>assets/images/users/avatar-3.jpg" alt=""
                                        class="img-fluid rounded-circle">
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">Frank Hook</a></h5>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-light btn-sm">Add</button>
                                </div>
                            </div>
                            <!-- end member item -->
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <img src="<?= base_url() ?>assets/images/users/avatar-4.jpg" alt=""
                                        class="img-fluid rounded-circle">
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">Jennifer Carter</a>
                                    </h5>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-light btn-sm">Add</button>
                                </div>
                            </div>
                            <!-- end member item -->
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <div class="avatar-title bg-success-subtle text-success rounded-circle">
                                        AC
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">Alexis Clarke</a>
                                    </h5>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-light btn-sm">Add</button>
                                </div>
                            </div>
                            <!-- end member item -->
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs flex-shrink-0 me-3">
                                    <img src="<?= base_url() ?>assets/images/users/avatar-7.jpg" alt=""
                                        class="img-fluid rounded-circle">
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">Joseph Parker</a>
                                    </h5>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-light btn-sm">Add</button>
                                </div>
                            </div>
                            <!-- end member item -->
                        </div>
                        <!-- end list -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light w-xs" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success w-xs">Invite</button>
                </div>
            </div>
            <!-- end modal-content -->
        </div>
        <!-- modal-dialog -->
    </div>
    <!-- end modal -->


    <?php
    include "footer.php"
        ?>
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
      /*  window.addEventListener('message', function (event) {
            if (event.data && event.data.category) {
                // AJAX to reload categories
                fetch('<?= base_url('CourseController/get_categories_ajax') ?>')
                    .then(response => response.json())
                    .then(data => {
                        var select = document.getElementById('choices-categories-input');
                        if (!select) return;
                        select.innerHTML = '<option value="">Select Category</option>';
                        data.forEach(function (cat) {
                            var selected = (cat.category_name === event.data.category) ? 'selected' : '';
                            select.innerHTML += `<option value="${cat.category_name}" ${selected}>${cat.category_name}</option>`;
                        });
                        // Optionally, trigger change event if needed
                        select.dispatchEvent(new Event('change'));
                    });
            }
        }); */
document.addEventListener('DOMContentLoaded', function () {
    const selectElement = document.getElementById('category-select');
    const categoryChoices = new Choices(selectElement, {
        searchEnabled: false,
        shouldSort: false
    });

    // Auto-fetch and update categories on page load (or trigger elsewhere if needed)
    fetch('<?= base_url('CourseController/get_categories_ajax') ?>')
        .then(response => response.json())
        .then(data => {
            categoryChoices.clearChoices(); // Clear existing options

            // Add default option
            categoryChoices.setChoices([
                { value: '', label: 'Select Category', selected: false, disabled: false }
            ], 'value', 'label', false);

            // Add fetched categories
            data.forEach(cat => {
                categoryChoices.setChoices([{
                    value: cat.category_name,
                    label: cat.category_name
                }], 'value', 'label', false);
            });
        })
        .catch(error => {
            console.error('Error fetching categories:', error);
        });
});
</script>
