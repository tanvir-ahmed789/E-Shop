<?php

class AdminUserController extends Controller {
    
    public function index() {
        $this->requireAdmin();
        
        $page = (int)($_GET['page'] ?? 1);
        $result = User::paginate($page, 15, [], '*', 'created_at', 'DESC');
        
        $this->view('admin/users/index', [
            'title' => 'Manage Users',
            'users' => $result['items'],
            'pagination' => [
                'current_page' => $result['current_page'],
                'last_page' => $result['last_page']
            ]
        ]);
    }
    
    public function show($id) {
        $this->requireAdmin();
        
        $user = User::find($id);
        if (!$user) {
            Session::flash('error', 'User not found.');
            $this->redirect('/admin/users');
        }
        
        $orders = Order::getUserOrders($id);
        
        $this->view('admin/users/show', [
            'title' => 'User: ' . $user['name'],
            'user' => $user,
            'orders' => $orders
        ]);
    }
    
    public function updateRole($id) {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $role = sanitize($_POST['role'] ?? '');
            
            if (in_array($role, ['user', 'admin'])) {
                User::update($id, ['role' => $role]);
                Session::flash('success', 'User role updated.');
            }
        }
        
        $this->redirect('/admin/users/' . $id);
    }
}
