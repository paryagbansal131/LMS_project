<!DOCTYPE html>
<html>
<!-- this is the page of main email for sending otp to userlogin for AuthController -->
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: 'Roboto', sans-serif;">
    <table width="100%" bgcolor="#f4f4f4" cellpadding="0" cellspacing="0" style="margin: 0; padding: 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0"
                    style="margin: 20px auto; background-color: #ffffff; border-radius: 10px; box-shadow: 0 3px 15px rgba(30,32,37,.06); padding: 30px;">
                    <!-- Logo -->
                    <tr>
                        <td align="center" style="padding-bottom: 20px;">
                            <img src="<?= base_url() ?>assets/images/logo-light.png" alt="TPC Dashboard" height="65">
                        </td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td
                            style="text-align: center; font-size: 22px; font-weight: bold; color: #6f42c1; padding-bottom: 10px;">
                            🔐 Two-Factor Authentication
                        </td>
                    </tr>

                    <!-- Intro -->
                    <tr>
                        <td style="text-align: center; font-size: 19px; color: #4c4f56; padding: 0 10px 15px;">
                            <p style="margin: 0 0 10px;">Hello <?= isset($name) ? $name : 'User' ?>,</p>
                            <p style="margin: 0;">We've received a request to log in to your TPC Dashboard account.
                                Please use the verification code below to complete the login process:</p>
                        </td>
                    </tr>

                    <!-- OTP Box -->
                    <tr>
                        <td align="center" style="padding: 18px 0;">
                            <p style="font-size: 14px; color:rgb(124, 126, 129); margin-bottom: 8px;">Your OTP code is:
                            </p>
                            <div
                                style="display: inline-block; background:rgb(245, 244, 247); padding: 15px 25px; font-size: 30px; font-weight: bold; color: #2c3e50; border-radius: 8px; letter-spacing: 5px;">
                                <?= isset($otp) ? $otp : ''; ?>
                            </div>
                            <p style="font-size: 12px; color: #878a99; margin-top: 8px;">This code will expire in 3
                                minutes.</p>
                        </td>
                    </tr>

                    <!-- About College -->
                    <tr>
                        <td
                            style="text-align: center; padding: 20px 10px 10px 10px; font-size: 15px; color: #4c4f56; line-height: 1.6;">
                            <p style="margin: 0 auto; max-width: 520px;">
                                <strong>About Thapar Polytechnic College:</strong><br>
                                Established in 1956, Thapar Polytechnic College, Patiala is one of the premier diploma
                                institutions in Punjab.
                                It offers high-quality technical education across various engineering disciplines and is
                                known for its academic excellence,
                                industry-relevant training, and strong placement support.
                            </p>
                        </td>
                    </tr>

                    <!-- Security Note -->
                    <!-- <tr>
                        <td style="text-align: center; padding: 20px; background-color: #fffafd; border-radius: 8px; box-shadow: 1px 4px 10px rgba(0, 0, 0, 0.05);">
                            <p style="color: #f14e4e; font-weight: bold; margin: 0 0 8px;">⚠️ If you didn't request this code, please ignore this email or contact support immediately.</p>
                            <p style="color: #878a99; font-size: 13px; margin: 0;">For security reasons, never share this code with anyone.</p>
                        </td>
                    </tr> -->

                    <!-- Thank You -->
                    <tr>
                        <td style="text-align: center; padding: 25px 0 15px 0; color: #0ab39c; font-size: 15px;">
                            <p style="margin: 0;">Thank you for keeping your account secure! 🚀</p>
                        </td>
                    </tr>

                    <!-- CTA Button -->
                    <tr>
                        <td align="center" style="padding-bottom: 20px;">
                        <!-- href="< ?= base_url() ?>login"     -->
                        <a href="https://management.paryagbansal131.xyz/" target="_blank"
                                style="display: inline-block; padding: 12px 25px; background-color: #0AB3A2; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 500;">Back
                                to Login</a>
                        </td>
                    </tr>

                    <!-- Footer Help -->
                    <tr>
                        <td style="text-align: center; font-size: 13px; color: #878a99; padding-top: 10px;">
                            If you're having trouble, please contact our support team.
                        </td>
                    </tr>
                </table>

                <!-- Footer Branding -->
                <div style="text-align: center; margin: 25px auto 0px auto;">
                <!-- href="mailto:support@tpcdashboard.com" -->
                    <p style="color: #878a99; font-size: 13px;">Need assistance? Email us at <a
                            href="mailto:support@tpcdashboard.com"
                            style="font-weight: 500;">support@tpcdashboard.com</a></p>
                    <p style="font-size: 13px; color: #b2b7bf; margin: 0;">&copy; 2025 TPC Dashboard.
                        Designed & Developed by Paryag</p>
                </div>
            </td>
        </tr>
    </table>
</body>

</html>


