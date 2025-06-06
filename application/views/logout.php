<!doctype html>
<html lang="en" data-layout="vertical" data-layout-style="detached" data-sidebar="light" data-topbar="dark" data-sidebar-size="lg" data-sidebar-image="none" >

<head>

    <meta charset="utf-8" />
    <title>Log Out | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="TPC Logout Page" name="description" />
    <meta content="TPC" name="author" />
    <meta content="TPC" name="Paryag Bansal" />
    <!-- App favicon -->
    <link rel="icon" href="<?=base_url()?>assets/images/favicon.jpg">

    <!-- Layout config Js -->
    <script src="<?=base_url()?>assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="<?=base_url()?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?=base_url()?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?=base_url()?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?=base_url()?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />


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
                                <a href="<?=base_url()?>index" class="d-inline-block auth-logo">
                                    <img src="<?=base_url()?>assets/images/logo-light.png" alt="" height="100">
                                </a>
                            </div>
                            <p class="mt-3 fs-15 fw-medium">Thapar Polytechnic College, Patiala</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">
                            <div class="card-body p-4 text-center">
                                <lord-icon src="https://cdn.lordicon.com/hzomhqxz.json" trigger="loop" colors="primary:#405189,secondary:#08a88a" style="width:180px;height:180px"></lord-icon>

                                <div class="mt-4 pt-2">
                                    <h4>You are Logged Out</h4>
                                    <p class="text-muted">Thank you for using <span class="fw-bold">TPC </span> Dashboard</p>
                                    <div class="mt-4">
                                        <a href="<?=base_url()?>login" class="btn btn-info w-100">Sign In Again</a>
                                    </div>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <!-- Security notice card -->
                        <div class="card mt-4">
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <div class="avatar-sm mx-auto mb-3">
                                        <div class="avatar-title bg-soft-success text-success fs-20 rounded">
                                            <i class="ri-checkbox-circle-fill"></i>
                                        </div>
                                    </div>
                                    <p class="text-muted">You have been securely logged out of your account. For your security, we've recorded this session's activity.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- end col -->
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
                        <script>document.write(new Date().getFullYear())</script> Thapar Polytechnic College, Patiala
                        <br>Designed & Developed by Paryag Bansal, Mayank, Nilesh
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
    <script src="<?=base_url()?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=base_url()?>assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?=base_url()?>assets/libs/node-waves/waves.min.js"></script>
    <script src="<?=base_url()?>assets/libs/feather-icons/feather.min.js"></script>
    <script src="<?=base_url()?>assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
    <script src="<?=base_url()?>assets/js/plugins.js"></script>

    <!-- particles js -->
    <script src="<?=base_url()?>assets/libs/particles.js/particles.js"></script>

    <!-- particles app js -->
    <script src="<?=base_url()?>assets/js/pages/particles.app.js"></script>
    
    <script>
        // Automatically redirect to login page after 10 seconds
        setTimeout(function() {
            window.location.href = "<?=base_url()?>login";
        }, 10000);
    </script>
</body>

</html>