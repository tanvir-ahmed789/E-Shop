<?php

class Order extends Model {
    protected static $table = 'orders';
    
    public static function generateOrderNumber() {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
    
    public static function getUserOrders($userId) {
        $db = Database::getInstance();
        $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
        return $db->select($sql, [$userId]);
    }
    
    public static function getOrderItems($orderId) {
        $db = Database::getInstance();
        $sql = "SELECT oi.*, p.image as product_image 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?";
        return $db->select($sql, [$orderId]);
    }
    
    public static function createOrder($data, $items) {
        $db = Database::getInstance();
        
        $db->beginTransaction();
        
        try {
            $orderData = [
                'order_number' => self::generateOrderNumber(),
                'user_id' => $data['user_id'] ?? null,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'],
                'subtotal' => $data['subtotal'],
                'tax' => $data['tax'] ?? 0,
                'shipping_cost' => $data['shipping_cost'] ?? 0,
                'total' => $data['total'],
                'payment_method' => $data['payment_method'] ?? 'cod',
                'payment_status' => 'pending',
                'order_status' => 'pending'
            ];
            
            if (isset($data['notes'])) {
                $orderData['notes'] = $data['notes'];
            }
            
            $orderId = self::create($orderData);
            
            foreach ($items as $item) {
                $itemData = [
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'product_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity']
                ];
                
                $db->insert('order_items', $itemData);
                
                $product = Product::find($item['product_id']);
                if ($product) {
                    $newStock = $product['stock'] - $item['quantity'];
                    Product::update($item['product_id'], ['stock' => max(0, $newStock)]);
                }
            }
            
            $db->commit();
            return $orderId;
            
        } catch (Exception $e) {
            $db->rollback();
            throw $e;
        }
    }
    
    public static function updateStatus($orderId, $orderStatus = null, $paymentStatus = null) {
        $data = [];
        
        if ($orderStatus) {
            $data['order_status'] = $orderStatus;
        }
        
        if ($paymentStatus) {
            $data['payment_status'] = $paymentStatus;
        }
        
        if (!empty($data)) {
            self::update($orderId, $data);
        }
    }
    
    public static function getRecentOrders($limit = 10) {
        $db = Database::getInstance();
        $sql = "SELECT o.*, u.name as user_name 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC LIMIT ?";
        return $db->select($sql, [$limit]);
    }
    
    public static function getSalesStats() {
        $db = Database::getInstance();
        
        $totalOrders = $db->selectOne("SELECT COUNT(*) as count FROM orders")['count'] ?? 0;
        $totalRevenue = $db->selectOne("SELECT SUM(total) as sum FROM orders WHERE payment_status = 'paid'")['sum'] ?? 0;
        $pendingOrders = $db->selectOne("SELECT COUNT(*) as count FROM orders WHERE order_status = 'pending'")['count'] ?? 0;
        
        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'pending_orders' => $pendingOrders
        ];
    }
}
