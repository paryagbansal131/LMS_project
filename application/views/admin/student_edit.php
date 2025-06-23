<?php include "header.php"; ?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h4 class="card-title mb-0 text-center fw-bold fs-2 text-primary">
                                <i class="ri-user-edit-line me-2"></i>Edit Student Details
                            </h4>
                        </div>
                        <div class="card-body" style="position: relative; z-index: 1;">
                            <?php if ($this->session->flashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <?= $this->session->flashdata('success'); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?= $this->session->flashdata('error'); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            <form method="post" action="<?= base_url('AdminController/update_student/' . $student->id) ?>" enctype="multipart/form-data" id="studentEditForm">
                                <!-- Profile Image Section -->
                                <div class="text-center mb-4" style="position: relative; z-index: 1;">
                                    <div class="profile-user position-relative d-inline-block">
                                        <img id="student-profile-img" src="<?= !empty($student->profile_image) ? base_url($student->profile_image) : base_url('assets/images/logo-light.png') ?>" class="rounded-circle avatar-xl img-thumbnail user-profile-image shadow" alt="Profile Image" style="width: 120px; height: 120px; object-fit: cover;">
                                        <div class="avatar-xs p-0 rounded-circle profile-photo-edit position-absolute" style="bottom: 5px; right: 5px; z-index: 2;">
                                            <label for="profile-img-file-input" class="profile-photo-edit avatar-xs">
                                                <input id="profile-img-file-input" type="file" class="profile-img-file-input d-none" name="profile_image" accept="image/*">
                                                <span class="avatar-title rounded-circle bg-primary text-white shadow">
                                                    <i class="ri-camera-fill"></i>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    <p class="text-muted mt-2">Click the camera icon to upload profile picture</p>
                                </div>
                                <!-- Personal Information Section -->
                                <div class="mb-4">
                                    <h5 class="card-title border-bottom pb-2 mb-3">
                                        <i class="ri-user-line me-2 text-primary"></i>Personal Information
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="f_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="f_name" name="f_name" value="<?= htmlspecialchars($student->f_name) ?>" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="l_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="l_name" name="l_name" value="<?= htmlspecialchars($student->l_name) ?>" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="std_id" class="form-label">Student ID</label>
                                            <input type="text" class="form-control" id="std_id" name="std_id" value="<?= htmlspecialchars($student->std_id) ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="dob" class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control" id="dob" name="dob" value="<?= htmlspecialchars($student->dob) ?>">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($student->username) ?>" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="password" class="form-label">Password <small>(leave blank to keep unchanged)</small></label>
                                            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">
                                        </div>
                                    </div>
                                </div>
                                <!-- Contact Information Section -->
                                <div class="mb-4">
                                    <h5 class="card-title border-bottom pb-2 mb-3">
                                        <i class="ri-contacts-line me-2 text-primary"></i>Contact Information
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($student->email) ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($student->phone) ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="city" class="form-label">City</label>
                                            <input type="text" class="form-control" id="city" name="city" value="<?= htmlspecialchars($student->city) ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="state" class="form-label">State</label>
                                            <input type="text" class="form-control" id="state" name="state" value="<?= htmlspecialchars($student->state) ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($student->address) ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="pincode" class="form-label">Pincode</label>
                                            <input type="text" class="form-control" id="pincode" name="pincode" value="<?= htmlspecialchars($student->pincode) ?>">
                                        </div>
                                    </div>
                                </div>
                                <!-- Social & Academic Section -->
                                <div class="mb-4">
                                    <h5 class="card-title border-bottom pb-2 mb-3">
                                        <i class="ri-global-line me-2 text-primary"></i>Social & Academic
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="courses_in" class="form-label">Courses In</label>
                                            <input type="text" class="form-control" id="courses_in" name="courses_in" value="<?= htmlspecialchars($student->courses_in) ?>">
                                        </div>
                                       
                                    </div>
                                </div>
                                <!-- Social Links Section -->
                                <div class="mb-4">
                                    <h5 class="card-title border-bottom pb-2 mb-3">
                                        <i class="ri-share-line me-2 text-primary"></i>Social Links
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="facebook_link" class="form-label">Facebook</label>
                                            <input type="text" class="form-control" id="facebook_link" name="facebook_link" value="<?= htmlspecialchars($student->facebook_link) ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="twitter_link" class="form-label">Twitter</label>
                                            <input type="text" class="form-control" id="twitter_link" name="twitter_link" value="<?= htmlspecialchars($student->twitter_link) ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="linked_in_link" class="form-label">LinkedIn</label>
                                            <input type="text" class="form-control" id="linked_in_link" name="linked_in_link" value="<?= htmlspecialchars($student->linked_in_link) ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="insta_link" class="form-label">Instagram</label>
                                            <input type="text" class="form-control" id="insta_link" name="insta_link" value="<?= htmlspecialchars($student->insta_link) ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="website" class="form-label">Website</label>
                                            <input type="text" class="form-control" id="website" name="website" value="<?= htmlspecialchars($student->website) ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="github_link" class="form-label">Github</label>
                                            <input type="text" class="form-control" id="github_link" name="github_link" value="<?= htmlspecialchars($student->github_link) ?>">
                                        </div>
                                    </div>
                                </div>
                                <!-- Description Section -->
                                <div class="mb-4">
                                    <h5 class="card-title border-bottom pb-2 mb-3">
                                        <i class="ri-file-info-line me-2 text-primary"></i>Description
                                    </h5>
                                    <div class="mb-3">
                                        <textarea class="form-control" name="description" id="description" rows="4" placeholder="Brief description about the student, interests, etc."><?= htmlspecialchars($student->description) ?></textarea>
                                    </div>
                                </div>
                                <!-- Submit Button -->
                                <div class="text-center">
                                    <button type="submit" class="btn btn-success btn-lg px-4 py-2 rounded-pill shadow">
                                        <i class="ri-check-double-line me-2"></i>Update Student
                                    </button>
                                    <a href="<?= base_url('user_manage_student') ?>" class="btn btn-secondary btn-lg px-4 py-2 rounded-pill ms-2">
                                        <i class="ri-arrow-go-back-line me-2"></i>Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const profileInput = document.getElementById('profile-img-file-input');
        const profileImage = document.getElementById('student-profile-img');
        profileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    profileImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script> 