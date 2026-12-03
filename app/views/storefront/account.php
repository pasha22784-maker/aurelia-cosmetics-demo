<section class="section">
  <div class="container" style="max-width:1040px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:24px;">
      <div>
        <span class="pill pill-berry" style="margin-bottom:6px;">✨ <?= e($user['role_name']) ?></span>
        <h1 class="serif" style="margin:0;font-size:32px;">Welcome, <?= e($user['name']) ?></h1>
        <p style="margin:4px 0 0;font-size:13.5px;color:#6E655E;"><?= e($user['email']) ?> <?= $user['phone'] ? '• ' . e($user['phone']) : '' ?></p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <?php if (is_admin_role($user)): ?>
          <a href="<?= e(role_home_route($user)) ?>" class="btn btn-primary btn-sm">Open My Staff Console →</a>
        <?php endif; ?>
        <a href="/quiz" class="btn btn-soft btn-sm">🧬 My Skin Quiz</a>
        <a href="/logout" class="btn btn-outline btn-sm">Sign Out</a>
      </div>
    </div>

    <!-- Beauty Wallet & Member Perks -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-bottom:26px;">
      <div class="card" style="background:linear-gradient(135deg,#6D2E46,#8C3D5A);color:#fff;">
        <div style="font-size:12px;opacity:0.85;letter-spacing:1px;">AURELIA GLOW WALLET</div>
        <div class="serif" style="font-size:34px;font-weight:700;margin:6px 0;"><?= (int)$user['glow_points'] ?> Points</div>
        <div style="font-size:13px;opacity:0.9;">Worth <?= inr(floor((int)$user['glow_points'] / 2)) ?> reward balance on skincare & shades</div>
      </div>
      <div class="card">
        <div style="font-size:12px;color:#6E655E;font-weight:700;">TOTAL ORDERS PLACED</div>
        <div class="serif" style="font-size:34px;font-weight:700;color:#1E1B18;margin:6px 0;"><?= count($orders) ?></div>
        <div style="font-size:13px;color:#2E6F5E;">✓ Priority Express Dispatch Eligible</div>
      </div>
      <div class="card" style="background:#F6E9E4;">
        <div style="font-size:12px;color:#6D2E46;font-weight:700;">MEMBER EXCLUSIVE OFFER</div>
        <div class="serif" style="font-size:22px;font-weight:700;margin:6px 0;">Code: GLOW20</div>
        <div style="font-size:12.5px;color:#6E655E;">20% Off above ₹799 + Extra 5% on UPI!</div>
      </div>
    </div>

    <!-- My Orders History -->
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h2 class="serif" style="margin:0;font-size:24px;">My Order History</h2>
        <a href="/shop" class="btn btn-primary btn-sm">Shop New Shades →</a>
      </div>

      <?php if (empty($orders)): ?>
        <div style="text-align:center;padding:36px 16px;">
          <p style="color:#6E655E;margin-bottom:14px;">You haven't placed an order yet with this account.</p>
          <a href="/shop" class="btn btn-soft">Explore Bestsellers</a>
        </div>
      <?php else: ?>
        <div style="display:grid;gap:14px;">
          <?php foreach ($orders as $o): ?>
            <div style="border:1px solid #EAE0D5;border-radius:14px;padding:16px;background:#FAF7F2;">
              <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:10px;padding-bottom:10px;border-bottom:1px solid #EAE0D5;">
                <div>
                  <strong style="font-size:16px;">Order #<?= e($o['order_number']) ?></strong>
                  <span style="font-size:12.5px;color:#6E655E;margin-left:8px;"><?= date('d M Y', strtotime($o['created_at'])) ?></span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                  <span class="pill pill-sage"><?= e($o['order_status']) ?></span>
                  <strong style="font-size:16px;color:#6D2E46;"><?= inr($o['grand_total']) ?></strong>
                </div>
              </div>

              <div style="display:grid;gap:6px;margin-bottom:12px;">
                <?php foreach ($o['items'] as $it): ?>
                  <div style="display:flex;justify-content:space-between;align-items:center;font-size:13px;">
                    <span><?= e($it['product_name']) ?> <span style="color:#6E655E;">(<?= e($it['variant_label']) ?> × <?= (int)$it['quantity'] ?>)</span></span>
                    <button type="button" class="btn btn-soft btn-sm" style="padding:4px 10px;font-size:11.5px;" onclick="addToCart(<?= (int)$it['variant_id'] ?>, 1)">Reorder</button>
                  </div>
                <?php endforeach; ?>
              </div>

              <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;font-size:12.5px;">
                <span style="color:#6E655E;">Payment: <?= e($o['payment_method']) ?> (<?= e($o['payment_status']) ?>)</span>
                <a href="/track?order=<?= urlencode($o['order_number']) ?>" class="btn btn-outline btn-sm">Track Package →</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
