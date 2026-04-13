<?php

class WishlistController extends Controller {
    
    public function index() {
        $this->requireLogin();
        
        $wishlistItems = Wishlist::getUserWishlist(user_id());
        
        $this->view('wishlist/index', [
            'title' => 'My Wishlist',
            'wishlistItems' => $wishlistItems
        ]);
    }
    
    public function add($productId) {
        $this->requireLogin();
        
        $product = Product::find($productId);
        if (!$product) {
            Session::flash('error', 'Product not found.');
            $this->back();
        }
        
        Wishlist::add(user_id(), $productId);
        Session::flash('success', 'Product added to wishlist!');
        $this->redirect('/wishlist');
    }
    
    public function remove($productId) {
        $this->requireLogin();
        
        Wishlist::remove(user_id(), $productId);
        
        if (isset($_GET['ajax'])) {
            $this->json(['success' => true, 'count' => Wishlist::getCount(user_id())]);
        }
        
        Session::flash('success', 'Product removed from wishlist.');
        $this->redirect('/wishlist');
    }
    
    public function toggle($productId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requireLogin();
            
            $product = Product::find($productId);
            if (!$product) {
                $this->json(['success' => false, 'message' => 'Product not found'], 404);
            }
            
            if (Wishlist::isInWishlist(user_id(), $productId)) {
                Wishlist::remove(user_id(), $productId);
                $inWishlist = false;
            } else {
                Wishlist::add(user_id(), $productId);
                $inWishlist = true;
            }
            
            $this->json([
                'success' => true,
                'inWishlist' => $inWishlist,
                'count' => Wishlist::getCount(user_id())
            ]);
        }
        
        $this->redirect('/products');
    }
}
