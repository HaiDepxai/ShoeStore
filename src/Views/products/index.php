<?php ob_start(); ?>
<?php
$defaultImage = '/image.php?file=default.svg';
?>

<div class="products-page">
    <div class="page-head reveal">
        <h1 class="mb-2">Products</h1>
        <p class="mb-0">Find your next pair.</p>
    </div>

    <form method="GET" action="/products" class="filters reveal" style="--delay: 0.05s;">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Search..." value="<?= htmlspecialchars($search ?? '') ?>">
            <button class="btn btn-outline-secondary" type="submit" aria-label="Search">
                <i class="bi bi-search"></i>
            </button>
        </div>

        <select name="category" class="form-select">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($selectedCategory == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn btn-primary" type="submit">Apply</button>
    </form>

    <?php if (empty($products)): ?>
        <div class="alert alert-info">No products found.</div>
    <?php else: ?>
        <div class="product-grid reveal" style="--delay: 0.1s;">
            <?php foreach ($products as $product): ?>
                <?php
                $imagePath = $product['overview_image'] ?? '';
                $imageUrl = $imagePath ? getImagePath($imagePath) : $defaultImage;
                ?>
                <article class="product-card">
                    <a class="product-media" href="/products/<?= htmlspecialchars($product['slug']) ?>">
                        <img
                            src="<?= htmlspecialchars($imageUrl) ?>"
                            alt="<?= htmlspecialchars($product['name']) ?>"
                            loading="lazy"
                            onerror="this.onerror=null; this.src='<?= htmlspecialchars($defaultImage) ?>';"
                        >
                    </a>
                    <div class="card-body">
                        <p class="text-muted mb-1"><?= htmlspecialchars($product['category_name'] ?? '') ?></p>
                        <h3 class="card-title"><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="product-card-footer d-flex align-items-center justify-content-between">
                            <div class="product-price"><?= number_format($product['price'], 0, '.', ',') ?> ₫</div>
                            <a href="/products/<?= htmlspecialchars($product['slug']) ?>" class="btn btn-primary btn-sm">View</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Products - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>

