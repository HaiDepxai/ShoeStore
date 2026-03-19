<?php
/**
 * Simple image server - handles all image requests
 * Usage: /image.php?file=filename.avif
 * 
 * Format database mẫu: /images/AOne_Birthday_Cake_EP_On.avif
 * (không có khoảng trắng, không có dấu nháy, dùng _ thay cho khoảng trắng)
 * 
 * File thực tế cần có tên khớp với database:
 * - Database: AOne_Birthday_Cake_EP_On.avif
 * - File thực tế: AOne_Birthday_Cake_EP_On.avif (đã được đổi tên)
 */

error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't show errors in image output

// Get file parameter - PHP automatically URL-decodes $_GET
$file = $_GET['file'] ?? '';

if (empty($file)) {
    http_response_code(404);
    exit;
}

// PHP automatically URL-decodes $_GET, but handle case where it might be double-encoded
// Only decode if it looks like it's still encoded (contains %)
if (strpos($file, '%') !== false) {
    $file = urldecode($file);
}

// Security: only allow image files
$allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'avif', 'webp', 'svg'];
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExts)) {
    http_response_code(403);
    exit;
}

// Security: prevent directory traversal - remove any path components
$file = basename($file);

// Build file path in assets/images (outside public)
$imagesDir = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images';
$filePath = $imagesDir . DIRECTORY_SEPARATOR . $file;

// Normalize path separators
$filePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $filePath);
$imagesDir = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $imagesDir);

// Security: prevent directory traversal - verify the file is in images directory
$realImagesDir = realpath($imagesDir);
if (!$realImagesDir) {
    http_response_code(500);
    exit;
}

$realFilePath = realpath($filePath);

// If realpath fails (e.g., file doesn't exist or has special chars), try direct check
if (!$realFilePath) {
    // Try to check if file exists directly (realpath may fail with special chars on Windows)
    if (!file_exists($filePath) || !is_file($filePath)) {
        http_response_code(404);
        exit;
    }
    // Verify it's in the images directory by checking the parent path
    $parentDir = realpath(dirname($filePath));
    if (!$parentDir || strcasecmp($parentDir, $realImagesDir) !== 0) {
        http_response_code(403);
        exit;
    }
    $realFilePath = $filePath;
} else {
    // Verify the real path is within images directory
    if (strpos($realFilePath, $realImagesDir) !== 0) {
        http_response_code(403);
        exit;
    }
}

// Set content type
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

// Cache headers
header('Cache-Control: public, max-age=31536000');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');

// Disable output buffering
while (ob_get_level()) {
    ob_end_clean();
}

// Output file - use the verified path
readfile($realFilePath);
exit;
