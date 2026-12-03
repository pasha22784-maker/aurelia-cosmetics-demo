<?php
/**
 * Unified Front Controller & Clean URL Router
 */

require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/core/store_service.php';
require_once __DIR__ . '/../app/controllers/StoreController.php';
require_once __DIR__ . '/../app/controllers/ApiController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

start_safe_session();

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
// Normalize base directory if hosted in a subfolder
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($uriPath, $scriptDir)) {
    $uriPath = substr($uriPath, strlen($scriptDir));
}
$route = '/' . trim($uriPath, '/');
if ($route !== '/') {
    $route = rtrim($route, '/');
}

// Storefront Routes
if ($route === '/') {
    store_home();
} elseif ($route === '/shop') {
    store_shop();
} elseif (preg_match('#^/product/([a-z0-9\-]+)$#i', $route, $m)) {
    store_product($m[1]);
} elseif ($route === '/quiz') {
    store_quiz();
} elseif ($route === '/combo') {
    store_combo();
} elseif ($route === '/checkout') {
    store_checkout();
} elseif ($route === '/track') {
    store_track();
} elseif ($route === '/account') {
    store_account();

// Universal Auth Routes
} elseif ($route === '/login') {
    auth_login();
} elseif ($route === '/register') {
    auth_register();
} elseif ($route === '/setup-owner') {
    auth_setup_owner();
} elseif ($route === '/logout') {
    auth_logout();

// Storefront JSON APIs
} elseif ($route === '/api/search') {
    api_search();
} elseif ($route === '/api/cart') {
    api_cart_get();
} elseif ($route === '/api/cart/add') {
    api_cart_add();
} elseif ($route === '/api/cart/update') {
    api_cart_update();
} elseif ($route === '/api/cart/gift') {
    api_cart_gift();
} elseif ($route === '/api/cart/combo') {
    api_cart_combo();
} elseif ($route === '/api/coupon') {
    api_coupon_apply();
} elseif ($route === '/api/pincode') {
    api_pincode_check();
} elseif ($route === '/api/verify-batch') {
    api_verify_batch();
} elseif ($route === '/api/review') {
    api_review_submit();

// Admin Console & RBAC Routes
} elseif ($route === '/admin/login') {
    admin_login();
} elseif ($route === '/admin/logout') {
    admin_logout();
} elseif ($route === '/admin') {
    admin_dashboard();
} elseif ($route === '/admin/clearance') {
    admin_apply_clearance();
} elseif ($route === '/admin/products') {
    admin_products();
} elseif ($route === '/admin/orders') {
    admin_orders();
} elseif ($route === '/admin/invoice') {
    admin_invoice();
} elseif ($route === '/admin/marketing') {
    admin_marketing();
} elseif ($route === '/admin/reviews') {
    admin_reviews();
} elseif ($route === '/admin/team') {
    admin_team();
} elseif ($route === '/admin/audit') {
    admin_audit();
} else {
    http_response_code(404);
    render_storefront('404', ['pageTitle' => 'Page Not Found — Aurelia Botanics']);
}
