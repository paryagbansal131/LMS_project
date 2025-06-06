<!DOCTYPE html>
<html lang="en">
<!-- this is the page of main email sending for AuthController -->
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

<body style="margin: 0; font-family: 'Roboto', sans-serif; background-color: #f8f9fa; padding: 0;">
    <div class="row">
        <div class="col-12">
            <table class="body-wrap" style="width: 100%; background-color: transparent; margin: 0 auto;">
                <tr>
                    <td></td>
                    <td class="container" width="600" style="max-width: 600px; margin: 0 auto;">
                        <div class="content" style="padding: 20px;">
                            <table class="main" width="100%" cellpadding="0" cellspacing="0"
                                style="border-radius: 10px; background-color: #ffffff; box-shadow: 0 3px 15px rgba(30,32,37,.06);">
                                <tr>
                                    <td class="content-wrap" style="padding: 30px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="text-align: center; padding-bottom: 20px;">
                                                    <img src="<?= base_url() ?>assets/images/logo-light.png"
                                                        alt="TPC Dashboard" height="83">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center;">
                                                    <h4 style="font-weight: 600; color: #6f42c1; font-size: 24px;">
                                                        🔑 Password Reset Successful,<br>
                                                        <strong><?= $name ?></strong>!
                                                    </h4>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="text-align: center; font-size: 17px; color: #4c4f56; padding: 15px 0;">
                                                    <p style="margin: 0;">We’ve reset your password as requested.<br>
                                                        Please use the new password below to log into your account.</p>
                                                </td>
                                            </tr>

                                            <tr style="border-top: 1px solid #e9ebec;">
                                                <td style="text-align: center; padding: 20px 0; background-color: #ffffff; border-radius: 8px; box-shadow: 1px 4px 10px rgba(0, 0, 0, 0.1);">
                                                    <p style="color: #f51a1a; font-size: 14px; font-weight: bold; margin: 0;">
                                                        ⚠️ You must "delete" this email after 15 minutes for more
                                                        'Security'.
                                                    </p>
                                                    <p style="font-size: 15px; font-weight: normal; margin: 5px 0 0 0;">
                                                        Please log in and update your password immediately.
                                                    </p>
                                                </td>
                                            </tr>

                                            <tr style="border-top: 1px solid #e9ebec;">
                                                <td style="text-align: center; padding: 20px 0;">
                                                    <p style="margin-bottom: 8px; font-size: 15px; color: #4c4f56;">Your password is:</p>
                                                    <div class="password-box"
                                                        style="display: inline-block; background: #f4f0fa; padding: 15px 25px; font-size: 17px; font-weight: bold; color: #2c3e50; border-radius: 8px; letter-spacing: 1px;">
                                                        <?= $new_password ?>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="text-align: center; font-size: 15px; color: #0ab39c; padding-bottom: 16px;">
                                                    <p style="margin: 0;">We appreciate your patience and security. 🚀</p>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="text-align: center; padding-bottom: 22px;">
                                                    <a href="https://management.paryagbansal131.xyz/" target="_blank"
                                                        style="font-size: 13px; color: #fff; text-decoration: none; font-weight: 500; display: inline-block; border-radius: 4px; background-color: #0AB3A2; border: 1px solid #0AB3A2; padding: 10px 18px;">
                                                        Login to Your Account
                                                    </a>
                                                </td>
                                            </tr>

                                            <tr style="border-top: 1px solid #e9ebec;">
                                                <td style="text-align: center; padding-top: 15px;">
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

                            <!-- <div style="text-align: center; margin: 25px auto 0px;">
                                <p style="color: #878a99; line-height: 1.5; font-size: 14px;">
                                    Need assistance? Email us at <a href="mailto:support@tpcdashboard.com"
                                        style="font-weight: 500; color: #0ab39c;">support@tpcdashboard.com</a>
                                </p>
                                <p style="font-size: 13px; color: #b2b7bf; margin: 0;">
                                    < ?= date('Y') ?> TPC Dashboard. Designed & Engineered by Paryag 
                                </p>
                            </div> -->

                        </div>
                    </td>
                    <td></td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
