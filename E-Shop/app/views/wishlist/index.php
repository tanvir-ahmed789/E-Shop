<div class="container py-5">
    <h1 class="mb-4">My Wishlist</h1>
    
    <?php if (empty($wishlistItems)): ?>
        <div class="text-center py-5">
            <i class="bi bi-heart display-1 text-muted"></i>
            <h3 class="mt-3">Your wishlist is empty</h3>
            <a href="<?= base_path('products') ?>" class="btn btn-primary">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($wishlistItems as $item): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <?php if ($item['sale_price']): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
                    <?php endif; ?>
                    <img src="<?= get_image_url($item['image']) ?>" class="card-img-top" alt="<?= $item['name'] ?>">
                    <div class="card-body">
                        <h6><a href="<?= base_path('products/' . $item['slug']) ?>" class="text-decoration-none text-dark"><?= truncate($item['name'], 40) ?></a></h6>
                        <span class="fw-bold text-primary"><?= format_currency($item['sale_price'] ?? $item['price']) ?></span>
                        <p class="small <?= $item['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
                            <?= $item['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
                        </p>
                    </div>
                    <div class="card-footer d-flex gap-2">
                        <form action="<?= base_path('cart/add') ?>" method="POST" class="flex-grow-1">
                            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                            <button type="submit" class="btn btn-primary btn-sm w-100" <?= $item['stock'] <= 0 ? 'disabled' : '' ?>>Add to Cart</button>
                        </form>
                        <a href="<?= base_path('wishlist/remove/' . $item['product_id']) ?>" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
