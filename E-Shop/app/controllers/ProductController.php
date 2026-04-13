<?php

class ProductController extends Controller {
    
    public function index() {
        $page = (int)($_GET['page'] ?? 1);
        $categoryId = $_GET['category'] ?? null;
        $search = sanitize($_GET['q'] ?? '');
        $sort = $_GET['sort'] ?? 'latest';
        
        $perPage = 12;
        
        $conditions = ['status' => 'active'];
        if ($categoryId) {
            $conditions['category_id'] = $categoryId;
        }
        
        $orderBy = 'created_at';
        $order = 'DESC';
        
        switch ($sort) {
            case 'price_low':
                $orderBy = 'COALESCE(sale_price, price)';
                $order = 'ASC';
                break;
            case 'price_high':
                $orderBy = 'COALESCE(sale_price, price)';
                $order = 'DESC';
                break;
            case 'name':
                $orderBy = 'name';
                $order = 'ASC';
                break;
        }
        
        if ($search) {
            $result = Product::searchProducts($search, $categoryId, $page, $perPage);
        } else {
            $result = Product::paginate($page, $perPage, $conditions, '*, COALESCE(sale_price, price) as display_price', $orderBy, $order);
        }
        
        $categories = Category::active();
        
        $this->view('products/index', [
            'title' => 'Products',
            'products' => $result['items'] ?? [],
            'categories' => $categories,
            'currentCategory' => $categoryId,
            'search' => $search,
            'sort' => $sort,
            'pagination' => [
                'current_page' => $result['current_page'],
                'last_page' => $result['last_page'],
                'total' => $result['total']
            ]
        ]);
    }
    
    public function show($slug) {
        $product = Product::findBySlug($slug);
        
        if (!$product) {
            $this->redirect('/products');
        }
        
        $category = Category::find($product['category_id']);
        $relatedProducts = Product::byCategory($product['category_id'], 4);
        $reviews = Product::getReviews($product['id']);
        $avgRating = Product::getAverageRating($product['id']);
        $reviewsCount = Product::getReviewsCount($product['id']);
        
        $inWishlist = false;
        if (is_logged_in()) {
            $inWishlist = Wishlist::isInWishlist(user_id(), $product['id']);
        }
        
        $this->view('products/show', [
            'title' => $product['name'],
            'product' => $product,
            'category' => $category,
            'relatedProducts' => $relatedProducts,
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'reviewsCount' => $reviewsCount,
            'inWishlist' => $inWishlist,
            'csrf_token' => $this->generate_csrf()
        ]);
    }
    
    public function search() {
        $query = sanitize($_GET['q'] ?? '');
        $categoryId = $_GET['category'] ?? null;
        $page = (int)($_GET['page'] ?? 1);
        
        if (empty($query)) {
            $this->redirect('/products');
        }
        
        $result = Product::searchProducts($query, $categoryId, $page, 12);
        $categories = Category::active();
        
        $this->view('products/search', [
            'title' => 'Search Results',
            'query' => $query,
            'products' => $result['items'] ?? [],
            'categories' => $categories,
            'currentCategory' => $categoryId,
            'pagination' => [
                'current_page' => $result['current_page'],
                'last_page' => $result['last_page'],
                'total' => $result['total']
            ]
        ]);
    }
    
    public function addReview() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requireLogin();
            $this->validate_csrf();
            
            $productId = (int)($_POST['product_id'] ?? 0);
            $rating = (int)($_POST['rating'] ?? 0);
            $comment = sanitize($_POST['comment'] ?? '');
            
            $product = Product::find($productId);
            if (!$product) {
                Session::flash('error', 'Product not found.');
                $this->redirect('/products');
            }
            
            if ($rating < 1 || $rating > 5) {
                Session::flash('error', 'Invalid rating.');
                $this->redirect('/products/' . $product['slug']);
            }
            
            if (Review::hasUserReviewed(user_id(), $productId)) {
                Session::flash('error', 'You have already reviewed this product.');
                $this->redirect('/products/' . $product['slug']);
            }
            
            Review::add([
                'product_id' => $productId,
                'user_id' => user_id(),
                'rating' => $rating,
                'comment' => $comment
            ]);
            
            Session::flash('success', 'Thank you for your review!');
            $this->redirect('/products/' . $product['slug']);
        }
        
        $this->redirect('/products');
    }
}
