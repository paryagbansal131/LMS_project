<?php include "header.php"; ?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Pending Approval Course Overview</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Course</a></li>
                                <li class="breadcrumb-item active">Pending Approval</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row gx-lg-5">
                                <div class="col-xl-4 col-md-8 mx-auto">
                                    <div class="product-img-slider sticky-side-div">
                                        <div class="swiper product-thumbnail-slider p-2 rounded bg-light">
                                            <div class="swiper-wrapper">
                                                <?php if (!empty($course_data->thumbnail_img)): ?>
                                                    <div class="swiper-slide">
                                                        <img src="<?= base_url('uploads/thumbnails/' . $course_data->thumbnail_img) ?>"
                                                            alt="<?= htmlspecialchars($course_data->title) ?>"
                                                            class="img-fluid d-block" />
                                                    </div>
                                                <?php else: ?>
                                                    <div class="swiper-slide">
                                                        <img src="<?= base_url() ?>assets/images/courses/default-course.png"
                                                            alt="Default Course Image" class="img-fluid d-block" />
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                                <div class="col-xl-8">
                                    <div class="mt-xl-0 mt-5">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <h4> <u> 
                                                    <strong>Title:  </strong>
                                                    <?=  htmlspecialchars($course_data->title) ?></u></h4>
                                                <div class="hstack gap-3 flex-wrap">
                                                    <div>
                                                        <span class="text-primary fw-medium">
                                                            <?= !empty($course_data->by_instructor) ? htmlspecialchars($course_data->by_instructor) : 'N/A' ?>
                                                        </span>
                                                    </div>
                                                    <div class="vr"></div>
                                                    <div class="text-muted">
                                                        Category: <span class="text-body fw-medium">
                                                            <?= !empty($course_data->in_category) ? htmlspecialchars($course_data->in_category) : 'General' ?>
                                                        </span>
                                                    </div>
                                                    <div class="vr"></div>
                                                    <div class="text-muted">
                                                        Created: <span class="text-body fw-medium">
                                                            <?= !empty($course_data->created_at) ? date('d M, Y', strtotime($course_data->created_at)) : 'N/A' ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <span class="badge bg-warning">Pending Approval</span>
                                            </div>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-lg-6">
                                                <div class="mb-4">
                                                    <strong>Meta Title:</strong> <?= htmlspecialchars($course_data->meta_title) ?><br>
                                                    <strong>Slug:</strong> <?= htmlspecialchars($course_data->slug) ?><br>
                                                    <strong>Meta Keywords:</strong> <?= htmlspecialchars($course_data->meta_keywords) ?><br>
                                                    <strong>Order:</strong> <?= htmlspecialchars($course_data->order) ?><br>
                                                    <strong>Meta Description:</strong> <?= htmlspecialchars($course_data->meta_description) ?><br>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <strong>Selling Price:</strong> <i class="<?= $icon ?> me-1"></i> <?= $currency ?> <?= htmlspecialchars($course_data->selling_price) ?><br>
                                                    <strong>Actual Price:</strong> <i class="<?= $icon ?> me-1"></i> <?= $currency ?> <?= htmlspecialchars($course_data->actual_price) ?><br>
                                                    <strong>Reference Video Link:</strong> <?= htmlspecialchars($course_data->course_trailer) ?><br>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>About:</strong><br>
                                            <span><?= $course_data->about_course ?></span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>What You'll Learn:</strong><br>
                                            <span><?=$course_data->learnings ?></span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Requirements:</strong><br>
                                            <span><?=$course_data->requirements ?></span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Key Features:</strong><br>
                                            <?php if (!empty($course_data->key_highlights)):
                                                $features = json_decode($course_data->key_highlights, true);
                                                if (is_array($features)) {
                                                    echo '<ul>';
                                                    foreach ($features as $f) echo '<li>' . htmlspecialchars($f) . '</li>';
                                                    echo '</ul>';
                                                } else {
                                                    echo htmlspecialchars($course_data->key_highlights);
                                                }
                                            else:
                                                echo 'N/A';
                                            endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?> 