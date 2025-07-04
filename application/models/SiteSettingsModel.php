<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SiteSettingsModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    //  SITE settings
    public function getSetting($key, $default = null)
    {
        $this->db->where('setting_key', $key);
        $query = $this->db->get('site_settings');

        if ($query->num_rows() > 0) {
            $setting = $query->row();
            return $this->castSettingValue($setting->setting_value, $setting->setting_type);
        }

        return $default;
    }
    public function setSetting($key, $value, $type = 'string', $description = '')
    {
        $data = [
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_type' => $type,
            'description' => $description,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Check if setting exists
        $this->db->where('setting_key', $key);
        $exists = $this->db->get('site_settings')->num_rows() > 0;

        if ($exists) {
            $this->db->where('setting_key', $key);
            return $this->db->update('site_settings', $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('site_settings', $data);
        }
    }
    public function getAllSettings()
    {
        $query = $this->db->get('site_settings');
        $settings = [];

        foreach ($query->result() as $row) {
            $settings[$row->setting_key] = $this->castSettingValue($row->setting_value, $row->setting_type);
        }

        return $settings;
    }
    private function castSettingValue($value, $type)
    {
        switch ($type) {
            case 'integer':
                return (int) $value;
            case 'boolean':
                return (bool) $value;
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    // SMTP settings
    public function getSmtpSettings()
    {
        $query = $this->db->get('smtp_settings');
        return $query->row();
    }
    // Update SMTP settings
    public function updateSmtpSettings($data, $id = 1)
    {
        $this->db->where('id', $id);
        return $this->db->update('smtp_settings', $data);
    }
    // testing vala button SMTP
    public function testSmtpConnection($smtp_data)
    {
        $this->load->library('email');

        $config = [
            'protocol' => 'smtp',
            'smtp_host' => $smtp_data['smtp_host'],
            'smtp_port' => $smtp_data['smtp_port'],
            'smtp_user' => $smtp_data['smtp_username'],
            'smtp_pass' => $smtp_data['smtp_password'],
            'smtp_crypto' => $smtp_data['smtp_encryption'],
            'mailtype' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n"
        ];

        $this->email->initialize($config);
        $this->email->from($smtp_data['from_email'], $smtp_data['from_name']);
        $this->email->to($smtp_data['from_email']); // Send test to from email
        $this->email->subject('SMTP Test Email');
        $this->email->message('This is a test email to verify SMTP settings are working correctly.');

        return $this->email->send();
    }

    // 2 factor authetication
    public function getTwoFactorAuth($user_id, $user_type)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('user_type', $user_type);
        $query = $this->db->get('two_factor_auth');
        return $query->row();
    }
    public function enableTwoFactorAuth($user_id, $user_type)
    {
        $data = [
            'user_id' => $user_id,
            'user_type' => $user_type,
            'is_enabled' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Check if record exists
        $this->db->where('user_id', $user_id);
        $this->db->where('user_type', $user_type);
        $exists = $this->db->get('two_factor_auth')->num_rows() > 0;

        if ($exists) {
            $this->db->where('user_id', $user_id)->where('user_type', $user_type);
            return $this->db->update('two_factor_auth', $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('two_factor_auth', $data);
        }
    }
    public function disableTwoFactorAuth($user_id, $user_type)
    {
        $data = [
            'is_enabled' => 0,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->db->where('user_id', $user_id)->where('user_type', $user_type);
        return $this->db->update('two_factor_auth', $data);
    }
    public function isTwoFactorEnabled($user_id, $user_type)
    {
        $two_factor = $this->getTwoFactorAuth($user_id, $user_type);
        return $two_factor && $two_factor->is_enabled;
    }
    public function updateTwoFactorLastUsed($user_id, $user_type)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('user_type', $user_type);
        return $this->db->update('two_factor_auth', [
            'last_used' => date('Y-m-d H:i:s')
        ]);
    }

    // public function verifyTwoFactorCode($user_id, $user_type, $code)
    // {
    //     // First check if it's a backup code
    //     $this->db->where('user_id', $user_id);
    //     $this->db->where('user_type', $user_type);
    //     $this->db->where('code', $code);
    //     $this->db->where('is_used', 0);
    //     $backup_query = $this->db->get('backup_codes');

    //     if ($backup_query->num_rows() > 0) {
    //         // Mark backup code as used
    //         $backup_code = $backup_query->row();
    //         $this->db->where('id', $backup_code->id);
    //         $this->db->update('backup_codes', [
    //             'is_used' => 1,
    //             'used_at' => date('Y-m-d H:i:s')
    //         ]);
    //         return true;
    //     }

    //     $two_factor = $this->getTwoFactorAuth($user_id, $user_type);
    //     return $two_factor && $two_factor->is_enabled;
    // }



    // Backup Codes generation

    public function generateBackupCodes($user_id, $user_type, $count = 9, $length = 8)
    {
        // Delete existing unused backup codes
        $this->db->where('user_id', $user_id)->where('user_type', $user_type);
        $this->db->where('is_used', 0)->delete('backup_codes');

        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $code = $this->generateRandomCode($length);
            $codes[] = $code;

            $this->db->insert('backup_codes', [
                'user_id' => $user_id,
                'user_type' => $user_type,
                'code' => $code,
                'is_used' => 0
            ]);
        }

        return $codes;
    }
    public function getUnusedBackupCodes($user_id, $user_type)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('user_type', $user_type);
        $this->db->where('is_used', 0);
        $this->db->order_by('created_at', 'ASC');
        $query = $this->db->get('backup_codes');
        return $query->result();
    }
    private function generateRandomCode($length = 8)
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $code;
    }


    // site image settings
    public function getSiteAppearanceSettings()
    {
        $query = $this->db->get_where('site_image_settings', ['id' => 1]);
        return $query->row(); // Returns a single row object
    }

    public function updateSetting($field_name, $file_path)
    {
        $data = [
            $field_name => $file_path,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        // Check if the row exists, if not, insert (for the first time)
        if ($this->db->get_where('site_image_settings', ['id' => 1])->num_rows() > 0) {
            $this->db->where('id', 1);
            return $this->db->update('site_image_settings', $data);
        } else {
            $data['id'] = 1; // Ensure ID is 1 for the first insert
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('site_image_settings', $data);
        }
    }

    // If you chose the 'site_settings' table (key-value pairs)
    /*
    public function getSetting($key) {
        $query = $this->db->get_where('site_image_settings', ['setting_key' => $key]);
        return $query->row();
    }
    public function updateSetting($key, $value) {
        $data = [
            'setting_value' => $value,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->db->where('setting_key', $key);
        if ($this->db->update('site_image_settings', $data)) {
            return true;
        } else {
            // If it failed to update, maybe the key doesn't exist, so insert
            $data['setting_key'] = $key;
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert('site_image_settings', $data);
        }
    }
    public function getAllSettings() {
        $query = $this->db->get('site_image_settings');
        return $query->result(); // Or transform to associative array for easier access
    }
    */

}