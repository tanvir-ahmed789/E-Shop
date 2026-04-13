<?php

class Review extends Model {
    protected static $table = 'reviews';
    
    public static function add($data) {
        $data['status'] = 'pending';
        return self::create($data);
    }
    
    public static function getProductReviews($productId, $approved = true) {
        $db = Database::getInstance();
        $sql = "SELECT r.*, u.name as user_name 
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.product_id = ?";
        
        if ($approved) {
            $sql .= " AND r.status = 'approved'";
        }
        
        $sql .= " ORDER BY r.created_at DESC";
        
        return $db->select($sql, [$productId]);
    }
    
    public static function hasUserReviewed($userId, $productId) {
        $db = Database::getInstance();
        $sql = "SELECT id FROM reviews WHERE user_id = ? AND product_id = ?";
        $result = $db->selectOne($sql, [$userId, $productId]);
        return $result !== false;
    }
    
    public static function updateStatus($id, $status) {
        self::update($id, ['status' => $status]);
    }
}
