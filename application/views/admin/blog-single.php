<?php
include "header.php";
?>
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Blog Details</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('blogs_admin') ?>">Blogs</a></li>
                <li class="breadcrumb-item active">Blog Details</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card mb-4">
            <img src="<?= base_url() ?>assets/images/small/img-9.jpg" class="card-img-top" alt="Blog Detail">
            <div class="card-body">
              <div class="mb-3 d-flex flex-wrap gap-3 align-items-center">
                <span class="text-muted"><i class="flaticon-calendar"></i>Uploaded at: <?= htmlspecialchars($blog->upload_date) ?></span>
                <span class="text-muted"><i class="flaticon-user-1"></i>By: <?= htmlspecialchars($blog->uploaded_by) ?></span>
                <span class="text-muted"><i class="flaticon-message"></i> <?= htmlspecialchars($blog->comments) ?> Comments</span>
              </div>
              <h2 class="card-title mb-3"><?= htmlspecialchars($blog->blog_title) ?></h2>
              <h5>About</h5>
              <p><?= nl2br(htmlspecialchars($blog->about)) ?></p>
              <h5>What you'll learn</h5>
              <p><?= nl2br(htmlspecialchars($blog->what_you_learn)) ?></p>
              <h5>Requirements</h5>
              <p><?= nl2br(htmlspecialchars($blog->requirements)) ?></p>
              <h5>Category</h5>
              <p><?= htmlspecialchars($blog->category) ?></p>
              <div class="d-flex gap-2 mt-4">
                <a href="<?= base_url('BlogController/edit/' . $blog->id) ?>" class="btn btn-warning">Edit</a>
                <a href="<?= base_url('BlogController/delete/' . $blog->id) ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this blog?');">Delete</a>
                <a href="<?= base_url('blogs_admin') ?>" class="btn btn-secondary">Back to Blog List</a>
                <a href="<?= base_url('BlogController/comment_approval?blog_id=' . $blog->id) ?>" class="btn btn-info">Comment Approval</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
include "footer.php";
?>