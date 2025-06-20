<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BlogModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_blogs()
    {
        return $this->db->get('blogs')->result();
    }

    public function get_blog($id)
    {
        return $this->db->get_where('blogs', ['id' => $id])->row();
    }

    public function insert_blog($data)
    {
        return $this->db->insert('blogs', $data);
    }

    public function update_blog($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('blogs', $data);
    }

    public function delete_blog($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('blogs');
    }
}
