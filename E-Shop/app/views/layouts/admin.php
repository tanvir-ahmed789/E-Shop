<?php
$isAdmin = strpos($_SERVER['REQUEST_URI'], '/admin') === 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin' ?> | ShopNow Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
    <div class="d-flex">
        <nav class="sidebar bg-dark text-white p-3">
            <h4 class="mb-4"><i class="bi bi-shop"></i> Admin Panel</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= $title === 'Admin Dashboard' ? 'active' : '' ?>" href="<?= base_path('admin') ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($title ?? '', 'Product') !== false ? 'active' : '' ?>" href="<?= base_path('admin/products') ?>">
                        <i class="bi bi-box-seam"></i> Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($title ?? '', 'Category') !== false ? 'active' : '' ?>" href="<?= base_path('admin/categories') ?>">
                        <i class="bi bi-grid"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($title ?? '', 'Order') !== false ? 'active' : '' ?>" href="<?= base_path('admin/orders') ?>">
                        <i class="bi bi-receipt"></i> Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($title ?? '', 'User') !== false ? 'active' : '' ?>" href="<?= base_path('admin/users') ?>">
                        <i class="bi bi-people"></i> Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($title ?? '', 'Review') !== false ? 'active' : '' ?>" href="<?= base_path('admin/reviews') ?>">
                        <i class="bi bi-star"></i> Reviews
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link" href="<?= base_path() ?>">
                        <i class="bi bi-box-arrow-left"></i> Back to Store
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="<?= base_path('logout') ?>">
                        <i class="bi bi-power"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="content flex-grow-1">
            <nav class="navbar navbar-expand-lg navbar-light bg-light px-4">
                <span class="navbar-brand mb-0 h1"><?= $title ?? 'Admin' ?></span>
                <div class="ms-auto">
                    <span class="text-muted">Welcome, <?= auth_user()['name'] ?? 'Admin' ?></span>
                </div>
            </nav>
            
            <?php if (has_flash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <?= get_flash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (has_flash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    <?= get_flash('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="p-4">
                <?= $content ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
