<?php

class HomeController extends Controller {
    
    public function index() {
        $featuredProducts = Product::featured(8);
        $latestProducts = Product::latest(8);
        $categories = Category::active();
        
        $this->view('home/index', [
            'title' => 'Home',
            'featuredProducts' => $featuredProducts,
            'latestProducts' => $latestProducts,
            'categories' => $categories
        ]);
    }
    
    public function about() {
        $this->view('home/about', [
            'title' => 'About Us'
        ]);
    }
    
    public function contact() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $subject = sanitize($_POST['subject'] ?? '');
            $message = sanitize($_POST['message'] ?? '');
            
            Session::flash('success', 'Thank you for your message. We will get back to you soon!');
            $this->redirect('/contact');
        }
        
        $this->view('home/contact', [
            'title' => 'Contact Us',
            'csrf_token' => $this->generate_csrf()
        ]);
    }
}
