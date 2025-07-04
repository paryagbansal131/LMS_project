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
                            <h5 class="card-title mb-0">Bank Account Details</h5>
                            <p class="text-muted mb-0">Manage the bank account where payouts will be processed.</p>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('AdminController/updateAccountDetails') ?>" method="POST">
                                <input type="hidden" name="account_id" value="<?= isset($account_details) ? html_escape($account_details->id) : '' ?>">
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div>
                                            <label for="holderName" class="form-label">Account Holder Name</label>
                                            <input type="text" class="form-control" id="holderName" name="h_name"
                                                placeholder="Enter account holder name" 
                                                value="<?= isset($account_details) ? html_escape($account_details->holder_name) : '' ?>" required>
                                        </div>
                                    </div><div class="col-md-6">
                                        <div>
                                            <label for="accountNb" class="form-label">Account Number</label>
                                            <input type="text" class="form-control" id="accountNb" name="accont_nb"
                                                placeholder="Enter account number" 
                                                value="<?= isset($account_details) ? html_escape($account_details->account_nb) : '' ?>" required>
                                        </div>
                                    </div><div class="col-md-4">
                                        <div>
                                            <label for="ifscCode" class="form-label">IFSC Code</label>
                                            <input type="text" class="form-control" id="ifscCode" name="ifsc"
                                                placeholder="Enter IFSC code" 
                                                value="<?= isset($account_details) ? html_escape($account_details->ifsc_code) : '' ?>" required>
                                        </div>
                                    </div><div class="col-md-4">
                                        <div>
                                            <label for="bankName" class="form-label">Bank Name</label>
                                            <input type="text" class="form-control" id="bankName" name="b_name"
                                                placeholder="Enter bank name" 
                                                value="<?= isset($account_details) ? html_escape($account_details->bank_name) : '' ?>" required>
                                        </div>
                                    </div><div class="col-md-4">
                                        <div>
                                            <label for="branch" class="form-label">Branch</label>
                                            <input type="text" class="form-control" id="branch" name="brnh"
                                                placeholder="Enter branch name" 
                                                value="<?= isset($account_details) ? html_escape($account_details->branch) : '' ?>">
                                        </div>
                                    </div><div class="col-md-6">
                                        <div>
                                            <label for="city" class="form-label">City</label>
                                            <input type="text" class="form-control" id="city" name="city"
                                                placeholder="Enter city" 
                                                value="<?= isset($account_details) ? html_escape($account_details->city) : '' ?>">
                                        </div>
                                    </div><div class="col-md-6">
                                        <div>
                                            <label for="address" class="form-label">Address</label>
                                            <input type="text" class="form-control" id="address" name="address"
                                                placeholder="Enter address" 
                                                value="<?= isset($account_details) ? html_escape($account_details->address) : '' ?>">
                                        </div>
                                    </div><div class="col-lg-12">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="account_Status" id="accountStatusActive" value="1" 
                                                <?php echo (isset($account_details) && $account_details->status == 1) || (!isset($account_details) && empty($account_details)) ? 'checked' : '' ; ?>>
                                            <label class="form-check-label" for="accountStatusActive">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="account_Status" id="accountStatusInactive" value="0" 
                                                <?= (isset($account_details) && $account_details->status == 0) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="accountStatusInactive">Inactive</label>
                                        </div>
                                    </div><div class="col-lg-12">
                                        <div class="hstack gap-2 justify-content-end">
                                            <button type="submit" class="btn btn-primary">
                                                <?= isset($account_details) ? 'Update Account Details' : 'Save Account Details' ?>
                                            </button>
                                        </div>
                                    </div></div></form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Payment Gateways</h5>
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-primary add-gateway-btn" data-bs-toggle="modal" data-bs-target="#paymentGatewayModal">
                                    <i class="ri-add-line align-bottom me-1"></i> Add New Gateway
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($payment_gateways)): ?>
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Gateway Name</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Method</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Created At</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payment_gateways as $gateway): ?>
                                                <tr>
                                                    <td><span class="text-body fw-medium"><?= html_escape($gateway->id) ?></span></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm me-2">
                                                                <div class="avatar-title bg-primary-subtle text-primary rounded fs-20">
                                                                    <i class="ri-bank-card-line"></i>
                                                                </div>
                                                            </div>
                                                            <h6 class="fs-15 mb-0"><?= html_escape($gateway->gateway_name) ?></h6>
                                                        </div>
                                                    </td>
                                                    <td><span class="badge bg-info-subtle text-info"><?= html_escape($gateway->gateway_type) ?></span></td>
                                                    <td><?= html_escape($gateway->method ?? 'N/A') ?></td>
                                                    <td>
                                                        <?php if ($gateway->status == 1): ?>
                                                            <span class="badge bg-success-subtle text-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= html_escape($gateway->gateway_created_at) ?></td>
                                                    <td>
                                                        <div class="hstack gap-2">
                                                            <?php if ($gateway->method != 'direct_transfer'): ?>
                                                            <button type="button" class="btn btn-soft-info btn-sm edit-gateway-btn"
                                                                data-bs-toggle="modal" data-bs-target="#paymentGatewayModal"
                                                                data-id="<?= html_escape($gateway->id) ?>"
                                                                data-gateway_type="<?= html_escape($gateway->gateway_type) ?>"
                                                                data-gateway_name="<?= html_escape($gateway->gateway_name) ?>"
                                                                data-method="<?= html_escape($gateway->method) ?>"
                                                                data-status="<?= html_escape($gateway->status) ?>">
                                                                <i class="ri-pencil-fill align-bottom"></i> Edit
                                                            </button>
                                                            <a href="<?= base_url('AdminController/deleteGateway/' . $gateway->id) ?>" 
                                                            class="btn btn-soft-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to delete this payment gateway?')">
                                                            <i class="ri-delete-bin-5-line align-bottom"></i> Delete
                                                        </a>
                                                        <?php else: ?>
                                                            <button type="button" class="btn btn-soft-info btn-sm" disabled>
                                                                <i class="ri-pencil-fill align-bottom"></i> Edit
                                                            </button>
                                                            <a href="javascript:void(0);"
                                                                class="btn btn-soft-danger btn-sm"
                                                                onclick="return confirm('Direct transfer gateways cannot be deleted. You can Control it through the account details.')">
                                                                <i class="ri-delete-bin-5-line align-bottom"></i> Delete
                                                            </a>
                                                        <?php endif; ?>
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
                                    <p class="text-muted mb-4">Click "Add New Gateway" to configure a payment gateway.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">API Keys</h5>
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-primary add-api-key-btn" data-bs-toggle="modal" data-bs-target="#apiKeyModal">
                                    <i class="ri-add-line align-bottom me-1"></i> Add New API Key
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($api_keys)): ?>
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th scope="col">Gateway</th>
                                                <th scope="col">API Key</th>
                                                <th scope="col">Secret Key</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Created At</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($api_keys as $key): ?>
                                                <tr>
                                                    <td><span class="text-body fw-medium"><?= html_escape($key->id) ?></span></td>
                                                    <td><?= html_escape($key->gateway) ?></td>
                                                    <td><?= html_escape(substr($key->api_key, 0, 10)) ?>...</td>
                                                    <td><?= html_escape(substr($key->api_secret, 0, 10)) ?>...</td>
                                                    <td>
                                                        <?php if ($key->status == 1): ?>
                                                            <span class="badge bg-success-subtle text-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= html_escape($key->key_created_at) ?></td>
                                                    <td>
                                                        <div class="hstack gap-2">
                                                            <button type="button" class="btn btn-soft-info btn-sm edit-api-key-btn"
                                                                data-bs-toggle="modal" data-bs-target="#apiKeyModal"
                                                                data-id="<?= html_escape($key->id) ?>"
                                                                data-gateway="<?= html_escape($key->gateway) ?>"
                                                                data-api_key="<?= html_escape($key->api_key) ?>"
                                                                data-api_secretkey="<?= html_escape($key->api_secret) ?>"
                                                                data-status="<?= html_escape($key->status) ?>">
                                                                <i class="ri-pencil-fill align-bottom"></i> Edit
                                                            </button>
                                                            <a href="<?= base_url('AdminController/deleteApiKey/' . $key->id) ?>" 
                                                                class="btn btn-soft-danger btn-sm"
                                                                onclick="return confirm('Are you sure you want to delete this API Key?')">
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
                                            <i class="ri-key-2-line"></i>
                                        </div>
                                    </div>
                                    <h5 class="mb-3">No API Keys Configured</h5>
                                    <p class="text-muted mb-4">Click "Add New API Key" to add API credentials for your gateways.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="paymentGatewayModal" tabindex="-1" aria-labelledby="paymentGatewayModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentGatewayModalLabel">Add/Edit Payment Gateway</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="paymentGatewayForm" action="<?= base_url('AdminController/saveGateway') ?>" method="POST">
                    <input type="hidden" name="gateway_id" id="gateway_id">
                    <div class="row g-3">
                        <div class="col-xxl-6">
                            <div>
                                <label for="gateway_name" class="form-label">Gateway Name</label>
                                <input type="text" class="form-control" id="gateway_name" name="gatename" placeholder="e.g., Stripe, PayPal" required>
                            </div>
                        </div><div class="col-xxl-6">
                            <div>
                                <label for="gateway_type" class="form-label">Gateway Type</label>
                                <input type="text" class="form-control" id="gateway_type" name="gatetype" placeholder="e.g.,National, International" required>
                            </div>
                        </div><div class="col-lg-12">
                            <div>
                                <label for="method" class="form-label">Method</label>
                                <input type="text" class="form-control" id="method" name="mthd" placeholder="e.g., Online, Manual">
                            </div>
                        </div><div class="col-lg-12">
                            <label class="form-label">Status</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gatestatus" id="gatewayStatusActive" value="1">
                                    <label class="form-check-label" for="gatewayStatusActive">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gatestatus" id="gatewayStatusInactive" value="0">
                                    <label class="form-check-label" for="gatewayStatusInactive">Inactive</label>
                                </div>
                            </div>
                        </div><div class="col-lg-12">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </div></div></form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="apiKeyModal" tabindex="-1" aria-labelledby="apiKeyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="apiKeyModalLabel">Add/Edit API Key</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="apiKeyForm" action="<?= base_url('AdminController/saveApiKey') ?>" method="POST">
                    <input type="hidden" name="api_key_id" id="api_key_id">
                    <div class="row g-3">
                        <div class="col-xxl-6">
                            <div class="mb-3">
                                <label for="api_key_gateway" class="form-label">Associated Gateway</label>
                                <select class="form-control" id="api_key_gateway" name="gate" required>
                                    <option value="">Select a Gateway</option>
                                    <?php if (isset($payment_gateways) && !empty($payment_gateways)): ?>
                                            <?php foreach ($payment_gateways as $gateway): ?>
                                                <?php if ($gateway->method != 'direct_transfer'): ?>
                                                <option value="<?= $gateway->gateway_name ?>"><?= $gateway->gateway_name ?></option>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                </select>
                               </div>
                        </div>
                        <div class="col-xxl-6">
                            <div>
                                <label for="api_key_value" class="form-label">API Key</label>
                                <input type="text" class="form-control" id="api_key_value" name="api" placeholder="Enter API Key" required>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div>
                                <label for="api_secretkey" class="form-label">API Secret Key</label>
                                <input type="text" class="form-control" id="api_secretkey" name="secret" placeholder="Enter API Secret Key">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label">Status</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="api_key_status" id="apiKeyStatusActive" value="1">
                                    <label class="form-check-label" for="apiKeyStatusActive">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="api_key_status" id="apiKeyStatusInactive" value="0">
                                    <label class="form-check-label" for="apiKeyStatusInactive">Inactive</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // === Payment Gateway Modal Logic ===
    const paymentGatewayModal = document.getElementById('paymentGatewayModal');
    const paymentGatewayForm = document.getElementById('paymentGatewayForm');
    
    paymentGatewayModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Button that triggered the modal
        const gatewayId = button.getAttribute('data-id'); // Extract info from data-* attributes

        // Clear form for new entry
        paymentGatewayForm.reset();
        document.getElementById('gateway_id').value = '';
        document.getElementById('paymentGatewayModalLabel').textContent = 'Add New Payment Gateway';
        document.getElementById('gatewayStatusActive').checked = true; // Default to active for new

        if (gatewayId) {
            // Populate form for editing
            document.getElementById('paymentGatewayModalLabel').textContent = 'Edit Payment Gateway';
            document.getElementById('gateway_id').value = gatewayId;
            document.getElementById('gateway_name').value = button.getAttribute('data-gateway_name');
            document.getElementById('gateway_type').value = button.getAttribute('data-gateway_type');
            document.getElementById('method').value = button.getAttribute('data-method');
            
            const status = button.getAttribute('data-status');
            if (status == '1') {
                document.getElementById('gatewayStatusActive').checked = true;
            } else {
                document.getElementById('gatewayStatusInactive').checked = true;
            }
        }
    });

   // === API Key Modal Logic ===
const apiKeyModal = document.getElementById('apiKeyModal');
const apiKeyForm = document.getElementById('apiKeyForm');
const apiKeyGatewaySelect = document.getElementById('api_key_gateway'); // Get the select element

apiKeyModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget; // Button that triggered the modal
    const apiKeyId = button.getAttribute('data-id'); // Extract info from data-* attributes

    // Clear form for new entry
    apiKeyForm.reset();
    document.getElementById('api_key_id').value = '';
    document.getElementById('apiKeyModalLabel').textContent = 'Add New API Key';
    document.getElementById('apiKeyStatusActive').checked = true; // Default to active for new

    // Reset the select field to its default option for a new entry
    apiKeyGatewaySelect.value = ''; // This will select the "Select a Gateway" option if its value is empty

    if (apiKeyId) {
        // Populate form for editing
        document.getElementById('apiKeyModalLabel').textContent = 'Edit API Key';
        document.getElementById('api_key_id').value = apiKeyId;

        // Set the selected option for the gateway dropdown
        // Ensure the value matches one of the option values loaded from PHP
        apiKeyGatewaySelect.value = button.getAttribute('data-gateway');

        document.getElementById('api_key_value').value = button.getAttribute('data-api_key');
        document.getElementById('api_secretkey').value = button.getAttribute('data-api_secretkey');

        const status = button.getAttribute('data-status');
        if (status == '1') {
            document.getElementById('apiKeyStatusActive').checked = true;
        } else {
            document.getElementById('apiKeyStatusInactive').checked = true;
        }
    }
});

});
</script>

<?php include "footer.php"; ?>