<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_path() ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_path('orders') ?>">Orders</a></li>
            <li class="breadcrumb-item active"><?= $order['order_number'] ?></li>
        </ol>
    </nav>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Order #<?= $order['order_number'] ?></h1>
        <?php
        $statusClass = match($order['order_status']) {
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary'
        };
        ?>
        <span class="badge bg-<?= $statusClass ?> fs-6"><?= ucfirst($order['order_status']) ?></span>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Order Items</h5></div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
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
                <div class="card-header"><h5 class="mb-0">Order Details</h5></div>
                <div class="card-body">
                    <p><strong>Date:</strong> <?= format_datetime($order['created_at']) ?></p>
                    <p><strong>Payment:</strong> <?= ucfirst($order['payment_method']) ?> - <?= ucfirst($order['payment_status']) ?></p>
                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Subtotal</span>
                        <span><?= format_currency($order['subtotal']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Tax</span>
                        <span><?= format_currency($order['tax']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Shipping</span>
                        <span><?= format_currency($order['shipping_cost']) ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-primary"><?= format_currency($order['total']) ?></strong>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Shipping Address</h5></div>
                <div class="card-body">
                    <p class="mb-0">
                        <?= $order['first_name'] ?> <?= $order['last_name'] ?><br>
                        <?= nl2br($order['address']) ?><br>
                        <?= $order['city'] ?>, <?= $order['postal_code'] ?><br>
                        Email: <?= $order['email'] ?><br>
                        Phone: <?= $order['phone'] ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
