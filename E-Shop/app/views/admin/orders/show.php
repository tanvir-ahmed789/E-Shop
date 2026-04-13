<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_path('admin') ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_path('admin/orders') ?>">Orders</a></li>
        <li class="breadcrumb-item active"><?= $order['order_number'] ?></li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Order #<?= $order['order_number'] ?></h2>
    <a href="<?= base_path('admin/orders') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Order Items</h5></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Image</th><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><img src="<?= get_image_url($item['product_image'] ?? null) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover;"></td>
                            <td><?= $item['product_name'] ?></td>
                            <td><?= format_currency($item['product_price']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= format_currency($item['subtotal']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Update Status</h5></div>
            <div class="card-body">
                <form method="POST" action="<?= base_path('admin/orders/' . $order['id'] . '/update-status') ?>">
                    <input type="hidden" name="csrf_token" value="<?= $this->generate_csrf() ?>">
                    <div class="mb-3">
                        <label class="form-label">Order Status</label>
                        <select name="order_status" class="form-select">
                            <option value="pending" <?= $order['order_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="processing" <?= $order['order_status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                            <option value="shipped" <?= $order['order_status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                            <option value="delivered" <?= $order['order_status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                            <option value="cancelled" <?= $order['order_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-select">
                            <option value="pending" <?= $order['payment_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="paid" <?= $order['payment_status'] === 'paid' ? 'selected' : '' ?>>Paid</option>
                            <option value="failed" <?= $order['payment_status'] === 'failed' ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Customer Details</h5></div>
            <div class="card-body">
                <p><strong>Name:</strong> <?= $order['first_name'] ?> <?= $order['last_name'] ?></p>
                <p><strong>Email:</strong> <?= $order['email'] ?></p>
                <p><strong>Phone:</strong> <?= $order['phone'] ?></p>
                <p><strong>Address:</strong><br><?= nl2br($order['address']) ?>, <?= $order['city'] ?> - <?= $order['postal_code'] ?></p>
                <hr>
                <div class="d-flex justify-content-between"><strong>Total:</strong><strong><?= format_currency($order['total']) ?></strong></div>
            </div>
        </div>
    </div>
</div>
