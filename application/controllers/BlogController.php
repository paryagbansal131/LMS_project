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
        $data['count_comments'] = $this->BlogModel->count_comments_by_blog_id($id);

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
             // Handle featured image upload
            if (!empty($_FILES['featured_image']['name'])) {
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('featured_image')) {
                    $uploadData = $this->upload->data();
                    $data['featured_image'] = $uploadData['file_name'];
                }
            }
            // Handle learn_image_1 upload
            if (!empty($_FILES['learn_image_1']['name'])) {
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('learn_image_1')) {
                    $uploadData = $this->upload->data();
                    $data['learn_image_1'] = $uploadData['file_name'];
                }
            }
            // Handle learn_image_2 upload
            if (!empty($_FILES['learn_image_2']['name'])) {
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('learn_image_2')) {
                    $uploadData = $this->upload->data();
                    $data['learn_image_2'] = $uploadData['file_name'];
                }
            }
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
             // Handle featured image upload
            if (!empty($_FILES['featured_image']['name'])) {
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('featured_image')) {
                    $uploadData = $this->upload->data();
                    $data['featured_image'] = $uploadData['file_name'];
                }
            }
            // Handle learn_image_1 upload
            if (!empty($_FILES['learn_image_1']['name'])) {
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('learn_image_1')) {
                    $uploadData = $this->upload->data();
                    $data['learn_image_1'] = $uploadData['file_name'];
                }
            }
            // Handle learn_image_2 upload
            if (!empty($_FILES['learn_image_2']['name'])) {
                $config['upload_path'] = './uploads/thumbnails/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if ($this->upload->do_upload('learn_image_2')) {
                    $uploadData = $this->upload->data();
                    $data['learn_image_2'] = $uploadData['file_name'];
                }
            }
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

    public function comment_approval()
    {
        $blog_id = $this->input->get('blog_id');
        $admin_username = $this->session->userdata('username');
        $this->load->model('BlogModel');
        $blogs = $this->BlogModel->get_all_blogs();
        $blog_ids = [];
        foreach ($blogs as $blog) {
            // if ($blog->uploaded_by == $admin_username) {
                $blog_ids[] = $blog->id;
            // }
        }
        if ($blog_id && in_array($blog_id, $blog_ids)) {
            $comments = $this->BlogModel->get_unapproved_comments_by_blog($blog_id);
        } else {
            $comments = $this->BlogModel->get_unapproved_comments_by_blogs($blog_ids);
        }
        $data['comments'] = $comments;
        $this->load->view('admin/comment_approval', $data);
    }

    public function approve_comment($id)
    {
        if ($this->BlogModel->approve_comment($id)) {
            $this->session->set_flashdata('success', 'Comment approved successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to approve comment.');
        }
        redirect('BlogController/comment_approval');
    }

    public function reject_comment($id)
    {
        if ($this->BlogModel->reject_comment($id)) {
            $this->session->set_flashdata('success', 'Comment rejected and deleted.');
        } else {
            $this->session->set_flashdata('error', 'Failed to reject comment.');
        }
        redirect('BlogController/comment_approval');
    }
}
