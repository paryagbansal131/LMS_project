<?php
include "header.php"; // Assuming header.php sets up your page structure and includes necessary CSS/JS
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
                            <h4 class="card-title mb-0">Administrator Limits</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-card mt-3 mb-1">
                                <table class="table align-middle table-nowrap" id="adminLimitsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">#ID</th>
                                            <th scope="col">Admin Name</th>
                                            <th scope="col">Company Name</th>
                                            <th scope="col">Courses Limit</th>
                                            <th scope="col">Teachers Limit</th>
                                            <th scope="col">Students Limit</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all">
                                        <?php if (isset($admins) && !empty($admins)): ?>
                                            <?php foreach ($admins as $admin_user): ?>
                                                <tr>
                                                    <td><?php echo $admin_user->admin_id; ?></td>
                                                    <td><?php echo $admin_user->f_name . ' ' . $admin_user->l_name; ?></td>
                                                    <td><?php echo $admin_user->company_name; ?></td>
                                                    <td><?php echo $admin_user->max_courses; ?></td>
                                                    <td><?php echo $admin_user->max_teachers; ?></td>
                                                    <td><?php echo $admin_user->max_students; ?></td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <button class="btn btn-sm btn-primary edit-limits-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editLimitsModal"
                                                                data-id="<?= $admin_user->id ?>"
                                                                data-f-name="<?php echo $admin_user->f_name; ?>"
                                                                data-l-name="<?php echo $admin_user->l_name; ?>"
                                                                data-company-name="<?php echo $admin_user->company_name; ?>"
                                                                data-l_courses="<?php echo $admin_user->max_courses; ?>"
                                                                data-l_teachers="<?php echo $admin_user->max_teachers; ?>"
                                                                data-l_students="<?php echo $admin_user->max_students; ?>">
                                                                <i class="ri-edit-2-line"></i> Edit Limits
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No administrators found with limits.</td>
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

    <div class="modal fade" id="editLimitsModal" tabindex="-1" aria-labelledby="editLimitsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="editLimitsModalLabel">Edit Administrator Limits</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('Super_adminController/limits_admin') ?>" method="post" class="edit-limits-form" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" name="admin_id" id="edit_admin_id_hidden">
                        <p>Editing limits for: <strong id="admin_name_display"></strong> (<span id="company_name_display"></span>)</p>

                        <div class="mb-3">
                            <label for="edit_l_courses" class="form-label">Limit Courses</label>
                            <input type="number" id="edit_l_courses" name="l_courses" class="form-control" placeholder="Enter the limit of courses" required min="0" />
                        </div>
                        <div class="mb-3">
                            <label for="edit_l_teachers" class="form-label">Limit Teachers</label>
                            <input type="number" id="edit_l_teachers" name="l_teachers" class="form-control" placeholder="Enter the limit of teachers" required min="0" />
                        </div>
                        <div class="mb-3">
                            <label for="edit_l_students" class="form-label">Limit Students</label>
                            <input type="number" id="edit_l_students" name="l_students" class="form-control" placeholder="Enter the limit of students" required min="0" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="update_limits" value="1" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    include "footer.php"; 
    ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Edit Limits button click
            document.querySelectorAll('#adminLimitsTable .edit-limits-btn').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();

                    // Get data from data attributes
                    const adminId = this.getAttribute('data-id');
                    const fName = this.getAttribute('data-f-name');
                    const lName = this.getAttribute('data-l-name');
                    const companyName = this.getAttribute('data-company-name');
                    const limitCourses = this.getAttribute('data-l_courses');
                    const limitTeachers = this.getAttribute('data-l_teachers');
                    const limitStudents = this.getAttribute('data-l_students');

                    // Populate modal fields
                    document.getElementById('edit_admin_id_hidden').value = adminId;
                    document.getElementById('admin_name_display').textContent = `${fName} ${lName}`;
                    document.getElementById('company_name_display').textContent = companyName;
                    document.getElementById('edit_l_courses').value = limitCourses;
                    document.getElementById('edit_l_teachers').value = limitTeachers;
                    document.getElementById('edit_l_students').value = limitStudents;
                });
            });
        });
    </script>
</div>