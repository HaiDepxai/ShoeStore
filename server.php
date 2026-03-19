<?php
/**
 * PHP Built-in Server Router
 * This file is used when running: php -S localhost:8000 server.php
 */

$requestPath = $_SERVER['REQUEST_URI'] ?? '/';
$uri = urldecode(parse_url($requestPath, PHP_URL_PATH)); // Decode URL to handle spaces

// Silence default browser request for favicon (avoid noisy 404 logs)
if ($uri === '/favicon.ico') {
    http_response_code(204);
    exit;
}

// Allow image.php to be served directly from project root
// Check both with and without query string
if ($uri === '/image.php' || strpos($uri, '/image.php') === 0) {
    $imagePath = __DIR__ . DIRECTORY_SEPARATOR . 'image.php';
    if (file_exists($imagePath)) {
        // Clear any output buffering
        while (ob_get_level()) {
            ob_end_clean();
        }
        // Preserve query string for image.php (it needs $_GET['file'])
        // PHP's built-in server automatically passes query string to $_GET
        require $imagePath;
        exit;
    }
}

// Handle /images/ path - Simple and direct!
if (preg_match('#^/images/#', $uri)) {
    // Decode URI to handle spaces and special characters (including quotes)
    $decodedUri = urldecode($uri);
    // Normalize path separators for Windows
    $decodedUri = str_replace('\\', '/', $decodedUri);
    
    // Build file path (now in assets/images)
    $publicPath = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . str_replace('/', DIRECTORY_SEPARATOR, $decodedUri);
    
    // Normalize path separators
    $publicPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $publicPath);
    
    // Try multiple decoding strategies if file doesn't exist
    if (!file_exists($publicPath) || !is_file($publicPath)) {
        // Try rawurldecode (more aggressive decoding)
        $decodedUri2 = rawurldecode($uri);
        $decodedUri2 = str_replace('\\', '/', $decodedUri2);
        $publicPath2 = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . str_replace('/', DIRECTORY_SEPARATOR, $decodedUri2);
        $publicPath2 = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $publicPath2);
        
        if (file_exists($publicPath2) && is_file($publicPath2)) {
            $publicPath = $publicPath2;
        } else {
            // Try without decoding (in case it's already decoded)
            $rawUri = str_replace('\\', '/', $uri);
            $publicPath3 = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . str_replace('/', DIRECTORY_SEPARATOR, $rawUri);
            $publicPath3 = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $publicPath3);
            
            if (file_exists($publicPath3) && is_file($publicPath3)) {
                $publicPath = $publicPath3;
            }
        }
    }
    
    if (file_exists($publicPath) && is_file($publicPath)) {
        // Set correct content type
        $ext = strtolower(pathinfo($publicPath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'avif' => 'image/avif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml'
        ];
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
        }
        // Disable output buffering
        while (ob_get_level()) {
            ob_end_clean();
        }
        readfile($publicPath);
        exit;
    }
}

// Serve static files directly (images, CSS, JS, etc.)
if (preg_match('/\.(?:png|jpg|jpeg|gif|css|js|ico|svg|avif|woff|woff2|ttf|eot)$/i', $uri)) {
    // IMPORTANT: only let PHP serve files that actually exist at the requested path.
    // (Returning false does NOT remap /images/* to /assets/images/*; that is handled above.)
    $rootPath = __DIR__ . $uri;
    if (file_exists($rootPath)) {
        return false;
    }
}

// If the requested file exists, serve it directly
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Otherwise, route everything through index.php
require_once __DIR__ . '/index.php';

