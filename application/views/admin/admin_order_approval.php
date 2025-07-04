<?php include "header.php"; // Assuming header.php sets up the HTML head, body, and basic layout ?>

<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Order Approval Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item active">Approval</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manage Course Order Approvals</h5>
                            <p class="text-muted mb-0">Review and manage pending, approved, and rejected course orders.
                            </p>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-tabs-custom rounded card-header-tabs border-bottom-0"
                                id="orderApprovalTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#pendingOrdersTab" role="tab"
                                        aria-selected="true">
                                        <i class="ri-hourglass-line me-1 align-bottom"></i> Pending Orders <span
                                            class="badge bg-warning ms-1"><?= count($pending_orders) ?></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#approvedOrdersTab" role="tab"
                                        aria-selected="false">
                                        <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Approved Orders <span
                                            class="badge bg-success ms-1"><?= count($approved_orders) ?></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#rejectedOrdersTab" role="tab"
                                        aria-selected="false">
                                        <i class="ri-close-circle-line me-1 align-bottom"></i> Rejected Orders <span
                                            class="badge bg-danger ms-1"><?= count($rejected_orders) ?></span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content pt-3">
                                <div class="tab-pane active" id="pendingOrdersTab" role="tabpanel">
                                    <?php if (!empty($pending_orders)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col">Order ID</th>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Email & Phone</th>
                                                        <th scope="col">Course Name</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Payment Method</th>
                                                        <th scope="col">Order Date</th>
                                                        <th scope="col">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($pending_orders as $order): ?>
                                                        <tr>
                                                            <td><span
                                                                    class="fw-medium">#<?= html_escape($order->order_id) ?></span>
                                                            </td>
                                                            <td><?= html_escape($order->f_name . ' ' . $order->l_name) ?></td>
                                                            <td>
                                                                <?= html_escape($order->email) ?><br />
                                                                <?= html_escape($order->phone) ?>
                                                            </td>
                                                            <td><?= html_escape($order->course_name) ?></td>
                                                            <td><?= html_escape($order->currency . ' ' . number_format($order->total_amount, 2)) ?>
                                                            </td>
                                                            <td><?= html_escape($order->payment_method) ?></td>
                                                            <td><?= date('d M Y, H:i A', strtotime($order->created_at)) ?></td>
                                                            <td>
                                                                <div class="hstack gap-2">
                                                                    <a href="<?= base_url('approve_order/' . $order->id) ?>"
                                                                        class="btn btn-success btn-sm"
                                                                        onclick="return confirm('Are you sure you want to APPROVE this order and grant course access?');">
                                                                        <i class="ri-check-line align-bottom"></i> Approve
                                                                    </a>
                                                                    <a href="<?= base_url('reject_order/' . $order->id) ?>"
                                                                        class="btn btn-danger btn-sm"
                                                                        onclick="return confirm('Are you sure you want to REJECT this order? This action cannot be undone.');">
                                                                        <i class="ri-close-line align-bottom"></i> Reject
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <div class="avatar-lg mx-auto mb-4">
                                                <div class="avatar-title bg-light text-warning rounded-circle fs-40">
                                                    <i class="ri-hourglass-line"></i>
                                                </div>
                                            </div>
                                            <h5 class="mb-3">No Pending Orders</h5>
                                            <p class="text-muted mb-4">All received orders have been processed or are
                                                awaiting payment confirmation.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="tab-pane fade" id="approvedOrdersTab" role="tabpanel">
                                    <?php if (!empty($approved_orders)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col">Order ID</th>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Course Name</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Payment Method</th>
                                                        <th scope="col">Order Date</th>
                                                        <th scope="col">Approval Date</th>
                                                        <th scope="col">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($approved_orders as $order): ?>
                                                        <tr>
                                                            <td><span
                                                                    class="fw-medium">#<?= html_escape($order->order_id) ?></span>
                                                            </td>
                                                            <td><?= html_escape($order->f_name . ' ' . $order->l_name) ?></td>
                                                            <td><?= html_escape($order->course_name) ?></td>
                                                            <td><?= html_escape($order->currency . ' ' . number_format($order->total_amount, 2)) ?>
                                                            </td>
                                                            <td><?= html_escape($order->payment_method) ?></td>
                                                            <td><?= date('d M Y, H:i A', strtotime($order->created_at)) ?></td>
                                                            <td><?= date('d M Y, H:i A', strtotime($order->last_status_change)) ?>
                                                            </td>
                                                            <td><span
                                                                    class="badge bg-success-subtle text-success">Approved</span>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <div class="avatar-lg mx-auto mb-4">
                                                <div class="avatar-title bg-light text-success rounded-circle fs-40">
                                                    <i class="ri-checkbox-circle-line"></i>
                                                </div>
                                            </div>
                                            <h5 class="mb-3">No Approved Orders Yet</h5>
                                            <p class="text-muted mb-4">Once orders are approved, they will appear here.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="tab-pane fade" id="rejectedOrdersTab" role="tabpanel">
                                    <?php if (!empty($rejected_orders)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col">Order ID</th>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Course Name</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Payment Method</th>
                                                        <th scope="col">Order Date</th>
                                                        <th scope="col">Rejected Date</th>
                                                        <th scope="col">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($rejected_orders as $order): ?>
                                                        <tr>
                                                            <td><span
                                                                    class="fw-medium">#<?= html_escape($order->order_id) ?></span>
                                                            </td>
                                                            <td><?= html_escape($order->f_name . ' ' . $order->l_name) ?></td>
                                                            <td><?= html_escape($order->course_name) ?></td>
                                                            <td><?= html_escape($order->currency . ' ' . number_format($order->total_amount, 2)) ?>
                                                            </td>
                                                            <td><?= html_escape($order->payment_method) ?></td>
                                                            <td><?= date('d M Y, H:i A', strtotime($order->created_at)) ?></td>
                                                            <td><?= date('d M Y, H:i A', strtotime($order->last_status_change)) ?>
                                                            </td>
                                                            <td><span class="badge bg-danger-subtle text-danger">Rejected</span>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <div class="avatar-lg mx-auto mb-4">
                                                <div class="avatar-title bg-light text-danger rounded-circle fs-40">
                                                    <i class="ri-close-circle-line"></i>
                                                </div>
                                            </div>
                                            <h5 class="mb-3">No Rejected Orders Yet</h5>
                                            <p class="text-muted mb-4">Rejected orders will appear here.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include "footer.php"; 