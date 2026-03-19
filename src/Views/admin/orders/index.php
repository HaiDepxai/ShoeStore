<?php ob_start(); ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Orders</h1>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <form method="GET">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="pending" <?= $selectedStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="confirmed" <?= $selectedStatus === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                <option value="shipping" <?= $selectedStatus === 'shipping' ? 'selected' : '' ?>>Shipping</option>
                <option value="done" <?= $selectedStatus === 'done' ? 'selected' : '' ?>>Completed</option>
                <option value="cancel" <?= $selectedStatus === 'cancel' ? 'selected' : '' ?>>Canceled</option>
            </select>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['user_name'] ?? '') ?></td>
                        <td><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></td>
                        <td><?= number_format($order['total_amount'], 0, '.', ',') ?> ₫</td>
                        <td>
                            <?php
                            $statusLabels = [
                                'pending' => ['label' => 'Pending', 'class' => 'warning'],
                                'confirmed' => ['label' => 'Confirmed', 'class' => 'info'],
                                'shipping' => ['label' => 'Shipping', 'class' => 'primary'],
                                'done' => ['label' => 'Completed', 'class' => 'success'],
                                'cancel' => ['label' => 'Canceled', 'class' => 'danger']
                            ];
                            $status = $statusLabels[$order['status']] ?? ['label' => $order['status'], 'class' => 'secondary'];
                            ?>
                            <span class="badge bg-<?= $status['class'] ?>"><?= $status['label'] ?></span>
                        </td>
                        <td>
                            <?php if ($order['payment_status'] === 'paid'): ?>
                                <span class="badge bg-success">Paid</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Unpaid</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="/admin/orders/<?= $order['id'] ?>" class="admin-action">View</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Orders - Admin';
include(__DIR__ . '/../../../../templates/layout.php'); 
?>

