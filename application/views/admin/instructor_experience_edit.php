<?php include "header.php"; ?>
<?php $teacher_name = strtoupper(($teacher->f_name . " " . $teacher->l_name)) ?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <a href="<?= base_url() ?>view_instructor_admin/<?= $teacher->id ?>" class="btn btn-primary w-100"><i
                        class="ri-arroe-fill align-bottom ms-1"></i> Profile Overview </a>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div><?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success mb-4 mt-4">
                                <?php echo $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger mb-4 mt-4">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Tab panes -->
                        <div class="tab-content pt-4 text-muted">
                            <div class="tab-pane active" id="overview-tab" role="tabpanel">
                                <div class="row">
                                    <div class="col-xxl-4">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title mb-3">Info</h5>

                                                <form method="POST"
                                                    action="<?= base_url() ?>AdminController/create_teacher_experience">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="JobTitle" class="form-label">Job
                                                                    Title</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Enter your job title" name="job_title"
                                                                    id="JobTitle">
                                                            </div>
                                                        </div><!--end col-->
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="profile_header" class="form-label">Profile
                                                                    Header</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Enter the Profile_header"
                                                                    name="profile_header" id="profile_header">
                                                            </div>
                                                        </div><!--end col-->
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="compnayNameinput" class="form-label">Company
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Enter company name" name="company"
                                                                    id="compnayNameinput">
                                                            </div>
                                                        </div><!--end col-->
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="position"
                                                                    class="form-label">Position</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Enter your position" name="position"
                                                                    id="position">
                                                            </div>
                                                        </div><!--end col-->
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="JobLocation"
                                                                    class="form-label">Location</label>
                                                                <input type="text" class="form-control" name="location"
                                                                    placeholder="Delhi" id="JobLocation">
                                                            </div>
                                                        </div><!--end col-->
                                                        <div class="col-6">
                                                            <div class="mb-3">

                                                                <label class="form-label" for="job_start_date">Job Start
                                                                    Date</label>
                                                                <input type="date" class="form-control"
                                                                    id="job_start_date" name="job_start_date"
                                                                    data-provider="flatpickr" data-date-format="Y-m-d"
                                                                    data-default-date="2001-12-25">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">

                                                                <label class="form-label" for="job_end_date">Job Ending
                                                                    Date</label>
                                                                <input type="date" class="form-control"
                                                                    id="job_end_date" name="job_end_date"
                                                                    data-provider="flatpickr" data-date-format="Y-m-d"
                                                                    data-default-date="2001-12-25">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="how_get_job" class="form-label">How </label>
                                                                <select class="form-select mb-3" id="how_get_job"
                                                                    name="how_find" aria-label="Default select">
                                                                    <option selected>How you got that job</option>
                                                                    <option value="Referal">Referal</option>
                                                                    <option value="2">Two</option>
                                                                    <option value="3">Three</option>
                                                                </select>
                                                            </div>
                                                        </div><!--end col-->

                                                        <div class="col-lg-12">
                                                            <div class="text-end">
                                                                <button type="submit" name="update_exp" value="1"
                                                                    class="btn btn-primary">Submit</button>
                                                            </div>
                                                        </div><!--end col-->
                                                    </div><!--end row-->
                                                </form>

                                            </div><!-- end card body -->
                                        </div><!-- end card -->
                                    </div>
                                    <!--end col-->
                                    <div class="col-xxl-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title mb-3">Experiences</h5>

                                                <?php if (!empty($career_breaks)): ?>
                                                    <?php foreach ($career_breaks as $break): ?>
                                                        <div class="row">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <div class="row gy-3">
                                                                        <div class="col-sm">
                                                                            <h5 class="fs-14 text-truncate">
                                                                                <a href="#"
                                                                                    class="text-body"><?= htmlspecialchars($break->position ?? 'Career Break') ?></a>
                                                                            </h5>

                                                                            <p><?= htmlspecialchars($break->break_description ?? 'No description available') ?>
                                                                            </p>

                                                                            <ul class="list-inline text-muted">
                                                                                <li class="list-inline-item">Location:
                                                                                    <span
                                                                                        class="fw-medium"><?= htmlspecialchars($break->break_location ?? 'N/A') ?></span>
                                                                                </li>
                                                                                <li class="list-inline-item">Duration:
                                                                                    <span class="fw-medium">
                                                                                        <?= $break->break_start_date ? date('M Y', strtotime($break->break_start_date)) : 'N/A' ?>
                                                                                        -
                                                                                        <?= $break->break_end_date ? date('M Y', strtotime($break->break_end_date)) : 'Present' ?>
                                                                                    </span>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- card body -->
                                                                <div class="card-footer">
                                                                    <div class="row align-items-center gy-2">
                                                                        <div class="col-sm">
                                                                            <div class="d-flex flex-wrap my-n1">
                                                                                <div>
                                                                                    <a href="<?= base_url('admin/edit_career_break/' . $break->id) ?>"
                                                                                        class="d-block text-body p-1 px-2">
                                                                                        <i
                                                                                            class="ri-edit-fill text-muted align-bottom me-1"></i>
                                                                                        Edit
                                                                                    </a>
                                                                                </div>
                                                                                <div>
                                                                                    <a href="<?= base_url('admin/delete_career_break/' . $break->id) ?>"
                                                                                        class="d-block text-body p-1 px-2"
                                                                                        onclick="return confirm('Are you sure you want to delete this career break?')">
                                                                                        <i
                                                                                            class="ri-delete-bin-fill text-muted align-bottom me-1"></i>
                                                                                        Remove
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-auto">
                                                                            <div
                                                                                class="d-flex align-items-center gap-2 text-muted">
                                                                                <div
                                                                                    class="badge bg-warning-subtle text-warning fs-10">
                                                                                    Career Break</div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card footer -->
                                                            </div>
                                                        </div>
                                                        <!--end row-->
                                                    <?php endforeach; ?>

                                                    <!-- If no career breaks found -->
                                                <?php else: ?>
                                                    <div class="row">
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <h5 class="text-muted">No career breaks found</h5>
                                                                    <p class="text-muted mb-3">Start by adding career break
                                                                        information for your teachers.</p>
                                                                    <button type="button" class="btn btn-primary"
                                                                        data-bs-toggle="modal" data-bs-target="#add_break">
                                                                        Add Break Experience
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (!empty($job_experiences)): ?>
                                                    <?php foreach ($job_experiences as $job): ?>
                                                        <div class="row">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <div class="row gy-3">
                                                                        <div class="col-sm">
                                                                            <h5 class="fs-14 text-truncate">
                                                                                <a href="#"
                                                                                    class="text-body"><?= htmlspecialchars($job->job_title ?? 'Job Position') ?></a>
                                                                            </h5>

                                                                            <p>
                                                                                <strong><?= htmlspecialchars($job->company ?? 'Company') ?></strong>
                                                                                <?php if ($job->emloyment_type): ?>
                                                                                    - <span
                                                                                        class="badge bg-light text-dark"><?= htmlspecialchars($job->emloyment_type) ?></span>
                                                                                <?php endif; ?>
                                                                                <br>
                                                                                <?= htmlspecialchars($job->description ?? 'No description available') ?>
                                                                            </p>

                                                                            <ul class="list-inline text-muted">
                                                                                <li class="list-inline-item">Location:
                                                                                    <span class="fw-medium">
                                                                                        <?= htmlspecialchars($job->location ?? 'N/A') ?>
                                                                                        <?php if ($job->location_type): ?>
                                                                                            (<?= htmlspecialchars($job->location_type) ?>)
                                                                                        <?php endif; ?>
                                                                                    </span>
                                                                                </li>
                                                                                <li class="list-inline-item">Duration:
                                                                                    <span class="fw-medium">
                                                                                        <?= $job->job_start_date ? date('M Y', strtotime($job->job_start_date)) : 'N/A' ?>
                                                                                        -
                                                                                        <?= $job->job_end_date ? date('M Y', strtotime($job->job_end_date)) : 'Present' ?>
                                                                                    </span>
                                                                                </li>
                                                                                <?php if ($job->how_find): ?>
                                                                                    <li class="list-inline-item">Found via:
                                                                                        <span
                                                                                            class="fw-medium"><?= htmlspecialchars($job->how_find) ?></span>
                                                                                    </li>
                                                                                <?php endif; ?>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- card body -->
                                                                <div class="card-footer">
                                                                    <div class="row align-items-center gy-2">
                                                                        <div class="col-sm">
                                                                            <div class="d-flex flex-wrap my-n1">
                                                                                <div>
                                                                                    <a href="<?= base_url('admin/edit_job_experience/' . $job->id) ?>"
                                                                                        class="d-block text-body p-1 px-2">
                                                                                        <i
                                                                                            class="ri-edit-fill text-muted align-bottom me-1"></i>
                                                                                        Edit
                                                                                    </a>
                                                                                </div>
                                                                                <div>
                                                                                    <a href="<?= base_url('admin/delete_job_experience/' . $job->id) ?>"
                                                                                        class="d-block text-body p-1 px-2"
                                                                                        onclick="return confirm('Are you sure you want to delete this job experience?')">
                                                                                        <i
                                                                                            class="ri-delete-bin-fill text-muted align-bottom me-1"></i>
                                                                                        Remove
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-auto">
                                                                            <div
                                                                                class="d-flex align-items-center gap-2 text-muted">
                                                                                <div
                                                                                    class="badge bg-success-subtle text-success fs-10">
                                                                                    Job Experience</div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- end card footer -->
                                                            </div>
                                                        </div>
                                                        <!--end row-->
                                                    <?php endforeach; ?>

                                                    <!-- If no job experiences found -->
                                                <?php else: ?>
                                                    <div class="row">
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <div class="text-center py-5">
                                                                    <h5 class="text-muted">No job experiences found</h5>
                                                                    <p class="text-muted mb-3">Start by adding job
                                                                        experience information for your teachers. Fill up
                                                                        the side form to add</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <!--end card-body-->
                                        </div><!-- end card -->

                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </div>

                        </div>
                        <!--end tab-content-->
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->

        </div><!-- container-fluid -->
    </div><!-- End Page-content -->

    <!-- Grids in modals -->

    <div class="modal fade" id="add_break" tabindex="-1" aria-labelledby="add_breakLabel" aria-modal="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="add_breakLabel">Add Break Experience</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="<?= base_url() ?>AdminController/create_teacher_experience">
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="JobTitle" class="form-label">Break
                                        Title</label>
                                    <input type="text" class="form-control" placeholder="Enter your job title"
                                        name="job_title" id="JobTitle">
                                </div>
                            </div><!--end col-->
                            <!-- 'career_break' => $this->input->post('career_break'),
                    'break_location' => $this->input->post('break_location'),
                    'break_start_date' => $this->input->post('break_start_date'),
                    'break_end_date' => $this->input->post('break_end_date'),
                    'break_description' => $this->input->post('break_description'), -->


                            <input type="hidden" name="career_break" value="1">
                            <input type="hidden" name="teacher_id" value="<?php echo $teacher->teacher_id; ?>">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="breakLocation" class="form-label">Location</label>
                                    <input type="text" class="form-control" name="break_location" placeholder="Delhi"
                                        id="breakLocation">
                                </div>
                            </div><!--end col-->
                            <div class="col-6">
                                <div class="mb-3">

                                    <label class="form-label" for="break_start_date">break Start
                                        Date</label>
                                    <input type="date" class="form-control" id="break_start_date"
                                        name="break_start_date" data-provider="flatpickr" data-date-format="Y-m-d"
                                        placeholder="2001-12-25">

                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">

                                    <label class="form-label" for="break_end_date">Job Ending
                                        Date</label>
                                    <input type="date" class="form-control" id="break_end_date" name="break_end_date"
                                        data-provider="flatpickr" data-date-format="Y-m-d" placeholder="2001-12-25">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="break_desc" class="form-label">Break Description </label>
                                    <textarea class="form-control" name="break_description" id="break_desc"></textarea>
                                </div>
                            </div><!--end col-->

                            <div class="col-lg-12">
                                <div class="text-end">
                                    <button type="submit" name="update_exp" value="1"
                                        class="btn btn-primary">Submit</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>