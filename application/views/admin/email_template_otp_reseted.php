<!DOCTYPE html>
<html lang="en">
<!-- this is the page of main email sending of Admin password reset for AdminController -->

<head>
    <meta charset="UTF-8">
    <title>Password Reset Confirmation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                padding: 15px !important;
            }

            .content-box {
                padding: 20px !important;
            }

            .password-box {
                font-size: 16px !important;
                padding: 12px 20px !important;
            }

            .cta-button {
                padding: 10px 20px !important;
                font-size: 14px !important;
            }

            h2 {
                font-size: 18px !important;
            }

            .extra-message p {
                font-size: 13px !important;
            }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: transparent; font-family: 'Roboto', sans-serif;">
    <div class="row">
        <div class="col-12">
            <table class="body-wrap" style="font-size: 14px; width: 100%; background-color: transparent; margin: 0;">
                <tr>
                    <td valign="top"></td>
                    <td class="container" width="600" valign="top"
                        style="display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;">
                        <div class="content" style="max-width: 600px; display: block; margin: 0 auto; padding: 20px;">
                            <table class="main" width="100%" cellpadding="0" cellspacing="0" itemprop="action" itemscope
                                itemtype="http://schema.org/ConfirmAction" style="border-radius: 3px; border: none;">
                                <tr>
                                    <td class="content-wrap" valign="top"
                                        style="color: #4c4f56; font-size: 14px; padding: 30px; box-shadow: 0 3px 15px rgba(30,32,37,.06); border-radius: 10px; background-color: #ffffff;">
                                        <meta itemprop="name" content="Password Reset Confirmation" />
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td class="content-block" valign="top" style="padding: 0 0 20px;">
                                                    <div style="text-align: center; margin-bottom: 15px;">
                                                        <img src="<?= base_url() ?>assets/images/logo-light.png"
                                                            alt="TPC Dashboard" height="83">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="content-block" valign="top"
                                                    style="font-size: 24px; text-align: center; padding: 0 0 10px;">
                                                    <h4 style="font-weight: 600; color: #6f42c1;">🔑 Password Reset
                                                        Successful,<br> <strong><?= $admin_name ?></strong>!</h4>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="content-block" valign="top"
                                                    style="color: #4c4f56; font-size: 17px; text-align: center; padding: 0 0 15px;">
                                                    <p style="margin-bottom: 13px;">We’ve reset your password as
                                                        requested. Please use the new password below to log into your
                                                        account.</p>
                                                </td>
                                            </tr>

                                            <!-- Security Note -->
                                            <tr style="border-top: 1px solid #e9ebec;">
                                                <td class="content-block" valign="top"
                                                    style="text-align: center; padding: 20px 0; color:rgb(245, 26, 26); font-size: 14px; font-weight: bold; background-color:rgb(255, 255, 255); border-radius: 8px; box-shadow: 1px 4px 10px rgba(0, 0, 0, 0.1);">
                                                    <p style="margin-bottom: 10px;">
                                                        ⚠️ <span style="color:rgb(250, 10, 34);">You must "delete" this
                                                            email after 15 minutes for more
                                                            'Security'.</span>
                                                    </p>
                                                    <p style="margin-top: 0;">
                                                        <span style="font-size: 15px; font-weight: normal;">Please log
                                                            in and update your password immediately.</span>
                                                    </p>
                                                </td>
                                            </tr>

                                            <tr style="border-top: 1px solid #e9ebec;">
                                                <td class="content-block"
                                                    style="text-align: center; padding: 20px 0; color: #4c4f56; font-size: 15px;">
                                                    <p style="margin-bottom: 8px;">Your password is:</p>
                                                    <div
                                                        style="display: inline-block; background: #f4f0fa; padding: 15px 25px; font-size: 17px; font-weight: bold; color: #2c3e50; border-radius: 8px; letter-spacing: 1px;">
                                                        <?= $new_password ?>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="content-block" valign="top"
                                                    style="text-align: center; padding: 0 0 22px;">
                                                    <a href="https://management.paryagbansal131.xyz/" itemprop="url"
                                                        style="font-size: .8125rem; color: #fff; text-decoration: none; font-weight: 500; text-align: center; display: inline-block; border-radius: .25rem; background-color: #0AB3A2; border: 1px solid #0AB3A2; padding: .5rem .9rem;">Login
                                                        to Your Account</a>
                                                </td>
                                            </tr>

                                            <tr style="border-top: 1px solid #e9ebec;">
                                                <td class="content-block" valign="top" style="padding-top: 15px;">
                                                   <p style="color: #f51a1a; font-size: 14px; font-weight: bold; margin: 0;">
                                                        ⚠️  If you didn’t request this, please contact support immediately.
                                                    </p>
                                                    <p style="font-size: 14px; color: #878a99; margin: 3px 0 0;">
                                                        For urgent help, contact our support directly. 💬
                                                    </p>
                                                    <p style="font-size: 13px; color: #b2b7bf; margin: 3px 0 0 0;">
                                                        <?= date('Y') ?> TPC Dashboard. Designed & Engineered by Paryag 💻✨
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- <div style="text-align: center; margin: 25px auto 0px auto;"> -->
                            <!-- </div> -->
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>