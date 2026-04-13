<div class="container py-5">
    <h1 class="mb-4">My Orders</h1>
    
    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <i class="bi bi-receipt display-1 text-muted"></i>
            <h3 class="mt-3">No orders yet</h3>
            <a href="<?= base_path('products') ?>" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong><?= $order['order_number'] ?></strong></td>
                        <td><?= format_date($order['created_at']) ?></td>
                        <td><?= $order['first_name'] ?> <?= $order['last_name'] ?></td>
                        <td><?= format_currency($order['total']) ?></td>
                        <td>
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
                            <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($order['order_status']) ?></span>
                        </td>
                        <td>
                            <a href="<?= base_path('orders/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
