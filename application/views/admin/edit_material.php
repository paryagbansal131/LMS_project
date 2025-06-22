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
                        <h4 class="mb-sm-0">Edit Material</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-8 mx-auto">
                    <div class="flex-grow-1 mb-3 mt-3">
                        <h4 class="fs-16 mb-1"><?= $chapter->name_chapter ?></h4>
                        <p class="text-muted mb-0">Edit the learning Material for students.</p>
                    </div>

                    <form action="<?= base_url() ?>CourseController/edit_chapter/<?=$chapter->id?>" method="POST" class="row g-3">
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
                                            <input type="text" class="form-control"
                                                value="<?= $chapter->name_chapter ?>" id="fullnameInput"
                                                name="book_name" placeholder="Enter name of Book">
                                            <input type="hidden" name="course_id" value="<?= $chapter->course_id ?> "
                                                id="course_id">
                                            <input type="hidden" name="topic_id" value="<?= $chapter->id ?> "
                                                id="topic_id">
                                        </div>
                                        <div class="col-lg-12 mt-3">
                                            <div class="card">
                                                <div class="card-header">
                                                    <label class="form-label" for="book_material">Material:
                                                    </label>
                                                </div><!-- end card header -->
                                                
                                                <div class="card-body">
                                                     <textarea class="form-control" id="book_material"
                                                    name="book_material" rows="4" class="ckeditor" required
                                                    placeholder="Enter what students will learn from this course"> <?= $chapter->material  ?>
                                                    </textarea>
                                                </div><!-- end card-body -->
                                            </div>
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
                                                <option value="">Choose..</option>
                                                <option value="one" <?= ($chapter->chapter_formatting ?? '') == 'one' ? 'selected' : '' ?>>one</option>
                                                <option value="two" <?= ($chapter->chapter_formatting ?? '') == 'two' ? 'selected' : '' ?>>two</option>
                                                <option value="three" <?= ($chapter->chapter_formatting ?? '') == 'three' ? 'selected' : '' ?>>three</option>
                                            </select>
                                        </div>
                                        <div class=" col-md-6 form-check form-check-dark mb-3 mt-3">
                                            <input class="form-check-input" name="custom_type" type="checkbox"
                                                id="formCheck12" <?= ($chapter->custom_type ?? false) ? 'checked' : '' ?>>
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
                                        Common chapter settings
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
                                                    name="availability">
                                                    <option value="">Choose...</option>
                                                    <option value="one" <?= ($chapter->availability ?? '') == 'one' ? 'selected' : '' ?>>one</option>
                                                    <option value="two" <?= ($chapter->availability ?? '') == 'two' ? 'selected' : '' ?>>two</option>
                                                    <option value="three" <?= ($chapter->availability ?? '') == 'three' ? 'selected' : '' ?>>three</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-lg-3 ">
                                                <label for="id_number" class="form-label">Id Number</label>
                                            </div>
                                            <div class="col-lg-9">
                                                <input type="text" class="form-control" id="id_number" name="id_number"
                                                    value="<?= $chapter->id_number  ?>"
                                                    placeholder="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-3 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="sub_chapter" value="1"
                                        id="gridCheck">
                                    <label class="form-check-label" for="gridCheck">
                                        Check if Subchapter
                                    </label>
                                </div>
                            </div>
                            <div class="form-group" id="parentChapterSection" style="display: none;">
                                <label for="parent_chapter_id">Parent Chapter</label>
                                <select name="parent_chapter_id" class="form-control" id="parent_chapter_id">
                                    <option value="">— None (This is a Main Chapter) —</option>
                                    <?php if (!empty($main_chapters)): ?>
                                        <?php foreach ($main_chapters as $chapter): ?>
                                            <option value="<?= $chapter->id; ?>">
                                                Chapter <?= $chapter->chapter_order; ?>:
                                                <?= html_escape($chapter->name_chapter); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="text-end">
                                    <button type="submit" name="update_material" value="1" class="btn btn-primary">Edit this
                                        material</button>
                                    <div class="col-1 mb-3 text-end">
                                        <a href="<?= base_url() ?>list_chapters/<?= $chapter->topic_id ?>"
                                            class="btn btn-primary w-100"><i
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
        CKEDITOR.replace('book_material', {
            filebrowserUploadUrl: "<?=base_url()?>ckeditor/file-upload",
            filebrowserUploadMethod: 'form'
        }); 
        
        
         document.addEventListener('DOMContentLoaded', function () {
            const checkbox = document.getElementById('gridCheck');
            const parentSelect = document.getElementById('parent_chapter_id');
            const parentSection = document.getElementById('parentChapterSection');

            function toggleParentSection() {
                if (checkbox.checked) {
                    parentSection.style.display = '';
                } else {
                    parentSection.style.display = 'none';
                    parentSelect.value = '';
                }
            }

            checkbox.addEventListener('change', toggleParentSection);

            // Initial state on page load
            toggleParentSection();
        });
        </script>