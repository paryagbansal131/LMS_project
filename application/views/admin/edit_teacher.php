<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content d-flex align-items-center justify-content-center"
    style="min-height: 90vh; background: #f8f9fa;">
    <div class="container-fluid d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
            <div class="col-xl-8 col-lg-10 col-md-12">
                <div class="card shadow-lg rounded-4 border-0 p-4" style="background: #fff;">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if ($this->session->flashdata('info')): ?>
                        <div class="alert alert-dismissible fade show" style="background-color: #e0e7ff; color: #4b0082;"
                            role="alert">
                            <i class="ri-information-line me-2 fs-5"></i>
                            <?php echo $this->session->flashdata('info'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <div class="card-header border-bottom bg-white text-center mb-4"
                        style="border-radius: 1rem 1rem 0 0;">
                        <h4 class="card-title mb-0 fw-bold fs-2 text-primary">
                            <i class="ri-user-add-line me-2"></i>Edit Teacher Details
                        </h4>
                    </div>
                    <div class="card-body" style="position: relative; z-index: 1;">
                        <form action="<?= base_url("AdminController/edit_teacher_admin/$teacher->id") ?>" method="POST"
                            enctype="multipart/form-data" id="teacherRegistrationForm">

                            <!-- Profile Image Section -->
                            <div class="text-center mb-4" style="position: relative; z-index: 1;">
                                <div class="profile-user position-relative d-inline-block">
                                    <img src="<?= base_url() ?>assets/images/logo-light.png"
                                        class="rounded-circle avatar-xl img-thumbnail user-profile-image shadow"
                                        alt="Profile Image" style="width: 120px; height: 120px; object-fit: cover;">
                                    <div class="avatar-xs p-0 rounded-circle profile-photo-edit position-absolute"
                                        style="bottom: 5px; right: 5px; z-index: 2;">
                                        <label for="profile-img-file-input" class="profile-photo-edit avatar-xs">
                                            <input id="profile-img-file-input" type="file"
                                                class="profile-img-file-input d-none" name="profile_pic"
                                                accept="image/*">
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
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="f_name" class="form-label">First Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-icon">
                                                <input type="text" class="form-control form-control-icon" id="f_name"
                                                    name="f_name" placeholder="Enter first name" required
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->f_name) : '' ?>">
                                                <i class="ri-user-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="l_name" class="form-label">Last Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-icon">
                                                <input type="text" class="form-control form-control-icon" id="l_name"
                                                    name="l_name" placeholder="Enter last name" required
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->l_name) : '' ?>">
                                                <i class="ri-user-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="teacher_id" class="form-label">Teacher ID <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-icon">
                                                <input type="text" name="teacher_id"
                                                    class="form-control form-control-icon" id="teacher_id"
                                                    placeholder="Enter teacher ID" required
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->teacher_id) : '' ?>">
                                                <i class="ri-user-settings-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Date of Birth</label>
                                            <div class="form-icon">
                                                <input type="date" class="form-control form-control-icon" name="dob"
                                                    id="dob"
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->dob) : '' ?>">
                                                <i class="ri-calendar-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="marital_status" class="form-label">Marital Status</label>
                                            <select class="form-select" name="marital_status" id="marital_status"
                                                value="<?= isset($teacher) ? $teacher->marital_status : '' ?>">
                                                <option value="">Select Marital Status</option>
                                                <option value="married">Married</option>
                                                <option value="unmarried">Unmarried</option>
                                                <option value="widow">Widow</option>
                                                <option value="divorced">Divorced</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information Section -->
                            <div class="mb-4">
                                <h5 class="card-title border-bottom pb-2 mb-3">
                                    <i class="ri-contacts-line me-2 text-primary"></i>Contact Information
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-icon">
                                                <input type="email" name="email" class="form-control form-control-icon"
                                                    id="email" placeholder="example@gmail.com" required
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->email) : '' ?>">
                                                <i class="ri-mail-unread-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone Number <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-icon">
                                                <input type="tel" name="phone" class="form-control form-control-icon"
                                                    id="phone" placeholder="9876543210" required
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->phone) : '' ?>">
                                                <i class="ri-phone-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="emergency_contact" class="form-label">Emergency
                                                Contact</label>
                                            <div class="form-icon">
                                                <input type="tel" name="emergency_contact"
                                                    class="form-control form-control-icon" id="emergency_contact"
                                                    placeholder="Emergency contact number"
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->emergency_contact) : '' ?>">
                                                <i class="ri-phone-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="website" class="form-label">Website/Portfolio</label>
                                            <div class="form-icon">
                                                <input type="url" name="website" class="form-control form-control-icon"
                                                    id="website" placeholder="https://your-website.com"
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->website) : '' ?>">
                                                <i class="ri-global-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="current_addr" class="form-label">Current Address</label>
                                            <textarea class="form-control" name="current_addr" id="current_addr"
                                                rows="2"
                                                placeholder="Enter current address"><?= isset($teacher) ? htmlspecialchars($teacher->current_addr) : '' ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="permanent_addr" class="form-label">Permanent Address</label>
                                            <textarea class="form-control" name="permanent_addr" id="permanent_addr"
                                                rows="2"
                                                placeholder="Enter permanent address"><?= isset($teacher) ? htmlspecialchars($teacher->permanent_addr) : '' ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="state" class="form-label">State</label>
                                    <div class="form-icon">
                                        <input type="text" class="form-control form-control-icon" name="state"
                                            id="state" placeholder="Enter state"
                                            value="<?= isset($teacher) ? htmlspecialchars($teacher->state) : '' ?>">
                                        <i class="ri-map-pin-line"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Professional Information Section -->
                            <div class="mb-4">
                                <h5 class="card-title border-bottom pb-2 mb-3">
                                    <i class="ri-briefcase-line me-2 text-primary"></i>Professional Information
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="designation" class="form-label">Designation</label>
                                            <div class="form-icon">
                                                <input type="text" name="designation"
                                                    class="form-control form-control-icon" id="designation"
                                                    placeholder="e.g., Senior Teacher, HOD"
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->designation) : '' ?>">
                                                <i class="ri-award-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="date_of_joining" class="form-label">Date of Joining</label>
                                            <div class="form-icon">
                                                <input type="date" class="form-control form-control-icon"
                                                    name="date_of_joining" id="date_of_joining"
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->date_of_joining) : '' ?>">
                                                <i class="ri-calendar-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="subject_specialization" class="form-label">Subject
                                                Specialization</label>
                                            <textarea class="form-control" name="subject_specialization"
                                                id="subject_specialization" rows="2"
                                                placeholder="e.g., Mathematics, Physics, Computer Science"><?= isset($teacher) ? htmlspecialchars($teacher->subject_specialization) : '' ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="skillsInput" class="form-label">Skills</label>
                                            <input type="text" class="form-control" name="skillsInput" id="skillsInput"
                                                placeholder="e.g., maths, english, communication"
                                                value="<?= isset($teacher_skills) ? htmlspecialchars(implode(', ', $teacher_skills)) : '' ?>">
                                            <small class="form-text text-muted">Enter skills separated by
                                                commas.</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="specialties" class="form-label">Additional
                                                Specialties</label>
                                            <textarea class="form-control" name="specialties" id="specialties" rows="2"
                                                placeholder="Any additional skills or specialties"><?= isset($teacher) ? htmlspecialchars($teacher->specialties) : '' ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="qualification" class="form-label">Qualification</label>
                                            <textarea class="form-control" name="qualification" id="qualification"
                                                rows="3"
                                                placeholder="Highest Educational qualifications and degrees"><?= isset($teacher) ? htmlspecialchars($teacher->qualification) : '' ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="experience" class="form-label">Experience</label>
                                            <textarea class="form-control" name="experience" id="experience" rows="3"
                                                placeholder="Previous teaching experience. Like 1 year/ 3 year"><?= isset($teacher) ? htmlspecialchars($teacher->experience) : '' ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="achievements" class="form-label">Achievements</label>
                                            <textarea class="form-control" name="achievements" id="achievements"
                                                rows="3"
                                                placeholder="Awards, recognitions, and notable achievements"><?= isset($teacher) ? htmlspecialchars($teacher->achievements) : '' ?></textarea>
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <!-- Account Information Section -->
                            <div class="mb-4">
                                <h5 class="card-title border-bottom pb-2 mb-3">
                                    <i class="ri-lock-line me-2 text-primary"></i>Account Information
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-icon">
                                                <input type="text" name="username"
                                                    class="form-control form-control-icon" id="username"
                                                    placeholder="Enter username" required
                                                    value="<?= isset($teacher) ? htmlspecialchars($teacher->username) : '' ?>">
                                                <i class="ri-user-settings-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password <span
                                                    class="text-danger">*</span></label>
                                            <div class="form-icon">
                                                <input type="password" name="password"
                                                    class="form-control form-control-icon" id="password"
                                                    placeholder="Enter password">
                                                <i class="ri-lock-password-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reference_code" class="form-label">Reference Code</label>
                                            <div class="form-icon">
                                                <input type="text" name="reference_code"
                                                    class="form-control form-control-icon" id="reference_code"
                                                    placeholder="Enter reference code"
                                                    value="<?= isset($teacher) ? $teacher->reference_code : '' ?>">
                                                <i class="ri-key-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="linked_in_link" class="form-label">LinkedIn Profile</label>
                                            <div class="form-icon">
                                                <input type="text" name="linked_in_link"
                                                    class="form-control form-control-icon" id="linked_in_link"
                                                    placeholder="LinkedIn profile URL"
                                                    value="<?= isset($teacher) ? $teacher->linked_in_link : '' ?>">
                                                <i class="ri-linkedin-line"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="x_link" class="form-label">X (Twitter) Profile</label>
                                    <div class="form-icon">
                                        <input type="text" name="x_link" class="form-control form-control-icon"
                                            id="x_link" placeholder="X (Twitter) profile URL"
                                            value="<?= isset($teacher) ? $teacher->x_link : '' ?>">
                                        <i class="ri-twitter-x-line"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information Section -->
                            <div class="mb-4">
                                <h5 class="card-title border-bottom pb-2 mb-3">
                                    <i class="ri-file-info-line me-2 text-primary"></i>Additional Information
                                </h5>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" name="description" id="description" rows="4"
                                        placeholder="Brief description about the teacher, teaching style, interests, etc."><?= isset($teacher) ? htmlspecialchars($teacher->description) : '' ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="uploaded_resume" class="form-label">Upload Resume</label>
                                    <input type="file" class="form-control" name="uploaded_resume" id="uploaded_resume"
                                        accept=".pdf,.doc,.docx">
                                    <div class="form-text">Upload resume in PDF, DOC, or DOCX format</div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" name="update_teacher" value="1"
                                    class="btn btn-success btn-lg px-4 py-2 rounded-pill shadow">
                                    <i class="ri-check-double-line me-2"></i>Register Teacher
                                </button>
                                <button type="reset" class="btn btn-secondary btn-lg px-4 py-2 rounded-pill ms-2">
                                    <i class="ri-refresh-line me-2"></i>Reset Form
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>