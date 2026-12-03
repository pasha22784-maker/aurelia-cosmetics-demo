<?php
/**
 * Storefront JSON API Endpoints (Live Search, Cart Drawer, Coupons, Batch Verify, Pincode, Reviews)
 */

function api_search(): void
{
    $q = trim($_GET['q'] ?? '');
    if ($q === '') {
        json_response(['results' => []]);
    }
    $products = get_products_with_variants(['q' => $q]);
    $out = [];
    foreach (array_slice($products, 0, 6) as $p) {
        $v = $p['default_variant'];
        $out[] = [
            'name'    => $p['name'],
            'slug'    => $p['slug'],
            'cat'     => $p['category_name'],
            'price'   => $v ? (float)$v['selling_price'] : 0,
            'mrp'     => $v ? (float)$v['mrp'] : 0,
            'shade'   => $v ? $v['shade_name'] : '',
            'image'   => $v ? $v['image_path'] : 'assets/images/prod-serum.jpg',
        ];
    }
    json_response(['results' => $out]);
}

function api_cart_get(): void
{
    $pay = strtoupper($_GET['pay'] ?? 'UPI');
    json_response(['ok' => true, 'summary' => get_cart_summary($pay)]);
}

function api_cart_add(): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $variantId = (int)($input['variant_id'] ?? 0);
    $qty = max(1, (int)($input['qty'] ?? 1));
    if ($variantId <= 0) {
        json_response(['ok' => false, 'error' => 'Invalid variant selected'], 400);
    }
    $res = cart_add_variant($variantId, $qty);
    json_response($res, $res['ok'] ? 200 : 400);
}

function api_cart_update(): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $variantId = (int)($input['variant_id'] ?? 0);
    $qty = (int)($input['qty'] ?? 0);
    $res = cart_update_qty($variantId, $qty);
    json_response($res);
}

function api_cart_gift(): void
{
    ensure_cart_init();
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $gift = trim($input['gift'] ?? 'Mini Vitamin C Serum 5ml');
    $allowed = ['Mini Vitamin C Serum 5ml', 'Mini Velvet Lip Balm 1.8g', 'Mini Salicylic Cleanser 15ml'];
    if (!in_array($gift, $allowed, true)) {
        $gift = $allowed[0];
    }
    $_SESSION['cart']['free_gift'] = $gift;
    json_response(['ok' => true, 'summary' => get_cart_summary()]);
}

function api_cart_combo(): void
{
    ensure_cart_init();
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $variantIds = $input['variant_ids'] ?? [];
    if (!is_array($variantIds) || count($variantIds) < 3) {
        json_response(['ok' => false, 'error' => 'Please select all 3 steps for your ₹999 Kit!'], 400);
    }

    $comboPrice = (float)get_setting('combo_price', '999');
    $addedTotal = 0.0;
    foreach (array_slice($variantIds, 0, 3) as $vid) {
        $vid = (int)$vid;
        $stmt = db()->prepare("SELECT selling_price, stock_qty FROM product_variants WHERE id = ?");
        $stmt->execute([$vid]);
        $row = $stmt->fetch();
        if (!$row || (int)$row['stock_qty'] <= 0) {
            json_response(['ok' => false, 'error' => 'One of the selected items is out of stock.'], 400);
        }
        $addedTotal += (float)$row['selling_price'];
    }

    foreach (array_slice($variantIds, 0, 3) as $vid) {
        cart_add_variant((int)$vid, 1, true);
    }

    $discount = max(0, $addedTotal - $comboPrice);
    $_SESSION['cart']['combo_discount'] = $discount;

    json_response(['ok' => true, 'summary' => get_cart_summary()]);
}

function api_coupon_apply(): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $code = (string)($input['code'] ?? '');
    $res = cart_apply_coupon($code);
    json_response($res, $res['ok'] ? 200 : 400);
}

function api_pincode_check(): void
{
    $pin = preg_replace('/\D/', '', (string)($_GET['code'] ?? ''));
    if (strlen($pin) !== 6) {
        json_response(['ok' => false, 'error' => 'Please enter a valid 6-digit Indian pincode.'], 400);
    }

    $first = $pin[0];
    $metros = [
        '1' => ['Delhi NCR / North India', '2–3 Days', true],
        '2' => ['UP / Uttarakhand', '3–4 Days', true],
        '3' => ['Gujarat / Rajasthan', '2–3 Days', true],
        '4' => ['Mumbai / Pune / Maharashtra', 'Next Day – 2 Days', true],
        '5' => ['Bengaluru / Hyderabad / South', '2–3 Days', true],
        '6' => ['Chennai / Kerala / TN', '2–3 Days', true],
        '7' => ['Kolkata / East India', '3–4 Days', true],
        '8' => ['Bihar / Jharkhand', '3–5 Days', true],
    ];
    $info = $metros[$first] ?? ['Pan-India Courier Zone', '4–5 Days', true];
    $etaDate = date('D, d M', strtotime('+' . ($first === '4' ? 2 : 3) . ' days'));

    json_response([
        'ok'       => true,
        'pincode'  => $pin,
        'zone'     => $info[0],
        'eta'      => "Delivery by {$etaDate} ({$info[1]})",
        'cod'      => $info[2] ? 'Cash on Delivery Available' : 'Prepaid Only',
        'prepaid'  => 'Extra 5% Instant Discount on UPI / Cards',
    ]);
}

function api_verify_batch(): void
{
    $code = strtoupper(trim((string)($_GET['code'] ?? '')));
    if ($code === '') {
        json_response(['ok' => false, 'error' => 'Enter a batch code printed on your pack (e.g., AB2610A).'], 400);
    }

    $stmt = db()->prepare("
        SELECT pv.*, p.name AS product_name
        FROM product_variants pv
        JOIN products p ON p.id = pv.product_id
        WHERE UPPER(pv.batch_no) = ?
    ");
    $stmt->execute([$code]);
    $row = $stmt->fetch();
    if (!$row) {
        json_response(['ok' => false, 'error' => "No authentic batch found for '{$code}'. Please verify the code or contact care@aureliabotanics.in."], 404);
    }

    $daysLeft = days_until_expiry($row['expiry_date']);
    json_response([
        'ok'           => true,
        'batch_no'     => $row['batch_no'],
        'product_name' => $row['product_name'],
        'shade'        => $row['shade_name'],
        'mfg_date'     => date('M Y', strtotime($row['mfg_date'])),
        'expiry_date'  => date('M Y', strtotime($row['expiry_date'])),
        'status'       => $daysLeft > 0 ? '100% Authentic • Dermatologically QC Passed' : 'Batch Expired',
        'days_left'    => $daysLeft,
    ]);
}

function api_review_submit(): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $productId = (int)($input['product_id'] ?? 0);
    $name = trim($input['reviewer_name'] ?? '');
    $skinType = trim($input['skin_type'] ?? 'Combination');
    $shade = trim($input['shade_purchased'] ?? '');
    $rating = max(1, min(5, (int)($input['rating'] ?? 5)));
    $title = trim($input['title'] ?? '');
    $comment = trim($input['comment'] ?? '');

    if ($productId <= 0 || $name === '' || $title === '' || $comment === '') {
        json_response(['ok' => false, 'error' => 'Please fill in your name, review headline, and feedback.'], 400);
    }

    $stmt = db()->prepare("
        INSERT INTO reviews (product_id, reviewer_name, skin_type, shade_purchased, rating, title, comment, is_verified_buyer, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, 1, 'pending', ?)
    ");
    $stmt->execute([$productId, $name, $skinType, $shade, $rating, $title, $comment, date('Y-m-d H:i:s')]);

    json_response([
        'ok'      => true,
        'message' => 'Thank you! Your review has been sent to Admin Moderation for spam check and will go live right after approval.',
    ]);
}
