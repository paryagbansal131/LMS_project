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
                        <h4 class="mb-sm-0">SMTP Settings</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('Super_adminController/index') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="<?= base_url('Super_adminController/site_settings') ?>">Site Settings</a></li>
                                <li class="breadcrumb-item active">SMTP Settings</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Email Server Configuration</h4>
                        </div>
                        <div class="card-body">
                            <?php if ($this->session->flashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="ri-check-line me-2"></i>
                                    <?= $this->session->flashdata('success') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="ri-error-warning-line me-2"></i>
                                    <?= $this->session->flashdata('error') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form action="<?= base_url('Super_adminController/update_smtp_settings') ?>" method="post">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="smtp_host" class="form-label">SMTP Host <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="smtp_host" name="smtp_host" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->smtp_host : 'smtp.gmail.com' ?>" 
                                                   placeholder="e.g., smtp.gmail.com" required>
                                            <div class="form-text">Enter your SMTP server hostname</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="smtp_port" class="form-label">SMTP Port <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="smtp_port" name="smtp_port" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->smtp_port : '587' ?>" 
                                                   placeholder="587" required>
                                            <div class="form-text">Common ports: 587 (TLS), 465 (SSL), 25 (No encryption)</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="smtp_username" class="form-label">SMTP Username <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="smtp_username" name="smtp_username" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->smtp_username : '' ?>" 
                                                   placeholder="your-email@gmail.com" required>
                                            <div class="form-text">Usually your email address</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="smtp_password" class="form-label">SMTP Password <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="smtp_password" name="smtp_password" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->smtp_password : '' ?>" 
                                                   placeholder="Your email password or app password" required>
                                            <div class="form-text">Use app password for Gmail if 2FA is enabled</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="smtp_encryption" class="form-label">Encryption <span class="text-danger">*</span></label>
                                            <select class="form-select" id="smtp_encryption" name="smtp_encryption" required>
                                                <option value="tls" <?= (isset($smtp_settings) && $smtp_settings->smtp_encryption == 'tls') ? 'selected' : '' ?>>TLS</option>
                                                <option value="ssl" <?= (isset($smtp_settings) && $smtp_settings->smtp_encryption == 'ssl') ? 'selected' : '' ?>>SSL</option>
                                                <option value="none" <?= (isset($smtp_settings) && $smtp_settings->smtp_encryption == 'none') ? 'selected' : '' ?>>None</option>
                                            </select>
                                            <div class="form-text">Choose the encryption method for your SMTP server</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="is_active" class="form-label">Status</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                                       <?= (isset($smtp_settings) && $smtp_settings->is_active) ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="is_active">
                                                    Enable SMTP
                                                </label>
                                            </div>
                                            <div class="form-text">Enable or disable SMTP functionality</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="from_email" class="form-label">From Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="from_email" name="from_email" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->from_email : '' ?>" 
                                                   placeholder="noreply@yourdomain.com" required>
                                            <div class="form-text">Email address that will appear as sender</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="from_name" class="form-label">From Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="from_name" name="from_name" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->from_name : '' ?>" 
                                                   placeholder="Your Company Name" required>
                                            <div class="form-text">Name that will appear as sender</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reply_to_email" class="form-label">Reply To Email</label>
                                            <input type="email" class="form-control" id="reply_to_email" name="reply_to_email" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->reply_to_email : '' ?>" 
                                                   placeholder="support@yourdomain.com">
                                            <div class="form-text">Email address for replies (optional)</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reply_to_name" class="form-label">Reply To Name</label>
                                            <input type="text" class="form-control" id="reply_to_name" name="reply_to_name" 
                                                   value="<?= isset($smtp_settings) ? $smtp_settings->reply_to_name : '' ?>" 
                                                   placeholder="Support Team">
                                            <div class="form-text">Name for reply emails (optional)</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-save-line me-1"></i>
                                                Save Settings
                                            </button>
                                            <button type="button" class="btn btn-info" onclick="testConnection()">
                                                <i class="ri-send-plane-line me-1"></i>
                                                Test Connection
                                            </button>
                                            <a href="<?= base_url('Super_adminController/site_settings') ?>" class="btn btn-light">
                                                <i class="ri-arrow-left-line me-1"></i>
                                                Back to Settings
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function testConnection() {
    // Get form values and submit test
    var formData = new FormData();
    formData.append('smtp_host', document.getElementById('smtp_host').value);
    formData.append('smtp_port', document.getElementById('smtp_port').value);
    formData.append('smtp_username', document.getElementById('smtp_username').value);
    formData.append('smtp_password', document.getElementById('smtp_password').value);
    formData.append('smtp_encryption', document.getElementById('smtp_encryption').value);
    formData.append('from_email', document.getElementById('from_email').value);
    formData.append('from_name', document.getElementById('from_name').value);
    
    fetch('<?= base_url('Super_adminController/test_smtp_connection') ?>', {
        method: 'POST',
        body: formData
    }).then(response => {
        alert('Test email sent! Check your email for the test message.');
    }).catch(error => {
        alert('Error testing connection: ' + error);
    });
}
</script>

<?php
include "footer.php";
?> 