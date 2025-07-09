<?php include "header.php"; ?>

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
                            <h4 class="card-title mb-0">User Role Assignments</h4>
                        </div>
                        <div class="card-body">
                            <div class="listjs-table" id="roleAssignmentsList">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm-auto d-flex gap-2">
                                        <div>
                                            <!-- < ?php if (!isset($role_assignments) || count($role_assignments) < 3) { ?> -->
                                                <button type="button" class="btn btn-info add-btn" data-bs-toggle="modal"
                                                    id="create-assignment-btn" data-bs-target="#showAssignmentModal"><i
                                                        class="ri-add-line"></i></button>
                                            <!-- < ?php } ?> -->
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table-nowrap" id="assignmentsTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th data-sort="role_name">Assigned Role</th>
                                                <th data-sort="status">Status</th>
                                                <th data-sort="created_at">Created At</th>
                                                <th data-sort="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="list form-check-all">
                                            <?php if (isset($role_assignments) && !empty($role_assignments)): ?>
                                                <?php foreach ($role_assignments as $assignment): ?>
                                                    <tr>
                                                        <td><?php echo $assignment->id; ?></td>
                                                        <td class="role_name"><?php echo $assignment->role; ?></td>
                                                        <td class="status"><?php echo $assignment->status; ?></td>
                                                        <td class="created_at"><?php echo $assignment->created_at; ?></td>
                                                        <td>
                                                            <div class="d-flex gap-2">
                                                                <div class="edit">
                                                                    <button class="btn btn-sm btn-info edit-item-btn"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#showAssignmentModal"
                                                                        data-assignment-id="<?php echo $assignment->id; ?>"
                                                                        data-assignment-role="<?php echo ($assignment->role); ?>"
                                                                        data-assignment-status="<?php echo ($assignment->status); ?>"><i class="ri-edit-2-line"> </i></button>
                                                                </div>
                                                                <div class="remove">
                                                                    <button class="btn btn-sm btn-danger remove-item-btn"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#deleteAssignmentModal"
                                                                        data-assignment-id="<?php echo $assignment->id; ?>"><i class=" ri-indeterminate-circle-line" ></i></button>
                                                                </div>
                                                                <div class="remove">
                                                                    <a href="<?= base_url('permissions/' . $assignment->id) ?>"
                                                            class="btn btn-primary btn-sm"><i class=" ri-key-2-line"></i> </a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No role assignments found</td>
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
    <div class="modal fade" id="showAssignmentModal" tabindex="-1" aria-labelledby="assignmentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="assignmentModalLabel">Role Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="assignment-form" action="" method="post" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="assignment_id" value="">
                        <div class="mb-3">
                            <label for="assignment_role_name" class="form-label">Assigned Role</label>
                            <select class="form-select" id="assignment_role_name" name="role_name" required>
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="teacher">Teacher</option>
                                <option value="manager">Manager</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="assignment_status" class="form-label">Status</label>
                            <select class="form-select" id="assignment_status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="assignment_submit_btn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade zoomIn" id="deleteAssignmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Role Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you Sure?</h4>
                            <p class="text-muted mx-4 mb-0">Are you sure you want to remove this role assignment?</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="confirmDeleteAssignment" class="btn w-sm btn-danger">Yes, Delete
                            It!</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const assignmentForm = document.getElementById('assignment-form');
            const assignmentIdInput = document.getElementById('assignment_id');
            const assignmentRoleNameInput = document.getElementById('assignment_role_name');
            const assignmentStatusSelect = document.getElementById('assignment_status');
            const assignmentModalLabel = document.getElementById('assignmentModalLabel');
            const assignmentSubmitBtn = document.getElementById('assignment_submit_btn');

            // --- Add Assignment ---
            document.getElementById('create-assignment-btn').addEventListener('click', function () {
                assignmentModalLabel.textContent = 'Assign New Role';
                assignmentForm.action = '<?= base_url('RoleController/create') ?>'; // Set action for add
                assignmentIdInput.value = '';
                assignmentRoleNameInput.value = '';
                assignmentStatusSelect.value = ''; // Reset select
                assignmentSubmitBtn.textContent = 'Assign Role';

                // Re-enable role_name for new assignment
                assignmentRoleNameInput.readOnly = false;
                assignmentRoleNameInput.setAttribute('required', 'required'); // Ensure required on add
            });

            // --- Edit Assignment ---
            document.querySelectorAll('#assignmentsTable .edit-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    assignmentModalLabel.textContent = 'Edit Role Assignment';
                    const assignmentId = this.getAttribute('data-assignment-id');
                    const assignmentRole = this.getAttribute('data-assignment-role');
                    const assignmentStatus = this.getAttribute('data-assignment-status');

                    assignmentForm.action = '<?= base_url('RoleController/update/') ?>' + assignmentId; // Set action for update
                    assignmentIdInput.value = assignmentId;
                    assignmentRoleNameInput.value = assignmentRole;
                    assignmentStatusSelect.value = assignmentStatus;
                    assignmentSubmitBtn.textContent = 'Update Assignment';

                    // Disable role_name for editing, as it typically doesn't change
                    assignmentRoleNameInput.readOnly = true;
                    assignmentRoleNameInput.removeAttribute('required'); // No longer required for partial update
                });
            });

            let assignmentToDeleteId = null;
            document.querySelectorAll('#assignmentsTable .remove-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    assignmentToDeleteId = this.getAttribute('data-assignment-id');
                });
            });

            document.getElementById('confirmDeleteAssignment').addEventListener('click', function () {
                if (assignmentToDeleteId) {
                    window.location.href = '<?= base_url('RoleController/delete/') ?>' + assignmentToDeleteId;
                }
            });
        });
    </script>