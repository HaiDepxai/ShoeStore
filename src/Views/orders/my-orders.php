<?php ob_start(); ?>
<div class="orders-page">
    <div class="page-head">
        <h1 class="mb-2">My orders</h1>
        <p class="mb-0">Track status, payments, and view order details.</p>
    </div>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">
            <p class="mb-0">You don’t have any orders yet.</p>
            <a href="/products" class="btn btn-primary mt-3">Shop now</a>
        </div>
    <?php else: ?>
        <div class="orders-list" role="list" aria-label="Orders">
            <?php foreach ($orders as $order): ?>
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

                <div class="order-row" role="listitem">
                    <div class="order-main">
                        <div class="order-id">Order #<?= (int)$order['id'] ?></div>
                        <div class="order-meta">
                            <span><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></span>
                        </div>
                    </div>

                    <div class="order-tags">
                        <span class="order-tag order-tag--<?= htmlspecialchars($statusKey) ?>"><?= htmlspecialchars($statusText) ?></span>
                        <span class="order-tag order-tag--payment order-tag--<?= htmlspecialchars($paymentKey) ?>"><?= htmlspecialchars($paymentText) ?></span>
                    </div>

                    <div class="order-total"><?= number_format($order['total_amount'], 0, '.', ',') ?> ₫</div>

                    <div class="order-action">
                        <a href="/orders/<?= (int)$order['id'] ?>" class="order-link">View</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'My orders - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>

