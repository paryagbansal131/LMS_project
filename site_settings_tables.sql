-- Site Settings Tables SQL

-- Table for storing site settings
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text,
  `setting_type` enum('string','integer','boolean','json') DEFAULT 'string',
  `description` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for storing SMTP settings
CREATE TABLE IF NOT EXISTS `smtp_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_port` int(11) NOT NULL DEFAULT 587,
  `smtp_username` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL,
  `smtp_encryption` enum('tls','ssl','none') DEFAULT 'tls',
  `from_email` varchar(255) NOT NULL,
  `from_name` varchar(255) NOT NULL,
  `reply_to_email` varchar(255),
  `reply_to_name` varchar(255),
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for storing two-factor authentication settings
CREATE TABLE IF NOT EXISTS `two_factor_auth` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `user_type` enum('admin','teacher','student') NOT NULL,
  `is_enabled` tinyint(1) DEFAULT 0,
  `secret_key` varchar(255),
  `backup_codes` text,
  `qr_code` text,
  `last_used` timestamp NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_auth` (`user_id`, `user_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for storing backup codes
CREATE TABLE IF NOT EXISTS `backup_codes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `user_type` enum('admin','teacher','student') NOT NULL,
  `code` varchar(10) NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `used_at` timestamp NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_code` (`user_id`, `user_type`, `code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default SMTP settings
INSERT INTO `smtp_settings` (`smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, `smtp_encryption`, `from_email`, `from_name`, `is_active`) 
VALUES ('smtp.gmail.com', 587, '', '', 'tls', 'noreply@example.com', 'LMS System', 0);

-- Insert default site settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_type`, `description`) VALUES
('site_name', 'LMS System', 'string', 'Name of the LMS system'),
('site_description', 'Learning Management System', 'string', 'Description of the LMS system'),
('maintenance_mode', '0', 'boolean', 'Whether the site is in maintenance mode'),
('registration_enabled', '1', 'boolean', 'Whether user registration is enabled'),
('email_verification_required', '1', 'boolean', 'Whether email verification is required for new users'),
('max_file_upload_size', '5242880', 'integer', 'Maximum file upload size in bytes (5MB)'),
('allowed_file_types', 'jpg,jpeg,png,gif,pdf,doc,docx', 'string', 'Comma-separated list of allowed file types'),
('session_timeout', '7200', 'integer', 'Session timeout in seconds'),
('password_min_length', '8', 'integer', 'Minimum password length'),
('password_require_special', '1', 'boolean', 'Whether passwords require special characters'),
('two_factor_required', '0', 'boolean', 'Whether two-factor authentication is required for all users'),
('backup_codes_count', '10', 'integer', 'Number of backup codes to generate'),
('backup_code_length', '8', 'integer', 'Length of backup codes');

-- Insert default two-factor auth record for admin (user_id = 7)
INSERT INTO `two_factor_auth` (`user_id`, `user_type`, `is_enabled`) 
VALUES (7, 'admin', 0); 