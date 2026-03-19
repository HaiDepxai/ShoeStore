<?php ob_start(); ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4"><?= isset($category['id']) ? 'Edit' : 'Add' ?> category</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Category name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= htmlspecialchars($category['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug *</label>
                        <input type="text" class="form-control" id="slug" name="slug" 
                               value="<?= htmlspecialchars($category['slug'] ?? '') ?>" required>
                        <small class="text-muted">Example: running-shoes, high-heels</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="/admin/categories" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = (isset($category['id']) ? 'Edit' : 'Add') . ' category - Admin';
include(__DIR__ . '/../../../../templates/layout.php'); 
?>

