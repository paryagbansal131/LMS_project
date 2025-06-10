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
                <div class="col-12 ">
                    <div class="flex-grow-1 mb-3 mt-3">
                        <h4 class="fs-16 mb-1"><?php if (isset($course_name)): ?>
                                <h1>Course: <?= htmlspecialchars($course_name) ?></h1>
                            <?php endif; ?>
                        </h4>
                        <p class="text-muted mb-0">Here's the learning Material for students.</p>
                    </div>
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h3 class="mb-sm-0"><?php if (isset($topic_name)): ?>
                                Topic: <?= htmlspecialchars($topic_name) ?>
                            <?php endif; ?>
                        </h3>
                    </div>


                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div>
                            <div class="tab-content pt-4 text-muted">
                                <div class="tab-pane active" id="overview-tab" role="tabpanel">
                                    <div class="row">
                                        <div class="col-xxl-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <h3>Table of Contents</h3>
                                                        <hr>
                                                        <div class="chapter-list">
                                                            <?php if (!empty($chapters)): ?>
                                                                <?php foreach ($chapters as $chapter): ?>
                                                                    <?php
                                                                    // Determine the display order and styling
                                                                    $is_subchapter = ($chapter->parent_chapter_id !== NULL);
                                                                    $order_text = $is_subchapter
                                                                        ? $chapter->chapter_order . '.' . $chapter->sub_chapter_order
                                                                        : $chapter->chapter_order;
                                                                    $indent_style = $is_subchapter ? 'style="margin-left: 40px;"' : '';
                                                                    ?>

                                                                    <div class="chapter-item" <?= $indent_style; ?>>
                                                                        <strong><?= $order_text; ?>.
                                                                            <?= html_escape($chapter->name_chapter); ?></strong>

                                                                        <div class="float-right">
                                                                            <a href="<?= site_url('edit_chapter/' . $chapter->id); ?>"
                                                                                class="btn btn-sm btn-info">Edit</a>
                                                                            <a href="<?= site_url('delete_chapter/' . $chapter->id); ?>"
                                                                                class="btn btn-sm btn-danger"
                                                                                onclick="return confirm('Are you sure? This will also delete any sub-topics.')">Delete</a>
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                <?php endforeach; ?>
                                                            <?php else: ?>
                                                                <p>No chapters have been added to this topic yet.</p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <a href="<?= base_url('add_material_admin/' . $topic_id); ?>"
                                                            class="btn btn-primary mt-3">Add New Chapter or
                                                            Sub-Topic</a>
                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->

                                        </div>
                                        <!--end col-->
                                        <div class="col-xxl-9">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php if (!empty($chapters)): ?>
                                                        <?php foreach ($chapters as $chapter): ?>
                                                            <div class="chapter-item">
                                                                <h3>Chapter: <?= htmlspecialchars($chapter->name_chapter) ?>
                                                                </h3>
                                                                <div class="chapter-material">
                                                                    <p><?= htmlspecialchars($chapter->material) ?></p>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <p>No chapters found for this topic.</p>
                                                    <?php endif; ?>

                                                    <!--end card-body-->
                                                    <p>Current Topic ID: <?= htmlspecialchars($topic_id) ?></p>
                                                    <p>Current Course ID: <?= htmlspecialchars($course_id) ?></p>
                                                </div>
                                            </div><!-- end card -->
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->
                                </div>

                            </div>
                            <!--end tab-content-->
                        </div>
                    </div>
                    <!--end col-->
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