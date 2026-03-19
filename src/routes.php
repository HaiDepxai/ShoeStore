<?php

use App\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ProductController;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\AdminController;
use App\Controllers\DashboardController;
use App\Controllers\ProfileController;

$homeController = new HomeController();
$authController = new AuthController();
$productController = new ProductController();
$cartController = new CartController();
$orderController = new OrderController();
$adminController = new AdminController();
$dashboardController = new DashboardController();
$profileController = new ProfileController();

$router = new Router();

// Home
$router->addRoute('#^/$#', [$homeController, 'index']);

// Auth
$router->addRoute('#^/auth/login/?$#', [$authController, 'login']);
$router->addRoute('#^/auth/register/?$#', [$authController, 'register']);
$router->addRoute('#^/auth/logout/?$#', [$authController, 'logout']);

// Products
$router->addRoute('#^/products/?$#', [$productController, 'index']);
$router->addRoute('#^/products/([a-z0-9-]+)/?$#', [$productController, 'show']);

// Cart
$router->addRoute('#^/cart/?$#', [$cartController, 'index']);
$router->addRoute('#^/cart/add/?$#', [$cartController, 'add']);
$router->addRoute('#^/cart/update/?$#', [$cartController, 'update']);
$router->addRoute('#^/cart/remove/?$#', [$cartController, 'remove']);

// Orders
$router->addRoute('#^/orders/?$#', [$orderController, 'myOrders']);
$router->addRoute('#^/orders/checkout/?$#', [$orderController, 'checkout']);
$router->addRoute('#^/orders/(\d+)/?$#', [$orderController, 'show']);
$router->addRoute('#^/orders/success/(\d+)/?$#', [$orderController, 'success']);

// Profile
$router->addRoute('#^/profile/?$#', [$profileController, 'index']);

// Admin Dashboard
$router->addRoute('#^/admin/dashboard/?$#', [$dashboardController, 'index']);

// Admin Categories
$router->addRoute('#^/admin/categories/?$#', [$adminController, 'categories']);
$router->addRoute('#^/admin/categories/create/?$#', [$adminController, 'categoryCreate']);
$router->addRoute('#^/admin/categories/update/(\d+)/?$#', [$adminController, 'categoryUpdate']);
$router->addRoute('#^/admin/categories/delete/(\d+)/?$#', [$adminController, 'categoryDelete']);

// Admin Products
$router->addRoute('#^/admin/products/?$#', [$adminController, 'products']);
$router->addRoute('#^/admin/products/create/?$#', [$adminController, 'productCreate']);
$router->addRoute('#^/admin/products/update/(\d+)/?$#', [$adminController, 'productUpdate']);
$router->addRoute('#^/admin/products/delete/(\d+)/?$#', [$adminController, 'productDelete']);

// Admin Orders
$router->addRoute('#^/admin/orders/?$#', [$adminController, 'orders']);
$router->addRoute('#^/admin/orders/(\d+)/?$#', [$adminController, 'orderShow']);
$router->addRoute('#^/admin/orders/(\d+)/update-status/?$#', [$adminController, 'orderUpdateStatus']);
$router->addRoute('#^/admin/orders/(\d+)/confirm-payment/?$#', [$adminController, 'orderConfirmPayment']);
