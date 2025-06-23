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
        // Accepts meta_title, slug, meta_keywords, order, meta_description in $data
        return $this->db->insert('blogs', $data);
    }

    public function update_blog($id, $data)
    {
        // Accepts meta_title, slug, meta_keywords, order, meta_description in $data
        $this->db->where('id', $id);
        return $this->db->update('blogs', $data);
    }

    public function delete_blog($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('blogs');
    }

    public function get_unapproved_comments()
    {
        return $this->db->where('status', 'unposted')->order_by('created_at', 'DESC')->get('comments')->result();
    }
    public function count_comments_by_blog_id($id)
    {
        $this->db->from('comments');
        $this->db->where('blog_id', $id);
        return $this->db->count_all_results();
    }    
    public function insert_comment($data)
    {
        return $this->db->insert('comments', $data);
    }
    public function approve_comment($id)
    {
        $this->db->where('id', $id);
        return $this->db->update('comments', ['status' => 'posted']);
    }

    public function reject_comment($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('comments');
    }

    public function get_unapproved_comments_by_blog($blog_id)
    {
        return $this->db->where('status', 'unposted')->where('blog_id', $blog_id)->order_by('created_at', 'DESC')->get('comments')->result();
    }

    public function get_unapproved_comments_by_blogs($blog_ids)
    {
        if (empty($blog_ids)) return [];
        return $this->db->where('status', 'unposted')->where_in('blog_id', $blog_ids)->order_by('created_at', 'DESC')->get('comments')->result();
    }
}
