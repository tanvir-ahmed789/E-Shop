<?php

class AdminOrderController extends Controller {
    
    public function index() {
        $this->requireAdmin();
        
        $page = (int)($_GET['page'] ?? 1);
        $status = $_GET['status'] ?? null;
        $search = sanitize($_GET['q'] ?? '');
        
        $conditions = [];
        if ($status) {
            $conditions['order_status'] = $status;
        }
        
        if ($search) {
            $db = Database::getInstance();
            $sql = "SELECT o.*, u.name as user_name 
                    FROM orders o 
                    LEFT JOIN users u ON o.user_id = u.id 
                    WHERE o.order_number LIKE ? OR u.name LIKE ? OR o.email LIKE ?";
            $params = ["%{$search}%", "%{$search}%", "%{$search}%"];
            
            if ($status) {
                $sql .= " AND o.order_status = ?";
                $params[] = $status;
            }
            
            $sql .= " ORDER BY o.created_at DESC";
            
            $result = $db->select($sql, $params);
            
            $this->view('admin/orders/index', [
                'title' => 'Manage Orders',
                'orders' => $result,
                'status' => $status,
                'search' => $search
            ]);
        } else {
            $result = Order::paginate($page, 15, $conditions, '*, (SELECT name FROM users WHERE id = orders.user_id) as user_name', 'created_at', 'DESC');
            
            $this->view('admin/orders/index', [
                'title' => 'Manage Orders',
                'orders' => $result['items'],
                'status' => $status,
                'pagination' => [
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page']
                ]
            ]);
        }
    }
    
    public function show($id) {
        $this->requireAdmin();
        
        $order = Order::find($id);
        if (!$order) {
            Session::flash('error', 'Order not found.');
            $this->redirect('/admin/orders');
        }
        
        $items = Order::getOrderItems($id);
        
        $this->view('admin/orders/show', [
            'title' => 'Order #' . $order['order_number'],
            'order' => $order,
            'items' => $items
        ]);
    }
    
    public function updateStatus($id) {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $orderStatus = sanitize($_POST['order_status'] ?? '');
            $paymentStatus = sanitize($_POST['payment_status'] ?? '');
            
            Order::updateStatus($id, $orderStatus, $paymentStatus);
            
            Session::flash('success', 'Order status updated.');
        }
        
        $this->redirect('/admin/orders/' . $id);
    }
}
