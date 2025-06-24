<?php include "header.php"; ?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success" role="alert">
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Create Categories</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Courses</a></li>
                                <li class="breadcrumb-item active">Create Categories</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Add/Edit Form -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <?= isset($edit_category) ? 'Edit Category' : 'Add New Category' ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url() ?>CategoryController/<?= isset($edit_category) ? 'update' : 'create' ?>" method="POST">
                                <?php if (isset($edit_category)): ?>
                                    <input type="hidden" name="category_id" value="<?= $edit_category->id ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="categoryName" class="form-label">Category Name</label>
                                    <input type="text" class="form-control" id="categoryName" name="category_name"
                                        placeholder="Enter Category name" 
                                        value="<?= isset($edit_category) ? htmlspecialchars($edit_category->category_name) : '' ?>" 
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="categoryName" class="form-label">Category Icon</label>
                                    <input type="text" class="form-control" id="iconName" name="icon"
                                        placeholder="Enter icon" 
                                        value="<?= isset($edit_category) ? htmlspecialchars($edit_category->icon) : '' ?>" 
                                        required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Type</label>
                                    <div >
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sub_category" id="mainCategory"
                                                value="0" <?= (isset($edit_category) && $edit_category->sub_category == 0) || !isset($edit_category) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="mainCategory">
                                                Main Category
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sub_category" id="subCategory"
                                                value="1" <?= (isset($edit_category) && $edit_category->sub_category == 1) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="subCategory">
                                                Sub Category
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3" id="parentCategorySection" style="display: none;">
                                    <label for="parent_id" class="form-label">Parent Category</label>
                                    <select name="parent_id" class="form-control" id="parent_id">
                                        <option value=""> >— Select Parent Category —< </option>
                                        <?php if (!empty($main_categories)): ?>
                                            <?php foreach ($main_categories as $cat): ?>
                                                <option value="<?= $cat->id; ?>" 
                                                    <?= (isset($edit_category) && $edit_category->parent_id == $cat->id) ? 'selected' : '' ?>>
                                                    <?= html_escape($cat->category_name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    
                                </div>

                                <div class="mb-3">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                        placeholder="Enter Meta Title"
                                        value="<?= isset($edit_category) ? htmlspecialchars($edit_category->meta_title) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug"
                                        placeholder="Enter Slug (URL)"
                                        value="<?= isset($edit_category) ? htmlspecialchars($edit_category->slug) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                                        placeholder="Enter Meta Keywords (comma separated)"
                                        value="<?= isset($edit_category) ? htmlspecialchars($edit_category->meta_keywords) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="order" class="form-label">Order of Representation</label>
                                    <input type="number" class="form-control" id="order" name="order"
                                        placeholder="Enter Order (number)"
                                        value="<?= isset($edit_category) ? htmlspecialchars($edit_category->order) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" rows="2"
                                        placeholder="Enter Meta Description"><?= isset($edit_category) ? htmlspecialchars($edit_category->meta_description) : '' ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="hstack gap-2 justify-content-end">
                                        <?php if (isset($edit_category)): ?>
                                            <a href="<?= base_url('CategoryController/index') ?>" class="btn btn-light">Cancel</a>
                                            <button type="submit" class="btn btn-primary">Update Category</button>
                                        <?php else: ?>
                                            <button type="reset" class="btn btn-light">Clear</button>
                                            <button type="submit" class="btn btn-primary">Add Category</button>
                                        <?php endif; ?>
                                        <a href="<?= base_url('category_icon') ?>" class="btn btn-success">
                            <i class="ri-add-line align-bottom me-1"></i> Select Icon
                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Categories -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Main Categories</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($main_categories)): ?>
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Category Name</th>
                                                <th scope="col">Category Icon</th>
                                                <th scope="col">Sub Categories Count</th>
                                                <th scope="col">Meta Title</th>
                                                <th scope="col">Slug</th>
                                                <th scope="col">Order</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($main_categories as $category): ?>
                                                <tr>
                                                    <td>
                                                        <span class="text-body fw-medium"><?= htmlspecialchars($category->id) ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm">
                                                                <div class="avatar-title bg-primary-subtle text-primary rounded fs-20">
                                                                    <i class="ri-folder-line"></i>
                                                                </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <h6 class="fs-15 mb-0">
                                                                    <?= htmlspecialchars($category->category_name) ?>
                                                                </h6>
                                                                <span class="badge bg-success-subtle text-success">Main Category</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-subtle text-info bg-warning-subtle text-warning">
                                                            <?= isset($category->icon) ? $category->icon : '' ?> 
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-subtle text-info">
                                                            <?= isset($category->sub_count) ? $category->sub_count : '0' ?> Sub Categories
                                                        </span>
                                                    </td>
                                                    <td><?= htmlspecialchars($category->meta_title ?? '') ?></td>
                                                    <td><?= htmlspecialchars($category->slug ?? '') ?></td>
                                                    <td><?= htmlspecialchars($category->order ?? '') ?></td>
                                                    <td>
                                                        <div class="hstack gap-2">
                                                            <a href="<?= base_url('CategoryController/edit/' . $category->id) ?>" 
                                                               class="btn btn-soft-info btn-sm">
                                                                <i class="ri-pencil-fill align-bottom"></i> Edit
                                                            </a>
                                                            <a href="<?= base_url('CategoryController/delete/' . $category->id) ?>" 
                                                               class="btn btn-soft-danger btn-sm"
                                                               onclick="return confirm('Are you sure? This will delete all sub-categories too.')">
                                                                <i class="ri-delete-bin-5-line align-bottom"></i> Delete
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <div class="avatar-lg mx-auto mb-4">
                                        <div class="avatar-title bg-light text-muted rounded-circle fs-40">
                                            <i class="ri-folder-line"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-3">No Main Categories Found</h5>
                                    <p class="text-muted mb-4">Start by adding your first main category above.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sub Categories -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Sub Categories</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($sub_categories)): ?>
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Sub Category Name</th>
                                                <th scope="col">Parent Category</th>
                                                <th scope="col">Meta Title</th>
                                                <th scope="col">Slug</th>
                                                <th scope="col">Order</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($sub_categories as $category): ?>
                                                <tr>
                                                    <td>
                                                        <span class="text-body fw-medium"><?= htmlspecialchars($category->id) ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm">
                                                                <div class="avatar-title bg-info-subtle text-info rounded fs-20">
                                                                    <i class="ri-folder-2-line"></i>
                                                                </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <h6 class="fs-15 mb-0">
                                                                    <?= htmlspecialchars($category->category_name) ?>
                                                                </h6>
                                                                <span class="badge bg-warning-subtle text-warning">Sub Category</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary-subtle text-primary">
                                                            <?= htmlspecialchars($category->parent_category_name ?? 'N/A') ?>
                                                        </span>
                                                    </td>
                                                    <td><?= htmlspecialchars($category->meta_title ?? '') ?></td>
                                                    <td><?= htmlspecialchars($category->slug ?? '') ?></td>
                                                    <td><?= htmlspecialchars($category->order ?? '') ?></td>
                                                    <td>
                                                        <div class="hstack gap-2">
                                                            <a href="<?= base_url('CategoryController/edit/' . $category->id) ?>" 
                                                               class="btn btn-soft-info btn-sm">
                                                                <i class="ri-pencil-fill align-bottom"></i> Edit
                                                            </a>
                                                            <a href="<?= base_url('CategoryController/delete/' . $category->id) ?>" 
                                                               class="btn btn-soft-danger btn-sm"
                                                               onclick="return confirm('Are you sure you want to delete this sub-category?')">
                                                                <i class="ri-delete-bin-5-line align-bottom"></i> Delete
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <div class="avatar-lg mx-auto mb-4">
                                        <div class="avatar-title bg-light text-muted rounded-circle fs-40">
                                            <i class="ri-folder-2-line"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-3">No Sub Categories Found</h5>
                                    <p class="text-muted mb-4">Add sub-categories by selecting a parent category above.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('input[name="sub_category"]');
    const parentSelect = document.getElementById('parent_id');
    const parentSection = document.getElementById('parentCategorySection');

    function toggleParentSection() {
        const selected = document.querySelector('input[name="sub_category"]:checked');
        if (selected && selected.value === '1') {
            parentSection.style.display = '';
        } else {
            parentSection.style.display = 'none';
            parentSelect.value = '';
        }
    }

    radios.forEach(radio => {
        radio.addEventListener('change', toggleParentSection);
    });

    // Initial state on page load
    toggleParentSection();
});
</script>

<?php if ($this->session->flashdata('success') && !isset($edit_category)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var newCategory = document.getElementById('categoryName') ? document.getElementById('categoryName').value : '';
        if (window.opener && newCategory) {
            setTimeout(function() {
                window.opener.postMessage({category: newCategory}, '*');
                window.close();
            }, 300); // slight delay to ensure message is sent before close
        }
    });
</script>
<?php endif; ?>

<?php include "footer.php"; ?>