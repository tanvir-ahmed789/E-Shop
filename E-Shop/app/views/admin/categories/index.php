<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Categories</h2>
    <a href="<?= base_path('admin/categories/create') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Add Category</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr><th>Image</th><th>Name</th><th>Slug</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><img src="<?= get_image_url($cat['image'], 'default.png') ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded"></td>
                    <td><?= $cat['name'] ?></td>
                    <td><code><?= $cat['slug'] ?></code></td>
                    <td><span class="badge bg-<?= $cat['status'] === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($cat['status']) ?></span></td>
                    <td>
                        <a href="<?= base_path('admin/categories/' . $cat['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="<?= base_path('admin/categories/' . $cat['id'] . '/delete') ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
