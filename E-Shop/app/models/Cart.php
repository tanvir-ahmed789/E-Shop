<?php

class Cart extends Model {
    protected static $table = 'cart';
    
    public static function getCartItems($userId = null, $sessionId = null) {
        $db = Database::getInstance();
        
        $sql = "SELECT c.*, p.name, p.price, p.sale_price, p.image, p.stock, p.slug 
                FROM cart c 
                LEFT JOIN products p ON c.product_id = p.id 
                WHERE ";
        
        if ($userId) {
            $sql .= "c.user_id = ?";
            $params = [$userId];
        } else {
            $sql .= "c.session_id = ?";
            $params = [$sessionId];
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        
        return $db->select($sql, $params);
    }
    
    public static function addItem($userId, $productId, $quantity = 1, $sessionId = null) {
        $db = Database::getInstance();
        
        $sql = "SELECT id, quantity FROM cart WHERE product_id = ? AND ";
        if ($userId) {
            $sql .= "user_id = ?";
            $params = [$productId, $userId];
        } else {
            $sql .= "session_id = ?";
            $params = [$productId, $sessionId];
        }
        
        $existing = $db->selectOne($sql, $params);
        
        if ($existing) {
            $newQuantity = $existing['quantity'] + $quantity;
            self::update($existing['id'], ['quantity' => $newQuantity]);
            return $existing['id'];
        }
        
        $data = [
            'product_id' => $productId,
            'quantity' => $quantity
        ];
        
        if ($userId) {
            $data['user_id'] = $userId;
        } else {
            $data['session_id'] = $sessionId;
        }
        
        return self::create($data);
    }
    
    public static function updateQuantity($id, $quantity) {
        if ($quantity <= 0) {
            self::delete($id);
            return null;
        }
        
        self::update($id, ['quantity' => $quantity]);
        return $id;
    }
    
    public static function removeItem($id) {
        self::delete($id);
    }
    
    public static function clearCart($userId = null, $sessionId = null) {
        $db = Database::getInstance();
        
        if ($userId) {
            $db->delete('cart', 'user_id = ?', [$userId]);
        } else {
            $db->delete('cart', 'session_id = ?', [$sessionId]);
        }
    }
    
    public static function getCartTotal($userId = null, $sessionId = null) {
        $items = self::getCartItems($userId, $sessionId);
        $total = 0;
        
        foreach ($items as $item) {
            $price = $item['price'];
            if (isset($item['sale_price']) && $item['sale_price'] > 0) {
                $price = $item['sale_price'];
            }
            $total += $price * $item['quantity'];
        }
        
        return $total;
    }
    
    public static function getCartCount($userId = null, $sessionId = null) {
        $db = Database::getInstance();
        
        $sql = "SELECT SUM(quantity) as count FROM cart WHERE ";
        if ($userId) {
            $sql .= "user_id = ?";
            $params = [$userId];
        } else {
            $sql .= "session_id = ?";
            $params = [$sessionId];
        }
        
        $result = $db->selectOne($sql, $params);
        return $result['count'] ?? 0;
    }
    
    public static function migrateSessionToUser($sessionId, $userId) {
        $db = Database::getInstance();
        
        $sql = "SELECT * FROM cart WHERE session_id = ?";
        $sessionItems = $db->select($sql, [$sessionId]);
        
        foreach ($sessionItems as $item) {
            $sql = "SELECT id, quantity FROM cart WHERE product_id = ? AND user_id = ?";
            $existing = $db->selectOne($sql, [$item['product_id'], $userId]);
            
            if ($existing) {
                $newQuantity = $existing['quantity'] + $item['quantity'];
                self::update($existing['id'], ['quantity' => $newQuantity]);
                self::delete($item['id']);
            } else {
                self::update($item['id'], [
                    'user_id' => $userId,
                    'session_id' => null
                ]);
            }
        }
    }
}
