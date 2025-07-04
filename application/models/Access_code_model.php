<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_code_model extends CI_Model {

    protected $table = 'access_codes_admin'; 

    public function __construct() {
        parent::__construct();
        $this->load->database(); 
    }

    public function get_all_access_codes() {
        $query = $this->db->get($this->table);
        return $query->result();
    }

    public function get_access_code_by_id($id) {
        $query = $this->db->get_where($this->table, ['id' => $id]);
        return $query->row();
    }

    public function get_access_code_by_code($access_code) {
        $query = $this->db->get_where($this->table, ['access_code' => $access_code]);
        return $query->row();
    }

    public function add_access_code($data) {
       
        if ($this->get_access_code_by_code($data['access_code'])) {
            return false; 
        }

        $this->db->insert($this->table, $data);
        return $this->db->insert_id(); 
    }

    public function update_access_code($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_access_code($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

}