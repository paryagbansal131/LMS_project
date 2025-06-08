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
                                                        required>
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
                                                        required>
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
                                                        placeholder="Enter teacher ID" required>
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
                                                        id="dob">
                                                    <i class="ri-calendar-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="marital_status" class="form-label">Marital Status</label>
                                                <select class="form-select" name="marital_status" id="marital_status">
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
                                                        placeholder="example@gmail.com" required>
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
                                                        placeholder="9876543210" required>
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
                                                        placeholder="Emergency contact number">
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
                                                        placeholder="https://your-website.com">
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
                                                    rows="2" placeholder="Enter current address"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="permanent_addr" class="form-label">Permanent Address</label>
                                                <textarea class="form-control" name="permanent_addr" id="permanent_addr"
                                                    rows="2" placeholder="Enter permanent address"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="state" class="form-label">State</label>
                                        <div class="form-icon">
                                            <input type="text" class="form-control form-control-icon" name="state"
                                                id="state" placeholder="Enter state">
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
                                                        placeholder="e.g., Senior Teacher, HOD">
                                                    <i class="ri-award-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="date_of_joining" class="form-label">Date of Joining</label>
                                                <div class="form-icon">
                                                    <input type="date" class="form-control form-control-icon"
                                                        name="date_of_joining" id="date_of_joining">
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
                                                    placeholder="e.g., Mathematics, Physics, Computer Science"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="skillsInput" class="form-label">Skills</label>
                                            <select class="form-control" name="skillsInput" data-choices
                                                data-choices-text-unique-true multiple id="skillsInput">
                                                <option value="illustrator">Illustrator</option>
                                                <option value="photoshop">Photoshop</option>
                                                <option value="css">CSS</option>
                                                <option value="html">HTML</option>
                                                <option value="javascript" selected>Javascript</option>
                                                <option value="python">Python</option>
                                                <option value="php">PHP</option>
                                            </select>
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
                                                    placeholder="Any additional skills or specialties"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="qualification" class="form-label">Qualification</label>
                                                <textarea class="form-control" name="qualification" id="qualification"
                                                    rows="3"
                                                    placeholder="Educational qualifications and degrees"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="experience" class="form-label">Experience</label>
                                                <textarea class="form-control" name="experience" id="experience"
                                                    rows="3"
                                                    placeholder="Previous teaching experience and achievements"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="achievements" class="form-label">Achievements</label>
                                                <textarea class="form-control" name="achievements" id="achievements"
                                                    rows="3"
                                                    placeholder="Awards, recognitions, and notable achievements"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="rating" class="form-label">Initial Rating (1-5)</label>
                                                <select class="form-select" name="rating" id="rating">
                                                    <option value="">Select Rating</option>
                                                    <option value="1">1 - Poor</option>
                                                    <option value="2">2 - Fair</option>
                                                    <option value="3">3 - Good</option>
                                                    <option value="4">4 - Very Good</option>
                                                    <option value="5">5 - Excellent</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" name="status" id="status">
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                    <option value="suspended">Suspended</option>
                                                    <option value="block">Blocked</option>
                                                </select>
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
                                                        placeholder="Enter username" required>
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
                                                        placeholder="Enter reference code">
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
                                                        placeholder="LinkedIn profile URL">
                                                    <i class="ri-linkedin-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="x_link" class="form-label">X (Twitter) Profile</label>
                                        <div class="form-icon">
                                            <input type="url" name="x_link" class="form-control form-control-icon"
                                                id="x_link" placeholder="X (Twitter) profile URL">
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
                                            placeholder="Brief description about the teacher, teaching style, interests, etc."></textarea>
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
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th scope="col" class="text-center">ID</th>
                                            <th scope="col">Name</th>
                                            <th scope="col" class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (isset($teachers) && !empty($teachers)):
                                            // Pagination variables
                                            $total_teachers = count($teachers);
                                            $teachers_per_page = 10;
                                            $total_pages = ceil($total_teachers / $teachers_per_page);

                                            // Get current page from URL parameter, default to 1
                                            $current_page = isset($_GET['page']) ? intval($_GET['page']) : 1;
                                            $current_page = max(1, min($current_page, $total_pages));

                                            // Calculate start and end indices for the current page
                                            $start_index = ($current_page - 1) * $teachers_per_page;
                                            $end_index = min($start_index + $teachers_per_page - 1, $total_teachers - 1);

                                            // Display teachers for current page
                                            for ($i = $start_index; $i <= $end_index; $i++):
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
                                                <tr>
                                                    <td class="text-center">
                                                        <span
                                                            class="badge bg-primary">#<?php echo $teacher->teacher_id; ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-xs me-2">
                                                                <div class="avatar-title rounded-circle bg-light text-primary">
                                                                    <?php echo strtoupper(substr($teacher->f_name, 0, 1)); ?>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0 font-size-14">
                                                                    <?php echo $teacher->f_name . ' ' . $teacher->l_name; ?>
                                                                </h6>
                                                                <p class="text-muted mb-0 font-size-12">
                                                                    <?php echo $teacher->email ?? ''; ?></p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge <?php echo $status_class; ?> font-size-10">
                                                            <?php echo ucfirst($teacher->status ?? 'active'); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php
                                            endfor;
                                        else:
                                            ?>
                                            <tr>
                                                <td colspan="3" class="text-center py-4">
                                                    <div class="text-muted">
                                                        <i class="ri-user-line fs-1 d-block mb-2"></i>
                                                        No teachers registered yet
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php if (isset($teachers) && !empty($teachers) && $total_pages > 1): ?>
                                <div class="card-footer bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            Showing <?php echo $start_index + 1; ?> to
                                            <?php echo min($end_index + 1, $total_teachers); ?>
                                            of <?php echo $total_teachers; ?> teachers
                                        </small>
                                        <div class="d-flex">
                                            <?php if ($current_page > 1): ?>
                                                <a href="?page=<?php echo $current_page - 1; ?>"
                                                    class="btn btn-sm btn-outline-primary me-1">
                                                    <i class="ri-arrow-left-s-line"></i>
                                                </a>
                                            <?php endif; ?>

                                            <span class="btn btn-sm btn-primary me-1"><?php echo $current_page; ?></span>

                                            <?php if ($current_page < $total_pages): ?>
                                                <a href="?page=<?php echo $current_page + 1; ?>"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="ri-arrow-right-s-line"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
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
    });
</script>

<style>
    .form-icon {
        position: relative;
    }

    .form-icon i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        z-index: 10;
    }

    .form-control-icon {
        padding-left: 40px;
    }

    .textarea-icon {
        top: 15px !important;
        transform: none !important;
    }

    .profile-photo-edit {
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .profile-photo-edit:hover {
        transform: scale(1.1);
    }

    .card-title {
        color: #495057;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
    }

    .btn-lg {
        font-size: 1.1rem;
        font-weight: 600;
    }

    .alert {
        border-radius: 10px;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .card-header {
        border-radius: 15px 15px 0 0 !important;
    }

    .avatar-xs {
        width: 2rem;
        height: 2rem;
    }

    .avatar-title {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 1020;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .col-xl-8 {
            order: 1;
        }

        .col-xl-4 {
            order: 2;
            margin-top: 1rem;
        }

        .user-profile-image {
            width: 100px !important;
            height: 100px !important;
        }
    }

    /* Custom scrollbar for teachers list */
    .table-responsive::-webkit-scrollbar {
        width: 6px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Form validation styles */
    .is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    /* Section dividers */
    .border-bottom {
        border-bottom: 2px solid #e9ecef !important;
    }

    /* Badge styles */
    .badge {
        font-size: 0.75em;
        font-weight: 600;
    }

    /* Button hover effects */
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    /* Loading animation for form submission */
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* File input styling */
    input[type="file"] {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        background-color: #f8f9fa;
        transition: border-color 0.3s ease;
    }

    input[type="file"]:hover {
        border-color: #6c757d;
    }

    input[type="file"]:focus {
        outline: none;
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>