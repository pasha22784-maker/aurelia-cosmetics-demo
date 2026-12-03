<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login — Aurelia Botanics</title>
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body style="display:grid;place-items:center;min-height:100vh;padding:20px;background:linear-gradient(135deg,#FAF7F2,#F2E4E6);">
  <div style="width:100%;max-width:860px;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:22px;align-items:stretch;">
    <div class="card" style="padding:30px;">
      <span class="badge badge-berry" style="margin-bottom:10px;">AURELIA BOTANICS • RBAC CONSOLE</span>
      <h1 class="serif" style="margin:0 0 6px;font-size:28px;">Admin & Staff Sign In</h1>
      <p style="font-size:13px;color:#6E655E;margin:0 0 20px;">Manage products, shades, expiry batches, GST invoices & live banners with role-based permissions.</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" action="/admin/login" style="display:grid;gap:12px;">
        <?= csrf_field() ?>
        <div>
          <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Staff Email</label>
          <input id="login-email" name="email" type="email" class="input" required value="owner@aurelia.in">
        </div>
        <div>
          <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Password</label>
          <input id="login-pass" name="password" type="password" class="input" required value="Demo@123">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">Sign In to Console →</button>
      </form>
      <div style="margin-top:16px;text-align:center;">
        <a href="/" style="font-size:13px;color:#6D2E46;font-weight:600;">← Back to Customer Storefront</a>
      </div>
    </div>

    <div class="card" style="padding:26px;background:#1D1819;color:#F4ECE6;">
      <span class="badge" style="background:rgba(196,139,123,0.2);color:#EEDAD3;margin-bottom:10px;">LIVE PITCH DEMO SWITCHER</span>
      <h3 class="serif" style="margin:0 0 8px;font-size:22px;color:#fff;">1-Click Role Tester</h3>
      <p style="font-size:12.5px;color:#C7BCB4;margin:0 0 14px;">Click any role below to auto-fill credentials (Password: <code>Demo@123</code>) and demonstrate RBAC security live to the client:</p>
      <div style="display:grid;gap:9px;">
        <button type="button" class="card" style="background:rgba(255,255,255,0.07);border-color:rgba(255,255,255,0.15);color:#fff;text-align:left;padding:11px 14px;cursor:pointer;" onclick="fillCreds('owner@aurelia.in')">
          <strong style="display:block;font-size:13.5px;">👑 Super Admin (Brand Owner)</strong>
          <span style="font-size:11.5px;color:#C48B7B;">Full access: Prices, Products, Staff RBAC & Audit Logs</span>
        </button>
        <button type="button" class="card" style="background:rgba(255,255,255,0.07);border-color:rgba(255,255,255,0.15);color:#fff;text-align:left;padding:11px 14px;cursor:pointer;" onclick="fillCreds('orders@aurelia.in')">
          <strong style="display:block;font-size:13.5px;">📦 Order & Dispatch Staff</strong>
          <span style="font-size:11.5px;color:#C48B7B;">Can pack orders & print GST invoices ONLY (Prices locked 🔒)</span>
        </button>
        <button type="button" class="card" style="background:rgba(255,255,255,0.07);border-color:rgba(255,255,255,0.15);color:#fff;text-align:left;padding:11px 14px;cursor:pointer;" onclick="fillCreds('catalog@aurelia.in')">
          <strong style="display:block;font-size:13.5px;">💄 Catalog & Pricing Manager</strong>
          <span style="font-size:11.5px;color:#C48B7B;">Add shades, update stock, track expiry batches</span>
        </button>
        <button type="button" class="card" style="background:rgba(255,255,255,0.07);border-color:rgba(255,255,255,0.15);color:#fff;text-align:left;padding:11px 14px;cursor:pointer;" onclick="fillCreds('marketing@aurelia.in')">
          <strong style="display:block;font-size:13.5px;">🎯 Marketing & Review Manager</strong>
          <span style="font-size:11.5px;color:#C48B7B;">Manage banners, flash sales, coupons & review spam</span>
        </button>
      </div>
    </div>
  </div>
  <script>
    function fillCreds(email) {
      document.getElementById('login-email').value = email;
      document.getElementById('login-pass').value = 'Demo@123';
    }
  </script>
</body>
</html>
