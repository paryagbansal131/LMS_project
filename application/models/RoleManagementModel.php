<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * RBAC_Model
 * Handles CRUD operations for Roles, Permissions, and User-Role assignments.
 * This model assumes a normalized database structure:
 * - 'users' table (your existing user login table)
 * - 'roles' table
 * - 'permissions' table
 * - 'role_permissions' pivot table (links roles to permissions)
 * - 'user_roles' pivot table (links users to roles)
 */
class RoleManagementModel extends CI_Model {

    // Table names
    private $users_table = 'users';
    private $roles_table = 'roles';
    private $permissions_table = 'permissions';
    private $role_permissions_table = 'role_permissions';
    private $user_roles_table = 'user_roles';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // --- Role Management ---

    /**
     * Get all roles.
     * @return array An array of role objects.
     */
    public function get_all_roles()
    {
        $query = $this->db->get($this->roles_table);
        return $query->result();
    }

    /**
     * Get a single role by its ID.
     * @param int $role_id The ID of the role.
     * @return object|null The role object or null if not found.
     */
    public function get_role_by_id($role_id)
    {
        $query = $this->db->get_where($this->roles_table, ['id' => $role_id]);
        return $query->row();
    }

    /**
     * Get a single role by its name.
     * @param string $role_name The name of the role.
     * @return object|null The role object or null if not found.
     */
    public function get_role_by_name($role_name)
    {
        $query = $this->db->get_where($this->roles_table, ['role_name' => $role_name]);
        return $query->row();
    }

    /**
     * Create a new role.
     * @param array $data Associative array with 'role_name' and 'description'.
     * @return int|bool The ID of the new role on success, false on failure.
     */
    public function create_role($data)
    {
        // Ensure unique role name
        if ($this->get_role_by_name($data['role_name'])) {
            return false; // Role with this name already exists
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->roles_table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update an existing role.
     * @param int $role_id The ID of the role to update.
     * @param array $data Associative array with fields to update (e.g., 'role_name', 'description').
     * @return bool True on success, false on failure.
     */
    public function update_role($role_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $role_id);
        return $this->db->update($this->roles_table, $data);
    }

    /**
     * Delete a role.
     * @param int $role_id The ID of the role to delete.
     * @return bool True on success, false on failure.
     */
    public function delete_role($role_id)
    {
        // Optional: Implement checks here to prevent deleting roles assigned to users
        // For example:
        // $this->db->where('role_id', $role_id);
        // if ($this->db->count_all_results($this->user_roles_table) > 0) {
        //     // Role is assigned to users, perhaps return false or throw an error
        //     return false;
        // }

        $this->db->where('id', $role_id);
        return $this->db->delete($this->roles_table); // ON DELETE CASCADE in DB handles related entries in role_permissions and user_roles
    }

    // --- Permission Management ---

    /**
     * Get all permissions.
     * @return array An array of permission objects.
     */
    public function get_all_permissions()
    {
        $query = $this->db->get($this->permissions_table);
        return $query->result();
    }

    /**
     * Get a single permission by its ID.
     * @param int $permission_id The ID of the permission.
     * @return object|null The permission object or null if not found.
     */
    public function get_permission_by_id($permission_id)
    {
        $query = $this->db->get_where($this->permissions_table, ['id' => $permission_id]);
        return $query->row();
    }

    /**
     * Get a single permission by its key.
     * @param string $permission_key The key of the permission (e.g., 'user_view_all').
     * @return object|null The permission object or null if not found.
     */
    public function get_permission_by_key($permission_key)
    {
        $query = $this->db->get_where($this->permissions_table, ['permission_key' => $permission_key]);
        return $query->row();
    }

    /**
     * Create a new permission.
     * @param array $data Associative array with 'permission_key', 'description', 'category'.
     * @return int|bool The ID of the new permission on success, false on failure.
     */
    public function create_permission($data)
    {
        // Ensure unique permission key
        if ($this->get_permission_by_key($data['permission_key'])) {
            return false; // Permission with this key already exists
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->permissions_table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update an existing permission.
     * @param int $permission_id The ID of the permission to update.
     * @param array $data Associative array with fields to update.
     * @return bool True on success, false on failure.
     */
    public function update_permission($permission_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $permission_id);
        return $this->db->update($this->permissions_table, $data);
    }

    /**
     * Delete a permission.
     * @param int $permission_id The ID of the permission to delete.
     * @return bool True on success, false on failure.
     */
    public function delete_permission($permission_id)
    {
        $this->db->where('id', $permission_id);
        return $this->db->delete($this->permissions_table); // ON DELETE CASCADE in DB handles related entries in role_permissions
    }

    // --- Role-Permission Management (Linking Roles to Permissions) ---

    /**
     * Get all permissions assigned to a specific role.
     * @param int $role_id The ID of the role.
     * @return array An array of permission objects associated with the role.
     */
    public function get_role_permissions($role_id)
    {
        $this->db->select('p.*');
        $this->db->from($this->role_permissions_table . ' rp');
        $this->db->join($this->permissions_table . ' p', 'rp.permission_id = p.id');
        $this->db->where('rp.role_id', $role_id);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Assign a single permission to a role.
     * @param int $role_id The ID of the role.
     * @param int $permission_id The ID of the permission.
     * @return bool True on success, false on failure (e.g., if already assigned or invalid IDs).
     */
    public function assign_permission_to_role($role_id, $permission_id)
    {
        // Check if already assigned
        $this->db->where(['role_id' => $role_id, 'permission_id' => $permission_id]);
        if ($this->db->count_all_results($this->role_permissions_table) > 0) {
            return true; // Already assigned, consider it success
        }

        return $this->db->insert($this->role_permissions_table, ['role_id' => $role_id, 'permission_id' => $permission_id]);
    }

    /**
     * Remove a single permission from a role.
     * @param int $role_id The ID of the role.
     * @param int $permission_id The ID of the permission.
     * @return bool True on success, false on failure.
     */
    public function remove_permission_from_role($role_id, $permission_id)
    {
        $this->db->where(['role_id' => $role_id, 'permission_id' => $permission_id]);
        return $this->db->delete($this->role_permissions_table);
    }

    /**
     * Syncs permissions for a role: removes all existing and adds new ones.
     * Useful for updating role permissions via a multi-select form.
     * @param int $role_id The ID of the role.
     * @param array $permission_ids An array of permission IDs to assign to the role.
     * @return bool True on success, false on failure.
     */
    public function sync_role_permissions($role_id, $permission_ids)
    {
        $this->db->trans_start(); // Start transaction

        // 1. Remove all existing permissions for this role
        $this->db->where('role_id', $role_id);
        $this->db->delete($this->role_permissions_table);

        // 2. Insert new permissions
        if (!empty($permission_ids)) {
            $batch_data = [];
            foreach ($permission_ids as $permission_id) {
                $batch_data[] = ['role_id' => $role_id, 'permission_id' => $permission_id];
            }
            $this->db->insert_batch($this->role_permissions_table, $batch_data);
        }

        $this->db->trans_complete(); // Complete transaction

        return $this->db->trans_status();
    }

    // --- User-Role Management (Assigning Roles to Users) ---

    /**
     * Get all roles assigned to a specific user.
     * @param int $user_id The ID of the user.
     * @return array An array of role objects assigned to the user.
     */
    public function get_user_roles($user_id)
    {
        $this->db->select('r.*');
        $this->db->from($this->user_roles_table . ' ur');
        $this->db->join($this->roles_table . ' r', 'ur.role_id = r.id');
        $this->db->where('ur.user_id', $user_id);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Check if a user has a specific role.
     * @param int $user_id The ID of the user.
     * @param string|int $role_identifier Role name (string) or Role ID (int).
     * @return bool True if the user has the role, false otherwise.
     */
    public function user_has_role($user_id, $role_identifier)
    {
        $this->db->from($this->user_roles_table . ' ur');
        $this->db->where('ur.user_id', $user_id);

        if (is_numeric($role_identifier)) {
            $this->db->where('ur.role_id', $role_identifier);
        } else {
            $this->db->join($this->roles_table . ' r', 'ur.role_id = r.id');
            $this->db->where('r.role_name', $role_identifier);
        }
        return $this->db->count_all_results() > 0;
    }

    /**
     * Assign a single role to a user.
     * @param int $user_id The ID of the user.
     * @param int $role_id The ID of the role.
     * @return bool True on success, false on failure.
     */
    public function assign_role_to_user($user_id, $role_id)
    {
        // Check if already assigned
        $this->db->where(['user_id' => $user_id, 'role_id' => $role_id]);
        if ($this->db->count_all_results($this->user_roles_table) > 0) {
            return true; // Already assigned, consider it success
        }

        return $this->db->insert($this->user_roles_table, ['user_id' => $user_id, 'role_id' => $role_id]);
    }

    /**
     * Remove a single role from a user.
     * @param int $user_id The ID of the user.
     * @param int $role_id The ID of the role.
     * @return bool True on success, false on failure.
     */
    public function remove_role_from_user($user_id, $role_id)
    {
        $this->db->where(['user_id' => $user_id, 'role_id' => $role_id]);
        return $this->db->delete($this->user_roles_table);
    }

    /**
     * Syncs roles for a user: removes all existing and adds new ones.
     * Useful for updating user roles via a multi-select form.
     * @param int $user_id The ID of the user.
     * @param array $role_ids An array of role IDs to assign to the user.
     * @return bool True on success, false on failure.
     */
    public function sync_user_roles($user_id, $role_ids)
    {
        $this->db->trans_start(); // Start transaction

        // 1. Remove all existing roles for this user
        $this->db->where('user_id', $user_id);
        $this->db->delete($this->user_roles_table);

        // 2. Insert new roles
        if (!empty($role_ids)) {
            $batch_data = [];
            foreach ($role_ids as $role_id) {
                $batch_data[] = ['user_id' => $user_id, 'role_id' => $role_id];
            }
            $this->db->insert_batch($this->user_roles_table, $batch_data);
        }

        $this->db->trans_complete(); // Complete transaction

        return $this->db->trans_status();
    }

    // --- Access Control / Authorization Helper ---

    /**
     * Get all unique permissions for a given user.
     * This method fetches all roles a user has, then all permissions for those roles.
     * @param int $user_id The ID of the user.
     * @return array An array of unique permission keys (strings) the user possesses.
     */
    public function get_user_all_permissions($user_id)
    {
        $this->db->select('DISTINCT p.permission_key');
        $this->db->from($this->users_table . ' u');
        $this->db->join($this->user_roles_table . ' ur', 'u.id = ur.user_id');
        $this->db->join($this->role_permissions_table . ' rp', 'ur.role_id = rp.role_id');
        $this->db->join($this->permissions_table . ' p', 'rp.permission_id = p.id');
        $this->db->where('u.id', $user_id);
        $query = $this->db->get();

        $permissions = [];
        foreach ($query->result() as $row) {
            $permissions[] = $row->permission_key;
        }
        return $permissions;
    }

}