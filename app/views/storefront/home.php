<!-- Hero Carousel -->
<section class="hero-section">
  <div class="container">
    <?php foreach ($banners as $idx => $b): ?>
      <div class="hero-card hero-slide" style="background:<?= e($b['bg_hex'] ?: '#F5EAE2') ?>;<?= $idx === 0 ? '' : 'display:none;' ?>">
        <div class="hero-content">
          <span class="hero-badge"><?= e($b['badge'] ?: 'AURELIA EDIT') ?></span>
          <h1 class="hero-title"><?= e($b['title']) ?></h1>
          <p class="hero-sub"><?= e($b['subtitle']) ?></p>
          <div class="hero-cta-row">
            <a href="<?= e($b['cta_link'] ?: '/shop') ?>" class="btn btn-primary"><?= e($b['cta_text'] ?: 'Shop Now') ?> →</a>
            <button type="button" class="btn btn-outline" onclick="openVtoModal({hex:'#9E1B32',shade:'Crimson Rani',finish:'Velvet Matte',productName:'Velvet Matte Cloud Lipstick',variantId:1})">
              ✨ Try Shade Live
            </button>
          </div>
        </div>
        <div class="hero-media">
          <img src="/<?= e($b['image_path'] ?: 'assets/images/hero-luxury.jpg') ?>" alt="<?= e($b['title']) ?>">
        </div>
      </div>
    <?php endforeach; ?>

    <?php if (count($banners) > 1): ?>
      <div class="hero-dots">
        <?php foreach ($banners as $idx => $b): ?>
          <button type="button" class="hero-dot <?= $idx === 0 ? 'active' : '' ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Clean Beauty Trust Strip -->
    <div class="trust-strip">
      <div class="trust-pill">
        <span class="trust-icon">🌿</span>
        <div><strong>100% Clean Actives</strong><br><span style="color:#6E655E;font-size:12px;">Paraben & Sulfate Free</span></div>
      </div>
      <div class="trust-pill">
        <span class="trust-icon">🐰</span>
        <div><strong>Cruelty-Free & Vegan</strong><br><span style="color:#6E655E;font-size:12px;">PETA-aligned standards</span></div>
      </div>
      <div class="trust-pill">
        <span class="trust-icon">🔬</span>
        <div><strong>Derm & Batch Tested</strong><br><span style="color:#6E655E;font-size:12px;"><a href="#verify" onclick="event.preventDefault();document.getElementById('batch-modal').classList.add('open')" style="text-decoration:underline;color:#2E6F5E;">Verify your batch code</a></span></div>
      </div>
      <div class="trust-pill">
        <span class="trust-icon">🇮🇳</span>
        <div><strong>Calibrated for India</strong><br><span style="color:#6E655E;font-size:12px;">Zero white-cast & true undertones</span></div>
      </div>
    </div>
  </div>
</section>

<!-- Shop by Skin Type & Concern -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Targeted Beauty</span>
        <h2 class="section-title">Shop by Skin Type & Concern</h2>
      </div>
      <a href="/quiz" class="btn btn-soft btn-sm">Unsure? Take 2-Min Quiz →</a>
    </div>
    <div class="concern-grid">
      <a href="/shop?concern=Acne" class="concern-card">
        <div class="concern-emoji">💧</div>
        <strong>Acne & Pores</strong>
        <span>Niacinamide • Salicylic</span>
      </a>
      <a href="/shop?concern=Pigmentation" class="concern-card">
        <div class="concern-emoji">🍊</div>
        <strong>Dark Spots</strong>
        <span>20% Vitamin C + Ferulic</span>
      </a>
      <a href="/shop?concern=Bridal" class="concern-card">
        <div class="concern-emoji">💄</div>
        <strong>Bridal Glow</strong>
        <span>Velvet Lipsticks & Oils</span>
      </a>
      <a href="/shop?skin=Dry" class="concern-card">
        <div class="concern-emoji">☁️</div>
        <strong>Dry & Barrier</strong>
        <span>5 Ceramides + HA</span>
      </a>
      <a href="/shop?skin=Oily" class="concern-card">
        <div class="concern-emoji">⚖️</div>
        <strong>Oily Skin</strong>
        <span>Matte & Oil-Control</span>
      </a>
      <a href="/shop?concern=Anti-Aging" class="concern-card">
        <div class="concern-emoji">✨</div>
        <strong>Anti-Aging</strong>
        <span>Peptides & Saffron</span>
      </a>
    </div>
  </div>
</section>

<!-- Bestsellers with Interactive Swatches -->
<section class="section" style="padding-top:10px;">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Click Any Swatch Dot To Preview Shade</span>
        <h2 class="section-title">Bestselling Shades & Clinical Serums</h2>
      </div>
      <a href="/shop" class="btn btn-outline btn-sm">View All <?= count($allProducts) ?> Products</a>
    </div>
    <div class="product-grid">
      <?php foreach (array_slice($bestsellers ?: $allProducts, 0, 8) as $p): ?>
        <?php require __DIR__ . '/../partials/product_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Before / After Clinical Results Slider -->
<section class="section">
  <div class="container">
    <div class="ba-grid">
      <div class="ba-wrap">
        <div class="ba-layer ba-before">
          <img src="/assets/images/vto-model.jpg" alt="Day 1 Skin Tone">
        </div>
        <div id="ba-after" class="ba-layer ba-after">
          <img src="/assets/images/vto-model.jpg" alt="Week 4 Radiance">
        </div>
        <div id="ba-divider" class="ba-divider"></div>
        <div id="ba-handle" class="ba-handle">⇆</div>
        <span class="ba-label left">Day 1 • Dullness</span>
        <span class="ba-label right">Day 28 • Glass Glow</span>
        <input id="ba-range" class="ba-range" type="range" min="10" max="90" value="50" aria-label="Before and after comparison">
      </div>
      <div>
        <span class="section-kicker">Clinical Trial Proof • N=120 Indian Women</span>
        <h2 class="section-title" style="margin-bottom:14px;">Drag to See 28-Day Vitamin C + Ceramide Transformation</h2>
        <p style="color:#6E655E;margin-bottom:18px;">
          Our stabilized 20% Ethyl Ascorbic Acid paired with 5 Essential Ceramides targets stubborn post-acne marks and uneven tanning without irritation.
        </p>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:22px;">
          <div class="card" style="padding:14px;text-align:center;">
            <strong class="serif" style="font-size:26px;color:#6D2E46;">94%</strong>
            <div style="font-size:11.5px;color:#6E655E;">Visible Brightness</div>
          </div>
          <div class="card" style="padding:14px;text-align:center;">
            <strong class="serif" style="font-size:26px;color:#6D2E46;">89%</strong>
            <div style="font-size:11.5px;color:#6E655E;">Faded Dark Spots</div>
          </div>
          <div class="card" style="padding:14px;text-align:center;">
            <strong class="serif" style="font-size:26px;color:#2E6F5E;">0%</strong>
            <div style="font-size:11.5px;color:#6E655E;">White Cast / Sting</div>
          </div>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <a href="/product/vitamin-c-ferulic-radiance-serum" class="btn btn-primary">Shop 20% Vitamin C Serum</a>
          <a href="/combo" class="btn btn-soft">Build 3-Step Routine @ ₹999</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Watch & Shop Vertical Reels -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Real Texture & Shade Tests</span>
        <h2 class="section-title">Watch & Shop Beauty Reels</h2>
      </div>
      <span class="pill pill-berry">Tap any reel to shop look</span>
    </div>
    <div class="reels-grid">
      <?php foreach ($reels as $rl): ?>
        <div
          class="reel-card"
          data-poster="<?= e($rl['poster_image']) ?>"
          data-creator="<?= e($rl['creator_handle']) ?>"
          data-title="<?= e($rl['title']) ?>"
          data-product="<?= e($rl['product_name']) ?>"
          data-shade="<?= e($rl['shade_name']) ?>"
          data-price="<?= e((string)$rl['selling_price']) ?>"
          data-slug="<?= e($rl['product_slug']) ?>"
          data-variant-id="<?= (int)$rl['variant_id'] ?>"
          onclick="openReelModal(this)">
          <img src="/<?= e($rl['poster_image']) ?>" alt="<?= e($rl['title']) ?>">
          <div class="reel-overlay">
            <div style="display:flex;justify-content:space-between;font-size:11px;">
              <span class="pill" style="background:rgba(255,255,255,0.22);color:#fff;border:0;padding:3px 9px;"><?= e($rl['badge_text']) ?></span>
              <span>👁 <?= e($rl['views_label']) ?></span>
            </div>
            <div class="reel-play">▶</div>
            <div>
              <div style="font-size:11.5px;opacity:0.85;"><?= e($rl['creator_handle']) ?> • <?= e($rl['duration_label']) ?></div>
              <strong class="serif" style="font-size:16px;display:block;margin:2px 0 6px;"><?= e($rl['title']) ?></strong>
              <span style="font-size:12px;background:rgba(255,255,255,0.18);padding:4px 10px;border-radius:999px;display:inline-block;">
                <?= e($rl['shade_name']) ?> • <?= inr($rl['selling_price']) ?>
              </span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Dual Callout: Quiz + Combo Builder -->
<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;">
      <div class="card" style="background:linear-gradient(135deg,#F6E9E4,#FFFFFF);padding:30px;">
        <span class="pill pill-berry" style="margin-bottom:10px;">🧬 AI-Guided Routine</span>
        <h3 class="serif" style="font-size:26px;margin:0 0 10px;">Confused About Actives or Undertone?</h3>
        <p style="color:#6E655E;font-size:14px;margin:0 0 18px;">
          Answer 4 quick questions about your skin type, Indian undertone & concern to get a dermatologist-curated 3-step routine with 15% bundle savings.
        </p>
        <a href="/quiz" class="btn btn-primary">Start 2-Minute Skin Quiz →</a>
      </div>
      <div class="card" style="background:linear-gradient(135deg,#E5F1EC,#FFFFFF);padding:30px;">
        <span class="pill pill-sage" style="margin-bottom:10px;">🎁 Best Value Bundle</span>
        <h3 class="serif" style="font-size:26px;margin:0 0 10px;">Build Your Own 3-Step Kit @ ₹999</h3>
        <p style="color:#6E655E;font-size:14px;margin:0 0 18px;">
          Choose any Cleanser + Active Serum + Sunscreen or Velvet Lipstick for flat ₹999 — plus unlock Free Shipping and a Free Travel Mini!
        </p>
        <a href="/combo" class="btn btn-primary" style="background:#2E6F5E;">Build Your ₹999 Kit →</a>
      </div>
    </div>
  </div>
</section>

<!-- Verified Customer Reviews -->
<section class="section" style="padding-top:10px;">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Moderated • Authentic Orders Only</span>
        <h2 class="section-title">Loved by Verified Indian Buyers</h2>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:16px;">
      <?php foreach ($reviews as $rv): ?>
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="color:#B68A4A;font-weight:700;"><?= str_repeat('★', (int)$rv['rating']) ?></span>
            <?php if ((int)$rv['is_verified_buyer'] === 1): ?>
              <span class="pill pill-sage" style="font-size:11px;padding:3px 9px;">✓ Verified Buyer</span>
            <?php endif; ?>
          </div>
          <strong style="display:block;font-size:14.5px;margin-bottom:4px;"><?= e($rv['title']) ?></strong>
          <p style="font-size:13px;color:#6E655E;margin:0 0 12px;">"<?= e($rv['comment']) ?>"</p>
          <div style="font-size:12px;border-top:1px solid #EAE0D5;padding-top:8px;display:flex;justify-content:space-between;">
            <strong><?= e($rv['reviewer_name']) ?></strong>
            <span style="color:#6D2E46;"><?= e($rv['skin_type']) ?> • <?= e($rv['shade_purchased']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
