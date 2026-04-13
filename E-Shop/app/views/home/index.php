<div class="hero-section bg-primary text-white py-5 mb-4">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold">Welcome to ShopNow</h1>
        <p class="lead">Discover amazing products at unbeatable prices</p>
        <a href="<?= base_path('products') ?>" class="btn btn-light btn-lg mt-3">Shop Now <i class="bi bi-arrow-right"></i></a>
    </div>
</div>

<?php if (!empty($featuredProducts)): ?>
<section class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-star-fill text-warning"></i> Featured Products</h2>
        <a href="<?= base_path('products') ?>" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row">
        <?php foreach ($featuredProducts as $product): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card product-card h-100">
                <?php if ($product['sale_price']): ?>
                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
                <?php endif; ?>
                <img src="<?= get_image_url($product['image']) ?>" class="card-img-top" alt="<?= $product['name'] ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">
                        <a href="<?= base_path('products/' . $product['slug']) ?>" class="text-decoration-none text-dark"><?= truncate($product['name'], 40) ?></a>
                    </h5>
                    <p class="card-text text-muted small"><?= truncate($product['description'], 60) ?></p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center mb-2">
                            <?php if ($product['sale_price']): ?>
                                <span class="text-decoration-line-through text-muted me-2"><?= format_currency($product['price']) ?></span>
                                <span class="text-danger fw-bold"><?= format_currency($product['sale_price']) ?></span>
                            <?php else: ?>
                                <span class="fw-bold text-primary"><?= format_currency($product['price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <form action="<?= base_path('cart/add') ?>" method="POST">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="redirect" value="/">
                            <button type="submit" class="btn btn-primary w-100" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                                <?= $product['stock'] > 0 ? '<i class="bi bi-cart-plus"></i> Add to Cart' : 'Out of Stock' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-clock-history text-info"></i> New Arrivals</h2>
        <a href="/products?sort=latest" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row">
        <?php foreach ($latestProducts as $product): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card product-card h-100">
                <?php if ($product['sale_price']): ?>
                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
                <?php endif; ?>
                <img src="<?= get_image_url($product['image']) ?>" class="card-img-top" alt="<?= $product['name'] ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">
                        <a href="<?= base_path('products/' . $product['slug']) ?>" class="text-decoration-none text-dark"><?= truncate($product['name'], 40) ?></a>
                    </h5>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center mb-2">
                            <?php if ($product['sale_price']): ?>
                                <span class="text-decoration-line-through text-muted me-2"><?= format_currency($product['price']) ?></span>
                                <span class="text-danger fw-bold"><?= format_currency($product['sale_price']) ?></span>
                            <?php else: ?>
                                <span class="fw-bold text-primary"><?= format_currency($product['price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <form action="<?= base_path('cart/add') ?>" method="POST">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="redirect" value="/">
                            <button type="submit" class="btn btn-primary w-100" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                                <?= $product['stock'] > 0 ? '<i class="bi bi-cart-plus"></i> Add to Cart' : 'Out of Stock' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!empty($categories)): ?>
<section class="container mb-5">
    <h2 class="mb-4"><i class="bi bi-grid text-success"></i> Shop by Category</h2>
    <div class="row">
        <?php foreach ($categories as $category): ?>
        <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <a href="<?= base_path('categories/' . $category['slug']) ?>" class="text-decoration-none">
                <div class="card text-center category-card">
                    <div class="card-body">
                        <i class="bi bi-folder display-4 text-primary"></i>
                        <p class="mt-2 mb-0 fw-bold"><?= $category['name'] ?></p>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="bg-light py-5 mb-0">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <i class="bi bi-truck display-4 text-primary mb-3"></i>
                <h4>Free Shipping</h4>
                <p class="text-muted">Free delivery on orders above ₹500</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi bi-shield-check display-4 text-success mb-3"></i>
                <h4>Secure Payment</h4>
                <p class="text-muted">100% secure payment processing</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi bi-arrow-counterclockwise display-4 text-warning mb-3"></i>
                <h4>Easy Returns</h4>
                <p class="text-muted">30-day hassle-free return policy</p>
            </div>
        </div>
    </div>
</section>
