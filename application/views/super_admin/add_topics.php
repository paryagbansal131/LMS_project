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
                        <h4 class="mb-3">Add topics</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-8 mx-auto">
                    <div class="flex-grow-1 mb-3">
                        <h4 class="fs-16 mb-1"><?= $course->title ?></h4>
                        <p class="text-muted mb-4">Here Add the learning Material for students.</p>
                    </div>

                    <form action="<?= base_url() ?>CourseController/add_topic" method="POST"
                        class="row g-3 border mb-3">
                        <div class="row mt-3">
                            <div class="col-lg-3 ">
                                <label for="topic_name" class="form-label">Topic Name</label>
                            </div>
                            <div class="col-lg-9 ">
                                <input type="text" class="form-control" id="topic_name" name="topic_name"
                                    placeholder="Introduction to Modern Computing">

                                <input type="hidden" value="<?= $course->id ?>" name="course_id">
                            </div>
                        </div>

                        <div class="col-12 mb-3">
                            <div class="text-end">
                                <button type="submit" name="add_topic" class="btn btn-primary">Add topic</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="row">
                    <div class="col-xl-9 mx-auto">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Topics </h4>
                            </div><!-- end card header -->
                            <div class="card-body">
                                <div class="live-preview">
                                    <div class="table-responsive">
                                        <table class="table align-middle">
                                            <thead>
                                                <tr>
                                                    <th>Topics</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($topics)): ?>
                                                    <?php foreach ($topics as $topic): ?>
                                                        <tr>
                                                            <td>
                                                                <a href="<?= base_url('add_material_s_admin/' . $topic->id); ?>"
                                                                    class="text-decoration-none">
                                                                    <?= htmlspecialchars($topic->topic_name); ?>
                                                                </a>
                                                               
                                                            </td>
                                                            <td>
                                                                <div class="d-flex gap-2">
                                                                    <!-- <a href="< ?php echo base_url('admin/edit_topic/' . $topic->id); ?>"
                                                                        class="btn btn-sm btn-primary" title="Edit Topic">
                                                                        <i class="fas fa-edit"></i> Edit
                                                                    </a> -->
                                                                    <a href="<?php echo base_url('delete_topic_s_admin/' . $topic->id); ?>"
                                                                        class="btn btn-sm btn-danger" title="Delete Topic"
                                                                        onclick="return confirm('Are you sure you want to delete this topic?');">
                                                                        <i class="fas fa-trash"></i> Delete
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="2" class="text-center text-muted py-4">
                                                            <i class="fas fa-info-circle"></i> No topics found for this
                                                            course.
                                                            
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div><!-- end card-body -->
                        </div><!-- end card -->
                    </div><!-- end col -->
                </div>

               
            </div>
        </div>
    </div>
    <!-- container-fluid -->
</div>
<!-- End Page-content -->
<?php
include "footer.php";
?>