<?php

class AuthController extends Controller {
    
    public function showLogin() {
        if (is_logged_in()) {
            $this->redirect('/');
        }
        
        $data = [
            'title' => 'Login',
            'csrf_token' => $this->generate_csrf()
        ];
        
        $this->view('auth/login', $data);
    }
    
    public function showRegister() {
        if (is_logged_in()) {
            $this->redirect('/');
        }
        
        $data = [
            'title' => 'Register',
            'csrf_token' => $this->generate_csrf()
        ];
        
        $this->view('auth/register', $data);
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $validator = new Validator();
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'password_confirmation' => $_POST['password_confirmation'] ?? '',
                'phone' => $_POST['phone'] ?? ''
            ];
            
            $rules = [
                'name' => 'required|min:3|max:100',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'password_confirmation' => 'required|confirmed'
            ];
            
            if ($validator->validate($data, $rules)) {
                try {
                    $userData = [
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'password' => $data['password'],
                        'phone' => $data['phone'],
                        'role' => 'user'
                    ];
                    
                    $userId = User::createUser($userData);
                    $user = User::find($userId);
                    
                    login_user($user);
                    
                    Session::flash('success', 'Registration successful! Welcome to our store.');
                    $this->redirect('/');
                    
                } catch (Exception $e) {
                    Session::flash('error', 'Registration failed. Please try again.');
                    $this->redirect('/register');
                }
            } else {
                $errors = $validator->errorsToArray();
                $this->view('auth/register', [
                    'title' => 'Register',
                    'errors' => $errors,
                    'old' => $data,
                    'csrf_token' => $this->generate_csrf()
                ]);
            }
        } else {
            $this->redirect('/register');
        }
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                Session::flash('error', 'Please fill in all fields.');
                $this->redirect('/login');
            }
            
            $user = User::verifyPassword($email, $password);
            
            if ($user) {
                login_user($user);
                
                $redirect = $_POST['redirect'] ?? '/';
                Session::flash('success', 'Welcome back, ' . $user['name'] . '!');
                $this->redirect($redirect);
            } else {
                Session::flash('error', 'Invalid email or password.');
                $this->redirect('/login');
            }
        } else {
            $this->redirect('/login');
        }
    }
    
    public function logout() {
        logout_user();
        Session::flash('success', 'You have been logged out successfully.');
        $this->redirect('/');
    }
    
    public function profile() {
        $this->requireLogin();
        
        $user = auth_user();
        $orders = Order::getUserOrders(user_id());
        
        $this->view('auth/profile', [
            'title' => 'My Profile',
            'user' => $user,
            'orders' => $orders
        ]);
    }
    
    public function updateProfile() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $validator = new Validator();
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'address' => $_POST['address'] ?? '',
                'city' => $_POST['city'] ?? '',
                'postal_code' => $_POST['postal_code'] ?? ''
            ];
            
            $rules = [
                'name' => 'required|min:3|max:100',
                'email' => 'required|email|unique:users,email,' . user_id(),
                'phone' => 'max:20'
            ];
            
            if ($validator->validate($data, $rules)) {
                User::update(user_id(), $data);
                
                $user = User::find(user_id());
                login_user($user);
                
                Session::flash('success', 'Profile updated successfully.');
                $this->redirect('/profile');
            } else {
                $errors = $validator->errorsToArray();
                $this->view('auth/profile', [
                    'title' => 'My Profile',
                    'user' => array_merge(auth_user(), $data),
                    'orders' => Order::getUserOrders(user_id()),
                    'errors' => $errors
                ]);
            }
        } else {
            $this->redirect('/profile');
        }
    }
}
