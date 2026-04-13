<?php

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/contact', [HomeController::class, 'contact']);
$router->post('/contact', [HomeController::class, 'contact']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/profile', [AuthController::class, 'profile']);
$router->post('/profile/update', [AuthController::class, 'updateProfile']);

$router->get('/products', [ProductController::class, 'index']);
$router->get('/products/search', [ProductController::class, 'search']);
$router->get('/products/:slug', [ProductController::class, 'show']);
$router->post('/products/review', [ProductController::class, 'addReview']);

$router->get('/categories', [CategoryController::class, 'index']);
$router->get('/categories/:slug', [CategoryController::class, 'show']);

$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->get('/cart/remove/:id', [CartController::class, 'remove']);
$router->get('/cart/clear', [CartController::class, 'clear']);

$router->get('/wishlist', [WishlistController::class, 'index']);
$router->get('/wishlist/add/:productId', [WishlistController::class, 'add']);
$router->get('/wishlist/remove/:productId', [WishlistController::class, 'remove']);
$router->post('/wishlist/toggle/:productId', [WishlistController::class, 'toggle']);

$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout/process', [CheckoutController::class, 'process']);

$router->get('/orders', [OrderController::class, 'index']);
$router->get('/orders/:id', [OrderController::class, 'show']);

$router->get('/admin/login', [AdminController::class, 'login']);
$router->post('/admin/login', [AdminController::class, 'login']);
$router->get('/admin', [AdminController::class, 'dashboard']);

$router->get('/admin/products', [AdminProductController::class, 'index']);
$router->get('/admin/products/create', [AdminProductController::class, 'create']);
$router->post('/admin/products/store', [AdminProductController::class, 'store']);
$router->get('/admin/products/:id/edit', [AdminProductController::class, 'edit']);
$router->post('/admin/products/:id/update', [AdminProductController::class, 'update']);
$router->get('/admin/products/:id/delete', [AdminProductController::class, 'delete']);

$router->get('/admin/categories', [AdminCategoryController::class, 'index']);
$router->get('/admin/categories/create', [AdminCategoryController::class, 'create']);
$router->post('/admin/categories/store', [AdminCategoryController::class, 'store']);
$router->get('/admin/categories/:id/edit', [AdminCategoryController::class, 'edit']);
$router->post('/admin/categories/:id/update', [AdminCategoryController::class, 'update']);
$router->get('/admin/categories/:id/delete', [AdminCategoryController::class, 'delete']);

$router->get('/admin/orders', [AdminOrderController::class, 'index']);
$router->get('/admin/orders/:id', [AdminOrderController::class, 'show']);
$router->post('/admin/orders/:id/update-status', [AdminOrderController::class, 'updateStatus']);

$router->get('/admin/users', [AdminUserController::class, 'index']);
$router->get('/admin/users/:id', [AdminUserController::class, 'show']);
$router->post('/admin/users/:id/update-role', [AdminUserController::class, 'updateRole']);

$router->get('/admin/reviews', [AdminReviewController::class, 'index']);
$router->post('/admin/reviews/:id/status', [AdminReviewController::class, 'updateStatus']);
$router->get('/admin/reviews/:id/delete', [AdminReviewController::class, 'delete']);

$router->dispatch();
