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
            <img src="<?= base_url('uploads/thumbnails/' . $blog->featured_image) ?>" class="card-img-top"
              alt="Blog Detail">
            <div class="card-body">
              <div class="mb-3 d-flex flex-wrap gap-3 align-items-center">
                <span class="text-muted"><i class="flaticon-calendar"></i>Uploaded at:
                  <?= ($blog->upload_date) ?></span>
                <span class="text-muted"><i class="flaticon-user-1"></i>By: <?= ($blog->uploaded_by) ?></span>
                <span class="text-muted"><i class="flaticon-message"></i> <?= ($blog->comments) ?> Comments</span>
              </div>
              <h2 class="card-title mb-3"><?= ($blog->blog_title) ?></h2>
              <h5>About</h5>
              <p><?= $blog->about ?></p>
              <h5>What you'll learn</h5>
              <p><?= $blog->what_you_learn ?></p>
              <figure class="figure">
                <img src="<?= base_url('uploads/thumbnails/' . $blog->learn_image_1) ?>" class="figure-img img-fluid rounded" alt="learn image 1">
                <figcaption class="figure-caption">Learn image 1.</figcaption>
              </figure>

              <figure class="figure mb-0">
                <img src="<?= base_url('uploads/thumbnails/' . $blog->learn_image_2) ?>" class="figure-img img-fluid rounded" alt="...">
                <figcaption class="figure-caption text-end">Learn image 2.</figcaption>
              </figure>
              
              <h5>Requirements</h5>
              <p><?= $blog->requirements ?></p>
              <h5>Category</h5>
              <p><?= $blog->category ?></p>
              <h>Meta Titke</h5>
                <p><?= $blog->meta_title ?></p>
                <h5>Slug</h5>
                <p><strong><?= $blog->slug ?></strong></p>


                <div class="d-flex gap-2 mt-4">
                  <a href="<?= base_url('BlogController/edit/' . $blog->id) ?>" class="btn btn-warning">Edit</a>
                  <a href="<?= base_url('BlogController/delete/' . $blog->id) ?>" class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to delete this blog?');">Delete</a>
                  <a href="<?= base_url('blogs_admin') ?>" class="btn btn-secondary">Back to Blog List</a>
                  <a href="<?= base_url('BlogController/comment_approval?blog_id=' . $blog->id) ?>"
                    class="btn btn-info">Comment Approval</a>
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