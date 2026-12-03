<section class="section">
  <div class="container" style="max-width:820px;">
    <?php if ($placed && $order): ?>
      <div class="alert alert-success" style="padding:18px 20px;font-size:15px;">
        <strong>Order Placed Successfully! (#<?= e($order['order_number']) ?>)</strong><br>
        <span>Thank you, <?= e($order['customer_name']) ?>! Your fresh batch items are queued for dispatch. You can also view this live order inside the <a href="/admin/orders" style="text-decoration:underline;font-weight:700;">Admin Orders & GST Invoice Panel</a>!</span>
      </div>
    <?php endif; ?>

    <div class="card" style="margin-bottom:20px;">
      <h1 class="serif" style="margin:0 0 8px;font-size:28px;">Track Your Aurelia Order</h1>
      <p style="font-size:13.5px;color:#6E655E;margin:0 0 14px;">Enter your Order ID (sample IDs: <strong>AB-2026-1041</strong>, <strong>AB-2026-1042</strong>, <strong>AB-2026-1043</strong>).</p>
      <form method="get" action="/track" style="display:flex;gap:10px;">
        <input name="order" class="input" value="<?= e($orderNum) ?>" placeholder="AB-2026-1041">
        <button type="submit" class="btn btn-primary">Track Status</button>
      </form>
    </div>

    <?php if (!$order): ?>
      <div class="card"><p style="margin:0;color:#6E655E;">No order found matching <strong><?= e($orderNum) ?></strong>.</p></div>
    <?php else: ?>
      <?php
      $steps = ['Pending', 'Confirmed', 'Packed', 'Shipped', 'Delivered'];
      $curIdx = array_search($order['order_status'], $steps, true);
      if ($curIdx === false) $curIdx = 0;
      ?>
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
          <div>
            <strong class="serif" style="font-size:22px;">Order #<?= e($order['order_number']) ?></strong>
            <div style="font-size:12.5px;color:#6E655E;">Placed <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?> • Payment: <?= e($order['payment_method']) ?> (<?= e($order['payment_status']) ?>)</div>
          </div>
          <span class="pill pill-berry"><?= e($order['order_status']) ?></span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-bottom:22px;">
          <?php foreach ($steps as $i => $st): ?>
            <div style="text-align:center;padding:10px 6px;border-radius:10px;font-size:12px;font-weight:600;background:<?= $i <= $curIdx ? '#E5F1EC' : '#FAF7F2' ?>;color:<?= $i <= $curIdx ? '#2E6F5E' : '#9A8F88' ?>;border:1px solid <?= $i <= $curIdx ? '#C4E0D4' : '#EAE0D5' ?>;">
              <?= $i <= $curIdx ? '✓ ' : '' ?><?= $st ?>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($order['awb_number'])): ?>
          <div style="background:#FAF7F2;padding:10px 14px;border-radius:10px;font-size:13px;margin-bottom:16px;">
            Courier Tracking AWB: <strong><?= e($order['awb_number']) ?></strong>
          </div>
        <?php endif; ?>

        <h4 style="margin:0 0 10px;">Items in Package</h4>
        <div style="display:grid;gap:8px;margin-bottom:14px;">
          <?php foreach ($items as $it): ?>
            <div style="display:flex;justify-content:space-between;font-size:13.5px;padding-bottom:8px;border-bottom:1px solid #EAE0D5;">
              <span><?= e($it['product_name']) ?> <span style="color:#6E655E;">(<?= e($it['variant_label']) ?> × <?= (int)$it['quantity'] ?>)</span></span>
              <strong><?= inr($it['line_total']) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;font-weight:700;font-size:17px;">
          <span>Grand Total Paid (incl. GST <?= inr_exact($order['gst_total']) ?>)</span>
          <span style="color:#6D2E46;"><?= inr($order['grand_total']) ?></span>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
