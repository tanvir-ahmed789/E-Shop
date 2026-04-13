<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_path() ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_path('products') ?>">Products</a></li>
            <li class="breadcrumb-item active"><?= $product['name'] ?></li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <img src="<?= get_image_url($product['image']) ?>" class="card-img-top" alt="<?= $product['name'] ?>">
            </div>
        </div>
        <div class="col-md-7">
            <h1><?= $product['name'] ?></h1>
            <?php if ($category): ?>
                <p class="text-muted">Category: <a href="<?= base_path('categories/' . $category['slug']) ?>"><?= $category['name'] ?></a></p>
            <?php endif; ?>
            
            <div class="mb-3">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi bi-star<?= $i <= $avgRating ? '-fill' : '' ?> text-warning"></i>
                <?php endfor; ?>
                <span class="text-muted">(<?= $reviewsCount ?> reviews)</span>
            </div>
            
            <div class="mb-3">
                <?php if ($product['sale_price']): ?>
                    <span class="text-decoration-line-through text-muted fs-4"><?= format_currency($product['price']) ?></span>
                    <span class="text-danger fs-3 fw-bold"><?= format_currency($product['sale_price']) ?></span>
                    <span class="badge bg-success ms-2">Save <?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%</span>
                <?php else: ?>
                    <span class="text-primary fs-3 fw-bold"><?= format_currency($product['price']) ?></span>
                <?php endif; ?>
            </div>
            
            <p class="text-muted">
                <?php if ($product['stock'] > 0): ?>
                    <span class="text-success"><i class="bi bi-check-circle"></i> In Stock (<?= $product['stock'] ?> available)</span>
                <?php else: ?>
                    <span class="text-danger"><i class="bi bi-x-circle"></i> Out of Stock</span>
                <?php endif; ?>
            </p>
            
            <p><?= nl2br($product['description']) ?></p>
            
            <div class="d-flex gap-2 mb-4">
                <form action="<?= base_path('cart/add') ?>" method="POST" class="d-flex gap-2">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control" style="width: 80px;">
                    <button type="submit" class="btn btn-primary btn-lg" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                </form>
                
                <?php if (is_logged_in()): ?>
                <form action="<?= base_path('wishlist/toggle/' . $product['id']) ?>" method="POST">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">
                    <button type="submit" class="btn btn-outline-danger btn-lg">
                        <i class="bi bi-heart<?= $inWishlist ? '-fill' : '' ?>"></i>
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-5">
        <h3>Related Products</h3>
        <div class="row">
            <?php foreach ($relatedProducts as $rp): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <img src="<?= get_image_url($rp['image']) ?>" class="card-img-top" alt="<?= $rp['name'] ?>">
                    <div class="card-body">
                        <h6><a href="<?= base_path('products/' . $rp['slug']) ?>" class="text-decoration-none text-dark"><?= truncate($rp['name'], 40) ?></a></h6>
                        <span class="fw-bold text-primary"><?= format_currency($rp['sale_price'] ?? $rp['price']) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($reviews)): ?>
    <div class="mt-5">
        <h3>Customer Reviews</h3>
        <?php foreach ($reviews as $review): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <strong><?= $review['user_name'] ?></strong>
                    <div>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= $review['rating'] ? '-fill' : '' ?> text-warning"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                <p class="mt-2 mb-0"><?= nl2br($review['comment']) ?></p>
                <small class="text-muted"><?= format_date($review['created_at']) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <?php if (is_logged_in()): ?>
    <div class="mt-4">
        <h4>Write a Review</h4>
        <form action="<?= base_path('products/review') ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <div class="mb-3">
                <label class="form-label">Rating</label>
                <select name="rating" class="form-select" required>
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Average</option>
                    <option value="2">2 - Poor</option>
                    <option value="1">1 - Terrible</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Comment</label>
                <textarea name="comment" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Review</button>
        </form>
    </div>
    <?php endif; ?>
</div>
