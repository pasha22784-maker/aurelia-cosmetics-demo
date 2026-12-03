<?php
/**
 * Admin Console & RBAC Controller
 */

function render_admin(string $view, array $data = []): void
{
    extract($data);
    $adminUser = $adminUser ?? current_user();
    $flash = get_flash();
    $settings = get_all_settings();

    ob_start();
    require __DIR__ . "/../views/admin/{$view}.php";
    $content = ob_get_clean();

    require __DIR__ . '/../views/layouts/admin.php';
}

function handle_admin_upload(string $fieldName, string $fallbackPath): string
{
    if (empty($_FILES[$fieldName]['name']) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return $fallbackPath;
    }
    $tmp = $_FILES[$fieldName]['tmp_name'];
    $info = @getimagesize($tmp);
    if (!$info) {
        return $fallbackPath;
    }
    $extMap = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];
    $ext = $extMap[$info[2]] ?? '';
    if ($ext === '') {
        return $fallbackPath;
    }
    $uploadDir = __DIR__ . '/../../public/assets/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $filename = 'ab-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (move_uploaded_file($tmp, $uploadDir . '/' . $filename)) {
        return 'assets/uploads/' . $filename;
    }
    return $fallbackPath;
}

function admin_login(): void
{
    auth_login();
}

function admin_logout(): void
{
    logout_user();
    set_flash('success', 'Signed out cleanly.');
    redirect('/login');
}

function admin_dashboard(): void
{
    $user = require_admin_login();
    $pdo = db();

    $nearDate = date('Y-m-d', strtotime('+60 days'));

    $stats = [
        'total_orders'   => (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
        'pending_orders' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status IN ('Pending','Confirmed')")->fetchColumn(),
        'total_revenue'  => (float)$pdo->query("SELECT COALESCE(SUM(grand_total),0) FROM orders WHERE order_status != 'Cancelled'")->fetchColumn(),
        'total_products' => (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn(),
        'pending_reviews'=> (int)$pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'pending'")->fetchColumn(),
    ];

    $lowStockStmt = $pdo->query("
        SELECT pv.*, p.name AS product_name, p.slug AS product_slug
        FROM product_variants pv
        JOIN products p ON p.id = pv.product_id
        WHERE pv.stock_qty <= 5 AND p.is_active = 1
        ORDER BY pv.stock_qty ASC
    ");
    $lowStock = $lowStockStmt->fetchAll();

    $nearExpStmt = $pdo->prepare("
        SELECT pv.*, p.name AS product_name, p.slug AS product_slug
        FROM product_variants pv
        JOIN products p ON p.id = pv.product_id
        WHERE pv.expiry_date <= ? AND p.is_active = 1
        ORDER BY pv.expiry_date ASC
    ");
    $nearExpStmt->execute([$nearDate]);
    $nearExpiry = $nearExpStmt->fetchAll();

    $recentOrders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 6")->fetchAll();

    render_admin('dashboard', [
        'pageTitle'    => 'Admin Dashboard',
        'activeTab'    => 'dashboard',
        'adminUser'    => $user,
        'stats'        => $stats,
        'lowStock'     => $lowStock,
        'nearExpiry'   => $nearExpiry,
        'recentOrders' => $recentOrders,
    ]);
}

function admin_apply_clearance(): void
{
    require_permission('products');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
        $vid = (int)($_POST['variant_id'] ?? 0);
        $stmt = db()->prepare("SELECT pv.*, p.name AS product_name FROM product_variants pv JOIN products p ON p.id = pv.product_id WHERE pv.id = ?");
        $stmt->execute([$vid]);
        $v = $stmt->fetch();
        if ($v) {
            $oldPrice = (float)$v['selling_price'];
            $newPrice = max(99, round($oldPrice * 0.70));
            db()->prepare("UPDATE product_variants SET selling_price = ? WHERE id = ?")->execute([$newPrice, $vid]);
            log_audit(
                'CLEARANCE_PRICE',
                'product_variants',
                $vid,
                "Applied 30% near-expiry clearance on {$v['product_name']} ({$v['shade_name']})",
                inr($oldPrice),
                inr($newPrice)
            );
            set_flash('success', "30% clearance applied to {$v['product_name']} ({$v['shade_name']}) — now " . inr($newPrice));
        }
    }
    redirect('/admin');
}

function admin_products(): void
{
    $user = require_permission('products');
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf()) {
            set_flash('error', 'Security token mismatch.');
            redirect('/admin/products');
        }
        $action = $_POST['action'] ?? '';

        if ($action === 'create_product') {
            $catId = (int)($_POST['category_id'] ?? 1);
            $name = trim($_POST['name'] ?? '');
            $subtitle = trim($_POST['subtitle'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $type = $_POST['product_type'] ?? 'makeup';
            $skinTypes = trim($_POST['skin_types'] ?? 'All Skin Types');
            $concerns = trim($_POST['concerns'] ?? 'Bridal Glow');
            $ingName = trim($_POST['ingredient_name'] ?? 'Vitamin E & Jojoba');
            $ingPct = trim($_POST['ingredient_pct'] ?? '3%');
            $ingBen = trim($_POST['ingredient_benefit'] ?? 'Deep nourishment & hydration');
            $hsn = trim($_POST['hsn_code'] ?? '330410');
            $gst = (float)($_POST['gst_percent'] ?? 18);

            $shade = trim($_POST['shade_name'] ?? 'Signature Shade');
            $hex = trim($_POST['hex_color'] ?? '#9E1B32');
            $finish = trim($_POST['finish'] ?? 'Velvet Matte');
            $undertone = trim($_POST['undertone'] ?? 'Warm');
            $size = trim($_POST['size_label'] ?? '4.2g');
            $mrp = (float)($_POST['mrp'] ?? 699);
            $sp = (float)($_POST['selling_price'] ?? 549);
            $stock = (int)($_POST['stock_qty'] ?? 25);
            $batch = strtoupper(trim($_POST['batch_no'] ?? ('AB' . date('ym') . random_int(10, 99))));
            $mfg = $_POST['mfg_date'] ?: date('Y-m-d');
            $exp = $_POST['expiry_date'] ?: date('Y-m-d', strtotime('+24 months'));
            $preset = $_POST['preset_image'] ?? 'assets/images/prod-lipstick.jpg';
            $imgPath = handle_admin_upload('product_image', $preset);

            if ($name !== '') {
                $slug = slugify($name) . '-' . random_int(10, 99);
                $ingJson = json_encode([['name' => $ingName, 'pct' => $ingPct, 'benefit' => $ingBen]]);

                $stmt = $pdo->prepare("
                    INSERT INTO products (category_id, name, slug, subtitle, description, product_type, skin_types, concerns, key_ingredients_json, free_from_tags, how_to_use, hsn_code, gst_percent, is_featured, is_bestseller, is_active, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Paraben-Free,Cruelty-Free,Dermatologically Tested,100% Vegan', 'Apply evenly on clean skin or lips.', ?, ?, 1, 1, 1, ?)
                ");
                $stmt->execute([$catId, $name, $slug, $subtitle, $desc, $type, $skinTypes, $concerns, $ingJson, $hsn, $gst, date('Y-m-d H:i:s')]);
                $pid = (int)$pdo->lastInsertId();

                $sku = 'AB-' . strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 3)) . '-' . random_int(100, 999);
                $vStmt = $pdo->prepare("
                    INSERT INTO product_variants (product_id, sku, shade_name, hex_color, finish, undertone, size_label, mrp, selling_price, stock_qty, batch_no, mfg_date, expiry_date, image_path, is_default)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
                ");
                $vStmt->execute([$pid, $sku, $shade, $hex, $finish, $undertone, $size, $mrp, $sp, $stock, $batch, $mfg, $exp, $imgPath]);

                log_audit('PRODUCT_CREATE', 'products', $pid, "Listed new product '{$name}' with shade '{$shade}' at " . inr($sp), '', $sku);
                set_flash('success', "Product '{$name}' added and is now LIVE on the storefront!");
            }
        } elseif ($action === 'add_variant') {
            $pid = (int)($_POST['product_id'] ?? 0);
            $pNameStmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
            $pNameStmt->execute([$pid]);
            $pName = (string)$pNameStmt->fetchColumn();
            if ($pName !== '') {
                $shade = trim($_POST['shade_name'] ?? 'New Shade');
                $hex = trim($_POST['hex_color'] ?? '#B85D63');
                $finish = trim($_POST['finish'] ?? 'Velvet Matte');
                $undertone = trim($_POST['undertone'] ?? 'Neutral');
                $size = trim($_POST['size_label'] ?? '4.2g');
                $mrp = (float)($_POST['mrp'] ?? 699);
                $sp = (float)($_POST['selling_price'] ?? 549);
                $stock = (int)($_POST['stock_qty'] ?? 20);
                $batch = strtoupper(trim($_POST['batch_no'] ?? ('AB' . date('ym') . random_int(10, 99))));
                $mfg = date('Y-m-d');
                $exp = $_POST['expiry_date'] ?: date('Y-m-d', strtotime('+24 months'));
                $preset = $_POST['preset_image'] ?? 'assets/images/prod-lipstick.jpg';
                $imgPath = handle_admin_upload('variant_image', $preset);
                $sku = 'AB-SH-' . random_int(1000, 9999);

                $pdo->prepare("
                    INSERT INTO product_variants (product_id, sku, shade_name, hex_color, finish, undertone, size_label, mrp, selling_price, stock_qty, batch_no, mfg_date, expiry_date, image_path, is_default)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
                ")->execute([$pid, $sku, $shade, $hex, $finish, $undertone, $size, $mrp, $sp, $stock, $batch, $mfg, $exp, $imgPath]);

                log_audit('VARIANT_ADD', 'product_variants', $pid, "Added shade/size '{$shade}' ({$size}) to '{$pName}'", '', $hex);
                set_flash('success', "Shade '{$shade}' added to {$pName}!");
            }
        } elseif ($action === 'update_variant') {
            $vid = (int)($_POST['variant_id'] ?? 0);
            $mrp = (float)($_POST['mrp'] ?? 0);
            $sp = (float)($_POST['selling_price'] ?? 0);
            $stock = max(0, (int)($_POST['stock_qty'] ?? 0));
            $exp = $_POST['expiry_date'] ?? '';

            $oldStmt = $pdo->prepare("SELECT pv.*, p.name AS product_name FROM product_variants pv JOIN products p ON p.id = pv.product_id WHERE pv.id = ?");
            $oldStmt->execute([$vid]);
            $old = $oldStmt->fetch();
            if ($old) {
                $pdo->prepare("UPDATE product_variants SET mrp = ?, selling_price = ?, stock_qty = ?, expiry_date = ? WHERE id = ?")
                    ->execute([$mrp, $sp, $stock, $exp ?: $old['expiry_date'], $vid]);

                log_audit(
                    'VARIANT_UPDATE',
                    'product_variants',
                    $vid,
                    "Updated {$old['product_name']} ({$old['shade_name']})",
                    "SP " . inr($old['selling_price']) . " • Stock {$old['stock_qty']}",
                    "SP " . inr($sp) . " • Stock {$stock}"
                );
                set_flash('success', "Updated {$old['product_name']} ({$old['shade_name']}).");
            }
        } elseif ($action === 'toggle_product') {
            $pid = (int)($_POST['product_id'] ?? 0);
            $stmt = $pdo->prepare("SELECT name, is_active FROM products WHERE id = ?");
            $stmt->execute([$pid]);
            $row = $stmt->fetch();
            if ($row) {
                $newState = (int)$row['is_active'] === 1 ? 0 : 1;
                $pdo->prepare("UPDATE products SET is_active = ? WHERE id = ?")->execute([$newState, $pid]);
                log_audit('PRODUCT_TOGGLE', 'products', $pid, "Toggled '{$row['name']}' visibility", $row['is_active'] ? 'Live' : 'Hidden', $newState ? 'Live' : 'Hidden');
                set_flash('success', "Product '{$row['name']}' is now " . ($newState ? 'LIVE' : 'HIDDEN') . '.');
            }
        }

        redirect('/admin/products');
    }

    $categories = get_categories();
    $products = $pdo->query("
        SELECT p.*, c.name AS category_name
        FROM products p
        JOIN categories c ON c.id = p.category_id
        ORDER BY p.id DESC
    ")->fetchAll();

    foreach ($products as &$p) {
        $vStmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY is_default DESC, id ASC");
        $vStmt->execute([$p['id']]);
        $p['variants'] = $vStmt->fetchAll();
    }

    render_admin('products', [
        'pageTitle'  => 'Catalog, Shades & Expiry Manager',
        'activeTab'  => 'products',
        'adminUser'  => $user,
        'categories' => $categories,
        'products'   => $products,
    ]);
}

function admin_orders(): void
{
    $user = require_admin_login();
    if (!has_permission('orders', $user) && !has_permission('orders_view', $user)) {
        require_permission('orders');
    }
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
        require_permission('orders');
        $oid = (int)($_POST['order_id'] ?? 0);
        $newStatus = $_POST['order_status'] ?? 'Pending';
        $awb = trim($_POST['awb_number'] ?? '');

        $oldStmt = $pdo->prepare("SELECT order_number, order_status, awb_number FROM orders WHERE id = ?");
        $oldStmt->execute([$oid]);
        $old = $oldStmt->fetch();
        if ($old) {
            $pdo->prepare("UPDATE orders SET order_status = ?, awb_number = ? WHERE id = ?")
                ->execute([$newStatus, $awb, $oid]);
            log_audit(
                'ORDER_UPDATE',
                'orders',
                $oid,
                "Updated order #{$old['order_number']} status",
                "{$old['order_status']} (AWB: {$old['awb_number']})",
                "{$newStatus} (AWB: {$awb})"
            );
            set_flash('success', "Order #{$old['order_number']} updated to {$newStatus}.");
        }
        redirect('/admin/orders');
    }

    $statusFilter = $_GET['status'] ?? '';
    $sql = "SELECT * FROM orders";
    $params = [];
    if ($statusFilter !== '') {
        $sql .= " WHERE order_status = ?";
        $params[] = $statusFilter;
    }
    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();

    foreach ($orders as &$o) {
        $it = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $it->execute([$o['id']]);
        $o['items'] = $it->fetchAll();
    }

    render_admin('orders', [
        'pageTitle'    => 'Orders & Dispatch Console',
        'activeTab'    => 'orders',
        'adminUser'    => $user,
        'orders'       => $orders,
        'statusFilter' => $statusFilter,
    ]);
}

function admin_invoice(): void
{
    $user = require_permission('invoice');
    $oid = (int)($_GET['id'] ?? 0);
    $stmt = db()->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$oid]);
    $order = $stmt->fetch();
    if (!$order) {
        set_flash('error', 'Order not found.');
        redirect('/admin/orders');
    }
    $itStmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $itStmt->execute([$oid]);
    $items = $itStmt->fetchAll();
    $cfg = app_config();

    require __DIR__ . '/../views/admin/invoice.php';
}

function admin_marketing(): void
{
    $user = require_admin_login();
    if (!has_permission('banners', $user) && !has_permission('coupons', $user)) {
        require_permission('banners');
    }
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
        $action = $_POST['action'] ?? '';
        if ($action === 'save_settings') {
            update_setting('announcement_text', trim($_POST['announcement_text'] ?? ''));
            update_setting('flash_sale_enabled', isset($_POST['flash_sale_enabled']) ? '1' : '0');
            update_setting('flash_sale_title', trim($_POST['flash_sale_title'] ?? ''));
            update_setting('free_shipping_threshold', (string)max(0, (int)($_POST['free_shipping_threshold'] ?? 499)));
            update_setting('free_gift_threshold', (string)max(0, (int)($_POST['free_gift_threshold'] ?? 999)));
            log_audit('SETTINGS_UPDATE', 'store_settings', null, 'Updated Announcement Strip, Flash Sale & Free Gift thresholds');
            set_flash('success', 'Storefront Offer Bar & Thresholds updated live!');
        } elseif ($action === 'toggle_banner') {
            $bid = (int)($_POST['banner_id'] ?? 0);
            $b = $pdo->prepare("SELECT title, is_active FROM banners WHERE id = ?");
            $b->execute([$bid]);
            $row = $b->fetch();
            if ($row) {
                $newState = (int)$row['is_active'] === 1 ? 0 : 1;
                $pdo->prepare("UPDATE banners SET is_active = ? WHERE id = ?")->execute([$newState, $bid]);
                log_audit('BANNER_TOGGLE', 'banners', $bid, "Toggled banner '{$row['title']}'", $row['is_active'] ? 'Live' : 'Off', $newState ? 'Live' : 'Off');
                set_flash('success', "Banner '{$row['title']}' is now " . ($newState ? 'LIVE' : 'OFF') . '.');
            }
        } elseif ($action === 'create_banner') {
            $badge = trim($_POST['badge'] ?? 'LIMITED DROP');
            $title = trim($_POST['title'] ?? '');
            $subtitle = trim($_POST['subtitle'] ?? '');
            $ctaText = trim($_POST['cta_text'] ?? 'Shop Now');
            $ctaLink = trim($_POST['cta_link'] ?? '/shop');
            $img = handle_admin_upload('banner_image', 'assets/images/hero-luxury.jpg');
            if ($title !== '') {
                $pdo->prepare("INSERT INTO banners (placement, badge, title, subtitle, cta_text, cta_link, image_path, bg_hex, is_active, sort_order) VALUES ('hero', ?, ?, ?, ?, ?, ?, '#F5EAE2', 1, 0)")
                    ->execute([$badge, $title, $subtitle, $ctaText, $ctaLink, $img]);
                log_audit('BANNER_CREATE', 'banners', (int)$pdo->lastInsertId(), "Published new hero banner '{$title}'");
                set_flash('success', "New hero banner '{$title}' published live!");
            }
        } elseif ($action === 'create_coupon') {
            $code = strtoupper(trim($_POST['code'] ?? ''));
            $desc = trim($_POST['description'] ?? '');
            $type = $_POST['discount_type'] === 'flat' ? 'flat' : 'percent';
            $val = (float)($_POST['discount_value'] ?? 15);
            $minCart = (float)($_POST['min_cart_amount'] ?? 499);
            $maxDisc = (float)($_POST['max_discount'] ?? 300);
            $exp = $_POST['expires_at'] ?: date('Y-m-d', strtotime('+3 months'));
            if ($code !== '') {
                $pdo->prepare("INSERT INTO coupons (code, description, discount_type, discount_value, min_cart_amount, max_discount, first_order_only, usage_limit, used_count, expires_at, is_active) VALUES (?, ?, ?, ?, ?, ?, 0, 1000, 0, ?, 1)")
                    ->execute([$code, $desc, $type, $val, $minCart, $maxDisc, $exp]);
                log_audit('COUPON_CREATE', 'coupons', (int)$pdo->lastInsertId(), "Created live coupon {$code}");
                set_flash('success', "Coupon {$code} is now active on checkout & cart!");
            }
        } elseif ($action === 'toggle_coupon') {
            $cid = (int)($_POST['coupon_id'] ?? 0);
            $c = $pdo->prepare("SELECT code, is_active FROM coupons WHERE id = ?");
            $c->execute([$cid]);
            $row = $c->fetch();
            if ($row) {
                $newState = (int)$row['is_active'] === 1 ? 0 : 1;
                $pdo->prepare("UPDATE coupons SET is_active = ? WHERE id = ?")->execute([$newState, $cid]);
                log_audit('COUPON_TOGGLE', 'coupons', $cid, "Toggled coupon {$row['code']}", $row['is_active'] ? 'Active' : 'Disabled', $newState ? 'Active' : 'Disabled');
                set_flash('success', "Coupon {$row['code']} updated.");
            }
        }
        redirect('/admin/marketing');
    }

    $banners = $pdo->query("SELECT * FROM banners ORDER BY sort_order ASC, id DESC")->fetchAll();
    $coupons = $pdo->query("SELECT * FROM coupons ORDER BY id DESC")->fetchAll();

    render_admin('marketing', [
        'pageTitle' => 'Banners, Flash Sales & Coupons',
        'activeTab' => 'marketing',
        'adminUser' => $user,
        'banners'   => $banners,
        'coupons'   => $coupons,
    ]);
}

function admin_reviews(): void
{
    $user = require_permission('reviews');
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
        $rid = (int)($_POST['review_id'] ?? 0);
        $status = $_POST['status'] ?? 'approved';
        if (in_array($status, ['approved', 'rejected', 'pending'], true)) {
            $pdo->prepare("UPDATE reviews SET status = ? WHERE id = ?")->execute([$status, $rid]);
            log_audit('REVIEW_MODERATE', 'reviews', $rid, "Marked review #{$rid} as {$status}");
            set_flash('success', "Review #{$rid} marked as {$status}.");
        }
        redirect('/admin/reviews');
    }

    $reviews = $pdo->query("
        SELECT r.*, p.name AS product_name
        FROM reviews r
        JOIN products p ON p.id = r.product_id
        ORDER BY CASE WHEN r.status = 'pending' THEN 0 ELSE 1 END, r.created_at DESC
    ")->fetchAll();

    render_admin('reviews', [
        'pageTitle' => 'Review & Spam Moderation',
        'activeTab' => 'reviews',
        'adminUser' => $user,
        'reviews'   => $reviews,
    ]);
}

function admin_team(): void
{
    $user = require_permission('all');
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
        $action = $_POST['action'] ?? '';
        if ($action === 'create_staff') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $roleId = (int)($_POST['role_id'] ?? 3);
            $pass = $_POST['password'] ?: 'Demo@123';
            if ($name !== '' && $email !== '') {
                try {
                    $pdo->prepare("INSERT INTO users (role_id, name, email, phone, password_hash, glow_points, is_active, created_at) VALUES (?, ?, ?, ?, ?, 0, 1, ?)")
                        ->execute([$roleId, $name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);
                    log_audit('STAFF_CREATE', 'users', (int)$pdo->lastInsertId(), "Created staff account for {$name} ({$email})");
                    set_flash('success', "Staff account '{$name}' created!");
                } catch (Throwable $ex) {
                    set_flash('error', 'Email already exists.');
                }
            }
        } elseif ($action === 'toggle_staff') {
            $uid = (int)($_POST['user_id'] ?? 0);
            if ($uid !== (int)$user['id']) {
                $stmt = $pdo->prepare("SELECT name, is_active FROM users WHERE id = ?");
                $stmt->execute([$uid]);
                $row = $stmt->fetch();
                if ($row) {
                    $newState = (int)$row['is_active'] === 1 ? 0 : 1;
                    $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ?")->execute([$newState, $uid]);
                    log_audit('STAFF_TOGGLE', 'users', $uid, "Changed {$row['name']} access", $row['is_active'] ? 'Active' : 'Suspended', $newState ? 'Active' : 'Suspended');
                    set_flash('success', "Updated access for {$row['name']}.");
                }
            }
        } elseif ($action === 'reset_password') {
            $uid = (int)($_POST['user_id'] ?? 0);
            $newPass = (string)($_POST['new_password'] ?? '');
            if ($uid > 0 && strlen($newPass) >= 4) {
                $stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
                $stmt->execute([$uid]);
                $name = (string)$stmt->fetchColumn();
                if ($name !== '') {
                    $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
                        ->execute([password_hash($newPass, PASSWORD_DEFAULT), $uid]);
                    log_audit('PASSWORD_RESET', 'users', $uid, "Updated password for {$name}");
                    set_flash('success', "Password updated for {$name}!");
                }
            }
        }
        redirect('/admin/team');
    }

    $roles = $pdo->query("SELECT * FROM roles WHERE slug != 'customer' ORDER BY id ASC")->fetchAll();
    $staff = $pdo->query("
        SELECT u.*, r.name AS role_name, r.slug AS role_slug
        FROM users u
        JOIN roles r ON r.id = u.role_id
        WHERE r.slug != 'customer'
        ORDER BY u.id ASC
    ")->fetchAll();

    render_admin('team', [
        'pageTitle' => 'Team Roles & RBAC Security',
        'activeTab' => 'team',
        'adminUser' => $user,
        'roles'     => $roles,
        'staff'     => $staff,
    ]);
}

function admin_audit(): void
{
    $user = require_permission('all');
    $logs = db()->query("SELECT * FROM audit_logs ORDER BY created_at DESC, id DESC LIMIT 100")->fetchAll();

    render_admin('audit', [
        'pageTitle' => 'Owner Security Audit Trail',
        'activeTab' => 'audit',
        'adminUser' => $user,
        'logs'      => $logs,
    ]);
}
