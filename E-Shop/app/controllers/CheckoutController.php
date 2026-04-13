<?php

class CheckoutController extends Controller {
    
    public function index() {
        $items = cart_items();
        
        if (empty($items)) {
            Session::flash('error', 'Your cart is empty.');
            $this->redirect('/cart');
        }
        
        $subtotal = cart_total();
        $tax = round($subtotal * 0.18, 2);
        $shipping = $subtotal > 500 ? 0 : 50;
        $total = $subtotal + $tax + $shipping;
        
        $user = is_logged_in() ? auth_user() : null;
        
        $this->view('checkout/index', [
            'title' => 'Checkout',
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
            'user' => $user,
            'csrf_token' => $this->generate_csrf()
        ]);
    }
    
    public function process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $items = cart_items();
            if (empty($items)) {
                Session::flash('error', 'Your cart is empty.');
                $this->redirect('/cart');
            }
            
            $firstName = sanitize($_POST['first_name'] ?? '');
            $lastName = sanitize($_POST['last_name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $address = sanitize($_POST['address'] ?? '');
            $city = sanitize($_POST['city'] ?? '');
            $postalCode = sanitize($_POST['postal_code'] ?? '');
            $paymentMethod = sanitize($_POST['payment_method'] ?? 'cod');
            
            $validator = new Validator();
            $data = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'city' => $city,
                'postal_code' => $postalCode
            ];
            
            $rules = [
                'first_name' => 'required|min:2|max:50',
                'last_name' => 'required|min:2|max:50',
                'email' => 'required|email',
                'phone' => 'required|min:10|max:20',
                'address' => 'required|min:10|max:255',
                'city' => 'required|min:2|max:100',
                'postal_code' => 'required|min:3|max:20'
            ];
            
            if ($validator->validate($data, $rules)) {
                $subtotal = cart_total();
                $tax = round($subtotal * 0.18, 2);
                $shipping = $subtotal > 500 ? 0 : 50;
                $total = $subtotal + $tax + $shipping;
                
                $orderItems = [];
                foreach ($items as $item) {
                    $price = $item['price'];
                    if (isset($item['sale_price']) && $item['sale_price'] > 0) {
                        $price = $item['sale_price'];
                    }
                    $orderItems[] = [
                        'product_id' => $item['product_id'],
                        'name' => $item['name'],
                        'price' => $price,
                        'quantity' => $item['quantity']
                    ];
                }
                
                $orderData = [
                    'user_id' => user_id(),
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'city' => $city,
                    'postal_code' => $postalCode,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'shipping_cost' => $shipping,
                    'total' => $total,
                    'payment_method' => $paymentMethod
                ];
                
                try {
                    $orderId = Order::createOrder($orderData, $orderItems);
                    clear_cart();
                    
                    Session::flash('success', 'Order placed successfully! Your order number is: ORD-' . $orderId);
                    $this->redirect('/orders/' . $orderId);
                    
                } catch (Exception $e) {
                    Session::flash('error', 'Failed to place order. Please try again.');
                    $this->redirect('/checkout');
                }
                
            } else {
                $errors = $validator->errorsToArray();
                $subtotal = cart_total();
                $tax = round($subtotal * 0.18, 2);
                $shipping = $subtotal > 500 ? 0 : 50;
                
                $this->view('checkout/index', [
                    'title' => 'Checkout',
                    'items' => $items,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'shipping' => $shipping,
                    'total' => $subtotal + $tax + $shipping,
                    'errors' => $errors,
                    'old' => $data,
                    'csrf_token' => $this->generate_csrf()
                ]);
            }
        } else {
            $this->redirect('/checkout');
        }
    }
}
