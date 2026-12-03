<!-- Add New Cosmetic Product Card -->
<div class="card" style="margin-bottom:22px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;cursor:pointer;" onclick="const f=document.getElementById('new-prod-form');f.style.display=f.style.display==='none'?'grid':'none'">
    <div>
      <h3 class="serif" style="margin:0;font-size:21px;">+ Launch New Product & Initial Shade</h3>
      <span style="font-size:12.5px;color:#6E655E;">Discount % auto-calculates from MRP & Selling Price. Goes live immediately on storefront!</span>
    </div>
    <span class="btn btn-primary btn-sm">Toggle Form</span>
  </div>

  <form id="new-prod-form" method="post" action="/admin/products" enctype="multipart/form-data" style="display:grid;gap:14px;">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="create_product">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">
      <div>
        <label style="font-size:11.5px;font-weight:700;">Product Name *</label>
        <input name="name" class="input" required placeholder="e.g. Royal Kajal Gel Liner">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Category</label>
        <select name="category_id" class="input">
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Product Type</label>
        <select name="product_type" class="input">
          <option value="makeup">Makeup (Enables Try-On Button)</option>
          <option value="skincare">Skincare / Serum</option>
        </select>
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Subtitle / Claim</label>
        <input name="subtitle" class="input" placeholder="e.g. 24-Hr Smudge-Proof Waterproof">
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;">
      <div>
        <label style="font-size:11.5px;font-weight:700;">Initial Shade / Size *</label>
        <input name="shade_name" class="input" required placeholder="e.g. Jet Noir / 30ml">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Swatch Hex Color</label>
        <input name="hex_color" type="color" class="input" style="height:40px;padding:4px;" value="#9E1B32">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">MRP (₹)</label>
        <input id="np-mrp" name="mrp" type="number" class="input" value="799" oninput="calcNpDisc()">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Selling Price (₹) <span id="np-disc-badge" class="badge badge-sage" style="font-size:10px;">25% OFF</span></label>
        <input id="np-sp" name="selling_price" type="number" class="input" value="599" oninput="calcNpDisc()">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Opening Stock Qty</label>
        <input name="stock_qty" type="number" class="input" value="30">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Batch No. & Expiry</label>
        <input name="expiry_date" type="date" class="input" value="<?= date('Y-m-d', strtotime('+24 months')) ?>">
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">
      <div>
        <label style="font-size:11.5px;font-weight:700;">Hero Ingredient & %</label>
        <input name="ingredient_name" class="input" value="Vitamin E & Jojoba (3%)">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Target Skin / Concerns</label>
        <input name="concerns" class="input" value="Bridal Glow,Long-Wear">
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Studio Image Preset (or Upload)</label>
        <select name="preset_image" class="input">
          <option value="assets/images/prod-lipstick.jpg">Lipstick Studio Shot</option>
          <option value="assets/images/prod-serum.jpg">Serum Dropper Shot</option>
          <option value="assets/images/prod-skincare.jpg">Cream / SPF Jar Shot</option>
          <option value="assets/images/prod-foundation.jpg">Foundation / Tint Shot</option>
        </select>
      </div>
      <div>
        <label style="font-size:11.5px;font-weight:700;">Or Upload Custom Photo</label>
        <input name="product_image" type="file" accept="image/*" class="input" style="padding:7px;">
      </div>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Publish Product Live on Storefront →</button>
    </div>
  </form>
</div>

<!-- Product & Shade Variants Inventory Table -->
<div style="display:grid;gap:18px;">
  <?php foreach ($products as $p): ?>
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid #E7DFD5;">
        <div>
          <span class="badge badge-berry"><?= e($p['category_name']) ?></span>
          <strong class="serif" style="font-size:20px;margin-left:8px;"><?= e($p['name']) ?></strong>
          <span style="font-size:12px;color:#6E655E;margin-left:6px;">HSN: <?= e($p['hsn_code']) ?> • GST: <?= (float)$p['gst_percent'] ?>%</span>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
          <a href="/product/<?= e($p['slug']) ?>" target="_blank" class="btn btn-soft btn-sm">View PDP ↗</a>
          <form method="post" action="/admin/products">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="toggle_product">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
            <button type="submit" class="btn btn-sm <?= (int)$p['is_active'] === 1 ? 'btn-sage' : 'btn-danger' ?>">
              <?= (int)$p['is_active'] === 1 ? '● LIVE' : '○ HIDDEN' ?>
            </button>
          </form>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Shade / Size</th>
              <th>SKU & Batch</th>
              <th>MRP (₹)</th>
              <th>Selling Price (₹)</th>
              <th>Stock</th>
              <th>Expiry Date</th>
              <th>Save</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($p['variants'] as $v): $disc = calc_discount_pct((float)$v['mrp'], (float)$v['selling_price']); ?>
              <tr>
                <form method="post" action="/admin/products">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update_variant">
                  <input type="hidden" name="variant_id" value="<?= (int)$v['id'] ?>">
                  <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                      <span style="width:18px;height:18px;border-radius:50%;background:<?= e($v['hex_color']) ?>;border:1px solid rgba(0,0,0,0.2);"></span>
                      <div>
                        <strong><?= e($v['shade_name']) ?></strong>
                        <div style="font-size:11px;color:#6E655E;"><?= e($v['size_label']) ?> • <?= e($v['undertone']) ?></div>
                      </div>
                    </div>
                  </td>
                  <td style="font-size:12px;"><?= e($v['sku']) ?><br><span style="color:#6E655E;">Batch: <?= e($v['batch_no']) ?></span></td>
                  <td><input name="mrp" type="number" class="input" style="width:86px;padding:6px 8px;" value="<?= (int)$v['mrp'] ?>"></td>
                  <td>
                    <input name="selling_price" type="number" class="input" style="width:86px;padding:6px 8px;" value="<?= (int)$v['selling_price'] ?>">
                    <span style="font-size:11px;color:#2E6F5E;font-weight:600;"><?= $disc ?>% off</span>
                  </td>
                  <td>
                    <input name="stock_qty" type="number" class="input" style="width:72px;padding:6px 8px;<?= (int)$v['stock_qty'] <= 5 ? 'border-color:#B96B18;background:#FEF3E2;' : '' ?>" value="<?= (int)$v['stock_qty'] ?>">
                  </td>
                  <td><input name="expiry_date" type="date" class="input" style="width:140px;padding:6px 8px;" value="<?= e($v['expiry_date']) ?>"></td>
                  <td><button type="submit" class="btn btn-soft btn-sm">Update</button></td>
                </form>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Quick Add Another Shade to This Product -->
      <details style="margin-top:12px;">
        <summary style="cursor:pointer;font-size:12.5px;font-weight:700;color:#6D2E46;">+ Add Another Shade / Size to <?= e($p['name']) ?></summary>
        <form method="post" action="/admin/products" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:8px;margin-top:10px;padding:12px;background:#FAF7F2;border-radius:10px;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_variant">
          <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
          <input type="hidden" name="preset_image" value="<?= e($p['variants'][0]['image_path'] ?? 'assets/images/prod-lipstick.jpg') ?>">
          <input name="shade_name" class="input" placeholder="Shade Name *" required>
          <input name="hex_color" type="color" class="input" style="height:38px;padding:3px;" value="#8E3B46">
          <input name="size_label" class="input" placeholder="Size (4.2g)" value="4.2g">
          <input name="mrp" type="number" class="input" placeholder="MRP" value="699">
          <input name="selling_price" type="number" class="input" placeholder="Price" value="549">
          <input name="stock_qty" type="number" class="input" placeholder="Stock" value="25">
          <button type="submit" class="btn btn-primary btn-sm">+ Add Shade</button>
        </form>
      </details>
    </div>
  <?php endforeach; ?>
</div>

<script>
function calcNpDisc() {
  const mrp = Number(document.getElementById('np-mrp').value || 0);
  const sp = Number(document.getElementById('np-sp').value || 0);
  const pct = mrp > 0 && sp < mrp ? Math.round(((mrp - sp) / mrp) * 100) : 0;
  document.getElementById('np-disc-badge').textContent = pct + '% OFF';
}
</script>
