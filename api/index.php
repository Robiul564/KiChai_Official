<?php
/**
 * Single-entry router for Vercel serverless deployment.
 * All PHP requests are routed through this file to stay within
 * Vercel's free-tier serverless function limit.
 */

// Get the requested path from the query string
$requestPath = isset($_GET['path']) ? $_GET['path'] : '';

// Sanitize: prevent directory traversal
$requestPath = str_replace('..', '', $requestPath);
$requestPath = ltrim($requestPath, '/');

// If empty, serve the root index.php (which redirects to login)
if ($requestPath === '' || $requestPath === 'index.php') {
    $requestPath = 'index.php';
}

// Build the absolute path to the requested PHP file
$basePath = dirname(__DIR__);
$filePath = $basePath . DIRECTORY_SEPARATOR . $requestPath;

// Check if the file exists
if (!file_exists($filePath)) {
    http_response_code(404);
    echo "404 - Page not found: " . htmlspecialchars($requestPath);
    exit;
}

// Only allow PHP files through this router
if (pathinfo($filePath, PATHINFO_EXTENSION) !== 'php') {
    http_response_code(403);
    echo "403 - Forbidden";
    exit;
}

// Change to the directory of the target file so relative paths work
chdir(dirname($filePath));

// Include the requested PHP file
require $filePath;
