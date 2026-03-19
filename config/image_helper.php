<?php
/**
 * Helper function to get correct image path
 * Normalizes DB paths to /images/<filename> and URL-encodes the filename
 * 
 * Format database mẫu: /images/AOne_Birthday_Cake_EP_On.avif
 * (không có khoảng trắng, không có dấu nháy, dùng _ thay cho khoảng trắng)
 */

if (!function_exists('getImagePath')) {
    function getImagePath($dbPath) {
        if (empty($dbPath)) {
            return '/image.php?file=default.svg';
        }

        // Trim whitespace and normalize separators
        $dbPath = str_replace('\\', '/', trim($dbPath));

        // Extract filename from any path format
        // Database có thể có: /images/AOne_Birthday_Cake_EP_On.avif
        // hoặc: /storage/uploads/products/A'One 'Birthday Cake' EP On.avif (cũ)
        $filename = basename($dbPath);
        
        // Nếu filename đã được sanitize (không có khoảng trắng, không có dấu nháy)
        // thì chỉ cần URL-encode và dùng image.php endpoint
        // Format mới: AOne_Birthday_Cake_EP_On.avif
        // Format cũ: A'One 'Birthday Cake' EP On.avif
        
        // Decode nếu đã được encode trước đó
        $filename = rawurldecode($filename);

        // Sử dụng image.php endpoint với URL-encoded filename
        // Đảm bảo filename được encode đúng để xử lý các ký tự đặc biệt
        return '/image.php?file=' . rawurlencode($filename);
    }
}
