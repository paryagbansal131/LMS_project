<?php
include "header.php";
?><!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card-body p-4">
                        <div class="tab-pane" id="privacy" role="tabpanel">
                            <div class="mb-4 pb-2">
                                <h5 class="card-title text-decoration-underline mb-3">Security:</h5>
                                <div class="d-flex flex-column flex-sm-row mb-4 mb-sm-0">
                                    <div class="flex-grow-1">
                                        <h6 class="fs-14 mb-1">Two-factor Authentication</h6>
                                        <p class="text-muted">Two-factor authentication adds an extra layer of security to your account. 
                                        When enabled, you'll need to provide additional verification during login.</p>
                                        <?php if (isset($two_factor_enabled) && $two_factor_enabled): ?>
                                            <div class="alert alert-success mt-2">
                                                <i class="ri-check-line me-2"></i>
                                                Two-factor authentication is currently enabled for your account.
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-info mt-2">
                                                <i class="ri-information-line me-2"></i>
                                                Two-factor authentication is currently disabled. Enable it for enhanced security.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <?php if (isset($two_factor_enabled) && $two_factor_enabled): ?>
                                            <a href="<?= base_url('Super_adminController/disable_two_factor') ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to disable two-factor authentication? This will reduce your account security.')">
                                                <i class="ri-lock-unlock-line me-1"></i>
                                                Disable 2FA
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= base_url('Super_adminController/enable_two_factor') ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="ri-lock-line me-1"></i>
                                                Enable 2FA
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="d-flex flex-column flex-sm-row mb-4 mb-sm-0">
                                    <div class="flex-grow-1">
                                        <h6 class="fs-14 mb-1">SMTP Settings</h6>
                                        <p class="text-muted">SMTP settings are very important for setting up the mailing system. Configure your email server settings here.</p>
                                        <?php if (isset($smtp_settings) && $smtp_settings && $smtp_settings->is_active): ?>
                                            <div class="alert alert-success mt-2">
                                                <i class="ri-check-line me-2"></i>
                                                SMTP is currently active and configured.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <a href="<?= base_url('Super_adminController/smtp_settings') ?>" class="btn btn-sm btn-primary">SMTP Settings</a>
                                    </div>
                                </div>
                                
                                <div class="d-flex flex-column flex-sm-row mb-4 mb-sm-0 mt-2">
                                    <div class="flex-grow-1">
                                        <h6 class="fs-14 mb-1">Backup Codes</h6>
                                        <p class="text-muted mb-sm-0">Backup codes provide an alternative way to access your account 
                                        if you lose access to your two-factor authentication method. Generate and save these codes securely.</p>
                                        <?php if (isset($two_factor_enabled) && $two_factor_enabled): ?>
                                            <div class="alert alert-info mt-2">
                                                <i class="ri-information-line me-2"></i>
                                                You can generate new backup codes anytime while 2FA is enabled.
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-warning mt-2">
                                                <i class="ri-error-warning-line me-2"></i>
                                                Two-factor authentication must be enabled first to generate backup codes.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-shrink-0 ms-sm-3">
                                        <?php if (isset($two_factor_enabled) && $two_factor_enabled): ?>
                                            <a href="<?= base_url('Super_adminController/generate_backup_codes') ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="ri-key-line me-1"></i>
                                                Generate Backup Codes
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                <i class="ri-key-line me-1"></i>
                                                Generate Backup Codes
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                           
                            <div>
                                <h5 class="card-title text-decoration-underline mb-3">Delete This Account:</h5>
                                <p class="text-muted">Go to the Data & Privacy section of your profile Account.
                                    Scroll to "Your data & privacy options." Delete your Profile Account. Follow
                                    the instructions to delete your account :</p>
                                <div>
                                    <input type="password" class="form-control" id="passwordInput"
                                        placeholder="Enter your password" value="make@321654987"
                                        style="max-width: 265px;">
                                </div>
                                <div class="hstack gap-2 mt-3">
                                    <a href="javascript:void(0);" class="btn btn-soft-info">Close & Delete This
                                        Account</a>
                                    <a href="javascript:void(0);" class="btn btn-light">Cancel</a>
                                </div>
                            </div>
                        </div>
                        <!--end tab-pane-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    include "footer.php";
    ?>