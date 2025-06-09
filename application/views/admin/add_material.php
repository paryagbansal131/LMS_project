<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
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
            <!-- start page title -->
            <div class="row ">
                <div class="col-8 mx-auto">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Add Material</h4>

                        <!-- <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Course </a></li>
                                        <li class="breadcrumb-item active">Add learning Material</li>
                                    </ol>
                                </div> -->

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-8 mx-auto">
                    <div class="flex-grow-1 mb-3 mt-3">
                        <h4 class="fs-16 mb-1"><?= $topic->topic_name ?></h4>
                        <p class="text-muted mb-0">Here Add the learning Material for students.</p>
                    </div>

                    <form action="<?= base_url()?>CourseController/add_material" method="POST" class="row g-3">
                        <div class="accordion" id="default-accordion-example">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        General
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#default-accordion-example">
                                    <div class="accordion-body">
                                        <div class="col-md-12">
                                            <label for="fullnameInput" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="fullnameInput" name="book_name"
                                                placeholder="Enter name of Book">
                                            <input type="hidden" name="course_id" value="<?= $topic->course_id ?> " id="course_id">
                                            <input type="hidden" name="topic_id" value="<?= $topic->id ?> " id="topic_id">
                                        </div>
                                        <div class="mb-3 mt-3">
                                            <label class="form-label" for="material">Material: </label>
                                            <textarea name="material" name="book_material" id="material"
                                                class="ckeditor" required>
                                    </textarea>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Appearance
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#default-accordion-example">
                                    <div class="accordion-body">
                                        <div class="col-md-12">
                                            <label for="chapter_formatting" class="form-label">Chapter
                                                Formatting</label>
                                            <select id="chapter_formatting" name="chapter_formatting"
                                                class="form-select">
                                                <option selected>Choose..</option>
                                                <option value="">one</option>
                                                <option value="">one</option>
                                                <option value="">one</option>
                                            </select>
                                        </div>
                                        <div class=" col-md-6 form-check form-check-dark mb-3 mt-3">
                                            <input class="form-check-input" name="custom_tile" type="checkbox"
                                                id="formCheck12" checked>
                                            <label class="form-check-label" for="formCheck12">
                                                Custom Tiles
                                            </label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        Common module settings
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#default-accordion-example">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label for="availablity_setting" class="form-label">Availability</label>
                                            </div>
                                            <div class="col-lg-9">
                                                <select id="availablity_setting" class="form-select"
                                                    name="availablity_setting">
                                                    <option selected>Choose...</option>
                                                    <option value="one"> one</option>
                                                    <option value="one"> one</option>
                                                    <option value="one"> one</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-lg-3 ">
                                                <label for="id_number" class="form-label">Id Number</label>
                                            </div>
                                            <div class="col-lg-9">
                                                <input type="text" class="form-control" id="id_number" name="id_number"
                                                    placeholder="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-3 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="sub_chapter" value="1" id="gridCheck">
                                    <label class="form-check-label" for="gridCheck">
                                        Check if Subchapter
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="text-end">
                                    <button type="submit" name="add_material" value="1" class="btn btn-primary">Add this material</button>
                                    <div class="col-1 mb-3 text-end">
                                        <a href="<?= base_url() ?>book_material_admin" class="btn btn-primary w-100"><i
                                        class="ri-arroe-fill align-bottom ms-1"></i> Book </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    <?php
    include "footer.php";
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll('.ckeditor').forEach(editorEl => {
                ClassicEditor
                    .create(editorEl)
                    .catch(error => {
                        console.error(error);
                    });
            });
        });
    </script>