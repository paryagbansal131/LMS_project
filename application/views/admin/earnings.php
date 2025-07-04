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
                        <h4 class="mb-sm-0">Earnings</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item active">Transactions</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-xxl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex mb-3">
                                <div class="flex-grow-1">
                                    <lord-icon src="https://cdn.lordicon.com/fhtaantg.json" trigger="loop"
                                        colors="primary:#405189,secondary:#0ab39c"
                                        style="width:55px;height:55px"></lord-icon>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="javascript:void(0);"
                                        class="badge bg-warning-subtle text-warning badge-border"><?= $currency = 'INR ' ?>
                                    </a>
                                    <!-- <a href="javascript:void(0);"
                                        class="badge bg-info-subtle text-info badge-border">ETH</a>
                                    <a href="javascript:void(0);"
                                        class="badge bg-primary-subtle text-primary badge-border">USD</a>
                                    <a href="javascript:void(0);"
                                        class="badge bg-danger-subtle text-danger badge-border">EUR</a> -->
                                </div>
                            </div>
                            <h3 class="mb-2"><?= $currency = 'INR ' ?> <span class="counter-value"
                                    data-target="<?= $total_earnings ?>">0</span><small
                                    class="text-muted fs-14"></small>
                            </h3>
                            <h6 class="text-muted mb-0">Available Balance (<?= $currency = 'INR' ?>)</h6>
                        </div>
                    </div>
                    <!--end card-->
                </div>
                <!--end col-->
                <div class="col-xxl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex mb-3">
                                <div class="flex-grow-1">
                                    <lord-icon src="https://cdn.lordicon.com/qhviklyi.json" trigger="loop"
                                        colors="primary:#405189,secondary:#0ab39c"
                                        style="width:55px;height:55px"></lord-icon>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="javascript:void(0);"
                                        class="badge bg-primary-subtle text-primary badge-border"><?= $currency = 'INR' ?>
                                    </a>
                                    <!-- <a href="javascript:void(0);"
                                        class="badge bg-info-subtle text-info badge-border">ETH</a>
                                    <a href="javascript:void(0);"
                                        class="badge bg-primary-subtle text-primary badge-border">USD</a>
                                    <a href="javascript:void(0);"
                                        class="badge bg-danger-subtle text-danger badge-border">EUR</a> -->
                                </div>
                            </div>
                            <h3 class="mb-2"><?= $currency = 'INR ' ?> <span class="counter-value"
                                    data-target="<?= $total_profit ?>">0</span><small class="text-muted fs-14"></small>
                            </h3>
                            <h6 class="text-muted mb-0">Total Profit</h6>
                        </div>
                    </div>
                    <!--end card-->
                </div>
                <!--end col-->
                <div class="col-xxl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex mb-3">
                                <div class="flex-grow-1">
                                    <lord-icon src="https://cdn.lordicon.com/yeallgsa.json" trigger="loop"
                                        colors="primary:#405189,secondary:#0ab39c" style="width:55px;height:55px">
                                    </lord-icon>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="javascript:void(0);"
                                        class="badge bg-info-subtle text-info badge-border"><?= $currency = 'INR' ?>
                                    </a>
                                    <!-- <a href="javascript:void(0);"
                                        class="badge bg-info-subtle text-info badge-border">ETH</a>
                                    <a href="javascript:void(0);"
                                        class="badge bg-primary-subtle text-primary badge-border">USD</a>
                                    <a href="javascript:void(0);"
                                        class="badge bg-danger-subtle text-danger badge-border">EUR</a> -->
                                </div>
                            </div>
                            <h3 class="mb-2"><?= $currency = 'INR ' ?> <span class="counter-value"
                                    data-target="<?= $total_orders ?>">0</span><small class="text-muted fs-14"></small>
                            </h3>
                            <h6 class="text-muted mb-0">Total Orders</h6>
                        </div>
                    </div>
                    <!--end card-->
                </div>
                <!--end col-->
            </div>
            <!--end row-->

            <div class="row align-items-center mb-4 g-3">
                <div class="col-sm-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted flex-shrink-0">Sort by: </span>
                        <select class="form-control mb-0" data-choices data-choices-search-false
                            name="choices-single-default" id="choices-single-default">
                            <option value="All" selected>All</option>
                            <option value="USD">USD</option>
                            <option value="ETH">ETH</option>
                            <option value="BTC">BTC</option>
                            <option value="EUR">EUR</option>
                            <option value="JPY">JPY</option>
                        </select>
                    </div>
                </div>
                <!--end col-->
                <div class="col-sm-auto ms-auto">
                    <div class="d-flex gap-2">
                        <!-- <a href="javascript:void(0);" class="btn btn-info">Deposit</a>
                        <a href="javascript:void(0);" class="btn btn-primary">Withdraw</a> -->
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->

            <div class="card" id="contactList">
                <div class="card-header">
                    <div class="row align-items-center g-3">
                        <div class="col-md-3">
                            <h5 class="card-title mb-0">All Transactions</h5>
                        </div>
                        <!--end col-->
                        <div class="col-md-auto ms-auto">
                            <div class="d-flex gap-2">
                                <div class="search-box">
                                    <input type="text" class="form-control search"
                                        placeholder="Search for transactions...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                                <button class="btn btn-primary"><i class="ri-equalizer-line align-bottom me-1"></i>
                                    Filters</button>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive table-card">
                        <table class="table align-middle table-nowrap" id="customerTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th data-sort="name" scope="col" style="width: 60px;"></th>
                                    <th data-sort="date" scope="col">Timestamp</th>
                                    <th data-sort="currency_name" scope="col">Currency</th>
                                    <th data-sort="form_name" scope="col">Form</th>
                                    <th data-sort="to_name" scope="col">To</th>
                                    <th data-sort="details" scope="col">Details</th>
                                    <th data-sort="transaction_id" scope="col">Transaction ID</th>
                                    <th data-sort="type" scope="col">Type</th>
                                    <th data-sort="amount" scope="col">Amount</th>
                                    <th data-sort="status" scope="col">Status</th>
                                </tr>
                                <!--end tr-->
                            </thead>
                            <tbody class="list form-check-all">
                                <?php if (!empty($orders)): ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td class="id" style="display:none;"><a href="javascript:void(0);"
                                                    class="fw-medium link-primary"><?= html_escape($order->id) ?></a></td>
                                            <td>
                                                <div class="avatar-xs">
                                                    <div class="avatar-title rounded-circle fs-16
                        <?php

                        if ($order->status == '1' && $order->admin_approval == '1') {
                            echo 'bg-success-subtle text-success';
                        } elseif ($order->status == '2' || $order->admin_approval == '2') {
                            echo 'bg-danger-subtle text-danger';
                        } else {
                            echo 'bg-warning-subtle text-warning';
                        }
                        ?>">
                                                        <?php

                                                        if ($order->status == '1' && $order->admin_approval == '1'): ?>
                                                            <i class="ri-checkbox-circle-line"></i>
                                                        <?php elseif ($order->status == '2' || $order->admin_approval == '2'): ?>
                                                            <i class="ri-close-circle-line"></i>
                                                        <?php else: ?>
                                                            <i class="ri-time-line"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="date"><?= date('d M Y, H:i A', strtotime($order->last_status_change)) ?>
                                            </td>
                                            <td class="currency_name">
                                                <div class="d-flex align-items-center">
                                                    <?= html_escape($order->currency) ?>
                                                </div>
                                            </td>
                                            <td class="form_name"><?= html_escape($order->f_name . " " . $order->l_name) ?></td>
                                            <td class="to_name"><span
                                                    class="fw-medium">#<?= html_escape($order->order_id) ?></span></td>
                                            <td class="details"><?= html_escape($order->course_name) ?></td>
                                            <td class="transaction_id"><?= html_escape($order->razorpay_order_id ?? 'N/A') ?>
                                            </td>
                                            <td class="type"><?= html_escape($order->payment_method) ?></td>
                                            <td>
                                                <?php if ($order->status == '1' && $order->admin_approval == '1'): ?>
                                                    <h6 class="text-success mb-1 amount">
                                                        <?= html_escape($order->currency . ' ' . number_format($order->total_amount, 2)) ?>
                                                    </h6>
                                                <?php else: ?>
                                                    <h6 class="text-danger mb-1 amount">
                                                        <?= html_escape($order->currency . ' ' . number_format($order->total_amount, 2)) ?>
                                                    </h6>
                                                <?php endif; ?>
                                            </td>
                                            <td class="status">
                                                <?php if ($order->status == '0' && $order->admin_approval == '0'): ?>
                                                    <span class="badge bg-warning-subtle text-warning fs-11">
                                                        <i class="ri-time-line align-bottom"></i> Pending Payment
                                                    </span>
                                                <?php elseif ($order->status == '1' && $order->admin_approval == '0'): ?>
                                                    <span class="badge bg-info-subtle text-info fs-11">
                                                        <i class="ri-hourglass-line align-bottom"></i> Payment Received (Pending
                                                        Approval)
                                                    </span>
                                                <?php elseif ($order->status == '1' && $order->admin_approval == '1'): ?>
                                                    <span class="badge bg-success-subtle text-success fs-11">
                                                        <i class="ri-checkbox-circle-line align-bottom"></i> Approved
                                                    </span>
                                                <?php elseif ($order->admin_approval == '2'): ?>
                                                    <span class="badge bg-danger-subtle text-danger fs-11">
                                                        <i class="ri-close-circle-line align-bottom"></i> Rejected
                                                    </span>
                                                <?php elseif ($order->status == '2'): ?>
                                                    <span class="badge bg-dark-subtle text-dark fs-11">
                                                        <i class="ri-error-warning-line align-bottom"></i> Payment Failed
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary-subtle text-secondary fs-11">
                                                        <i class="ri-question-line align-bottom"></i> Unknown Status
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="no-results-row">
                                        <td colspan="10">
                                            <div class="noresult">
                                                <div class="text-center">
                                                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                        colors="primary:#405189,secondary:#0ab39c"
                                                        style="width:75px;height:75px"></lord-icon>
                                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                                    <p class="text-muted mb-0">We've searched more than 150+ transactions.
                                                        We did not find
                                                        any transactions for your search.</p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <!--end table-->
                        <!-- <div class="noresult" style="display: none">
                            <div class="text-center">
                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                    colors="primary:#405189,secondary:#0ab39c"
                                    style="width:75px;height:75px"></lord-icon>
                                <h5 class="mt-2">Sorry! No Result Found</h5>
                                <p class="text-muted mb-0">We've searched more than 150+ transactions We did not find
                                    any transactions for you search.</p>
                            </div>
                        </div> -->
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <div class="pagination-wrap hstack gap-2">
                            <a class="page-item pagination-prev disabled" href="#">
                                Previous
                            </a>
                            <ul class="pagination listjs-pagination mb-0"></ul>
                            <a class="page-item pagination-next" href="#">
                                Next
                            </a>
                        </div>
                    </div>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->
        </div>
    </div>
    <!-- container-fluid -->
</div><!-- End Page-content -->
<?php
include "footer.php";
?>