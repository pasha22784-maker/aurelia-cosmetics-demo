-- Aurelia Botanics — InfinityFree / Shared Hosting MySQL Schema
-- Safe for phpMyAdmin (no CREATE DATABASE / USE statements).
-- Note: If you skip manual import, app/config/db.php also auto-creates these tables on first page visit!

CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT '',
    permissions_json TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(30) DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    glow_points INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(20) DEFAULT '✨',
    description VARCHAR(255) DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(180) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    subtitle VARCHAR(255) DEFAULT '',
    description TEXT,
    product_type VARCHAR(30) NOT NULL DEFAULT 'skincare',
    skin_types VARCHAR(255) DEFAULT 'All Skin Types',
    concerns VARCHAR(255) DEFAULT '',
    key_ingredients_json TEXT,
    free_from_tags VARCHAR(255) DEFAULT 'Paraben-Free,Cruelty-Free,Dermatologically Tested,100% Vegan',
    how_to_use TEXT,
    hsn_code VARCHAR(20) DEFAULT '330499',
    gst_percent DECIMAL(5,2) NOT NULL DEFAULT 18.00,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_bestseller TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    sku VARCHAR(60) NOT NULL UNIQUE,
    shade_name VARCHAR(100) NOT NULL,
    hex_color VARCHAR(20) DEFAULT '',
    finish VARCHAR(50) DEFAULT '',
    undertone VARCHAR(50) DEFAULT '',
    size_label VARCHAR(50) DEFAULT '',
    mrp DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    batch_no VARCHAR(60) NOT NULL,
    mfg_date DATE NOT NULL,
    expiry_date DATE NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_default TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    placement VARCHAR(30) NOT NULL DEFAULT 'hero',
    badge VARCHAR(100) DEFAULT '',
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(300) DEFAULT '',
    cta_text VARCHAR(80) DEFAULT 'Shop Now',
    cta_link VARCHAR(200) DEFAULT '/shop',
    image_path VARCHAR(255) DEFAULT '',
    bg_hex VARCHAR(20) DEFAULT '#F6ECE5',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL UNIQUE,
    description VARCHAR(200) DEFAULT '',
    discount_type VARCHAR(20) NOT NULL DEFAULT 'percent',
    discount_value DECIMAL(10,2) NOT NULL,
    min_cart_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    max_discount DECIMAL(10,2) NOT NULL DEFAULT 0,
    first_order_only TINYINT(1) NOT NULL DEFAULT 0,
    usage_limit INT NOT NULL DEFAULT 500,
    used_count INT NOT NULL DEFAULT 0,
    expires_at DATE NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(40) NOT NULL UNIQUE,
    user_id INT NULL,
    customer_name VARCHAR(120) NOT NULL,
    customer_phone VARCHAR(30) NOT NULL,
    customer_email VARCHAR(160) DEFAULT '',
    shipping_address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(15) NOT NULL,
    payment_method VARCHAR(20) NOT NULL DEFAULT 'UPI',
    payment_status VARCHAR(30) NOT NULL DEFAULT 'Paid',
    order_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    awb_number VARCHAR(80) DEFAULT '',
    subtotal DECIMAL(10,2) NOT NULL,
    coupon_code VARCHAR(40) DEFAULT '',
    coupon_discount DECIMAL(10,2) NOT NULL DEFAULT 0,
    prepaid_discount DECIMAL(10,2) NOT NULL DEFAULT 0,
    shipping_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
    gst_total DECIMAL(10,2) NOT NULL DEFAULT 0,
    grand_total DECIMAL(10,2) NOT NULL,
    free_gift_name VARCHAR(120) DEFAULT '',
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    variant_id INT NOT NULL,
    product_name VARCHAR(180) NOT NULL,
    variant_label VARCHAR(120) NOT NULL,
    hex_color VARCHAR(20) DEFAULT '',
    sku VARCHAR(60) NOT NULL,
    hsn_code VARCHAR(20) DEFAULT '330499',
    gst_percent DECIMAL(5,2) NOT NULL DEFAULT 18.00,
    unit_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    line_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    reviewer_name VARCHAR(100) NOT NULL,
    skin_type VARCHAR(60) DEFAULT 'Combination',
    shade_purchased VARCHAR(100) DEFAULT '',
    rating INT NOT NULL DEFAULT 5,
    title VARCHAR(160) NOT NULL,
    comment TEXT NOT NULL,
    is_verified_buyer TINYINT(1) NOT NULL DEFAULT 1,
    status VARCHAR(20) NOT NULL DEFAULT 'approved',
    created_at DATETIME NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    creator_handle VARCHAR(80) NOT NULL,
    duration_label VARCHAR(20) DEFAULT '0:24',
    views_label VARCHAR(30) DEFAULT '48K',
    product_id INT NOT NULL,
    variant_id INT NOT NULL,
    badge_text VARCHAR(60) DEFAULT 'Trending Look',
    poster_image VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    user_name VARCHAR(120) NOT NULL,
    role_name VARCHAR(80) NOT NULL,
    action VARCHAR(60) NOT NULL,
    entity_type VARCHAR(60) NOT NULL,
    entity_id INT NULL,
    summary VARCHAR(255) NOT NULL,
    old_val TEXT,
    new_val TEXT,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS store_settings (
    setting_key VARCHAR(80) PRIMARY KEY,
    setting_value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
