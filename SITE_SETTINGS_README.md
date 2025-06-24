# Site Settings Implementation

This document explains the new site settings functionality implemented for the LMS system, including Two-Factor Authentication (2FA), SMTP settings, and backup codes.

## Database Setup

First, run the SQL queries in `site_settings_tables.sql` to create the necessary database tables:

```sql
-- Run the contents of site_settings_tables.sql in your database
```

This will create:
- `site_settings` - General site configuration
- `smtp_settings` - Email server configuration
- `two_factor_auth` - 2FA settings for users
- `backup_codes` - Backup codes for 2FA recovery

## Features Implemented

### 1. Two-Factor Authentication (2FA) - Simplified

**Functionality:**
- Simple enable/disable toggle for 2FA
- No complex setup process
- Backup codes generation and management
- Status indicators

**How to Use:**
1. Go to Site Settings in the admin panel
2. Click "Enable 2FA" to turn on two-factor authentication
3. Click "Disable 2FA" to turn it off
4. Generate backup codes for account recovery

**Files:**
- `application/models/SiteSettingsModel.php` - Core 2FA logic
- `application/views/admin/backup_codes.php` - Backup codes display

### 2. SMTP Settings

**Functionality:**
- Configure email server settings
- Test SMTP connection
- Enable/disable email functionality
- Support for TLS, SSL, and no encryption

**How to Use:**
1. Go to Site Settings → SMTP Settings
2. Enter your email server details:
   - SMTP Host (e.g., smtp.gmail.com)
   - SMTP Port (587 for TLS, 465 for SSL)
   - Username and password
   - Encryption type
   - From email and name
3. Click "Save Settings"
4. Use "Test Connection" to verify setup

**Files:**
- `application/views/admin/smtp_settings.php` - SMTP configuration page

### 3. Backup Codes

**Functionality:**
- Generate 10 backup codes for 2FA recovery
- Each code can only be used once
- Print and download functionality
- Secure storage and display

**How to Use:**
1. Enable 2FA first
2. Go to Site Settings → Generate Backup Codes
3. Save the codes securely (print, download, or copy)
4. Use codes when you can't access your authenticator app

## Controller Methods

The following methods have been added to `AdminController`:

### Site Settings
- `site_settings()` - Display main settings page
- `smtp_settings()` - Display SMTP configuration
- `update_smtp_settings()` - Save SMTP settings
- `test_smtp_connection()` - Test email connection

### Two-Factor Authentication
- `enable_two_factor()` - Enable 2FA (simple toggle)
- `disable_two_factor()` - Disable 2FA (simple toggle)
- `generate_backup_codes()` - Generate new backup codes
- `verify_two_factor_code()` - AJAX method to verify 2FA codes
- `get_two_factor_status()` - AJAX method to get 2FA status

## Model Methods

The `SiteSettingsModel` provides these key methods:

### Site Settings
- `getSetting($key, $default)` - Get a site setting
- `setSetting($key, $value, $type)` - Set a site setting
- `getAllSettings()` - Get all site settings

### SMTP Settings
- `getSmtpSettings()` - Get current SMTP configuration
- `updateSmtpSettings($data)` - Update SMTP settings
- `testSmtpConnection($smtp_data)` - Test email connection

### Two-Factor Authentication
- `getTwoFactorAuth($user_id, $user_type)` - Get 2FA settings
- `enableTwoFactorAuth($user_id, $user_type)` - Enable 2FA
- `disableTwoFactorAuth($user_id, $user_type)` - Disable 2FA
- `verifyTwoFactorCode($user_id, $user_type, $code)` - Verify 2FA code
- `generateBackupCodes($user_id, $user_type, $count, $length)` - Generate backup codes
- `isTwoFactorEnabled($user_id, $user_type)` - Check if 2FA is enabled

## Security Considerations

### Two-Factor Authentication
- Simple enable/disable functionality
- Backup codes are single-use only
- Status tracking for security monitoring

### SMTP Settings
- Passwords are stored in the database (consider encryption for production)
- Test emails are sent to verify configuration
- Supports multiple encryption methods

### General Security
- All inputs are validated and sanitized
- CSRF protection is maintained
- Session-based authentication is preserved

## Usage Examples

### Enable 2FA for an Admin
```php
// In controller
$this->SiteSettingsModel->enableTwoFactorAuth($admin_id, 'admin');
```

### Generate Backup Codes
```php
// In controller
$backup_codes = $this->SiteSettingsModel->generateBackupCodes($user_id, 'admin', 10, 8);
```

### Verify 2FA Code
```php
// In controller
$is_valid = $this->SiteSettingsModel->verifyTwoFactorCode($user_id, 'admin', $code);
```

### Update SMTP Settings
```php
// In controller
$smtp_data = [
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_username' => 'your-email@gmail.com',
    'smtp_password' => 'your-app-password',
    'smtp_encryption' => 'tls',
    'from_email' => 'noreply@yourdomain.com',
    'from_name' => 'Your Company',
    'is_active' => 1
];
$this->SiteSettingsModel->updateSmtpSettings($smtp_data);
```

## Troubleshooting

### 2FA Issues
- Check if 2FA is properly enabled in the database
- Verify backup codes are generated correctly
- Ensure proper user permissions

### SMTP Issues
- Verify SMTP credentials are correct
- Check if your email provider requires app passwords
- Ensure the correct port and encryption are used
- Test connection before saving settings

### General Issues
- Check database connection and table existence
- Verify file permissions for uploads
- Check server logs for error messages
- Ensure all required libraries are loaded

## Future Enhancements

Consider implementing these features in the future:
- SMS-based 2FA as an alternative
- Email-based 2FA recovery
- Advanced SMTP configuration (DKIM, SPF)
- Site settings management interface
- User-specific 2FA settings
- Audit logging for security events 