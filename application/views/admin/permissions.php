<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h4 class="card-title mb-0 flex-grow-1">Teacher Permissions</h4>
                            <div class="flex-shrink-0">
                                <form id="permissionsForm" action="<?= base_url() ?>AdminController/save_permissions"
                                    method="post">
                                    <!-- Non-AJAX form submit button for fallback -->
                                    <input type="hidden" name="role" id="roleInput" value="teacher">
                                    <!-- Permission inputs will be added dynamically by JavaScript -->
                                    <button type="submit" id="savePermissions" name="savePermissions"
                                        value="Save Permissions" class="btn btn-primary"><i
                                            class="ri-save-line align-bottom me-1"></i>Save Permissions</button>
                            </div>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <!-- Remove role selector and just show heading for teacher permissions -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="alert alert-info">
                                        These settings control what teachers can do in the system. Admin permissions
                                        cannot be modified.
                                    </div>
                                </div>
                            </div>

                            <!-- Permission list -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="permission-list">
                                        <!-- Student Registration Permission -->
                                        <div class="permission-item border-bottom py-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h5 class="fs-15 fw-medium mb-0">Student Registration</h5>
                                                <div
                                                    class="form-check form-switch form-switch-custom form-switch-primary">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="student_registration" id="student_registration" <?php echo isset($teacher_permissions['student_registration']) && $teacher_permissions['student_registration'] ? 'checked' : ''; ?>>
                                                </div>
                                            </div>
                                            <p class="text-muted fs-13 mb-0">Enable or disable the ability for teachers
                                                to register
                                                new students to the system. When turned on, teachers can add,
                                                update, or manage student information efficiently.</p>
                                        </div>

                                        <!-- Timetable Upload Permission -->
                                        <div class="permission-item border-bottom py-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h5 class="fs-15 fw-medium mb-0">Timetable Upload</h5>
                                                <div
                                                    class="form-check form-switch form-switch-custom form-switch-primary">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="timetable_upload" id="timetable_upload" <?php echo isset($teacher_permissions['timetable_upload']) && $teacher_permissions['timetable_upload'] ? 'checked' : ''; ?>>
                                                </div>
                                            </div>
                                            <p class="text-muted fs-13 mb-0">Activate or deactivate the ability to
                                                upload and manage class timetables. When enabled, teachers can
                                                upload schedules, ensuring students and teachers have access to the most
                                                up-to-date timetable information.</p>
                                        </div>

                                        <!-- MST Upload Permission -->
                                        <div class="permission-item border-bottom py-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h5 class="fs-15 fw-medium mb-0">MST Upload</h5>
                                                <div
                                                    class="form-check form-switch form-switch-custom form-switch-primary">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="mst_upload" id="mst_upload" <?php echo isset($teacher_permissions['mst_upload']) && $teacher_permissions['mst_upload'] ? 'checked' : ''; ?>>
                                                </div>
                                            </div>
                                            <p class="text-muted fs-13 mb-0">Manage the permission for uploading
                                                Mid-Semester Test (MST) data. With this option, teachers can
                                                upload MST scores and make them available for student access.</p>
                                        </div>

                                        <!-- Assignment Upload Permission -->
                                        <div class="permission-item border-bottom py-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h5 class="fs-15 fw-medium mb-0">Assignment Upload</h5>
                                                <div
                                                    class="form-check form-switch form-switch-custom form-switch-primary">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="assignment_upload" id="assignment_upload" <?php echo isset($teacher_permissions['assignment_upload']) && $teacher_permissions['assignment_upload'] ? 'checked' : ''; ?>>
                                                </div>
                                            </div>
                                            <p class="text-muted fs-13 mb-0">Enable or disable the uploading of
                                                assignments. This functionality allows teachers to upload course
                                                assignments, making them accessible to students.</p>
                                        </div>

                                        <!-- Results Upload Permission -->
                                        <div class="permission-item border-bottom py-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h5 class="fs-15 fw-medium mb-0">Results Upload</h5>
                                                <div
                                                    class="form-check form-switch form-switch-custom form-switch-primary">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="results_upload" id="results_upload" <?php echo isset($teacher_permissions['results_upload']) && $teacher_permissions['results_upload'] ? 'checked' : ''; ?>>
                                                </div>
                                            </div>
                                            <p class="text-muted fs-13 mb-0">Control whether results for exams and
                                                assessments can be uploaded into the system. Enabling this feature
                                                allows teachers to enter and publish student results for
                                                review.</p>
                                        </div>

                                        <!-- Notifications Permission -->
                                        <div class="permission-item border-bottom py-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h5 class="fs-15 fw-medium mb-0">Notifications</h5>
                                                <div
                                                    class="form-check form-switch form-switch-custom form-switch-primary">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="notifications" id="notifications" <?php echo isset($teacher_permissions['notifications']) && $teacher_permissions['notifications'] ? 'checked' : ''; ?>>
                                                </div>
                                            </div>
                                            <p class="text-muted fs-13 mb-0">Control the ability to send notifications
                                                and announcements to students and faculty. This ensures important
                                                information reaches the intended recipients in a timely manner.</p>
                                        </div>

                                        <!-- Edit Syllabus Permission -->
                                        <div class="permission-item py-3">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h5 class="fs-15 fw-medium mb-0">Edit Syllabus</h5>
                                                <div
                                                    class="form-check form-switch form-switch-custom form-switch-primary">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        name="edit_syllabus" id="edit_syllabus" <?php echo isset($teacher_permissions['edit_syllabus']) && $teacher_permissions['edit_syllabus'] ? 'checked' : ''; ?>>
                                                </div>
                                            </div>
                                            <p class="text-muted fs-13 mb-0">Enable or disable the ability for teachers
                                                to edit and update course syllabi. This allows teachers to maintain
                                                up-to-date course content and resources for students.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- end card -->
                    </div>
                    <!-- end col -->
                    </form>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
    </div>

    <?php
    include "footer.php";
    ?>

    <!-- Add custom loading overlay -->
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
    
    <!-- Loading overlay -->
    <div id="loading-overlay">
        <div class="spinner">
            <lord-icon src="https://cdn.lordicon.com/xjovhxra.json" trigger="loop"
                colors="primary:#ffffff,secondary:#0ab39c" style="width:60px;height:60px">
            </lord-icon>
        </div>
        <div class="text">Saving permissions...</div>
    </div>

    <!-- Add JS to handle form submission and loading animation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get the form and loading overlay elements
            const permissionsForm = document.getElementById('permissionsForm');
            const loadingOverlay = document.getElementById('loading-overlay');
            const saveButton = document.getElementById('savePermissions');

            // Add submit event listener to the form
            permissionsForm.addEventListener('submit', function(e) {
                // Show the loading overlay
                loadingOverlay.style.display = 'flex';
                
                // Change the button text to show loading
                const originalText = saveButton.innerHTML;
                saveButton.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Saving...';
                saveButton.disabled = true;
                
                // Allow the form to submit
                // The loading overlay will be visible until the page redirects
                // after server processing
            });
        });
    </script>
</div>

  