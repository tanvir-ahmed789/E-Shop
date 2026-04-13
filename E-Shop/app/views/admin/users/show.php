<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_path('admin') ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?= base_path('admin/users') ?>">Users</a></li>
        <li class="breadcrumb-item active"><?= $user['name'] ?></li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-person-circle display-1 text-primary"></i>
                <h4 class="mt-3"><?= $user['name'] ?></h4>
                <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>"><?= ucfirst($user['role']) ?></span>
                <hr>
                <p><strong>Email:</strong> <?= $user['email'] ?></p>
                <p><strong>Phone:</strong> <?= $user['phone'] ?? 'N/A' ?></p>
                <p><strong>Joined:</strong> <?= format_date($user['created_at']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">User's Orders</h5></div>
            <div class="card-body p-0">
                <?php if (empty($orders)): ?>
                    <p class="p-3 text-muted">No orders yet.</p>
                <?php else: ?>
                    <table class="table mb-0">
                        <thead><tr><th>Order #</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                            <tr>
                                <td><?= $o['order_number'] ?></td>
                                <td><?= format_currency($o['total']) ?></td>
                                <td><span class="badge bg-<?= $o['order_status'] === 'delivered' ? 'success' : 'warning' ?>"><?= ucfirst($o['order_status']) ?></span></td>
                                <td><?= format_date($o['created_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
