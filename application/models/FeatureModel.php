<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Feature_Model
 * Manages CRUD operations for the 'features' table, which acts as the permissions list.
 */
class FeatureModel extends CI_Model {

    private $table = 'features'; 

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_features()
    {
        $query = $this->db->get($this->table);
        return $query->result();
    }

    public function get_feature_by_id($id)
    {
        $query = $this->db->get_where($this->table, ['id' => $id]);
        return $query->row();
    }

    public function get_feature_by_name($feature_name)
    {
        $query = $this->db->get_where($this->table, ['feature_name' => $feature_name]);
        return $query->row();
    }

    public function add_feature($data)
    {
        // Ensure feature_name is unique
        if ($this->get_feature_by_name($data['feature_name'])) {
            return false; // Feature with this name already exists
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_feature($id, $data)
    {
        if (isset($data['feature_name'])) {
            $existing = $this->get_feature_by_name($data['feature_name']);
            if ($existing && $existing->id != $id) {
                return false; // Duplicate name
            }
        }

        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
        return ($this->db->affected_rows() > 0);
    }

    public function delete_feature($id)
    {
        $this->db->where('id', $id);
        $this->db->delete($this->table);
        return ($this->db->affected_rows() > 0);
    }
}