<?php ob_start(); ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Order #<?= $order['id'] ?></h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order details</h5>
            </div>
            <div class="card-body">
                <p><strong>Customer:</strong> <?= htmlspecialchars($order['user_name'] ?? '') ?> (<?= htmlspecialchars($order['user_email'] ?? '') ?>)</p>
                <p><strong>Date:</strong> <?= date('M d, Y H:i', strtotime($order['created_at'])) ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-<?= $order['status'] === 'done' ? 'success' : ($order['status'] === 'cancel' ? 'danger' : 'warning') ?>">
                        <?= htmlspecialchars($order['status']) ?>
                    </span>
                </p>
                <p><strong>Payment:</strong> 
                    <?php if ($order['payment_status'] === 'paid'): ?>
                        <span class="badge bg-success">Paid</span>
                    <?php else: ?>
                        <span class="badge bg-warning">Unpaid</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Shipping information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
                <?php if ($order['note']): ?>
                    <p><strong>Note:</strong> <?= htmlspecialchars($order['note']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Items</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Size</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                <td><?= htmlspecialchars($item['size']) ?></td>
                                <td><?= number_format($item['price'], 0, '.', ',') ?> ₫</td>
                                <td><?= $item['qty'] ?></td>
                                <td><?= number_format($item['line_total'], 0, '.', ',') ?> ₫</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4">Total:</th>
                            <th><?= number_format($order['total_amount'], 0, '.', ',') ?> ₫</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Update status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/orders/<?= $order['id'] ?>/update-status">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="shipping" <?= $order['status'] === 'shipping' ? 'selected' : '' ?>>Shipping</option>
                            <option value="done" <?= $order['status'] === 'done' ? 'selected' : '' ?>>Completed</option>
                            <option value="cancel" <?= $order['status'] === 'cancel' ? 'selected' : '' ?>>Canceled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Note</label>
                        <textarea class="form-control" id="note" name="note" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>

        <?php if ($order['payment_status'] === 'unpaid'): ?>
            <div class="card mt-4">
                <div class="card-header">
                    <h5>Confirm payment</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/orders/<?= $order['id'] ?>/confirm-payment">
                        <div class="mb-3">
                            <label for="payment_note" class="form-label">Payment note</label>
                            <textarea class="form-control" id="payment_note" name="payment_note" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Confirm payment</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Tracking history</h5>
            </div>
            <div class="card-body">
                <?php foreach ($tracking as $track): ?>
                    <div class="mb-3">
                        <strong><?= htmlspecialchars($track['status']) ?></strong>
                        <p class="mb-0 text-muted small"><?= date('M d, Y H:i', strtotime($track['created_at'])) ?></p>
                        <?php if ($track['note']): ?>
                            <p class="mb-0"><?= htmlspecialchars($track['note']) ?></p>
                        <?php endif; ?>
                    </div>
                    <hr>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Order details - Admin';
include(__DIR__ . '/../../../../templates/layout.php'); 
?>

