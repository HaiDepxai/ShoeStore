<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use App\Controllers\AuthController;

class AdminController extends Controller
{
    private $categoryModel;
    private $productModel;
    private $variantModel;
    private $imageModel;
    private $orderModel;
    private $orderItemModel;
    private $trackingModel;

    public function __construct()
    {
        // Don't check admin here - check in each method instead
        $this->categoryModel = new Category();
        $this->productModel = new Product();
        $this->variantModel = new ProductVariant();
        $this->imageModel = new ProductImage();
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->trackingModel = new OrderTracking();
    }
    
    private function checkAdmin()
    {
        AuthController::requireAdmin();
    }

    // Category Management
    public function categories()
    {
        $this->checkAdmin();
        $categories = $this->categoryModel->getAll();
        $this->render('admin\categories\index', ['categories' => $categories]);
    }

    public function categoryCreate()
    {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');

            if (empty($name) || empty($slug)) {
                $error = 'Please fill in all required fields.';
                $this->render('admin\categories\form', ['error' => $error, 'category' => []]);
                return;
            }

            if ($this->categoryModel->create($name, $slug)) {
                header('Location: /admin/categories');
                exit;
            } else {
                $error = 'Could not create category.';
                $this->render('admin\categories\form', ['error' => $error, 'category' => []]);
                return;
            }
        }

        $this->render('admin\categories\form', ['category' => []]);
    }

    public function categoryUpdate($id)
    {
        $this->checkAdmin();
        $category = $this->categoryModel->getById($id);
        if (!$category) {
            http_response_code(404);
            echo '<h1>404 - Category Not Found</h1>';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');

            if (empty($name) || empty($slug)) {
                $error = 'Please fill in all required fields.';
                $this->render('admin\categories\form', ['error' => $error, 'category' => $category]);
                return;
            }

            if ($this->categoryModel->update($id, $name, $slug)) {
                header('Location: /admin/categories');
                exit;
            } else {
                $error = 'Could not update category.';
                $this->render('admin\categories\form', ['error' => $error, 'category' => $category]);
                return;
            }
        }

        $this->render('admin\categories\form', ['category' => $category]);
    }

    public function categoryDelete($id)
    {
        $this->checkAdmin();
        $this->categoryModel->delete($id);
        header('Location: /admin/categories');
        exit;
    }

    // Product Management
    public function products()
    {
        $this->checkAdmin();
        $products = $this->productModel->getAll();
        $this->render('admin\products\index', ['products' => $products]);
    }

    public function productCreate()
    {
        $this->checkAdmin();
        $categories = $this->categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => (int)($_POST['category_id'] ?? 0),
                'name' => trim($_POST['name'] ?? ''),
                'slug' => trim($_POST['slug'] ?? ''),
                'price' => (float)($_POST['price'] ?? 0),
                'description' => trim($_POST['description'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if (empty($data['name']) || empty($data['slug']) || $data['price'] <= 0) {
                $error = 'Please fill in all required fields.';
                $this->render('admin\products\form', ['error' => $error, 'product' => [], 'categories' => $categories]);
                return;
            }

            $productId = $this->productModel->create($data);
            
            if ($productId) {
                // Handle variants
                if (isset($_POST['sizes']) && is_array($_POST['sizes'])) {
                    foreach ($_POST['sizes'] as $size) {
                        $stock = (int)($_POST['stock_' . $size] ?? 0);
                        if ($stock > 0) {
                            $this->variantModel->create($productId, $size, $stock);
                        }
                    }
                }

                // Handle image uploads
                $this->handleImageUploads($productId);

                header('Location: /admin/products');
                exit;
            } else {
                $error = 'Could not create product.';
                $this->render('admin\products\form', ['error' => $error, 'product' => [], 'categories' => $categories]);
                return;
            }
        }

        $this->render('admin\products\form', ['product' => [], 'categories' => $categories]);
    }

    public function productUpdate($id)
    {
        $this->checkAdmin();
        $product = $this->productModel->getById($id);
        if (!$product) {
            http_response_code(404);
            echo '<h1>404 - Product Not Found</h1>';
            return;
        }

        $categories = $this->categoryModel->getAll();
        $variants = $this->variantModel->getByProductId($id);
        $images = $this->imageModel->getByProductId($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => (int)($_POST['category_id'] ?? 0),
                'name' => trim($_POST['name'] ?? ''),
                'slug' => trim($_POST['slug'] ?? ''),
                'price' => (float)($_POST['price'] ?? 0),
                'description' => trim($_POST['description'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->productModel->update($id, $data)) {
                // Handle variants
                if (isset($_POST['sizes']) && is_array($_POST['sizes'])) {
                    // Delete existing variants
                    $this->variantModel->deleteByProductId($id);
                    
                    // Create new variants
                    foreach ($_POST['sizes'] as $size) {
                        $stock = (int)($_POST['stock_' . $size] ?? 0);
                        if ($stock >= 0) {
                            $this->variantModel->create($id, $size, $stock);
                        }
                    }
                }

                // Handle image uploads
                $this->handleImageUploads($id);

                header('Location: /admin/products');
                exit;
            } else {
                $error = 'Could not update product.';
                $this->render('admin\products\form', ['error' => $error, 'product' => $product, 'categories' => $categories, 'variants' => $variants, 'images' => $images]);
                return;
            }
        }

        $this->render('admin\products\form', ['product' => $product, 'categories' => $categories, 'variants' => $variants, 'images' => $images]);
    }

    public function productDelete($id)
    {
        $this->checkAdmin();
        $this->productModel->delete($id);
        header('Location: /admin/products');
        exit;
    }

    private function handleImageUploads($productId)
    {
        $uploadDir = dirname(__DIR__, 2) . '/assets/images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageTypes = ['side', 'on', 'overview', 'under'];
        
        foreach ($imageTypes as $type) {
            if (isset($_FILES['image_' . $type]) && $_FILES['image_' . $type]['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['image_' . $type];
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = $productId . '_' . $type . '_' . time() . '.' . $extension;
                $filepath = $uploadDir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    $imagePath = '/images/' . $filename;
                    $this->imageModel->create($productId, $imagePath, $type);
                }
            }
        }
    }

    // Order Management
    public function orders()
    {
        $this->checkAdmin();
        $status = $_GET['status'] ?? null;
        $orders = $this->orderModel->getAll(null, $status);
        
        $this->render('admin\orders\index', ['orders' => $orders, 'selectedStatus' => $status]);
    }

    public function orderShow($id)
    {
        $this->checkAdmin();
        $order = $this->orderModel->getById($id);
        if (!$order) {
            http_response_code(404);
            echo '<h1>404 - Order Not Found</h1>';
            return;
        }

        $items = $this->orderItemModel->getByOrderId($id);
        $tracking = $this->trackingModel->getByOrderId($id);

        $this->render('admin\orders\show', [
            'order' => $order,
            'items' => $items,
            'tracking' => $tracking
        ]);
    }

    public function orderUpdateStatus($id)
    {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = trim($_POST['status'] ?? '');
            $note = trim($_POST['note'] ?? '');

            if (in_array($status, ['pending', 'confirmed', 'shipping', 'done', 'cancel'])) {
                $this->orderModel->update($id, ['status' => $status]);
                $this->trackingModel->create($id, $status, $note);
                
                // TODO: Send email notification
            }

            header('Location: /admin/orders/' . $id);
            exit;
        }

        header('Location: /admin/orders');
        exit;
    }

    public function orderConfirmPayment($id)
    {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $paymentNote = trim($_POST['payment_note'] ?? '');
            
            $this->orderModel->update($id, [
                'payment_status' => 'paid',
                'payment_note' => $paymentNote
            ]);
            
            // Auto set status to confirmed if still pending
            $order = $this->orderModel->getById($id);
            if ($order['status'] === 'pending') {
                $this->orderModel->update($id, ['status' => 'confirmed']);
                $this->trackingModel->create($id, 'confirmed', 'Payment confirmed.');
            }
            
            // TODO: Send email notification
            
            header('Location: /admin/orders/' . $id);
            exit;
        }

        header('Location: /admin/orders');
        exit;
    }
}

