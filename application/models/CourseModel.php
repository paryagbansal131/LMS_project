<?php

defined('BASEPATH') or exit('No direct script access allowed');

class CourseModel extends CI_Model
{
    private $table = 'courses';

    public function __construct()
    {
        parent::__construct();
        $this->load->database('courses');
    }

    // CREATE - Insert new course
    public function insert_course($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // READ - Get all courses (including inactive for admin)
    public function get_all_courses()
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get only active courses (for public listing)
    public function get_active_courses()
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get only inactive courses (for admin trash/recycle bin)
    public function get_inactive_courses()
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', 'inactive');
        $this->db->order_by('deleted_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get single course by ID
    public function get_course_by_id($id)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // READ - Get single active course by ID (for public view)
    public function get_active_course_by_id($id)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('id', $id);
        $this->db->where('status', 'active');
        $query = $this->db->get();
        return $query->row();
    }

    // READ - Get courses by category
    public function get_courses_by_category($category_id)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('in_category', $category_id);
        $this->db->where('status', 'active');
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get courses by instructor
    public function get_courses_by_instructor($instructor_id)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('by_instructor', $instructor_id);
        $this->db->where('status', 'active');
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Search courses by title or keywords
    public function search_courses($search_term)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $this->db->group_start();
        $this->db->like('title', $search_term);
        $this->db->or_like('keywords', $search_term);
        $this->db->or_like('about_course', $search_term);
        $this->db->group_end();
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get featured courses (high rating)
    public function get_featured_courses($limit = 10)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $this->db->where('rating >=', 4.0);
        $this->db->order_by('rating', 'DESC');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get latest courses
    public function get_latest_courses($limit = 10)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Get courses with pagination
    public function get_courses_paginated($limit, $start, $status = 'active')
    {
        $this->db->select('*');
        $this->db->from($this->table);
        if ($status !== 'all') {
            $this->db->where('status', $status);
        }
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result();
    }

    // READ - Count courses for pagination
    public function count_courses($status = 'active')
    {
        $this->db->from($this->table);
        if ($status !== 'all') {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results();
    }

    // UPDATE - Update course
    public function update_course($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // UPDATE - Soft delete (set status to inactive)
    public function soft_delete_course($id)
    {
        $data = array(
            'status' => 'inactive',
            'deleted_at' => date('Y-m-d H:i:s')
        );
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // UPDATE - Restore course (set status to active)
    public function restore_course($id)
    {
        $data = array(
            'status' => 'active',
            'deleted_at' => null
        );
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // DELETE - Hard delete course (permanent)
    public function delete_course($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    // UTILITY - Check if course title already exists
    public function is_title_exists($title, $exclude_id = null)
    {
        $this->db->select('id');
        $this->db->from($this->table);
        $this->db->where('title', $title);
        $this->db->where('status', 'active');

        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }

        $query = $this->db->get();
        return $query->num_rows() > 0;
    }

    // UTILITY - Get course statistics
    public function get_course_statistics()
    {
        $stats = array();

        // Total active courses
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $stats['total_active'] = $this->db->count_all_results();

        // Total inactive courses
        $this->db->from($this->table);
        $this->db->where('status', 'inactive');
        $stats['total_inactive'] = $this->db->count_all_results();

        // Total courses
        $stats['total_all'] = $stats['total_active'] + $stats['total_inactive'];

        // Average rating
        $this->db->select_avg('rating');
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $query = $this->db->get();
        $result = $query->row();
        $stats['average_rating'] = round($result->rating, 2);

        // Courses added this month
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $this->db->where('MONTH(created_at)', date('m'));
        $this->db->where('YEAR(created_at)', date('Y'));
        $stats['courses_this_month'] = $this->db->count_all_results();

        return $stats;
    }

    // UTILITY - Get courses by price range
    public function get_courses_by_price_range($min_price = 0, $max_price = null)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $this->db->where('selling_price >=', $min_price);

        if ($max_price !== null) {
            $this->db->where('selling_price <=', $max_price);
        }

        $this->db->order_by('selling_price', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // UTILITY - Get free courses
    public function get_free_courses()
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', 'active');
        $this->db->where('selling_price', 0);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // UTILITY - Bulk update status
    public function bulk_update_status($ids, $status)
    {
        $data = array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );

        if ($status === 'inactive') {
            $data['deleted_at'] = date('Y-m-d H:i:s');
        } else {
            $data['deleted_at'] = null;
        }

        $this->db->where_in('id', $ids);
        return $this->db->update($this->table, $data);
    }

    // UTILITY - Bulk hard delete
    public function bulk_delete($ids)
    {
        $this->db->where_in('id', $ids);
        return $this->db->delete($this->table);
    }
}
?>