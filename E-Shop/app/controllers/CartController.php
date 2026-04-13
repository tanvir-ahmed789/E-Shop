<?php

class CartController extends Controller {
    
    public function index() {
        $items = cart_items();
        $total = cart_total();
        
        $this->view('cart/index', [
            'title' => 'Shopping Cart',
            'items' => $items,
            'total' => $total
        ]);
    }
    
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            $product = Product::find($productId);
            if (!$product) {
                Session::flash('error', 'Product not found.');
                $this->back();
            }
            
            if ($product['stock'] < $quantity) {
                Session::flash('error', 'Sorry, we only have ' . $product['stock'] . ' items in stock.');
                $this->back();
            }
            
            add_to_cart($productId, $quantity);
            
            if (isset($_POST['ajax'])) {
                $this->json(['success' => true, 'message' => 'Product added to cart!']);
            }
            
            Session::flash('success', 'Product added to cart!');
            
            if (isset($_POST['redirect'])) {
                $this->redirect($_POST['redirect']);
            }
            
            $this->redirect('/cart');
        }
        
        $this->redirect('/products');
    }
    
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cartId = (int)($_POST['cart_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            $db = Database::getInstance();
            $sql = "SELECT c.*, p.stock FROM cart c LEFT JOIN products p ON c.product_id = p.id WHERE c.id = ?";
            $cartItem = $db->selectOne($sql, [$cartId]);
            
            if ($cartItem) {
                if ($quantity > $cartItem['stock']) {
                    if (isset($_POST['ajax'])) {
                        $this->json(['success' => false, 'message' => 'Not enough stock available.']);
                    }
                    Session::flash('error', 'Not enough stock available.');
                    $this->redirect('/cart');
                }
                
                update_cart_item($cartId, $quantity);
                
                if (isset($_POST['ajax'])) {
                    $newTotal = cart_total();
                    $itemSubtotal = $quantity * ($cartItem['sale_price'] ?? $cartItem['price']);
                    $this->json([
                        'success' => true,
                        'subtotal' => format_currency($itemSubtotal),
                        'total' => format_currency($newTotal),
                        'count' => cart_count()
                    ]);
                }
            }
            
            $this->redirect('/cart');
        }
        
        $this->redirect('/cart');
    }
    
    public function remove($id) {
        remove_from_cart($id);
        
        if (isset($_GET['ajax'])) {
            $this->json([
                'success' => true,
                'total' => format_currency(cart_total()),
                'count' => cart_count()
            ]);
        }
        
        Session::flash('success', 'Item removed from cart.');
        $this->redirect('/cart');
    }
    
    public function clear() {
        clear_cart();
        Session::flash('success', 'Cart cleared.');
        $this->redirect('/cart');
    }
}
