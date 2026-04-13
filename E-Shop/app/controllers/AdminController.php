<?php

class AdminController extends Controller {
    
    public function dashboard() {
        $this->requireAdmin();
        
        $stats = Order::getSalesStats();
        $recentOrders = Order::getRecentOrders(5);
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        
        $this->view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,
            'totalCategories' => $totalCategories
        ]);
    }
    
    public function login() {
        if (is_admin()) {
            $this->redirect('/admin');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = User::verifyPassword($email, $password);
            
            if ($user && $user['role'] === 'admin') {
                login_user($user);
                Session::flash('success', 'Welcome to admin panel!');
                $this->redirect('/admin');
            }
            
            Session::flash('error', 'Invalid admin credentials.');
            $this->redirect('/admin/login');
        }
        
        $this->view('admin/login', [
            'title' => 'Admin Login',
            'csrf_token' => $this->generate_csrf()
        ]);
    }
}
