<?php include "header.php"; ?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Course Approval</h4>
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
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Pending Approval Courses</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Instructor</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pending_courses)): ?>
                                    <?php foreach ($pending_courses as $course): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($course->title) ?></td>
                                            <td><?= htmlspecialchars($course->by_instructor) ?></td>
                                            <td><?= date('d M, Y', strtotime($course->created_at)) ?></td>
                                            <td>
                                                <a href="<?= base_url('CourseController/course_overview_pending_approval/' . $course->id) ?>" class="btn btn-info btn-sm">View</a>
                                                <a href="<?= base_url('CourseController/approve_course/' . $course->id) ?>" class="btn btn-success btn-sm" onclick="return confirm('Approve this course?')">Approve</a>
                                                <a href="<?= base_url('CourseController/reject_course/' . $course->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this course?')">Reject</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center">No courses pending approval.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?> 