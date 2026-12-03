<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Clean Formulations • Indian Undertones</span>
        <h1 class="section-title">Shop All Beauty & Skincare</h1>
      </div>
      <span style="font-size:13px;color:#6E655E;">Showing <strong><?= count($products) ?></strong> products</span>
    </div>

    <!-- Filter Bar -->
    <form method="get" action="/shop" class="card" style="margin-bottom:24px;display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;align-items:end;">
      <div>
        <label style="font-size:11.5px;font-weight:700;display:block;margin-bottom:5px;">CATEGORY</label>
        <select name="cat" class="input" style="padding:9px 12px;">
          <option value="">All Categories</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= e($c['slug']) ?>" <?= ($filters['cat'] ?? '') === $c['slug'] ? 'selected' : '' ?>><?= e($c['icon'] . ' ' . $c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;display:block;margin-bottom:5px;">SKIN TYPE</label>
        <select name="skin" class="input" style="padding:9px 12px;">
          <option value="">All Skin Types</option>
          <?php foreach (['Oily Skin', 'Dry Skin', 'Combination', 'Sensitive Skin'] as $sk): ?>
            <option value="<?= e($sk) ?>" <?= ($filters['skin'] ?? '') === $sk ? 'selected' : '' ?>><?= e($sk) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;display:block;margin-bottom:5px;">CONCERN</label>
        <select name="concern" class="input" style="padding:9px 12px;">
          <option value="">All Concerns</option>
          <?php foreach (['Acne', 'Pigmentation', 'Bridal Glow', 'Dullness', 'Anti-Aging', 'Barrier Repair'] as $cn): ?>
            <option value="<?= e($cn) ?>" <?= ($filters['concern'] ?? '') === $cn ? 'selected' : '' ?>><?= e($cn) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;display:block;margin-bottom:5px;">SORT BY</label>
        <select name="sort" class="input" style="padding:9px 12px;">
          <option value="">Bestsellers</option>
          <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="btn btn-primary btn-sm" style="flex:1;">Filter</button>
        <a href="/shop" class="btn btn-soft btn-sm">Reset</a>
      </div>
    </form>

    <?php if (empty($products)): ?>
      <div class="card" style="text-align:center;padding:48px 20px;">
        <h3 class="serif" style="margin:0 0 8px;">No products matched your filter</h3>
        <p style="color:#6E655E;font-size:14px;margin-bottom:18px;">Try clearing filters or take our 2-minute Skin Quiz.</p>
        <a href="/shop" class="btn btn-primary btn-sm">View Full Catalog</a>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $p): ?>
          <?php require __DIR__ . '/../partials/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
