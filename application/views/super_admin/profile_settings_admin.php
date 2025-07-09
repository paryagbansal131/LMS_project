<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <div class="position-relative mx-n4 mt-n4">
                <div class="profile-wid-bg profile-setting-img">
                    <img src="<?= base_url() ?>assets/images/profile-bg.jpg" class="profile-wid-img" alt="">
                    <div class="overlay-content">
                        <div class="text-end p-3">
                            <!-- <div class="p-0 ms-auto rounded-circle profile-photo-edit">
                                <input id="profile-foreground-img-file-input" type="file"
                                    class="profile-foreground-img-file-input">
                                <label for="profile-foreground-img-file-input" class="profile-photo-edit btn btn-light">
                                    <i class="ri-image-edit-line align-bottom me-1"></i> Change Cover
                                </label>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">


                <div class="col-xxl-3">
                    <div class="card mt-n5">
                        <div class="card-body p-4">
                            <div class="text-center">
                                <div class="profile-user position-relative d-inline-block mx-auto  mb-4">
                                    <img src="<?= base_url() ?>assets/images/users/avatar-1.jpg"
                                        class="rounded-circle avatar-xl img-thumbnail user-profile-image"
                                        alt="user-profile-image">
                                    <div class="avatar-xs p-0 rounded-circle profile-photo-edit">
                                        <input id="profile-img-file-input" type="file" class="profile-img-file-input">
                                        <label for="profile-img-file-input" class="profile-photo-edit avatar-xs">
                                            <span class="avatar-title rounded-circle bg-light text-body">
                                                <i class="ri-camera-fill"></i>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <h5 class="fs-16 mb-1"><?= $super_admin->f_name. " " . $super_admin->l_name ?></h5>
                                <p class="text-muted mb-0">Super Admin</p>
                            </div>
                        </div>
                    </div>
                    <!--end card-->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-5">
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-0">Complete Your Profile</h5>
                                </div>
                                <!-- <div class="flex-shrink-0">
                                    <a href="javascript:void(0);" class="badge bg-light text-primary fs-12"><i
                                            class="ri-edit-box-line align-bottom me-1"></i> Edit</a>
                                </div> -->
                            </div>
                            <div class="progress animated-progress custom-progress progress-label">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 30%"
                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                    <div class="label">30%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-4">
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-0">Portfolio</h5>
                                </div>
                                
                            </div>
                            <form action="<?=base_url()?>Super_adminController/profile_manage_super_admin" method="POST" >
                            <div class="mb-3 d-flex">
                                <div class="avatar-xs d-block flex-shrink-0 me-3">
                                    <span class="avatar-title rounded-circle fs-16 bg-dark text-light">
                                        <i class="ri-github-fill"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control" id="gitUsername" placeholder="Github profile link"
                                    value="<?= $super_admin->github ?>" name="github" >
                            </div>
                            <div class="mb-3 d-flex">
                                <div class="avatar-xs d-block flex-shrink-0 me-3">
                                    <span class="avatar-title rounded-circle fs-16 bg-primary">
                                        <i class="ri-global-fill"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control" id="websiteInput" placeholder="www.example.com"
                                    value="<?= $super_admin->website ?>" name="website" >
                            </div>
                            <div class="mb-3 d-flex">
                                <div class="avatar-xs d-block flex-shrink-0 me-3">
                                    <span class="avatar-title rounded-circle fs-16 bg-success">
                                        <i class="ri-twitter-fill"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control" id="dribbleName" placeholder="X profile link"
                                    value="<?= $super_admin->x_link ?>" name="x_link">
                            </div>
                            <div class="mb-3 d-flex">
                                <div class="avatar-xs d-block flex-shrink-0 me-3">
                                    <span class="avatar-title rounded-circle fs-16 bg-danger">
                                        <i class=" ri-instagram-line"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control" id="insta_link" placeholder="Instagram profile link"
                                    value="<?= $super_admin->insta_link?>" name="insta_link">
                            </div>
                            <div class="d-flex">
                                <div class="avatar-xs d-block flex-shrink-0 me-3">
                                    <span class="avatar-title rounded-circle fs-16 bg-primary">
                                        <i class="ri-linkedin-box-fill"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control" id="insta_link" placeholder="Linked in profile link"
                                    value="<?= $super_admin->linked_in_link?>" name="linked_in_link">
                            </div>
                        </div>
                    </div> -->
                    <!--end card-->
                </div>
                <!--end col-->
                <div class="col-xxl-9">
                    <div class="card mt-xxl-n5">
                        <div class="card-header">
                            <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab">
                                        <i class="fas fa-home"></i> Personal Details
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#changePassword" role="tab">
                                        <i class="far fa-user"></i> Change Password
                                    </a>
                                </li>
                            </ul>
                        </div>
                         <form action="<?=base_url()?>Super_adminController/profile_manage_super_admin" method="POST" >
                        <div class="card-body p-4">
                            <div class="tab-content">
                                <div class="tab-pane active" id="personalDetails" role="tabpanel">
                                    
                                        <div class="row">
                                            <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success" role="alert">
                                <?=$this->session->flashdata('success')?>
                            </div>
                        <?php endif; ?>

                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger" role="alert">
                                <?=$this->session->flashdata('error')?>
                            </div>
                        <?php endif; ?>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">First Name</label>
                                                    <input type="text" class="form-control" id="firstnameInput" name="f_name"
                                                        placeholder="Enter your firstname" value="<?= $super_admin->f_name ?>">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="lastnameInput" class="form-label">Last Name</label>
                                                    <input type="text" class="form-control" id="lastnameInput" name="l_name"
                                                        placeholder="Enter your lastname" value="<?= $super_admin->l_name ?>">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="phonenumberInput" class="form-label">Phone
                                                        Number</label>
                                                    <input type="text" class="form-control" id="phonenumberInput" name="phone"
                                                        placeholder="Enter your phone number" value="<?= $super_admin->phone ?>">
                                                        <input type="hidden" value="<?= $super_admin->id ?>" name="id">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="emailInput" class="form-label">Email Address</label>
                                                    <input type="email" class="form-control" id="emailInput" name="email"
                                                        placeholder="Enter your email" value="<?= $super_admin->email ?>">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            
                                           
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="usernameInput1" class="form-label">Username</label>
                                                    <input type="text" class="form-control" id="usernameInput1" name="username"
                                                        placeholder="username" value="<?= $super_admin->username ?>" />
                                                </div>
                                            </div>
                                            <!--end col-->
                                           
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="JoiningdatInput" class="form-label">Joining Date</label>
                                                    <input type="text" class="form-control" data-provider="flatpickr" value="<?= isset($super_admin->enrollment_date) ? $super_admin->enrollment_date : $enrollment_date; ?>"
                                                        id="JoiningdatInput" data-date-format="Y-m-d" name="date_of_joining"
                                                        data-deafult-date="" placeholder="Select date" />
                                                </div>
                                            </div>
                                            
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div class="mb-3">
                                                    <label for="addressInput" class="form-label">Address</label>
                                                    <input type="text" class="form-control" id="addressInput" name="current_addr"
                                                        placeholder="Enter your address" value="<?= $super_admin->addr ?>" />
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div class="mb-3">
                                                    <label for="stateInput" class="form-label">State</label>
                                                    <input type="text" class="form-control" id="stateInput" name="state"
                                                        placeholder="State" value="<?= $super_admin->state ?>" />
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div class="mb-3">
                                                    <label for="zipcodeInput" class="form-label">Zip Code</label>
                                                    <input type="text" class="form-control" minlength="5" maxlength="6" name="zip_code"
                                                        id="zipcodeInput" placeholder="Enter zipcode" value="<?= $super_admin->zip_code ?>">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="mb-3 pb-2">
                                                    <label for="exampleFormControlTextarea"
                                                        class="form-label">Description</label>
                                                    <textarea class="form-control" id="exampleFormControlTextarea"
                                                        placeholder="Enter your description" name="description"
                                                        rows="3"><?= $super_admin->description ?></textarea>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <button type="submit" name="update_profile" value="1" class="btn btn-primary">Updates</button>
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <!--end tab-pane-->
                                <div class="tab-pane" id="changePassword" role="tabpanel">
                                    <form action="<?=base_url()?>Super_adminController/profile_manage_super_admin" method="POST" >
                                        <div class="row g-2">
                                            <div class="col-lg-4">
                                                <div>
                                                    <label for="oldpasswordInput" class="form-label">Old
                                                        Password*</label>
                                                    <input type="password" class="form-control" id="oldpasswordInput" name="old_password"
                                                        placeholder="Enter current password" >
                                                        <input type="hidden" name="id" value="<?= $super_admin->id ?>" >
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div>
                                                    <label for="newpasswordInput" class="form-label">New
                                                        Password*</label>
                                                    <input type="password" class="form-control" id="newpasswordInput" name="new_password"
                                                        placeholder="Enter new password" >
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-4">
                                                <div>
                                                    <label for="confirmpasswordInput" class="form-label">Confirm
                                                        Password*</label>
                                                    <input type="password" class="form-control" name="confirm_password"
                                                        id="confirmpasswordInput" placeholder="Confirm password">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <!-- <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <a href="< ?= base_url() ?>pass_reset_Instructor"
                                                        class="link-primary text-decoration-underline">Forgot Password
                                                        ?</a>
                                                </div>
                                            </div> -->
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="text-end">
                                                    <button type="submit" name="update_password" class="btn btn-info">Change Password</button>
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <!--end tab-pane-->
                               
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->

        </div>
        <!-- container-fluid -->
    </div><!-- End Page-content -->
    <?php
    include "footer.php";
    ?>