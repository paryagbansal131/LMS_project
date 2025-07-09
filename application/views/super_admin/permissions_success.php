<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="mt-4 mb-4">
                                <lord-icon src="https://cdn.lordicon.com/tqywkdcz.json" trigger="loop"
                                    colors="primary:#0ab39c,secondary:#f7b84b" style="width:120px;height:120px">
                                </lord-icon>
                                <h4 class="fs-22 fw-semibold mt-4">Permissions Updated Successfully!</h4>
                                <p class="text-muted mb-4">The teacher permission settings have been successfully saved to the database.</p>
                                
                                <div class="hstack gap-2 justify-content-center">
                                    <a href="<?= base_url('permissions/'.$role_id) ?>" class="btn btn-primary">Manage Permissions</a>
                                    <a href="<?= base_url('super_admin') ?>" class="btn btn-soft-secondary">Return to Dashboard</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

<?php
include "footer.php";
?> 