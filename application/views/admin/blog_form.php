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
              <form method="post" action="<?= $action ?>" enctype="multipart/form-data">
                <div class="mb-3">
                  <label for="formFile" class="form-label">Upload the featured image</label>
                  <input class="form-control" type="file" id="formFile" name="featured_image">
                </div>
                <div class="mb-3">
                  <label for="blog_title" class="form-label">Blog Title</label>
                  <input type="text" class="form-control" id="blog_title" name="blog_title" value="<?= ($blog_title) ?>"
                    required />
                </div>
                <div class="mb-3">
                  <label for="upload_date" class="form-label">Upload Date</label>
                  <input type="date" class="form-control" id="upload_date" name="upload_date"
                    value="<?= ($upload_date) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="uploaded_by" class="form-label">Uploaded By</label>
                  <input type="text" class="form-control" id="uploaded_by" name="uploaded_by"
                    value="<?= ($uploaded_by) ?>" required />
                </div>
                <div class="mb-3">
                  <label for="about" class="form-label">About</label>
                  <textarea class="form-control" id="about" name="about" rows="3" required><?= ($about) ?></textarea>
                </div>
                <div class="mb-3">
                  <label for="requirements" class="form-label">Requirements</label>
                  <textarea class="form-control" id="requirements" name="requirements" rows="2"
                    required><?= ($requirements) ?></textarea>
                </div>
                <div class="mb-3">
                  <label for="category" class="form-label">Category</label>
                  <input type="text" class="form-control" id="category" name="category" value="<?= ($category) ?>"
                    required />
                </div>
                <div class="mb-3">
                  <label for="what_you_learn" class="form-label">What You Learn</label>
                  <textarea class="form-control" id="what_you_learn" name="what_you_learn" rows="2"
                    required><?= ($what_you_learn) ?></textarea>
                </div>

                <div class="mb-3">
                  <label for="learn_image_1" class="form-label">What you learn Image 1</label>
                  <input class="form-control" type="file" id="learn_image_1" name="learn_image_1" accept="image/*">
                </div>
                <div class="mb-3">
                  <label for="learn_image_2" class="form-label">What you learn Image 1</label>
                  <input class="form-control" type="file" id="learn_image_2" name="learn_image_2" accept="image/*">
                </div>

                <div class="mb-3">
                  <label for="meta_title" class="form-label">Meta Title</label>
                  <input type="text" class="form-control" id="meta_title" name="meta_title"
                    value="<?= isset($blog) ? ($blog->meta_title ?? '') : '' ?>" />
                </div>
                <div class="mb-3">
                  <label for="slug" class="form-label">Slug</label>
                  <input type="text" class="form-control" id="slug" name="slug"
                    value="<?= isset($blog) ? ($blog->slug ?? '') : '' ?>" />
                </div>
                <div class="mb-3">
                  <label for="meta_keywords" class="form-label">Meta Keywords</label>
                  <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                    value="<?= isset($blog) ? ($blog->meta_keywords ?? '') : '' ?>" />
                </div>
                <div class="mb-3">
                  <label for="order" class="form-label">Order of Representation</label>
                  <input type="number" class="form-control" id="order" name="order"
                    value="<?= isset($blog) ? ($blog->order ?? '') : '' ?>" />
                </div>
                <div class="mb-3">
                  <label for="meta_description" class="form-label">Meta Description</label>
                  <textarea class="form-control" id="meta_description" name="meta_description"
                    rows="2"><?= isset($blog) ? ($blog->meta_description ?? '') : '' ?></textarea>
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
<script>
  // image 1 and 2 both upload or not even 1
  const blogForm = document.getElementById('blogForm');
  blogForm.addEventListener('submit', function (e) {
    const learn1 = document.getElementById('learn_image_1').files.length;
    const learn2 = document.getElementById('learn_image_2').files.length;
    if ((learn1 === 1 && learn2 === 0) || (learn1 === 0 && learn2 === 1)) {
      alert('Please upload both "What You\'ll Learn" images or none.');
      e.preventDefault();
      return false;
    }
  });
  
  document.querySelectorAll('input[type="file"]').forEach(function(input) {
    input.addEventListener('change', function() {
        const label = this.nextElementSibling;
        if (this.files.length > 0) {
            label.textContent = this.files[0].name;
        } else {
            label.textContent = 'Choose Image';
        }
    });
});
  </script>
<?php
include "footer.php";
?>