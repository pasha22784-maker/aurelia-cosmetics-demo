<?php
/**
 * Storefront Catalog, Search, Cart & Checkout Domain Logic
 */

function get_categories(): array
{
    return db()->query("SELECT * FROM categories ORDER BY sort_order ASC, id ASC")->fetchAll();
}

function get_active_banners(string $placement = 'hero'): array
{
    $stmt = db()->prepare("SELECT * FROM banners WHERE placement = ? AND is_active = 1 ORDER BY sort_order ASC, id ASC");
    $stmt->execute([$placement]);
    return $stmt->fetchAll();
}

function get_products_with_variants(array $filters = []): array
{
    $pdo = db();
    $where = ["p.is_active = 1"];
    $params = [];

    if (!empty($filters['cat'])) {
        $where[] = "c.slug = ?";
        $params[] = $filters['cat'];
    }
    if (!empty($filters['skin'])) {
        $where[] = "LOWER(p.skin_types) LIKE LOWER(?)";
        $params[] = '%' . $filters['skin'] . '%';
    }
    if (!empty($filters['concern'])) {
        $where[] = "LOWER(p.concerns) LIKE LOWER(?)";
        $params[] = '%' . $filters['concern'] . '%';
    }
    if (!empty($filters['ingredient'])) {
        $where[] = "LOWER(p.key_ingredients_json) LIKE LOWER(?)";
        $params[] = '%' . $filters['ingredient'] . '%';
    }
    if (!empty($filters['type'])) {
        $where[] = "p.product_type = ?";
        $params[] = $filters['type'];
    }
    if (!empty($filters['bestseller'])) {
        $where[] = "p.is_bestseller = 1";
    }
    if (!empty($filters['q'])) {
        $q = '%' . trim($filters['q']) . '%';
        $where[] = "(LOWER(p.name) LIKE LOWER(?) OR LOWER(p.subtitle) LIKE LOWER(?) OR LOWER(p.concerns) LIKE LOWER(?) OR LOWER(p.key_ingredients_json) LIKE LOWER(?) OR EXISTS (SELECT 1 FROM product_variants pv2 WHERE pv2.product_id = p.id AND LOWER(pv2.shade_name) LIKE LOWER(?)))";
        array_push($params, $q, $q, $q, $q, $q);
    }

    $sql = "
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p
        JOIN categories c ON c.id = p.category_id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY p.is_bestseller DESC, p.is_featured DESC, p.id ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    if (!$products) {
        return [];
    }

    $ids = array_column($products, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $vStmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id IN ($placeholders) ORDER BY is_default DESC, id ASC");
    $vStmt->execute($ids);
    $variantsByProd = [];
    foreach ($vStmt->fetchAll() as $v) {
        $variantsByProd[$v['product_id']][] = $v;
    }

    // Also review stats
    $rStmt = $pdo->prepare("SELECT product_id, COUNT(*) AS rev_count, AVG(rating) AS avg_rating FROM reviews WHERE status = 'approved' AND product_id IN ($placeholders) GROUP BY product_id");
    $rStmt->execute($ids);
    $revStats = [];
    foreach ($rStmt->fetchAll() as $r) {
        $revStats[$r['product_id']] = $r;
    }

    foreach ($products as &$p) {
        $p['variants'] = $variantsByProd[$p['id']] ?? [];
        $p['default_variant'] = $p['variants'][0] ?? null;
        $p['ingredients'] = json_decode((string)$p['key_ingredients_json'], true) ?: [];
        $p['avg_rating'] = isset($revStats[$p['id']]) ? round((float)$revStats[$p['id']]['avg_rating'], 1) : 4.8;
        $p['review_count'] = isset($revStats[$p['id']]) ? (int)$revStats[$p['id']]['rev_count'] : 12;
    }

    // Optional price / undertone post-filter & sorting
    if (!empty($filters['max_price'])) {
        $maxP = (float)$filters['max_price'];
        $products = array_values(array_filter($products, fn($p) => $p['default_variant'] && (float)$p['default_variant']['selling_price'] <= $maxP));
    }
    if (!empty($filters['sort'])) {
        if ($filters['sort'] === 'price_asc') {
            usort($products, fn($a, $b) => ($a['default_variant']['selling_price'] ?? 0) <=> ($b['default_variant']['selling_price'] ?? 0));
        } elseif ($filters['sort'] === 'price_desc') {
            usort($products, fn($a, $b) => ($b['default_variant']['selling_price'] ?? 0) <=> ($a['default_variant']['selling_price'] ?? 0));
        }
    }

    return $products;
}

function get_product_by_slug(string $slug): ?array
{
    $pdo = db();
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p
        JOIN categories c ON c.id = p.category_id
        WHERE p.slug = ? AND p.is_active = 1
    ");
    $stmt->execute([$slug]);
    $product = $stmt->fetch();
    if (!$product) {
        return null;
    }

    $vStmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY is_default DESC, id ASC");
    $vStmt->execute([$product['id']]);
    $product['variants'] = $vStmt->fetchAll();
    $product['default_variant'] = $product['variants'][0] ?? null;
    $product['ingredients'] = json_decode((string)$product['key_ingredients_json'], true) ?: [];

    $rStmt = $pdo->prepare("SELECT * FROM reviews WHERE product_id = ? AND status = 'approved' ORDER BY created_at DESC");
    $rStmt->execute([$product['id']]);
    $product['reviews'] = $rStmt->fetchAll();

    $sum = 0;
    foreach ($product['reviews'] as $rv) {
        $sum += (int)$rv['rating'];
    }
    $product['review_count'] = count($product['reviews']);
    $product['avg_rating'] = $product['review_count'] > 0 ? round($sum / $product['review_count'], 1) : 4.9;

    return $product;
}

function get_active_reels(): array
{
    $sql = "
        SELECT r.*, p.name AS product_name, p.slug AS product_slug,
               pv.shade_name, pv.hex_color, pv.selling_price, pv.mrp, pv.image_path AS variant_image
        FROM reels r
        JOIN products p ON p.id = r.product_id
        JOIN product_variants pv ON pv.id = r.variant_id
        WHERE r.is_active = 1 AND p.is_active = 1
        ORDER BY r.id ASC
    ";
    return db()->query($sql)->fetchAll();
}

function get_approved_featured_reviews(int $limit = 6): array
{
    $stmt = db()->prepare("
        SELECT r.*, p.name AS product_name, p.slug AS product_slug
        FROM reviews r
        JOIN products p ON p.id = r.product_id
        WHERE r.status = 'approved' AND r.rating >= 4
        ORDER BY r.created_at DESC
        LIMIT ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// --- Session Cart Engine ---

function ensure_cart_init(): void
{
    start_safe_session();
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [
            'items' => [],
            'coupon_code' => '',
            'free_gift' => 'Mini Vitamin C Serum 5ml',
            'combo_discount' => 0,
        ];
    }
}

function cart_add_variant(int $variantId, int $qty = 1, bool $isCombo = false): array
{
    ensure_cart_init();
    $stmt = db()->prepare("
        SELECT pv.*, p.name AS product_name, p.slug AS product_slug, p.hsn_code, p.gst_percent
        FROM product_variants pv
        JOIN products p ON p.id = pv.product_id
        WHERE pv.id = ? AND p.is_active = 1
    ");
    $stmt->execute([$variantId]);
    $v = $stmt->fetch();
    if (!$v) {
        return ['ok' => false, 'error' => 'Selected shade/product is unavailable.'];
    }
    if ((int)$v['stock_qty'] <= 0) {
        return ['ok' => false, 'error' => 'Sorry, this shade just went out of stock!'];
    }

    $key = (string)$variantId;
    $existingQty = $_SESSION['cart']['items'][$key]['qty'] ?? 0;
    $newQty = min((int)$v['stock_qty'], max(1, $existingQty + $qty));

    $_SESSION['cart']['items'][$key] = [
        'variant_id' => $variantId,
        'qty' => $newQty,
        'is_combo' => $isCombo || !empty($_SESSION['cart']['items'][$key]['is_combo']),
    ];

    return ['ok' => true, 'summary' => get_cart_summary()];
}

function cart_update_qty(int $variantId, int $qty): array
{
    ensure_cart_init();
    $key = (string)$variantId;
    if ($qty <= 0) {
        unset($_SESSION['cart']['items'][$key]);
    } elseif (isset($_SESSION['cart']['items'][$key])) {
        $stmt = db()->prepare("SELECT stock_qty FROM product_variants WHERE id = ?");
        $stmt->execute([$variantId]);
        $stock = (int)$stmt->fetchColumn();
        $_SESSION['cart']['items'][$key]['qty'] = max(1, min($stock ?: 10, $qty));
    }
    return ['ok' => true, 'summary' => get_cart_summary()];
}

function cart_apply_coupon(string $code): array
{
    ensure_cart_init();
    $code = strtoupper(trim($code));
    if ($code === '') {
        $_SESSION['cart']['coupon_code'] = '';
        return ['ok' => true, 'message' => 'Coupon removed', 'summary' => get_cart_summary()];
    }

    $stmt = db()->prepare("SELECT * FROM coupons WHERE UPPER(code) = ? AND is_active = 1");
    $stmt->execute([$code]);
    $coupon = $stmt->fetch();
    if (!$coupon) {
        return ['ok' => false, 'error' => 'Invalid or expired coupon code. Try GLOW20 or FIRST100.'];
    }
    if ($coupon['expires_at'] < date('Y-m-d')) {
        return ['ok' => false, 'error' => 'This promo code has expired.'];
    }

    $summary = get_cart_summary();
    if ($summary['subtotal'] < (float)$coupon['min_cart_amount']) {
        return [
            'ok' => false,
            'error' => "Add " . inr($coupon['min_cart_amount'] - $summary['subtotal']) . " more to unlock {$coupon['code']}!",
        ];
    }

    $_SESSION['cart']['coupon_code'] = $coupon['code'];
    return ['ok' => true, 'message' => "Coupon {$coupon['code']} applied!", 'summary' => get_cart_summary()];
}

function get_cart_summary(string $paymentMethod = 'UPI'): array
{
    ensure_cart_init();
    $pdo = db();
    $cartItems = $_SESSION['cart']['items'] ?? [];
    $items = [];
    $subtotal = 0.0;
    $mrpTotal = 0.0;
    $totalQty = 0;
    $comboEligibleItems = 0;

    if ($cartItems) {
        $ids = array_map('intval', array_keys($cartItems));
        $ph = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("
            SELECT pv.*, p.name AS product_name, p.slug AS product_slug, p.hsn_code, p.gst_percent
            FROM product_variants pv
            JOIN products p ON p.id = pv.product_id
            WHERE pv.id IN ($ph)
        ");
        $stmt->execute($ids);
        $byId = [];
        foreach ($stmt->fetchAll() as $row) {
            $byId[(int)$row['id']] = $row;
        }

        foreach ($cartItems as $k => $entry) {
            $vid = (int)$entry['variant_id'];
            if (!isset($byId[$vid])) {
                unset($_SESSION['cart']['items'][$k]);
                continue;
            }
            $v = $byId[$vid];
            $qty = min((int)$v['stock_qty'], max(1, (int)$entry['qty']));
            if ($qty <= 0) {
                continue;
            }
            $lineTotal = (float)$v['selling_price'] * $qty;
            $lineMrp = (float)$v['mrp'] * $qty;
            $subtotal += $lineTotal;
            $mrpTotal += $lineMrp;
            $totalQty += $qty;
            if (!empty($entry['is_combo'])) {
                $comboEligibleItems += $qty;
            }

            $items[] = [
                'product_id'   => (int)$v['product_id'],
                'variant_id'   => $vid,
                'product_name' => $v['product_name'],
                'product_slug' => $v['product_slug'],
                'shade_name'   => $v['shade_name'],
                'hex_color'    => $v['hex_color'],
                'size_label'   => $v['size_label'],
                'sku'          => $v['sku'],
                'hsn_code'     => $v['hsn_code'],
                'gst_percent'  => (float)$v['gst_percent'],
                'mrp'          => (float)$v['mrp'],
                'unit_price'   => (float)$v['selling_price'],
                'qty'          => $qty,
                'stock_qty'    => (int)$v['stock_qty'],
                'line_total'   => $lineTotal,
                'image_path'   => $v['image_path'],
                'is_combo'     => !empty($entry['is_combo']),
            ];
        }
    }

    // Combo bundle savings if >= 3 combo-tagged items (3 items @ 999)
    $comboDiscount = (float)($_SESSION['cart']['combo_discount'] ?? 0);
    if ($comboEligibleItems < 3) {
        $comboDiscount = 0;
        $_SESSION['cart']['combo_discount'] = 0;
    }

    $freeShipThreshold = (float)get_setting('free_shipping_threshold', '499');
    $freeGiftThreshold = (float)get_setting('free_gift_threshold', '999');

    $couponCode = $_SESSION['cart']['coupon_code'] ?? '';
    $couponDiscount = 0.0;
    if ($couponCode !== '' && $subtotal > 0) {
        $cStmt = $pdo->prepare("SELECT * FROM coupons WHERE UPPER(code) = ? AND is_active = 1");
        $cStmt->execute([strtoupper($couponCode)]);
        $c = $cStmt->fetch();
        if ($c && $subtotal >= (float)$c['min_cart_amount'] && $c['expires_at'] >= date('Y-m-d')) {
            if ($c['discount_type'] === 'percent') {
                $couponDiscount = round($subtotal * ((float)$c['discount_value'] / 100));
                if ((float)$c['max_discount'] > 0) {
                    $couponDiscount = min($couponDiscount, (float)$c['max_discount']);
                }
            } else {
                $couponDiscount = (float)$c['discount_value'];
            }
        } else {
            $couponCode = '';
            $_SESSION['cart']['coupon_code'] = '';
        }
    }

    $afterCoupon = max(0, $subtotal - $couponDiscount - $comboDiscount);
    $prepaidDiscount = ($paymentMethod !== 'COD' && $afterCoupon > 0) ? round($afterCoupon * 0.05) : 0;
    $shippingFee = ($subtotal === 0.0 || $subtotal >= $freeShipThreshold) ? 0.0 : 49.0;
    $grandTotal = max(0, $afterCoupon - $prepaidDiscount + $shippingFee);

    // Inclusive GST extraction (18% standard cosmetics)
    $gstTotal = round($grandTotal - ($grandTotal / 1.18), 2);
    $unlockedGift = $subtotal >= $freeGiftThreshold;

    return [
        'items'                   => $items,
        'item_count'              => $totalQty,
        'mrp_total'               => $mrpTotal,
        'subtotal'                => $subtotal,
        'combo_discount'          => $comboDiscount,
        'coupon_code'             => $couponCode,
        'coupon_discount'         => $couponDiscount,
        'prepaid_discount'        => $prepaidDiscount,
        'shipping_fee'            => $shippingFee,
        'gst_total'               => $gstTotal,
        'grand_total'             => $grandTotal,
        'free_shipping_threshold' => $freeShipThreshold,
        'free_gift_threshold'     => $freeGiftThreshold,
        'shipping_remaining'      => max(0, $freeShipThreshold - $subtotal),
        'gift_remaining'          => max(0, $freeGiftThreshold - $subtotal),
        'unlocked_shipping'       => $subtotal >= $freeShipThreshold,
        'unlocked_gift'           => $unlockedGift,
        'free_gift_name'          => $unlockedGift ? ($_SESSION['cart']['free_gift'] ?? 'Mini Vitamin C Serum 5ml') : '',
        'glow_points_earn'        => (int)floor($grandTotal / 20),
    ];
}
