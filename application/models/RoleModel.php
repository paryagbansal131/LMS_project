<?php
defined('BASEPATH') or exit('No direct script access allowed');

class RoleModel extends CI_Model
{ // Renamed from Role_Assignment_Model

    private $table = 'roles';
    private $table1 = 'role_permissions';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all role assignments.
     * @param array $filters An associative array of filters (e.g., ['user_id' => 1, 'role' => 'admin']).
     * @return array An array of role assignment objects.
     */
    public function get_all_roles($filters = [])
    {
        if (!empty($filters)) {
            $this->db->where($filters);
        }
        $query = $this->db->get($this->table);
        return $query->result();
    }

    public function get_role_by_id($id)
    {
        $query = $this->db->get_where($this->table, ['id' => $id]);
        return $query->row();
    }

    /**
     * Assign a role to a user.
     * @param array $data Associative array with 'user_id', 'role' (role name), 'status' (optional).
     * @return int|bool The ID of the new assignment on success, false on failure (e.g., if already assigned).
     */
    public function add_role($data)
    {
        $this->db->where(['role' => $data['role']]);
        if ($this->db->count_all_results($this->table) > 0) {
            log_message('info', 'Role "' . $data['role'] . '" already assigned to user ID ' . $data['user_id']);
            return false;
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update an existing role assignment (e.g., change status).
     * @param int $id The ID of the role assignment to update.
     * @param array $data Associative array with fields to update (e.g., 'status').
     * @return bool True on success, false on failure.
     */
    public function update_role($id, $data) // Renamed from update_role_assignment
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Delete a role assignment.
     * @param int $id The ID of the role assignment to delete.
     * @return bool True on success, false on failure.
     */
    public function delete_role($id) // Renamed from delete_role_assignment
    {
        $this->db->where('id', $id);
        $this->db->delete($this->table);
        return ($this->db->affected_rows() > 0);
    }

    /**
     * Get all roles assigned to a specific user ID.
     * @param int $user_id The user's ID (from their specific table like admin.id, teachers.id, etc.)
     * @return array An array of role names (strings).
     */
    public function get_roles_for_user($user_id)
    {
        $this->db->select('role');
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'active'); // Assuming 'active' status means the role is in effect
        $query = $this->db->get($this->table);
        return array_column($query->result_array(), 'role');
    }

    public function create_role_features($data)
    {
        $this->db->insert($this->table1, $data);
        return $this->db->insert_id();
    }
    public function update_role_features($role_id, $data)
    {
        $this->db->where('role_id', $role_id);
        $this->db->update($this->table1, $data);
        return ($this->db->affected_rows() > 0);
    }
    public function delete_role_features($role_id)
    {
        $this->db->where('role_id', $role_id);
        $this->db->delete($this->table1);
        return ($this->db->affected_rows() > 0);
    }
    public function get_role_features()
    {
        $query = $this->db->get($this->table1);
        return $query->result();
    }
    public function get_features_by_roleid($role_id)
    {
        $this->db->select('features');
        $this->db->where('role_id', $role_id);
        $query = $this->db->get($this->table1);
        $row = $query->row();

        if ($row && !empty($row->features)) {
            // Convert "1,2,3" -> [1,2,3]
            return explode(',', $row->features);
        }
        return [];
    }
    public function check_role_assigned($role_id)
    {
        $this->db->where('role_id', $role_id);
        $query = $this->db->get($this->table1);
        return $query->row();
    }






}