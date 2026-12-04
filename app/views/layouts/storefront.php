<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Aurelia Botanics') ?></title>
  <link rel="stylesheet" href="/assets/css/luxury.css">
  <link rel="stylesheet" href="/assets/css/tour.css">
</head>
<body>

  <!-- Announcement + Flash Sale Strip -->
  <div class="announce-bar">
    <span><?= e($settings['announcement_text'] ?? '✨ Free Shipping ₹499+ • Free Mini Gift ₹999+ • Use GLOW20') ?></span>
    <?php if (($settings['flash_sale_enabled'] ?? '1') === '1'): ?>
      <span class="flash-pill">
        ⚡ <?= e($settings['flash_sale_title'] ?? 'Flash Drop') ?> ends in
        <span id="flash-countdown" data-end="<?= e($settings['flash_sale_ends_at'] ?? date('Y-m-d H:i:s', strtotime('+8 hours'))) ?>">08h : 00m : 00s</span>
      </span>
    <?php endif; ?>
  </div>

  <!-- Sticky Header -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="/" class="brand-logo">
        <span class="brand-mark">A</span>
        <span class="brand-text">
          <strong>Aurelia Botanics</strong>
          <span>Clean Clinical Luxury</span>
        </span>
      </a>

      <nav class="nav-links">
        <a href="/" class="<?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>">Home</a>
        <a href="/shop" class="<?= ($activeNav ?? '') === 'shop' ? 'active' : '' ?>">Shop All</a>
        <a href="/quiz" class="<?= ($activeNav ?? '') === 'quiz' ? 'active' : '' ?>">Skin Quiz</a>
        <a href="/combo" class="<?= ($activeNav ?? '') === 'combo' ? 'active' : '' ?>">Build Kit @ ₹999</a>
        <a href="/track" class="<?= ($activeNav ?? '') === 'track' ? 'active' : '' ?>">Track Order</a>
      </nav>

      <div class="header-actions">
        <div class="search-box-wrap">
          <span class="search-icon">🔍</span>
          <input id="smart-search-input" class="search-input" type="search" placeholder="Search shades, acne, Vitamin C...">
          <div id="smart-search-dropdown" class="search-dropdown"></div>
        </div>
        <?php if (!empty($currentUser)): ?>
          <?php if (is_admin_role($currentUser)): ?>
            <a href="<?= e(role_home_route($currentUser)) ?>" class="icon-btn" title="Open Your Role Console">
              <span>🛡️ <?= e(explode(' ', $currentUser['name'])[0]) ?></span>
            </a>
          <?php else: ?>
            <a href="/account" class="icon-btn" title="My Beauty Account & Orders">
              <span>✨ <?= e(explode(' ', $currentUser['name'])[0]) ?></span>
            </a>
          <?php endif; ?>
          <a href="/logout?next=/login" class="icon-btn" title="Switch Account (Customer / Support / Owner)" style="padding:9px 11px;font-size:12px;">Switch</a>
        <?php else: ?>
          <a href="/login" class="icon-btn" title="Universal Login (Customer, Support, Staff & Owner)">Login</a>
        <?php endif; ?>
        <button type="button" class="icon-btn icon-btn-primary" onclick="openCartDrawer()">
          <span>Bag</span>
          <span class="bag-count"><?= (int)($cartSummary['item_count'] ?? 0) ?></span>
        </button>
      </div>
    </div>
  </header>

  <?php if (!empty($flash)): ?>
    <div class="container" style="margin-top:16px;">
      <div class="alert <?= $flash['type'] === 'error' ? 'alert-error' : 'alert-success' ?>">
        <?= e($flash['message']) ?>
      </div>
    </div>
  <?php endif; ?>

  <main>
    <?= $content ?>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <h4 style="font-size:22px;">Aurelia Botanics</h4>
          <p style="font-size:13.5px;color:#C7BCB4;max-width:340px;">
            Dermatologist-formulated clinical actives and Indian-undertone velvet cosmetics. 100% Paraben-Free, Cruelty-Free & Fresh Batch Verified.
          </p>
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;">
            <span class="pill" style="background:#2E2625;color:#F5EFE7;border-color:#4A3F3D;">✓ Fresh Batch Guarantee</span>
            <span class="pill" style="background:#2E2625;color:#F5EFE7;border-color:#4A3F3D;">✓ Extra 5% Off on UPI</span>
          </div>
        </div>
        <div>
          <h4>Shop By Ritual</h4>
          <a href="/shop?cat=lip-cheek">Lip & Cheek Shades</a>
          <a href="/shop?cat=serums-actives">Clinical Serums</a>
          <a href="/shop?cat=face-base-spf">Foundation & SPF 50+</a>
          <a href="/combo">Build 3-Step Kit @ ₹999</a>
        </div>
        <div>
          <h4>Beauty Tools</h4>
          <a href="/quiz">2-Min Skin & Shade Quiz</a>
          <a href="/track">Track My Order</a>
          <a href="#batch-verifier" onclick="event.preventDefault();document.getElementById('batch-modal').classList.add('open')">Verify Batch Authenticity</a>
        </div>
        <div>
          <h4>Account & Demo Pitch</h4>
          <a href="/login">Universal Login (All Roles)</a>
          <a href="/login?mode=signup">Create Customer Account</a>
          <a href="/account">My Beauty Wallet & Orders</a>
          <a href="/admin/audit">Owner Security Audit Log</a>
        </div>
      </div>
      <div style="border-top:1px solid #352E2C;margin-top:32px;padding-top:18px;font-size:12px;color:#9A8F88;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <span>© <?= date('Y') ?> Aurelia Botanics Pvt. Ltd. • GSTIN: 27AABCA9021D1Z5</span>
        <span>Demo Build: Storefront + RBAC Admin + Beauty-Tech Suite</span>
      </div>
    </div>
  </footer>

  <!-- Mobile Sticky Bottom Nav -->
  <nav class="mobile-bottom-nav">
    <a href="/" class="mob-nav-item <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>"><span>🏠</span><span>Home</span></a>
    <a href="/shop" class="mob-nav-item <?= ($activeNav ?? '') === 'shop' ? 'active' : '' ?>"><span>✨</span><span>Shop</span></a>
    <a href="/quiz" class="mob-nav-item <?= ($activeNav ?? '') === 'quiz' ? 'active' : '' ?>"><span>🧬</span><span>Quiz</span></a>
    <a href="/combo" class="mob-nav-item <?= ($activeNav ?? '') === 'combo' ? 'active' : '' ?>"><span>🎁</span><span>₹999 Kit</span></a>
    <button type="button" class="mob-nav-item" onclick="openCartDrawer()"><span>🛍️</span><span>Bag (<span class="bag-count"><?= (int)($cartSummary['item_count'] ?? 0) ?></span>)</span></button>
  </nav>

  <!-- Slide-Out Smart Cart Drawer -->
  <div id="cart-backdrop" class="backdrop" onclick="closeCartDrawer()"></div>
  <aside id="cart-drawer" class="cart-drawer" aria-label="Shopping Bag">
    <div class="drawer-head">
      <div>
        <strong class="serif" style="font-size:20px;">Your Beauty Bag</strong>
        <span style="font-size:12px;color:#6E655E;display:block;">Free shipping ₹499+ • Free mini gift ₹999+</span>
      </div>
      <button type="button" class="icon-btn" onclick="closeCartDrawer()">✕</button>
    </div>
    <div class="drawer-progress">
      <div id="drawer-progress-text">Loading bag benefits...</div>
      <div class="progress-track">
        <div id="drawer-progress-bar" class="progress-fill" style="width:0%"></div>
      </div>
    </div>
    <div id="drawer-items" class="drawer-body"></div>
    <div id="drawer-foot" class="drawer-foot">
      <div style="display:flex;gap:8px;margin-bottom:10px;">
        <input id="drawer-coupon-input" class="input" style="padding:8px 12px;font-size:13px;" placeholder="Promo code (try GLOW20 or FIRST100)">
        <button type="button" class="btn btn-soft btn-sm" onclick="applyCartCoupon(document.getElementById('drawer-coupon-input').value)">Apply</button>
      </div>
      <div id="drawer-coupon-msg" style="font-size:12px;margin-bottom:10px;"></div>
      <div style="font-size:13.5px;display:grid;gap:5px;margin-bottom:14px;">
        <div style="display:flex;justify-content:space-between;"><span>Subtotal</span><span id="drawer-subtotal">₹0</span></div>
        <div style="display:flex;justify-content:space-between;color:#2E6F5E;"><span>Promo / Bundle Savings</span><span id="drawer-discount">₹0</span></div>
        <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:700;border-top:1px solid #EAE0D5;padding-top:8px;"><span>Total (incl. GST)</span><span id="drawer-total">₹0</span></div>
      </div>
      <a href="/checkout" class="btn btn-primary" style="width:100%;">Proceed to Checkout (Extra 5% Off UPI) →</a>
    </div>
  </aside>

  <!-- Virtual Shade Try-On Modal (Canvas) -->
  <div id="vto-modal" class="modal">
    <div class="modal-card" style="max-width:760px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <div>
          <span class="pill pill-berry" style="margin-bottom:4px;">✨ Virtual Shade Studio</span>
          <h3 id="vto-product-name" class="serif" style="margin:0;font-size:22px;">Velvet Matte Cloud Lipstick</h3>
        </div>
        <button type="button" class="icon-btn" onclick="closeVtoModal()">✕ Close</button>
      </div>

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;align-items:start;">
        <div>
          <canvas id="vto-canvas" width="420" height="560" style="width:100%;max-height:460px;object-fit:contain;border-radius:16px;border:1px solid #EAE0D5;background:#F5EFE7;"></canvas>
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;align-items:center;">
            <label class="btn btn-soft btn-sm" style="cursor:pointer;">
              📷 Upload Selfie
              <input type="file" accept="image/*" style="display:none;" onchange="handleVtoUpload(this)">
            </label>
            <button type="button" class="btn btn-soft btn-sm" onclick="resetVtoModel()">Use Studio Model</button>
            <button type="button" class="btn btn-soft btn-sm" onclick="Aurelia.vtoState.splitMode=!Aurelia.vtoState.splitMode;renderVtoCanvas();">Split Half-Face</button>
          </div>
        </div>

        <div>
          <div style="display:flex;align-items:center;gap:10px;background:#FAF7F2;padding:12px;border-radius:12px;border:1px solid #EAE0D5;margin-bottom:14px;">
            <span id="vto-swatch-dot" style="width:28px;height:28px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 1px rgba(0,0,0,0.2);"></span>
            <div>
              <strong id="vto-shade-name" style="font-size:14px;display:block;">Crimson Rani</strong>
              <span style="font-size:11.5px;color:#6E655E;">Calibrated for Indian undertones</span>
            </div>
          </div>

          <div style="margin-bottom:14px;">
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px;">TEST ON INDIAN SKIN TONES:</label>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
              <button type="button" class="btn btn-soft btn-sm vto-tone-btn" onclick="setVtoTone('brightness(1.08) saturate(0.92)', this)">Fair Ivory</button>
              <button type="button" class="btn btn-soft btn-sm vto-tone-btn btn-primary" onclick="setVtoTone('none', this)">Wheatish</button>
              <button type="button" class="btn btn-soft btn-sm vto-tone-btn" onclick="setVtoTone('brightness(0.88) saturate(1.06)', this)">Golden Tan</button>
              <button type="button" class="btn btn-soft btn-sm vto-tone-btn" onclick="setVtoTone('brightness(0.74) contrast(1.06) saturate(1.1)', this)">Dusky Rich</button>
            </div>
          </div>

          <div style="margin-bottom:14px;">
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px;">QUICK SWITCH POPULAR SHADES:</label>
            <div class="swatch-row">
              <button type="button" class="swatch-dot swatch-dot-lg" style="background:#9E1B32;" title="Crimson Rani" onclick="setVtoSwatch('#9E1B32','Crimson Rani','Velvet Matte')"></button>
              <button type="button" class="swatch-dot swatch-dot-lg" style="background:#B85D63;" title="Rosewood Nude" onclick="setVtoSwatch('#B85D63','Rosewood Nude','Velvet Matte')"></button>
              <button type="button" class="swatch-dot swatch-dot-lg" style="background:#6D2E46;" title="Berry Wine" onclick="setVtoSwatch('#6D2E46','Berry Wine','Velvet Matte')"></button>
              <button type="button" class="swatch-dot swatch-dot-lg" style="background:#B9654A;" title="Caramel Chai" onclick="setVtoSwatch('#B9654A','Caramel Chai','Velvet Matte')"></button>
              <button type="button" class="swatch-dot swatch-dot-lg" style="background:#D97B89;" title="Blush Peony" onclick="setVtoSwatch('#D97B89','Blush Peony','Soft Satin')"></button>
            </div>
          </div>

          <div style="margin-bottom:18px;">
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px;">PIGMENT INTENSITY:</label>
            <input type="range" min="0.25" max="0.95" step="0.05" value="0.72" style="width:100%;" oninput="Aurelia.vtoState.intensity=Number(this.value);renderVtoCanvas();">
          </div>

          <button id="vto-add-btn" type="button" class="btn btn-primary" style="width:100%;">Add This Shade to Bag →</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Shoppable Reel Player Modal -->
  <div id="reel-modal" class="modal">
    <div class="modal-card" style="max-width:420px;padding:0;overflow:hidden;background:#1A1514;color:#fff;">
      <div style="position:relative;aspect-ratio:9/14;">
        <img id="reel-m-img" src="" alt="" style="width:100%;height:100%;object-fit:cover;">
        <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0.4) 0%,transparent 35%,rgba(0,0,0,0.88) 100%);padding:16px;display:flex;flex-direction:column;justify-content:space-between;">
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <span id="reel-m-creator" class="pill" style="background:rgba(255,255,255,0.2);color:#fff;border:0;">@creator</span>
            <button type="button" class="icon-btn" onclick="closeReelModal()" style="padding:6px 12px;">✕</button>
          </div>
          <div>
            <h4 id="reel-m-title" class="serif" style="margin:0 0 12px;font-size:20px;"></h4>
            <div style="background:rgba(255,255,255,0.96);color:#1E1B18;border-radius:14px;padding:12px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
              <div>
                <strong id="reel-m-prod" style="font-size:13px;display:block;"></strong>
                <span id="reel-m-shade" style="font-size:11.5px;color:#6E655E;"></span>
                <div id="reel-m-price" style="font-weight:700;color:#6D2E46;font-size:14px;margin-top:2px;"></div>
              </div>
              <div style="display:flex;gap:6px;">
                <a id="reel-m-link" href="#" class="btn btn-soft btn-sm">View</a>
                <button id="reel-m-add" type="button" class="btn btn-primary btn-sm">+ Bag</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Batch Authenticity Verifier Modal -->
  <div id="batch-modal" class="modal">
    <div class="modal-card" style="max-width:480px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <h3 class="serif" style="margin:0;font-size:22px;">Verify Batch Authenticity</h3>
        <button type="button" class="icon-btn" onclick="document.getElementById('batch-modal').classList.remove('open')">✕</button>
      </div>
      <p style="font-size:13.5px;color:#6E655E;margin:0 0 14px;">
        Zero fake-product fear. Enter the batch code printed on your Aurelia pack (try <strong>AB2610A</strong> or <strong>AB2611V</strong>).
      </p>
      <div style="display:flex;gap:8px;">
        <input id="batch-code-input" class="input" placeholder="e.g. AB2610A" value="AB2610A">
        <button type="button" class="btn btn-primary" onclick="verifyBatchCode()">Verify</button>
      </div>
      <div id="batch-verify-result"></div>
    </div>
  </div>

  <button id="tour-launch-fab" type="button" class="tour-launch-fab" onclick="startAureliaTour(true)">
    <span>▶</span>
    <span>Watch Pitch Tour</span>
  </button>

  <script src="/assets/js/app.js"></script>
  <script src="/assets/js/tour.js"></script>
</body>
</html>
