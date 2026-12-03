<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="pill pill-sage" style="margin-bottom:6px;">🎁 Custom Bundle Builder</span>
        <h1 class="section-title">Build Your Own 3-Step Kit @ ₹999</h1>
        <p style="color:#6E655E;margin:6px 0 0;">Pick 1 item from each step below — actual worth up to ₹2,200, yours for flat <strong>₹999</strong>!</p>
      </div>
    </div>

    <?php
    $steps = [
        ['num' => 1, 'title' => 'Step 1: Choose Your Cleanser / Glow Prep', 'items' => $step1],
        ['num' => 2, 'title' => 'Step 2: Choose Your Clinical Active Serum', 'items' => $step2],
        ['num' => 3, 'title' => 'Step 3: Choose Sunscreen, Cream or Lip Color', 'items' => $step3],
    ];
    foreach ($steps as $st): ?>
      <div style="margin-bottom:28px;">
        <h3 class="serif" style="font-size:22px;margin:0 0 14px;"><?= e($st['title']) ?></h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px;">
          <?php foreach ($st['items'] as $p): $v = $p['default_variant']; if (!$v) continue; ?>
            <div
              class="card combo-card"
              data-step="<?= $st['num'] ?>"
              data-variant-id="<?= (int)$v['id'] ?>"
              data-name="<?= e($p['name']) ?>"
              data-price="<?= (float)$v['selling_price'] ?>"
              style="padding:14px;cursor:pointer;transition:all .2s;"
              onclick="selectComboItem(this)">
              <img src="/<?= e($v['image_path']) ?>" alt="<?= e($p['name']) ?>" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:10px;margin-bottom:10px;">
              <strong style="font-size:14px;display:block;"><?= e($p['name']) ?></strong>
              <span style="font-size:12px;color:#6E655E;"><?= e($v['shade_name']) ?> • Worth <?= inr($v['selling_price']) ?></span>
              <div class="combo-check" style="margin-top:8px;font-size:12px;font-weight:700;color:#6D2E46;">Tap to Select</div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Sticky Combo Summary Bar -->
    <div class="card" style="position:sticky;bottom:76px;z-index:40;background:#1E1B18;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;box-shadow:0 16px 36px rgba(0,0,0,0.25);">
      <div>
        <div style="font-size:12px;color:#EEDAD3;">YOUR 3-STEP BOX: <span id="combo-count">0 / 3 Selected</span></div>
        <div id="combo-summary-names" style="font-size:14px;font-weight:600;margin-top:2px;">Select 1 product from each step above</div>
      </div>
      <div style="display:flex;align-items:center;gap:14px;">
        <div style="text-align:right;">
          <div style="font-size:12px;color:#C4E0D4;">You Save <span id="combo-save">₹0</span></div>
          <strong class="serif" style="font-size:24px;">₹999 Only</strong>
        </div>
        <button id="combo-add-btn" type="button" class="btn btn-primary" style="background:#C48B7B;" disabled onclick="submitComboBox()">
          Add Kit to Bag →
        </button>
      </div>
    </div>
  </div>
</section>

<script>
const comboSelection = { 1: null, 2: null, 3: null };

function selectComboItem(card) {
  const step = Number(card.dataset.step);
  document.querySelectorAll(`.combo-card[data-step="${step}"]`).forEach(c => {
    c.style.borderColor = '#EAE0D5';
    c.style.background = '#FFFFFF';
    c.querySelector('.combo-check').textContent = 'Tap to Select';
  });
  card.style.borderColor = '#6D2E46';
  card.style.background = '#F6E9E4';
  card.querySelector('.combo-check').textContent = '✓ Selected for Step ' + step;

  comboSelection[step] = {
    id: Number(card.dataset.variantId),
    name: card.dataset.name,
    price: Number(card.dataset.price),
  };

  const chosen = [comboSelection[1], comboSelection[2], comboSelection[3]].filter(Boolean);
  document.getElementById('combo-count').textContent = `${chosen.length} / 3 Selected`;
  document.getElementById('combo-summary-names').textContent = chosen.map(c => c.name).join(' + ') || 'Select 1 product from each step';
  const totalWorth = chosen.reduce((a, b) => a + b.price, 0);
  document.getElementById('combo-save').textContent = formatInr(Math.max(0, totalWorth - 999));
  document.getElementById('combo-add-btn').disabled = chosen.length < 3;
}

async function submitComboBox() {
  const ids = [comboSelection[1].id, comboSelection[2].id, comboSelection[3].id];
  const res = await fetch('/api/cart/combo', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ variant_ids: ids }),
  });
  const d = await res.json();
  if (d.ok) {
    renderCartSummary(d.summary);
    openCartDrawer();
    showToast('3-Step ₹999 Kit added to bag!');
  } else {
    showToast(d.error || 'Error adding kit', true);
  }
}
</script>
