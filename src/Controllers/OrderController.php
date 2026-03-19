<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use App\Models\ProductVariant;
use App\Models\Product;
use App\Controllers\AuthController;

class OrderController extends Controller
{
    private $orderModel;
    private $orderItemModel;
    private $trackingModel;
    private $variantModel;
    private $productModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->trackingModel = new OrderTracking();
        $this->variantModel = new ProductVariant();
        $this->productModel = new Product();
        // Session is auto-started via config/session.php
    }

    public function checkout()
    {
        AuthController::requireAuth();
        
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            header('Location: /cart');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $note = trim($_POST['note'] ?? '');

            if (empty($fullname) || empty($phone) || empty($address)) {
                $error = 'Please fill in all required fields.';
                $this->render('orders\checkout', ['error' => $error, 'cart' => $cart]);
                return;
            }

            // Calculate total
            $total = 0;
            $items = [];
            foreach ($cart as $item) {
                // Verify stock before creating order
                $variant = $this->variantModel->getByProductIdAndSize($item['product_id'], $item['size']);
                if (!$variant || $variant['stock'] < $item['qty']) {
                    $_SESSION['cart_error'] = 'Some items are no longer available in the requested quantity.';
                    header('Location: /cart');
                    exit;
                }
                
                // Get product price (simplified - should fetch from Product model)
                // For now, we'll need to calculate in the loop
                $items[] = $item;
            }

            // Create order
            $orderData = [
                'user_id' => $_SESSION['user_id'],
                'fullname' => $fullname,
                'phone' => $phone,
                'address' => $address,
                'note' => $note,
                'total_amount' => 0 // Will calculate
            ];

            $orderId = $this->orderModel->create($orderData);
            
            if ($orderId) {
                // Calculate total and create order items
                $total = 0;
                foreach ($items as $item) {
                    $product = $this->productModel->getById($item['product_id']);
                    if (!$product) {
                        continue;
                    }
                    $price = $product['price'];
                    $lineTotal = $price * $item['qty'];
                    $total += $lineTotal;

                    $this->orderItemModel->create([
                        'order_id' => $orderId,
                        'product_id' => $item['product_id'],
                        'size' => $item['size'],
                        'price' => $price,
                        'qty' => $item['qty'],
                        'line_total' => $lineTotal
                    ]);

                    // Decrease stock
                    $this->variantModel->decreaseStock($item['product_id'], $item['size'], $item['qty']);
                }

                // Update order total
                $this->orderModel->update($orderId, ['total_amount' => $total]);

                // Create initial tracking
                $this->trackingModel->create($orderId, 'pending', 'Order created.');

                // Clear cart
                $_SESSION['cart'] = [];

                header('Location: /orders/success/' . $orderId);
                exit;
            } else {
                $error = 'Could not place the order. Please try again.';
                $this->render('orders\checkout', ['error' => $error, 'cart' => $cart]);
                return;
            }
        }

        $this->render('orders\checkout', ['cart' => $cart]);
    }

    public function myOrders()
    {
        AuthController::requireAuth();
        
        $userId = $_SESSION['user_id'];
        $orders = $this->orderModel->getAll($userId);
        
        $this->render('orders\my-orders', ['orders' => $orders]);
    }

    public function show($orderId)
    {
        AuthController::requireAuth();
        
        $order = $this->orderModel->getById($orderId);
        
        if (!$order || ($order['user_id'] != $_SESSION['user_id'] && $_SESSION['user_role'] !== 'admin')) {
            http_response_code(404);
            echo '<h1>404 - Order Not Found</h1>';
            return;
        }

        $items = $this->orderItemModel->getByOrderId($orderId);
        $tracking = $this->trackingModel->getByOrderId($orderId);
        
        $this->render('orders\show', [
            'order' => $order,
            'items' => $items,
            'tracking' => $tracking
        ]);
    }

    public function success($orderId)
    {
        AuthController::requireAuth();
        
        $order = $this->orderModel->getById($orderId);
        
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            http_response_code(404);
            echo '<h1>404 - Order Not Found</h1>';
            return;
        }

        $this->render('orders\success', ['order' => $order]);
    }
}

