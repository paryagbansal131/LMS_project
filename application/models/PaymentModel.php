<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PaymentModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }


    // --- Account Details Methods ---
    public function get_account_details()
    {
        $query = $this->db->get('account_details');
        return $query->row(); // Get the first row (assuming only one)
    }
    public function update_or_insert_account_details($data, $id = null)
    {
        if ($id) {
            $this->db->where('id', $id);
            return $this->db->update('account_details', $data);
        } else {
            return $this->db->insert('account_details', $data);
        }
    }
    public function update_or_insert_direct_transfer($data, $method = null)
    {
        if ($method) {
            $this->db->where('method', $method);
            return $this->db->update('payment_gateway', $data);
        } else {
            return $this->db->insert('payment_gateway', $data);
        }
    }



    // --- Payment Gateway Methods ---
    public function get_all_gateways()
    {
        $query = $this->db->get('payment_gateway');
        return $query->result();
    }
    public function get_gateway_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('payment_gateway');
        return $query->row();
    }
    public function add_gateway($data)
    {
        return $this->db->insert('payment_gateway', $data);
    }
    public function update_gateway($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('payment_gateway', $data);
    }
    public function delete_gateway($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('payment_gateway');
    }


    // --- API Key Methods ---
    public function get_all_api_keys()
    {
        $query = $this->db->get('api_keys');
        return $query->result();
    }
    public function get_api_key_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('api_keys');
        return $query->row();
    }
    public function add_api_key($data)
    {
        return $this->db->insert('api_keys', $data);
    }
    public function update_api_key($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('api_keys', $data);
    }
    public function delete_api_key($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('api_keys');
    }


}
