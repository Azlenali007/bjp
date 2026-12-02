<?php
/**
 * Secure Image Serving Endpoint (Bypasses .htaccess storage block safely)
 */
$path = $_GET['path'] ?? '';
$path = str_replace(['..', "\0"], '', $path);
$file_path = __DIR__ . '/' . $path;

if (file_exists($file_path) && (strpos($path, 'storage/uploads/') === 0 || strpos($path, 'storage/generated/') === 0 || strpos($path, 'assets/') === 0)) {
    $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    $content_types = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml'
    ];
    $ct = $content_types[$ext] ?? 'application/octet-stream';
    header('Content-Type: ' . $ct);
    header('Cache-Control: public, max-age=86400');
    readfile($file_path);
    exit;
}

http_response_code(404);
exit('Image not found');
?>
