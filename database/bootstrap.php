<?php
/**
 * Database Bootstrap & Rich Demo Seeder
 * Works identically for SQLite (zero-config default) and MySQL 8.x.
 */

function create_sqlite_schema(PDO $pdo): void
{
    $statements = [
        "CREATE TABLE IF NOT EXISTS roles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT NOT NULL UNIQUE,
            name TEXT NOT NULL,
            description TEXT DEFAULT '',
            permissions_json TEXT NOT NULL
        )",
        "CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            role_id INTEGER NOT NULL,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            phone TEXT DEFAULT '',
            password_hash TEXT NOT NULL,
            glow_points INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            created_at TEXT NOT NULL,
            FOREIGN KEY (role_id) REFERENCES roles(id)
        )",
        "CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            icon TEXT DEFAULT '✨',
            description TEXT DEFAULT '',
            sort_order INTEGER NOT NULL DEFAULT 0
        )",
        "CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NOT NULL,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            subtitle TEXT DEFAULT '',
            description TEXT,
            product_type TEXT NOT NULL DEFAULT 'skincare',
            skin_types TEXT DEFAULT 'All Skin Types',
            concerns TEXT DEFAULT '',
            key_ingredients_json TEXT,
            free_from_tags TEXT DEFAULT 'Paraben-Free,Cruelty-Free,Dermatologically Tested,100% Vegan',
            how_to_use TEXT,
            hsn_code TEXT DEFAULT '330499',
            gst_percent REAL NOT NULL DEFAULT 18.00,
            is_featured INTEGER NOT NULL DEFAULT 0,
            is_bestseller INTEGER NOT NULL DEFAULT 0,
            is_active INTEGER NOT NULL DEFAULT 1,
            created_at TEXT NOT NULL,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        )",
        "CREATE TABLE IF NOT EXISTS product_variants (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            product_id INTEGER NOT NULL,
            sku TEXT NOT NULL UNIQUE,
            shade_name TEXT NOT NULL,
            hex_color TEXT DEFAULT '',
            finish TEXT DEFAULT '',
            undertone TEXT DEFAULT '',
            size_label TEXT DEFAULT '',
            mrp REAL NOT NULL,
            selling_price REAL NOT NULL,
            stock_qty INTEGER NOT NULL DEFAULT 0,
            batch_no TEXT NOT NULL,
            mfg_date TEXT NOT NULL,
            expiry_date TEXT NOT NULL,
            image_path TEXT NOT NULL,
            is_default INTEGER NOT NULL DEFAULT 0,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS banners (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            placement TEXT NOT NULL DEFAULT 'hero',
            badge TEXT DEFAULT '',
            title TEXT NOT NULL,
            subtitle TEXT DEFAULT '',
            cta_text TEXT DEFAULT 'Shop Now',
            cta_link TEXT DEFAULT '/shop',
            image_path TEXT DEFAULT '',
            bg_hex TEXT DEFAULT '#F6ECE5',
            is_active INTEGER NOT NULL DEFAULT 1,
            sort_order INTEGER NOT NULL DEFAULT 0
        )",
        "CREATE TABLE IF NOT EXISTS coupons (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            code TEXT NOT NULL UNIQUE,
            description TEXT DEFAULT '',
            discount_type TEXT NOT NULL DEFAULT 'percent',
            discount_value REAL NOT NULL,
            min_cart_amount REAL NOT NULL DEFAULT 0,
            max_discount REAL NOT NULL DEFAULT 0,
            first_order_only INTEGER NOT NULL DEFAULT 0,
            usage_limit INTEGER NOT NULL DEFAULT 500,
            used_count INTEGER NOT NULL DEFAULT 0,
            expires_at TEXT NOT NULL,
            is_active INTEGER NOT NULL DEFAULT 1
        )",
        "CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_number TEXT NOT NULL UNIQUE,
            user_id INTEGER NULL,
            customer_name TEXT NOT NULL,
            customer_phone TEXT NOT NULL,
            customer_email TEXT DEFAULT '',
            shipping_address TEXT NOT NULL,
            city TEXT NOT NULL,
            state TEXT NOT NULL,
            pincode TEXT NOT NULL,
            payment_method TEXT NOT NULL DEFAULT 'UPI',
            payment_status TEXT NOT NULL DEFAULT 'Paid',
            order_status TEXT NOT NULL DEFAULT 'Pending',
            awb_number TEXT DEFAULT '',
            subtotal REAL NOT NULL,
            coupon_code TEXT DEFAULT '',
            coupon_discount REAL NOT NULL DEFAULT 0,
            prepaid_discount REAL NOT NULL DEFAULT 0,
            shipping_fee REAL NOT NULL DEFAULT 0,
            gst_total REAL NOT NULL DEFAULT 0,
            grand_total REAL NOT NULL,
            free_gift_name TEXT DEFAULT '',
            created_at TEXT NOT NULL
        )",
        "CREATE TABLE IF NOT EXISTS order_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            variant_id INTEGER NOT NULL,
            product_name TEXT NOT NULL,
            variant_label TEXT NOT NULL,
            hex_color TEXT DEFAULT '',
            sku TEXT NOT NULL,
            hsn_code TEXT DEFAULT '330499',
            gst_percent REAL NOT NULL DEFAULT 18.00,
            unit_price REAL NOT NULL,
            quantity INTEGER NOT NULL,
            line_total REAL NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS reviews (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            product_id INTEGER NOT NULL,
            reviewer_name TEXT NOT NULL,
            skin_type TEXT DEFAULT 'Combination',
            shade_purchased TEXT DEFAULT '',
            rating INTEGER NOT NULL DEFAULT 5,
            title TEXT NOT NULL,
            comment TEXT NOT NULL,
            is_verified_buyer INTEGER NOT NULL DEFAULT 1,
            status TEXT NOT NULL DEFAULT 'approved',
            created_at TEXT NOT NULL,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )",
        "CREATE TABLE IF NOT EXISTS reels (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            creator_handle TEXT NOT NULL,
            duration_label TEXT DEFAULT '0:24',
            views_label TEXT DEFAULT '48K',
            product_id INTEGER NOT NULL,
            variant_id INTEGER NOT NULL,
            badge_text TEXT DEFAULT 'Trending Look',
            poster_image TEXT NOT NULL,
            is_active INTEGER NOT NULL DEFAULT 1
        )",
        "CREATE TABLE IF NOT EXISTS audit_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NULL,
            user_name TEXT NOT NULL,
            role_name TEXT NOT NULL,
            action TEXT NOT NULL,
            entity_type TEXT NOT NULL,
            entity_id INTEGER NULL,
            summary TEXT NOT NULL,
            old_val TEXT,
            new_val TEXT,
            created_at TEXT NOT NULL
        )",
        "CREATE TABLE IF NOT EXISTS store_settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT NOT NULL
        )"
    ];

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }
}

function ensure_support_role_seeded(PDO $pdo): void
{
    $stmt = $pdo->prepare("SELECT id FROM roles WHERE slug = ?");
    $stmt->execute(['support_staff']);
    $supportRoleId = (int)$stmt->fetchColumn();
    if ($supportRoleId === 0) {
        $pdo->prepare("INSERT INTO roles (slug, name, description, permissions_json) VALUES (?, ?, ?, ?)")
            ->execute([
                'support_staff',
                'Customer Support Staff',
                'Moderate customer reviews, check order statuses & assist buyers',
                json_encode(['dashboard_limited', 'reviews', 'orders_view']),
            ]);
        $supportRoleId = (int)$pdo->lastInsertId();
    }

    $uStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(?)");
    $uStmt->execute(['support@aurelia.in']);
    if ((int)$uStmt->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO users (role_id, name, email, phone, password_hash, glow_points, is_active, created_at) VALUES (?, ?, ?, ?, ?, 0, 1, ?)")
            ->execute([
                $supportRoleId,
                'Kavya Rao (Support)',
                'support@aurelia.in',
                '9820451204',
                password_hash('Demo@123', PASSWORD_DEFAULT),
                date('Y-m-d H:i:s'),
            ]);
    }
}

function seed_demo_data(PDO $pdo): void
{
    $count = (int)$pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn();
    if ($count > 0) {
        ensure_support_role_seeded($pdo);
        return;
    }

    $now = date('Y-m-d H:i:s');
    $freshMfg = date('Y-m-d', strtotime('-45 days'));
    $freshExp = date('Y-m-d', strtotime('+22 months'));
    $nearExp1 = date('Y-m-d', strtotime('+34 days'));
    $nearExp2 = date('Y-m-d', strtotime('+48 days'));
    $futureCoupon = date('Y-m-d', strtotime('+6 months'));

    // 1. Roles
    $roles = [
        ['super_admin', 'Super Admin (Owner)', 'Full access to pricing, catalog, staff, revenue & audit logs', json_encode(['all'])],
        ['catalog_manager', 'Catalog & Pricing Manager', 'Add/edit products, shades, pricing, batch & expiry', json_encode(['dashboard', 'products', 'inventory'])],
        ['order_staff', 'Order & Dispatch Staff', 'Pack/ship orders, add AWB & print GST invoices only', json_encode(['dashboard_limited', 'orders', 'invoice'])],
        ['marketing_manager', 'Marketing & Content Manager', 'Manage banners, flash sales, coupons & review moderation', json_encode(['dashboard_limited', 'banners', 'coupons', 'reviews'])],
        ['support_staff', 'Customer Support Staff', 'Moderate customer reviews, check order statuses & assist buyers', json_encode(['dashboard_limited', 'reviews', 'orders_view'])],
        ['customer', 'Beauty Member', 'Storefront beauty shopper', json_encode(['storefront'])],
    ];
    $stmtRole = $pdo->prepare("INSERT INTO roles (slug, name, description, permissions_json) VALUES (?, ?, ?, ?)");
    $roleIds = [];
    foreach ($roles as $r) {
        $stmtRole->execute($r);
        $roleIds[$r[0]] = (int)$pdo->lastInsertId();
    }

    // 2. Users (Password for all demo accounts: Demo@123)
    $hash = password_hash('Demo@123', PASSWORD_DEFAULT);
    $users = [
        [$roleIds['super_admin'], 'Ananya Sharma (Owner)', 'owner@aurelia.in', '9820451200', $hash, 1250],
        [$roleIds['order_staff'], 'Rohan Verma (Dispatch)', 'orders@aurelia.in', '9820451201', $hash, 0],
        [$roleIds['catalog_manager'], 'Meera Nair (Catalog)', 'catalog@aurelia.in', '9820451202', $hash, 0],
        [$roleIds['marketing_manager'], 'Kabir Mehta (Growth)', 'marketing@aurelia.in', '9820451203', $hash, 0],
        [$roleIds['support_staff'], 'Kavya Rao (Support)', 'support@aurelia.in', '9820451204', $hash, 0],
        [$roleIds['customer'], 'Priya Kapoor', 'priya@gmail.com', '9811223344', $hash, 340],
    ];
    $stmtUser = $pdo->prepare("INSERT INTO users (role_id, name, email, phone, password_hash, glow_points, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, ?)");
    $userIds = [];
    foreach ($users as $u) {
        $stmtUser->execute([$u[0], $u[1], $u[2], $u[3], $u[4], $u[5], $now]);
        $userIds[$u[2]] = (int)$pdo->lastInsertId();
    }

    // 3. Categories
    $cats = [
        ['Lip & Cheek', 'lip-cheek', '💄', 'Weightless velvet mattes, satin tints & skin-first lip color', 1],
        ['Serums & Actives', 'serums-actives', '✨', 'Clinical-grade Vitamin C, Niacinamide & Peptides', 2],
        ['Face Base & SPF', 'face-base-spf', '☀️', 'Indian-undertone skin tints & invisible ceramide sunscreens', 3],
        ['Cleansers & Elixirs', 'cleansers-oils', '🌿', 'Barrier-safe cleansers, eye elixirs & bridal facial oils', 4],
    ];
    $stmtCat = $pdo->prepare("INSERT INTO categories (name, slug, icon, description, sort_order) VALUES (?, ?, ?, ?, ?)");
    $catIds = [];
    foreach ($cats as $c) {
        $stmtCat->execute($c);
        $catIds[$c[1]] = (int)$pdo->lastInsertId();
    }

    // 4. Products & Variants
    $productsData = [
        [
            'category' => 'lip-cheek',
            'name' => 'Velvet Matte Cloud Lipstick',
            'slug' => 'velvet-matte-cloud-lipstick',
            'subtitle' => '12-Hr Transfer-Proof Lip Color with Jojoba & Vitamin E',
            'description' => 'Whipped velvet pigment engineered for Indian skin undertones. Delivers rich one-stroke payoff without drying or cracking lips.',
            'type' => 'makeup',
            'skin_types' => 'All Skin Types,Dry Skin,Sensitive Skin',
            'concerns' => 'Bridal Glow,Long-Wear Matte,Dry Lips',
            'ingredients' => [
                ['name' => 'Cold-Pressed Jojoba Oil', 'pct' => '3%', 'benefit' => 'Locks moisture for zero-crack comfort'],
                ['name' => 'Natural Vitamin E', 'pct' => '1.5%', 'benefit' => 'Antioxidant lip nourishment'],
                ['name' => 'Micro-Velvet Minerals', 'pct' => 'Pure', 'benefit' => 'True one-swipe intense pigment'],
            ],
            'how_to_use' => 'Glide directly from the bullet starting at the cupid bow. Blot once for a soft-focus stain or layer for bold evening glam.',
            'hsn' => '330410',
            'gst' => 18.0,
            'featured' => 1,
            'bestseller' => 1,
            'variants' => [
                ['AB-LIP-01', 'Crimson Rani', '#9E1B32', 'Velvet Matte', 'Warm', '4.2g', 699, 549, 42, 'AB2610A', $freshMfg, $freshExp, 'assets/images/prod-lipstick.jpg', 1],
                ['AB-LIP-02', 'Rosewood Nude', '#B85D63', 'Velvet Matte', 'Neutral', '4.2g', 699, 549, 28, 'AB2610B', $freshMfg, $freshExp, 'assets/images/prod-lipstick.jpg', 0],
                ['AB-LIP-03', 'Berry Wine', '#6D2E46', 'Velvet Matte', 'Cool', '4.2g', 699, 549, 3, 'AB2608C', $freshMfg, $freshExp, 'assets/images/prod-lipstick.jpg', 0],
                ['AB-LIP-04', 'Caramel Chai', '#B9654A', 'Velvet Matte', 'Warm', '4.2g', 699, 529, 19, 'AB2610D', $freshMfg, $freshExp, 'assets/images/prod-lipstick.jpg', 0],
                ['AB-LIP-05', 'Blush Peony', '#D97B89', 'Soft Satin', 'Cool', '4.2g', 699, 549, 31, 'AB2610E', $freshMfg, $freshExp, 'assets/images/prod-lipstick.jpg', 0],
            ],
        ],
        [
            'category' => 'lip-cheek',
            'name' => 'Silk Dew Cheek & Lip Tint',
            'slug' => 'silk-dew-cheek-lip-tint',
            'subtitle' => 'Serum-Infused Buildable Flush with Squalane',
            'description' => 'Featherlight liquid-cream tint that melts seamlessly over bare skin or foundation for a lit-from-within dewy flush.',
            'type' => 'makeup',
            'skin_types' => 'All Skin Types,Dry Skin,Combination',
            'concerns' => 'Bridal Glow,Dullness,No-Makeup Look',
            'ingredients' => [
                ['name' => 'Plant Squalane', 'pct' => '4%', 'benefit' => 'Seamless blend without patchiness'],
                ['name' => 'Hyaluronic Microspheres', 'pct' => '1%', 'benefit' => 'Plumping dewy bounce'],
            ],
            'how_to_use' => 'Tap 2 dots on apples of cheeks and blend upward with fingertips or a damp sponge.',
            'hsn' => '330420',
            'gst' => 18.0,
            'featured' => 1,
            'bestseller' => 1,
            'variants' => [
                ['AB-TNT-01', 'Peachy Flush', '#DF6C74', 'Dewy Silk', 'Warm', '10ml', 649, 499, 36, 'AB2611A', $freshMfg, $freshExp, 'assets/images/prod-foundation.jpg', 1],
                ['AB-TNT-02', 'Plum Pop', '#9B3E60', 'Dewy Silk', 'Cool', '10ml', 649, 499, 24, 'AB2611B', $freshMfg, $freshExp, 'assets/images/prod-foundation.jpg', 0],
                ['AB-TNT-03', 'Coral Sun', '#E27A58', 'Dewy Silk', 'Warm', '10ml', 649, 499, 14, 'AB2611C', $freshMfg, $freshExp, 'assets/images/prod-foundation.jpg', 0],
            ],
        ],
        [
            'category' => 'face-base-spf',
            'name' => 'HD Luminous Skin Tint Foundation',
            'slug' => 'hd-luminous-skin-tint-foundation',
            'subtitle' => 'Breathable Second-Skin Coverage + Niacinamide',
            'description' => 'Custom-calibrated across 4 authentic Indian undertones so it never turns grey or ashy in humid weather.',
            'type' => 'makeup',
            'skin_types' => 'All Skin Types,Oily Skin,Combination',
            'concerns' => 'Pigmentation,Bridal Glow,Uneven Tone',
            'ingredients' => [
                ['name' => 'Niacinamide B3', 'pct' => '2%', 'benefit' => 'Blurs pores & balances oil'],
                ['name' => 'SPF Mineral Shield', 'pct' => 'SPF 25', 'benefit' => 'Zero flashback photography finish'],
            ],
            'how_to_use' => 'Pump once onto back of hand and buff outward from center of face.',
            'hsn' => '330499',
            'gst' => 18.0,
            'featured' => 1,
            'bestseller' => 0,
            'variants' => [
                ['AB-FND-01', '01 Ivory Warm', '#E7C1A1', 'Natural Satin', 'Warm', '30ml', 999, 799, 18, 'AB2610F', $freshMfg, $freshExp, 'assets/images/prod-foundation.jpg', 1],
                ['AB-FND-02', '02 Golden Honey', '#D4A17A', 'Natural Satin', 'Warm', '30ml', 999, 799, 26, 'AB2610G', $freshMfg, $freshExp, 'assets/images/prod-foundation.jpg', 0],
                ['AB-FND-03', '03 Caramel Wheat', '#B37B54', 'Natural Satin', 'Neutral', '30ml', 999, 799, 22, 'AB2610H', $freshMfg, $freshExp, 'assets/images/prod-foundation.jpg', 0],
                ['AB-FND-04', '04 Espresso Rich', '#855336', 'Natural Satin', 'Warm', '30ml', 999, 799, 12, 'AB2610J', $freshMfg, $freshExp, 'assets/images/prod-foundation.jpg', 0],
            ],
        ],
        [
            'category' => 'serums-actives',
            'name' => '20% Vitamin C + Ferulic Radiance Serum',
            'slug' => 'vitamin-c-ferulic-radiance-serum',
            'subtitle' => 'Clinical Brightening Dropper for Dark Spots & Glow',
            'description' => 'Stabilized Ethyl Ascorbic Acid paired with Ferulic Acid and Kakadu Plum to visibly fade sun spots and deliver glass-skin luminosity in 28 days.',
            'type' => 'skincare',
            'skin_types' => 'All Skin Types,Dry Skin,Combination',
            'concerns' => 'Dullness,Pigmentation,Dark Spots,Bridal Glow',
            'ingredients' => [
                ['name' => 'Ethyl Ascorbic Acid', 'pct' => '20%', 'benefit' => 'Targets melanin & stubborn dark spots'],
                ['name' => 'Ferulic Acid', 'pct' => '0.5%', 'benefit' => 'Boosts stability & sun-damage repair'],
                ['name' => 'Kakadu Plum Extract', 'pct' => '2%', 'benefit' => '100x natural Vitamin C antioxidant'],
            ],
            'how_to_use' => 'Apply 3–4 drops on cleansed damp skin every morning before moisturizer and sunscreen.',
            'hsn' => '330499',
            'gst' => 18.0,
            'featured' => 1,
            'bestseller' => 1,
            'variants' => [
                ['AB-VTC-30', '30ml Standard Dropper', '#F4B942', 'Lightweight Serum', 'All', '30ml', 899, 699, 40, 'AB2611V', $freshMfg, $freshExp, 'assets/images/prod-serum.jpg', 1],
                ['AB-VTC-50', '50ml Value Batch', '#F4B942', 'Lightweight Serum', 'All', '50ml', 1299, 999, 15, 'AB2501V', '2025-02-01', $nearExp1, 'assets/images/prod-serum.jpg', 0],
            ],
        ],
        [
            'category' => 'serums-actives',
            'name' => '10% Niacinamide + 1% Zinc Pore Serum',
            'slug' => 'niacinamide-zinc-pore-serum',
            'subtitle' => 'Oil-Control & Acne Mark Clarifying Formula',
            'description' => 'Dermatologist-tested blemish & sebum balancer that tightens enlarged pores, calms active redness, and strengthens the skin barrier.',
            'type' => 'skincare',
            'skin_types' => 'Oily Skin,Combination,Sensitive Skin',
            'concerns' => 'Acne Control,Open Pores,Oily Skin,Pigmentation',
            'ingredients' => [
                ['name' => 'Pharmaceutical Niacinamide', 'pct' => '10%', 'benefit' => 'Balances sebum & fades acne marks'],
                ['name' => 'Zinc PCA', 'pct' => '1%', 'benefit' => 'Controls shine & prevents breakouts'],
                ['name' => 'Centella Asiatica', 'pct' => '2%', 'benefit' => 'Soothes inflamed skin'],
            ],
            'how_to_use' => 'Use 3 drops AM & PM after cleansing. Follow with Hyaluronic Barrier Cream.',
            'hsn' => '330499',
            'gst' => 18.0,
            'featured' => 1,
            'bestseller' => 1,
            'variants' => [
                ['AB-NIA-30', '30ml Dropper', '#DDE6E2', 'Water-Gel', 'All', '30ml', 699, 549, 4, 'AB2609N', $freshMfg, $freshExp, 'assets/images/prod-serum.jpg', 1],
            ],
        ],
        [
            'category' => 'face-base-spf',
            'name' => 'Hyaluronic + 5 Ceramide Cloud Cream',
            'slug' => 'hyaluronic-ceramide-cloud-cream',
            'subtitle' => '72-Hour Non-Sticky Barrier Repair Moisturizer',
            'description' => 'Weightless whipped gel-cream packed with 5 bio-identical Ceramides and Multi-Molecular Hyaluronic Acid for bouncy hydration.',
            'type' => 'skincare',
            'skin_types' => 'Dry Skin,Sensitive Skin,Combination,All Skin Types',
            'concerns' => 'Dryness,Barrier Repair,Anti-Aging',
            'ingredients' => [
                ['name' => '5 Essential Ceramides', 'pct' => '2%', 'benefit' => 'Rebuilds damaged moisture barrier'],
                ['name' => 'Multi-Weight Hyaluronic', 'pct' => '1.5%', 'benefit' => 'Deep plumping hydration'],
            ],
            'how_to_use' => 'Massage a coin-sized amount over face and neck morning and night.',
            'hsn' => '330499',
            'gst' => 18.0,
            'featured' => 0,
            'bestseller' => 1,
            'variants' => [
                ['AB-CRM-50', '50g Frosted Jar', '#F5EFEA', 'Whipped Gel-Cream', 'All', '50g', 749, 599, 34, 'AB2611C', $freshMfg, $freshExp, 'assets/images/prod-skincare.jpg', 1],
            ],
        ],
        [
            'category' => 'face-base-spf',
            'name' => 'Invisible Dewy Ceramide Sunscreen SPF 50+',
            'slug' => 'invisible-dewy-ceramide-sunscreen',
            'subtitle' => 'Zero White Cast • PA++++ Broad Spectrum Shield',
            'description' => 'Specifically tested on deeper Indian skin tones for zero white cast, zero pilling under makeup, and comforting hydration.',
            'type' => 'skincare',
            'skin_types' => 'All Skin Types,Oily Skin,Dry Skin,Sensitive Skin',
            'concerns' => 'Sun Protection,Pigmentation,Dullness',
            'ingredients' => [
                ['name' => 'New-Gen UV Filters', 'pct' => 'SPF 50+', 'benefit' => 'UVA/UVB + Blue light protection'],
                ['name' => 'Ceramide NP + Cica', 'pct' => '1%', 'benefit' => 'Prevents tanning & irritation'],
            ],
            'how_to_use' => 'Apply 2 finger-lengths generously 15 minutes before sun exposure. Reapply every 3 hours.',
            'hsn' => '330499',
            'gst' => 18.0,
            'featured' => 1,
            'bestseller' => 1,
            'variants' => [
                ['AB-SPF-50', '50g Travel Tube', '#FAF2E3', 'Invisible Fluid', 'All', '50g', 599, 449, 45, 'AB2610S', $freshMfg, $freshExp, 'assets/images/prod-skincare.jpg', 1],
                ['AB-SPF-100', '100g Family Pack', '#FAF2E3', 'Invisible Fluid', 'All', '100g', 999, 749, 20, 'AB2610S2', $freshMfg, $freshExp, 'assets/images/prod-skincare.jpg', 0],
            ],
        ],
        [
            'category' => 'cleansers-oils',
            'name' => 'Salicylic 2% Acne-Control Gel Cleanser',
            'slug' => 'salicylic-acne-control-cleanser',
            'subtitle' => 'Sulfate-Free Pore Purifying Face Wash with Green Tea',
            'description' => 'Dissolves excess sebum, sunscreen, and stubborn blackheads without stripping your skin tight.',
            'type' => 'skincare',
            'skin_types' => 'Oily Skin,Combination',
            'concerns' => 'Acne Control,Open Pores,Oily Skin',
            'ingredients' => [
                ['name' => 'Encapsulated Salicylic Acid', 'pct' => '2%', 'benefit' => 'Unclogs deep pores & prevents pimples'],
                ['name' => 'Japanese Green Tea', 'pct' => '3%', 'benefit' => 'Calms redness & oil shine'],
            ],
            'how_to_use' => 'Massage onto damp face for 60 seconds and rinse with cool water.',
            'hsn' => '340130',
            'gst' => 18.0,
            'featured' => 0,
            'bestseller' => 0,
            'variants' => [
                ['AB-CLN-100', '100ml Pump', '#DCEBE3', 'pH 5.5 Gel', 'All', '100ml', 449, 349, 52, 'AB2611L', $freshMfg, $freshExp, 'assets/images/prod-skincare.jpg', 1],
                ['AB-CLN-200', '200ml Refill', '#DCEBE3', 'pH 5.5 Gel', 'All', '200ml', 749, 579, 2, 'AB2502L', '2025-02-15', $nearExp2, 'assets/images/prod-skincare.jpg', 0],
            ],
        ],
        [
            'category' => 'cleansers-oils',
            'name' => 'Saffron & Peptide Under-Eye Elixir',
            'slug' => 'saffron-peptide-eye-elixir',
            'subtitle' => 'Cooling Ceramic Tip Serum for Dark Circles & Fine Lines',
            'description' => 'Kashmiri Kesar + Matrixyl 3000 Peptides visibly brighten tired under-eyes and smooth crow feet.',
            'type' => 'skincare',
            'skin_types' => 'All Skin Types,Dry Skin,Sensitive Skin',
            'concerns' => 'Anti-Aging,Dark Circles,Dullness',
            'ingredients' => [
                ['name' => 'Matrixyl Peptides', 'pct' => '3%', 'benefit' => 'Firms delicate under-eye skin'],
                ['name' => 'Kashmiri Saffron + Caffeine', 'pct' => '2%', 'benefit' => 'De-puffs & brightens dark circles'],
            ],
            'how_to_use' => 'Roll gently around orbital bone morning and night using ring finger.',
            'hsn' => '330499',
            'gst' => 18.0,
            'featured' => 0,
            'bestseller' => 0,
            'variants' => [
                ['AB-EYE-15', '15ml Roller', '#F3D799', 'Silky Serum', 'All', '15ml', 799, 629, 25, 'AB2611E', $freshMfg, $freshExp, 'assets/images/prod-serum.jpg', 1],
            ],
        ],
        [
            'category' => 'cleansers-oils',
            'name' => '24K Rose Gold Bridal Glow Oil',
            'slug' => 'rose-gold-bridal-glow-oil',
            'subtitle' => 'Kumkumadi + Rosehip Glass-Skin Primer & Night Oil',
            'description' => 'Silky dry facial oil that doubles as a luminous pre-foundation bridal primer or overnight radiance treatment.',
            'type' => 'skincare',
            'skin_types' => 'Dry Skin,Combination,All Skin Types',
            'concerns' => 'Bridal Glow,Anti-Aging,Dullness',
            'ingredients' => [
                ['name' => 'Kumkumadi & Rosehip', 'pct' => '15%', 'benefit' => 'Instant golden radiance & elasticity'],
                ['name' => '24K Micro-Gold Flakes', 'pct' => 'Pure', 'benefit' => 'Luminous soft-focus finish under makeup'],
            ],
            'how_to_use' => 'Press 2 drops over damp skin before makeup or as final PM step.',
            'hsn' => '330499',
            'gst' => 18.0,
            'featured' => 1,
            'bestseller' => 0,
            'variants' => [
                ['AB-OIL-30', '30ml Glass Dropper', '#E4B179', 'Dry Luminous Oil', 'All', '30ml', 1199, 899, 17, 'AB2610G', $freshMfg, $freshExp, 'assets/images/prod-serum.jpg', 1],
            ],
        ],
    ];

    $stmtProd = $pdo->prepare("INSERT INTO products (category_id, name, slug, subtitle, description, product_type, skin_types, concerns, key_ingredients_json, free_from_tags, how_to_use, hsn_code, gst_percent, is_featured, is_bestseller, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)");
    $stmtVar = $pdo->prepare("INSERT INTO product_variants (product_id, sku, shade_name, hex_color, finish, undertone, size_label, mrp, selling_price, stock_qty, batch_no, mfg_date, expiry_date, image_path, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $productMap = [];
    $variantMap = [];
    foreach ($productsData as $p) {
        $stmtProd->execute([
            $catIds[$p['category']],
            $p['name'],
            $p['slug'],
            $p['subtitle'],
            $p['description'],
            $p['type'],
            $p['skin_types'],
            $p['concerns'],
            json_encode($p['ingredients']),
            'Paraben-Free,Cruelty-Free,Dermatologically Tested,100% Vegan',
            $p['how_to_use'],
            $p['hsn'],
            $p['gst'],
            $p['featured'],
            $p['bestseller'],
            $now,
        ]);
        $pid = (int)$pdo->lastInsertId();
        $productMap[$p['slug']] = $pid;

        foreach ($p['variants'] as $v) {
            $stmtVar->execute([
                $pid, $v[0], $v[1], $v[2], $v[3], $v[4], $v[5],
                $v[6], $v[7], $v[8], $v[9], $v[10], $v[11], $v[12], $v[13]
            ]);
            $variantMap[$v[0]] = (int)$pdo->lastInsertId();
        }
    }

    // 5. Banners
    $banners = [
        ['hero', 'NEW FESTIVE EDITION', 'Clinical Actives Meet Royal Velvet Shades', 'Formulated for Indian undertones & humid weather. Try shades live before you buy & get a free mini gift above ₹999.', 'Explore Shades & Try Live', '/shop?cat=lip-cheek', 'assets/images/hero-luxury.jpg', '#F5EAE2', 1, 1],
        ['hero', '28-DAY GLASS SKIN TRIAL', '20% Vitamin C + Ceramide Barrier System', 'Clinically proven to visibly brighten dark spots in 4 weeks. Paraben-free, vegan & batch-verified fresh.', 'Take 2-Min Skin Quiz', '/quiz', 'assets/images/hero-luxury.jpg', '#EFE7DF', 1, 2],
        ['hero', 'CUSTOM SKINCARE ROUTINE', 'Build Your Own 3-Step Kit @ ₹999', 'Pick any Cleanser + Targeted Serum + Sunscreen or Lip Color and save up to ₹450 instantly.', 'Build Your Box Now', '/combo', 'assets/images/hero-luxury.jpg', '#F2E4E6', 1, 3],
    ];
    $stmtBan = $pdo->prepare("INSERT INTO banners (placement, badge, title, subtitle, cta_text, cta_link, image_path, bg_hex, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($banners as $b) {
        $stmtBan->execute($b);
    }

    // 6. Coupons
    $coupons = [
        ['GLOW20', 'Flat 20% Off (up to ₹300) on orders above ₹799', 'percent', 20, 799, 300, 0, 1000, 42, $futureCoupon, 1],
        ['FIRST100', 'Flat ₹100 Off on orders above ₹499', 'flat', 100, 499, 100, 0, 1000, 88, $futureCoupon, 1],
        ['BRIDAL15', '15% Off Bridal Edit (No cap above ₹1199)', 'percent', 15, 1199, 500, 0, 500, 19, $futureCoupon, 1],
    ];
    $stmtCoup = $pdo->prepare("INSERT INTO coupons (code, description, discount_type, discount_value, min_cart_amount, max_discount, first_order_only, usage_limit, used_count, expires_at, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($coupons as $cp) {
        $stmtCoup->execute($cp);
    }

    // 7. Pre-seeded Realistic Orders
    $orders = [
        [
            'AB-2026-1041', $userIds['priya@gmail.com'], 'Priya Kapoor', '9811223344', 'priya@gmail.com',
            'B-14, Bandra West, Pali Hill', 'Mumbai', 'Maharashtra', '400050',
            'UPI', 'Paid', 'Delivered', 'DELH78902134',
            1248, 'FIRST100', 100, 57, 0, 166.43, 1091, 'Mini Vitamin C 5ml',
            date('Y-m-d H:i:s', strtotime('-3 days')),
            [
                [$productMap['velvet-matte-cloud-lipstick'], $variantMap['AB-LIP-01'], 'Velvet Matte Cloud Lipstick', 'Crimson Rani • 4.2g', '#9E1B32', 'AB-LIP-01', '330410', 18, 549, 1, 549],
                [$productMap['vitamin-c-ferulic-radiance-serum'], $variantMap['AB-VTC-30'], '20% Vitamin C + Ferulic Radiance Serum', '30ml Standard Dropper', '#F4B942', 'AB-VTC-30', '330499', 18, 699, 1, 699],
            ]
        ],
        [
            'AB-2026-1042', null, 'Neha Deshmukh', '9765432109', 'neha.d@yahoo.in',
            '204, Koregaon Park Lane 6', 'Pune', 'Maharashtra', '411001',
            'COD', 'COD Pending', 'Packed', 'BLUE44590112',
            1048, '', 0, 0, 0, 159.86, 1048, 'Mini Gel Cleanser 15ml',
            date('Y-m-d H:i:s', strtotime('-1 day')),
            [
                [$productMap['niacinamide-zinc-pore-serum'], $variantMap['AB-NIA-30'], '10% Niacinamide + 1% Zinc Pore Serum', '30ml Dropper', '#DDE6E2', 'AB-NIA-30', '330499', 18, 549, 1, 549],
                [$productMap['silk-dew-cheek-lip-tint'], $variantMap['AB-TNT-01'], 'Silk Dew Cheek & Lip Tint', 'Peachy Flush • 10ml', '#DF6C74', 'AB-TNT-01', '330420', 18, 499, 1, 499],
            ]
        ],
        [
            'AB-2026-1043', null, 'Simran Kaur', '9910293847', 'simran.k@gmail.com',
            '45, Sector 17 Market Road', 'Chandigarh', 'Chandigarh', '160017',
            'UPI', 'Paid', 'Pending', '',
            1248, 'GLOW20', 250, 50, 0, 144.61, 948, '',
            date('Y-m-d H:i:s', strtotime('-2 hours')),
            [
                [$productMap['hd-luminous-skin-tint-foundation'], $variantMap['AB-FND-02'], 'HD Luminous Skin Tint Foundation', '02 Golden Honey • 30ml', '#D4A17A', 'AB-FND-02', '330499', 18, 799, 1, 799],
                [$productMap['invisible-dewy-ceramide-sunscreen'], $variantMap['AB-SPF-50'], 'Invisible Dewy Ceramide Sunscreen SPF 50+', '50g Travel Tube', '#FAF2E3', 'AB-SPF-50', '330499', 18, 449, 1, 449],
            ]
        ],
    ];

    $stmtOrd = $pdo->prepare("INSERT INTO orders (order_number, user_id, customer_name, customer_phone, customer_email, shipping_address, city, state, pincode, payment_method, payment_status, order_status, awb_number, subtotal, coupon_code, coupon_discount, prepaid_discount, shipping_fee, gst_total, grand_total, free_gift_name, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, variant_id, product_name, variant_label, hex_color, sku, hsn_code, gst_percent, unit_price, quantity, line_total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($orders as $o) {
        $stmtOrd->execute([
            $o[0], $o[1], $o[2], $o[3], $o[4], $o[5], $o[6], $o[7], $o[8],
            $o[9], $o[10], $o[11], $o[12], $o[13], $o[14], $o[15], $o[16], $o[17], $o[18], $o[19], $o[20], $o[21]
        ]);
        $oid = (int)$pdo->lastInsertId();
        foreach ($o[22] as $it) {
            $stmtItem->execute([$oid, $it[0], $it[1], $it[2], $it[3], $it[4], $it[5], $it[6], $it[7], $it[8], $it[9], $it[10]]);
        }
    }

    // 8. Reviews (6 approved + 2 pending for moderation demo)
    $reviews = [
        [$productMap['velvet-matte-cloud-lipstick'], 'Aishwarya Nair', 'Medium Wheatish', 'Crimson Rani', 5, 'Did not budge even after butter chicken!', 'Finally a matte lipstick that does not crack my lips. Crimson Rani looks royal on Indian skin.', 1, 'approved', date('Y-m-d H:i:s', strtotime('-5 days'))],
        [$productMap['velvet-matte-cloud-lipstick'], 'Ritika Malhotra', 'Warm Fair', 'Rosewood Nude', 5, 'My everyday office nude!', 'Rosewood Nude is the exact MLBB shade I hunted for months. Zero transfer on coffee mugs.', 1, 'approved', date('Y-m-d H:i:s', strtotime('-2 days'))],
        [$productMap['vitamin-c-ferulic-radiance-serum'], 'Dr. Sneha Joshi', 'Combination', '30ml Dropper', 5, 'Visible glow in 2 weeks without irritation', 'Loved that the batch mfg date was super fresh and transparent. Faded my post-acne marks cleanly.', 1, 'approved', date('Y-m-d H:i:s', strtotime('-4 days'))],
        [$productMap['niacinamide-zinc-pore-serum'], 'Tanya Kapoor', 'Oily Acne-Prone', '30ml Dropper', 5, 'T-zone shine completely controlled', 'Lightweight water-gel texture absorbs in 10 seconds under sunscreen.', 1, 'approved', date('Y-m-d H:i:s', strtotime('-6 days'))],
        [$productMap['invisible-dewy-ceramide-sunscreen'], 'Pooja Hegde', 'Dusky Warm', '50g Travel Tube', 5, 'ZERO white cast on dusky skin!', 'No grey film, no eye stinging, and makeup sits effortlessly on top.', 1, 'approved', date('Y-m-d H:i:s', strtotime('-3 days'))],
        [$productMap['hd-luminous-skin-tint-foundation'], 'Zoya Khan', 'Wheatish Neutral', '03 Caramel Wheat', 5, 'Matches Indian olive-wheat undertones', 'The Try-On preview matched 03 Caramel Wheat accurately. Looks like real skin!', 1, 'approved', date('Y-m-d H:i:s', strtotime('-1 day'))],
        [$productMap['velvet-matte-cloud-lipstick'], 'Komal Bansal', 'Dusky Warm', 'Berry Wine', 5, 'Gorgeous festive shade!', 'Wore Berry Wine for sangeet night, stayed fresh 10 hours straight.', 1, 'pending', date('Y-m-d H:i:s', strtotime('-4 hours'))],
        [$productMap['vitamin-c-ferulic-radiance-serum'], 'Guest User 99', 'Dry', '30ml Dropper', 2, 'Check out cheap clones at spam-link.biz', 'Spam promotional link comment awaiting admin rejection.', 0, 'pending', date('Y-m-d H:i:s', strtotime('-1 hour'))],
    ];
    $stmtRev = $pdo->prepare("INSERT INTO reviews (product_id, reviewer_name, skin_type, shade_purchased, rating, title, comment, is_verified_buyer, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($reviews as $rv) {
        $stmtRev->execute($rv);
    }

    // 9. Shoppable Reels ("Watch & Shop")
    $reels = [
        ['1-Swipe Bridal Crimson Lip Look', '@makeupbydiya', '0:18', '142K', $productMap['velvet-matte-cloud-lipstick'], $variantMap['AB-LIP-01'], 'Bridal Favorite', 'assets/images/vto-model.jpg', 1],
        ['28-Day Dark Spot Routine', '@skinwithriya', '0:27', '89K', $productMap['vitamin-c-ferulic-radiance-serum'], $variantMap['AB-VTC-30'], 'Derm Approved', 'assets/images/prod-serum.jpg', 1],
        ['Sunscreen Test on Dusky Skin', '@glowwithasha', '0:21', '210K', $productMap['invisible-dewy-ceramide-sunscreen'], $variantMap['AB-SPF-50'], 'Zero White Cast', 'assets/images/prod-skincare.jpg', 1],
        ['30-Sec Dewy Cheek & Lip Flush', '@ananyabeauty', '0:15', '64K', $productMap['silk-dew-cheek-lip-tint'], $variantMap['AB-TNT-01'], 'Viral Tint', 'assets/images/prod-foundation.jpg', 1],
    ];
    $stmtReel = $pdo->prepare("INSERT INTO reels (title, creator_handle, duration_label, views_label, product_id, variant_id, badge_text, poster_image, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($reels as $rl) {
        $stmtReel->execute($rl);
    }

    // 10. Audit Logs
    $audits = [
        [$userIds['owner@aurelia.in'], 'Ananya Sharma (Owner)', 'Super Admin (Owner)', 'COUPON_CREATE', 'coupons', 1, 'Activated festive promo code GLOW20 (20% off above ₹799)', 'inactive', 'active', date('Y-m-d H:i:s', strtotime('-2 days'))],
        [$userIds['catalog@aurelia.in'], 'Meera Nair (Catalog)', 'Catalog & Pricing Manager', 'PRICE_UPDATE', 'product_variants', 1, 'Updated Crimson Rani selling price for festive drop', 'MRP ₹699 / SP ₹599', 'MRP ₹699 / SP ₹549', date('Y-m-d H:i:s', strtotime('-1 day'))],
        [$userIds['orders@aurelia.in'], 'Rohan Verma (Dispatch)', 'Order & Dispatch Staff', 'ORDER_PACK', 'orders', 2, 'Marked order #AB-2026-1042 Packed & added AWB BLUE44590112', 'Confirmed', 'Packed', date('Y-m-d H:i:s', strtotime('-10 hours'))],
        [$userIds['marketing@aurelia.in'], 'Kabir Mehta (Growth)', 'Marketing & Content Manager', 'BANNER_UPDATE', 'banners', 1, 'Enabled Hero Banner: Clinical Actives Meet Royal Velvet Shades', 'draft', 'live', date('Y-m-d H:i:s', strtotime('-5 hours'))],
    ];
    $stmtAud = $pdo->prepare("INSERT INTO audit_logs (user_id, user_name, role_name, action, entity_type, entity_id, summary, old_val, new_val, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($audits as $ad) {
        $stmtAud->execute($ad);
    }

    // 11. Store Settings
    $settings = [
        ['announcement_text', '✨ FESTIVE GLOW EDIT: Extra 5% Off on UPI • Free Shipping ₹499+ • Free Mini Gift at ₹999+ • Use GLOW20'],
        ['flash_sale_enabled', '1'],
        ['flash_sale_title', 'Festive Velvet & Glow Flash Drop'],
        ['flash_sale_ends_at', date('Y-m-d H:i:s', strtotime('+9 hours'))],
        ['free_shipping_threshold', '499'],
        ['free_gift_threshold', '999'],
        ['combo_price', '999'],
    ];
    $stmtSet = $pdo->prepare("INSERT INTO store_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($settings as $st) {
        $stmtSet->execute($st);
    }
}
