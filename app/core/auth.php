<?php
/**
 * Authentication, Role-Based Access Control (RBAC) & Security Audit Logging
 */

function current_user(): ?array
{
    start_safe_session();
    if (empty($_SESSION['auth_user_id'])) {
        return null;
    }

    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }

    $stmt = db()->prepare("
        SELECT u.*, r.slug AS role_slug, r.name AS role_name, r.permissions_json
        FROM users u
        JOIN roles r ON r.id = u.role_id
        WHERE u.id = ? AND u.is_active = 1
    ");
    $stmt->execute([(int)$_SESSION['auth_user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        unset($_SESSION['auth_user_id']);
        $cached = null;
        return null;
    }
    $user['permissions'] = json_decode($user['permissions_json'], true) ?: [];
    $cached = $user;
    return $user;
}

function attempt_login(string $email, string $password): array
{
    $stmt = db()->prepare("
        SELECT u.*, r.slug AS role_slug, r.name AS role_name, r.permissions_json
        FROM users u
        JOIN roles r ON r.id = u.role_id
        WHERE LOWER(u.email) = LOWER(?)
    ");
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return ['ok' => false, 'error' => 'Invalid email or password.'];
    }
    if ((int)$user['is_active'] !== 1) {
        return ['ok' => false, 'error' => 'This staff account has been deactivated by Super Admin.'];
    }

    start_safe_session();
    session_regenerate_id(true);
    $_SESSION['auth_user_id'] = (int)$user['id'];
    log_audit('LOGIN', 'users', (int)$user['id'], "{$user['name']} logged into {$user['role_name']} console");
    return ['ok' => true, 'user' => $user];
}

function logout_user(): void
{
    start_safe_session();
    $u = current_user();
    if ($u) {
        log_audit('LOGOUT', 'users', (int)$u['id'], "{$u['name']} signed out");
    }
    unset($_SESSION['auth_user_id']);
}

function role_home_route(array $user): string
{
    return match ($user['role_slug'] ?? 'customer') {
        'super_admin'       => '/admin',
        'catalog_manager'   => '/admin/products',
        'order_staff'       => '/admin/orders',
        'marketing_manager' => '/admin/marketing',
        'support_staff'     => '/admin/reviews',
        default             => '/account',
    };
}

function has_super_admin(): bool
{
    $stmt = db()->query("
        SELECT COUNT(*) FROM users u
        JOIN roles r ON r.id = u.role_id
        WHERE r.slug = 'super_admin' AND u.is_active = 1
    ");
    return (int)$stmt->fetchColumn() > 0;
}

function register_customer(string $name, string $email, string $phone, string $password): array
{
    $name = trim($name);
    $email = strtolower(trim($email));
    $phone = trim($phone);
    if ($name === '' || $email === '' || strlen($password) < 4) {
        return ['ok' => false, 'error' => 'Please enter your name, valid email, and password (4+ chars).'];
    }

    $pdo = db();
    $exists = $pdo->prepare("SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(?)");
    $exists->execute([$email]);
    if ((int)$exists->fetchColumn() > 0) {
        return ['ok' => false, 'error' => 'An account with this email already exists. Please sign in instead.'];
    }

    $roleId = (int)$pdo->query("SELECT id FROM roles WHERE slug = 'customer'")->fetchColumn();
    $pdo->prepare("
        INSERT INTO users (role_id, name, email, phone, password_hash, glow_points, is_active, created_at)
        VALUES (?, ?, ?, ?, ?, 100, 1, ?)
    ")->execute([$roleId, $name, $email, $phone, password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);

    $uid = (int)$pdo->lastInsertId();
    start_safe_session();
    session_regenerate_id(true);
    $_SESSION['auth_user_id'] = $uid;

    return ['ok' => true, 'user_id' => $uid];
}

function register_initial_owner(string $name, string $email, string $phone, string $password): array
{
    if (has_super_admin()) {
        return ['ok' => false, 'error' => 'Brand Owner is already registered. Please sign in or ask Owner to add staff inside Admin Console.'];
    }
    $name = trim($name);
    $email = strtolower(trim($email));
    if ($name === '' || $email === '' || strlen($password) < 6) {
        return ['ok' => false, 'error' => 'Provide Owner Name, Email, and Password (6+ characters).'];
    }

    $pdo = db();
    $roleId = (int)$pdo->query("SELECT id FROM roles WHERE slug = 'super_admin'")->fetchColumn();
    $pdo->prepare("
        INSERT INTO users (role_id, name, email, phone, password_hash, glow_points, is_active, created_at)
        VALUES (?, ?, ?, ?, ?, 0, 1, ?)
    ")->execute([$roleId, $name, $email, trim($phone), password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);

    $uid = (int)$pdo->lastInsertId();
    start_safe_session();
    session_regenerate_id(true);
    $_SESSION['auth_user_id'] = $uid;
    log_audit('OWNER_REGISTER', 'users', $uid, "Registered Brand Owner account: {$name} ({$email})");

    return ['ok' => true];
}

function is_admin_role(?array $user = null): bool
{
    $user = $user ?? current_user();
    if (!$user) {
        return false;
    }
    return $user['role_slug'] !== 'customer';
}

function has_permission(string $perm, ?array $user = null): bool
{
    $user = $user ?? current_user();
    if (!$user) {
        return false;
    }
    $perms = $user['permissions'] ?? [];
    if (in_array('all', $perms, true)) {
        return true;
    }
    return in_array($perm, $perms, true);
}

function require_admin_login(): array
{
    $user = current_user();
    if (!$user) {
        redirect('/login');
    }
    if (!is_admin_role($user)) {
        set_flash('error', 'Beauty Member accounts cannot open the staff console.');
        redirect('/account');
    }
    return $user;
}

function require_permission(string $perm): array
{
    $user = require_admin_login();
    if (!has_permission($perm, $user)) {
        http_response_code(403);
        $pageTitle = 'Access Restricted (RBAC Protection)';
        $requiredPerm = $perm;
        $adminUser = $user;
        require __DIR__ . '/../views/admin/forbidden.php';
        exit;
    }
    return $user;
}

function log_audit(
    string $action,
    string $entityType,
    ?int $entityId,
    string $summary,
    string $oldVal = '',
    string $newVal = ''
): void {
    $u = current_user();
    $userId = $u ? (int)$u['id'] : null;
    $userName = $u ? $u['name'] : 'System';
    $roleName = $u ? $u['role_name'] : 'System';

    $stmt = db()->prepare("
        INSERT INTO audit_logs (user_id, user_name, role_name, action, entity_type, entity_id, summary, old_val, new_val, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $userId,
        $userName,
        $roleName,
        $action,
        $entityType,
        $entityId,
        $summary,
        $oldVal,
        $newVal,
        date('Y-m-d H:i:s'),
    ]);
}
