<?php
include "header.php";
?>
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

            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Administrators</h4>
                        </div>
                        <div class="card-body">
                            <div class="listjs-table" id="adminsList">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm-auto d-flex gap-2">
                                        <div>
                                            <button type="button" class="btn btn-info add-btn" data-bs-toggle="modal"
                                                id="create-admin-btn" data-bs-target="#showAdminModal"><i
                                                    class="ri-add-line"></i></button>
                                        </div>
                                        <div>
                                            <button type="button" id="deleteSelectedAdminsBtn" class="btn btn-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteSelectedAdminsModal">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </div>
                                        <div>
                                           <a href="<?= base_url('limits_admin/' ) ?>" class="btn btn-success">Limits</a>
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
                                                    <th data-sort="admin_name">Name</th>
                                                    <th data-sort="company_name">Company Name</th>
                                                    <th data-sort="logo">Logo</th>
                                                    <th data-sort="email">Email</th>
                                                    <th data-sort="phone">Phone</th>
                                                    <th data-sort="username">Username</th>
                                                    <th data-sort="status">Status</th>
                                                    <th data-sort="admin_type">Type</th>
                                                    <th data-sort="action">Action</th>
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
                                                                    <!-- <input class="form-check-input admin-checkbox"
                                                                        type="checkbox" name="selected_ids[]"
                                                                        value="< ?php echo $admin_user->id; ?>"> -->
                                                                </div>
                                                            </td>
                                                            <td><?php echo $admin_user->admin_id; ?></td>
                                                            <td class="admin_name">
                                                                <?php echo $admin_user->f_name . ' ' . $admin_user->l_name; ?>
                                                            </td>
                                                            <td class="company_name"><?php echo $admin_user->company_name; ?>
                                                            </td>
                                                            <td class="company_logo">
                                                                <?php if (!empty($admin_user->company_logo)): ?>
                                                                    <img src="<?= base_url('uploads/company_logos/' . $admin_user->company_logo) ?>"
                                                                        alt="Company Logo" style="height: 30px;">
                                                                <?php else: ?>
                                                                    No Logo
                                                                <?php endif; ?>
                                                            </td>
                                                            <td class="email"><?php echo $admin_user->email; ?></td>
                                                            <td class="phone"><?php echo $admin_user->phone; ?></td>
                                                            <td class="username"><?php echo $admin_user->username; ?></td>
                                                            <td class="status"><?php echo $admin_user->status; ?></td>
                                                            <td class="admin_type"><?php echo $admin_user->admin_type; ?></td>
                                                            <td>
                                                                <div class="d-flex gap-2">
                                                                    <div class="edit">
                                                                        <button class="btn btn-sm btn-info edit-item-btn"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#showAdminModal"
                                                                            data-id="<?= $admin_user->id ?>"
                                                                            data-f-name="<?php echo $admin_user->f_name; ?>"
                                                                            data-l-name="<?php echo $admin_user->l_name; ?>"
                                                                            data-company-name="<?php echo ($admin_user->company_name); ?>"
                                                                            data-company-logo="<?php echo ($admin_user->company_logo); ?>"
                                                                            data-email="<?php echo $admin_user->email; ?>"
                                                                            data-phone="<?php echo $admin_user->phone; ?>"
                                                                            data-username="<?php echo $admin_user->username; ?>"
                                                                            data-admin-type="<?php echo $admin_user->admin_type; ?>"
                                                                            data-l_courses="<?php echo $admin_user->max_courses; ?>"
                                                                            data-l_students="<?php echo $admin_user->max_students; ?>"
                                                                            data-l_teacher="<?php echo $admin_user->max_teachers; ?>"
                                                                            data-status="<?php echo $admin_user->status; ?>">
                                                                            <i class="ri-edit-2-line"></i>
                                                                        </button>
                                                                        <a href="<?= base_url('teacher_admin/'.$admin_user->id ) ?>" class="btn btn-sm btn-success"><i class="ri-user-3-line"></i></a>
                                                                        <a href="<?= base_url('all_students_admin/'.$admin_user->id ) ?>" class="btn btn-sm btn-success"><i class="ri-group-line"></i></a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="11" class="text-center">No administrators found</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="modal fade" id="showAdminModal" tabindex="-1" aria-labelledby="adminModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="adminModalLabel">Administrator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url() ?>Super_adminController/Manage_admins" method="post" class="admin-form"
                    autocomplete="off" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="admin_id" id="admin_id_hidden" value="">
                        <input type="hidden" name="current_logo" id="current_logo_hidden" value="">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="company" class="form-label">Company Name</label>
                                    <input type="text" id="company" name="company_n" class="form-control"
                                        placeholder="Enter Company Name" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="logo_input" class="form-label">Company Logo</label>
                                    <input type="file" id="logo_input" name="logo_c" class="form-control" />
                                    <small class="text-muted">Upload a new logo. Leave blank to keep current.</small>
                                    <div id="current_logo_preview" class="mt-2"></div>
                                </div>
                            </div>
                        </div>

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
                                        placeholder="Enter Last Name" />
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="admin_email" class="form-label">Email</label>
                            <input type="email" id="admin_email" name="email" class="form-control"
                                placeholder="Enter Email" required />
                        </div>
                        <div class="mb-3">
                            <label for="admin_phone" class="form-label">Phone</label>
                            <input type="text" id="admin_phone" name="phone" class="form-control"
                                placeholder="Enter Phone Number" required />
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_username" class="form-label">Username</label>
                                    <input type="text" id="admin_username" name="username" class="form-control"
                                        placeholder="Enter Username" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admin_password" class="form-label">Password</label>
                                    <input type="password" id="admin_password" name="password" class="form-control"
                                        placeholder="Enter Password" />
                                    <small class="text-muted">Leave blank to keep unchanged (for editing)</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Administrator Type</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input admin_type_radio" type="radio" name="type"
                                    id="type_super_admin" value="inhouse_admin">
                                <label class="form-check-label" for="type_super_admin">Inhouse Admin</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input admin_type_radio" type="radio" name="type"
                                    id="type_sub_admin" value="external_admin">
                                <label class="form-check-label" for="type_sub_admin">External Admin</label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="l_courses" class="form-label">Limit Courses</label>
                                    <input type="number" id="l_courses" name="l_courses" class="form-control"
                                        placeholder="Enter the limit of courses" required />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="l_teacher" class="form-label">Limit Teachers</label>
                                    <input type="number" id="l_teacher" name="l_teacher" class="form-control"
                                        placeholder="Enter the limit of teachers" required />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="l_students" class="form-label">Limit Students</label>
                                    <input type="number" id="l_students" name="l_student" class="form-control"
                                        placeholder="Enter the limit of students" />
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="admin_submit_btn">Add
                                Administrator</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

    <?php
    include "footer.php";
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    // Function to reset the modal form (for Add/Edit Admin Modal)
    function resetAdminModalForm() {
        document.getElementById('admin_id_hidden').value = '';
        document.getElementById('current_logo_hidden').value = '';
        document.getElementById('company').value = '';
        document.getElementById('logo_input').value = ''; // Clear file input
        document.getElementById('current_logo_preview').innerHTML = ''; // Clear logo preview
        document.getElementById('admin_first_name').value = '';
        document.getElementById('admin_last_name').value = '';
        document.getElementById('admin_email').value = '';
        document.getElementById('admin_phone').value = '';
        document.getElementById('admin_username').value = '';
        document.getElementById('admin_password').value = '';
        document.getElementById('admin_password').setAttribute('required', 'required'); // Password required for new admin

        // Reset new limit fields
        document.getElementById('l_courses').value = '';
        document.getElementById('l_teacher').value = '';
        document.getElementById('l_students').value = '';

        // Uncheck all radio buttons for admin type
        document.querySelectorAll('.admin_type_radio').forEach(function (radio) {
            radio.checked = false;
        });

        document.getElementById('adminModalLabel').textContent = 'Add New Administrator';
        document.getElementById('admin_submit_btn').textContent = 'Add Administrator';
        document.getElementById('admin_submit_btn').name = 'admin_add'; // Set for add action
    }

    // Admin edit button click
    document.querySelectorAll('#adminsTable .edit-item-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            resetAdminModalForm(); // Reset form first

            // Get data from data attributes
            const adminId = this.getAttribute('data-id');
            const fName = this.getAttribute('data-f-name');
            const lName = this.getAttribute('data-l-name');
            const companyName = this.getAttribute('data-company-name');
            const companyLogo = this.getAttribute('data-company-logo');
            const email = this.getAttribute('data-email');
            const phone = this.getAttribute('data-phone');
            const username = this.getAttribute('data-username');
            const adminType = this.getAttribute('data-admin-type');
            // Get new limit data attributes
            const limitCourses = this.getAttribute('data-l_courses');
            const limitTeachers = this.getAttribute('data-l_teacher');
            const limitStudents = this.getAttribute('data-l_students');

            document.getElementById('adminModalLabel').textContent = 'Edit Administrator';
            document.getElementById('admin_submit_btn').textContent = 'Update Administrator';
            document.getElementById('admin_submit_btn').name = 'admin_update'; // Set for update action
            document.getElementById('admin_password').removeAttribute('required'); // Password is not required when editing

            // Populate form fields
            document.getElementById('admin_id_hidden').value = adminId;
            document.getElementById('company').value = companyName;
            document.getElementById('current_logo_hidden').value = companyLogo; // Store current logo name

            if (companyLogo) {
                document.getElementById('current_logo_preview').innerHTML = `<img src="<?= base_url('uploads/company_logos/') ?>${companyLogo}" alt="Current Logo" style="max-height: 80px; margin-top: 5px;">`;
            } else {
                document.getElementById('current_logo_preview').innerHTML = 'No current logo.';
            }

            document.getElementById('admin_first_name').value = fName;
            document.getElementById('admin_last_name').value = lName;
            document.getElementById('admin_email').value = email;
            document.getElementById('admin_phone').value = phone;
            document.getElementById('admin_username').value = username;

            // Populate new limit fields
            document.getElementById('l_courses').value = limitCourses;
            document.getElementById('l_teacher').value = limitTeachers;
            document.getElementById('l_students').value = limitStudents;

            // Set admin type radio button
            document.querySelectorAll('.admin_type_radio').forEach(function (radio) {
                if (radio.value === adminType) {
                    radio.checked = true;
                } else {
                    radio.checked = false; // Ensure others are unchecked
                }
            });
        });
    });

    // Create admin button click
    document.getElementById('create-admin-btn').addEventListener('click', function () {
        resetAdminModalForm(); // Clear and reset form fields
        document.getElementById('admin_password').setAttribute('required', 'required'); // Password is required for new admin
    });

    // Select All Admins checkbox functionality
    document.getElementById('select-all-admins').addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('.admin-checkbox');
        checkboxes.forEach(function (cb) {
            cb.checked = this.checked;
        }, this);
    });

    // Delete Selected Admins button click - show custom modal
    document.getElementById('deleteSelectedAdminsBtn').addEventListener('click', function (e) {
        const selectedCheckboxes = document.querySelectorAll('.admin-checkbox:checked');
        const selectedCount = selectedCheckboxes.length;
        const modalElement = document.getElementById('deleteSelectedAdminsModal');
        const modalBodyError = modalElement.querySelector('.selected-admins-error');
        const countText = document.getElementById('selected-admins-count');
        const confirmButton = document.getElementById('confirmDeleteSelectedAdmins');

        // Get or create a Bootstrap modal instance
        let deleteModal = bootstrap.Modal.getInstance(modalElement);
        if (!deleteModal) {
            deleteModal = new bootstrap.Modal(modalElement);
        }

        if (selectedCount === 0) {
            // If no admins are selected, display an error and disable/hide the confirm button
            if (modalBodyError) {
                modalBodyError.textContent = 'Please select at least one administrator to delete.';
                modalBodyError.style.display = 'block';
            }
            if (countText) countText.style.display = 'none';
            if (confirmButton) confirmButton.style.display = 'none'; // Hide the confirm button
        } else {
            // If admins are selected, display the confirmation message and show the confirm button
            if (modalBodyError) modalBodyError.style.display = 'none';
            if (countText) {
                countText.textContent = `You are about to delete ${selectedCount} administrator(s). This action cannot be undone.`;
                countText.style.display = 'block';
            }
            if (confirmButton) confirmButton.style.display = 'inline-block'; // Show the confirm button
        }

        // Always show the modal after updating its content
        deleteModal.show();
    });

    // Confirm Delete Selected Admins button click
    document.getElementById('confirmDeleteSelectedAdmins').addEventListener('click', function () {
        const selectedCount = document.querySelectorAll('.admin-checkbox:checked').length;
        if (selectedCount > 0) {
            // Submit the form only if there are selected items
            document.getElementById('admins-form').submit();
        } else {
            // This scenario should be caught by the previous logic, but as a safeguard:
            // If, somehow, this button is clicked with no items selected,
            // re-open the modal with an error (or just do nothing if the button was hidden)
            const modalElement = document.getElementById('deleteSelectedAdminsModal');
            const modalBodyError = modalElement.querySelector('.selected-admins-error');
            if (modalBodyError) {
                modalBodyError.textContent = 'No administrators selected for deletion.';
                modalBodyError.style.display = 'block';
            }
            let deleteModal = bootstrap.Modal.getInstance(modalElement);
            if (!deleteModal) {
                deleteModal = new bootstrap.Modal(modalElement);
            }
            deleteModal.show();
        }
    });
});
   </script>
</div>