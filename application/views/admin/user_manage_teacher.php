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
                        <h4 class="mb-sm-0">Teachers Management</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                <li class="breadcrumb-item active">Teachers</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Teachers</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        <span class="counter-value" data-target="<?= isset($total_teachers) ? $total_teachers : 0 ?>">0</span>
                                    </h4>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-success-subtle rounded fs-3">
                                        <i class="bx bx-user-circle text-success"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Active Teachers</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        <span class="counter-value" data-target="<?= isset($active_teachers) ? $active_teachers : 0 ?>">0</span>
                                    </h4>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-primary-subtle rounded fs-3">
                                        <i class="bx bx-user-check text-primary"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Inactive Teachers</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        <span class="counter-value" data-target="<?= isset($inactive_teachers) ? $inactive_teachers : 0 ?>">0</span>
                                    </h4>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-warning-subtle rounded fs-3">
                                        <i class="bx bx-user-x text-warning"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">New This Month</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                        <span class="counter-value" data-target="<?= isset($new_teachers) ? $new_teachers : 0 ?>">0</span>
                                    </h4>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded fs-3">
                                        <i class="bx bx-user-plus text-info"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter Controls -->
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="<?= base_url('AdminController/view_teachers') ?>">
                        <div class="row g-3">
                            <div class="col-xxl-4 col-sm-6">
                                <div class="search-box">
                                    <input type="text" class="form-control" id="searchMemberList" name="search"
                                        placeholder="Search by name, email, teacher ID..." 
                                        value="<?= isset($search) ? htmlspecialchars($search) : '' ?>">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            
                            <div class="col-xxl-2 col-sm-6">
                                <select class="form-select" name="status" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="active" <?= (isset($status_filter) && $status_filter == 'active') ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= (isset($status_filter) && $status_filter == 'inactive') ? 'selected' : '' ?>>Inactive</option>
                                    <option value="suspended" <?= (isset($status_filter) && $status_filter == 'suspended') ? 'selected' : '' ?>>Suspended</option>
                                    <option value="block" <?= (isset($status_filter) && $status_filter == 'block') ? 'selected' : '' ?>>Blocked</option>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="ri-search-line me-1"></i> Search
                                </button>
                            </div>

                            <div class="col-xxl-4 col-sm-8">
                                <div class="d-flex gap-2 justify-content-sm-end">
                                    <button type="button" id="grid-view-button"
                                        class="btn btn-soft-info nav-link btn-icon fs-14 active filter-button">
                                        <i class="ri-grid-fill"></i>
                                    </button>
                                    <button type="button" id="list-view-button"
                                        class="btn btn-soft-info nav-link btn-icon fs-14 filter-button">
                                        <i class="ri-list-unordered"></i>
                                    </button>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-soft-info btn-icon fs-14" 
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-2-fill"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="<?= base_url('AdminController/export_teachers') ?>">
                                                <i class="ri-download-line me-2"></i>Export CSV</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="bulkDelete()">
                                                <i class="ri-delete-bin-line me-2"></i>Bulk Delete</a></li>
                                        </ul>
                                    </div>
                                    <a href="<?= base_url('AdminController/teacher_registration') ?>" 
                                        class="btn btn-success">
                                        <i class="ri-add-fill me-1 align-bottom"></i> Add Teacher
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Teachers Listing -->
            <div class="row">
                <div class="col-lg-12">
                    <div>
                        <div id="teamlist">
                            <div class="team-list grid-view-filter row" id="team-member-list">
                                <?php if (!empty($teachers)): ?>
                                    <?php foreach ($teachers as $teacher): ?>
                                        <div class="col-lg-4 col-md-6 team-member-item" data-teacher-id="<?= $teacher->id ?>">
                                            <div class="card team-box shadow-sm">
                                                <div class="team-cover">
                                                    <img src="<?= base_url('assets/images/small/img-9.jpg') ?>" alt="" class="img-fluid">
                                                </div>
                                                <div class="card-body p-4">
                                                    <div class="row align-items-center team-row">
                                                        <div class="col team-settings">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <div class="bookmark-icon flex-shrink-0 me-2">
                                                                        <input type="checkbox" id="teacher_<?= $teacher->id ?>" 
                                                                            class="bookmark-input teacher-checkbox" value="<?= $teacher->id ?>">
                                                                        <label for="teacher_<?= $teacher->id ?>" class="btn-bookmark">
                                                                            <i class="ri-heart-3-line"></i>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col text-end dropdown">
                                                                    <a href="javascript:void(0);" class="dropdown-toggle arrow-none card-drop" 
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="ri-more-2-fill text-muted"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-end">
                                                                        <a class="dropdown-item edit-item-btn" 
                                                                            href="<?= base_url('AdminController/edit_teacher/' . $teacher->id) ?>">
                                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" 
                                                                            href="<?= base_url('AdminController/view_teacher/' . $teacher->id) ?>">
                                                                            <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View Details
                                                                        </a>
                                                                        <div class="dropdown-divider"></div>
                                                                        <?php if ($teacher->status == 'active'): ?>
                                                                            <a class="dropdown-item" 
                                                                                href="<?= base_url('AdminController/update_teacher_status/' . $teacher->id . '/inactive') ?>">
                                                                                <i class="ri-user-unfollow-line me-2 text-warning"></i> Deactivate
                                                                            </a>
                                                                        <?php else: ?>
                                                                            <a class="dropdown-item" 
                                                                                href="<?= base_url('AdminController/update_teacher_status/' . $teacher->id . '/active') ?>">
                                                                                <i class="ri-user-follow-line me-2 text-success"></i> Activate
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <a class="dropdown-item remove-item-btn" 
                                                                            href="javascript:void(0);" 
                                                                            onclick="confirmDelete(<?= $teacher->id ?>, '<?= htmlspecialchars($teacher->f_name . ' ' . $teacher->l_name) ?>')">
                                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="text-center">
                                                        <div class="avatar-lg img-thumbnail rounded-circle flex-shrink-0 mx-auto">
                                                            <?php if (!empty($teacher->profile_pic) && file_exists('./' . $teacher->profile_pic)): ?>
                                                                <img src="<?= base_url($teacher->profile_pic) ?>" alt="" 
                                                                    class="img-fluid d-block rounded-circle">
                                                            <?php else: ?>
                                                                <div class="avatar-title bg-light rounded-circle text-primary fs-20">
                                                                    <?= strtoupper(substr($teacher->f_name, 0, 1) . substr($teacher->l_name, 0, 1)) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="mt-3">
                                                            <a href="javascript:void(0);" class="stretched-link teacher-name-link" 
                                                                data-teacher-id="<?= $teacher->id ?>"
                                                                data-bs-toggle="offcanvas" data-bs-target="#member-overview">
                                                                <h5 class="fs-16 mb-1"><?= htmlspecialchars($teacher->f_name . ' ' . $teacher->l_name) ?></h5>
                                                            </a>
                                                            <p class="text-muted mb-0"><?= htmlspecialchars($teacher->designation ?: 'Teacher') ?></p>
                                                            <p class="text-muted fs-13 mb-1">ID: <?= htmlspecialchars($teacher->teacher_id) ?></p>
                                                        </div>
                                                        
                                                        <!-- Status Badge -->
                                                        <div class="mt-2">
                                                            <?php
                                                            $status_class = '';
                                                            $status_text = '';
                                                            switch($teacher->status) {
                                                                case 'active':
                                                                    $status_class = 'badge-soft-success';
                                                                    $status_text = 'Active';
                                                                    break;
                                                                case 'inactive':
                                                                    $status_class = 'badge-soft-warning';
                                                                    $status_text = 'Inactive';
                                                                    break;
                                                                case 'suspended':
                                                                    $status_class = 'badge-soft-danger';
                                                                    $status_text = 'Suspended';
                                                                    break;
                                                                case 'block':
                                                                    $status_class = 'badge-soft-dark';
                                                                    $status_text = 'Blocked';
                                                                    break;
                                                                default:
                                                                    $status_class = 'badge-soft-secondary';
                                                                    $status_text = ucfirst($teacher->status);
                                                            }
                                                            ?>
                                                            <span class="badge <?= $status_class ?> fs-12"><?= $status_text ?></span>
                                                        </div>

                                                        <!-- Contact Info -->
                                                        <div class="mt-3">
                                                            <div class="d-flex justify-content-center gap-2 text-muted fs-13">
                                                                <span><i class="ri-mail-line me-1"></i><?= htmlspecialchars($teacher->email) ?></span>
                                                            </div>
                                                            <?php if (!empty($teacher->phone)): ?>
                                                                <div class="d-flex justify-content-center gap-2 text-muted fs-13 mt-1">
                                                                    <span><i class="ri-phone-line me-1"></i><?= htmlspecialchars($teacher->phone) ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>

                                                        <!-- Specialization -->
                                                        <?php if (!empty($teacher->subject_specialization)): ?>
                                                            <div class="mt-2">
                                                                <span class="badge badge-soft-primary"><?= htmlspecialchars($teacher->subject_specialization) ?></span>
                                                            </div>
                                                        <?php endif; ?>

                                                        <!-- Experience & Rating -->
                                                        <div class="row mt-3 text-center">
                                                            <?php if (!empty($teacher->experience)): ?>
                                                                <div class="col-6">
                                                                    <div class="border-end">
                                                                        <h6 class="mb-1 text-primary"><?= htmlspecialchars($teacher->experience) ?> yr<?= $teacher->experience != 1 ? 's' : '' ?></h6>
                                                                        <p class="text-muted mb-0 fs-13">Experience</p>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            <?php if (!empty($teacher->rating)): ?>
                                                                <div class="col-6">
                                                                    <h6 class="mb-1 text-warning">
                                                                        <?= number_format($teacher->rating, 1) ?> 
                                                                        <i class="ri-star-fill fs-12"></i>
                                                                    </h6>
                                                                    <p class="text-muted mb-0 fs-13">Rating</p>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-12">
                                        <div class="py-4 mt-4 text-center">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                colors="primary:#405189,secondary:#0ab39c" style="width:72px;height:72px">
                                            </lord-icon>
                                            <h5 class="mt-4">No Teachers Found</h5>
                                            <p class="text-muted">Try adjusting your search criteria or add new teachers.</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Pagination -->
                            <?php if (isset($total_pages) && $total_pages > 1): ?>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="pagination-block pagination-sep justify-content-center justify-content-sm-end mb-sm-0">
                                            <div class="page-item">
                                                <nav aria-label="Page navigation">
                                                    <ul class="pagination justify-content-center">
                                                        <?php if ($current_page > 1): ?>
                                                            <li class="page-item">
                                                                <a class="page-link" href="<?= base_url('AdminController/view_teachers?' . http_build_query(array_merge($_GET, ['page' => $current_page - 1]))) ?>">
                                                                    <i class="ri-arrow-left-line"></i>
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>

                                                        <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                                                            <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                                                                <a class="page-link" href="<?= base_url('AdminController/view_teachers?' . http_build_query(array_merge($_GET, ['page' => $i]))) ?>">
                                                                    <?= $i ?>
                                                                </a>
                                                            </li>
                                                        <?php endfor; ?>

                                                        <?php if ($current_page < $total_pages): ?>
                                                            <li class="page-item">
                                                                <a class="page-link" href="<?= base_url('AdminController/view_teachers?' . http_build_query(array_merge($_GET, ['page' => $current_page + 1]))) ?>">
                                                                    <i class="ri-arrow-right-line"></i>
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>

                        <!-- Member Overview Offcanvas -->
                        <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="member-overview">
                            <div class="offcanvas-body profile-offcanvas p-0">
                                <div class="team-cover">
                                    <img src="<?= base_url('assets/images/small/img-9.jpg') ?>" alt="" class="img-fluid" />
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
                                                    <li><a class="dropdown-item edit-profile-btn" href="javascript:void(0);">
                                                        <i class="ri-pencil-line me-2 align-middle"></i>Edit</a></li>
                                                    <li><a class="dropdown-item delete-profile-btn" href="javascript:void(0);">
                                                        <i class="ri-delete-bin-5-line me-2 align-middle"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3 text-center">
                                    <img src="" alt="" class="avatar-lg img-thumbnail rounded-circle mx-auto profile-img" id="offcanvas-profile-img">
                                    <div class="mt-3">
                                        <h5 class="fs-15 profile-name" id="offcanvas-name">Loading...</h5>
                                        <p class="text-muted profile-designation" id="offcanvas-designation">Loading...</p>
                                        <span class="badge profile-status" id="offcanvas-status"></span>
                                    </div>
                                </div>
                                
                                <div class="row g-0 text-center">
                                    <div class="col-6">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h5 class="mb-1 profile-experience" id="offcanvas-experience">-</h5>
                                            <p class="text-muted mb-0">Years Exp</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 border border-dashed border-start-0">
                                            <h5 class="mb-1 profile-rating" id="offcanvas-rating">-</h5>
                                            <p class="text-muted mb-0">Rating</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="p-3">
                                    <h5 class="fs-15 mb-3">Personal Details</h5>
                                    <div class="mb-3">
                                        <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Teacher ID</p>
                                        <h6 id="offcanvas-teacher-id">-</h6>
                                    </div>
                                    <div class="mb-3">
                                        <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Phone</p>
                                        <h6 id="offcanvas-phone">-</h6>
                                    </div>
                                    <div class="mb-3">
                                        <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Email</p>
                                        <h6 id="offcanvas-email">-</h6>
                                    </div>
                                    <div class="mb-3">
                                        <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Specialization</p>
                                        <h6 id="offcanvas-specialization">-</h6>
                                    </div>
                                    <div>
                                        <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Date of Joining</p>
                                        <h6 class="mb-0" id="offcanvas-joining-date">-</h6>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="offcanvas-foorter border p-3 hstack gap-3 text-center position-relative">
                                <button class="btn btn-light w-100">
                                    <i class="ri-question-answer-fill align-bottom ms-1"></i> Send Message
                                </button>
                                <a href="#" class="btn btn-primary w-100" id="view-profile-btn">
                                    <i class="ri-user-3-fill align-bottom ms-1"></i> View Profile
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="delete-teacher-name"></strong>?</p>
                <p class="text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" class="btn btn-danger" id="confirm-delete-btn">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
// View toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const gridViewBtn = document.getElementById('grid-view-button');
    const listViewBtn = document.getElementById('list-view-button');
    const teamList = document.querySelector('.team-list');

    gridViewBtn.addEventListener('click', function() {
        gridViewBtn.classList.add('active');
        listViewBtn.classList.remove('active');
        teamList.classList.remove('list-view-filter');
        teamList.classList.add('grid-view-filter');
    });

    listViewBtn.addEventListener('click', function() {
        listViewBtn.classList.add('active');
        gridViewBtn.classList.remove('active');
        teamList.classList.remove('grid-view-filter');
        teamList.classList.add('list-view-filter');
    });

    // Teacher name click handler for offcanvas
    document.querySelectorAll('.teacher-name-link').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const teacherId = this.getAttribute('data-teacher-id');
            loadTeacherDetails(teacherId);
        });
    });
});

// // Load teacher details in offcanvas
// function loadTeacherDetails(teacherId) {
//     // Make AJAX call to get teacher details
//     fetch('< ?= base_url("AdminController/get_teacher_data/")

</script>