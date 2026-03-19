<?php ob_start(); ?>
<div class="row justify-content-center">
    <div class="col-md-8 text-center">
        <div class="card">
            <div class="card-body py-5">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                <h2 class="mt-3">Order placed!</h2>
                <p class="lead">Thanks for shopping with ShoeStore.</p>
                <p>Order ID: <strong>#<?= $order['id'] ?></strong></p>
                <p>Total: <strong class="text-primary"><?= number_format($order['total_amount'], 0, '.', ',') ?> ₫</strong></p>

                <?php
                $vietqrUrl = null;
                if (($order['payment_status'] ?? 'unpaid') !== 'paid') {
                    $vietqrUrl = getVietQrImageUrl((int)$order['total_amount'], 'ORDER-' . (int)$order['id']);
                }
                ?>

                <?php if (!empty($vietqrUrl)): ?>
                    <div class="mt-4 text-start mx-auto" style="max-width: 420px;">
                        <h3 class="mb-2" style="font-size: 1.1rem;">Pay with VietQR</h3>
                        <p class="mb-3 text-muted">Scan to transfer the exact amount. Content: <strong>ORDER-<?= (int)$order['id'] ?></strong></p>
                        <img src="<?= htmlspecialchars($vietqrUrl) ?>" alt="VietQR payment QR" style="width: 100%; height: auto;">
                    </div>
                <?php elseif (($order['payment_status'] ?? 'unpaid') !== 'paid'): ?>
                    <div class="mt-4 text-start mx-auto" style="max-width: 520px;">
                        <p class="mb-0 text-muted">
                            VietQR is not configured yet. Please set <code>VIETQR_BANK_BIN</code>, <code>VIETQR_ACCOUNT_NO</code>, and <code>VIETQR_ACCOUNT_NAME</code> in <code>config/constants.php</code>.
                        </p>
                    </div>
                <?php endif; ?>
                
                <div class="mt-4">
                    <a href="/orders/<?= $order['id'] ?>" class="btn btn-primary">View order</a>
                    <a href="/orders" class="btn btn-outline-secondary">View all orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Order placed - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>

