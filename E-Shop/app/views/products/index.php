<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4"><?= $title ?></h1>
            
            <div class="row mb-4">
                <div class="col-md-3">
                    <select class="form-select" onchange="window.location.href='?category=' + this.value + '&sort=' + document.getElementById('sortSelect').value">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $currentCategory == $cat['id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="sortSelect" class="form-select" onchange="window.location.href='?category=' + document.querySelector('select').value + '&sort=' + this.value">
                        <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Latest</option>
                        <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A-Z</option>
                    </select>
                </div>
            </div>
            
            <?php if (empty($products)): ?>
                <div class="alert alert-info">No products found.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card product-card h-100">
                            <?php if ($product['sale_price']): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
                            <?php endif; ?>
                            <img src="<?= get_image_url($product['image']) ?>" class="card-img-top" alt="<?= $product['name'] ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><a href="<?= base_path('products/' . $product['slug']) ?>" class="text-decoration-none text-dark"><?= truncate($product['name'], 40) ?></a></h5>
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
                                        <button type="submit" class="btn btn-primary w-100 btn-sm" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                                            <?= $product['stock'] > 0 ? '<i class="bi bi-cart-plus"></i> Add to Cart' : 'Out of Stock' ?>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($pagination['last_page'] > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $pagination['last_page']; $i++): ?>
                        <li class="page-item <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&category=<?= $currentCategory ?>&sort=<?= $sort ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
