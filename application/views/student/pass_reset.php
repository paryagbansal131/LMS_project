<!doctype html>
<html lang="en" data-layout="vertical" data-layout-style="detached" data-sidebar="light" data-topbar="dark"
    data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Password Reset | TPC Dashboard </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Instructor & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url() ?>assets/images/favicon.jpg">

    <!-- Layout config Js -->
    <script src="<?= base_url() ?>assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="<?= base_url() ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url() ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url() ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?= base_url() ?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />


</head>

<body>

    <div class="auth-page-wrapper pt-5">
        <!-- auth page bg -->
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>

            <div class="shape" style="position: absolute; bottom: 0; left: 0; right: 0; overflow: hidden;">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" 
                     viewBox="0 0 1440 140" preserveAspectRatio="none" style="width: 100%; height: 140px;">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40 L 1440,140 L 0,140 Z" 
                          style="fill: #fff;"></path>
                </svg>
            </div>
        </div>

        <!-- auth page content -->
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-5 mb-4 text-white-50">
                            <div>
                                <a href="index.php" class="d-inline-block auth-logo">
                                    <img src="<?= base_url() ?>assets/images/logo-light.png" alt="" height="90">
                                </a>
                            </div>
                            <p class="mt-3 fs-15 fw-medium">Welcome to TPC</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">

                            <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Reset Password</h5>
                                    <p class="text-muted">Enter your email address to reset your password</p>
                                </div>
                                <div class="p-2 mt-4">
                                    <?php if ($this->session->flashdata('success')): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <strong>Success!</strong> <?php echo $this->session->flashdata('success'); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($this->session->flashdata('error')): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Error!</strong> <?php echo $this->session->flashdata('error'); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <form class="needs-validation" method="POST" action="<?= base_url() ?>pass_reset_Instructor">

                                        <div class="mb-3">
                                        <div class="float-end">
                                                <a href="javascript:history.back()" class="text-info">
                                            <i class="ri-arrow-left-line fs-16"></i> Go back
                                        </a>
                                            </div>
                                            <label for="useremail" class="form-label">Email <span
                                                    class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" id="useremail"
                                                placeholder="Enter your email address" value="<?php echo $profile = "email" ; ?>" required>
                                        </div>

                                        <div class="card ribbon-box border shadow-none mb-lg-0">
                                            <div class="card-body text-muted">
                                                <span
                                                    class="ribbon-three ribbon-three-success"><span>Steps</span></span>
                                                <h5 class="fs-14 text-end mb-3">Reset Password</h5>
                                                <p class="mb-0"> Your password will be reset as per the following steps.<br> Combine the following steps to reset your password.<br>
                                                    <ol>
                                                        <li>your date of birth in DDMM format</li>
                                                        <li>first four letters of your first name</li>
                                                        <li>last 4 digits of your mobile number</li>
                                                    </ol>
                                                    Now, Click on the reset password button.<br>
                                                    <span class="text-danger mt-2">Note: This will reset your password and that will be like <br> Name = Paryag, DOB = 26-03-2000, Mobile = 9876543210. <br>So, your password will be 2603Pary3210.</span>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <button class="btn btn-info w-100" name="reset_password" value="1" type="submit">Reset Password</button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->

        <!-- footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy;
                                <script>document.write(new Date().getFullYear())</script> TPC. Crafted with <i
                                    class="mdi mdi-heart text-danger"></i> by Paryag Bansal, Mayank, Nilesh.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->

    <!-- JAVASCRIPT -->
    <script src="<?= base_url() ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/node-waves/waves.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/feather-icons/feather.min.js"></script>
    <script src="<?= base_url() ?>assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="<?= base_url() ?>assets/js/plugins.js"></script>

    <!-- particles js -->
    <script src="<?= base_url() ?>assets/libs/particles.js/particles.js"></script>
    <!-- particles app js -->
    <script src="<?= base_url() ?>assets/js/pages/particles.app.js"></script>
    <!-- validation init -->
    <script src="<?= base_url() ?>assets/js/pages/form-validation.init.js"></script>
    <!-- password create init -->
    <script src="<?= base_url() ?>assets/js/pages/passowrd-create.init.js"></script>
</body>

</html>