<div class="card" style="margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
  <div>
    <strong style="font-size:15px;">Order Dispatch & AWB Pipeline</strong>
    <div style="font-size:12.5px;color:#6E655E;">Update courier tracking & generate compliant CGST/SGST or IGST Tax Invoices in 1 click.</div>
  </div>
  <div style="display:flex;gap:6px;flex-wrap:wrap;">
    <?php foreach (['' => 'All', 'Pending' => 'Pending', 'Confirmed' => 'Confirmed', 'Packed' => 'Packed', 'Shipped' => 'Shipped', 'Delivered' => 'Delivered'] as $val => $lbl): ?>
      <a href="/admin/orders<?= $val ? '?status=' . urlencode($val) : '' ?>" class="btn btn-sm <?= ($statusFilter ?? '') === $val ? 'btn-primary' : 'btn-soft' ?>"><?= $lbl ?></a>
    <?php endforeach; ?>
  </div>
</div>

<div style="display:grid;gap:14px;">
  <?php foreach ($orders as $o): ?>
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid #E7DFD5;">
        <div>
          <strong class="serif" style="font-size:20px;">#<?= e($o['order_number']) ?></strong>
          <span class="badge badge-berry" style="margin-left:8px;"><?= e($o['order_status']) ?></span>
          <div style="font-size:12.5px;color:#6E655E;margin-top:4px;">
            <?= e($o['customer_name']) ?> • <?= e($o['customer_phone']) ?> • <?= e($o['shipping_address']) ?>, <?= e($o['city']) ?>, <?= e($o['state']) ?> - <?= e($o['pincode']) ?>
          </div>
        </div>
        <div style="text-align:right;">
          <strong style="font-size:18px;color:#6D2E46;"><?= inr($o['grand_total']) ?></strong>
          <div style="font-size:12px;color:#6E655E;"><?= e($o['payment_method']) ?> • <?= e($o['payment_status']) ?></div>
        </div>
      </div>

      <div style="margin-bottom:14px;display:grid;gap:6px;">
        <?php foreach ($o['items'] as $it): ?>
          <div style="font-size:13px;display:flex;justify-content:space-between;">
            <span>• <?= e($it['product_name']) ?> (<?= e($it['variant_label']) ?>) × <strong><?= (int)$it['quantity'] ?></strong></span>
            <span><?= inr($it['line_total']) ?></span>
          </div>
        <?php endforeach; ?>
        <?php if (!empty($o['free_gift_name'])): ?>
          <div style="font-size:12.5px;color:#2E6F5E;font-weight:600;">🎁 Free Gift Packed: <?= e($o['free_gift_name']) ?></div>
        <?php endif; ?>
      </div>

      <?php if (has_permission('orders', $adminUser)): ?>
        <form method="post" action="/admin/orders" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:space-between;background:#FAF7F2;padding:10px 14px;border-radius:10px;">
          <?= csrf_field() ?>
          <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
          <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <select name="order_status" class="input" style="width:155px;padding:7px 10px;">
              <?php foreach (['Pending', 'Confirmed', 'Packed', 'Shipped', 'Delivered', 'Cancelled'] as $st): ?>
                <option value="<?= $st ?>" <?= $o['order_status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
            <input name="awb_number" class="input" style="width:190px;padding:7px 10px;" placeholder="Courier AWB Tracking #" value="<?= e($o['awb_number']) ?>">
            <button type="submit" class="btn btn-primary btn-sm">Save Status</button>
          </div>
          <a href="/admin/invoice?id=<?= (int)$o['id'] ?>" target="_blank" class="btn btn-sage btn-sm">🖨️ Print GST Tax Invoice</a>
        </form>
      <?php else: ?>
        <div style="display:flex;justify-content:space-between;align-items:center;background:#FAF7F2;padding:10px 14px;border-radius:10px;font-size:12.5px;color:#6E655E;">
          <span>AWB Tracking: <strong><?= e($o['awb_number'] ?: 'Pending Dispatch') ?></strong></span>
          <span class="badge badge-berry">Support View Only (Dispatch Locked 🔒)</span>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
