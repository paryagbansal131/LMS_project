<?php
include "header.php";
?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Students List</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                <li class="breadcrumb-item active">Student List</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (
                $this->session->flashdata('success')
            ): ?>
                <div class="alert alert-success mt-2 mb-2">
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger mt-2 mb-2">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
            <div class="row g-4">
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                        <?php
                        $status_class = $student->status == 'active' ? 'bg-success' : 'bg-warning';
                        ?>
                        <div class="col-xl-4 col-md-6">
                            <div class="card shadow-sm border-0 mb-3">
                                <div class="card-body d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div
                                            style="width: 56px; height: 56px; border-radius: 50%; background: #ede7f6; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; color: #6c63ff;">
                                            <?= strtoupper(substr($student->f_name, 0, 1)) ?>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 text-primary">
                                            <?= htmlspecialchars($student->f_name . ' ' . $student->l_name) ?>
                                        </h5>
                                        <div class="mb-1"><span class="badge <?= $status_class ?>">
                                                <?= ucfirst($student->status) ?> </span></div>
                                        <div class="mb-1 text-muted">Email: <?= htmlspecialchars($student->email) ?></div>
                                        <div class="mb-1 text-muted">Phone: <?= htmlspecialchars($student->phone) ?></div>
                                        <div class="d-flex gap-2 mt-2">
                                            <a href="<?= base_url('admin/student_overview_admin/' . $student->id) ?>"
                                                class="btn btn-sm btn-outline-primary">View Details</a>
                                            <a href="<?= base_url('admin/block_student/' . $student->id) ?>"
                                                class="btn btn-sm btn-outline-warning"
                                                onclick="return confirm('Are you sure you want to toggle this student\'s status?')">
                                                <?= $student->status == 'active' ? 'Block' : 'Activate' ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">No students found.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>