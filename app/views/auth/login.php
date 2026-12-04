<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Universal Login — Aurelia Botanics</title>
  <link rel="stylesheet" href="/assets/css/luxury.css">
  <link rel="stylesheet" href="/assets/css/tour.css">
  <style>
    .auth-tabs { display: flex; gap: 8px; margin-bottom: 18px; border-bottom: 1px solid #EAE0D5; padding-bottom: 12px; flex-wrap: wrap; }
    .auth-tab {
      padding: 8px 14px; border-radius: 999px; border: 1px solid #EAE0D5;
      background: #FAF7F2; font-size: 13px; font-weight: 600; cursor: pointer;
    }
    .auth-tab.active { background: #6D2E46; color: #fff; border-color: #6D2E46; }
    .role-btn {
      background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.14);
      color: #fff; text-align: left; padding: 10px 13px; border-radius: 12px;
      cursor: pointer; transition: background .15s, border-color .15s; width: 100%;
    }
    .role-btn:hover { background: rgba(196,139,123,0.18); border-color: #C48B7B; }
  </style>
</head>
<body style="padding-bottom:0;">
  <div style="min-height:100vh;display:grid;place-items:start center;padding:28px 24px 180px;background:linear-gradient(135deg,#FAF7F2,#F3E5E3);">
    <div style="width:100%;max-width:960px;display:grid;grid-template-columns:repeat(auto-fit,minmax(310px,1fr));gap:24px;align-items:stretch;">

      <!-- Left: Universal Sign In / Customer Register -->
      <div class="card" style="padding:30px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
          <a href="/" class="brand-logo">
            <span class="brand-mark">A</span>
            <span class="brand-text">
              <strong>Aurelia Botanics</strong>
              <span>Universal Account Portal</span>
            </span>
          </a>
          <a href="/" style="font-size:12.5px;color:#6D2E46;font-weight:600;">← Store</a>
        </div>

        <div class="auth-tabs">
          <button type="button" class="auth-tab <?= $activeMode === 'signin' ? 'active' : '' ?>" onclick="switchAuthTab('signin', this)">Sign In (All Roles)</button>
          <button type="button" class="auth-tab <?= $activeMode === 'signup' ? 'active' : '' ?>" onclick="switchAuthTab('signup', this)">Customer Sign Up</button>
          <?php if (!$ownerExists): ?>
            <button type="button" class="auth-tab <?= $activeMode === 'owner' ? 'active' : '' ?>" onclick="switchAuthTab('owner', this)">Setup Brand Owner</button>
          <?php endif; ?>
        </div>

        <?php if (!empty($existingUser)): ?>
          <div style="background:#F6E9E4;border:1px solid #EEDAD3;border-radius:12px;padding:11px 14px;margin-bottom:14px;font-size:12.5px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
            <div>
              Currently signed in as <strong><?= e($existingUser['name']) ?></strong> (<?= e($existingUser['role_name']) ?>)
            </div>
            <div style="display:flex;gap:8px;">
              <a href="<?= e(role_home_route($existingUser)) ?>" class="btn btn-soft btn-sm" style="padding:5px 10px;font-size:11.5px;">My Console</a>
              <a href="/logout?next=/login" class="btn btn-outline btn-sm" style="padding:5px 10px;font-size:11.5px;">Sign Out</a>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
          <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($flash)): ?>
          <div class="alert <?= $flash['type'] === 'error' ? 'alert-error' : 'alert-success' ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <!-- Sign In Form -->
        <form id="tab-signin" method="post" action="/login" style="<?= $activeMode === 'signin' ? 'display:grid;' : 'display:none;' ?>gap:13px;">
          <?= csrf_field() ?>
          <p style="font-size:13px;color:#6E655E;margin:0;">
            Enter your email & password — you will be automatically routed to your personal <strong>Beauty Account</strong>, <strong>Support Desk</strong>, <strong>Dispatch Queue</strong>, or <strong>Owner Console</strong>.
          </p>
          <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Email Address</label>
            <input id="u-email" name="email" type="email" class="input" required placeholder="you@example.com" value="priya@gmail.com">
          </div>
          <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Password</label>
            <input id="u-pass" name="password" type="password" class="input" required value="Demo@123">
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">Sign In & Auto-Route →</button>
        </form>

        <!-- Customer Sign Up Form -->
        <form id="tab-signup" method="post" action="/register" style="<?= $activeMode === 'signup' ? 'display:grid;' : 'display:none;' ?>gap:12px;">
          <?= csrf_field() ?>
          <div class="pill pill-sage" style="width:fit-content;">✨ Get 100 Welcome Glow Points on Sign Up</div>
          <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Full Name *</label>
            <input name="name" class="input" required placeholder="e.g. Aisha Khan">
          </div>
          <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Email *</label>
            <input name="email" type="email" class="input" required placeholder="aisha@gmail.com">
          </div>
          <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Mobile Number</label>
            <input name="phone" class="input" placeholder="10-digit WhatsApp number">
          </div>
          <div>
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:4px;">Create Password *</label>
            <input name="password" type="password" class="input" required minlength="4" placeholder="Min 4 characters">
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">Create My Beauty Account →</button>
        </form>

        <?php if (!$ownerExists): ?>
          <!-- Initial One-Time Owner Registration (Only shown if DB has 0 Super Admins) -->
          <form id="tab-owner" method="post" action="/setup-owner" style="<?= $activeMode === 'owner' ? 'display:grid;' : 'display:none;' ?>gap:12px;">
            <?= csrf_field() ?>
            <div class="pill pill-berry" style="width:fit-content;">👑 First-Time Brand Owner Setup</div>
            <input name="name" class="input" required placeholder="Owner Full Name">
            <input name="email" type="email" class="input" required placeholder="Owner Email">
            <input name="phone" class="input" placeholder="Phone">
            <input name="password" type="password" class="input" required minlength="6" placeholder="Strong Owner Password (6+ chars)">
            <button type="submit" class="btn btn-primary" style="width:100%;">Register Brand Owner →</button>
          </form>
        <?php endif; ?>
      </div>

      <!-- Right: Universal Role Switcher for Live Client Pitch -->
      <div class="card" style="padding:26px;background:#1E1918;color:#F4ECE6;">
        <span class="pill" style="background:rgba(196,139,123,0.22);color:#EEDAD3;border:0;margin-bottom:10px;">UNIVERSAL RBAC DEMO SWITCHER</span>
        <h3 class="serif" style="margin:0 0 6px;font-size:23px;color:#fff;">One Login, Smart Role Routing</h3>
        <p style="font-size:12.5px;color:#C7BCB4;margin:0 0 14px;">
          Click any role below (Password: <code>Demo@123</code>) to auto-fill & watch the system route each person to their exact dashboard:
        </p>

        <div style="display:grid;gap:8px;">
          <button type="button" class="role-btn" onclick="fillUniversal('priya@gmail.com')">
            <strong style="display:block;font-size:13.5px;">🛍️ Customer / Beauty Member</strong>
            <span style="font-size:11.5px;color:#EEDAD3;">Routes to <code>/account</code> (My Orders, Glow Points & Tracking)</span>
          </button>
          <button type="button" class="role-btn" onclick="fillUniversal('owner@aurelia.in')">
            <strong style="display:block;font-size:13.5px;">👑 Brand Owner (Super Admin)</strong>
            <span style="font-size:11.5px;color:#EEDAD3;">Routes to <code>/admin</code> (Full Control + Register Backend Staff)</span>
          </button>
          <button type="button" class="role-btn" onclick="fillUniversal('orders@aurelia.in')">
            <strong style="display:block;font-size:13.5px;">📦 Order & Dispatch Staff</strong>
            <span style="font-size:11.5px;color:#EEDAD3;">Routes to <code>/admin/orders</code> (Pack/AWB/GST Invoice only)</span>
          </button>
          <button type="button" class="role-btn" onclick="fillUniversal('support@aurelia.in')">
            <strong style="display:block;font-size:13.5px;">🎧 Customer Support Staff</strong>
            <span style="font-size:11.5px;color:#EEDAD3;">Routes to <code>/admin/reviews</code> (Reviews & Order Status Help)</span>
          </button>
          <button type="button" class="role-btn" onclick="fillUniversal('catalog@aurelia.in')">
            <strong style="display:block;font-size:13.5px;">💄 Catalog & Pricing Manager</strong>
            <span style="font-size:11.5px;color:#EEDAD3;">Routes to <code>/admin/products</code> (Shades, MRP & Expiry)</span>
          </button>
          <button type="button" class="role-btn" onclick="fillUniversal('marketing@aurelia.in')">
            <strong style="display:block;font-size:13.5px;">🎯 Marketing & Growth Manager</strong>
            <span style="font-size:11.5px;color:#EEDAD3;">Routes to <code>/admin/marketing</code> (Banners, Flash Sale, Coupons)</span>
          </button>
        </div>
      </div>

    </div>
  </div>

  <script>
    function switchAuthTab(mode, btn) {
      document.querySelectorAll('.auth-tab').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      ['signin', 'signup', 'owner'].forEach(m => {
        const form = document.getElementById('tab-' + m);
        if (form) form.style.display = (m === mode) ? 'grid' : 'none';
      });
    }
    function fillUniversal(email) {
      switchAuthTab('signin', document.querySelector('.auth-tab'));
      document.getElementById('u-email').value = email;
      document.getElementById('u-pass').value = 'Demo@123';
    }
  </script>
  <script src="/assets/js/tour.js"></script>
</body>
</html>
