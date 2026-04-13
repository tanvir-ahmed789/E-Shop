<footer class="bg-dark text-white mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="bi bi-bag-check"></i> ShopNow</h5>
                <p class="text-muted">Your one-stop shop for all your needs. Quality products at affordable prices.</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= base_path() ?>" class="text-muted">Home</a></li>
                    <li><a href="<?= base_path('products') ?>" class="text-muted">Products</a></li>
                    <li><a href="<?= base_path('about') ?>" class="text-muted">About Us</a></li>
                    <li><a href="<?= base_path('contact') ?>" class="text-muted">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contact</h5>
                <ul class="list-unstyled text-muted">
                    <li><i class="bi bi-geo-alt"></i> 123 Market Street</li>
                    <li><i class="bi bi-telephone"></i> +91 1234567890</li>
                    <li><i class="bi bi-envelope"></i> info@shopnow.com</li>
                </ul>
            </div>
        </div>
        <hr class="bg-secondary">
        <p class="text-center text-muted mb-0">&copy; <?= date('Y') ?> ShopNow. All rights reserved.</p>
    </div>
</footer>
