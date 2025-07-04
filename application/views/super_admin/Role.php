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
                        </div><div class="card-body">
                            <div class="listjs-table" id="roleAssignmentsList">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm-auto d-flex gap-2">
                                        <div>
                                            <button type="button" class="btn btn-info add-btn" data-bs-toggle="modal"
                                                id="create-assignment-btn" data-bs-target="#showAssignmentModal"><i
                                                    class="ri-add-line align-bottom me-1"></i> Assign
                                                Role</button>
                                        </div>
                                        </div>
                                </div>

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table-nowrap" id="assignmentsTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th  data-sort="user_id">User ID</th>
                                                    <th  data-sort="role_name">Assigned Role</th>
                                                    <th  data-sort="status">Status</th>
                                                    <th  data-sort="created_at">Created At</th>
                                                    <th  data-sort="action">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="list form-check-all">
                                                <?php if (isset($role_assignments) && !empty($role_assignments)): ?>
                                                    <?php foreach ($role_assignments as $assignment): ?>
                                                        <tr>
                                                            <td><?php echo $assignment->id; ?></td>
                                                            <td class="user_id"><?php echo $assignment->user_id; ?></td>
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
                                                                            data-assignment-userid="<?php echo htmlspecialchars($assignment->user_id); ?>"
                                                                            data-assignment-role="<?php echo htmlspecialchars($assignment->role); ?>"
                                                                            data-assignment-status="<?php echo htmlspecialchars($assignment->status); ?>">Edit</button>
                                                                    </div>
                                                                    <div class="remove">
                                                                        <button class="btn btn-sm btn-danger remove-item-btn"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#deleteAssignmentModal"
                                                                            data-assignment-id="<?php echo $assignment->id; ?>">Delete</button>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="5" class="text-center">No role assignments found</td> </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                            </div>
                        </div></div></div></div>

        </div>
        </div><div class="modal fade" id="showAssignmentModal" tabindex="-1" aria-labelledby="assignmentModalLabel" aria-hidden="true">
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
                            <label for="assignment_user_id" class="form-label">User ID</label>
                            <input type="number" id="assignment_user_id" name="user_id" class="form-control"
                                placeholder="Enter User ID" required />
                        </div>

                        <div class="mb-3">
                            <label for="assignment_role_name" class="form-label">Assigned Role</label>
                            <input type="text" id="assignment_role_name" name="role_name" class="form-control"
                                placeholder="Enter Role Name (e.g., admin, teacher)" required />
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
                        <button type="button" id="confirmDeleteAssignment" class="btn w-sm btn-danger">Yes, Delete It!</button>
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
            const assignmentUserIdInput = document.getElementById('assignment_user_id');
            const assignmentRoleNameInput = document.getElementById('assignment_role_name');
            const assignmentStatusSelect = document.getElementById('assignment_status');
            const assignmentModalLabel = document.getElementById('assignmentModalLabel');
            const assignmentSubmitBtn = document.getElementById('assignment_submit_btn');

            // --- Add Assignment ---
            document.getElementById('create-assignment-btn').addEventListener('click', function () {
                assignmentModalLabel.textContent = 'Assign New Role';
                assignmentForm.action = '<?= base_url('RoleController/create') ?>'; // Set action for add
                assignmentIdInput.value = '';
                assignmentUserIdInput.value = '';
                assignmentRoleNameInput.value = '';
                assignmentStatusSelect.value = ''; // Reset select
                assignmentSubmitBtn.textContent = 'Assign Role';

                // Re-enable user_id and role_name for new assignment
                assignmentUserIdInput.readOnly = false;
                assignmentRoleNameInput.readOnly = false;
                assignmentUserIdInput.setAttribute('required', 'required'); // Ensure required on add
                assignmentRoleNameInput.setAttribute('required', 'required'); // Ensure required on add
            });

            // --- Edit Assignment ---
            document.querySelectorAll('#assignmentsTable .edit-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    assignmentModalLabel.textContent = 'Edit Role Assignment';
                    const assignmentId = this.getAttribute('data-assignment-id');
                    const assignmentUserId = this.getAttribute('data-assignment-userid');
                    const assignmentRole = this.getAttribute('data-assignment-role');
                    const assignmentStatus = this.getAttribute('data-assignment-status');

                    assignmentForm.action = '<?= base_url('RoleController/update/') ?>' + assignmentId; // Set action for update
                    assignmentIdInput.value = assignmentId;
                    assignmentUserIdInput.value = assignmentUserId;
                    assignmentRoleNameInput.value = assignmentRole;
                    assignmentStatusSelect.value = assignmentStatus;
                    assignmentSubmitBtn.textContent = 'Update Assignment';

                    // Disable user_id and role_name for editing, as they typically don't change
                    // assignmentUserIdInput.readOnly = true;
                    // assignmentRoleNameInput.readOnly = true;
                    assignmentUserIdInput.removeAttribute('required'); // No longer required for partial update
                    assignmentRoleNameInput.removeAttribute('required'); // No longer required for partial update
                });
            });

            // --- Single Delete Assignment ---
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

            // --- Removed Bulk Delete Assignments JavaScript ---
            // document.getElementById('select-all-assignments').addEventListener('change', function () {
            //     document.querySelectorAll('.assignment-checkbox').forEach(cb => {
            //         cb.checked = this.checked;
            //     });
            // });

            // document.getElementById('deleteSelectedAssignmentsBtn').addEventListener('click', function (e) {
            //     const selectedCount = document.querySelectorAll('.assignment-checkbox:checked').length;
            //     const modalElement = document.getElementById('deleteSelectedAssignmentsModal');
            //     const modalBodyError = modalElement.querySelector('.selected-assignments-error');
            //     const modalBodyCount = document.getElementById('selected-assignments-count');
            //     const confirmBtn = document.getElementById('confirmDeleteSelectedAssignments');

            //     if (selectedCount === 0) {
            //         e.preventDefault();
            //         modalBodyError.textContent = 'Please select at least one role assignment to delete.';
            //         modalBodyError.style.display = 'block';
            //         modalBodyCount.style.display = 'none';
            //         confirmBtn.style.display = 'none';
            //         new bootstrap.Modal(modalElement).show();
            //     } else {
            //         modalBodyCount.textContent = `You are about to delete ${selectedCount} role assignment(s).`;
            //         modalBodyCount.style.display = 'block';
            //         modalBodyError.style.display = 'none';
            //         confirmBtn.style.display = 'inline-block';
            //     }
            // });

            // document.getElementById('confirmDeleteSelectedAssignments').addEventListener('click', function () {
            //     document.getElementById('assignments-form').submit();
            // });
        });
    </script>