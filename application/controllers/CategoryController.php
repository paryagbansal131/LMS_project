<!-- < ?php

defined('BASEPATH') or exit('No direct script access allowed');

class CategoryController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('CategoryModel');
    }
    public function index()
    {
        $data['categories'] = $this->CategoryModel->getAllCategories();
     
        $this->load->view('admin/category',  $data);
    }
    public function create()
    {
        $data['categories'] = $this->CategoryModel->getAllCategories(); 

        if (isset($_POST['add_category'])) {

            $data['category_name'] = $this->input->post('category_name');

            if ($this->input->post('sub_category') == 0) {
                $data = array(
                    'category_name' => $data['category_name'],
                    'parent_id' => null
                );
            } else {
                $data = array(
                    'category_name' => $data['category_name'],
                    'sub_category' => 1,
                    'parent_id' => $this->input->post('parent_id')
                );
            }

            if ($this->CategoryModel->createCategory($data)) {
                $this->session->set_flashdata('success', 'Category created successfully');
                redirect('create_category');
            } else {
                $this->session->set_flashdata('error', 'Failed to create category');
                redirect('create_category');
            }
        }
        $this->load->view('admin/category', $data);
    }
    public function update($id)
    {
        $data['category_name'] = $this->input->post('category_name');
        if ($this->input->post('sub_category') == null) {
            $data = array(
                'category_name' => $data['category_name'],
                'parent_id' => null
            );
        } else {
            $data = array(
                'category_name' => $data['category_name'],
                'sub_category' => 1,
                'parent_id' => $this->input->post('parent_id')
            );
        }
        if ($this->CategoryModel->updateCategory($id, $data)) {
            $this->session->set_flashdata('success', 'Category updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to update category');
        }
    }
    public function delete($id)
    {
        if ($this->CategoryModel->deleteCategory($id)) {
            $this->session->set_flashdata('success', 'Category deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete category');
        }
    }
    public function show($id)
    {
        $category = $this->CategoryModel->getCategoryById($id);
        if ($category) {
            echo $category;
        } else {
            $this->session->set_flashdata('error', 'Category not found');
        }
    }
    public function search()
    {
        $keyword = $this->input->get('keyword');
        $categories = $this->CategoryModel->searchCategories($keyword);
        if ($categories) {
            $this->session->set_flashdata($categories);
        } else {
            $this->session->set_flashdata('error', 'No categories found');
        }
    }
    public function getCategoryCount()
    {
        $count = $this->CategoryModel->getCategoryCount();
        return $count;
    }


} -->
    <?php
defined('BASEPATH') or exit('No direct script access allowed');

class CategoryController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('CategoryModel');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->helper('html');
    }

    public function index()
    {
        $data = array();
        
        // Get all categories
        $all_categories = $this->CategoryModel->getAllCategories();
        
        // Separate main categories and sub categories
        $data['main_categories'] = array();
        $data['sub_categories'] = array();
        
        foreach ($all_categories as $category) {
            if (empty($category->parent_id) || $category->parent_id == 0) {
                // Count sub categories for each main category
                $sub_count = $this->CategoryModel->getCategoryByParentId($category->id);
                $category->sub_count = count($sub_count);
                $data['main_categories'][] = $category;
            } else {
                // Get parent category name for sub categories
                $parent = $this->CategoryModel->getCategoryById($category->parent_id);
                $category->parent_category_name = $parent ? $parent->category_name : 'N/A';
                $data['sub_categories'][] = $category;
            }
        }
        
        $this->load->view('admin/category', $data);
    }

    public function create()
    {
        if ($this->input->post()) {
            $category_name = trim($this->input->post('category_name'));
            $sub_category = $this->input->post('sub_category');
            $parent_id = $this->input->post('parent_id');
            
            // Validation
            if (empty($category_name)) {
                $this->session->set_flashdata('error', 'Category name is required.');
                redirect('CategoryController/index');
                return;
            }
            
            // Check if category already exists
            $existing_category = $this->CategoryModel->getCategoryByName($category_name);
            if ($existing_category) {
                $this->session->set_flashdata('error', 'Category with this name already exists.');
                redirect('CategoryController/index');
                return;
            }
            
            // Prepare data
            $data = array(
                'category_name' => $category_name,
                'sub_category' => $sub_category,
                'parent_id' => !empty($parent_id) ? $parent_id : null
            );
            
            // If parent_id is provided, set sub_category to 1
            if (!empty($parent_id)) {
                $data['sub_category'] = 1;
            } else {
                $data['sub_category'] = 0;
                $data['parent_id'] = null;
            }
            
            // Insert category
            if ($this->CategoryModel->createCategory($data)) {
                $category_type = $data['sub_category'] == 1 ? 'Sub category' : 'Main category';
                $this->session->set_flashdata('success', $category_type . ' created successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to create category. Please try again.');
            }
        }
        
        redirect('CategoryController/index');
    }

    public function edit($id)
    {
        if (empty($id)) {
            $this->session->set_flashdata('error', 'Invalid category ID.');
            redirect('CategoryController/index');
            return;
        }
        
        $data = array();
        
        // Get category to edit
        $data['edit_category'] = $this->CategoryModel->getCategoryById($id);
        
        if (!$data['edit_category']) {
            $this->session->set_flashdata('error', 'Category not found.');
            redirect('CategoryController/index');
            return;
        }
        
        // Get all categories for the dropdown and display
        $all_categories = $this->CategoryModel->getAllCategories();
        
        // Separate main categories and sub categories
        $data['main_categories'] = array();
        $data['sub_categories'] = array();
        
        foreach ($all_categories as $category) {
            if (empty($category->parent_id) || $category->parent_id == 0) {
                // Don't include the category being edited in parent options
                if ($category->id != $id) {
                    $sub_count = $this->CategoryModel->getCategoryByParentId($category->id);
                    $category->sub_count = count($sub_count);
                    $data['main_categories'][] = $category;
                }
            } else {
                // Get parent category name for sub categories
                $parent = $this->CategoryModel->getCategoryById($category->parent_id);
                $category->parent_category_name = $parent ? $parent->category_name : 'N/A';
                $data['sub_categories'][] = $category;
            }
        }
        
        $this->load->view('admin/category', $data);
    }

    public function update()
    {
        if ($this->input->post()) {
            $category_id = $this->input->post('category_id');
            $category_name = trim($this->input->post('category_name'));
            $sub_category = $this->input->post('sub_category');
            $parent_id = $this->input->post('parent_id');
            
            // Validation
            if (empty($category_id) || empty($category_name)) {
                $this->session->set_flashdata('error', 'Category ID and name are required.');
                redirect('CategoryController/index');
                return;
            }
            
            // Check if category exists
            $existing_category = $this->CategoryModel->getCategoryById($category_id);
            if (!$existing_category) {
                $this->session->set_flashdata('error', 'Category not found.');
                redirect('CategoryController/index');
                return;
            }
            
            // Check if another category with same name exists (excluding current one)
            $duplicate_check = $this->CategoryModel->getCategoryByName($category_name);
            if ($duplicate_check && $duplicate_check->id != $category_id) {
                $this->session->set_flashdata('error', 'Another category with this name already exists.');
                redirect('CategoryController/index');
                return;
            }
            
            // Prepare data
            $data = array(
                'category_name' => $category_name,
                'sub_category' => $sub_category,
                'parent_id' => !empty($parent_id) ? $parent_id : null,
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // If parent_id is provided, set sub_category to 1
            if (!empty($parent_id)) {
                $data['sub_category'] = 1;
            } else {
                $data['sub_category'] = 0;
                $data['parent_id'] = null;
            }
            
            // Prevent setting self as parent
            if (!empty($parent_id) && $parent_id == $category_id) {
                $this->session->set_flashdata('error', 'Category cannot be its own parent.');
                redirect('CategoryController/index');
                return;
            }
            
            // Update category
            if ($this->CategoryModel->updateCategory($category_id, $data)) {
                $category_type = $data['sub_category'] == 1 ? 'Sub category' : 'Main category';
                $this->session->set_flashdata('success', $category_type . ' updated successfully.');
            } else {
                $this->session->set_flashdata('error', 'Failed to update category. Please try again.');
            }
        }
        
        redirect('CategoryController/index');
    }

    public function delete($id)
    {
        if (empty($id)) {
            $this->session->set_flashdata('error', 'Invalid category ID.');
            redirect('CategoryController/index');
            return;
        }
        
        // Check if category exists
        $category = $this->CategoryModel->getCategoryById($id);
        if (!$category) {
            $this->session->set_flashdata('error', 'Category not found.');
            redirect('CategoryController/index');
            return;
        }
        
        // Check if category has sub-categories
        $sub_categories = $this->CategoryModel->getCategoryByParentId($id);
        if (!empty($sub_categories)) {
            // Delete all sub-categories first
            foreach ($sub_categories as $sub_cat) {
                $this->CategoryModel->deleteCategory($sub_cat->id);
            }
        }
        
        // Delete the main category
        if ($this->CategoryModel->deleteCategory($id)) {
            $message = 'Category deleted successfully.';
            if (!empty($sub_categories)) {
                $sub_count = count($sub_categories);
                $message .= " Also deleted {$sub_count} sub-categories.";
            }
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('error', 'Failed to delete category. Please try again.');
        }
        
        redirect('CategoryController/index');
    }

    // Helper method to get categories for AJAX calls (optional)
    public function get_categories_json()
    {
        $categories = $this->CategoryModel->getAllCategories();
        
        $main_categories = array();
        $sub_categories = array();
        
        foreach ($categories as $category) {
            if (empty($category->parent_id) || $category->parent_id == 0) {
                $main_categories[] = $category;
            } else {
                $sub_categories[] = $category;
            }
        }
        
        $response = array(
            'main_categories' => $main_categories,
            'sub_categories' => $sub_categories
        );
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    // Method to get sub-categories by parent ID (for AJAX if needed)
    public function get_sub_categories($parent_id)
    {
        $sub_categories = $this->CategoryModel->getCategoryByParentId($parent_id);
        
        header('Content-Type: application/json');
        echo json_encode($sub_categories);
    }
}