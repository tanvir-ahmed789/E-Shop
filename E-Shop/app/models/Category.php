<?php

class Category extends Model {
    protected static $table = 'categories';
    
    public static function active() {
        return self::whereAll(['status' => 'active']);
    }
    
    public static function findBySlug($slug) {
        return self::where('slug', $slug);
    }
    
    public static function generateSlug($name, $excludeId = null) {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        $db = Database::getInstance();
        $sql = "SELECT id FROM categories WHERE slug = ?";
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
    
    public static function getProductsCount($categoryId) {
        return Product::count(['category_id' => $categoryId]);
    }
}
