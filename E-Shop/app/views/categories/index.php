<div class="container py-5">
    <h1 class="mb-4">All Categories</h1>
    <?php if (empty($categories)): ?>
        <div class="alert alert-info">No categories found.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($categories as $cat): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <a href="<?= base_path('categories/' . $cat['slug']) ?>" class="text-decoration-none">
                    <div class="card text-center category-card">
                        <div class="card-body">
                            <i class="bi bi-folder display-4 text-primary"></i>
                            <h5 class="mt-2"><?= $cat['name'] ?></h5>
                            <p class="text-muted small"><?= truncate($cat['description'], 50) ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
