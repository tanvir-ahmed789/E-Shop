<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_path() ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_path('categories') ?>">Categories</a></li>
            <li class="breadcrumb-item active"><?= $category['name'] ?></li>
        </ol>
    </nav>
    
    <h1 class="mb-4"><?= $category['name'] ?></h1>
    <p class="text-muted"><?= $category['description'] ?></p>
    
    <?php if (empty($products)): ?>
        <div class="alert alert-info">No products in this category.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100">
                    <?php if ($product['sale_price']): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">Sale</span>
                    <?php endif; ?>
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
