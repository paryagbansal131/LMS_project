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
                <div class="col-xl-12">
                    <div class="card">
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $this->session->flashdata('success'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <?php if ($this->session->flashdata('info')): ?>
                            <div class="alert alert-dismissible fade show" style="background-color: #e0e7ff; color: #4b0082;" role="alert">
                                <i class="ri-information-line me-2 fs-5"></i>
                                <?php echo $this->session->flashdata('info'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <div class="card-header border-bottom">
                            <h4 class="card-title mb-0 text-center fw-bold fs-2 text-primary">
                                <i class="ri-user-add-line me-2"></i>Edit Teacher Details
                            </h4>
                        </div>
                        <div class="card-body" style="position: relative; z-index: 1;">
                            <?php include 'teacher_create.php'; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('teacherRegistrationForm').reset();
        if (window.Choices) {
            var skillsInput = document.getElementById('skillsInput');
            if (skillsInput && skillsInput.choices) {
                skillsInput.choices.clearStore();
            }
        }
    });
});
</script>
<?php include "footer.php"; ?> 