<!-- Top Strip & Flash Sale Controls -->
<div class="card" style="margin-bottom:20px;">
  <h3 class="serif" style="margin:0 0 12px;font-size:21px;">Storefront Offer Bar, Flash Sale & Cart Thresholds</h3>
  <form method="post" action="/admin/marketing" style="display:grid;gap:12px;">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_settings">
    <div>
      <label style="font-size:12px;font-weight:700;">Top Announcement Strip Text</label>
      <input name="announcement_text" class="input" value="<?= e($settings['announcement_text'] ?? '') ?>">
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;align-items:end;">
      <div>
        <label style="font-size:12px;font-weight:700;">Flash Sale Label</label>
        <input name="flash_sale_title" class="input" value="<?= e($settings['flash_sale_title'] ?? '') ?>">
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;">Free Shipping Threshold (₹)</label>
        <input name="free_shipping_threshold" type="number" class="input" value="<?= e($settings['free_shipping_threshold'] ?? '499') ?>">
      </div>
      <div>
        <label style="font-size:12px;font-weight:700;">Free Mini Gift Threshold (₹)</label>
        <input name="free_gift_threshold" type="number" class="input" value="<?= e($settings['free_gift_threshold'] ?? '999') ?>">
      </div>
      <label style="display:flex;align-items:center;gap:8px;padding:10px;background:#FAF7F2;border-radius:10px;border:1px solid #E7DFD5;cursor:pointer;">
        <input type="checkbox" name="flash_sale_enabled" <?= ($settings['flash_sale_enabled'] ?? '1') === '1' ? 'checked' : '' ?>>
        <span style="font-size:13px;font-weight:600;">Flash Timer LIVE</span>
      </label>
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Save & Push Live to Storefront →</button>
    </div>
  </form>
</div>

<!-- Hero Banners Manager -->
<div class="card" style="margin-bottom:20px;">
  <h3 class="serif" style="margin:0 0 12px;font-size:21px;">Homepage Hero Banners</h3>
  <div class="table-wrap" style="margin-bottom:16px;">
    <table>
      <thead><tr><th>Badge</th><th>Title & Subtitle</th><th>CTA Link</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($banners as $b): ?>
          <tr>
            <td><span class="badge badge-berry"><?= e($b['badge']) ?></span></td>
            <td><strong><?= e($b['title']) ?></strong><br><span style="font-size:12px;color:#6E655E;"><?= e($b['subtitle']) ?></span></td>
            <td style="font-size:12px;"><?= e($b['cta_link']) ?></td>
            <td><span class="badge <?= (int)$b['is_active'] === 1 ? 'badge-sage' : 'badge-danger' ?>"><?= (int)$b['is_active'] === 1 ? 'LIVE' : 'OFF' ?></span></td>
            <td>
              <form method="post" action="/admin/marketing">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="toggle_banner">
                <input type="hidden" name="banner_id" value="<?= (int)$b['id'] ?>">
                <button type="submit" class="btn btn-soft btn-sm"><?= (int)$b['is_active'] === 1 ? 'Turn Off' : 'Make Live' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <details>
    <summary style="cursor:pointer;font-size:13px;font-weight:700;color:#6D2E46;">+ Publish New Hero Banner</summary>
    <form method="post" action="/admin/marketing" enctype="multipart/form-data" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;margin-top:12px;padding:12px;background:#FAF7F2;border-radius:10px;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create_banner">
      <input name="badge" class="input" placeholder="Badge (e.g. MONSOON SALE)" value="SPECIAL OFFER">
      <input name="title" class="input" required placeholder="Headline *">
      <input name="subtitle" class="input" placeholder="Short subtitle">
      <input name="cta_text" class="input" value="Shop Now">
      <input name="cta_link" class="input" value="/shop">
      <input name="banner_image" type="file" accept="image/*" class="input" style="padding:7px;">
      <button type="submit" class="btn btn-primary btn-sm">Publish Banner</button>
    </form>
  </details>
</div>

<!-- Promo Coupons Engine -->
<div class="card">
  <h3 class="serif" style="margin:0 0 12px;font-size:21px;">Promo Codes & Discount Rules</h3>
  <div class="table-wrap" style="margin-bottom:16px;">
    <table>
      <thead><tr><th>Code</th><th>Offer</th><th>Min Cart</th><th>Used</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($coupons as $c): ?>
          <tr>
            <td><strong><?= e($c['code']) ?></strong></td>
            <td><?= $c['discount_type'] === 'percent' ? (int)$c['discount_value'] . '% Off (Max ' . inr($c['max_discount']) . ')' : 'Flat ' . inr($c['discount_value']) . ' Off' ?><br><span style="font-size:11.5px;color:#6E655E;"><?= e($c['description']) ?></span></td>
            <td><?= inr($c['min_cart_amount']) ?></td>
            <td><?= (int)$c['used_count'] ?></td>
            <td><span class="badge <?= (int)$c['is_active'] === 1 ? 'badge-sage' : 'badge-danger' ?>"><?= (int)$c['is_active'] === 1 ? 'ACTIVE' : 'PAUSED' ?></span></td>
            <td>
              <form method="post" action="/admin/marketing">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="toggle_coupon">
                <input type="hidden" name="coupon_id" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="btn btn-soft btn-sm"><?= (int)$c['is_active'] === 1 ? 'Pause' : 'Activate' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <form method="post" action="/admin/marketing" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:10px;padding:12px;background:#FAF7F2;border-radius:10px;">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="create_coupon">
    <input name="code" class="input" required placeholder="CODE (e.g. SAVE25)">
    <select name="discount_type" class="input">
      <option value="percent">% Discount</option>
      <option value="flat">Flat ₹ Off</option>
    </select>
    <input name="discount_value" type="number" class="input" value="25" placeholder="Value">
    <input name="min_cart_amount" type="number" class="input" value="599" placeholder="Min Cart ₹">
    <input name="max_discount" type="number" class="input" value="350" placeholder="Max Cap ₹">
    <input name="description" class="input" placeholder="Description" value="Special festive discount">
    <button type="submit" class="btn btn-primary btn-sm">+ Create Coupon</button>
  </form>
</div>
