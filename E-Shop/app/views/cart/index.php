<div class="container py-5">
    <h1 class="mb-4">Shopping Cart</h1>
    
    <?php if (empty($items)): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <p class="text-muted">Add some products to get started!</p>
            <a href="<?= base_path('products') ?>" class="btn btn-primary">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <?php foreach ($items as $item): ?>
                        <div class="row mb-3 pb-3 border-bottom">
                            <div class="col-md-2">
                                <img src="<?= get_image_url($item['image']) ?>" class="img-fluid rounded" alt="<?= $item['name'] ?>">
                            </div>
                            <div class="col-md-4">
                                <h5><a href="<?= base_path('products/' . $item['slug']) ?>" class="text-decoration-none"><?= $item['name'] ?></a></h5>
                                <p class="text-muted mb-0"><?= format_currency($item['price']) ?></p>
                            </div>
                            <div class="col-md-3">
                                <form action="<?= base_path('cart/update') ?>" method="POST">
                                    <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="form-control" onchange="this.form.submit()">
                                </form>
                            </div>
                            <div class="col-md-2 text-end">
                                <span class="fw-bold"><?= format_currency($item['price'] * $item['quantity']) ?></span>
                            </div>
                            <div class="col-md-1">
                                <a href="<?= base_path('cart/remove/' . $item['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove this item?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="d-flex justify-content-between">
                            <a href="<?= base_path('cart/clear') ?>" class="btn btn-outline-secondary" onclick="return confirm('Clear all items?')">Clear Cart</a>
                            <a href="<?= base_path('products') ?>" class="btn btn-primary">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Cart Summary</h4>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span><?= format_currency($total) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span><?= $total > 500 ? '<span class="text-success">FREE</span>' : format_currency(50) ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary"><?= format_currency($total + ($total > 500 ? 0 : 50)) ?></strong>
                        </div>
                        <a href="<?= base_path('checkout') ?>" class="btn btn-success w-100 btn-lg">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
