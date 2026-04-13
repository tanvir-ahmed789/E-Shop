<?php

class Product extends Model {
    protected static $table = 'products';
    
    public static function active() {
        return self::whereAll(['status' => 'active']);
    }
    
    public static function findBySlug($slug) {
        return self::where('slug', $slug);
    }
    
    public static function featured($limit = 8) {
        $db = Database::getInstance();
        $sql = "SELECT * FROM products WHERE status = 'active' AND featured = 1 ORDER BY created_at DESC LIMIT ?";
        return $db->select($sql, [$limit]);
    }
    
    public static function latest($limit = 8) {
        $db = Database::getInstance();
        $sql = "SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT ?";
        return $db->select($sql, [$limit]);
    }
    
    public static function byCategory($categoryId, $limit = null) {
        $db = Database::getInstance();
        $sql = "SELECT * FROM products WHERE category_id = ? AND status = 'active' ORDER BY created_at DESC";
        $params = [$categoryId];
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = $limit;
        }
        
        return $db->select($sql, $params);
    }
    
    public static function searchProducts($query, $categoryId = null, $page = 1, $perPage = 12) {
        $db = Database::getInstance();
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active' 
                AND (p.name LIKE ? OR p.description LIKE ?)";
        $params = ["%{$query}%", "%{$query}%"];
        
        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }
        
        $countSql = "SELECT COUNT(*) as total FROM products WHERE status = 'active' AND (name LIKE ? OR description LIKE ?)";
        $countParams = ["%{$query}%", "%{$query}%"];
        
        if ($categoryId) {
            $countSql .= " AND category_id = ?";
            $countParams[] = $categoryId;
        }
        
        $total = $db->selectOne($countSql, $countParams)['total'] ?? 0;
        
        $sql .= " ORDER BY p.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $items = $db->select($sql, $params);
        
        return [
            'items' => $items,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }
    
    public static function generateSlug($name, $excludeId = null) {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        $db = Database::getInstance();
        $sql = "SELECT id FROM products WHERE slug = ?";
        $params = [$slug];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $originalSlug = $slug;
        $counter = 1;
        
        while ($db->selectOne($sql, $params)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
            $params[0] = $slug;
        }
        
        return $slug;
    }
    
    public static function getReviews($productId) {
        $db = Database::getInstance();
        $sql = "SELECT r.*, u.name as user_name 
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.product_id = ? AND r.status = 'approved' 
                ORDER BY r.created_at DESC";
        return $db->select($sql, [$productId]);
    }
    
    public static function getAverageRating($productId) {
        $db = Database::getInstance();
        $sql = "SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = ? AND status = 'approved'";
        $result = $db->selectOne($sql, [$productId]);
        return round($result['avg_rating'] ?? 0, 1);
    }
    
    public static function getReviewsCount($productId) {
        return Review::count(['product_id' => $productId, 'status' => 'approved']);
    }
}
