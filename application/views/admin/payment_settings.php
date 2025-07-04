<?php include "header.php"; ?>

<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success" role="alert">
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Payment Settings</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item active">Payment Settings</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <?= isset($edit_payment_gateway) ? 'Edit Payment Gateway' : 'Add New Payment Gateway' ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url() ?>PaymentController/<?= isset($edit_payment_gateway) ? 'update' : 'create' ?>" method="POST">
                                <?php if (isset($edit_payment_gateway)): ?>
                                    <input type="hidden" name="gateway_id" value="<?= $edit_payment_gateway->id ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label for="gatewayName" class="form-label">Gateway Name</label>
                                    <input type="text" class="form-control" id="gatewayName" name="gateway_name"
                                        placeholder="Enter Payment Gateway name (e.g., Stripe, PayPal)" 
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->gateway_name) : '' ?>" 
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="apiKey" class="form-label">API Key</label>
                                    <input type="text" class="form-control" id="apiKey" name="api_key"
                                        placeholder="Enter API Key" 
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->api_key) : '' ?>" 
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="secretKey" class="form-label">Secret Key</label>
                                    <input type="text" class="form-control" id="secretKey" name="secret_key"
                                        placeholder="Enter Secret Key" 
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->secret_key) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="currency" class="form-label">Currency</label>
                                    <input type="text" class="form-control" id="currency" name="currency"
                                        placeholder="Enter Currency Code (e.g., USD, INR)" 
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->currency) : '' ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="statusActive" value="1" 
                                                <?= (isset($edit_payment_gateway) && $edit_payment_gateway->status == 1) || !isset($edit_payment_gateway) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="statusActive">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" id="statusInactive" value="0" 
                                                <?= (isset($edit_payment_gateway) && $edit_payment_gateway->status == 0) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="statusInactive">Inactive</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="meta_title" class="form-label">Meta Title (for internal reference)</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                        placeholder="Enter Meta Title"
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->meta_title) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug (for internal reference)</label>
                                    <input type="text" class="form-control" id="slug" name="slug"
                                        placeholder="Enter Slug (e.g., stripe-gateway)"
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->slug) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="meta_keywords" class="form-label">Meta Keywords (for internal reference)</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                                        placeholder="Enter Meta Keywords (comma separated)"
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->meta_keywords) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="order" class="form-label">Order of Representation (on frontend)</label>
                                    <input type="number" class="form-control" id="order" name="order"
                                        placeholder="Enter Order (number)"
                                        value="<?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->order) : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="meta_description" class="form-label">Description</label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" rows="2"
                                        placeholder="Enter Description for this payment gateway"><?= isset($edit_payment_gateway) ? html_escape($edit_payment_gateway->meta_description) : '' ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="hstack gap-2 justify-content-end">
                                        <?php if (isset($edit_payment_gateway)): ?>
                                            <a href="<?= base_url('PaymentController/index') ?>" class="btn btn-light">Cancel</a>
                                            <button type="submit" class="btn btn-primary">Update Gateway</button>
                                        <?php else: ?>
                                            <button type="reset" class="btn btn-light">Clear</button>
                                            <button type="submit" class="btn btn-primary">Add Gateway</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Configured Payment Gateways</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($payment_gateways)): // Assuming a variable $payment_gateways holds all configured gateways ?>
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Gateway Name</th>
                                                <th scope="col">API Key</th>
                                                <th scope="col">Currency</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Order</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payment_gateways as $gateway): // Loop through payment gateways ?>
                                                <tr>
                                                    <td>
                                                        <span class="text-body fw-medium"><?= html_escape($gateway->id) ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm">
                                                                <div class="avatar-title bg-primary-subtle text-primary rounded fs-20">
                                                                    <i class="ri-bank-card-line"></i> </div>
                                                            </div>
                                                            <div class="ms-3">
                                                                <h6 class="fs-15 mb-0">
                                                                    <?= html_escape($gateway->gateway_name) ?>
                                                                </h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted">
                                                            <?= html_escape(substr($gateway->api_key, 0, 8)) ?>... </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-subtle text-info">
                                                            <?= html_escape($gateway->currency ?? 'N/A') ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($gateway->status == 1): ?>
                                                            <span class="badge bg-success-subtle text-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= html_escape($gateway->order ?? '') ?></td>
                                                    <td>
                                                        <div class="hstack gap-2">
                                                            <a href="<?= base_url('PaymentController/edit/' . $gateway->id) ?>" 
                                                                class="btn btn-soft-info btn-sm">
                                                                <i class="ri-pencil-fill align-bottom"></i> Edit
                                                            </a>
                                                            <a href="<?= base_url('PaymentController/delete/' . $gateway->id) ?>" 
                                                                class="btn btn-soft-danger btn-sm"
                                                                onclick="return confirm('Are you sure you want to delete this payment gateway? All related configurations will be removed.')">
                                                                <i class="ri-delete-bin-5-line align-bottom"></i> Delete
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
                                        <div class="avatar-title bg-light text-muted rounded-circle fs-40">
                                            <i class="ri-bank-card-line"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-3">No Payment Gateways Configured</h5>
                                    <p class="text-muted mb-4">Start by adding your first payment gateway above.</p>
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