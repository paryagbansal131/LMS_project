<!doctype html>
<html lang="en" data-layout="vertical" data-layout-style="detached" data-sidebar="light" data-topbar="dark"
    data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Login | TPC Dashboard </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="TPC internal Panel" name="description" />
    <meta content="TPC Thapar Polytechnic College" name="author" />
    <meta content="TPC Thapar Polytechnic College" name="Paryag Bansal" />


    <meta name="application-name" content="EMS">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="EMS">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="msapplication-TileColor" content="#1d2671">
    <meta name="msapplication-TileImage" content="<?=base_url()?>assets/images/favicon.jpg">
    <meta name="theme-color" content="#1d2671">

    <!-- Manifest -->
    <link rel="manifest" href="<?=base_url()?>assets/manifest.json" data-pwa-version = "set_in_manifest_and_pwa_js">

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
    <!-- Loading overlay -->
    <div id="loading-overlay"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
        <div
            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white;">
            <div class="spinner-border text-light" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 fs-16">Logging in, please wait...</p>
        </div>
    </div>

    <div class="auth-page-wrapper pt-5">
        <!-- auth page bg -->
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>

            <!-- <div class="shape" style="position: absolute; bottom: 0; left: 0; right: 0; overflow: hidden;">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 140" preserveAspectRatio="none" style="width: 100%; height: 140px;">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40 L 1440,140 L 0,140 Z"
                        style="fill: #fff;"></path>
                </svg>
            </div> -->
            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40 L 1440,140 L 0, 140z"></path>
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
                                <a href="<?= base_url() ?>index" class="d-inline-block auth-logo">
                                    <img src="<?= base_url() ?>assets/images/logo-light.png" alt="" height="100">
                                </a>
                            </div>
                            <p class="mt-3 fs-15 fw-medium">Thapar Polytechnic College </p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">

                            <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Welcome Back!</h5>
                                    <p class="text-muted">Sign in to continue to Dashboard.</p>
                                </div>
                                <div class="p-2 mt-4">

                                    <?php if ($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?= $this->session->flashdata('error') ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($this->session->flashdata('success')): ?>
                                        <div class="alert alert-success" role="alert">
                                            <?= $this->session->flashdata('success') ?>
                                        </div>
                                    <?php endif; ?>
                                    <form action="<?=base_url()?>AuthController/index" method="post" id="loginForm">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="text" name="email" class="form-control" id="email"
                                                placeholder="Enter your email" required>
                                        </div>

                                        <div class="mb-3">
                                            <div class="float-end">
                                                <!-- <a href="< ?= base_url() ?>pass_reset" class="text-muted">Forgot
                                                    password?</a> -->
                                            </div>
                                            <label class="form-label" for="password-input">Password</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                <input type="password" name="password"
                                                    class="form-control pe-5 password-input"
                                                    placeholder="Enter password" id="password-input" required>
                                                <button
                                                    class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                    type="button" id="password-addon"><i
                                                        class="ri-eye-fill align-middle"></i></button>
                                            </div>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="0"
                                                id="auth-remember-check" checked disabled>
                                            <label class="form-check-label" for="auth-remember-check">Remember
                                                me</label>
                                        </div>

                                        <div class="mt-4">
                                            <button class="btn btn-info w-100" name="sign_in" value="1" type="submit">Sign
                                                In</button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>

                        <!-- Security notice card -->
                        <div class="card mt-4">
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <div class="avatar-md mx-auto">
                                        <div class="avatar-title bg-light text-primary display-6 rounded-circle">
                                            <i class="ri-shield-keyhole-line"></i>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h5 class="fs-15">Enhanced Security</h5>
                                        <p class="text-muted">We've added two-factor authentication to protect your
                                            account. After login, you'll receive a 6-digit code via email to verify your
                                            identity.</p>
                                        <p class="text-muted">We also have disabled the remember me option to enhance
                                            security.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                                <script>document.write(new Date().getFullYear())</script> Thapar Polytechnic College,
                                Patiala
                                <br> Designed & Developed by Paryag Bansal, Mayank, Nilesh.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->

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
    <!-- password-addon init -->
    <script src="<?= base_url() ?>assets/js/pages/password-addon.init.js"></script>

    <script>
        // Show loading overlay when form is submitted
        document.getElementById('loginForm').addEventListener('submit', function () {
            document.getElementById('loading-overlay').style.display = 'block';
        });
    </script>
</body>

</html>