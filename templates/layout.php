<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/app.css">
    <title><?= $pageTitle ?? 'ShoeStore - Online Shoe Store' ?></title>
</head>
<?php
$requestPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPath = parse_url($requestPath, PHP_URL_PATH) ?: '/';
$isAdminRoute = str_starts_with($currentPath, '/admin');
$isAdminUser = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
?>
<body class="<?= ($isAdminRoute ? 'is-admin' : '') ?>">
    <header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="/">
                <span class="brand-mark">SS</span>
                <span>ShoeStore</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto nav-pill">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/products">
                            Products
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/orders">
                                My orders
                            </a>
                        </li>
                        <?php if ($_SESSION['user_role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/dashboard">Admin</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav nav-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item position-relative me-3">
                            <a class="nav-link" href="/cart">
                                Cart
                                <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                    <span class="badge bg-danger cart-badge"><?= count($_SESSION['cart']) ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/profile">Profile</a></li>
                                <li><a class="dropdown-item" href="/auth/logout">Log out</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/auth/login">Sign in</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/auth/register">Create account</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    </header>

    <main class="app-main">
        <div class="container app-container">
            <?php if ($isAdminRoute && $isAdminUser): ?>
                <div class="admin-shell">
                    <aside class="admin-sidebar" aria-label="Admin navigation">
                        <div class="admin-sidebar-title">Admin</div>
                        <nav class="admin-nav">
                            <a class="admin-nav-link <?= ($currentPath === '/admin/dashboard' ? 'is-active' : '') ?>" href="/admin/dashboard">Dashboard</a>
                            <a class="admin-nav-link <?= (str_starts_with($currentPath, '/admin/categories') ? 'is-active' : '') ?>" href="/admin/categories">Categories</a>
                            <a class="admin-nav-link <?= (str_starts_with($currentPath, '/admin/products') ? 'is-active' : '') ?>" href="/admin/products">Products</a>
                            <a class="admin-nav-link <?= (str_starts_with($currentPath, '/admin/orders') ? 'is-active' : '') ?>" href="/admin/orders">Orders</a>
                        </nav>
                    </aside>

                    <div class="admin-main">
                        <div class="status-stack">
        <?php if (isset($_SESSION['cart_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['cart_error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['cart_error']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success_message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

                        </div>

                        <?= $content ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="status-stack">
                    <?php if (isset($_SESSION['cart_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($_SESSION['cart_error']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['cart_error']); ?>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($_SESSION['success_message']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['success_message']); ?>
                    <?php endif; ?>
                </div>

                <?= $content ?>
            <?php endif; ?>
        </div>
    </main>

    <footer class="app-footer">
        <div class="container text-center">
            <p>&copy; 2024 ShoeStore. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
