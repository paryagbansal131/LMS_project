<?php
include "header.php";
?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Users</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                <li class="breadcrumb-item active">Instructors</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- search & add new button row -->
            <div class="card">
                <div class="card-body">
                    <form method="get" id="teacherSearchForm">
                        <div class="row g-2 align-items-end">
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ri-search-line"></i></span>
                                    <input type="text" class="form-control" name="search" id="searchUnified"
                                        placeholder="Search by name, teacher ID, or skills..." value="<?= htmlspecialchars($search) ?>">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                </div>
                            </div>
                            <div class="col-sm-auto ms-auto">
                                <div class="list-grid-nav hstack gap-1">
                                    <a href="<?= base_url('add_teacher_admin') ?>" class="btn btn-success w-100"><i class="ri-user-3-fill align-bottom mx-1"></i>Add Teacher</a>
                                    <a href="<?= base_url('teacher_review_approvals') ?>" class="btn btn-primary  w-100">Approve Reviews</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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
            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <div id="teamlist">
                            <div class="team-list grid-view-filter row" id="team-member-list">
                                <div class="row">
                                    <?php if (!empty($teachers)): ?>
                                        <?php foreach ($teachers as $teacher): ?>
                                            <div class="col-xl-4 mb-4">
                                                <div class="card teacher-card position-relative shadow-lg border-0 h-100"
                                                    style="transition: box-shadow 0.2s;">
                                                    <!-- Status Ribbon -->
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span
                                                            class="badge rounded-pill bg-<?= $teacher->status == 'active' ? 'success' : 'danger' ?> px-3 py-2 fs-13 shadow">
                                                            <?= ucfirst($teacher->status) ?>
                                                        </span>
                                                    </div>
                                                    <div class="card-body text-center p-4 bg-light rounded-top">
                                                        <div class="mx-auto mb-3 position-relative"
                                                            style="width: 100px; height: 100px;">
                                                            <div class="avatar-lg rounded-circle border border-3 border-primary shadow"
                                                                style="overflow: hidden; width: 100px; height: 100px; margin: 0 auto;">
                                                                <?php if (!empty($teacher->profile_pic) && file_exists($teacher->profile_pic)): ?>
                                                                    <img src="<?= base_url($teacher->profile_pic) ?>" alt=""
                                                                        class="img-fluid rounded-circle w-100 h-100"
                                                                        style="object-fit: cover;">
                                                                <?php else: ?>
                                                                    <img src="<?= base_url('assets/images/users/avatar-8.jpg') ?>"
                                                                        alt="Default image"
                                                                        class="img-fluid rounded-circle w-100 h-100"
                                                                        style="object-fit: cover;">
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <h4 class="card-title mb-1 fw-bold text-primary">
                                                            <?= $teacher->username ? $teacher->username : $username ?>
                                                        </h4>
                                                        <p class="text-muted mb-2 fs-15">
                                                            <?= $teacher->designation ? $teacher->designation : 'Teacher' ?>
                                                        </p>
                                                        <?php if (!empty($teacher->rating)): ?>
                                                            <div class="mb-2">
                                                                <span class="fs-5 text-warning fw-semibold">
                                                                    <?= number_format($teacher->rating, 1) ?> <i
                                                                        class="ri-star-fill fs-14"></i>
                                                                </span>
                                                                <span class="text-muted fs-13">Rating</span>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="d-flex justify-content-center gap-2 mb-3">
                                                            <a href="<?= $teacher->x_link ? $teacher->x_link : 'https://x.com/' ?>"
                                                                class="btn btn-sm btn-outline-secondary rounded-circle"
                                                                title="Twitter"><i class="ri-twitter-fill"></i></a>
                                                            <a href="tel:<?= $teacher->phone ? $teacher->phone : 'Phone Number Not given' ?>"
                                                                class="btn btn-sm btn-outline-success rounded-circle"
                                                                title="WhatsApp"><i class="ri-whatsapp-line"></i></a>
                                                            <a href="<?= $teacher->linked_in_link ? $teacher->linked_in_link : 'https://www.linkedin.com/' ?>"
                                                                class="btn btn-sm btn-outline-primary rounded-circle"
                                                                title="LinkedIn"><i class="ri-linkedin-fill"></i></a>
                                                        </div>
                                                        <div class="mb-2">
                                                            <span class="text-muted small">Teacher ID:</span> <span
                                                                class="fw-semibold text-dark">#<?= $teacher->teacher_id ?></span>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="card-footer bg-white border-0 rounded-bottom text-center pb-4 pt-3">
                                                        <a href="<?= base_url() ?>view_instructor_admin/<?= $teacher->id ?>"
                                                            class="btn btn-primary w-50 mb-2"><i
                                                                class="ri-user-3-fill align-bottom ms-1"></i> View Profile</a>
                                                        <a href="<?= base_url('edit_teacher_admin/' . $teacher->id) ?>" class="btn btn-warning w-25 mb-2"><i class="ri-edit-2-line"></i> Edit</a>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <?php if ($teacher->status == 'active'): ?>
                                                                <a href="<?= base_url('AdminController/update_teacher_status/' . $teacher->id . '/inactive') ?>"
                                                                    class="btn btn-danger btn-sm px-4">Block</a>
                                                            <?php else: ?>
                                                                <a href="<?= base_url('AdminController/update_teacher_status/' . $teacher->id . '/active') ?>"
                                                                    class="btn btn-success btn-sm px-4">Activate</a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end col -->
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px;">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:72px;height:72px"></lord-icon>
                                            <h5 class="mt-4 text-center">Sorry! No Result Found</h5>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>
                            <div class="py-4 mt-4 text-center" id="noresult" style="display: none;">
                            </div>
                            <!-- Modal -->
                            <div class="modal fade" id="addmemberModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0">

                                        <div class="modal-body">
                                            <form autocomplete="off" id="memberlist-form" class="needs-validation"
                                                novalidate>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <input type="hidden" id="memberid-input" class="form-control"
                                                            value="">
                                                        <div class="px-1 pt-1">
                                                            <div
                                                                class="modal-team-cover position-relative mb-0 mt-n4 mx-n4 rounded-top overflow-hidden">
                                                                <img src="assets/images/small/img-9.jpg" alt=""
                                                                    id="cover-img" class="img-fluid">

                                                                <div
                                                                    class="d-flex position-absolute start-0 end-0 top-0 p-3">
                                                                    <div class="flex-grow-1">
                                                                        <h5 class="modal-title text-white"
                                                                            id="createMemberLabel">Add New Members</h5>
                                                                    </div>
                                                                    <div class="flex-shrink-0">
                                                                        <div class="d-flex gap-3 align-items-center">
                                                                            <div>
                                                                                <label for="cover-image-input"
                                                                                    class="mb-0"
                                                                                    data-bs-toggle="tooltip"
                                                                                    data-bs-placement="top"
                                                                                    title="Select Cover Image">
                                                                                    <div class="avatar-xs">
                                                                                        <div
                                                                                            class="avatar-title bg-light border rounded-circle text-muted cursor-pointer">
                                                                                            <i
                                                                                                class="ri-image-fill"></i>
                                                                                        </div>
                                                                                    </div>
                                                                                </label>
                                                                                <input class="form-control d-none"
                                                                                    value="" id="cover-image-input"
                                                                                    type="file"
                                                                                    accept="image/png, image/gif, image/jpeg">
                                                                            </div>
                                                                            <button type="button"
                                                                                class="btn-close btn-close-white"
                                                                                id="createMemberBtn-close"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"></button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="text-center mb-4 mt-n5 pt-2">
                                                            <div class="position-relative d-inline-block">
                                                                <div class="position-absolute bottom-0 end-0">
                                                                    <label for="member-image-input" class="mb-0"
                                                                        data-bs-toggle="tooltip"
                                                                        data-bs-placement="right"
                                                                        title="Select Member Image">
                                                                        <div class="avatar-xs">
                                                                            <div
                                                                                class="avatar-title bg-light border rounded-circle text-muted cursor-pointer">
                                                                                <i class="ri-image-fill"></i>
                                                                            </div>
                                                                        </div>
                                                                    </label>
                                                                    <input class="form-control d-none" value=""
                                                                        id="member-image-input" type="file"
                                                                        accept="image/png, image/gif, image/jpeg">
                                                                </div>
                                                                <div class="avatar-lg">
                                                                    <div class="avatar-title bg-light rounded-circle">
                                                                        <img src="assets/images/users/user-dummy-img.jpg"
                                                                            id="member-img"
                                                                            class="avatar-md rounded-circle h-auto" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="teammembersName" class="form-label">Name</label>
                                                            <input type="text" class="form-control" id="teammembersName"
                                                                placeholder="Enter name" required>
                                                            <div class="invalid-feedback">Please Enter a member name.
                                                            </div>
                                                        </div>

                                                        <div class="mb-4">
                                                            <label for="designation"
                                                                class="form-label">Designation</label>
                                                            <input type="text" class="form-control" id="designation"
                                                                placeholder="Enter designation" required>
                                                            <div class="invalid-feedback">Please Enter a designation.
                                                            </div>
                                                        </div>
                                                        <input type="hidden" id="project-input" class="form-control"
                                                            value="">
                                                        <input type="hidden" id="task-input" class="form-control"
                                                            value="">

                                                        <div class="hstack gap-2 justify-content-end">
                                                            <button type="button" class="btn btn-light"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-success"
                                                                id="addNewMember">Add Member</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!--end modal-content-->
                                </div>
                                <!--end modal-dialog-->
                            </div>
                            <!--end modal-->

                            <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="member-overview">
                                <!--end offcanvas-header-->
                                <div class="offcanvas-body profile-offcanvas p-0">
                                    <div class="team-cover">
                                        <img src="assets/images/small/img-9.jpg" alt="" class="img-fluid" />
                                    </div>
                                    <div class="p-3">
                                        <div class="team-settings">
                                            <div class="row">

                                                <div class="col text-end dropdown">
                                                    <a href="javascript:void(0);" id="dropdownMenuLink14"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill fs-17"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end"
                                                        aria-labelledby="dropdownMenuLink14">

                                                        <li><a class="dropdown-item" href="javascript:void(0);"><i
                                                                    class="ri-delete-bin-5-line me-2 align-middle"></i>Delete</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <div class="p-3 text-center">
                                        <img src="assets/images/users/avatar-2.jpg" alt=""
                                            class="avatar-lg img-thumbnail rounded-circle mx-auto profile-img">
                                        <div class="mt-3">
                                            <h5 class="fs-15 profile-name">Nancy Martino</h5>
                                            <p class="text-muted profile-designation">Team Leader & HR</p>
                                        </div>
                                        <div class="hstack gap-2 justify-content-center mt-4">
                                            <div class="avatar-xs">
                                                <a href="javascript:void(0);"
                                                    class="avatar-title bg-secondary-subtle text-secondary rounded fs-16">
                                                    <i class="ri-facebook-fill"></i>
                                                </a>
                                            </div>
                                            <div class="avatar-xs">
                                                <a href="javascript:void(0);"
                                                    class="avatar-title bg-success-subtle text-success rounded fs-16">
                                                    <i class="ri-slack-fill"></i>
                                                </a>
                                            </div>
                                            <div class="avatar-xs">
                                                <a href="javascript:void(0);"
                                                    class="avatar-title bg-info-subtle text-info rounded fs-16">
                                                    <i class="ri-linkedin-fill"></i>
                                                </a>
                                            </div>
                                            <div class="avatar-xs">
                                                <a href="javascript:void(0);"
                                                    class="avatar-title bg-danger-subtle text-danger rounded fs-16">
                                                    <i class="ri-dribbble-fill"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-0 text-center">
                                        <div class="col-6">
                                            <div class="p-3 border border-dashed border-start-0">
                                                <h5 class="mb-1 profile-project">124</h5>
                                                <p class="text-muted mb-0">Projects</p>
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-6">
                                            <div class="p-3 border border-dashed border-start-0">
                                                <h5 class="mb-1 profile-task">81</h5>
                                                <p class="text-muted mb-0">Tasks</p>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->
                                    <div class="p-3">
                                        <h5 class="fs-15 mb-3">Personal Details</h5>
                                        <div class="mb-3">
                                            <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Number</p>
                                            <h6>+(256) 2451 8974</h6>
                                        </div>
                                        <div class="mb-3">
                                            <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Email</p>
                                            <h6>nancymartino@email.com</h6>
                                        </div>
                                        <div>
                                            <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Location</p>
                                            <h6 class="mb-0">Carson City - USA</h6>
                                        </div>
                                    </div>
                                    <!-- <div class="p-3 border-top">
                                            <h5 class="fs-15 mb-4">File Manager</h5>
                                            <div class="d-flex mb-3">
                                                <div class="flex-shrink-0 avatar-xs">
                                                    <div class="avatar-title bg-danger-subtle text-danger rounded fs-16">
                                                        <i class="ri-image-2-line"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1"><a href="javascript:void(0);">Images</a></h6>
                                                    <p class="text-muted mb-0">4469 Files</p>
                                                </div>
                                                <div class="text-muted">
                                                    12 GB
                                                </div>
                                            </div>
                                            <div class="d-flex mb-3">
                                                <div class="flex-shrink-0 avatar-xs">
                                                    <div class="avatar-title bg-secondary-subtle text-secondary rounded fs-16">
                                                        <i class="ri-file-zip-line"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1"><a href="javascript:void(0);">Documents</a></h6>
                                                    <p class="text-muted mb-0">46 Files</p>
                                                </div>
                                                <div class="text-muted">
                                                    3.46 GB
                                                </div>
                                            </div>
                                            <div class="d-flex mb-3">
                                                <div class="flex-shrink-0 avatar-xs">
                                                    <div class="avatar-title bg-success-subtle text-success rounded fs-16">
                                                        <i class="ri-live-line"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1"><a href="javascript:void(0);">Media</a></h6>
                                                    <p class="text-muted mb-0">124 Files</p>
                                                </div>
                                                <div class="text-muted">
                                                    4.3 GB
                                                </div>
                                            </div>
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 avatar-xs">
                                                    <div class="avatar-title bg-primary-subtle text-primary rounded fs-16">
                                                        <i class="ri-error-warning-line"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1"><a href="javascript:void(0);">Others</a></h6>
                                                    <p class="text-muted mb-0">18 Files</p>
                                                </div>
                                                <div class="text-muted">
                                                    846 MB
                                                </div>
                                            </div>
                                        </div> -->
                                </div>
                                <!--end offcanvas-body-->
                                <div class="offcanvas-foorter border p-3 hstack gap-3 text-center position-relative">
                                    <button class="btn btn-light w-100"><i
                                            class="ri-question-answer-fill align-bottom ms-1"></i> Send Message</button>
                                    <a href="#" class="btn btn-primary w-100"><i
                                            class="ri-user-3-fill align-bottom ms-1"></i> View Profile</a>
                                </div>
                            </div>
                            <!--end offcanvas-->
                        </div>
                    </div><!-- end col -->
                </div>
                <!--end row-->
            </div><!-- container-fluid -->
        </div><!-- End Page-content -->

        <!-- Pagination -->
        <div class="row g-0 text-center text-sm-start align-items-center mb-4 mt-2">
            <div class="col-sm-6">
                <div>
                    <p class="mb-sm-0 text-muted">
                        Showing <span class="fw-semibold">
                            <?= ($current_page - 1) * 12 + 1 ?>
                        </span> to <span class="fw-semibold">
                            <?= min($current_page * 12, $total_teachers) ?>
                        </span>
                        of <span class="fw-semibold text-decoration-underline">
                            <?= $total_teachers ?>
                        </span> entries
                    </p>
                </div>
            </div>
            <div class="col-sm-6">
                <ul class="pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0">
                    <li class="page-item <?= $current_page == 1 ? 'disabled' : '' ?>">
                        <a href="?page=<?= $current_page - 1 ?>" class="page-link">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                            <a href="?page=<?= $i ?>" class="page-link"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $current_page == $total_pages ? 'disabled' : '' ?>">
                        <a href="?page=<?= $current_page + 1 ?>" class="page-link">Next</a>
                    </li>
                </ul>
            </div>
        </div>

        <?php
        include "footer.php";
        ?>