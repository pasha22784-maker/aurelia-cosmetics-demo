<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Admin Console') ?> — Aurelia Botanics</title>
  <link rel="stylesheet" href="/assets/css/admin.css">
  <link rel="stylesheet" href="/assets/css/tour.css">
</head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <div>
      <div class="side-brand">
        <strong>Aurelia Botanics</strong>
        <span>RBAC Owner Console</span>
      </div>
      <nav class="side-nav">
        <a href="/admin" class="side-link <?= ($activeTab ?? '') === 'dashboard' ? 'active' : '' ?>">
          <span>📊 Dashboard</span>
        </a>
        <a href="/admin/products" class="side-link <?= ($activeTab ?? '') === 'products' ? 'active' : '' ?> <?= !has_permission('products', $adminUser) ? 'locked' : '' ?>">
          <span>💄 Products & Shades</span>
          <?= !has_permission('products', $adminUser) ? '<span>🔒</span>' : '' ?>
        </a>
        <a href="/admin/orders" class="side-link <?= ($activeTab ?? '') === 'orders' ? 'active' : '' ?> <?= (!has_permission('orders', $adminUser) && !has_permission('orders_view', $adminUser)) ? 'locked' : '' ?>">
          <span>📦 Orders & GST Invoice</span>
          <?= (!has_permission('orders', $adminUser) && !has_permission('orders_view', $adminUser)) ? '<span>🔒</span>' : '' ?>
        </a>
        <a href="/admin/marketing" class="side-link <?= ($activeTab ?? '') === 'marketing' ? 'active' : '' ?> <?= !has_permission('banners', $adminUser) ? 'locked' : '' ?>">
          <span>🎯 Banners & Coupons</span>
          <?= !has_permission('banners', $adminUser) ? '<span>🔒</span>' : '' ?>
        </a>
        <a href="/admin/reviews" class="side-link <?= ($activeTab ?? '') === 'reviews' ? 'active' : '' ?> <?= !has_permission('reviews', $adminUser) ? 'locked' : '' ?>">
          <span>⭐ Review Moderation</span>
          <?= !has_permission('reviews', $adminUser) ? '<span>🔒</span>' : '' ?>
        </a>
        <a href="/admin/team" class="side-link <?= ($activeTab ?? '') === 'team' ? 'active' : '' ?> <?= !has_permission('all', $adminUser) ? 'locked' : '' ?>">
          <span>🛡️ Staff Roles (RBAC)</span>
          <?= !has_permission('all', $adminUser) ? '<span>🔒</span>' : '' ?>
        </a>
        <a href="/admin/audit" class="side-link <?= ($activeTab ?? '') === 'audit' ? 'active' : '' ?> <?= !has_permission('all', $adminUser) ? 'locked' : '' ?>">
          <span>📜 Security Audit Log</span>
          <?= !has_permission('all', $adminUser) ? '<span>🔒</span>' : '' ?>
        </a>
      </nav>
    </div>

    <div style="border-top:1px solid rgba(255,255,255,0.1);padding-top:14px;margin-top:24px;">
      <div style="font-size:12px;color:#D7CEC7;margin-bottom:10px;">
        Signed in as:<br>
        <strong style="color:#fff;"><?= e($adminUser['name']) ?></strong><br>
        <span style="color:#C48B7B;"><?= e($adminUser['role_name']) ?></span>
      </div>
      <div style="display:grid;gap:8px;">
        <a href="/" target="_blank" class="btn btn-soft btn-sm" style="width:100%;">↗ View Live Storefront</a>
        <a href="/admin/logout" class="btn btn-danger btn-sm" style="width:100%;">Switch Role / Sign Out</a>
      </div>
    </div>
  </aside>

  <div class="main-area">
    <header class="topbar">
      <div>
        <h2 class="serif" style="margin:0;font-size:22px;"><?= e($pageTitle ?? 'Dashboard') ?></h2>
      </div>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <span class="badge badge-berry">Role: <?= e($adminUser['role_name']) ?></span>
        <a href="/" target="_blank" class="btn btn-soft btn-sm">Storefront ↗</a>
      </div>
    </header>

    <div class="content">
      <?php if (!empty($flash)): ?>
        <div class="alert <?= $flash['type'] === 'error' ? 'alert-error' : 'alert-success' ?>">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>
      <?= $content ?>
    </div>
  </div>
</div>
<script src="/assets/js/tour.js"></script>
</body>
</html>
