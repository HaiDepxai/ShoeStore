<?php ob_start(); ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4"><?= isset($product['id']) ? 'Edit' : 'Add' ?> product</h1>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Choose a category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" 
                                                <?= (isset($product['category_id']) && $product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Product name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug *</label>
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="<?= htmlspecialchars($product['slug'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Price (VND) *</label>
                                <input type="number" class="form-control" id="price" name="price" 
                                       value="<?= $product['price'] ?? '' ?>" min="0" step="1000" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                           <?= (!isset($product['is_active']) || $product['is_active']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="is_active">
                                        Product is active
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Images</h5>
                            <?php 
                            $imageTypes = [
                                'side' => 'Side',
                                'on' => 'On',
                                'overview' => 'Overview',
                                'under' => 'Under'
                            ];
                            ?>
                            <?php foreach ($imageTypes as $type => $label): ?>
                                <div class="mb-3">
                                    <label for="image_<?= $type ?>" class="form-label"><?= $label ?></label>
                                    <input type="file" class="form-control" id="image_<?= $type ?>" name="image_<?= $type ?>" accept="image/*">
                                    <?php if (isset($images) && !empty($images)): ?>
                                        <?php 
                                        $image = null;
                                        foreach ($images as $img) {
                                            if ($img['image_type'] === $type) {
                                                $image = $img;
                                                break;
                                            }
                                        }
                                        ?>
                                        <?php if ($image): ?>
                                            <?php
                                            $imagePath = $image['image_path'] ?? '';
                                            $imageUrl = getImagePath($imagePath);
                                            ?>
                                            <img src="<?= htmlspecialchars($imageUrl) ?>" 
                                                 class="img-thumbnail mt-2" 
                                                 style="max-width: 200px;"
                                                 onerror="this.onerror=null; this.src='/image.php?file=default.svg';">
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            
                            <h5 class="mt-4">Sizes & stock</h5>
                            <?php 
                            $sizes = ['35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45'];
                            $variantsBySize = [];
                            if (isset($variants)) {
                                foreach ($variants as $variant) {
                                    $variantsBySize[$variant['size']] = $variant;
                                }
                            }
                            ?>
                            <div class="row">
                                <?php foreach ($sizes as $size): ?>
                                    <div class="col-6 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="size_<?= $size ?>" 
                                                   name="sizes[]" 
                                                   value="<?= $size ?>"
                                                   <?= isset($variantsBySize[$size]) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="size_<?= $size ?>">
                                                Size <?= $size ?>
                                            </label>
                                        </div>
                                        <input type="number" 
                                               class="form-control form-control-sm mt-1" 
                                               name="stock_<?= $size ?>" 
                                               value="<?= $variantsBySize[$size]['stock'] ?? 0 ?>" 
                                               min="0" 
                                               placeholder="Stock">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="/admin/products" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = (isset($product['id']) ? 'Edit' : 'Add') . ' product - Admin';
include(__DIR__ . '/../../../../templates/layout.php'); 
?>
