<?php ob_start(); ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Products</h1>
            <a href="/admin/products/create" class="btn btn-primary">Add product</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['category_name'] ?? '') ?></td>
                        <td><?= number_format($product['price'], 0, '.', ',') ?> ₫</td>
                        <td>
                            <?php if ($product['is_active']): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Paused</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="/products/<?= htmlspecialchars($product['slug']) ?>" class="admin-action" target="_blank">View</a>
                                <a href="/admin/products/update/<?= $product['id'] ?>" class="admin-action">Edit</a>
                                <a href="/admin/products/delete/<?= $product['id'] ?>"
                                   class="admin-action admin-action--danger"
                                   onclick="return confirm('Are you sure you want to delete this?')">Delete</a>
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
$pageTitle = 'Products - Admin';
include(__DIR__ . '/../../../../templates/layout.php'); 
?>

