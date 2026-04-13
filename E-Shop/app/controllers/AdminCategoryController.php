<?php

class AdminCategoryController extends Controller {
    
    public function index() {
        $this->requireAdmin();
        $categories = Category::all('*', 'created_at', 'DESC');
        $this->view('admin/categories/index', ['title' => 'Manage Categories', 'categories' => $categories]);
    }
    
    public function create() {
        $this->requireAdmin();
        $this->view('admin/categories/create', ['title' => 'Add Category', 'csrf_token' => $this->generate_csrf()]);
    }
    
    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            $name = sanitize($_POST['name'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $status = $_POST['status'] ?? 'active';
            
            if (empty($name)) {
                Session::flash('error', 'Category name is required.');
                $this->redirect('/admin/categories/create');
            }
            
            $slug = Category::generateSlug($name);
            $image = !empty($_FILES['image']['name']) ? upload_image($_FILES['image'], 'categories') : null;
            
            Category::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'image' => $image,
                'status' => $status
            ]);
            
            Session::flash('success', 'Category created successfully.');
            $this->redirect('/admin/categories');
        }
    }
    
    public function edit($id) {
        $this->requireAdmin();
        $category = Category::find($id);
        if (!$category) { $this->redirect('/admin/categories'); }
        $this->view('admin/categories/edit', ['title' => 'Edit Category', 'category' => $category, 'csrf_token' => $this->generate_csrf()]);
    }
    
    public function update($id) {
        $this->requireAdmin();
        $category = Category::find($id);
        if (!$category) { $this->redirect('/admin/categories'); }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            $name = sanitize($_POST['name'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $status = $_POST['status'] ?? 'active';
            
            $updateData = ['name' => $name, 'description' => $description, 'status' => $status];
            
            if (!empty($_FILES['image']['name'])) {
                $image = upload_image($_FILES['image'], 'categories');
                if ($image) {
                    if ($category['image']) { delete_image('categories/' . $category['image']); }
                    $updateData['image'] = $image;
                }
            }
            
            Category::update($id, $updateData);
            Session::flash('success', 'Category updated successfully.');
            $this->redirect('/admin/categories');
        }
    }
    
    public function delete($id) {
        $this->requireAdmin();
        $category = Category::find($id);
        if ($category) {
            if ($category['image']) { delete_image('categories/' . $category['image']); }
            Category::delete($id);
            Session::flash('success', 'Category deleted successfully.');
        }
        $this->redirect('/admin/categories');
    }
}
