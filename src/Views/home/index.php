<?php ob_start(); ?>
<?php
$defaultImage = '/image.php?file=default.svg';
$newArrivals = $newArrivals ?? [];
$categories = $categories ?? [];
?>

<?php
// Fixed hero banner image (as requested)
$heroImageUrl = '/assets/images/NikeCourt_Lite_4_Side.avif';
?>

<div class="home-apple home-v3">
    <section class="homev3-hero reveal">
        <div class="homev3-hero-copy">
            <p class="homev3-eyebrow">New arrivals</p>
            <h1 class="homev3-title">Find the pair that fits your day.</h1>
            <p class="homev3-subtitle">A product-first experience inspired by Apple’s clean hierarchy and whitespace.</p>

            <div class="homev3-cta">
                <a href="/products" class="btn btn-primary btn-lg">Shop</a>
                <a href="/products" class="btn btn-outline-secondary btn-lg">Browse</a>
            </div>
        </div>

        <div class="homev3-hero-media" aria-hidden="true">
            <img
                src="<?= htmlspecialchars($heroImageUrl) ?>"
                alt=""
                loading="eager"
                onerror="this.onerror=null; this.src='<?= htmlspecialchars($defaultImage) ?>';"
            >
        </div>
    </section>

    <section class="homev3-highlights reveal" style="--delay: 0.05s;">
        <div class="homev3-highlight">
            <div class="homev3-highlight-title">
                Clean browsing
            </div>
            <div class="homev3-highlight-text">Large photography, simple actions, zero clutter.</div>
        </div>
        <div class="homev3-highlight">
            <div class="homev3-highlight-title">
                Fast checkout
            </div>
            <div class="homev3-highlight-text">Get to what matters—your order—quickly.</div>
        </div>
        <div class="homev3-highlight">
            <div class="homev3-highlight-title">
                Curated picks
            </div>
            <div class="homev3-highlight-text">New drops and everyday essentials.</div>
        </div>
    </section>

    <section class="homev3-section reveal" style="--delay: 0.08s;">
        <div class="homev3-section-head">
            <h2 class="homev3-section-title">New arrivals</h2>
            <a class="homev3-link" href="/products">View all</a>
        </div>

        <?php if (empty($newArrivals)): ?>
            <div class="alert alert-info mb-0">No products available.</div>
        <?php else: ?>
            <div class="homev3-grid">
                <?php foreach (array_slice($newArrivals, 0, 8) as $product): ?>
                    <?php
                    $imagePath = $product['overview_image'] ?? '';
                    $imageUrl = $imagePath ? getImagePath($imagePath) : $defaultImage;
                    ?>
                    <a class="homev3-tile" href="/products/<?= htmlspecialchars($product['slug']) ?>">
                        <div class="homev3-tile-media">
                            <img
                                src="<?= htmlspecialchars($imageUrl) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='<?= htmlspecialchars($defaultImage) ?>';"
                            >
                        </div>
                        <div class="homev3-tile-body">
                            <div class="homev3-tile-meta"><?= htmlspecialchars($product['category_name'] ?? '') ?></div>
                            <div class="homev3-tile-title"><?= htmlspecialchars($product['name']) ?></div>
                            <div class="homev3-tile-price"><?= number_format($product['price'], 0, '.', ',') ?> ₫</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Home - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>

