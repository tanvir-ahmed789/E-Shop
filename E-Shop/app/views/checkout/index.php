<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_path() ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_path('cart') ?>">Cart</a></li>
            <li class="breadcrumb-item active">Checkout</li>
        </ol>
    </nav>
    
    <h1 class="mb-4">Checkout</h1>
    
    <form method="POST" action="<?= base_path('checkout/process') ?>">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-person"></i> Billing Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>" value="<?= old('first_name', $user['name'] ?? '') ?>" required>
                                <?php if (isset($errors['first_name'])): ?><div class="invalid-feedback"><?= $errors['first_name'] ?></div><?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" value="<?= old('last_name') ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" value="<?= old('email', $user['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" class="form-control" value="<?= old('phone', $user['phone'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address *</label>
                            <textarea name="address" class="form-control" rows="2" required><?= old('address', $user['address'] ?? '') ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" value="<?= old('city', $user['city'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Postal Code *</label>
                                <input type="text" name="postal_code" class="form-control" value="<?= old('postal_code', $user['postal_code'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($items as $item): ?>
                        <?php $itemPrice = !empty($item['sale_price']) ? $item['sale_price'] : $item['price']; ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-truncate" style="max-width: 150px;"><?= $item['name'] ?> x<?= $item['quantity'] ?></span>
                            <span><?= format_currency($itemPrice * $item['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span><?= format_currency($subtotal) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (18%)</span>
                            <span><?= format_currency($tax) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span><?= $shipping === 0 ? '<span class="text-success">FREE</span>' : format_currency($shipping) ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong class="text-primary fs-5"><?= format_currency($total) ?></strong>
                        </div>
                        
                        <div class="mt-4">
                            <label class="form-label">Payment Method</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="cod" checked>
                                <label class="form-check-label">Cash on Delivery (COD)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="card">
                                <label class="form-check-label">Credit/Debit Card</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 btn-lg mt-4">
                            <i class="bi bi-bag-check"></i> Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
