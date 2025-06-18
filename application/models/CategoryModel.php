<?php

defined('BASEPATH') or exit('No direct script access allowed');

class CategoryModel extends CI_Model
{
    private $table = 'category';

    public function __construct()
    {
        parent::__construct();

    }
    public function getAllCategories()
    {
        $this->db->select('*')->from($this->table )->order_by('category_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    public function getCategoryById($id)
    {
        $this->db->select('*')->from($this->table)->where('id', $id);
        $query = $this->db->get();
        return $query->row();
    }
    public function createCategory($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function updateCategory($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    public function deleteCategory($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
    public function getCategoryByName($name)
    {
        $this->db->select('*')->from($this->table)->where('category_name', $name);
        $query = $this->db->get();
        return $query->row();
    }
    public function getCategoryByParentId($parentId)
    {
        $this->db->select('*')->from($this->table)->where('parent_id', $parentId);
        $query = $this->db->get();
        return $query->result();
    }
    public function getCategoryCount()
    {
        $this->db->select('COUNT(*) as count')->from($this->table);
        $query = $this->db->get();
        return $query->row()->count;
    }
    public function searchCategories($keyword)
    {
        $this->db->select('*')->from($this->table)->like('category_name', $keyword)->or_like('description', $keyword);
        $query = $this->db->get();
        return $query->result();
    }
    public function getCategoryTree($parentId = 0)
    {
        $this->db->select('*')->from($this->table)->where('parent_id', $parentId)->order_by('category_name', 'ASC');
        $query = $this->db->get();
        $categories = $query->result();
        foreach ($categories as &$category) {
            $category->children = $this->getCategoryTree($category->id);
        }
        return $categories;
    }
    public function getCategoryByNameAndParentId($name, $parentId)
    {
        $this->db->select('*')->from($this->table)->where('category_name', $name)->where('parent_id', $parentId);
        $query = $this->db->get();
        return $query->row();
    }

}
