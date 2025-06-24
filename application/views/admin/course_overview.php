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
                        <h4 class="mb-sm-0">Course Details</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Course</a></li>
                                <li class="breadcrumb-item active">Course Details</li>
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

                                                <!-- Additional course images if available -->
                                                <?php if (!empty($course_images)): ?>
                                                    <?php foreach ($course_images as $image): ?>
                                                        <div class="swiper-slide">
                                                            <img src="<?= base_url('uploads/courses/' . $image) ?>"
                                                                alt="Course Image" class="img-fluid d-block" />
                                                        </div>
                                                    <?php endforeach; ?>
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
                                                <h4><?= htmlspecialchars($course_data->title) ?></h4>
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
                                                <div>
                                                    <a href="<?= base_url('CourseController/edit/' . $course_data->id) ?>"
                                                        class="btn btn-light" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Edit Course">
                                                        <i class="ri-pencil-fill align-bottom"></i>
                                                    </a>
                                                    <a href="<?= base_url('add_topic_admin/' . $course_data->id) ?>"
                                                        class="btn btn-light" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Add learning Material">
                                                        <i class=" ri-attachment-line align-bottom"></i>
                                                    </a>
                                                    <!-- <a href="< ?= base_url('CourseController/add_material/' . $course_data->id) ?>"
                                                        class="btn btn-light" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Add learning Material">
                                                        <i class=" ri-attachment-line align-bottom"></i>
                                                    </a> -->
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Rating Section -->
                                        <div class="d-flex flex-wrap gap-2 align-items-center mt-3">
                                            <div class="text-muted fs-16">
                                                <?php
                                                $rating = !empty($course_data->rating) ? floatval($course_data->rating) : 0;
                                                $full_stars = floor($rating);
                                                $half_star = ($rating - $full_stars) >= 0.5 ? 1 : 0;
                                                $empty_stars = 5 - $full_stars - $half_star;

                                                // Display full stars
                                                for ($i = 0; $i < $full_stars; $i++): ?>
                                                    <span class="mdi mdi-star text-warning"></span>
                                                <?php endfor; ?>

                                                <?php if ($half_star): ?>
                                                    <span class="mdi mdi-star-half text-warning"></span>
                                                <?php endif; ?>

                                                <?php for ($i = 0; $i < $empty_stars; $i++): ?>
                                                    <span class="mdi mdi-star-outline text-muted"></span>
                                                <?php endfor; ?>
                                            </div>
                                            <div class="text-muted">
                                                (<?= number_format($rating, 1) ?> -
                                                <?= !empty($total_reviews) ? number_format($total_reviews) : '0' ?>
                                                Reviews)
                                            </div>
                                        </div>

                                        <!-- Course Statistics -->
                                        <div class="row mt-4">
                                            <div class="col-lg-3 col-sm-6">
                                                <div class="p-2 border border-dashed rounded">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2">
                                                            <div
                                                                class="avatar-title rounded bg-transparent text-info fs-24">
                                                                <i class="ri-money-dollar-circle-fill"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted mb-1">Price:</p>
                                                            <h5 class="mb-0">
                                                                <?php
                                                                $selling_price = !empty($course_data->selling_price) ? floatval($course_data->selling_price) : 0;
                                                                $actual_price = !empty($course_data->actual_price) ? floatval($course_data->actual_price) : 0;
                                                                $currency = $course_data->currency ?? 'USD';
                                                                $currency_icons = [
                                                                    'USD' => 'ri-money-dollar-circle-line',
                                                                    'INR' => 'ri-money-rupee-circle-line',
                                                                    'EUR' => 'ri-money-euro-circle-line',
                                                                    'GBP' => 'ri-money-pound-circle-line',
                                                                    'JPY' => 'ri-money-yen-circle-line',
                                                                    'AUD' => 'ri-money-dollar-circle-line',
                                                                    'CAD' => 'ri-money-dollar-circle-line',
                                                                    'CNY' => 'ri-money-cny-circle-line',
                                                                    'RUB' => 'ri-money-ruble-circle-line',
                                                                    'ZAR' => 'ri-money-cny-circle-line',
                                                                    'SGD' => 'ri-money-dollar-circle-line',
                                                                    'BRL' => 'ri-money-dollar-circle-line',
                                                                ];
                                                                $icon = $currency_icons[$currency] ?? 'ri-money-dollar-circle-line';
                                                                ?>
                                                                <?php if ($selling_price > 0): ?>
                                                                    <i class="<?= $icon ?> me-1"></i> <?= $currency ?> <?= number_format($selling_price, 2) ?>
                                                                    <?php if ($actual_price > 0 && $actual_price != $selling_price): ?>
                                                                        <small
                                                                            class="text-muted text-decoration-line-through ms-1">
                                                                            <?= $currency ?> <?= number_format($actual_price, 2) ?>
                                                                        </small>
                                                                    <?php endif; ?>
                                                                <?php else: ?>
                                                                    <span class="text-success">Free</span>
                                                                <?php endif; ?>
                                                            </h5>
                                                        </div>
                                                        <!-- this is from claud from 12:06 am 10-6-25 and rb38__ email id -->
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->

                                            <div class="col-lg-3 col-sm-6">
                                                <div class="p-2 border border-dashed rounded">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2">
                                                            <div
                                                                class="avatar-title rounded bg-transparent text-info fs-24">
                                                                <i class="ri-user-line"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted mb-1">Enrollments:</p>
                                                            <h5 class="mb-0">
                                                                <h5 class="mb-0">
                                                                    <?= number_format(intval($enrollment_count ?? 0)) ?>
                                                                </h5>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->

                                            <div class="col-lg-3 col-sm-6">
                                                <div class="p-2 border border-dashed rounded">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2">
                                                            <div
                                                                class="avatar-title rounded bg-transparent text-info fs-24">
                                                                <i class="ri-play-circle-line"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted mb-1">Total Lessons:</p>
                                                            <h5 class="mb-0">
                                                                <?= !empty($course_data->total_lessons) ? $course_data->total_lessons : '0' ?>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->

                                            <div class="col-lg-3 col-sm-6">
                                                <div class="p-2 border border-dashed rounded">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2">
                                                            <div
                                                                class="avatar-title rounded bg-transparent text-info fs-24">
                                                                <i class="ri-calendar-line"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted mb-1">Last Updated:</p>
                                                            <h5 class="mb-0 fs-13">
                                                                <?= !empty($course_data->last_updated) ? date('M d, Y', strtotime($course_data->last_updated)) : 'N/A' ?>
                                                            </h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                        </div>

                                        <!-- Course Status and Details -->
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="mt-4">
                                                    <h5 class="fs-14">Course Status:</h5>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <?php
                                                        $status = !empty($course_data->status) ? $course_data->status : 'inactive';
                                                        $status_class = '';
                                                        $status_text = '';

                                                        switch (strtolower($status)) {
                                                            case 'active':
                                                                $status_class = 'bg-success';
                                                                $status_text = 'Active';
                                                                break;
                                                            case 'inactive':
                                                                $status_class = 'bg-warning';
                                                                $status_text = 'Inactive';
                                                                break;
                                                            case 'draft':
                                                                $status_class = 'bg-secondary';
                                                                $status_text = 'Draft';
                                                                break;
                                                            default:
                                                                $status_class = 'bg-secondary';
                                                                $status_text = ucfirst($status);
                                                        }
                                                        ?>
                                                        <span
                                                            class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->

                                            <div class="col-xl-6">
                                                <div class="mt-4">
                                                    <h5 class="fs-14">Keywords:</h5>
                                                    <div class="d-flex flex-wrap gap-1">
                                                        <?php if (!empty($course_data->keywords)): ?>
                                                            <?php
                                                            $keywords = explode(',', $course_data->keywords);
                                                            foreach ($keywords as $keyword):
                                                                $keyword = trim($keyword);
                                                                if (!empty($keyword)):
                                                                    ?>
                                                                    <span
                                                                        class="badge bg-light text-dark"><?= htmlspecialchars($keyword) ?></span>
                                                                    <?php
                                                                endif;
                                                            endforeach;
                                                            ?>
                                                        <?php else: ?>
                                                            <span class="text-muted">No keywords specified</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                        </div>
                                        <!-- end row -->

                                        <!-- Course Description -->
                                        <div class="mt-4 text-muted">
                                            <h5 class="fs-14">Description:</h5>
                                            <p><?= !empty($course_data->about_course) ? $course_data->about_course : 'No description available.' ?>
                                            </p>
                                        </div>

                                        <!--  <style>
                                            .learnings-content img{
                                                width: 100%;
                                                height: auto;
                                            }
                                        </style> -->

                                        <!-- Course Features -->
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="mt-3">
                                                    <h5 class="fs-14">What You'll Learn:</h5>
                                                    <div class="learnings-content">
                                                        <?php if (!empty($course_data->learnings)): ?>
                                                            <?= $course_data->learnings ?>
                                                        <?php else: ?>
                                                            <p class="text-muted">Learning outcomes not specified.</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="mt-3">
                                                    <h5 class="fs-14">Requirements:</h5>
                                                    <div class="requirements-content">
                                                        <?php if (!empty($course_data->requirements)): ?>
                                                            <?php
                                                            $requirements = explode("\n", $course_data->requirements);
                                                            echo '<ul class="list-unstyled">';
                                                            foreach ($requirements as $requirement):

                                                                if (!empty($requirement)):
                                                                    ?>
                                                                    <li class="py-1">
                                                                        <?= $requirement ?>
                                                                    </li>
                                                                    <?php
                                                                endif;
                                                            endforeach;
                                                            echo '</ul>';
                                                            ?>
                                                        <?php else: ?>
                                                            <p class="text-muted">No specific requirements.</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Course Content Tabs -->
                                        <div class="product-content mt-5">
                                            <h5 class="fs-14 mb-3">Course Details:</h5>
                                            <nav>
                                                <ul class="nav nav-tabs nav-tabs-custom nav-success" id="nav-tab"
                                                    role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="nav-content-tab"
                                                            data-bs-toggle="tab" href="#nav-content" role="tab"
                                                            aria-controls="nav-content" aria-selected="true">Content</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="nav-highlights-tab" data-bs-toggle="tab"
                                                            href="#nav-highlights" role="tab"
                                                            aria-controls="nav-highlights"
                                                            aria-selected="false">Highlights</a>
                                                    </li>
                                                    <?php if (!empty($course_data->course_trailer)): ?>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="nav-trailer-tab" data-bs-toggle="tab"
                                                                href="#nav-trailer" role="tab" aria-controls="nav-trailer"
                                                                aria-selected="false">Introduction Video</a>
                                                        </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </nav>
                                            <div class="tab-content border border-top-0 p-4" id="nav-tabContent">
                                                <div class="tab-pane fade show active" id="nav-content" role="tabpanel"
                                                    aria-labelledby="nav-content-tab">
                                                    <div class="course-content">
                                                        <?php if (!empty($chapter_tree)):
                                                            foreach ($chapter_tree as $item): ?>
                                                                <?php if (!empty($item['chapter'])): ?>
                                                                    <div class="chapter-item">
                                                                        <strong><?= $item['chapter']->chapter_order ?>.
                                                                            <?= $item['chapter']->name_chapter ?></strong>
                                                                    </div>
                                                                    <hr>
                                                                <?php endif; ?>
                                                                <?php foreach ($item['subchapters'] as $sub): ?>
                                                                    <div class="chapter-item" style="margin-left: 40px;">
                                                                        <strong><?= $item['chapter']->chapter_order . '.' . $sub->sub_chapter_order; ?>.
                                                                            <?= html_escape($sub->name_chapter); ?></strong>
                                                                    </div>
                                                                    <hr>
                                                                <?php endforeach; ?>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <p class="text-muted">No chapters have been added to this course
                                                                yet.</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="nav-highlights" role="tabpanel"
                                                    aria-labelledby="nav-highlights-tab">
                                                    <div class="course-highlights">
                                                        <?php if (!empty($course_data->key_highlights)): ?>
                                                            <?php
                                                            // Decode the JSON string to array
                                                            $highlights = json_decode($course_data->key_highlights, true);
                                                            ?>
                                                            <?php if (is_array($highlights) && !empty($highlights)): ?>
                                                                <ul>
                                                                    <?php foreach ($highlights as $highlight): ?>
                                                                        <li><?= htmlspecialchars($highlight) ?></li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            <?php else: ?>
                                                                <!-- Fallback if it's not JSON format -->
                                                                <?= $course_data->key_highlights ?>
                                                            <?php endif; ?>
                                                        <?php else: ?>
                                                            <p class="text-muted">Course highlights not available.</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <?php if (!empty($course_data->course_trailer)): ?>
                                                    <div class="tab-pane fade" id="nav-trailer" role="tabpanel"
                                                        aria-labelledby="nav-trailer-tab">
                                                        <div class="course-trailer">
                                                            <div class="ratio ratio-16x9">
                                                                <?php if (filter_var($course_data->course_trailer, FILTER_VALIDATE_URL)): ?>
                                                                    <iframe
                                                                        src="<?= htmlspecialchars($course_data->course_trailer) ?>"
                                                                        allowfullscreen></iframe>
                                                                <?php else: ?>
                                                                    <video controls class="w-100">
                                                                        <source
                                                                            src="<?= base_url('uploads/trailers/' . $course_data->course_trailer) ?>"
                                                                            type="video/mp4">
                                                                        Your browser does not support the video tag.
                                                                    </video>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <!-- product-content -->

                                        <!-- Reviews Section -->
                                        <?php if (!empty($course_reviews) && is_array($course_reviews)): ?>
                                            <div class="mt-5">
                                                <div>
                                                    <h5 class="fs-14 mb-3">Ratings & Reviews</h5>
                                                </div>
                                                <div class="row gy-4 gx-0">
                                                    <div class="col-lg-4">
                                                        <div>
                                                            <div class="pb-3">
                                                                <div class="bg-light px-3 py-2 rounded-2 mb-2">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="flex-grow-1">
                                                                            <div class="fs-16 align-middle text-warning">
                                                                                <?php for ($i = 0; $i < floor($rating); $i++): ?>
                                                                                    <i class="ri-star-fill"></i>
                                                                                <?php endfor; ?>
                                                                                <?php if ($rating - floor($rating) >= 0.5): ?>
                                                                                    <i class="ri-star-half-fill"></i>
                                                                                <?php endif; ?>
                                                                                <?php for ($i = 0; $i < (5 - ceil($rating)); $i++): ?>
                                                                                    <i class="ri-star-line"></i>
                                                                                <?php endfor; ?>
                                                                            </div>
                                                                        </div>
                                                                        <div class="flex-shrink-0">
                                                                            <h6 class="mb-0">
                                                                                <?= number_format($rating, 1) ?> out of 5
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="text-center">
                                                                    <div class="text-muted">
                                                                        Total <span
                                                                            class="fw-medium"><?= count($course_reviews) ?></span>
                                                                        reviews
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end col -->

                                                    <div class="col-lg-8">
                                                        <div class="ps-lg-4">
                                                            <div class="d-flex flex-wrap align-items-start gap-3">
                                                                <h5 class="fs-14">Recent Reviews:</h5>
                                                            </div>

                                                            <div class="me-lg-n3 pe-lg-4" data-simplebar
                                                                style="max-height: 300px;">
                                                                <ul class="list-unstyled mb-0">
                                                                    <?php foreach (array_slice($course_reviews, 0, 5) as $review): ?>
                                                                        <li class="py-2">
                                                                            <div class="border border-dashed rounded p-3">
                                                                                <div class="d-flex align-items-start mb-3">
                                                                                    <div class="hstack gap-3">
                                                                                        <div
                                                                                            class="badge rounded-pill bg-success mb-0">
                                                                                            <i class="mdi mdi-star"></i>
                                                                                            <?= !empty($review['rating']) ? number_format($review['rating'], 1) : '5.0' ?>
                                                                                        </div>
                                                                                        <div class="vr"></div>
                                                                                        <div class="flex-grow-1">
                                                                                            <p class="text-muted mb-0">
                                                                                                <?= htmlspecialchars($review['comment']) ?>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="d-flex align-items-end">
                                                                                    <div class="flex-grow-1">
                                                                                        <h5 class="fs-14 mb-0">
                                                                                            <?= htmlspecialchars($review['reviewer_name']) ?>
                                                                                        </h5>
                                                                                    </div>
                                                                                    <div class="flex-shrink-0">
                                                                                        <p class="text-muted fs-13 mb-0">
                                                                                            <?= date('d M, Y', strtotime($review['created_at'])) ?>
                                                                                        </p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end col -->
                                                </div>
                                                <!-- end Ratings & Reviews -->
                                            </div>
                                        <?php endif; ?>
                                        <!-- end reviews section -->
                                    </div>
                                </div>
                                <!-- end col -->
                            </div>
                            <!-- end row -->
                        </div>
                        <!-- end card body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>


            <style>
                .course-content img,
                .course-highlights img {
                    max-width: 100%;
                    height: auto;
                    border-radius: 8px;
                    margin: 10px 0;
                }

                .learnings-content ul li,
                .requirements-content ul li {
                    margin-bottom: 8px;
                    line-height: 1.5;
                }

                .badge {
                    font-size: 0.75rem;
                }

                .course-trailer iframe,
                .course-trailer video {
                    border-radius: 8px;
                }

                .product-img-slider img {
                    border-radius: 8px;
                    object-fit: cover;
                    height: 300px;
                }

                @media (max-width: 768px) {
                    .product-img-slider img {
                        height: 200px;
                    }
                }
            </style>
            <!-- end row -->

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->


    <?php
    include "footer.php";
    ?>