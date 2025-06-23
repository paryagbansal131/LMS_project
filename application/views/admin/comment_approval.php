<?php include "header.php"; ?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Comment Approval</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">Comment Approval</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Unapproved Comments</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Blog id</th>
                                            <th>Blog Title</th>
                                            <th>User Name</th>
                                            <th>Comment</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($comments)): ?>
                                            <?php foreach ($comments as $comment): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($comment->blog_id) // Optionally fetch blog title ?></td>
                                                    <td><?= htmlspecialchars($comment->blog_title) // Optionally fetch blog title ?></td>
                                                    <td><?= htmlspecialchars($comment->user_name) ?></td>
                                                    <td><?= htmlspecialchars($comment->comment) ?></td>
                                                    <td><?= date('d M Y H:i', strtotime($comment->created_at)) ?></td>
                                                    <td>
                                                        <a href="<?= site_url('BlogController/approve_comment/' . $comment->id) ?>" class="btn btn-success btn-sm">Approve</a>
                                                        <a href="<?= site_url('BlogController/reject_comment/' . $comment->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject and delete this comment?')">Reject</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="5" class="text-center">No unapproved comments found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?> 