<?php
/**
 * Storefront Pages Controller
 */

function render_storefront(string $view, array $data = []): void
{
    extract($data);
    $categories = $categories ?? get_categories();
    $cartSummary = $cartSummary ?? get_cart_summary();
    $settings = get_all_settings();
    $flash = get_flash();
    $currentUser = current_user();

    ob_start();
    require __DIR__ . "/../views/storefront/{$view}.php";
    $content = ob_get_clean();

    require __DIR__ . '/../views/layouts/storefront.php';
}

function store_home(): void
{
    $banners = get_active_banners('hero');
    $bestsellers = get_products_with_variants(['bestseller' => true]);
    $allProducts = get_products_with_variants([]);
    $reels = get_active_reels();
    $reviews = get_approved_featured_reviews(6);

    render_storefront('home', [
        'pageTitle'   => 'Aurelia Botanics — Clean Clinical Luxury Beauty',
        'activeNav'   => 'home',
        'banners'     => $banners,
        'bestsellers' => $bestsellers,
        'allProducts' => $allProducts,
        'reels'       => $reels,
        'reviews'     => $reviews,
    ]);
}

function store_shop(): void
{
    $filters = [
        'cat'        => $_GET['cat'] ?? '',
        'skin'       => $_GET['skin'] ?? '',
        'concern'    => $_GET['concern'] ?? '',
        'ingredient' => $_GET['ingredient'] ?? '',
        'q'          => $_GET['q'] ?? '',
        'sort'       => $_GET['sort'] ?? '',
        'max_price'  => $_GET['max_price'] ?? '',
    ];
    $products = get_products_with_variants($filters);

    render_storefront('shop', [
        'pageTitle' => 'Shop Clean Beauty & Shades — Aurelia Botanics',
        'activeNav' => 'shop',
        'filters'   => $filters,
        'products'  => $products,
    ]);
}

function store_product(string $slug): void
{
    $product = get_product_by_slug($slug);
    if (!$product) {
        http_response_code(404);
        render_storefront('404', ['pageTitle' => 'Product Not Found']);
        return;
    }

    $related = array_values(array_filter(
        get_products_with_variants([]),
        fn($p) => (int)$p['id'] !== (int)$product['id']
    ));
    $related = array_slice($related, 0, 4);

    render_storefront('product', [
        'pageTitle' => $product['name'] . ' — Aurelia Botanics',
        'activeNav' => 'shop',
        'product'   => $product,
        'related'   => $related,
    ]);
}

function store_quiz(): void
{
    $products = get_products_with_variants([]);
    render_storefront('quiz', [
        'pageTitle' => '2-Minute Skin & Shade Finder Quiz — Aurelia Botanics',
        'activeNav' => 'quiz',
        'products'  => $products,
    ]);
}

function store_combo(): void
{
    $products = get_products_with_variants([]);
    $step1 = [];
    $step2 = [];
    $step3 = [];
    foreach ($products as $p) {
        $cat = $p['category_slug'];
        if ($cat === 'cleansers-oils') {
            $step1[] = $p;
        } elseif ($cat === 'serums-actives') {
            $step2[] = $p;
        } else {
            $step3[] = $p;
        }
    }
    if (!$step1) $step1 = array_slice($products, 0, 3);
    if (!$step2) $step2 = array_slice($products, 2, 3);
    if (!$step3) $step3 = array_slice($products, 0, 4);

    render_storefront('combo', [
        'pageTitle' => 'Build Your Own 3-Step Routine @ ₹999 — Aurelia Botanics',
        'activeNav' => 'combo',
        'step1'     => $step1,
        'step2'     => $step2,
        'step3'     => $step3,
    ]);
}

function store_checkout(): void
{
    $paymentMethod = strtoupper($_POST['payment_method'] ?? $_GET['pay'] ?? 'UPI');
    if (!in_array($paymentMethod, ['UPI', 'CARD', 'COD'], true)) {
        $paymentMethod = 'UPI';
    }
    $summary = get_cart_summary($paymentMethod);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf()) {
            set_flash('error', 'Session expired. Please try placing your order again.');
            redirect('/checkout');
        }
        if (empty($summary['items'])) {
            set_flash('error', 'Your bag is empty. Add a product before checking out.');
            redirect('/shop');
        }

        $name = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['customer_phone'] ?? '');
        $email = trim($_POST['customer_email'] ?? '');
        $address = trim($_POST['shipping_address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? 'Maharashtra');
        $pincode = trim($_POST['pincode'] ?? '');

        if ($name === '' || $phone === '' || $address === '' || $city === '' || $pincode === '') {
            set_flash('error', 'Please fill in all delivery address fields.');
            redirect('/checkout');
        }

        $pdo = db();
        $pdo->beginTransaction();
        try {
            $orderNumber = 'AB-' . date('Y') . '-' . random_int(1100, 9999);
            $user = current_user();
            $payStatus = $paymentMethod === 'COD' ? 'COD Pending' : 'Paid';
            $orderStatus = $paymentMethod === 'COD' ? 'Pending' : 'Confirmed';
            $now = date('Y-m-d H:i:s');

            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    order_number, user_id, customer_name, customer_phone, customer_email,
                    shipping_address, city, state, pincode, payment_method, payment_status,
                    order_status, awb_number, subtotal, coupon_code, coupon_discount,
                    prepaid_discount, shipping_fee, gst_total, grand_total, free_gift_name, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '', ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $orderNumber,
                $user ? (int)$user['id'] : null,
                $name,
                $phone,
                $email,
                $address,
                $city,
                $state,
                $pincode,
                $paymentMethod,
                $payStatus,
                $orderStatus,
                $summary['subtotal'],
                $summary['coupon_code'],
                $summary['coupon_discount'] + $summary['combo_discount'],
                $summary['prepaid_discount'],
                $summary['shipping_fee'],
                $summary['gst_total'],
                $summary['grand_total'],
                $summary['free_gift_name'],
                $now,
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $stmtItem = $pdo->prepare("
                INSERT INTO order_items (
                    order_id, product_id, variant_id, product_name, variant_label,
                    hex_color, sku, hsn_code, gst_percent, unit_price, quantity, line_total
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtStock = $pdo->prepare("UPDATE product_variants SET stock_qty = CASE WHEN stock_qty - ? > 0 THEN stock_qty - ? ELSE 0 END WHERE id = ?");

            foreach ($summary['items'] as $it) {
                $label = trim($it['shade_name'] . ($it['size_label'] ? ' • ' . $it['size_label'] : ''));
                $stmtItem->execute([
                    $orderId,
                    $it['product_id'],
                    $it['variant_id'],
                    $it['product_name'],
                    $label,
                    $it['hex_color'],
                    $it['sku'],
                    $it['hsn_code'],
                    $it['gst_percent'],
                    $it['unit_price'],
                    $it['qty'],
                    $it['line_total'],
                ]);
                $stmtStock->execute([$it['qty'], $it['qty'], $it['variant_id']]);
            }

            if (!empty($summary['coupon_code'])) {
                $pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE UPPER(code) = ?")
                    ->execute([strtoupper($summary['coupon_code'])]);
            }

            if ($user) {
                $pdo->prepare("UPDATE users SET glow_points = glow_points + ? WHERE id = ?")
                    ->execute([$summary['glow_points_earn'], (int)$user['id']]);
            }

            $pdo->commit();

            $_SESSION['cart'] = [
                'items' => [],
                'coupon_code' => '',
                'free_gift' => 'Mini Vitamin C Serum 5ml',
                'combo_discount' => 0,
            ];
            $_SESSION['last_order_number'] = $orderNumber;

            redirect('/track?order=' . urlencode($orderNumber) . '&placed=1');
        } catch (Throwable $ex) {
            $pdo->rollBack();
            set_flash('error', 'Could not place order: ' . $ex->getMessage());
            redirect('/checkout');
        }
    }

    render_storefront('checkout', [
        'pageTitle'   => 'Checkout — Aurelia Botanics',
        'activeNav'   => 'cart',
        'cartSummary' => $summary,
    ]);
}

function store_track(): void
{
    $orderNum = trim($_GET['order'] ?? ($_SESSION['last_order_number'] ?? 'AB-2026-1041'));
    $placed = !empty($_GET['placed']);
    $order = null;
    $items = [];

    if ($orderNum !== '') {
        $stmt = db()->prepare("SELECT * FROM orders WHERE UPPER(order_number) = UPPER(?)");
        $stmt->execute([$orderNum]);
        $order = $stmt->fetch();
        if ($order) {
            $itStmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
            $itStmt->execute([$order['id']]);
            $items = $itStmt->fetchAll();
        }
    }

    render_storefront('track', [
        'pageTitle' => 'Track Order — Aurelia Botanics',
        'activeNav' => 'track',
        'orderNum'  => $orderNum,
        'order'     => $order,
        'items'     => $items,
        'placed'    => $placed,
    ]);
}

function store_account(): void
{
    $user = current_user();
    if (!$user) {
        redirect('/login');
    }

    $pdo = db();
    $stmt = $pdo->prepare("
        SELECT * FROM orders
        WHERE user_id = ? OR (customer_email != '' AND LOWER(customer_email) = LOWER(?))
        ORDER BY created_at DESC
    ");
    $stmt->execute([(int)$user['id'], $user['email']]);
    $orders = $stmt->fetchAll();

    foreach ($orders as &$o) {
        $itStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $itStmt->execute([$o['id']]);
        $o['items'] = $itStmt->fetchAll();
    }

    render_storefront('account', [
        'pageTitle' => 'My Beauty Account — Aurelia Botanics',
        'activeNav' => 'account',
        'user'      => $user,
        'orders'    => $orders,
    ]);
}
