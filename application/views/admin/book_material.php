<?php
include "header.php";
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- Success/Error Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('info')): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?php echo $this->session->flashdata('info'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <!-- start page title -->
            <div class="row ">
                <div class="col-12 ">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h3 class="mb-sm-0">Book Heading</h3>
                    </div>
                    <div class="col-12 ">
                        <div class="flex-grow-1 mb-3 mt-3">
                            <h4 class="fs-16 mb-1">Course Name</h4>
                            <p class="text-muted mb-0">Here Add the learning Material for students.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div>
                            <div class="tab-content pt-4 text-muted">
                                <div class="tab-pane active" id="overview-tab" role="tabpanel">
                                    <div class="row">
                                        <div class="col-xxl-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h5 class="card-title mb-3">Table of content</h5>
                                                    <div class="table-responsive">
                                                        <table class="table table-borderless mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <th class="ps-0" scope="row">Topic One </th>

                                                                    <td class="text-muted">
                                                                        action
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th class="ps-0" scope="row">Topic 2 </th>

                                                                    <td class="text-muted">
                                                                        action
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th class="ps-0" scope="row">Topic 3 </th>

                                                                    <td class="text-muted">
                                                                        action
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th class="ps-0" scope="row">Topic 4 </th>

                                                                    <td class="text-muted">
                                                                        action
                                                                    </td>
                                                                </tr>
                                                                
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div><!-- end card body -->
                                            </div><!-- end card -->

                                        </div>
                                        <!--end col-->
                                        <div class="col-xxl-9">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4 class="mb-4 me-3">Teacher Id:
                                                        side way
                                                    </h4>
                                                    <h5 class="card-title mb-3">About</h5>
                                                    <p>material
                                                    </p>

                                                    <div class="col-6 col-md-4 mt-4">
                                                        <div class="d-flex mt-4">
                                                            <h4 class="mb-4 me-3">Speciality</h4>
                                                            <div class="d-flex flex-wrap gap-2 fs-15">

                                                            </div>
                                                        </div><!-- end card body -->
                                                    </div><!-- end card -->

                                                </div>
                                                <!--end card-body-->
                                            </div><!-- end card -->
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->
                                </div>

                            </div>
                            <!--end tab-content-->
                        </div>
                    </div>
                    <!--end col-->
                </div>
            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        <?php
        include "footer.php";
        ?>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                document.querySelectorAll('.ckeditor').forEach(editorEl => {
                    ClassicEditor
                        .create(editorEl)
                        .catch(error => {
                            console.error(error);
                        });
                });
            });
        </script>