<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DocumentModel extends CI_Model
{
    private $table = 'documents';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_documents_by_teacher($teacher_id)
    {
        return $this->db->where('teacher_id', $teacher_id)->order_by('uploaded_at', 'DESC')->get($this->table)->result();
    }

    public function get_document($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function insert_document($data)
    {
        $data['uploaded_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_document($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_document($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
} 