<?php

// Start session early, before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/vendor/autoload.php';

use App\Router;

require __DIR__. '/src/routes.php';

//$uri = $_SERVER['REQUEST_URI'];
$requestPath = $_SERVER['REQUEST_URI'] ?? '/';
$uri = parse_url($requestPath, PHP_URL_PATH);

// Remove query string and normalize URI
if ($uri === false || $uri === '/index.php' || $uri === '' ) {
    $uri = '/';
}

// Remove leading slash for some cases, but keep it for routing
$uri = rtrim($uri, '/');
if ($uri === '') {
    $uri = '/';
}

$segmentsToTest = [
    '/',
    '/products',
    '/auth/login',
];

$shouldDemoSegments = (
    (isset($_GET['uri_demo']) && $_GET['uri_demo'] === '1') ||
    getenv('RUN_URI_DEMO') === '1'
);

if ($shouldDemoSegments) {
    foreach ($segmentsToTest as $segment) {
        ob_start();
        $router->match($segment);
        $result = ob_get_clean();

        echo "<h2>Testing URI: {$segment}</h2>";
        echo $result;
        echo "<hr>";
    }
    return;
}

$router->match($uri);

// Try to match differents URIs
// Old version of index
/*
$controller = new PostController();

$action = $_GET['action'] ?? 'index';
$postId = $_GET['id'] ?? null;

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'show':
        $controller->show($postId);
        break;
    case 'create':
        $controller->create();
        break;
    case 'update':
        $controller->update($postId);
        break;
    case 'delete':
        $controller->delete($postId);
        break;
    default:
        echo '404 Not Found';
}
*/
