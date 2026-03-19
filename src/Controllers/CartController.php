<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Product;
use App\Models\ProductVariant;

class CartController extends Controller
{
    private $productModel;
    private $variantModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->variantModel = new ProductVariant();
        // Session is auto-started via config/session.php
    }

    public function index()
    {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $total = 0;
        $defaultImage = '/image.php?file=default.svg';

        foreach ($cart as $item) {
            $product = $this->productModel->getById($item['product_id']);
            if ($product) {
                $variant = $this->variantModel->getByProductIdAndSize($item['product_id'], $item['size']);
                $lineTotal = $product['price'] * $item['qty'];
                $total += $lineTotal;

                $overviewPath = $product['overview_image'] ?? '';
                $imageUrl = $overviewPath ? getImagePath($overviewPath) : $defaultImage;
                
                $cartItems[] = [
                    'product_id' => $product['id'],
                    'product_name' => $product['name'],
                    'product_slug' => $product['slug'],
                    'category_name' => $product['category_name'] ?? '',
                    'image_url' => $imageUrl,
                    'size' => $item['size'],
                    'price' => $product['price'],
                    'qty' => $item['qty'],
                    'stock' => $variant ? $variant['stock'] : 0,
                    'line_total' => $lineTotal
                ];
            }
        }

        $this->render('cart\index', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int)($_POST['product_id'] ?? 0);
            $size = trim($_POST['size'] ?? '');
            $qty = (int)($_POST['qty'] ?? 1);

            if (!$productId || !$size || $qty < 1) {
                header('Location: /cart');
                exit;
            }

            // Check stock
            $variant = $this->variantModel->getByProductIdAndSize($productId, $size);
            if (!$variant || $variant['stock'] < $qty) {
                $_SESSION['cart_error'] = 'Not enough stock available.';
                header('Location: /products/' . ($_POST['product_slug'] ?? ''));
                exit;
            }

            // Initialize cart if not exists
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            // Check if item already exists
            $found = false;
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['product_id'] == $productId && $item['size'] == $size) {
                    $newQty = $item['qty'] + $qty;
                    if ($variant['stock'] >= $newQty) {
                        $_SESSION['cart'][$key]['qty'] = $newQty;
                    } else {
                        $_SESSION['cart_error'] = 'Quantity exceeds available stock.';
                    }
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $_SESSION['cart'][] = [
                    'product_id' => $productId,
                    'size' => $size,
                    'qty' => $qty
                ];
            }

            header('Location: /cart');
            exit;
        }

        header('Location: /');
        exit;
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $index = (int)($_POST['index'] ?? -1);
            $qty = (int)($_POST['qty'] ?? 0);

            if ($index >= 0 && isset($_SESSION['cart'][$index])) {
                if ($qty > 0) {
                    $item = $_SESSION['cart'][$index];
                    $variant = $this->variantModel->getByProductIdAndSize($item['product_id'], $item['size']);
                    
                    if ($variant && $variant['stock'] >= $qty) {
                        $_SESSION['cart'][$index]['qty'] = $qty;
                    } else {
                        $_SESSION['cart_error'] = 'Not enough stock available.';
                    }
                } else {
                    unset($_SESSION['cart'][$index]);
                    $_SESSION['cart'] = array_values($_SESSION['cart']);
                }
            }
        }

        header('Location: /cart');
        exit;
    }

    public function remove()
    {
        $index = (int)($_GET['index'] ?? -1);
        
        if ($index >= 0 && isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }

        header('Location: /cart');
        exit;
    }
}

