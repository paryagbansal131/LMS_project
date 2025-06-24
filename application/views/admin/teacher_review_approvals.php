<?php include "header.php"; ?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Teacher Review Approvals</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('users_instructor_admin') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">Teacher Review Approvals</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-check-line me-2"></i>
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Pending Teacher Reviews</h4>
                        </div>
                        <div class="card-body">
                            <?php if (empty($pending_reviews)): ?>
                                <div class="alert alert-info">No pending reviews at the moment.</div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Teacher</th>
                                                <th>Reviewer</th>
                                                <th>Rating</th>
                                                <th>Comment</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pending_reviews as $i => $review): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td>
                                                        <a href="<?= base_url('AdminController/instructor_overwiew/' . $review->teacher_id) ?>" target="_blank">
                                                            Teacher #<?= $review->teacher_id ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($review->reviewer_name) ?></strong><br>
                                                        <small><?= htmlspecialchars($review->reviewer_email) ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="ri-star-fill"></i> <?= number_format($review->rating, 1) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= nl2br(htmlspecialchars($review->comment)) ?></td>
                                                    <td><?= date('d M Y, H:i', strtotime($review->created_at)) ?></td>
                                                    <td>
                                                        <a href="<?= base_url('AdminController/approve_teacher_review/' . $review->id) ?>" class="btn btn-success btn-sm mb-1">
                                                            <i class="ri-check-line"></i> Approve
                                                        </a>
                                                        <a href="<?= base_url('AdminController/reject_teacher_review/' . $review->id) ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Reject this review?');">
                                                            <i class="ri-close-line"></i> Reject
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?> 