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
                        <h4 class="mb-sm-0">Backup Codes</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('Super_adminController/index') ?>">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="<?= base_url('Super_adminController/site_settings') ?>">Site Settings</a></li>
                                <li class="breadcrumb-item active">Backup Codes</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Your Backup Codes</h4>
                        </div>
                        <div class="card-body">
                            <!-- <div class="alert alert-warning">
                                <h6 class="alert-heading"><i class="ri-error-warning-line me-2"></i>Important Security Notice</h6>
                                <p class="mb-0">These backup codes are your last resort to access your account if you lose your authenticator device. Keep them safe and secure!</p>
                            </div> -->

                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">Generated Backup Codes</h5>
                                        <button class="btn btn-sm btn-outline-primary" onclick="printBackupCodes()">
                                            <i class="ri-printer-line me-1"></i>
                                            Print Codes
                                        </button>
                                    </div>
                                    
                                    <div class="backup-codes-container p-3 border rounded bg-light" id="backupCodesContainer">
                                        <div class="row">
                                            <?php foreach ($backup_codes as $index => $code): ?>
                                                <div class="col-md-6 col-lg-4 mb-2">
                                                    <div class="backup-code-item p-2 border rounded bg-white text-center">
                                                        <code class="fs-5 fw-bold"><?= $code ?></code>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <small class="text-muted">
                                            <i class="ri-information-line me-1"></i>
                                            Each code can only be used once. After using a code, it will be marked as used and cannot be used again.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- <div class="row">
                                <div class="col-12">
                                    <h5 class="mb-3">How to Use Backup Codes</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>When to Use:</h6>
                                            <ul class="text-muted">
                                                <li>You lost your authenticator device</li>
                                                <li>Your authenticator app was deleted</li>
                                                <li>You can't access your authenticator app</li>
                                                <li>You're logging in from a new device</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>How to Use:</h6>
                                            <ol class="text-muted">
                                                <li>Go to the login page</li>
                                                <li>Enter your username and password</li>
                                                <li>When prompted for 2FA code, click "Use backup code"</li>
                                                <li>Enter one of the codes above</li>
                                                <li>That code will be marked as used</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                            <div class="alert alert-info">
                                <h6 class="alert-heading"><i class="ri-lightbulb-line me-2"></i>Security Tips</h6>
                                <ul class="mb-0">
                                    <li>Store these codes in a secure location (password manager, safe, etc.)</li>
                                    <li>Don't share these codes with anyone</li>
                                    <li>Consider printing them and storing in a safe place</li>
                                    <li>You can generate new backup codes anytime from site settings</li>
                                    <li>If you suspect codes have been compromised, generate new ones immediately</li>
                                </ul>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="<?= base_url('Super_adminController/site_settings') ?>" class="btn btn-primary">
                                    <i class="ri-arrow-left-line me-1"></i>
                                    Back to Settings
                                </a>
                                <!-- <button class="btn btn-success" onclick="downloadBackupCodes()">
                                    <i class="ri-download-line me-1"></i>
                                    Download as PDF
                                </button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .btn, .alert {
        display: none !important;
    }
    
    .backup-codes-container {
        border: 2px solid #000 !important;
        background: white !important;
    }
    
    .backup-code-item {
        border: 1px solid #000 !important;
        background: white !important;
        margin-bottom: 10px !important;
    }
}
</style>

<script>
function printBackupCodes() {
    window.print();
}

// function downloadBackupCodes() {
//     // Create a simple text file with backup codes
//     var codes = <?= json_encode($backup_codes) ?>;
//     var content = "LMS System - Backup Codes\n";
//     content += "Generated on: " + new Date().toLocaleString() + "\n\n";
//     content += "IMPORTANT: Keep these codes secure!\n\n";
    
//     codes.forEach(function(code, index) {
//         content += "Code " + (index + 1) + ": " + code + "\n";
//     });
    
//     content += "\nInstructions:\n";
//     content += "1. Use these codes only when you can't access your authenticator app\n";
//     content += "2. Each code can only be used once\n";
//     content += "3. Store this file securely\n";
//     content += "4. Don't share these codes with anyone\n";
    
//     var blob = new Blob([content], { type: 'text/plain' });
//     var url = window.URL.createObjectURL(blob);
//     var a = document.createElement('a');
//     a.href = url;
//     a.download = 'backup_codes_' + new Date().toISOString().split('T')[0] + '.txt';
//     document.body.appendChild(a);
//     a.click();
//     document.body.removeChild(a);
//     window.URL.revokeObjectURL(url);
// }

// document.addEventListener('DOMContentLoaded', function() {
//     var codeItems = document.querySelectorAll('.backup-code-item');
//     codeItems.forEach(function(item) {
//         item.style.cursor = 'pointer';
//         item.title = 'Click to copy';
        
//         item.addEventListener('click', function() {
//             var code = this.querySelector('code').textContent;
//             navigator.clipboard.writeText(code).then(function() {
//                 // Show success feedback
//                 var originalBg = item.style.backgroundColor;
//                 item.style.backgroundColor = '#d4edda';
//                 item.style.borderColor = '#c3e6cb';
                
//                 setTimeout(function() {
//                     item.style.backgroundColor = originalBg;
//                     item.style.borderColor = '';
//                 }, 1000);
//             }).catch(function(err) {
//                 console.error('Could not copy text: ', err);
//             });
//         });
//     });
// });
</script>

<?php
include "footer.php";
?> 