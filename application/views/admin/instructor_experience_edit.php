<?php include "header.php"; ?>
<?php $teacher_name = strtoupper(($teacher->f_name . " " . $teacher->l_name)) ?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                  <a href="<?= base_url() ?>view_instructor_admin/<?=$teacher->id?>" class="btn btn-primary w-100"><i class="ri-arroe-fill align-bottom ms-1"></i> back</a> 
            </div>
            
            <div class="row">
                <div class="col-lg-12">
                    <div><?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success">
                                <?php echo $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex profile-wrapper">
                            <!-- Nav tabs -->
                            <ul class="nav nav-pills animation-nav profile-nav  flex-grow-1" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link fs-14 active" data-bs-toggle="tab" href="#overview-tab"
                                        role="tab">
                                        <i class="ri-airplay-fill d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Overview</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14" data-bs-toggle="tab" href="#courses" role="tab">
                                        <i class="ri-price-tag-line d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Courses</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-14" data-bs-toggle="tab" href="#documents" role="tab">
                                        <i class="ri-folder-4-line d-inline-block d-md-none"></i> <span
                                            class="d-none d-md-inline-block">Documents</span>
                                    </a>
                                </li>
                            </ul>

                        </div>
                        <!-- Tab panes -->
                        <div class="tab-content pt-4 text-muted">
                            <div class="tab-pane active" id="overview-tab" role="tabpanel">
                                <div class="row">
                                    <div class="col-xxl-4">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title mb-3">Info</h5>

                                                <form method="POST"
                                                    action="<?= base_url() ?>AdminController/update_teacher_experience_by_teacher_id/<?= $teacher->teacher_id ?>">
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
                                                                <input type="text" class="form-control"
                                                                    id="job_start_date" name="job_start_date"
                                                                    data-provider="flatpickr" data-date-format="Y-m-d"
                                                                    data-default-date="2001-12-25">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">

                                                                <label class="form-label" for="job_end_date">Job Ending
                                                                    Date</label>
                                                                <input type="text" class="form-control"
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
                                                        <!-- <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="ForminputState"
                                                                    class="form-label">State</label>
                                                                <select id="ForminputState" class="form-select">
                                                                    <option selected>Choose...</option>
                                                                    <option>...</option>
                                                                </select>
                                                            </div>
                                                        </div>end col -->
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

                                                <div class="row">
                                                    <div class="card ">
                                                        <div class="card-body">
                                                            <div class="row gy-3">
                                                                <!-- <div class="col-sm-auto">
                                                                    <div class="avatar-lg bg-light rounded p-1">
                                                                        <img src="assets/images/products/img-8.png"
                                                                        alt="" class="img-fluid d-block">
                                                                    </div>
                                                                </div> -->
                                                                <div class="col-sm">
                                                                    <!-- <p>< ?= $teacher->id ? $teacher->id : $description ?> -->
                                                                    <h5 class="fs-14 text-truncate"><a
                                                                            href="ecommerce-product-detail.html"
                                                                            class="text-body"><?= $teacher->id ? $teacher->id : $description ?></a>
                                                                    </h5>
                                                                    
                                                                    <p><?= "profile header goes here " ?> Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ducimus dolorum autem magnam minus temporibus, voluptates quasi incidunt cum aliquid in eligendi nisi atque molestiae assumenda explicabo alias nihil velit? Molestiae, harum eum ab perspiciatis itaque facere quas tenetur voluptatem, a accusantium sint eius, dolorum unde illum.</p>
                                                                    <ul class="list-inline text-muted">
                                                                        <li class="list-inline-item">Color :
                                                                            <span class="fw-medium">Pink</span>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <!-- <div class="col-sm-auto">
                                                                    <div class="text-lg-end">
                                                                   
                                                                     button for editing 
                                                                    
                                                                         <a href="< ?= base_url() ?>instructor_experience_admin"
                                                                            class="btn btn-primary w-100"><i
                                                                                class="ri-user-3-fill align-bottom ms-1"></i>
                                                                            edit
                                                                            experience</a> 
                                                                    </div>
                                                                </div> -->
                                                            </div>
                                                        </div>
                                                        <!-- card body -->
                                                        <div class="card-footer">
                                                            <div class="row align-items-center gy-2">
                                                                <div class="col-sm">
                                                                    <div class="d-flex flex-wrap my-n1">
                                                                        <div>
                                                                            <a href="#"
                                                                                class="d-block text-body p-1 px-2"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#removeItemModal"><i
                                                                                    class="ri-delete-bin-fill text-muted align-bottom me-1"></i>
                                                                                Remove</a>
                                                                        </div>
                                                                        <!-- <div>
                                                                            <a href="#"
                                                                                class="d-block text-body p-1 px-2"><i
                                                                                    class="ri-star-fill text-muted align-bottom me-1"></i>
                                                                                Edit</a>
                                                                        </div> -->
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-auto">
                                                                    <div
                                                                        class="d-flex align-items-center gap-2 text-muted">
                                                                        <div>Added on</div>
                                                                        <h5 class="fs-14 mb-0">$<span
                                                                                class="product-line-price">date</span>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- end card footer -->
                                                    </div>
                                                </div>
                                                <!--end row-->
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



    <?php include "footer.php"; ?>