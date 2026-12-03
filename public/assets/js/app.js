/**
 * Aurelia Botanics — Interactive Storefront & Beauty-Tech Engine
 */

const Aurelia = {
  cartOpen: false,
  vtoState: {
    hex: '#9E1B32',
    shade: 'Crimson Rani',
    finish: 'Velvet Matte',
    productName: 'Velvet Matte Cloud Lipstick',
    variantId: 0,
    intensity: 0.72,
    toneFilter: 'none',
    customImage: null,
    splitMode: false,
    mode: 'lip',
  },
};

function formatInr(n) {
  return '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');
}

// --- Toast Notification ---
function showToast(msg, isError = false) {
  let el = document.getElementById('aurelia-toast');
  if (!el) {
    el = document.createElement('div');
    el.id = 'aurelia-toast';
    el.style.cssText = 'position:fixed;bottom:78px;left:50%;transform:translateX(-50%);z-index:200;padding:11px 20px;border-radius:999px;font-size:13px;font-weight:600;box-shadow:0 12px 28px rgba(0,0,0,0.2);transition:opacity .25s;';
    document.body.appendChild(el);
  }
  el.style.background = isError ? '#9F2222' : '#1E1B18';
  el.style.color = '#FFFFFF';
  el.textContent = msg;
  el.style.opacity = '1';
  clearTimeout(el._timer);
  el._timer = setTimeout(() => { el.style.opacity = '0'; }, 2800);
}

// --- Flash Countdown Timer ---
function initCountdown() {
  const el = document.getElementById('flash-countdown');
  if (!el) return;
  const endTs = new Date(el.dataset.end.replace(' ', 'T')).getTime();
  function tick() {
    const diff = Math.max(0, endTs - Date.now());
    const hrs = Math.floor(diff / 3600000);
    const mins = Math.floor((diff % 3600000) / 60000);
    const secs = Math.floor((diff % 60000) / 1000);
    el.textContent = `${String(hrs).padStart(2,'0')}h : ${String(mins).padStart(2,'0')}m : ${String(secs).padStart(2,'0')}s`;
  }
  tick();
  setInterval(tick, 1000);
}

// --- Hero Carousel ---
function initHeroCarousel() {
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  if (slides.length <= 1) return;
  let idx = 0;
  function show(i) {
    idx = (i + slides.length) % slides.length;
    slides.forEach((s, k) => s.style.display = k === idx ? 'grid' : 'none');
    dots.forEach((d, k) => d.classList.toggle('active', k === idx));
  }
  dots.forEach((d, k) => d.addEventListener('click', () => show(k)));
  setInterval(() => show(idx + 1), 6500);
}

// --- Live Smart Search ---
function initSmartSearch() {
  const input = document.getElementById('smart-search-input');
  const drop = document.getElementById('smart-search-dropdown');
  if (!input || !drop) return;
  let timer = null;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    const q = input.value.trim();
    if (q.length < 2) {
      drop.classList.remove('open');
      return;
    }
    timer = setTimeout(async () => {
      const res = await fetch('/api/search?q=' + encodeURIComponent(q));
      const data = await res.json();
      if (!data.results || !data.results.length) {
        drop.innerHTML = `<div style="padding:12px;font-size:13px;color:#6E655E;">No matches for "${q}". Try "Vitamin C", "Acne", or "Crimson".</div>`;
      } else {
        drop.innerHTML = data.results.map(r => `
          <a href="/product/${r.slug}" class="search-item">
            <img src="/${r.image}" alt="${r.name}">
            <div style="flex:1;min-width:0;">
              <div style="font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${r.name}</div>
              <div style="font-size:11.5px;color:#6E655E;">${r.cat} • ${r.shade}</div>
            </div>
            <strong style="font-size:13px;color:#6D2E46;">${formatInr(r.price)}</strong>
          </a>
        `).join('');
      }
      drop.classList.add('open');
    }, 220);
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.search-box-wrap')) drop.classList.remove('open');
  });
}

// --- Product Card Swatch Switching (Zero Page Reload) ---
function selectCardSwatch(btn) {
  const card = btn.closest('.product-card');
  if (!card) return;
  card.querySelectorAll('.swatch-dot').forEach(d => d.classList.remove('active'));
  btn.classList.add('active');

  const vid = btn.dataset.variantId;
  const shade = btn.dataset.shade;
  const hex = btn.dataset.hex;
  const price = Number(btn.dataset.price);
  const mrp = Number(btn.dataset.mrp);
  const img = btn.dataset.image;
  const finish = btn.dataset.finish || '';

  const imgEl = card.querySelector('.card-main-img');
  if (imgEl && img) imgEl.src = '/' + img;

  const shadeDot = card.querySelector('.card-shade-dot');
  if (shadeDot && hex) shadeDot.style.background = hex;
  const shadeLabel = card.querySelector('.card-shade-label');
  if (shadeLabel) shadeLabel.textContent = shade;

  const priceEl = card.querySelector('.price-now');
  if (priceEl) priceEl.textContent = formatInr(price);
  const mrpEl = card.querySelector('.price-mrp');
  if (mrpEl) mrpEl.textContent = mrp > price ? formatInr(mrp) : '';

  const addBtn = card.querySelector('.card-add-btn');
  if (addBtn) addBtn.dataset.variantId = vid;

  const tryBtn = card.querySelector('.tryon-pill-btn');
  if (tryBtn) {
    tryBtn.dataset.hex = hex;
    tryBtn.dataset.shade = shade;
    tryBtn.dataset.finish = finish;
    tryBtn.dataset.variantId = vid;
  }
}

// --- Cart Drawer Management ---
function openCartDrawer() {
  document.getElementById('cart-backdrop')?.classList.add('open');
  document.getElementById('cart-drawer')?.classList.add('open');
  refreshCartDrawer();
}

function closeCartDrawer() {
  document.getElementById('cart-backdrop')?.classList.remove('open');
  document.getElementById('cart-drawer')?.classList.remove('open');
}

async function addToCart(variantId, qty = 1) {
  const res = await fetch('/api/cart/add', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ variant_id: Number(variantId), qty: Number(qty) }),
  });
  const data = await res.json();
  if (!data.ok) {
    showToast(data.error || 'Could not add item', true);
    return;
  }
  renderCartSummary(data.summary);
  openCartDrawer();
  showToast('Added to your beauty bag!');
}

async function updateCartQty(variantId, qty) {
  const res = await fetch('/api/cart/update', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ variant_id: Number(variantId), qty: Number(qty) }),
  });
  const data = await res.json();
  if (data.ok) renderCartSummary(data.summary);
}

async function applyCartCoupon(code) {
  const res = await fetch('/api/coupon', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ code }),
  });
  const data = await res.json();
  const msgEl = document.getElementById('drawer-coupon-msg');
  if (msgEl) {
    msgEl.style.color = data.ok ? '#2E6F5E' : '#9F2222';
    msgEl.textContent = data.ok ? data.message : data.error;
  }
  if (data.ok && data.summary) renderCartSummary(data.summary);
}

async function selectFreeGift(gift) {
  const res = await fetch('/api/cart/gift', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ gift }),
  });
  const data = await res.json();
  if (data.ok) {
    renderCartSummary(data.summary);
    showToast('Free mini gift updated!');
  }
}

async function refreshCartDrawer() {
  const res = await fetch('/api/cart');
  const data = await res.json();
  if (data.ok) renderCartSummary(data.summary);
}

function renderCartSummary(s) {
  document.querySelectorAll('.bag-count').forEach(el => {
    el.textContent = s.item_count;
  });

  const progText = document.getElementById('drawer-progress-text');
  const progBar = document.getElementById('drawer-progress-bar');
  if (progText && progBar) {
    const pct = Math.min(100, Math.round((s.subtotal / s.free_gift_threshold) * 100));
    progBar.style.width = pct + '%';
    if (!s.unlocked_shipping) {
      progText.innerHTML = `Add <strong>${formatInr(s.shipping_remaining)}</strong> more for <strong>Free Express Shipping</strong> (and ${formatInr(s.gift_remaining)} for a Free Mini Gift!)`;
    } else if (!s.unlocked_gift) {
      progText.innerHTML = `Free Shipping Unlocked! Add <strong>${formatInr(s.gift_remaining)}</strong> more to unlock a <strong>Free Travel Mini Gift</strong>!`;
    } else {
      progText.innerHTML = `Unlocked: <strong>Free Express Shipping + Free ${s.free_gift_name}!</strong>`;
    }
  }

  const body = document.getElementById('drawer-items');
  const foot = document.getElementById('drawer-foot');
  if (!body || !foot) return;

  if (!s.items.length) {
    body.innerHTML = `
      <div style="text-align:center;padding:48px 16px;">
        <div style="font-size:40px;margin-bottom:10px;">🛍️</div>
        <h3 class="serif" style="margin:0 0 6px;">Your Beauty Bag is Empty</h3>
        <p style="font-size:13px;color:#6E655E;margin-bottom:18px;">Explore clinically proven actives & Indian-undertone lipsticks.</p>
        <a href="/shop" class="btn btn-primary btn-sm" onclick="closeCartDrawer()">Explore Bestsellers</a>
      </div>`;
    foot.style.display = 'none';
    return;
  }

  foot.style.display = 'block';

  let giftPickerHtml = '';
  if (s.unlocked_gift) {
    const gifts = ['Mini Vitamin C Serum 5ml', 'Mini Velvet Lip Balm 1.8g', 'Mini Salicylic Cleanser 15ml'];
    giftPickerHtml = `
      <div style="background:#E5F1EC;border:1px solid #C4E0D4;border-radius:12px;padding:12px;margin-bottom:14px;">
        <div style="font-size:12px;font-weight:700;color:#2E6F5E;margin-bottom:6px;">🎁 FREE MINI GIFT UNLOCKED — CHOOSE YOURS:</div>
        <select class="input" style="padding:7px 10px;font-size:12.5px;" onchange="selectFreeGift(this.value)">
          ${gifts.map(g => `<option value="${g}" ${s.free_gift_name === g ? 'selected' : ''}>${g} (FREE)</option>`).join('')}
        </select>
      </div>`;
  }

  body.innerHTML = giftPickerHtml + s.items.map(it => `
    <div style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #EAE0D5;">
      <img src="/${it.image_path}" alt="${it.product_name}" style="width:68px;height:68px;border-radius:10px;object-fit:cover;">
      <div style="flex:1;min-width:0;">
        <a href="/product/${it.product_slug}" style="font-weight:600;font-size:13.5px;display:block;">${it.product_name}</a>
        <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#6E655E;margin:3px 0 8px;">
          ${it.hex_color ? `<span style="width:11px;height:11px;border-radius:50%;background:${it.hex_color};display:inline-block;border:1px solid rgba(0,0,0,0.15);"></span>` : ''}
          <span>${it.shade_name} ${it.size_label ? '• ' + it.size_label : ''}</span>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;">
          <div style="display:inline-flex;align-items:center;border:1px solid #EAE0D5;border-radius:999px;overflow:hidden;">
            <button type="button" onclick="updateCartQty(${it.variant_id}, ${it.qty - 1})" style="border:0;background:#FAF7F2;padding:4px 10px;cursor:pointer;">−</button>
            <span style="padding:0 9px;font-size:12.5px;font-weight:600;">${it.qty}</span>
            <button type="button" onclick="updateCartQty(${it.variant_id}, ${it.qty + 1})" style="border:0;background:#FAF7F2;padding:4px 10px;cursor:pointer;">+</button>
          </div>
          <strong style="font-size:14px;">${formatInr(it.line_total)}</strong>
        </div>
      </div>
    </div>
  `).join('');

  document.getElementById('drawer-subtotal').textContent = formatInr(s.subtotal);
  document.getElementById('drawer-discount').textContent = s.coupon_discount + s.combo_discount > 0
    ? '-' + formatInr(s.coupon_discount + s.combo_discount)
    : '₹0';
  document.getElementById('drawer-total').textContent = formatInr(s.grand_total);
}

// --- Before / After Slider ---
function initBeforeAfter() {
  const range = document.getElementById('ba-range');
  const after = document.getElementById('ba-after');
  const divider = document.getElementById('ba-divider');
  const handle = document.getElementById('ba-handle');
  if (!range || !after) return;
  function update() {
    const val = range.value;
    after.style.clipPath = `inset(0 0 0 ${val}%)`;
    divider.style.left = val + '%';
    handle.style.left = val + '%';
  }
  range.addEventListener('input', update);
  update();
}

// --- Virtual Shade Try-On Canvas Engine ---
function openVtoModal(opts) {
  Aurelia.vtoState.hex = opts.hex || '#9E1B32';
  Aurelia.vtoState.shade = opts.shade || 'Crimson Rani';
  Aurelia.vtoState.finish = opts.finish || 'Velvet Matte';
  Aurelia.vtoState.productName = opts.productName || 'Velvet Matte Cloud Lipstick';
  Aurelia.vtoState.variantId = opts.variantId || 0;
  Aurelia.vtoState.mode = (opts.productName || '').toLowerCase().includes('tint') || (opts.productName || '').toLowerCase().includes('cheek') ? 'cheek' : 'lip';

  const modal = document.getElementById('vto-modal');
  if (!modal) return;
  modal.classList.add('open');

  document.getElementById('vto-product-name').textContent = Aurelia.vtoState.productName;
  document.getElementById('vto-shade-name').textContent = Aurelia.vtoState.shade + ' • ' + Aurelia.vtoState.finish;
  document.getElementById('vto-swatch-dot').style.background = Aurelia.vtoState.hex;
  const addBtn = document.getElementById('vto-add-btn');
  if (addBtn) {
    addBtn.style.display = Aurelia.vtoState.variantId ? 'inline-flex' : 'none';
    addBtn.onclick = () => {
      closeVtoModal();
      addToCart(Aurelia.vtoState.variantId, 1);
    };
  }

  renderVtoCanvas();
}

function closeVtoModal() {
  document.getElementById('vto-modal')?.classList.remove('open');
}

function setVtoSwatch(hex, shade, finish, variantId) {
  Aurelia.vtoState.hex = hex;
  Aurelia.vtoState.shade = shade;
  Aurelia.vtoState.finish = finish || 'Velvet Matte';
  if (variantId) Aurelia.vtoState.variantId = variantId;
  document.getElementById('vto-shade-name').textContent = shade + ' • ' + Aurelia.vtoState.finish;
  document.getElementById('vto-swatch-dot').style.background = hex;
  renderVtoCanvas();
}

function setVtoTone(filterStr, btn) {
  Aurelia.vtoState.toneFilter = filterStr;
  document.querySelectorAll('.vto-tone-btn').forEach(b => b.classList.remove('btn-primary'));
  if (btn) btn.classList.add('btn-primary');
  renderVtoCanvas();
}

function handleVtoUpload(input) {
  const file = input.files?.[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (e) => {
    const img = new Image();
    img.onload = () => {
      Aurelia.vtoState.customImage = img;
      renderVtoCanvas();
    };
    img.src = e.target.result;
  };
  reader.readAsDataURL(file);
}

function resetVtoModel() {
  Aurelia.vtoState.customImage = null;
  renderVtoCanvas();
}

function renderVtoCanvas() {
  const canvas = document.getElementById('vto-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const w = canvas.width;
  const h = canvas.height;

  const drawFrame = (img) => {
    ctx.clearRect(0, 0, w, h);
    ctx.save();
    ctx.filter = Aurelia.vtoState.toneFilter || 'none';
    // Cover fit (exact 3:4 match for studio model)
    const scale = Math.max(w / img.width, h / img.height);
    const dw = img.width * scale;
    const dh = img.height * scale;
    const dx = (w - dw) / 2;
    const dy = Aurelia.vtoState.customImage ? (h - dh) / 2 * 0.25 : (h - dh) / 2;
    ctx.drawImage(img, dx, dy, dw, dh);
    ctx.restore();

    if (Aurelia.vtoState.customImage) {
      // For uploaded selfies, render soft tint sample preview
      ctx.save();
      ctx.fillStyle = Aurelia.vtoState.hex;
      ctx.globalAlpha = 0.22 * Aurelia.vtoState.intensity;
      ctx.globalCompositeOperation = 'multiply';
      ctx.beginPath();
      ctx.ellipse(w * 0.5, h * 0.62, w * 0.085, h * 0.032, 0, 0, Math.PI * 2);
      ctx.fill();
      ctx.restore();
      return;
    }

    // Calibrated anatomical coordinates for vto-model.jpg (896x1200, creaseY=0.5433, corners=0.413..0.598)
    ctx.save();
    if (Aurelia.vtoState.splitMode) {
      ctx.beginPath();
      ctx.rect(w * 0.505, 0, w * 0.495, h);
      ctx.clip();
    }

    const alpha = Aurelia.vtoState.intensity;
    ctx.filter = 'blur(1.8px)';
    ctx.globalCompositeOperation = 'multiply';
    ctx.fillStyle = Aurelia.vtoState.hex;
    ctx.globalAlpha = Math.min(0.92, alpha);

    // Upper & Lower Lip Anatomical Mask
    ctx.beginPath();
    ctx.moveTo(w * 0.413, h * 0.543);
    ctx.quadraticCurveTo(w * 0.460, h * 0.520, w * 0.488, h * 0.527);
    ctx.quadraticCurveTo(w * 0.504, h * 0.532, w * 0.520, h * 0.527);
    ctx.quadraticCurveTo(w * 0.550, h * 0.520, w * 0.598, h * 0.543);
    ctx.quadraticCurveTo(w * 0.560, h * 0.583, w * 0.505, h * 0.584);
    ctx.quadraticCurveTo(w * 0.450, h * 0.583, w * 0.413, h * 0.543);
    ctx.closePath();
    ctx.fill();

    // Rich pigment core
    ctx.globalCompositeOperation = 'source-atop';
    ctx.globalAlpha = alpha * 0.34;
    ctx.fill();

    // Subtle specular satin highlight if Satin / Dewy finish
    if (Aurelia.vtoState.finish.toLowerCase().includes('satin') || Aurelia.vtoState.finish.toLowerCase().includes('dewy')) {
      ctx.globalCompositeOperation = 'screen';
      ctx.fillStyle = '#FFF5F2';
      ctx.globalAlpha = 0.28;
      ctx.beginPath();
      ctx.ellipse(w * 0.505, h * 0.565, w * 0.04, h * 0.008, 0, 0, Math.PI * 2);
      ctx.fill();
    }

    // Cheek tint glow if Cheek Tint mode
    if (Aurelia.vtoState.mode === 'cheek') {
      ctx.globalCompositeOperation = 'multiply';
      ctx.filter = 'blur(14px)';
      ctx.fillStyle = Aurelia.vtoState.hex;
      ctx.globalAlpha = alpha * 0.36;
      ctx.beginPath();
      ctx.ellipse(w * 0.34, h * 0.455, w * 0.065, h * 0.042, -0.25, 0, Math.PI * 2);
      ctx.fill();
      ctx.beginPath();
      ctx.ellipse(w * 0.67, h * 0.455, w * 0.065, h * 0.042, 0.25, 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.restore();

    if (Aurelia.vtoState.splitMode) {
      ctx.save();
      ctx.strokeStyle = '#FFFFFF';
      ctx.lineWidth = 2;
      ctx.beginPath();
      ctx.moveTo(w * 0.505, 0);
      ctx.lineTo(w * 0.505, h);
      ctx.stroke();
      ctx.restore();
    }
  };

  if (Aurelia.vtoState.customImage) {
    drawFrame(Aurelia.vtoState.customImage);
    return;
  }
  if (!Aurelia._baseModelImg) {
    const img = new Image();
    img.onload = () => {
      Aurelia._baseModelImg = img;
      drawFrame(img);
    };
    img.src = '/assets/images/vto-model.jpg';
  } else {
    drawFrame(Aurelia._baseModelImg);
  }
}

// --- Shoppable Reel Modal ---
function openReelModal(el) {
  const modal = document.getElementById('reel-modal');
  if (!modal) return;
  document.getElementById('reel-m-img').src = '/' + el.dataset.poster;
  document.getElementById('reel-m-creator').textContent = el.dataset.creator;
  document.getElementById('reel-m-title').textContent = el.dataset.title;
  document.getElementById('reel-m-prod').textContent = el.dataset.product;
  document.getElementById('reel-m-shade').textContent = el.dataset.shade;
  document.getElementById('reel-m-price').textContent = formatInr(el.dataset.price);
  document.getElementById('reel-m-link').href = '/product/' + el.dataset.slug;
  document.getElementById('reel-m-add').onclick = () => {
    closeReelModal();
    addToCart(el.dataset.variantId, 1);
  };
  modal.classList.add('open');
}
function closeReelModal() {
  document.getElementById('reel-modal')?.classList.remove('open');
}

// --- Batch Authenticity Verifier ---
async function verifyBatchCode() {
  const code = document.getElementById('batch-code-input')?.value || '';
  const box = document.getElementById('batch-verify-result');
  if (!box) return;
  const res = await fetch('/api/verify-batch?code=' + encodeURIComponent(code));
  const d = await res.json();
  if (!d.ok) {
    box.innerHTML = `<div class="alert alert-error" style="margin:10px 0 0;">${d.error}</div>`;
    return;
  }
  box.innerHTML = `
    <div class="alert alert-success" style="margin:10px 0 0;">
      <strong>${d.status}</strong><br>
      Product: ${d.product_name} (${d.shade})<br>
      Batch: <strong>${d.batch_no}</strong> • Mfg: ${d.mfg_date} • Best Before: ${d.expiry_date}
    </div>`;
}

// --- Pincode ETA Check ---
async function checkPincodeEta() {
  const pin = document.getElementById('pincode-input')?.value || '';
  const out = document.getElementById('pincode-result');
  if (!out) return;
  const res = await fetch('/api/pincode?code=' + encodeURIComponent(pin));
  const d = await res.json();
  if (!d.ok) {
    out.innerHTML = `<span style="color:#9F2222;font-size:12.5px;">${d.error}</span>`;
    return;
  }
  out.innerHTML = `
    <div style="background:#E5F1EC;border:1px solid #C4E0D4;border-radius:10px;padding:10px 12px;font-size:12.5px;margin-top:8px;">
      <strong style="color:#2E6F5E;">${d.eta}</strong> — ${d.zone}<br>
      <span>✓ ${d.cod} • ✓ ${d.prepaid}</span>
    </div>`;
}

document.addEventListener('DOMContentLoaded', () => {
  initCountdown();
  initHeroCarousel();
  initSmartSearch();
  initBeforeAfter();
});
