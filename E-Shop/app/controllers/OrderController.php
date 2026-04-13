<?php

class OrderController extends Controller {
    
    public function index() {
        $this->requireLogin();
        
        $orders = Order::getUserOrders(user_id());
        
        $this->view('orders/index', [
            'title' => 'My Orders',
            'orders' => $orders
        ]);
    }
    
    public function show($id) {
        $this->requireLogin();
        
        $order = Order::find($id);
        
        if (!$order) {
            Session::flash('error', 'Order not found.');
            $this->redirect('/orders');
        }
        
        if (!is_admin() && $order['user_id'] !== user_id()) {
            Session::flash('error', 'Access denied.');
            $this->redirect('/orders');
        }
        
        $items = Order::getOrderItems($id);
        
        $this->view('orders/show', [
            'title' => 'Order #' . $order['order_number'],
            'order' => $order,
            'items' => $items
        ]);
    }
}
