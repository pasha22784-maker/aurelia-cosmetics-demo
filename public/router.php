<?php
/**
 * PHP Built-in Server Router (serves static files directly, delegates routes to index.php)
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$fullPath = __DIR__ . $path;
if ($path !== '/' && is_file($fullPath)) {
    return false;
}
require __DIR__ . '/index.php';
