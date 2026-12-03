<?php
$v = $product['default_variant'];
$disc = $v ? calc_discount_pct((float)$v['mrp'], (float)$v['selling_price']) : 0;
$isMakeup = ($product['product_type'] ?? '') === 'makeup';
?>
<section class="section" style="padding-top:24px;">
  <div class="container">
    <div style="font-size:12.5px;color:#6E655E;margin-bottom:18px;">
      <a href="/">Home</a> / <a href="/shop?cat=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a> / <strong><?= e($product['name']) ?></strong>
    </div>

    <div class="pdp-grid">
      <!-- Left Gallery & Skin Tone Swatch Compare -->
      <div>
        <div class="pdp-gallery">
          <img id="pdp-main-img" class="pdp-main-img" src="/<?= e($v['image_path']) ?>" alt="<?= e($product['name']) ?>">
          <?php if ($isMakeup): ?>
            <button
              id="pdp-vto-btn"
              type="button"
              class="btn btn-primary btn-sm"
              style="position:absolute;bottom:28px;right:28px;"
              onclick="openVtoModal({hex:currentPdpVariant.hex_color,shade:currentPdpVariant.shade_name,finish:currentPdpVariant.finish,productName:<?= e(json_encode($product['name'])) ?>,variantId:currentPdpVariant.id})">
              ✨ Try This Shade Live
            </button>
          <?php endif; ?>
        </div>

        <!-- Compare on 4 Indian Skin Tones -->
        <?php if (!empty($v['hex_color'])): ?>
          <div style="margin-top:14px;">
            <div style="font-size:11.5px;font-weight:700;letter-spacing:0.8px;color:#6E655E;margin-bottom:6px;">SHADE SWATCH ON 4 INDIAN SKIN TONES:</div>
            <div class="skin-tone-strip">
              <?php
              $tones = [
                  ['Fair Ivory', '#F0CBB4'],
                  ['Medium Golden', '#D8A37F'],
                  ['Wheatish Olive', '#B9825A'],
                  ['Dusky Deep', '#7E4D33'],
              ];
              foreach ($tones as $t): ?>
                <div class="tone-swatch-card">
                  <div class="tone-arm" style="background:<?= $t[1] ?>;">
                    <span class="tone-arm-dab pdp-tone-dab" style="background:<?= e($v['hex_color']) ?>;"></span>
                  </div>
                  <span><?= $t[0] ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Right Product Info & Swatches -->
      <div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px;">
          <span class="pill pill-berry"><?= e($product['category_name']) ?></span>
          <span class="rating-chip">★ <?= e((string)$product['avg_rating']) ?> • <?= (int)$product['review_count'] ?> Verified Reviews</span>
        </div>

        <h1 class="serif" style="font-size:clamp(26px,3.2vw,36px);margin:0 0 6px;line-height:1.15;"><?= e($product['name']) ?></h1>
        <p style="color:#6E655E;font-size:15px;margin:0 0 16px;"><?= e($product['subtitle']) ?></p>

        <!-- Price Block -->
        <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #EAE0D5;">
          <span id="pdp-price" class="serif" style="font-size:32px;font-weight:700;color:#6D2E46;"><?= inr($v['selling_price']) ?></span>
          <span id="pdp-mrp" style="font-size:16px;color:#6E655E;text-decoration:line-through;"><?= (float)$v['mrp'] > (float)$v['selling_price'] ? inr($v['mrp']) : '' ?></span>
          <span id="pdp-disc" class="pill pill-sage" style="<?= $disc > 0 ? '' : 'display:none;' ?>"><?= $disc ?>% OFF</span>
          <span style="font-size:12px;color:#6E655E;">(Incl. <?= (float)$product['gst_percent'] ?>% GST)</span>
        </div>

        <!-- Shade / Size Swatches -->
        <div style="margin-bottom:18px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-size:13px;">Selected Variant: <strong id="pdp-shade-label"><?= e($v['shade_name']) ?></strong> <span id="pdp-meta-label" style="color:#6E655E;font-size:12px;">(<?= e(trim($v['finish'] . ' • ' . $v['undertone'] . ' • ' . $v['size_label'], ' •')) ?>)</span></span>
            <span id="pdp-stock-badge" class="pill <?= (int)$v['stock_qty'] <= 5 ? 'pill-berry' : 'pill-sage' ?>" style="font-size:11px;">
              <?= (int)$v['stock_qty'] <= 5 ? "Only {$v['stock_qty']} left!" : 'In Stock & Ready' ?>
            </span>
          </div>

          <div class="swatch-row">
            <?php foreach ($product['variants'] as $idx => $sv): ?>
              <button
                type="button"
                class="swatch-dot swatch-dot-lg <?= $idx === 0 ? 'active' : '' ?>"
                style="background:<?= e($sv['hex_color'] ?: '#D4A17A') ?>;"
                title="<?= e($sv['shade_name']) ?>"
                onclick='selectPdpVariant(<?= json_encode($sv) ?>, this)'>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Add to Bag Row -->
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:18px;">
          <button type="button" class="btn btn-primary" style="flex:1;padding:14px 24px;" onclick="addToCart(currentPdpVariant.id, 1)">
            Add to Beauty Bag — <span id="pdp-btn-price"><?= inr($v['selling_price']) ?></span>
          </button>
          <?php if ($isMakeup): ?>
            <button type="button" class="btn btn-outline" onclick="openVtoModal({hex:currentPdpVariant.hex_color,shade:currentPdpVariant.shade_name,finish:currentPdpVariant.finish,productName:<?= e(json_encode($product['name'])) ?>,variantId:currentPdpVariant.id})">
              Try On
            </button>
          <?php endif; ?>
        </div>

        <!-- Fresh Batch & Authenticity Card -->
        <div style="background:#E5F1EC;border:1px solid #C4E0D4;border-radius:14px;padding:12px 14px;margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
          <div style="font-size:12.5px;">
            <strong style="color:#2E6F5E;">✓ Fresh Batch Guaranteed</strong><br>
            <span>Batch <strong id="pdp-batch-no"><?= e($v['batch_no']) ?></strong> • Mfg <?= date('M Y', strtotime($v['mfg_date'])) ?> • Best Before <strong id="pdp-exp-date"><?= date('M Y', strtotime($v['expiry_date'])) ?></strong></span>
          </div>
          <button type="button" class="btn btn-soft btn-sm" onclick="document.getElementById('batch-code-input').value=currentPdpVariant.batch_no;document.getElementById('batch-modal').classList.add('open');verifyBatchCode();">
            Verify Lab QC
          </button>
        </div>

        <!-- Pincode Delivery & COD Check -->
        <div class="card" style="padding:14px;margin-bottom:18px;">
          <label style="font-size:12px;font-weight:700;display:block;margin-bottom:8px;">DELIVERY ETA & COD AVAILABILITY:</label>
          <div style="display:flex;gap:8px;">
            <input id="pincode-input" class="input" style="padding:9px 12px;" maxlength="6" placeholder="Enter 6-digit Pincode (e.g. 400050)" value="400050">
            <button type="button" class="btn btn-soft btn-sm" onclick="checkPincodeEta()">Check</button>
          </div>
          <div id="pincode-result"></div>
        </div>

        <!-- Clean Beauty Trust Badges -->
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
          <?php foreach (explode(',', (string)$product['free_from_tags']) as $tag): ?>
            <span class="pill pill-sage">✓ <?= e(trim($tag)) ?></span>
          <?php endforeach; ?>
        </div>

        <!-- Know Your Formula (Actives Breakdown) -->
        <div class="card" style="padding:18px;">
          <h3 class="serif" style="margin:0 0 10px;font-size:19px;">Know Your Formula (Active Ingredients)</h3>
          <p style="font-size:13.5px;color:#6E655E;margin:0 0 12px;"><?= e($product['description']) ?></p>
          <div style="display:grid;gap:8px;">
            <?php foreach ($product['ingredients'] as $ing): ?>
              <div style="background:#FAF7F2;border:1px solid #EAE0D5;border-radius:10px;padding:10px 12px;display:flex;justify-content:space-between;gap:12px;align-items:center;">
                <div>
                  <strong style="font-size:13px;"><?= e($ing['name']) ?></strong>
                  <div style="font-size:12px;color:#6E655E;"><?= e($ing['benefit']) ?></div>
                </div>
                <span class="pill pill-berry" style="font-size:11.5px;"><?= e($ing['pct']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
          <div style="margin-top:12px;font-size:12.5px;color:#6E655E;">
            <strong>How to Use:</strong> <?= e($product['how_to_use']) ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Reviews + Moderation Demo Form -->
    <div style="margin-top:46px;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;">
      <div>
        <h2 class="serif" style="font-size:26px;margin:0 0 14px;">Verified Customer Reviews (<?= (int)$product['review_count'] ?>)</h2>
        <?php if (empty($product['reviews'])): ?>
          <div class="card"><p style="margin:0;color:#6E655E;">No approved reviews yet for this product. Submit one on the right!</p></div>
        <?php else: ?>
          <div style="display:grid;gap:12px;">
            <?php foreach ($product['reviews'] as $rv): ?>
              <div class="card">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                  <span style="color:#B68A4A;font-weight:700;"><?= str_repeat('★', (int)$rv['rating']) ?></span>
                  <?php if ((int)$rv['is_verified_buyer'] === 1): ?>
                    <span class="pill pill-sage" style="font-size:11px;">✓ Verified Buyer</span>
                  <?php endif; ?>
                </div>
                <strong><?= e($rv['title']) ?></strong>
                <p style="font-size:13px;color:#6E655E;margin:6px 0 8px;"><?= e($rv['comment']) ?></p>
                <div style="font-size:12px;color:#6E655E;"><?= e($rv['reviewer_name']) ?> • <?= e($rv['skin_type']) ?> • Shade: <?= e($rv['shade_purchased']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="card" style="height:fit-content;">
        <h3 class="serif" style="margin:0 0 6px;font-size:21px;">Write a Product Review</h3>
        <p style="font-size:12.5px;color:#6E655E;margin:0 0 14px;">Submitted reviews enter Admin Moderation to prevent spam before going live.</p>
        <form id="pdp-review-form" onsubmit="submitPdpReview(event)">
          <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
          <div style="display:grid;gap:10px;">
            <input name="reviewer_name" class="input" placeholder="Your Name" required>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <select name="skin_type" class="input">
                <option value="Wheatish / Combination">Wheatish / Combination</option>
                <option value="Oily Acne-Prone">Oily Acne-Prone</option>
                <option value="Dry / Sensitive">Dry / Sensitive</option>
                <option value="Dusky Warm">Dusky Warm</option>
              </select>
              <select name="rating" class="input">
                <option value="5">★★★★★ (5/5)</option>
                <option value="4">★★★★☆ (4/5)</option>
                <option value="3">★★★☆☆ (3/5)</option>
              </select>
            </div>
            <input name="shade_purchased" class="input" value="<?= e($v['shade_name']) ?>" placeholder="Shade / Size used">
            <input name="title" class="input" placeholder="Review Headline" required>
            <textarea name="comment" class="input" rows="3" placeholder="Share texture, wear time or glow results..." required></textarea>
            <button type="submit" class="btn btn-primary">Submit Review</button>
          </div>
        </form>
        <div id="review-submit-msg" style="margin-top:10px;font-size:13px;"></div>
      </div>
    </div>
  </div>
</section>

<script>
let currentPdpVariant = <?= json_encode($v) ?>;

function selectPdpVariant(v, btn) {
  currentPdpVariant = v;
  document.querySelectorAll('.swatch-dot-lg').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');

  document.getElementById('pdp-main-img').src = '/' + v.image_path;
  document.getElementById('pdp-shade-label').textContent = v.shade_name;
  document.getElementById('pdp-meta-label').textContent = `(${[v.finish, v.undertone, v.size_label].filter(Boolean).join(' • ')})`;
  document.getElementById('pdp-price').textContent = formatInr(v.selling_price);
  document.getElementById('pdp-btn-price').textContent = formatInr(v.selling_price);
  document.getElementById('pdp-mrp').textContent = Number(v.mrp) > Number(v.selling_price) ? formatInr(v.mrp) : '';
  const disc = Number(v.mrp) > Number(v.selling_price) ? Math.round(((v.mrp - v.selling_price) / v.mrp) * 100) : 0;
  const discEl = document.getElementById('pdp-disc');
  if (disc > 0) {
    discEl.style.display = 'inline-flex';
    discEl.textContent = disc + '% OFF';
  } else {
    discEl.style.display = 'none';
  }

  const sb = document.getElementById('pdp-stock-badge');
  if (Number(v.stock_qty) <= 5) {
    sb.className = 'pill pill-berry';
    sb.textContent = `Only ${v.stock_qty} left!`;
  } else {
    sb.className = 'pill pill-sage';
    sb.textContent = 'In Stock & Ready';
  }

  document.getElementById('pdp-batch-no').textContent = v.batch_no;
  document.querySelectorAll('.pdp-tone-dab').forEach(d => d.style.background = v.hex_color);
}

async function submitPdpReview(e) {
  e.preventDefault();
  const fd = new FormData(e.target);
  const payload = Object.fromEntries(fd.entries());
  const res = await fetch('/api/review', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload),
  });
  const d = await res.json();
  const box = document.getElementById('review-submit-msg');
  if (d.ok) {
    box.innerHTML = `<div class="alert alert-success">${d.message}</div>`;
    e.target.reset();
  } else {
    box.innerHTML = `<div class="alert alert-error">${d.error}</div>`;
  }
}

document.addEventListener('DOMContentLoaded', () => checkPincodeEta());
</script>
