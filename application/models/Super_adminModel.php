<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Super_adminModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database('super_admin');

        // $this->username = 'Admin';
        // $this->role = 'Admin Student';
        // $this->password = 'Admin';
        // $this->db->where('email', 'paryag.bansal131@gmail.com')->get('admin')->row();

    }

    public function getAllAdmins()
    {
        return $this->db->get('super_admin')->result();
    }

    public function getAdminByAdminId($admin_id)
    {
        return $this->db->where('id', $admin_id)->get('super_admin')->row();
    }

    public function getAdminByUsername($username)
    {
        return $this->db->where('username', $username)->get('super_admin')->row();
    }

    public function getAdminByEmail($email)
    {
        return $this->db->where('email', $email)->get('super_admin')->row();
    }

    public function searchAdmins($search_term)
    {
        $this->db->like('f_name', $search_term);
        $this->db->or_like('l_name', $search_term);
        $this->db->or_like('email', $search_term);
        return $this->db->get('super_admin')->result();
    }

    public function addAdmin($data)
    {
        // Validate required fields
        if (
            !isset($data['f_name']) || !isset($data['l_name']) || !isset($data['username']) ||
            !isset($data['password']) || !isset($data['email']) || !isset($data['valid_for'])
        ) {
            return FALSE;
        }

        $admin_data = [
            'admin_id' => isset($data['admin_id']) ? $data['admin_id'] : '',
            'f_name' => $data['f_name'],
            'l_name' => $data['l_name'],
            'username' => $data['username'],
            'phone' => $data['phone'] ?? '',
            'email' => $data['email']
        ];

        // Check if username or email already exists
        $existing_username = $this->getAdminByUsername($admin_data['username']);
        $existing_email = $this->getAdminByEmail($admin_data['email']);

        if ($existing_username || $existing_email) {
            return FALSE; // Username or email already exists
        }

        try {
            $this->db->insert('super_admin', $admin_data);
            if ($this->db->affected_rows() > 0) {
                $admin_id = $this->db->insert_id();

                // Generate unique code
                $code = generateReadableCode(3, 5); // Example: 8-char code

                $access_code_data = [
                    'unique_code' => $code,
                    'generated_on' => date('Y-m-d H:i:s'),
                    'duration_for_validation' => $data['valid_for'], // '1_day', '3_day', or '1_month'
                    'status' => 'active'
                ];

                $this->db->insert('super_admin', $access_code_data);

                return $admin_id;
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to add admin: ' . $e->getMessage());
        }

        return FALSE;
    }
    private function generateReadableCode($parts = 3, $length = 4)
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // Easy to read
        $code = [];

        for ($p = 0; $p < $parts; $p++) {
            $segment = '';
            for ($i = 0; $i < $length; $i++) {
                $segment .= $characters[random_int(0, strlen($characters) - 1)];
            }
            $code[] = $segment;
        }

        return implode('-', $code);
    }

    public function validate_code($user_id, $code)
    {
        // Check if code exists for user and is active
        $this->db->where('id', $user_id)
            ->where('unique_code', $code)
            ->where('status', 'active');

        $query = $this->db->get('super_admin');

        if ($query->num_rows() === 1) {
            $row = $query->row();
            $generated_on = strtotime($row->generated_on);

            // Determine expiry time based on valid_for
            switch ($row->duration_for_validation) {
                case '1_day':
                    $expiry = strtotime('+1 day', $generated_on);
                    break;
                case '3_day':
                    $expiry = strtotime('+3 days', $generated_on);
                    break;
                case '1_month':
                    $expiry = strtotime('+1 month', $generated_on);
                    break;
                default:
                    return false; // Invalid duration format
            }

            if (time() <= $expiry) {
                return true; // Code is still valid
            } else {
                // Expired, update status
                $this->db->where('id', $row->id)
                    ->update('super_admin', ['status' => 'expired']);
                return false;
            }
        }

        return false; // Code not found or inactive
    }


    public function updateAdmin($id, $data)
    {
        // Clean up data to match database schema
        $admin_data = [];

        if (isset($data['admin_id']))
            $admin_data['admin_id'] = $data['admin_id'];
        if (isset($data['f_name']))
            $admin_data['f_name'] = $data['f_name'];
        if (isset($data['l_name']))
            $admin_data['l_name'] = $data['l_name'];
        if (isset($data['username']))
            $admin_data['username'] = $data['username'];
        if (isset($data['password']) && !empty($data['password']))
            $admin_data['password'] = $data['password']; // Should be hashed
        if (isset($data['phone']))
            $admin_data['phone'] = $data['phone'];
        if (isset($data['email']))
            $admin_data['email'] = $data['email'];
        if (isset($data['department']))
            $admin_data['department'] = $data['department'];
        if (isset($data['hod_sem']))
            $admin_data['hod_sem'] = $data['hod_sem'];
        if (isset($data['joining_date']) && !empty($data['joining_date']))
            $admin_data['joining_date'] = $data['joining_date'];
        if (isset($data['dob']) && !empty($data['dob']))
            $admin_data['dob'] = $data['dob'];
        if (isset($data['designation']))
            $admin_data['designation'] = $data['designation'];
        if (isset($data['city']))
            $admin_data['city'] = $data['city'];
        if (isset($data['state']))
            $admin_data['state'] = $data['state'];
        if (isset($data['address']))
            $admin_data['address'] = $data['address'];
        if (isset($data['description']))
            $admin_data['description'] = $data['description'];
        if (isset($data['profile_image']))
            $admin_data['profile_image'] = $data['profile_image'];

        if (empty($admin_data)) {
            return FALSE; // No data to update
        }

        // Make sure we're updating the correct record
        $existing_admin = $this->getAdminByAdminId($id);
        if (!$existing_admin) {
            return FALSE; // Admin doesn't exist
        }

        $this->db->where('id', $id);
        $this->db->update('super_admin', $admin_data);

        // Return true if changes were made or if no changes were needed (row affected can be 0)
        return TRUE;
    }

    public function deleteAdmin($id)
    {
        $this->db->where('id', $id)->delete('super_admin');
        return ($this->db->affected_rows() > 0);
    }

    public function softDeleteAdmin($id)
    {
        $this->db->where('admin_id', $id);
        $data['status'] = 'inactive';
        return $this->db->update('admin',$data );
    }

    public function updateAdminPassword($admin_id, $new_password)
    {
        // First get the admin to verify the old password
        $admin = $this->db->where('id', $admin_id)->get('admin')->row();
        if (!$admin) {
            return FALSE;
        }

        // Hash the new password and update it
        $this->db->where('id', $admin_id);
        $this->db->update('super_admin', "$new_password");

        return ($this->db->affected_rows() > 0);
    }

}
