<h2 class="mb-4">Edit Category</h2>
<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_path('admin/categories/' . $category['id'] . '/update') ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= $category['name'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= $category['description'] ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?= $category['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $category['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Category Image</label>
                        <?php if ($category['image']): ?>
                            <img src="<?= get_image_url($category['image'], 'default.png') ?>" class="img-thumbnail mb-2" style="max-height: 150px;">
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="<?= base_path('admin/categories') ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
