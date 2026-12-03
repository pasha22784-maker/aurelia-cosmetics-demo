<?php
$canSeeFinance = has_permission('all', $adminUser) || has_permission('products', $adminUser) || has_permission('banners', $adminUser);
?>

<div class="kpi-grid">
  <?php if ($canSeeFinance): ?>
    <div class="card">
      <div style="font-size:12px;color:#6E655E;font-weight:600;">TOTAL GROSS REVENUE</div>
      <div class="kpi-val" style="color:#6D2E46;"><?= inr($stats['total_revenue']) ?></div>
      <div style="font-size:12px;color:#2E6F5E;margin-top:4px;">↑ Prepaid UPI Share: 68%</div>
    </div>
  <?php else: ?>
    <div class="card">
      <div style="font-size:12px;color:#6E655E;font-weight:600;">REVENUE ANALYTICS</div>
      <div class="kpi-val" style="font-size:18px;color:#6E655E;">🔒 Restricted</div>
      <div style="font-size:12px;color:#6E655E;margin-top:4px;">Visible to Owner only</div>
    </div>
  <?php endif; ?>

  <div class="card">
    <div style="font-size:12px;color:#6E655E;font-weight:600;">ORDERS TO PACK / TOTAL</div>
    <div class="kpi-val"><?= (int)$stats['pending_orders'] ?> / <?= (int)$stats['total_orders'] ?></div>
    <div style="font-size:12px;color:#6E655E;margin-top:4px;"><a href="/admin/orders" style="color:#6D2E46;font-weight:600;">Open Dispatch Queue →</a></div>
  </div>

  <div class="card">
    <div style="font-size:12px;color:#6E655E;font-weight:600;">LOW-STOCK SKUs (≤ 5)</div>
    <div class="kpi-val" style="color:<?= count($lowStock) > 0 ? '#B96B18' : '#2E6F5E' ?>;"><?= count($lowStock) ?></div>
    <div style="font-size:12px;color:#6E655E;margin-top:4px;">Shades needing restock</div>
  </div>

  <div class="card">
    <div style="font-size:12px;color:#6E655E;font-weight:600;">NEAR-EXPIRY BATCHES (≤ 60d)</div>
    <div class="kpi-val" style="color:<?= count($nearExpiry) > 0 ? '#9F2222' : '#2E6F5E' ?>;"><?= count($nearExpiry) ?></div>
    <div style="font-size:12px;color:#6E655E;margin-top:4px;">Cosmetic shelf-life guard</div>
  </div>
</div>

<!-- Cosmetic Inventory Alerts Row -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px;margin-bottom:22px;">
  <!-- Low Stock Alert -->
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h3 class="serif" style="margin:0;font-size:19px;">⚠️ Low-Stock Alerts (≤ 5 Units)</h3>
      <span class="badge badge-amber"><?= count($lowStock) ?> Items</span>
    </div>
    <?php if (empty($lowStock)): ?>
      <p style="font-size:13px;color:#2E6F5E;margin:0;">All shades are comfortably stocked!</p>
    <?php else: ?>
      <div style="display:grid;gap:9px;">
        <?php foreach ($lowStock as $ls): ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:10px;background:#FEF3E2;border-radius:10px;">
            <div>
              <strong style="font-size:13px;"><?= e($ls['product_name']) ?></strong>
              <div style="font-size:12px;color:#6E655E;"><?= e($ls['shade_name']) ?> • SKU: <?= e($ls['sku']) ?></div>
            </div>
            <span class="badge badge-danger"><?= (int)$ls['stock_qty'] ?> left</span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Near Expiry Cosmetic Alert -->
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h3 class="serif" style="margin:0;font-size:19px;">⏳ Near-Expiry Batch Alerts</h3>
      <span class="badge badge-danger"><?= count($nearExpiry) ?> Batches</span>
    </div>
    <?php if (empty($nearExpiry)): ?>
      <p style="font-size:13px;color:#2E6F5E;margin:0;">No cosmetic batches expiring within 60 days.</p>
    <?php else: ?>
      <div style="display:grid;gap:9px;">
        <?php foreach ($nearExpiry as $ne): $days = days_until_expiry($ne['expiry_date']); ?>
          <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px;background:#FDECEA;border-radius:10px;">
            <div>
              <strong style="font-size:13px;"><?= e($ne['product_name']) ?></strong>
              <div style="font-size:12px;color:#6E655E;">
                Batch <?= e($ne['batch_no']) ?> • Expires in <strong><?= $days ?> days</strong> • Now <?= inr($ne['selling_price']) ?>
              </div>
            </div>
            <?php if (has_permission('products', $adminUser)): ?>
              <form method="post" action="/admin/clearance">
                <?= csrf_field() ?>
                <input type="hidden" name="variant_id" value="<?= (int)$ne['id'] ?>">
                <button type="submit" class="btn btn-primary btn-sm">30% Clearance</button>
              </form>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Recent Orders Table -->
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h3 class="serif" style="margin:0;font-size:20px;">Recent Customer Orders</h3>
    <?php if (has_permission('orders', $adminUser)): ?>
      <a href="/admin/orders" class="btn btn-soft btn-sm">Manage All Orders →</a>
    <?php endif; ?>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Order #</th>
          <th>Customer</th>
          <th>Payment</th>
          <th>Status</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentOrders as $ro): ?>
          <tr>
            <td><strong><?= e($ro['order_number']) ?></strong></td>
            <td><?= e($ro['customer_name']) ?><br><span style="font-size:11.5px;color:#6E655E;"><?= e($ro['city']) ?>, <?= e($ro['state']) ?></span></td>
            <td><?= e($ro['payment_method']) ?> (<?= e($ro['payment_status']) ?>)</td>
            <td><span class="badge badge-berry"><?= e($ro['order_status']) ?></span></td>
            <td><strong><?= inr($ro['grand_total']) ?></strong></td>
            <td>
              <?php if (has_permission('invoice', $adminUser)): ?>
                <a href="/admin/invoice?id=<?= (int)$ro['id'] ?>" target="_blank" class="btn btn-soft btn-sm">GST Invoice</a>
              <?php else: ?>
                <span style="font-size:12px;color:#6E655E;">View Only</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
