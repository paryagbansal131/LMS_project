<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class OrderModel extends CI_Model
{
    private $table = 'orders';

    public function __construct()
    {
        parent::__construct();
    }

    public function approveOrder($order_id)
    {
        $this->db->where('id', $order_id);

        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['admin_approval'] = 1; 
        
        return $this->db->update($this->table, $data);
    }
    public function rejectOrder($order_id)
    {
        $this->db->where('id', $order_id);
        $this->db->where_in('admin_approval', [0, 1]);

        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['admin_approval'] = 2; // reject the order
        
        return $this->db->update($this->table, $data);
    }
    public function get_order_by_id($order_id)
    {
        $this->db->where('id', $order_id);
        return $this->db->get($this->table)->row();
    }
    public function get_order_by_course_id($course_id)
    {
        $this->db->where('course_id', $course_id);
        return $this->db->get($this->table)->result();
    }
    public function get_all_orders()
    {
        $this->db->where('status', '1');
        return $this->db->get($this->table)->result();
    }
    public function get_total_orders()
    {
        $this->db->where('status', '1');
        $query = $this->db->get($this->table);
        return $query->row();
    }
  
   
    public function get_pending_orderd()
    {
        $this->db->where('admin_approval', "0");
        return $this->db->get($this->table)->result();
    }
    public function get_rejected_orderd()
    {
        $this->db->where('admin_approval', "2");
        return $this->db->get($this->table)->result();
    }
    public function get_approved_orderd()
    {
        $this->db->where('admin_approval', "1");
        return $this->db->get($this->table)->result();
    }

    public function clear_cart($order_id)
    {
        $this->db->where('order_id', $order_id);
        $this->db->where('status', 0);
        return $this->db->delete($this->table);
    }
}