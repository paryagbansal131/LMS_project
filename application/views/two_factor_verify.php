<!doctype html>
<html lang="en" data-layout="vertical" data-layout-style="detached" data-sidebar="light" data-topbar="dark"
    data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Two Step Verification | TPC Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="TPC Two-Factor Authentication" name="description" />
    <meta content="TPC" name="author" />
    <meta content="TPC" name="Paryag Bansal" />
    <!-- App favicon -->
    <link rel="icon" href="<?= base_url() ?>assets/images/favicon.jpg">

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


    <style>
        .otp-digital-input{
            padding: 7px;
            line-height: normal;
        }

        .otp-input-main-wrapper{
            display: flex;
            flex-direction: row;
            /* justify-content: space-evenly; */
        }
        .otp-input-wrapper{
            margin: 5px;
        }
    </style>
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
                                <a href="<?= base_url() ?>index" class="d-inline-block auth-logo">
                                    <img src="<?= base_url() ?>assets/images/logo-light.png" alt="" height="80">
                                </a>
                            </div>

                            <p class="mt-3 fs-24 fw-large">Two Step Verification</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-6 col-xl-6">
                        <div class="card mt-4">

                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <div class="avatar-lg mx-auto">
                                        <div class="avatar-title bg-light text-primary display-5 rounded-circle">
                                            <i class="ri-mail-line"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2 mt-4">
                                    <div class="text-muted text-center mb-4 mx-lg-3">
                                        <h4>Verify Your Email</h4>
                                        <?php 
                                        // Check if $email variable exists, if not assign a default value
                                        if(!isset($email)) {
                                            $email = $this->session->userdata('temp_email') ?? 'paryagbansal131@gmail.com';
                                        }
                                        ?>
                                        <p>Please enter the 6 digit code sent to <span
                                                class="fw-semibold"><?php echo $email; ?></span></p>
                                    </div>

                                    <!-- Display Flash Messages -->
                                    <?php if($this->session->flashdata('error')): ?>
                                    <div class="alert alert-danger">
                                        <?php echo $this->session->flashdata('error'); ?>
                                    </div>
                                    <?php endif; ?>

                                    <?php if($this->session->flashdata('success')): ?>
                                    <div class="alert alert-success">
                                        <?php echo $this->session->flashdata('success'); ?>
                                    </div>
                                    <?php endif; ?>

                                    <form action="<?= base_url('') ?>AuthController/verify_otp" method="post">
                                        <div class="otp-input-main-wrapper">
                                            <div class="otp-input-wrapper">
                                                <div class="mb-3">
                                                    <label for="digit1-input" class="visually-hidden">Digit 1</label>
                                                    <input type="text"
                                                        class="form-control  bg-light border-light text-center otp-digital-input"
                                                        onkeyup="moveToNext(1, event)" maxLength="1" id="digit1-input" name="digit1-input" required>
                                                </div>
                                            </div><!-- end col -->

                                            <div class="otp-input-wrapper">
                                                <div class="mb-3">
                                                    <label for="digit2-input" class="visually-hidden">Digit 2</label>
                                                    <input type="text"
                                                        class="form-control  bg-light border-light text-center otp-digital-input"
                                                        onkeyup="moveToNext(2, event)" maxLength="1" id="digit2-input" name="digit2-input" required>
                                                </div>
                                            </div><!-- end col -->

                                            <div class="otp-input-wrapper">
                                                <div class="mb-3">
                                                    <label for="digit3-input" class="visually-hidden">Digit 3</label>
                                                    <input type="text"
                                                        class="form-control  bg-light border-light text-center otp-digital-input"
                                                        onkeyup="moveToNext(3, event)" maxLength="1" id="digit3-input" name="digit3-input" required>
                                                </div>
                                            </div><!-- end col -->

                                            <div class="otp-input-wrapper">
                                                <div class="mb-3">
                                                    <label for="digit4-input" class="visually-hidden">Digit 4</label>
                                                    <input type="text"
                                                        class="form-control  bg-light border-light text-center otp-digital-input"
                                                        onkeyup="moveToNext(4, event)" maxLength="1" id="digit4-input" name="digit4-input" required>
                                                </div>
                                            </div><!-- end col -->
                                            <div class="otp-input-wrapper">
                                                <div class="mb-3">
                                                    <label for="digit5-input" class="visually-hidden">Digit 5</label>
                                                    <input type="text"
                                                        class="form-control  bg-light border-light text-center otp-digital-input"
                                                        onkeyup="moveToNext(5, event)" maxLength="1" id="digit5-input" name="digit5-input" required>
                                                </div>
                                            </div><!-- end col -->
                                                <div class="otp-input-wrapper">
                                                <div class="mb-3">
                                                    <label for="digit6-input" class="visually-hidden">Digit 6</label>
                                                    <input type="text"
                                                        class="form-control  bg-light border-light text-center otp-digital-input"
                                                        onkeyup="moveToNext(6, event)" maxLength="1" id="digit6-input" name="digit6-input" required>
                                                </div>
                                            </div><!-- end col -->
                                        </div>

                                        <div class="mt-3">
                                            <button type="submit" name="verify_otp" value="1" class="btn btn-info w-100">Verify & Proceed</button>
                                        </div>
                                    </form><!-- end form -->

                                    <!-- Loading Animation for OTP Verification -->
                                    <div id="verifying" class="text-center mt-3" style="display: none;">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Verifying your code...</p>
                                    </div>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <div class="mt-4 text-center">
                            <p class="mb-0">Didn't receive a code? <a href="<?= base_url() ?>AuthController/resend_otp"
                                    class="fw-semibold text-primary text-decoration-underline">Resend</a> </p>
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
                                <script>document.write(new Date().getFullYear())</script> Thapar Polytechnic College, Patiala
                                <br>Designed & Developed by Paryag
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
    <!-- two-step-verification js -->
    <script src="<?= base_url() ?>assets/js/pages/two-step-verification.init.js"></script>

    <script>
        // Show loading animation when form is submitted
        document.querySelector('form').addEventListener('submit', function() {
            document.getElementById('verifying').style.display = 'block';
        });
        
    </script>
    <script>
    function moveToNext(currentDigit, event) {
        const key = event.key;
        const input = event.target;

        // Allow only digits (0–9) and auto move to next if valid
        if (input.value.length === 1 && /^[0-9]$/.test(key)) {
            const nextInput = document.getElementById(`digit${currentDigit + 1}-input`);
            if (nextInput) {
                nextInput.focus();
            }
        }

        // Handle Backspace to go back
        if (key === "Backspace" && input.value.length === 0) {
            const prevInput = document.getElementById(`digit${currentDigit - 1}-input`);
            if (prevInput) {
                prevInput.focus();
            }
        }
    }
</script>
</body>

</html>