<?php ob_start(); ?>
<?php
$defaultImage = '/image.php?file=default.svg';
$imageOrder = ['overview', 'side', 'on', 'under'];
$available = [];
foreach ($imageOrder as $type) {
    if (isset($images[$type]) && !empty($images[$type]['image_path'])) {
        $available[] = [
            'type' => $type,
            'url' => getImagePath($images[$type]['image_path']),
        ];
    }
}
$mainImage = $available[0]['url'] ?? $defaultImage;
?>

<div class="product-detail">
<div class="product-page">
    <div class="product-gallery reveal">
        <div class="gallery-main">
            <img
                id="galleryMain"
                src="<?= htmlspecialchars($mainImage) ?>"
                alt="<?= htmlspecialchars($product['name']) ?>"
                onerror="this.onerror=null; this.src='<?= htmlspecialchars($defaultImage) ?>';"
            >
        </div>

        <?php if (!empty($available)): ?>
            <div class="gallery-thumbs" id="galleryThumbs">
                <?php foreach ($available as $idx => $img): ?>
                    <button
                        type="button"
                        class="gallery-thumb <?= $idx === 0 ? 'is-active' : '' ?>"
                        data-image="<?= htmlspecialchars($img['url']) ?>"
                        aria-label="View <?= htmlspecialchars($img['type']) ?>"
                    >
                        <img src="<?= htmlspecialchars($img['url']) ?>" alt="<?= htmlspecialchars($img['type']) ?>">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-info reveal" style="--delay: 0.05s;">
        <p class="text-muted mb-2"><?= htmlspecialchars($product['category_name'] ?? '') ?></p>
        <h1 class="mb-2"><?= htmlspecialchars($product['name']) ?></h1>
        <h3 class="text-primary mb-4"><?= number_format($product['price'], 0, '.', ',') ?> ₫</h3>

        <div class="mb-4">
            <h5 class="mb-2">Description</h5>
            <p class="mb-0"><?= nl2br(htmlspecialchars($product['description'] ?? 'No description available.')) ?></p>
        </div>

        <?php if (!empty($variants)): ?>
            <form method="POST" action="/cart/add">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="hidden" name="product_slug" value="<?= htmlspecialchars($product['slug']) ?>">

                <div class="mb-3">
                    <label class="form-label">Choose a size</label>
                    <div class="size-grid">
                        <?php foreach ($variants as $variant): ?>
                            <input
                                type="radio"
                                class="btn-check"
                                name="size"
                                id="size_<?= $variant['id'] ?>"
                                value="<?= htmlspecialchars($variant['size']) ?>"
                                required
                            >
                            <label class="btn btn-outline-primary" for="size_<?= $variant['id'] ?>">
                                <?= htmlspecialchars($variant['size']) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-muted small mt-2">Availability depends on the selected size.</div>
                </div>

                <div class="mb-3">
                    <label for="qty" class="form-label">Quantity</label>
                    <input type="number" class="form-control qty-input" id="qty" name="qty" value="1" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-cart-plus"></i> Add to cart
                </button>
            </form>
        <?php else: ?>
            <div class="alert alert-warning">This product is currently out of stock.</div>
        <?php endif; ?>
    </div>
</div>
</div>

<script>
(() => {
  const thumbs = document.getElementById('galleryThumbs');
  const main = document.getElementById('galleryMain');
  if (!thumbs || !main) return;

  thumbs.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-image]');
    if (!btn) return;
    const src = btn.getAttribute('data-image');
    if (!src) return;

    main.src = src;
    thumbs.querySelectorAll('.gallery-thumb').forEach((el) => el.classList.remove('is-active'));
    btn.classList.add('is-active');
  });
})();
</script>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = htmlspecialchars($product['name']) . ' - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>
