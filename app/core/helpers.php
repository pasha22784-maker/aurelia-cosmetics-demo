<?php
/**
 * Shared Utility & Security Helpers
 */

function e(?string $str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function inr(float|int $amount): string
{
    $rounded = round((float)$amount);
    return '₹' . number_format($rounded, 0, '.', ',');
}

function inr_exact(float|int $amount): string
{
    return '₹' . number_format((float)$amount, 2, '.', ',');
}

function start_safe_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function csrf_token(): string
{
    start_safe_session();
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    start_safe_session();
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($token) && isset($_SESSION['_csrf_token']) && hash_equals($_SESSION['_csrf_token'], $token);
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function set_flash(string $type, string $message): void
{
    start_safe_session();
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    start_safe_session();
    if (!isset($_SESSION['_flash'])) {
        return null;
    }
    $flash = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
    return $flash;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string)$text, '-') ?: ('item-' . time());
}

function calc_discount_pct(float $mrp, float $selling): int
{
    if ($mrp <= 0 || $selling >= $mrp) {
        return 0;
    }
    return (int)round((($mrp - $selling) / $mrp) * 100);
}

function days_until_expiry(string $expiryDate): int
{
    $now = new DateTime('today');
    $exp = new DateTime($expiryDate);
    return (int)$now->diff($exp)->format('%r%a');
}

function get_all_settings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $rows = db()->query("SELECT setting_key, setting_value FROM store_settings")->fetchAll();
    $cache = [];
    foreach ($rows as $row) {
        $cache[$row['setting_key']] = $row['setting_value'];
    }
    return $cache;
}

function get_setting(string $key, string $default = ''): string
{
    $all = get_all_settings();
    return $all[$key] ?? $default;
}

function update_setting(string $key, string $value): void
{
    $pdo = db();
    $exists = $pdo->prepare("SELECT COUNT(*) FROM store_settings WHERE setting_key = ?");
    $exists->execute([$key]);
    if ((int)$exists->fetchColumn() > 0) {
        $stmt = $pdo->prepare("UPDATE store_settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->execute([$value, $key]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO store_settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->execute([$key, $value]);
    }
}
