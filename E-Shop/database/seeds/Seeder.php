<?php

require_once 'C:\xampp\htdocs\project1\ecommerce\config\config.php';

class Seeder {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function run() {
        echo "Starting database seed...\n";
        
        $this->seedUsers();
        $this->seedCategories();
        $this->seedProducts();
        
        echo "Database seeded successfully!\n";
    }
    
    private function seedUsers() {
        echo "Seeding users...\n";
        
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $userPassword = password_hash('user123', PASSWORD_DEFAULT);
        
        $users = [
            ['name' => 'Admin User', 'email' => 'admin@shopnow.com', 'password' => $adminPassword, 'role' => 'admin', 'phone' => '9876543210', 'address' => '123 Admin Street, Mumbai', 'city' => 'Mumbai', 'postal_code' => '400001'],
            ['name' => 'John Doe', 'email' => 'john@example.com', 'password' => $userPassword, 'role' => 'user', 'phone' => '9876543211', 'address' => '456 User Lane, Delhi', 'city' => 'Delhi', 'postal_code' => '110001'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'password' => $userPassword, 'role' => 'user', 'phone' => '9876543212', 'address' => '789 Customer Road, Bangalore', 'city' => 'Bangalore', 'postal_code' => '560001'],
        ];
        
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role, phone, address, city, postal_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($users as $user) {
            $stmt->execute([
                $user['name'], $user['email'], $user['password'], 
                $user['role'], $user['phone'], $user['address'], 
                $user['city'], $user['postal_code']
            ]);
        }
        
        echo "Created 3 users (admin@shopnow.com/admin123, john@example.com/user123, jane@example.com/user123)\n";
    }
    
    private function seedCategories() {
        echo "Seeding categories...\n";
        
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Latest gadgets, smartphones, laptops and accessories'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashion clothing for men, women and kids'],
            ['name' => 'Home & Kitchen', 'slug' => 'home-kitchen', 'description' => 'Everything for your home and kitchen'],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Wide range of books across all genres'],
            ['name' => 'Sports & Fitness', 'slug' => 'sports-fitness', 'description' => 'Sports equipment and fitness gear'],
            ['name' => 'Beauty & Personal Care', 'slug' => 'beauty-personal-care', 'description' => 'Beauty products and personal care items'],
        ];
        
        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, description, status) VALUES (?, ?, ?, 'active')");
        
        foreach ($categories as $cat) {
            $stmt->execute([$cat['name'], $cat['slug'], $cat['description']]);
        }
        
        echo "Created 6 categories\n";
    }
    
    private function seedProducts() {
        echo "Seeding products...\n";
        
        $products = [
            ['name' => 'Smartphone Pro Max', 'slug' => 'smartphone-pro-max', 'category_id' => 1, 'description' => 'Latest flagship smartphone with amazing camera and performance. Features a stunning 6.7-inch display, triple camera setup, and all-day battery life.', 'price' => 79999, 'sale_price' => 74999, 'stock' => 50, 'featured' => 1],
            ['name' => 'Wireless Earbuds', 'slug' => 'wireless-earbuds', 'category_id' => 1, 'description' => 'Premium wireless earbuds with active noise cancellation and crystal clear sound quality.', 'price' => 4999, 'sale_price' => 3999, 'stock' => 100, 'featured' => 1],
            ['name' => 'Smart Watch Ultra', 'slug' => 'smart-watch-ultra', 'category_id' => 1, 'description' => 'Advanced smartwatch with health monitoring, GPS, and long battery life.', 'price' => 29999, 'stock' => 30, 'featured' => 1],
            ['name' => 'Laptop EliteBook', 'slug' => 'laptop-elitebook', 'category_id' => 1, 'description' => 'Powerful laptop for professionals with 16GB RAM, 512GB SSD, and 15.6-inch display.', 'price' => 89999, 'sale_price' => 79999, 'stock' => 20, 'featured' => 0],
            
            ['name' => 'Men\'s Casual T-Shirt', 'slug' => 'mens-casual-tshirt', 'category_id' => 2, 'description' => 'Comfortable cotton t-shirt perfect for casual wear. Available in multiple colors.', 'price' => 599, 'sale_price' => 449, 'stock' => 200, 'featured' => 1],
            ['name' => 'Women\'s Summer Dress', 'slug' => 'womens-summer-dress', 'category_id' => 2, 'description' => 'Beautiful floral print summer dress perfect for any occasion.', 'price' => 1499, 'stock' => 80, 'featured' => 1],
            ['name' => 'Denim Jacket', 'slug' => 'denim-jacket', 'category_id' => 2, 'description' => 'Classic denim jacket that never goes out of style.', 'price' => 1999, 'sale_price' => 1599, 'stock' => 60, 'featured' => 0],
            ['name' => 'Running Shoes Pro', 'slug' => 'running-shoes-pro', 'category_id' => 2, 'description' => 'Lightweight running shoes with superior cushioning and grip.', 'price' => 3499, 'stock' => 100, 'featured' => 1],
            
            ['name' => 'Kitchen Mixer Grinder', 'slug' => 'kitchen-mixer-grinder', 'category_id' => 3, 'description' => 'Powerful 750W mixer grinder with 3 jars for all your kitchen needs.', 'price' => 4999, 'sale_price' => 3999, 'stock' => 40, 'featured' => 1],
            ['name' => 'Smart Air Fryer', 'slug' => 'smart-air-fryer', 'category_id' => 3, 'description' => 'Oil-free air fryer with digital controls and 5.5L capacity.', 'price' => 7999, 'stock' => 35, 'featured' => 1],
            ['name' => 'Bed Sheet Set', 'slug' => 'bed-sheet-set', 'category_id' => 3, 'description' => 'Premium quality king size bed sheet set with 2 pillow covers.', 'price' => 1999, 'sale_price' => 1499, 'stock' => 75, 'featured' => 0],
            
            ['name' => 'Programming Masterclass', 'slug' => 'programming-masterclass', 'category_id' => 4, 'description' => 'Learn programming from basics to advanced concepts in this comprehensive guide.', 'price' => 599, 'stock' => 150, 'featured' => 1],
            ['name' => 'The Art of Cooking', 'slug' => 'art-of-cooking', 'category_id' => 4, 'description' => 'Master the art of cooking with recipes from around the world.', 'price' => 799, 'sale_price' => 599, 'stock' => 100, 'featured' => 0],
            
            ['name' => 'Yoga Mat Premium', 'slug' => 'yoga-mat-premium', 'category_id' => 5, 'description' => 'Non-slip yoga mat with carrying strap. Perfect for yoga and pilates.', 'price' => 999, 'stock' => 120, 'featured' => 1],
            ['name' => 'Dumbbells Set 10kg', 'slug' => 'dumbbells-set-10kg', 'category_id' => 5, 'description' => 'Adjustable dumbbells set perfect for home workouts.', 'price' => 2999, 'sale_price' => 2499, 'stock' => 50, 'featured' => 0],
            
            ['name' => 'Face Cream Moisturizer', 'slug' => 'face-cream-moisturizer', 'category_id' => 6, 'description' => 'Hydrating face cream for all skin types. Non-greasy formula.', 'price' => 499, 'sale_price' => 399, 'stock' => 200, 'featured' => 1],
            ['name' => 'Hair Serum Shine', 'slug' => 'hair-serum-shine', 'category_id' => 6, 'description' => 'Argan oil hair serum for smooth and shiny hair.', 'price' => 599, 'stock' => 150, 'featured' => 0],
        ];
        
        $stmt = $this->db->prepare("INSERT INTO products (name, slug, category_id, description, price, sale_price, stock, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, 'active', ?)");
        
        foreach ($products as $p) {
            $stmt->execute([
                $p['name'], $p['slug'], $p['category_id'], $p['description'],
                $p['price'], $p['sale_price'] ?? null, $p['stock'], $p['featured']
            ]);
        }
        
        echo "Created " . count($products) . " products\n";
    }
}

if (php_sapi_name() === 'cli' || isset($argv[0])) {
    $seeder = new Seeder();
    $seeder->run();
}
