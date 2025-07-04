<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * RoleModel
 * Manages CRUD operations for the 'roles' table as depicted in image_4c678e.png.
 * This table is interpreted as a user-role assignment table.
 */
class RoleModel extends CI_Model { // Renamed from Role_Assignment_Model

    private $table = 'roles'; // The table from image_4c678e.png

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
    public function get_all_roles($filters = []) // Renamed from get_all_role_assignments
    {
        if (!empty($filters)) {
            $this->db->where($filters);
        }
        $query = $this->db->get($this->table);
        return $query->result();
    }

    /**
     * Get a single role assignment by its ID.
     * @param int $id The ID of the role assignment.
     * @return object|null The role assignment object or null if not found.
     */
    public function get_role_by_id($id) // Renamed from get_role_assignment_by_id
    {
        $query = $this->db->get_where($this->table, ['id' => $id]);
        return $query->row();
    }

    /**
     * Assign a role to a user.
     * @param array $data Associative array with 'user_id', 'role' (role name), 'status' (optional).
     * @return int|bool The ID of the new assignment on success, false on failure (e.g., if already assigned).
     */
    public function add_role($data) // Renamed from add_role_assignment
    {
        // Prevent duplicate assignment for the same user and role
        $this->db->where(['user_id' => $data['user_id'], 'role' => $data['role']]);
        if ($this->db->count_all_results($this->table) > 0) {
            log_message('info', 'Role "' . $data['role'] . '" already assigned to user ID ' . $data['user_id']);
            return false; // Already assigned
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
}