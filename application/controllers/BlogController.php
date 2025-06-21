<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BlogController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('BlogModel');
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
    }

    public function index()
    {
        $data['blogs'] = $this->BlogModel->get_all_blogs();
        $this->load->view('admin/blog-grid', $data);
    }

    public function view($id = 1 )
    {
        $data['blog'] = $this->BlogModel->get_blog($id);
        $this->load->view('admin/blog-single', $data);
    }

    public function create()
    {
        if ($this->input->post()) {
            $data = [
                'blog_title' => $this->input->post('blog_title'),
                'upload_date' => $this->input->post('upload_date'),
                'uploaded_by' => $this->input->post('uploaded_by'),
                'about' => $this->input->post('about'),
                'requirements' => $this->input->post('requirements'),
                'category' => $this->input->post('category'),
                'comments' => $this->input->post('comments'),
                'what_you_learn' => $this->input->post('what_you_learn'),
                'meta_title' => $this->input->post('meta_title'),
                'slug' => $this->input->post('slug'),
                'meta_keywords' => $this->input->post('meta_keywords'),
                'order' => $this->input->post('order'),
                'meta_description' => $this->input->post('meta_description'),
            ];
            $this->BlogModel->insert_blog($data);
            $this->session->set_flashdata('success', 'Blog created successfully!');
            redirect('blogs_admin');
        } else {
            $this->load->view('admin/blog_form');
        }
    }

    public function edit($id)
    {
        $data['blog'] = $this->BlogModel->get_blog($id);
        if ($this->input->post()) {
            $update_data = [
                'blog_title' => $this->input->post('blog_title'),
                'upload_date' => $this->input->post('upload_date'),
                'uploaded_by' => $this->input->post('uploaded_by'),
                'about' => $this->input->post('about'),
                'requirements' => $this->input->post('requirements'),
                'category' => $this->input->post('category'),
                'comments' => $this->input->post('comments'),
                'what_you_learn' => $this->input->post('what_you_learn'),
                'meta_title' => $this->input->post('meta_title'),
                'slug' => $this->input->post('slug'),
                'meta_keywords' => $this->input->post('meta_keywords'),
                'order' => $this->input->post('order'),
                'meta_description' => $this->input->post('meta_description'),
            ];
            $this->BlogModel->update_blog($id, $update_data);
            $this->session->set_flashdata('success', 'Blog updated successfully!');
            redirect('blogs_admin');
        } else {
            $this->load->view('admin/blog_form', $data);
        }
    }

    public function delete($id)
    {
        $this->BlogModel->delete_blog($id);
        $this->session->set_flashdata('success', 'Blog deleted successfully!');
        redirect('blogs_admin');
    }
}
