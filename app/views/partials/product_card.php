<?php
/**
 * Reusable Luxury Product Card with Interactive Shade Swatches
 * Expects $p (product with variants array & default_variant)
 */
$v = $p['default_variant'] ?? null;
if (!$v) {
    return;
}
$disc = calc_discount_pct((float)$v['mrp'], (float)$v['selling_price']);
$isMakeup = ($p['product_type'] ?? '') === 'makeup';
?>
<article class="product-card">
  <div class="product-thumb-wrap">
    <a href="/product/<?= e($p['slug']) ?>">
      <img class="card-main-img" src="/<?= e($v['image_path']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
    </a>
    <?php if ($disc > 0): ?>
      <span class="discount-badge"><?= $disc ?>% OFF</span>
    <?php endif; ?>
    <?php if ($isMakeup): ?>
      <button
        type="button"
        class="tryon-pill-btn"
        data-product-name="<?= e($p['name']) ?>"
        data-shade="<?= e($v['shade_name']) ?>"
        data-hex="<?= e($v['hex_color']) ?>"
        data-finish="<?= e($v['finish']) ?>"
        data-variant-id="<?= (int)$v['id'] ?>"
        onclick="openVtoModal(this.dataset)">
        ✨ Try On
      </button>
    <?php endif; ?>
    <div class="product-tint-badge">
      <?php if (!empty($v['hex_color'])): ?>
        <span class="card-shade-dot" style="width:11px;height:11px;border-radius:50%;background:<?= e($v['hex_color']) ?>;border:1px solid rgba(0,0,0,0.18);"></span>
      <?php endif; ?>
      <span class="card-shade-label"><?= e($v['shade_name']) ?></span>
    </div>
  </div>

  <div class="product-body">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <span class="product-cat"><?= e($p['category_name']) ?></span>
      <span class="rating-chip">★ <?= e((string)$p['avg_rating']) ?> (<?= (int)$p['review_count'] ?>)</span>
    </div>
    <a href="/product/<?= e($p['slug']) ?>" class="product-title"><?= e($p['name']) ?></a>
    <div class="product-sub"><?= e($p['subtitle']) ?></div>

    <?php if (count($p['variants']) > 1): ?>
      <div class="swatch-row">
        <?php foreach ($p['variants'] as $idx => $sv): ?>
          <button
            type="button"
            class="swatch-dot <?= $idx === 0 ? 'active' : '' ?>"
            style="background:<?= e($sv['hex_color'] ?: '#D4A17A') ?>;"
            title="<?= e($sv['shade_name']) ?>"
            data-variant-id="<?= (int)$sv['id'] ?>"
            data-shade="<?= e($sv['shade_name']) ?>"
            data-hex="<?= e($sv['hex_color']) ?>"
            data-finish="<?= e($sv['finish']) ?>"
            data-price="<?= e((string)$sv['selling_price']) ?>"
            data-mrp="<?= e((string)$sv['mrp']) ?>"
            data-image="<?= e($sv['image_path']) ?>"
            onclick="selectCardSwatch(this)">
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="price-row">
      <div>
        <span class="price-now"><?= inr($v['selling_price']) ?></span>
        <?php if ((float)$v['mrp'] > (float)$v['selling_price']): ?>
          <span class="price-mrp"><?= inr($v['mrp']) ?></span>
        <?php endif; ?>
      </div>
      <button
        type="button"
        class="btn btn-primary btn-sm card-add-btn"
        data-variant-id="<?= (int)$v['id'] ?>"
        onclick="addToCart(this.dataset.variantId, 1)">
        + Bag
      </button>
    </div>
  </div>
</article>
