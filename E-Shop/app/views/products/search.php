<div class="container py-5">
    <h1 class="mb-4">Search Results for "<?= htmlspecialchars($query) ?>"</h1>
    <p class="text-muted">Found <?= $pagination['total'] ?> products</p>
    
    <?php if (empty($products)): ?>
        <div class="alert alert-info">No products found matching your search.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <img src="<?= get_image_url($product['image']) ?>" class="card-img-top" alt="<?= $product['name'] ?>">
                    <div class="card-body">
                        <h6><a href="<?= base_path('products/' . $product['slug']) ?>" class="text-decoration-none text-dark"><?= truncate($product['name'], 40) ?></a></h6>
                        <span class="fw-bold text-primary"><?= format_currency($product['sale_price'] ?? $product['price']) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
