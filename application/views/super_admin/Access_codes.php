<?php include "header.php"; ?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Access Codes Management</h4>
                        </div>
                        <div class="card-body">
                            <div class="listjs-table" id="accessCodesList">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm-auto d-flex gap-2">
                                        <div>
                                            <button type="button" class="btn btn-info add-btn" data-bs-toggle="modal"
                                                id="create-access-code-btn" data-bs-target="#showAccessCodeModal"><i
                                                    class="ri-add-line"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table-nowrap" id="accessCodesTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th   data-sort="admin_id">Admin ID</th>
                                                <th   data-sort="admin_name">Admin Name</th>
                                                <th   data-sort="admin_status">Admin Status</th>
                                                <th   data-sort="access_code">Access Code</th>
                                                <th   data-sort="expiry">Expiry</th>
                                                <th   data-sort="last_access">Last Access</th>
                                                <th   data-sort="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="list form-check-all">
                                            <?php if (isset($access_codes) && !empty($access_codes)): ?>
                                                <?php foreach ($access_codes as $code): ?>
                                                    <tr>
                                                        <td><?= $code->id; ?></td>
                                                        <td class="admin_id"><?= $code->admin_id; ?></td>
                                                        <td class="admin_name"><?= ($code->admin_name); ?></td>
                                                        <td class="admin_status"><?= ($code->admin_status); ?></td>
                                                        <td class="access_code"><?= ($code->access_code); ?></td>
                                                        <td class="expiry"><?= $code->expiry; ?></td>
                                                        <td class="last_access"><?= $code->last_access; ?></td>
                                                        <td>
                                                            <div class="d-flex gap-2">
                                                                <div class="edit">
                                                                    <button class="btn btn-sm btn-info edit-item-btn"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#showAccessCodeModal"
                                                                        data-code-id="<?= $code->id; ?>"
                                                                        data-admin-id="<?= ($code->admin_id); ?>"
                                                                        data-admin-name="<?= ($code->admin_name); ?>"
                                                                        data-admin-status="<?= ($code->admin_status); ?>"
                                                                        data-access-code="<?= ($code->access_code); ?>"
                                                                        data-expiry="<?= ($code->expiry); ?>"><i
                                                        class="ri-edit-2-line"></i></button>
                                                                </div>
                                                                <div class="remove">
                                                                    <button class="btn btn-sm btn-danger remove-item-btn"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#deleteAccessCodeModal"
                                                                        data-code-id="<?= $code->id; ?>"><i
                                                        class=" ri-indeterminate-circle-line"></i></button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">No access codes found</td>
                                                </tr>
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

    <div class="modal fade" id="showAccessCodeModal" tabindex="-1" aria-labelledby="accessCodeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="accessCodeModalLabel">Access Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="access-code-form" action="" method="post" autocomplete="off">
                    <!-- < ?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?> -->

                    <input type="hidden" name="id" id="access_code_id" value="">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="admin_id" class="form-label">Admin ID</label>
                            <input type="number" id="admin_id" name="admin_id" class="form-control"
                                placeholder="Enter Admin ID" required />
                        </div>
                        <div class="mb-3">
                            <label for="admin_name" class="form-label">Admin Name</label>
                            <input type="text" id="admin_name" name="admin_name" class="form-control"
                                placeholder="Enter Admin Name" />
                        </div>
                        <div class="mb-3">
                            <label for="admin_status" class="form-label">Admin Status</label>
                           
                                <select class="form-select" id="admin_status" name="admin_status" required>
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="expiry" class="form-label">Expiry (YYYY-MM-DD HH:MM:SS)</label>
                            <input type="datetime-local" id="expiry" name="expiry" class="form-control" />
                            <small class="form-text text-muted">Format: YYYY-MM-DDTHH:MM, e.g., 2025-12-31T23:59</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="access_code_submit_btn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade zoomIn" id="deleteAccessCodeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Access Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you Sure?</h4>
                            <p class="text-muted mx-4 mb-0">Are you sure you want to remove this access code?</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="confirmDeleteAccessCode" class="btn w-sm btn-danger">Yes, Delete It!</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const accessCodeForm = document.getElementById('access-code-form');
            const accessCodeIdInput = document.getElementById('access_code_id');
            const adminIdInput = document.getElementById('admin_id');
            const adminNameInput = document.getElementById('admin_name');
            const adminStatusInput = document.getElementById('admin_status');
            // const accessCodeInput = document.getElementById('access_code');
            const expiryInput = document.getElementById('expiry');
            const accessCodeModalLabel = document.getElementById('accessCodeModalLabel');
            const accessCodeSubmitBtn = document.getElementById('access_code_submit_btn');

            // --- Add Access Code ---
            document.getElementById('create-access-code-btn').addEventListener('click', function () {
                accessCodeModalLabel.textContent = 'Add New Access Code';
                accessCodeForm.action = '<?= base_url('Access_codesController/create') ?>'; // Set action for add
                accessCodeIdInput.value = ''; 
                adminIdInput.value = '';
                adminNameInput.value = '';
                adminStatusInput.value = '';
                // accessCodeInput.value = '';
                expiryInput.value = '';
                accessCodeSubmitBtn.textContent = 'Add Access Code';
            });

            // --- Edit Access Code ---
            document.querySelectorAll('#accessCodesTable .edit-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    accessCodeModalLabel.textContent = 'Edit Access Code';
                    const codeId = this.getAttribute('data-code-id');
                    const adminId = this.getAttribute('data-admin-id');
                    const adminName = this.getAttribute('data-admin-name');
                    const adminStatus = this.getAttribute('data-admin-status');
                    // const code = this.getAttribute('data-access-code');
                    const expiry = this.getAttribute('data-expiry');

                    accessCodeForm.action = '<?= base_url('Access_codesController/update/') ?>' + codeId; 
                    accessCodeIdInput.value = codeId;
                    adminIdInput.value = adminId;
                    adminNameInput.value = adminName;
                    adminStatusInput.value = adminStatus;
                    // accessCodeInput.value = code;
                    // Format expiry for datetime-local input (YYYY-MM-DDTHH:MM)
                    if (expiry) {
                        expiryInput.value = expiry.substring(0, 10) + 'T' + expiry.substring(11, 16);
                    } else {
                        expiryInput.value = '';
                    }
                    accessCodeSubmitBtn.textContent = 'Update Access Code';
                });
            });

            // --- Single Delete Access Code ---
            let accessCodeToDeleteId = null;
            document.querySelectorAll('#accessCodesTable .remove-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    accessCodeToDeleteId = this.getAttribute('data-code-id');
                });
            });

            document.getElementById('confirmDeleteAccessCode').addEventListener('click', function () {
                if (accessCodeToDeleteId) {
                    window.location.href = '<?= base_url('Access_codesController/delete/') ?>' + accessCodeToDeleteId;
                }
            });
        });
    </script>
</div>

<?php include "footer.php"; ?>