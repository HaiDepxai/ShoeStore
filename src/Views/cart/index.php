<?php ob_start(); ?>
<div class="cart-page">
    <div class="page-head">
        <h1 class="mb-2">Cart</h1>
        <p class="mb-0">Review items and proceed to checkout.</p>
    </div>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-info">
            <p class="mb-0">Your cart is empty.</p>
            <a href="/products" class="cart-secondary-link mt-3">Continue shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-shell">
            <section class="cart-items" aria-label="Cart items">
                <?php foreach ($cartItems as $index => $item): ?>
                    <div class="cart-item">
                        <a class="cart-item-media" href="/products/<?= htmlspecialchars($item['product_slug']) ?>">
                            <img src="<?= htmlspecialchars($item['image_url'] ?? '/image.php?file=default.svg') ?>"
                                 alt="<?= htmlspecialchars($item['product_name']) ?>"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='/image.php?file=default.svg';">
                        </a>

                        <div class="cart-item-main">
                            <a class="cart-item-title" href="/products/<?= htmlspecialchars($item['product_slug']) ?>">
                                <?= htmlspecialchars($item['product_name']) ?>
                            </a>
                            <div class="cart-item-sub">
                                <span>Size <?= htmlspecialchars($item['size']) ?></span>
                            </div>
                        </div>

                        <div class="cart-item-actions">
                            <div class="cart-item-price"><?= number_format($item['line_total'], 0, '.', ',') ?> ₫</div>

                            <form method="POST" action="/cart/update" class="cart-qty-form" data-cart-qty-form>
                                <input type="hidden" name="index" value="<?= $index ?>">
                                <input
                                    type="number"
                                    name="qty"
                                    value="<?= (int)$item['qty'] ?>"
                                    min="1"
                                    max="<?= (int)($item['stock'] ?? 0) ?>"
                                    class="form-control qty-input qty-input--sm"
                                    onchange="this.form.submit()"
                                    aria-label="Quantity"
                                    data-cart-qty-input
                                >
                                <div class="cart-stepper" aria-label="Quantity controls">
                                    <button type="button" class="cart-stepper-btn" data-cart-qty-dec aria-label="Decrease quantity">−</button>
                                    <span class="cart-stepper-value" aria-hidden="true"><?= (int)$item['qty'] ?></span>
                                    <button type="button" class="cart-stepper-btn" data-cart-qty-inc aria-label="Increase quantity">+</button>
                                </div>
                            </form>
                            <a class="cart-remove" href="/cart/remove?index=<?= $index ?>">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

            <aside class="cart-summary" aria-label="Order summary">
                <div class="cart-summary-head">
                    <h2 class="cart-summary-title">Summary</h2>
                    <div class="cart-summary-note">Taxes and shipping calculated at checkout.</div>
                </div>
                <div class="cart-summary-row">
                    <span class="cart-summary-label">Total</span>
                    <span class="cart-summary-total"><?= number_format($total, 0, '.', ',') ?> ₫</span>
                </div>
                <a href="/orders/checkout" class="btn btn-primary w-100 btn-lg cart-checkout">Checkout</a>
                <a href="/products" class="cart-secondary-link">Continue shopping</a>
            </aside>
        </div>

        <script>
        (() => {
          const forms = document.querySelectorAll('[data-cart-qty-form]');
          forms.forEach((form) => {
            const input = form.querySelector('[data-cart-qty-input]');
            const dec = form.querySelector('[data-cart-qty-dec]');
            const inc = form.querySelector('[data-cart-qty-inc]');
            const value = form.querySelector('.cart-stepper-value');
            if (!input || !dec || !inc || !value) return;

            // Hide the native number input but keep it in DOM for POST
            input.classList.add('cart-qty-native');

            const clamp = (v) => {
              const min = parseInt(input.min || '1', 10);
              const max = parseInt(input.max || '999999', 10);
              return Math.max(min, Math.min(max, v));
            };

            const sync = () => {
              value.textContent = String(input.value);
              dec.disabled = parseInt(input.value, 10) <= parseInt(input.min || '1', 10);
              const max = parseInt(input.max || '999999', 10);
              inc.disabled = parseInt(input.value, 10) >= max;
            };

            dec.addEventListener('click', () => {
              input.value = String(clamp(parseInt(input.value, 10) - 1));
              sync();
              form.submit();
            });

            inc.addEventListener('click', () => {
              input.value = String(clamp(parseInt(input.value, 10) + 1));
              sync();
              form.submit();
            });

            sync();
          });
        })();
        </script>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Cart - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>

