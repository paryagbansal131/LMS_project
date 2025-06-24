<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- row starts -->
            <div class="row">
                <div class="col-xl-8">
                    <div class="card">
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $this->session->flashdata('success'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('info')): ?>
                            <div class="alert alert-dismissible fade show"
                                style="background-color: #e0e7ff; color: #4b0082;" role="alert">
                                <i class="ri-information-line me-2 fs-5"></i>
                                <?php echo $this->session->flashdata('info'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <div class="card-header border-bottom">
                            <h4 class="card-title mb-0 text-center fw-bold fs-2 text-primary">
                                <i class="ri-user-add-line me-2"></i>New Teacher Registration
                            </h4>
                        </div>

                        <div class="card-body" style="position: relative; z-index: 1;">
                            <form action="<?= base_url('AdminController/profile_teacher') ?>" method="POST"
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
                                                    <input type="text" class="form-control form-control-icon"
                                                        id="f_name" name="f_name" placeholder="Enter first name"
                                                        required value="<?= isset($teacher) ? htmlspecialchars($teacher->f_name) : '' ?>">
                                                    <i class="ri-user-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="l_name" class="form-label">Last Name <span
                                                        class="text-danger">*</span></label>
                                                <div class="form-icon">
                                                    <input type="text" class="form-control form-control-icon"
                                                        id="l_name" name="l_name" placeholder="Enter last name"
                                                        required value="<?= isset($teacher) ? htmlspecialchars($teacher->l_name) : '' ?>">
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
                                                        placeholder="Enter teacher ID" required value="<?= isset($teacher) ? htmlspecialchars($teacher->teacher_id) : '' ?>">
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
                                                        id="dob" value="<?= isset($teacher) ? htmlspecialchars($teacher->dob) : '' ?>">
                                                    <i class="ri-calendar-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="marital_status" class="form-label">Marital Status</label>
                                                <select class="form-select" name="marital_status" id="marital_status" value="<?= isset($teacher) ? htmlspecialchars($teacher->marital_status) : '' ?>">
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
                                                    <input type="email" name="email"
                                                        class="form-control form-control-icon" id="email"
                                                        placeholder="example@gmail.com" required value="<?= isset($teacher) ? htmlspecialchars($teacher->email) : '' ?>">
                                                    <i class="ri-mail-unread-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="phone" class="form-label">Phone Number <span
                                                        class="text-danger">*</span></label>
                                                <div class="form-icon">
                                                    <input type="tel" name="phone"
                                                        class="form-control form-control-icon" id="phone"
                                                        placeholder="9876543210" required value="<?= isset($teacher) ? htmlspecialchars($teacher->phone) : '' ?>">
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
                                                        placeholder="Emergency contact number" value="<?= isset($teacher) ? htmlspecialchars($teacher->emergency_contact) : '' ?>">
                                                    <i class="ri-phone-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="website" class="form-label">Website/Portfolio</label>
                                                <div class="form-icon">
                                                    <input type="url" name="website"
                                                        class="form-control form-control-icon" id="website"
                                                        placeholder="https://your-website.com" value="<?= isset($teacher) ? htmlspecialchars($teacher->website) : '' ?>">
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
                                                    rows="2" placeholder="Enter current address"><?= isset($teacher) ? htmlspecialchars($teacher->current_addr) : '' ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="permanent_addr" class="form-label">Permanent Address</label>
                                                <textarea class="form-control" name="permanent_addr" id="permanent_addr"
                                                    rows="2" placeholder="Enter permanent address"><?= isset($teacher) ? htmlspecialchars($teacher->permanent_addr) : '' ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="state" class="form-label">State</label>
                                        <div class="form-icon">
                                            <input type="text" class="form-control form-control-icon" name="state"
                                                id="state" placeholder="Enter state" value="<?= isset($teacher) ? htmlspecialchars($teacher->state) : '' ?>">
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
                                                        placeholder="e.g., Senior Teacher, HOD" value="<?= isset($teacher) ? htmlspecialchars($teacher->designation) : '' ?>">
                                                    <i class="ri-award-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="date_of_joining" class="form-label">Date of Joining</label>
                                                <div class="form-icon">
                                                    <input type="date" class="form-control form-control-icon"
                                                        name="date_of_joining" id="date_of_joining" value="<?= isset($teacher) ? htmlspecialchars($teacher->date_of_joining) : '' ?>">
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
                                                <select class="form-control" name="skillsInput[]" data-choices data-choices-text-unique-true multiple id="skillsInput">
                                                    <option value="illustrator">Illustrator</option>
                                                    <option value="photoshop">Photoshop</option>
                                                    <option value="css">CSS</option>
                                                    <option value="html">HTML</option>
                                                    <option value="javascript">Javascript</option>
                                                    <option value="python">Python</option>
                                                    <option value="php">PHP</option>
                                                    <?php if (isset($all_skills)) foreach ($all_skills as $skill): ?>
                                                        <?php if (!in_array(strtolower($skill['skill']), ['illustrator','photoshop','css','html','javascript','python','php'])): ?>
                                                            <option value="<?= htmlspecialchars($skill['skill']) ?>" <?= (isset($teacher_skills) && in_array($skill['skill'], $teacher_skills)) ? 'selected' : '' ?>><?= htmlspecialchars($skill['skill']) ?></option>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </select>
                                                <small class="form-text text-muted">Type to add new skills or select from the list.</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="specialties" class="form-label">Additional
                                                    Specialties</label>
                                                <textarea class="form-control" name="specialties" id="specialties"
                                                    rows="2"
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
                                                <textarea class="form-control" name="experience" id="experience"
                                                    rows="3"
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
                                                        placeholder="Enter username" required value="<?= isset($teacher) ? htmlspecialchars($teacher->username) : '' ?>">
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
                                                        placeholder="Enter password" required>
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
                                                        placeholder="Enter reference code" value="<?= isset($teacher) ? htmlspecialchars($teacher->reference_code) : '' ?>">
                                                    <i class="ri-key-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="linked_in_link" class="form-label">LinkedIn Profile</label>
                                                <div class="form-icon">
                                                    <input type="url" name="linked_in_link"
                                                        class="form-control form-control-icon" id="linked_in_link"
                                                        placeholder="LinkedIn profile URL" value="<?= isset($teacher) ? htmlspecialchars($teacher->linked_in_link) : '' ?>">
                                                    <i class="ri-linkedin-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="x_link" class="form-label">X (Twitter) Profile</label>
                                        <div class="form-icon">
                                            <input type="url" name="x_link" class="form-control form-control-icon"
                                                id="x_link" placeholder="X (Twitter) profile URL" value="<?= isset($teacher) ? htmlspecialchars($teacher->x_link) : '' ?>">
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
                                        <input type="file" class="form-control" name="uploaded_resume"
                                            id="uploaded_resume" accept=".pdf,.doc,.docx">
                                        <div class="form-text">Upload resume in PDF, DOC, or DOCX format</div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="text-center">
                                    <button type="submit" name="teacher_add" value="1"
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

                <!-- Teachers List Column -->
                <div class="col-xl-4">
                    <div class="card h-100">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0 text-center fw-bold">
                                <i class="ri-team-line me-2 text-primary"></i>Registered Teachers
                            </h5>
                        </div>
                        <div class="card-body p-3">
                            <?php
                            if (isset($teachers) && !empty($teachers)):
                                // Pagination variables
                                $total_teachers = count($teachers);
                                $teachers_per_page = 10;
                                $total_pages = ceil($total_teachers / $teachers_per_page);
                                $current_page = isset($_GET['page']) ? intval($_GET['page']) : 1;
                                $current_page = max(1, min($current_page, $total_pages));
                                $start_index = ($current_page - 1) * $teachers_per_page;
                                $end_index = min($start_index + $teachers_per_page - 1, $total_teachers - 1);
                                ?>
                                <div class="row g-3" style="max-height: 600px; overflow-y: auto;">
                                    <?php for ($i = $start_index; $i <= $end_index; $i++):
                                        $teacher = $teachers[$i];
                                        $status_class = '';
                                        switch ($teacher->status ?? 'active') {
                                            case 'active':
                                                $status_class = 'bg-success';
                                                break;
                                            case 'inactive':
                                                $status_class = 'bg-warning';
                                                break;
                                            case 'suspended':
                                                $status_class = 'bg-danger';
                                                break;
                                            case 'block':
                                                $status_class = 'bg-dark';
                                                break;
                                            default:
                                                $status_class = 'bg-success';
                                        }
                                        ?>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-3 rounded shadow-sm bg-white position-relative teacher-mini-card mb-2"
                                                style="transition: box-shadow 0.2s; border: 1px solid #f1f1f1;">
                                                <div class="position-absolute top-0 end-0 m-2">
                                                    <span
                                                        class="badge rounded-pill <?= $status_class ?> px-3 py-1 fs-12 shadow">
                                                        <?= ucfirst($teacher->status ?? 'active') ?>
                                                    </span>
                                                </div>
                                                <div class="flex-shrink-0 me-3">
                                                    <div id="teacher-avatar-<?= $teacher->teacher_id ?>"
                                                        style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #ede7f6; border: 2px solid #6c63ff; overflow: hidden;">
                                                        <?php if (!empty($teacher->profile_pic) && file_exists($teacher->profile_pic)): ?>
                                                            <img src="<?= base_url($teacher->profile_pic) ?>" alt=""
                                                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                                        <?php else: ?>
                                                            <span
                                                                style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 1.5rem; font-weight: 700; color: #6c63ff; border-radius: 50%; background: #ede7f6;">
                                                                <?= strtoupper(substr($teacher->f_name, 0, 1)) ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <div>
                                                            <h6 class="mb-0 fw-semibold text-primary fs-15">
                                                                <?= $teacher->f_name . ' ' . $teacher->l_name; ?>
                                                            </h6>
                                                            <div class="text-muted small mb-0">
                                                                <i class="ri-mail-line me-1"></i><?= $teacher->email ?? '' ?>
                                                            </div>
                                                        </div>
                                                        <span class="badge bg-primary ms-2">#<?= $teacher->teacher_id; ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                                <?php if ($total_pages > 1): ?>
                                    <div class="card-footer bg-light border-0 mt-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                Showing <?= $start_index + 1; ?> to <?= min($end_index + 1, $total_teachers); ?>
                                                of <?= $total_teachers; ?> teachers
                                            </small>
                                            <div class="d-flex">
                                                <?php if ($current_page > 1): ?>
                                                    <a href="?page=<?= $current_page - 1; ?>"
                                                        class="btn btn-sm btn-outline-primary me-1">
                                                        <i class="ri-arrow-left-s-line"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <span class="btn btn-sm btn-primary me-1"><?= $current_page; ?></span>
                                                <?php if ($current_page < $total_pages): ?>
                                                    <a href="?page=<?= $current_page + 1; ?>"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="ri-arrow-right-s-line"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-user-line fs-1 d-block mb-2"></i>
                                        No teachers registered yet
                                    </div>
                                </div>
                            <?php endif; ?>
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
        // Form validation and submission
        const form = document.getElementById('teacherRegistrationForm');
        const profileInput = document.getElementById('profile-img-file-input');
        const profileImage = document.querySelector('.user-profile-image');

        // Handle profile image preview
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

        // Form submission handler
        form.addEventListener('submit', function (e) {
            // Basic validation
            const requiredFields = form.querySelectorAll('[required]');
            let allValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    allValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!allValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }

            // Email validation
            const email = document.getElementById('email').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email && !emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return false;
            }

            // Phone validation
            const phone = document.getElementById('phone').value;
            const phoneRegex = /^[0-9]{10}$/;
            if (phone && !phoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit phone number.');
                return false;
            }

            console.log('Form submitted successfully!');
        });

        // Auto-generate username from first name and last name
        const fname = document.getElementById('f_name');
        const lname = document.getElementById('l_name');
        const username = document.getElementById('username');

        function generateUsername() {
            if (fname.value && lname.value) {
                const generatedUsername = (fname.value.toLowerCase() + '.' + lname.value.toLowerCase()).replace(/\s+/g, '');
                if (!username.value) {
                    username.value = generatedUsername;
                }
            }
        }

        fname.addEventListener('blur', generateUsername);
        lname.addEventListener('blur', generateUsername);

        // Copy current address to permanent address
        const currentAddr = document.getElementById('current_addr');
        const permanentAddr = document.getElementById('permanent_addr');

        currentAddr.addEventListener('blur', function () {
            if (currentAddr.value && !permanentAddr.value) {
                if (confirm('Copy current address to permanent address?')) {
                    permanentAddr.value = currentAddr.value;
                }
            }
        });

        document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('teacherRegistrationForm').reset();
            // Reset Choices.js or similar if used
            if (window.Choices) {
                var skillsInput = document.getElementById('skillsInput');
                if (skillsInput && skillsInput.choices) {
                    skillsInput.choices.clearStore();
                }
            }
        });
    });
</script>