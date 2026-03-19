<?php ob_start(); ?>
<?php
$doneCount = 0;
$pendingCount = 0;
foreach ($statusStats as $stat) {
    if ($stat['status'] === 'done') {
        $doneCount = $stat['count'];
    }
    if (in_array($stat['status'], ['pending', 'confirmed', 'shipping'])) {
        $pendingCount += $stat['count'];
    }
}
?>

<div class="admin-head">
    <h1 class="mb-0">Dashboard</h1>
</div>

<div class="admin-stats">
    <div class="admin-stat">
        <div class="admin-stat-label">Total revenue</div>
        <div class="admin-stat-value"><?= number_format($totalRevenue, 0, '.', ',') ?> ₫</div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Total orders</div>
        <div class="admin-stat-value"><?= (int)$totalOrders ?></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Completed</div>
        <div class="admin-stat-value"><?= (int)$doneCount ?></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">In progress</div>
        <div class="admin-stat-value"><?= (int)$pendingCount ?></div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Filter by date</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row">
                    <div class="col-md-4">
                        <label>From:</label>
                        <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
                    </div>
                    <div class="col-md-4">
                        <label>To:</label>
                        <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">Apply</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Status breakdown</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($statusStats as $stat): ?>
                            <tr>
                                <td><?= htmlspecialchars($stat['status']) ?></td>
                                <td><?= $stat['count'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Top selling products</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topProducts as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['product_name']) ?></td>
                                <td><?= $product['total_sold'] ?></td>
                                <td><?= number_format($product['total_revenue'], 0, '.', ',') ?> ₫</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Dashboard - Admin';
include(__DIR__ . '/../../../../templates/layout.php'); 
?>

