# Aurelia Botanics — Luxury Cosmetic E-Commerce Demo

A complete, database-driven D2C cosmetic e-commerce platform built for live client pitches.

## Quick Launch
1. Double-click `start_demo.bat` (or run PHP built-in server):
   ```powershell
   C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe -S 127.0.0.1:8080 -t public public/router.php
   ```
2. Open **Storefront:** `http://127.0.0.1:8080`
3. Open **Universal Login (Customers, Support, Staff & Owner):** `http://127.0.0.1:8080/login`

## Universal Login & RBAC Demo Accounts (Password: `Demo@123`)
- **Customer / Beauty Member:** `priya@gmail.com` -> Auto-routes to `/account` (Orders, Glow Points & Tracking)
- **Brand Owner (Super Admin):** `owner@aurelia.in` -> Auto-routes to `/admin` (Full control + Register Staff)
- **Order & Dispatch Staff:** `orders@aurelia.in` -> Auto-routes to `/admin/orders` (Pack/AWB & GST invoices only)
- **Customer Support Staff:** `support@aurelia.in` -> Auto-routes to `/admin/reviews` (Review moderation & Order lookup)
- **Catalog Manager:** `catalog@aurelia.in` -> Auto-routes to `/admin/products` (Shades, MRP & Expiry alerts)
- **Marketing Manager:** `marketing@aurelia.in` -> Auto-routes to `/admin/marketing` (Banners, flash sale timer & coupons)

## Live Client Link via Ngrok
With Laragon's ngrok installed, expose your local demo to the client's phone in seconds:
```powershell
C:\laragon\bin\ngrok\ngrok.exe http 8080
```

## Switching to MySQL 8.x (Production / Laragon)
1. Start MySQL in Laragon and import `database/schema_mysql.sql`.
2. Change `'db_driver' => 'mysql'` in `app/config/config.php` (tables auto-seed on first visit).
