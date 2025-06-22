<?php
include "header.php";
?>
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Blogs</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Blogs</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
      <?php if (
        $this->session->flashdata('success')): ?>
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
      <div class="row mb-3">
        <div class="col-12 d-flex gap-2">
          <a href="<?= base_url('BlogController/create') ?>" class="btn btn-primary mb-3">Create New Blog</a>
          <a href="<?= base_url('BlogController/comment_approval') ?>" class="btn btn-info mb-3">Comment Approval</a>
        </div>
      </div>
      <div class="row">
        <?php if (isset($blogs) && count($blogs) > 0): ?>
          <?php foreach ($blogs as $blog): ?>
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
              <div class="card h-100">
                <img src="<?= base_url('assets/images/small/img-9.jpg') ?>" class="card-img-top" alt="Blog Image" />
                <div class="card-body">
                  <span class="badge bg-info mb-2"><?= htmlspecialchars($blog->category) ?></span>
                  <h5 class="card-title">
                    <a href="<?= base_url('BlogController/view/' . $blog->id) ?>">
                      <?= htmlspecialchars($blog->blog_title) ?>
                    </a>
                  </h5>
                  <div class="mb-2 text-muted small">
                    <i class="flaticon-calendar"></i> <?= htmlspecialchars($blog->upload_date) ?>
                  </div>
                  <div class="mb-2 text-muted small">
                    <i class="flaticon-user-1"></i> <?= htmlspecialchars($blog->uploaded_by) ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12">
            <div class="alert alert-info">No blogs found.</div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php
include "footer.php";
?>