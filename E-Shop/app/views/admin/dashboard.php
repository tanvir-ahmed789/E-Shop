<h2 class="mb-4">Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Total Orders</h6>
                        <h2 class="mb-0"><?= $stats['total_orders'] ?></h2>
                    </div>
                    <i class="bi bi-receipt display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Revenue</h6>
                        <h2 class="mb-0"><?= format_currency($stats['total_revenue']) ?></h2>
                    </div>
                    <i class="bi bi-currency-rupee display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Pending Orders</h6>
                        <h2 class="mb-0"><?= $stats['pending_orders'] ?></h2>
                    </div>
                    <i class="bi bi-clock-history display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Products</h6>
                        <h2 class="mb-0"><?= $totalProducts ?></h2>
                    </div>
                    <i class="bi bi-box-seam display-4 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Orders</h5>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><?= $order['order_number'] ?></td>
                            <td><?= $order['user_name'] ?? $order['email'] ?></td>
                            <td><?= format_currency($order['total']) ?></td>
                            <td><span class="badge bg-<?= $order['order_status'] === 'delivered' ? 'success' : 'warning' ?>"><?= ucfirst($order['order_status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Stats</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span>Total Categories</span>
                    <strong><?= $totalCategories ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Total Users</span>
                    <strong><?= $totalUsers ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Total Products</span>
                    <strong><?= $totalProducts ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <a href="<?= base_path('admin/products') ?>" class="text-decoration-none">
            <div class="card text-center py-4">
                <i class="bi bi-plus-circle display-4 text-primary"></i>
                <h5 class="mt-2">Add Product</h5>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-4">
        <a href="<?= base_path('admin/categories') ?>" class="text-decoration-none">
            <div class="card text-center py-4">
                <i class="bi bi-folder-plus display-4 text-success"></i>
                <h5 class="mt-2">Add Category</h5>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-4">
        <a href="<?= base_path('admin/orders') ?>" class="text-decoration-none">
            <div class="card text-center py-4">
                <i class="bi bi-receipt display-4 text-warning"></i>
                <h5 class="mt-2">View Orders</h5>
            </div>
        </a>
    </div>
</div>
