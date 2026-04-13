<?php

class CategoryController extends Controller {
    
    public function index() {
        $categories = Category::all('*', 'name', 'ASC');
        
        $this->view('categories/index', [
            'title' => 'Categories',
            'categories' => $categories
        ]);
    }
    
    public function show($slug) {
        $category = Category::findBySlug($slug);
        
        if (!$category) {
            $this->redirect('/categories');
        }
        
        $page = (int)($_GET['page'] ?? 1);
        $result = Product::paginate($page, 12, ['category_id' => $category['id'], 'status' => 'active']);
        
        $this->view('categories/show', [
            'title' => $category['name'],
            'category' => $category,
            'products' => $result['items'],
            'pagination' => [
                'current_page' => $result['current_page'],
                'last_page' => $result['last_page'],
                'total' => $result['total']
            ]
        ]);
    }
    
    public function adminIndex() {
        $this->requireAdmin();
        
        $categories = Category::all('*', 'created_at', 'DESC');
        
        $this->view('admin/categories/index', [
            'title' => 'Manage Categories',
            'categories' => $categories
        ]);
    }
    
    public function create() {
        $this->requireAdmin();
        
        $this->view('admin/categories/create', [
            'title' => 'Add Category',
            'csrf_token' => $this->generate_csrf()
        ]);
    }
    
    public function store() {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $name = sanitize($_POST['name'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $status = $_POST['status'] ?? 'active';
            
            $validator = new Validator();
            $data = ['name' => $name, 'description' => $description];
            
            if ($validator->validate($data, ['name' => 'required|min:2|max:100'])) {
                $slug = Category::generateSlug($name);
                
                $image = null;
                if (!empty($_FILES['image']['name'])) {
                    $image = upload_image($_FILES['image'], 'categories');
                }
                
                Category::create([
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description,
                    'image' => $image,
                    'status' => $status
                ]);
                
                Session::flash('success', 'Category created successfully.');
                $this->redirect('/admin/categories');
            } else {
                $errors = $validator->errorsToArray();
                $this->view('admin/categories/create', [
                    'title' => 'Add Category',
                    'errors' => $errors,
                    'old' => $data,
                    'csrf_token' => $this->generate_csrf()
                ]);
            }
        } else {
            $this->redirect('/admin/categories/create');
        }
    }
    
    public function edit($id) {
        $this->requireAdmin();
        
        $category = Category::find($id);
        if (!$category) {
            $this->redirect('/admin/categories');
        }
        
        $this->view('admin/categories/edit', [
            'title' => 'Edit Category',
            'category' => $category,
            'csrf_token' => $this->generate_csrf()
        ]);
    }
    
    public function update($id) {
        $this->requireAdmin();
        
        $category = Category::find($id);
        if (!$category) {
            $this->redirect('/admin/categories');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $name = sanitize($_POST['name'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $status = $_POST['status'] ?? 'active';
            
            $validator = new Validator();
            $data = ['name' => $name, 'description' => $description];
            
            if ($validator->validate($data, ['name' => 'required|min:2|max:100'])) {
                $updateData = [
                    'name' => $name,
                    'description' => $description,
                    'status' => $status
                ];
                
                if (!empty($_FILES['image']['name'])) {
                    $image = upload_image($_FILES['image'], 'categories');
                    if ($image) {
                        if ($category['image']) {
                            delete_image('categories/' . $category['image']);
                        }
                        $updateData['image'] = $image;
                    }
                }
                
                Category::update($id, $updateData);
                
                Session::flash('success', 'Category updated successfully.');
                $this->redirect('/admin/categories');
            } else {
                $errors = $validator->errorsToArray();
                $this->view('admin/categories/edit', [
                    'title' => 'Edit Category',
                    'category' => array_merge($category, $data),
                    'errors' => $errors,
                    'csrf_token' => $this->generate_csrf()
                ]);
            }
        } else {
            $this->redirect('/admin/categories/' . $id . '/edit');
        }
    }
    
    public function delete($id) {
        $this->requireAdmin();
        
        $category = Category::find($id);
        if ($category) {
            if ($category['image']) {
                delete_image('categories/' . $category['image']);
            }
            Category::delete($id);
            Session::flash('success', 'Category deleted successfully.');
        }
        
        $this->redirect('/admin/categories');
    }
}
