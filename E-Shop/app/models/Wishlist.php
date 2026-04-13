<?php

class Wishlist extends Model {
    protected static $table = 'wishlists';
    
    public static function add($userId, $productId) {
        $existing = self::whereAll(['user_id' => $userId, 'product_id' => $productId]);
        
        if (!empty($existing)) {
            return $existing[0]['id'];
        }
        
        return self::create([
            'user_id' => $userId,
            'product_id' => $productId
        ]);
    }
    
    public static function remove($userId, $productId) {
        $db = Database::getInstance();
        $db->delete('wishlists', 'user_id = ? AND product_id = ?', [$userId, $productId]);
    }
    
    public static function getUserWishlist($userId) {
        $db = Database::getInstance();
        $sql = "SELECT w.*, p.name, p.price, p.sale_price, p.image, p.slug, p.stock 
                FROM wishlists w 
                LEFT JOIN products p ON w.product_id = p.id 
                WHERE w.user_id = ? 
                ORDER BY w.created_at DESC";
        return $db->select($sql, [$userId]);
    }
    
    public static function isInWishlist($userId, $productId) {
        $db = Database::getInstance();
        $sql = "SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?";
        $result = $db->selectOne($sql, [$userId, $productId]);
        return $result !== false;
    }
    
    public static function getCount($userId) {
        return self::count(['user_id' => $userId]);
    }
}
