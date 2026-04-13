<?php

class Controller {
    protected function view($view, $data = [], $layout = 'main') {
        extract($data);
        
        $viewFile = VIEWS_PATH . $view . '.php';
        
        if (!file_exists($viewFile)) {
            die("View file not found: " . $view);
        }
        
        if ($layout) {
            $content = $this->captureView($view, $data);
            extract($data);
            include VIEWS_PATH . 'layouts/' . $layout . '.php';
        } else {
            include $viewFile;
        }
    }
    
    protected function captureView($view, $data) {
        extract($data);
        
        ob_start();
        include VIEWS_PATH . $view . '.php';
        return ob_get_clean();
    }
    
    protected function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit();
    }
    
    protected function back() {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
    
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
    
    protected function validate_csrf() {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== Session::get('csrf_token')) {
            die('CSRF token validation failed');
        }
    }
    
    protected function generate_csrf() {
        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return Session::get('csrf_token');
    }
    
    protected function old($field, $default = '') {
        return $_POST[$field] ?? $default;
    }
    
    protected function isAdmin() {
        return Session::getUserRole() === 'admin';
    }
    
    protected function requireLogin() {
        if (!Session::isLoggedIn()) {
            Session::flash('error', 'Please login to access this page');
            $this->redirect('/login');
        }
    }
    
    protected function requireAdmin() {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            Session::flash('error', 'Access denied. Admin privileges required');
            $this->redirect('/');
        }
    }
}
