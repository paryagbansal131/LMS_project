<?php

defined('BASEPATH') or exit('No direct script access allowed');

class CourseModel extends CI_Model
{
    private $table = 'courses';
    private $table1 = 'topic';

    public function __construct()
    {
        parent::__construct();
        $this->load->database('courses');
    }

    // CREATE - Insert new course
    public function insert_course($data)
    {
        // Accepts meta_title, slug, meta_keywords, order, meta_description in $data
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
    public function count_courses_by_instructor($id)
    {
        $this->db->from($this->table);
        $this->db->where('by_instructor', $id);
        return $this->db->count_all_results();
    }

    // UPDATE - Update course
    public function update_course($id, $data)
    {
        // Accepts meta_title, slug, meta_keywords, order, meta_description in $data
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

    public function insert_topic($data)
    {
        return $this->db->insert($this->table1, $data);
    }
    public function get_topics_by_course_id($course_id)
    {
        $this->db->select('*')->from($this->table1)->where('course_id', $course_id)->order_by('topic_order', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }


    // Get single topic by ID
    public function get_topic_by_id($topic_id)
    {
        $this->db->select('*');
        $this->db->from('topic');
        $this->db->where('id', $topic_id);
        $query = $this->db->get();
        return $query->row();
    }

    public function get_next_topic_order($course_id)
    {
        $this->db->select('COUNT(*) as total');
        $this->db->from('topic');
        $this->db->where('course_id', $course_id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->total + 1;
        }
        return 1;
    }



    // Delete topic and reorder remaining topics
    public function delete_topic($topic_id)
    {
        // Get topic details before deletion
        $topic = $this->get_topic_by_id($topic_id);
        if (!$topic) {
            return false;
        }

        $course_id = $topic->course_id;
        $deleted_order = $topic->topic_order;

        // Delete the topic
        $this->db->where('id', $topic_id);
        $delete_result = $this->db->delete('topic');

        if ($delete_result) {
            // Reorder remaining topics
            $this->reorder_topics_after_deletion($course_id, $deleted_order);
            return true;
        }

        return false;
    }

    // Reorder topics after deletion
    private function reorder_topics_after_deletion($course_id, $deleted_order)
    {
        $this->db->set('topic_order', 'topic_order - 1', FALSE);
        $this->db->where('course_id', $course_id);
        $this->db->where('topic_order >', $deleted_order);
        $this->db->update('topic');
    }

    // Check if topic exists
    public function topic_exists($topic_id)
    {
        $this->db->where('id', $topic_id);
        $query = $this->db->get('topic');
        return $query->num_rows() > 0;
    }

    // chapters
    public function insert_chapter($data)
    {
        return $this->db->insert('chapters', $data);
    }

    public function get_chapters_by_topic($topic_id)
    {
        return $this->db->get_where('chapters', ['topic_id' => $topic_id])->result();
    }


    public function update_chapter($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('chapters', $data);
    }

    public function delete_chapter($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('chapters');
    }
    public function get_chapter_by_id($id)
    {
        return $this->db->get_where('chapters', ['id' => $id])->row();
    }

    /**
     * Deletes a chapter and all of its subchapters.
     */
    public function delete_chapter_and_children($id)
    {
        // First, delete all children of this chapter
        $this->db->where('parent_chapter_id', $id);
        $this->db->delete('chapters');

        // Then, delete the chapter itself
        $this->db->where('id', $id);
        return $this->db->delete('chapters');
    }

    // --- Functions for Listing and Ordering ---

    public function get_course_topic_by_chapter_id($chapter_id)
    {
        $this->db->select('c.id as chapter_id, c.name_chapter, c.topic_id, c.parent_chapter_id,');
        $this->db->select('t.id as topic_id, t.topic_name, t.course_id,');
        $this->db->select('crs.id as course_id, crs.title as course_title, crs.in_category');
        $this->db->from('chapters c');
        $this->db->join('topic t', 't.id = c.topic_id');
        $this->db->join('courses crs', 'crs.id = t.course_id');
        $this->db->where('c.id', $chapter_id);
        $query = $this->db->get();

        return $query->row();
    }

    public function get_chapters_for_listing($topic_id)
    {
        $this->db->from('chapters');
        $this->db->where('topic_id', $topic_id);
        $this->db->order_by('chapter_order', 'ASC');
        $this->db->order_by('sub_chapter_order', 'ASC');
        return $this->db->get()->result();
    }
    public function get_chapters_for_listing_by_course($course_id)
    {
        $this->db->from('chapters');
        $this->db->where('course_id', $course_id);
        $this->db->order_by('chapter_order', 'ASC');
        $this->db->order_by('sub_chapter_order', 'ASC');
        return $this->db->get()->result();
    }

    public function get_main_chapters_by_topic($topic_id)
    {
        $this->db->where('topic_id', $topic_id);
        $this->db->where('parent_chapter_id IS NULL', null, false);
        $this->db->order_by('chapter_order', 'ASC');
        return $this->db->get('chapters')->result();
    }


    public function get_next_chapter_order($topic_id)
    {
        $this->db->select_max('chapter_order', 'max_order');
        $this->db->where('topic_id', $topic_id);
        $this->db->where('parent_chapter_id IS NULL', null, false);
        $result = $this->db->get('chapters')->row();
        return ($result->max_order === null) ? 1 : $result->max_order + 1;
    }

    /**
     * Calculates the next order number for a NEW SUB chapter.
     */
    public function get_next_sub_chapter_order($parent_chapter_id)
    {
        $this->db->select_max('sub_chapter_order', 'max_order');
        $this->db->where('parent_chapter_id', $parent_chapter_id);
        $result = $this->db->get('chapters')->row();
        return ($result->max_order === null) ? 1 : $result->max_order + 1;
    }

    public function get_courses_by_status($status)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('status', $status);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Get paginated courses for admin, with optional status filter
    public function get_courses_paginated_admin($limit, $offset, $status = null)
    {
        $this->db->select('*');
        $this->db->from($this->table);
        if ($status !== null && $status !== 'all') {
            $this->db->where('status', $status);
        }
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    // // Remove any previous get_courses_paginated definition, only keep this:
    // public function get_courses_paginated($limit, $offset, $status = null)
    // {
    //     return $this->get_courses_paginated_admin($limit, $offset, $status);
    // }

    // Count all courses for admin pagination
    public function count_all_courses()
    {
        return $this->db->count_all($this->table);
    }

}