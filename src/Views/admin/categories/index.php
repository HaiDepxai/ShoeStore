<?php ob_start(); ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Categories</h1>
            <a href="/admin/categories/create" class="btn btn-primary">Add category</a>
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
                    <th>Slug</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= $category['id'] ?></td>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td><?= htmlspecialchars($category['slug']) ?></td>
                        <td><?= date('M d, Y', strtotime($category['created_at'])) ?></td>
                        <td>
                            <div class="admin-actions">
                                <a href="/admin/categories/update/<?= $category['id'] ?>" class="admin-action">Edit</a>
                                <a href="/admin/categories/delete/<?= $category['id'] ?>"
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
$pageTitle = 'Categories - Admin';
include(__DIR__ . '/../../../../templates/layout.php'); 
?>

