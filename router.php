<?php

$publik = realpath(__DIR__ . '/public');
$uri    = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$file   = realpath($publik . $uri);

// File statis di dalam folder public: kirim dengan header keamanan
if ($uri !== '/' && $file && is_file($file) && str_starts_with($file, $publik . DIRECTORY_SEPARATOR)
    && strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'php') {

    $tipe = [
        'css' => 'text/css; charset=UTF-8', 'js' => 'application/javascript; charset=UTF-8',
        'woff2' => 'font/woff2', 'woff' => 'font/woff', 'png' => 'image/png', 'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon',
        'txt' => 'text/plain; charset=UTF-8',
    ][strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? 'application/octet-stream';

    header('Content-Type: ' . $tipe);
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'");
    header('Cache-Control: public, max-age=3600');
    readfile($file);

    return true;
}

// Selain itu, serahkan ke Laravel
require_once $publik . '/index.php';