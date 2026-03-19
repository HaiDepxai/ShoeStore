<?php ob_start(); ?>
<?php
$statusTextMap = [
    'pending' => 'Pending',
    'confirmed' => 'Confirmed',
    'shipping' => 'Shipping',
    'done' => 'Completed',
    'cancel' => 'Canceled',
];
$statusKey = $order['status'] ?? 'pending';
$statusText = $statusTextMap[$statusKey] ?? (string)$statusKey;
$paymentKey = ($order['payment_status'] === 'paid') ? 'paid' : 'unpaid';
$paymentText = ($paymentKey === 'paid') ? 'Paid' : 'Unpaid';
?>

<div class="order-detail-page">
    <div class="page-head">
        <div class="order-detail-head">
            <div>
                <a href="/orders" class="order-link">Back to orders</a>
                <h1 class="mb-2">Order #<?= (int)$order['id'] ?></h1>
                <div class="order-detail-meta">
                    <span><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></span>
                </div>
            </div>
            <div class="order-detail-tags">
                <span class="order-tag order-tag--<?= htmlspecialchars($statusKey) ?>"><?= htmlspecialchars($statusText) ?></span>
                <span class="order-tag order-tag--payment order-tag--<?= htmlspecialchars($paymentKey) ?>"><?= htmlspecialchars($paymentText) ?></span>
            </div>
        </div>
    </div>

    <div class="order-detail-shell">
        <section class="order-detail-section">
            <h2 class="order-detail-title">Shipping</h2>
            <div class="order-kv">
                <div class="order-kv-row">
                    <div class="order-kv-label">Name</div>
                    <div class="order-kv-value"><?= htmlspecialchars($order['fullname']) ?></div>
                </div>
                <div class="order-kv-row">
                    <div class="order-kv-label">Phone</div>
                    <div class="order-kv-value"><?= htmlspecialchars($order['phone']) ?></div>
                </div>
                <div class="order-kv-row">
                    <div class="order-kv-label">Address</div>
                    <div class="order-kv-value"><?= htmlspecialchars($order['address']) ?></div>
                </div>
                <?php if ($order['note']): ?>
                    <div class="order-kv-row">
                        <div class="order-kv-label">Note</div>
                        <div class="order-kv-value"><?= htmlspecialchars($order['note']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="order-detail-section">
            <h2 class="order-detail-title">Items</h2>
            <div class="order-items">
                <?php foreach ($items as $item): ?>
                    <div class="order-item">
                        <div class="order-item-main">
                            <div class="order-item-title"><?= htmlspecialchars($item['product_name']) ?></div>
                            <div class="order-item-sub">Size <?= htmlspecialchars($item['size']) ?> · Qty <?= (int)$item['qty'] ?></div>
                        </div>
                        <div class="order-item-price"><?= number_format($item['line_total'], 0, '.', ',') ?> ₫</div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <aside class="order-detail-summary" aria-label="Order summary">
            <h2 class="order-detail-title">Summary</h2>
            <div class="order-summary-row">
                <span class="order-summary-label">Total</span>
                <span class="order-summary-total"><?= number_format($order['total_amount'], 0, '.', ',') ?> ₫</span>
            </div>

            <?php
            $vietqrUrl = null;
            if (($order['payment_status'] ?? 'unpaid') !== 'paid') {
                $vietqrUrl = getVietQrImageUrl((int)$order['total_amount'], 'ORDER-' . (int)$order['id']);
            }
            ?>
            <?php if (!empty($vietqrUrl)): ?>
                <div class="mt-3">
                    <div class="order-summary-label">VietQR</div>
                    <img src="<?= htmlspecialchars($vietqrUrl) ?>" alt="VietQR payment QR" style="width: 100%; height: auto; margin-top: 0.5rem;">
                </div>
            <?php endif; ?>
        </aside>

        <aside class="order-detail-tracking" aria-label="Tracking">
            <h2 class="order-detail-title">Tracking</h2>
            <div class="order-tracking">
                <?php foreach ($tracking as $track): ?>
                    <div class="order-track">
                        <div class="order-track-title"><?= htmlspecialchars($track['status']) ?></div>
                        <div class="order-track-meta"><?= date('M d, Y H:i', strtotime($track['created_at'])) ?></div>
                        <?php if ($track['note']): ?>
                            <div class="order-track-note"><?= htmlspecialchars($track['note']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Order details - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>

