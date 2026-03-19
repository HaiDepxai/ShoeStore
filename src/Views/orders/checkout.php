<?php ob_start(); ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Checkout</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Shipping information</h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Full name *</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone number *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address *</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Note</label>
                        <textarea class="form-control" id="note" name="note" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Place order</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Your order</h5>
            </div>
            <div class="card-body">
                <?php 
                $productModel = new \App\Models\Product();
                $total = 0;
                foreach ($cart as $item): 
                    $product = $productModel->getById($item['product_id']);
                    if ($product) {
                        $total += $product['price'] * $item['qty'];
                    }
                endforeach; 
                ?>
                <p>Items: <?= count($cart) ?></p>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong class="text-primary"><?= number_format($total, 0, '.', ',') ?> ₫</strong>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>
<?php 
$pageTitle = 'Checkout - ShoeStore';
include(__DIR__ . '/../../../templates/layout.php'); 
?>

