<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Products</h2>
    <a href="<?= base_path('admin/products/create') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Add Product</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><img src="<?= get_image_url($product['image']) ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded"></td>
                    <td><?= $product['name'] ?></td>
                    <td><?= $product['category_id'] ?></td>
                    <td><?= format_currency($product['sale_price'] ?? $product['price']) ?></td>
                    <td><?= $product['stock'] ?></td>
                    <td><span class="badge bg-<?= $product['status'] === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($product['status']) ?></span></td>
                    <td>
                        <a href="<?= base_path('admin/products/' . $product['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="<?= base_path('admin/products/' . $product['id'] . '/delete') ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
