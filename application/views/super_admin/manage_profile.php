<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> <?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?php echo $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

        

            <!-- Admins Section -->
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Administrators</h4>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <div class="listjs-table" id="adminsList">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm-auto d-flex gap-2">
                                        <div>
                                            <button type="button" class="btn btn-info add-btn" data-bs-toggle="modal"
                                                id="create-admin-btn" data-bs-target="#showAdminModal"><i
                                                    class="ri-add-line align-bottom me-1"></i> Add
                                                Administrator</button>
                                        </div>
                                        <div>
                                            <button type="button" id="deleteSelectedAdminsBtn" class="btn btn-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteSelectedAdminsModal">
                                                <i class="ri-delete-bin-line align-middle me-1"></i> Delete Selected
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <form id="admins-form"
                                        action="<?= base_url('Super_adminController/delete_selected_admins') ?>"
                                        method="POST">
                                        <table class="table align-middle table-nowrap" id="adminsTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col" width="40">
                                                        <div class="form-check">
                                                            <input class="form-check-input select-all-checkbox"
                                                                type="checkbox" id="select-all-admins">
                                                        </div>
                                                    </th>
                                                    <th scope="col">#ID</th>
                                                    <th class="sort" data-sort="admin_name">Name</th>
                                                    <th class="sort" data-sort="email">Email</th>
                                                    <th class="sort" data-sort="phone">Phone</th>
                                                    <th class="sort" data-sort="username">Username</th>
                                                    <th class="sort" data-sort="status">Status</th>
                                                    <th class="sort" data-sort="action">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="list form-check-all">
                                                <?php if (isset($admins) && !empty($admins)): ?>
                                                    <?php foreach ($admins as $admin_user): ?>
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input admin-checkbox"
                                                                        type="checkbox" name="selected_ids[]"
                                                                        value="<?php echo $admin_user->id; ?>">
                                                                </div>
                                                            </td>
                                                            <td><?php echo $admin_user->admin_id; ?></td>
                                                            <td class="admin_name">
                                                                <?php echo $admin_user->f_name . ' ' . $admin_user->l_name; ?>
                                                            </td>
                                                            <td class="email"><?php echo $admin_user->email; ?></td>
                                                            <td class="phone"><?php echo $admin_user->phone; ?></td>
                                                            <td class="username"><?php echo $admin_user->username; ?></td>
                                                            <td class="status"><?php echo $admin_user->status; ?></td>
                                                            <td>
                                                                <div class="d-flex gap-2">
                                                                    <div class="edit">
                                                                        <button class="btn btn-sm btn-info edit-item-btn"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#showAdminModal"
                                                                            data-admin-id="<?php echo $admin_user->id; ?>">Edit</button>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">No administrators found</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </form>
                                </div>
                            </div>
                        </div><!-- end card -->
                    </div><!-- end col -->
                </div><!-- end row -->
            </div>

        </div>
        <!-- container-fluid -->
    </div><!-- End Page-content -->

    <!-- Admin Modals -->
    <!-- Add/Edit Admin Modal -->
    <div class="modal fade" id="showAdminModal" tabindex="-1" aria-labelledby="adminModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="adminModalLabel">Administrator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url() ?>manage_admin" method="post" class="admin-form"
                    autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" name="admin_id" id="admin_id" value="">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_first_name" class="form-label">First Name</label>
                                    <input type="text" id="admin_first_name" name="f_name" class="form-control"
                                        placeholder="Enter First Name" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_last_name" class="form-label">Last Name</label>
                                    <input type="text" id="admin_last_name" name="l_name" class="form-control"
                                        placeholder="Enter Last Name"  />
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="admin_email" class="form-label">Email</label>
                            <input type="email" id="admin_email" name="email" class="form-control"
                                placeholder="Enter Email" required />
                        </div>

                        <div class="mb-3">
                            <label for="admin_username" class="form-label">Username</label>
                            <input type="text" id="admin_username" name="username" class="form-control"
                                placeholder="Enter Username" required />
                        </div>

                        <div class="mb-3">
                            <label for="admin_phone" class="form-label">Phone</label>
                            <input type="text" id="admin_phone" name="phone" class="form-control"
                                placeholder="Enter Phone Number" required />
                        </div>

                        <div class="mb-3">
                            <label for="admin_password" class="form-label">Password</label>
                            <input type="password" id="admin_password" name="password" class="form-control"
                                placeholder="Enter Password" />
                            <small class="text-muted">Leave blank to keep unchanged (for editing)</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" value="1" id="admin_update_btn"
                                name="admin_update">Update Administrator</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript for handling edit actions -->
    <script>
        // JavaScript for handling edit actions
        document.addEventListener('DOMContentLoaded', function () {
             // Admin edit button click
            document.querySelectorAll('#adminsTable .edit-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();

                    // Get the admin ID from the data attribute
                    const adminId = this.getAttribute('data-admin-id');
                    if (!adminId) {
                        console.error("Admin ID not found");
                        return;
                    }

                    // Set modal title
                    document.getElementById('adminModalLabel').textContent = 'Edit Administrator';

                    // Get the row containing this button
                    const row = this.closest('tr');

                    // Get admin data from the row
                    const fullName = row.cells[2].textContent.trim();
                    const email = row.cells[3].textContent.trim();
                    const phone = row.cells[4].textContent.trim();

                    // Split name into first and last name (handle cases with multiple spaces)
                    const nameParts = fullName.split(' ');
                    const firstName = nameParts[0] || '';
                    const lastName = nameParts.slice(1).join(' ') || '';

                    // Populate form fields
                    document.getElementById('admin_id').value = adminId;
                    document.getElementById('admin_first_name').value = firstName;
                    document.getElementById('admin_last_name').value = lastName;
                    document.getElementById('admin_email').value = email;
                    document.getElementById('admin_phone').value = phone;

                    // Set username from available data
                    const defaultUsername = email.split('@')[0];
                    document.getElementById('admin_username').value = defaultUsername;

                    // Clear password field for editing
                    document.getElementById('admin_password').value = '';

                    // Update button text to show we're updating
                    const updateBtn = document.getElementById('admin_update_btn');
                    updateBtn.textContent = 'Update Administrator';
                    updateBtn.name = 'admin_update';
                });
            });

            // Create admin button click
            document.getElementById('create-admin-btn').addEventListener('click', function () {
                // Set modal title
                document.getElementById('adminModalLabel').textContent = 'Add New Administrator';

                // Clear form fields
                document.getElementById('admin_id').value = '';
                document.getElementById('admin_first_name').value = '';
                document.getElementById('admin_last_name').value = '';
                document.getElementById('admin_email').value = '';
                document.getElementById('admin_username').value = '';
                document.getElementById('admin_phone').value = '';
                document.getElementById('admin_password').value = '';

                // Update button text to show we're adding new
                const updateBtn = document.getElementById('admin_update_btn');
                updateBtn.textContent = 'Add Administrator';
                updateBtn.name = 'admin_add';
            });

             // Select All Admins checkbox functionality
            document.getElementById('select-all-admins').addEventListener('change', function () {
                const checkboxes = document.querySelectorAll('.admin-checkbox');
                checkboxes.forEach(function (cb) {
                    cb.checked = this.checked;
                }, this);
            });

             // Delete Selected Admins button click - show custom modal instead of alert
            document.getElementById('deleteSelectedAdminsBtn').addEventListener('click', function (e) {
                const selectedCount = document.querySelectorAll('.admin-checkbox:checked').length;

                if (selectedCount === 0) {
                    e.preventDefault(); // Prevent modal from showing
                    // Use our custom modal instead of browser alert
                    const modalElement = document.getElementById('deleteSelectedAdminsModal');
                    if (modalElement) {
                        // Set the content to show no admins selected error
                        const modalBodyText = modalElement.querySelector('.selected-admins-error');
                        if (modalBodyText) {
                            modalBodyText.textContent = 'Please select at least one administrator to delete.';
                            modalBodyText.style.display = 'block';
                        }

                        // Hide the count text
                        const countText = document.getElementById('selected-admins-count');
                        if (countText) {
                            countText.style.display = 'none';
                        }

                        // Hide the confirm button
                        const confirmButton = document.getElementById('confirmDeleteSelectedAdmins');
                        if (confirmButton) {
                            confirmButton.style.display = 'none';
                        }

                        // Show the modal
                        const modal = new bootstrap.Modal(modalElement);
                        modal.show();
                    }
                } else {
                    // Show the normal delete confirmation with count
                    const countText = document.getElementById('selected-admins-count');
                    if (countText) {
                        countText.textContent = `You are about to delete ${selectedCount} administrator(s).`;
                        countText.style.display = 'block';
                    }

                    // Show the error message area but empty it
                    const modalBodyText = document.querySelector('.selected-admins-error');
                    if (modalBodyText) {
                        modalBodyText.textContent = '';
                        modalBodyText.style.display = 'none';
                    }

                    // Show the confirm button
                    const confirmButton = document.getElementById('confirmDeleteSelectedAdmins');
                    if (confirmButton) {
                        confirmButton.style.display = 'inline-block';
                    }
                }
            });

            // Confirm Delete Selected Admins button click
            document.getElementById('confirmDeleteSelectedAdmins').addEventListener('click', function () {
                document.getElementById('admins-form').submit();
            });
        });
    </script>

    <?php
    include "footer.php";
    ?>

    <!-- Delete Selected Admins Modal -->
    <div class="modal fade zoomIn" id="deleteSelectedAdminsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Administrators</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you Sure?</h4>
                            <p class="text-muted mx-4 mb-0 selected-admins-error"
                                style="display:none;color:#f06548 !important;"></p>
                            <p class="text-muted mx-4 mb-0" id="selected-admins-count"></p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="confirmDeleteSelectedAdmins" class="btn w-sm btn-danger">Yes, Delete
                            Them!</button>
                    </div>
                </div>
            </div>
        </div>
    </div>