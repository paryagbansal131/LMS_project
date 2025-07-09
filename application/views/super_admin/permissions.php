<?php include "header.php"; ?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">

                        <!-- Card Header with dynamic title and Save button -->
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4 class="card-title mb-0 flex-grow-1">
                                <?= $page_mode === 'edit' ? 'Edit Permissions' : "Create Permissions for ".strtoupper($role_edit->role) ?>
                            </h4>
                            <div class="flex-shrink-0">
                                <form id="permissionsForm" action="<?= base_url() ?>RoleController/create_role_features" method="post">
                                    <input type="hidden" name="role_id" id="roleInput" value="<?= ($selected_role_id) ?>">
                                    <button type="submit" id="savePermissions" name="savePermissions" class="btn btn-primary">
                                        <i class="ri-save-line align-bottom me-1"></i>
                                        <?= ($page_mode === 'edit' ? 'Update Permissions' : 'Save Permissions') ?>
                                    </button>
                             
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-12">

                                    <!-- Success flash message -->
                                    <?php if ($this->session->flashdata('success')): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <?= $this->session->flashdata('success') ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Error flash message -->
                                    <?php if ($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <?= $this->session->flashdata('error') ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php endif; ?>

                                    <div class="alert alert-info">
                                        These settings control what instructors can do in the system. Admin permissions cannot be modified.
                                    </div>

                                    <!-- Optional: show role info when editing -->
                                    <?php if ($page_mode === 'edit' && !empty($role_edit)): ?>
                                        <div class="alert alert-warning mb-3">
                                            Editing permissions for role: <strong><?= strtoupper($role_edit->role) ?></strong>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="permission-list">

                                        <?php foreach ($features as $feature): ?>
                                            <div class="permission-item border-bottom py-3">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                     <label for="perm_<?= ($feature->id) ?>" class="form-label fs-15 fw-medium mb-0"><?= ($feature->feature_name) ?></label>
                                                    <!-- <h5 class="fs-15 fw-medium mb-0">< ?= ($feature->feature_name) ?></h5> -->
                                                    <div class="form-check form-switch form-switch-custom form-switch-primary">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            name="permissions[]" value="<?= ($feature->id) ?>"
                                                            id="perm_<?= ($feature->id) ?>"
                                                            <?= in_array($feature->id, $assigned_permissions) ? 'checked' : '' ?>>
                                                    </div>
                                                </div>
                                                <!-- Optional description -->
                                                <!-- <p class="text-muted fs-13 mb-0">< ?= ($feature->description) ?></p> -->
                                            </div>
                                        <?php endforeach; ?>

                                    </div>
                                </div>
                            </div>
   </form>
                        </div> <!-- end card-body -->

                    </div> <!-- end card -->
                </div> <!-- end col -->
            </div> <!-- end row -->

        </div> <!-- container-fluid -->
    </div> <!-- page-content -->

<?php include "footer.php"; ?>

<!-- Loading overlay styles -->
<style>
    #loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        display: none;
    }

    #loading-overlay .spinner {
        width: 60px;
        height: 60px;
        margin-bottom: 15px;
    }

    #loading-overlay .text {
        color: white;
        font-size: 18px;
        font-weight: 500;
    }
</style>

<!-- Loading overlay markup -->
<div id="loading-overlay">
    <div class="spinner">
        <lord-icon src="https://cdn.lordicon.com/xjovhxra.json" trigger="loop"
            colors="primary:#ffffff,secondary:#0ab39c" style="width:60px;height:60px">
        </lord-icon>
    </div>
    <div class="text">Saving permissions...</div>
</div>

<!-- Submit loader script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const permissionsForm = document.getElementById('permissionsForm');
    const loadingOverlay = document.getElementById('loading-overlay');
    const saveButton = document.getElementById('savePermissions');

    permissionsForm.addEventListener('submit', function() {
        loadingOverlay.style.display = 'flex';

        saveButton.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Saving...';
        saveButton.disabled = true;
    });
});
</script>
