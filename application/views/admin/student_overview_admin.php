<?php include "header.php"; ?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Student Details</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('admin/user_manage_student') ?>">Students</a></li>
                                <li class="breadcrumb-item active">Overview</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-lg border-0 rounded-4 p-4 mb-4">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-4 text-center">
                                <div style="width: 100px; height: 100px; border-radius: 50%; background: #ede7f6; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; color: #6c63ff; margin: 0 auto 1rem auto;">
                                    <?= strtoupper(substr($student->f_name, 0, 1)) ?>
                                </div>
                                <h3 class="text-primary mb-1"><?= htmlspecialchars($student->f_name . ' ' . $student->l_name) ?></h3>
                                <span class="badge <?= $student->status == 'active' ? 'bg-success' : 'bg-warning' ?> mb-2"> <?= ucfirst($student->status) ?> </span>
                                <div class="mb-2 text-muted">Username: <?= htmlspecialchars($student->username) ?></div>
                                <div class="mb-2 text-muted">Email: <?= htmlspecialchars($student->email) ?></div>
                                <div class="mb-2 text-muted">Phone: <?= htmlspecialchars($student->phone) ?></div>
                                <div class="mb-2 text-muted">DOB: <?= htmlspecialchars($student->dob) ?></div>
                                <div class="mb-2 text-muted">City: <?= htmlspecialchars($student->city) ?></div>
                                <div class="mb-2 text-muted">State: <?= htmlspecialchars($student->state) ?></div>
                                <div class="mb-2 text-muted">Pincode: <?= htmlspecialchars($student->pincode) ?></div>
                                <div class="mb-2 text-muted">Created: <?= htmlspecialchars($student->created_at) ?></div>
                            </div>
                            <div class="col-md-8">
                                <h5 class="mb-3">About</h5>
                                <p><?= nl2br(htmlspecialchars($student->description)) ?></p>
                                <hr>
                                <h5 class="mb-3">Address</h5>
                                <p><?= htmlspecialchars($student->address) ?></p>
                                <hr>
                                <h5 class="mb-3">Courses In</h5>
                                <p><?= htmlspecialchars($student->courses_in) ?></p>
                                <hr>
                                <h5 class="mb-3">Social Links</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if ($student->facebook_link): ?><a href="<?= $student->facebook_link ?>" class="btn btn-sm btn-outline-primary" target="_blank"><i class="ri-facebook-fill"></i> Facebook</a><?php endif; ?>
                                    <?php if ($student->twitter_link): ?><a href="<?= htmlspecialchars($student->twitter_link) ?>" class="btn btn-sm btn-outline-info" target="_blank"><i class="ri-twitter-fill"></i> Twitter</a><?php endif; ?>
                                    <?php if ($student->linked_in_link): ?><a href="<?= htmlspecialchars($student->linked_in_link) ?>" class="btn btn-sm btn-outline-primary" target="_blank"><i class="ri-linkedin-fill"></i> LinkedIn</a><?php endif; ?>
                                    <?php if ($student->insta_link): ?><a href="<?= htmlspecialchars($student->insta_link) ?>" class="btn btn-sm btn-outline-danger" target="_blank"><i class="ri-instagram-fill"></i> Instagram</a><?php endif; ?>
                                    <?php if ($student->website): ?><a href="<?= htmlspecialchars($student->website) ?>" class="btn btn-sm btn-outline-dark" target="_blank"><i class="ri-global-line"></i> Website</a><?php endif; ?>
                                    <?php if ($student->github_link): ?><a href="<?= htmlspecialchars($student->github_link) ?>" class="btn btn-sm btn-outline-dark" target="_blank"><i class="ri-github-fill"></i> Github</a><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?> 