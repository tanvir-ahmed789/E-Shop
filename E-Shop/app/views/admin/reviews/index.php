<h2 class="mb-4">Reviews</h2>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Product</th><th>User</th><th>Rating</th><th>Comment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($reviews as $r): ?>
                <tr>
                    <td><?= $r['product_name'] ?></td>
                    <td><?= $r['user_name'] ?></td>
                    <td>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= $r['rating'] ? '-fill' : '' ?> text-warning"></i>
                        <?php endfor; ?>
                    </td>
                    <td><?= truncate($r['comment'] ?? '', 50) ?></td>
                    <td>
                        <?php
                        $cs = match($r['status']) {
                            'approved' => 'success',
                            'pending' => 'warning',
                            'rejected' => 'danger',
                            default => 'secondary'
                        };
                        ?>
                        <span class="badge bg-<?= $cs ?>"><?= ucfirst($r['status']) ?></span>
                    </td>
                    <td><?= format_date($r['created_at']) ?></td>
                    <td>
                        <form method="POST" action="<?= base_path('admin/reviews/' . $r['id'] . '/status') ?>" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= $this->generate_csrf() ?>">
                            <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                <option value="pending" <?= $r['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= $r['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected" <?= $r['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
