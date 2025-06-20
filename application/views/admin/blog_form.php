<?php
include "header.php";
$action = isset($blog) ? base_url('BlogController/edit/' . $blog->id) : base_url('BlogController/create');
$blog_title = isset($blog) ? $blog->blog_title : '';
$upload_date = isset($blog) ? $blog->upload_date : '';
$uploaded_by = isset($blog) ? $blog->uploaded_by : '';
$about = isset($blog) ? $blog->about : '';
$requirements = isset($blog) ? $blog->requirements : '';
$category = isset($blog) ? $blog->category : '';
$comments = isset($blog) ? $blog->comments : '';
$what_you_learn = isset($blog) ? $blog->what_you_learn : '';
?>
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?= isset($blog) ? 'Edit Blog' : 'Create Blog' ?></h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('blogs_admin') ?>">Blogs</a></li>
                <li class="breadcrumb-item active"><?= isset($blog) ? 'Edit Blog' : 'Create Blog' ?></li>
              </ol>
            </div>
          </div>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <div class="card">
            <div class="card-body">
              <form method="post" action="<?= $action ?>">
                <div class="mb-3">
                  <label for="blog_title" class="form-label">Blog Title</label>
                  <input type="text" class="form-control" id="blog_title" name="blog_title" value="<?= htmlspecialchars($blog_title) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="upload_date" class="form-label">Upload Date</label>
                  <input type="date" class="form-control" id="upload_date" name="upload_date" value="<?= htmlspecialchars($upload_date) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="uploaded_by" class="form-label">Uploaded By</label>
                  <input type="text" class="form-control" id="uploaded_by" name="uploaded_by" value="<?= htmlspecialchars($uploaded_by) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="about" class="form-label">About</label>
                  <textarea class="form-control" id="about" name="about" rows="3" required><?= htmlspecialchars($about) ?></textarea>
                </div>
                <div class="mb-3">
                  <label for="requirements" class="form-label">Requirements</label>
                  <textarea class="form-control" id="requirements" name="requirements" rows="2" required><?= htmlspecialchars($requirements) ?></textarea>
                </div>
                <div class="mb-3">
                  <label for="category" class="form-label">Category</label>
                  <input type="text" class="form-control" id="category" name="category" value="<?= htmlspecialchars($category) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="what_you_learn" class="form-label">What You Learn</label>
                  <textarea class="form-control" id="what_you_learn" name="what_you_learn" rows="2" required><?= htmlspecialchars($what_you_learn) ?></textarea>
                </div>
                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <a href="<?= base_url('blogs_admin') ?>" class="btn btn-secondary">Back to Blog List</a>
                </div>
              </form>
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