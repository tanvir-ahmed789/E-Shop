<?php

class AdminProductController extends Controller {
    
    public function index() {
        $this->requireAdmin();
        
        $page = (int)($_GET['page'] ?? 1);
        $result = Product::paginate($page, 15);
        
        $this->view('admin/products/index', [
            'title' => 'Manage Products',
            'products' => $result['items'],
            'pagination' => [
                'current_page' => $result['current_page'],
                'last_page' => $result['last_page']
            ]
        ]);
    }
    
    public function create() {
        $this->requireAdmin();
        
        $categories = Category::all();
        
        $this->view('admin/products/create', [
            'title' => 'Add Product',
            'categories' => $categories,
            'csrf_token' => $this->generate_csrf()
        ]);
    }
    
    public function store() {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $name = sanitize($_POST['name'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $description = sanitize($_POST['description'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $salePrice = (float)($_POST['sale_price'] ?? 0);
            $stock = (int)($_POST['stock'] ?? 0);
            $status = $_POST['status'] ?? 'active';
            $featured = isset($_POST['featured']) ? 1 : 0;
            
            $validator = new Validator();
            $data = [
                'name' => $name,
                'price' => $price,
                'stock' => $stock
            ];
            
            $rules = [
                'name' => 'required|min:3|max:200',
                'price' => 'required|numeric|min_value:0',
                'stock' => 'required|numeric|min_value:0'
            ];
            
            if ($validator->validate($data, $rules) && $categoryId > 0) {
                $slug = Product::generateSlug($name);
                
                $image = null;
                if (!empty($_FILES['image']['name'])) {
                    $image = upload_image($_FILES['image'], 'products');
                }
                
                Product::create([
                    'name' => $name,
                    'slug' => $slug,
                    'category_id' => $categoryId,
                    'description' => $description,
                    'price' => $price,
                    'sale_price' => $salePrice > 0 ? $salePrice : null,
                    'image' => $image,
                    'stock' => $stock,
                    'status' => $status,
                    'featured' => $featured
                ]);
                
                Session::flash('success', 'Product created successfully.');
                $this->redirect('/admin/products');
            } else {
                $errors = $validator->errorsToArray();
                if ($categoryId <= 0) {
                    $errors['category_id'] = 'Please select a category';
                }
                
                $this->view('admin/products/create', [
                    'title' => 'Add Product',
                    'categories' => Category::all(),
                    'errors' => $errors,
                    'old' => $data,
                    'csrf_token' => $this->generate_csrf()
                ]);
            }
        } else {
            $this->redirect('/admin/products/create');
        }
    }
    
    public function edit($id) {
        $this->requireAdmin();
        
        $product = Product::find($id);
        if (!$product) {
            $this->redirect('/admin/products');
        }
        
        $categories = Category::all();
        
        $this->view('admin/products/edit', [
            'title' => 'Edit Product',
            'product' => $product,
            'categories' => $categories,
            'csrf_token' => $this->generate_csrf()
        ]);
    }
    
    public function update($id) {
        $this->requireAdmin();
        
        $product = Product::find($id);
        if (!$product) {
            $this->redirect('/admin/products');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $name = sanitize($_POST['name'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $description = sanitize($_POST['description'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $salePrice = (float)($_POST['sale_price'] ?? 0);
            $stock = (int)($_POST['stock'] ?? 0);
            $status = $_POST['status'] ?? 'active';
            $featured = isset($_POST['featured']) ? 1 : 0;
            
            $validator = new Validator();
            $data = [
                'name' => $name,
                'price' => $price,
                'stock' => $stock
            ];
            
            $rules = [
                'name' => 'required|min:3|max:200',
                'price' => 'required|numeric|min_value:0',
                'stock' => 'required|numeric|min_value:0'
            ];
            
            if ($validator->validate($data, $rules) && $categoryId > 0) {
                $updateData = [
                    'name' => $name,
                    'category_id' => $categoryId,
                    'description' => $description,
                    'price' => $price,
                    'sale_price' => $salePrice > 0 ? $salePrice : null,
                    'stock' => $stock,
                    'status' => $status,
                    'featured' => $featured
                ];
                
                if (!empty($_FILES['image']['name'])) {
                    $image = upload_image($_FILES['image'], 'products');
                    if ($image) {
                        if ($product['image']) {
                            delete_image('products/' . $product['image']);
                        }
                        $updateData['image'] = $image;
                    }
                }
                
                Product::update($id, $updateData);
                
                Session::flash('success', 'Product updated successfully.');
                $this->redirect('/admin/products');
            } else {
                $errors = $validator->errorsToArray();
                if ($categoryId <= 0) {
                    $errors['category_id'] = 'Please select a category';
                }
                
                $this->view('admin/products/edit', [
                    'title' => 'Edit Product',
                    'product' => array_merge($product, $_POST),
                    'categories' => Category::all(),
                    'errors' => $errors,
                    'csrf_token' => $this->generate_csrf()
                ]);
            }
        } else {
            $this->redirect('/admin/products/' . $id . '/edit');
        }
    }
    
    public function delete($id) {
        $this->requireAdmin();
        
        $product = Product::find($id);
        if ($product) {
            if ($product['image']) {
                delete_image('products/' . $product['image']);
            }
            Product::delete($id);
            Session::flash('success', 'Product deleted successfully.');
        }
        
        $this->redirect('/admin/products');
    }
}
