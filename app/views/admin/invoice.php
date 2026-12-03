<?php
$isIntraState = strtolower(trim($order['state'])) === strtolower(trim($cfg['seller_state']));
$taxableTotal = round((float)$order['grand_total'] / 1.18, 2);
$gstTotal = round((float)$order['grand_total'] - $taxableTotal, 2);
$halfGst = round($gstTotal / 2, 2);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tax Invoice <?= e($order['order_number']) ?></title>
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #F4F1EC; margin: 0; padding: 24px; color: #1E1B18; }
    .sheet { max-width: 820px; margin: 0 auto; background: #fff; padding: 36px; border: 1px solid #DDD3C7; border-radius: 10px; }
    .head { display: flex; justify-content: space-between; border-bottom: 2px solid #6D2E46; padding-bottom: 16px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 13px; }
    th, td { border: 1px solid #E5DDD2; padding: 9px 10px; text-align: left; }
    th { background: #FAF7F2; font-size: 11.5px; text-transform: uppercase; }
    .print-bar { max-width: 820px; margin: 0 auto 14px; display: flex; justify-content: space-between; }
    .btn { padding: 9px 18px; border-radius: 999px; border: 0; background: #6D2E46; color: #fff; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
    @media print {
      body { background: #fff; padding: 0; }
      .print-bar { display: none; }
      .sheet { border: 0; padding: 12px; }
    }
  </style>
</head>
<body>
  <div class="print-bar">
    <a href="/admin/orders" class="btn" style="background:#555;">← Back to Orders</a>
    <button class="btn" onclick="window.print()">🖨️ Print / Save PDF Invoice</button>
  </div>

  <div class="sheet">
    <div class="head">
      <div>
        <h1 style="margin:0;color:#6D2E46;font-size:24px;"><?= e($cfg['seller_legal']) ?></h1>
        <div style="font-size:12.5px;color:#555;margin-top:4px;">
          <?= e($cfg['seller_address']) ?><br>
          <strong>GSTIN:</strong> <?= e($cfg['seller_gstin']) ?> • <strong>State:</strong> <?= e($cfg['seller_state']) ?> (Code: 27)
        </div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:18px;font-weight:700;">TAX INVOICE</div>
        <div style="font-size:12.5px;margin-top:4px;">
          Invoice No: <strong>INV-<?= e($order['order_number']) ?></strong><br>
          Order No: <strong><?= e($order['order_number']) ?></strong><br>
          Date: <?= date('d M Y', strtotime($order['created_at'])) ?>
        </div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;font-size:13px;margin-bottom:14px;">
      <div>
        <strong>Billed & Shipped To:</strong><br>
        <?= e($order['customer_name']) ?><br>
        <?= e($order['shipping_address']) ?><br>
        <?= e($order['city']) ?>, <?= e($order['state']) ?> - <?= e($order['pincode']) ?><br>
        Phone: <?= e($order['customer_phone']) ?>
      </div>
      <div style="text-align:right;">
        <strong>Dispatch Details:</strong><br>
        Payment Mode: <?= e($order['payment_method']) ?> (<?= e($order['payment_status']) ?>)<br>
        Order Status: <?= e($order['order_status']) ?><br>
        AWB Tracking: <?= e($order['awb_number'] ?: 'Pending Pickup') ?><br>
        Tax Supply Type: <strong><?= $isIntraState ? 'Intra-State (CGST + SGST)' : 'Inter-State (IGST)' ?></strong>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Product & Shade Description</th>
          <th>HSN</th>
          <th>Qty</th>
          <th>Rate (Incl. GST)</th>
          <th>GST %</th>
          <th>Line Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $idx => $it): ?>
          <tr>
            <td><?= $idx + 1 ?></td>
            <td><strong><?= e($it['product_name']) ?></strong><br><span style="color:#666;font-size:12px;"><?= e($it['variant_label']) ?> • SKU: <?= e($it['sku']) ?></span></td>
            <td><?= e($it['hsn_code']) ?></td>
            <td><?= (int)$it['quantity'] ?></td>
            <td><?= inr_exact($it['unit_price']) ?></td>
            <td><?= (float)$it['gst_percent'] ?>%</td>
            <td><strong><?= inr_exact($it['line_total']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!empty($order['free_gift_name'])): ?>
          <tr>
            <td>🎁</td>
            <td>Complimentary Gift: <?= e($order['free_gift_name']) ?></td>
            <td>330499</td>
            <td>1</td>
            <td>₹0.00</td>
            <td>0%</td>
            <td>₹0.00</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div style="display:flex;justify-content:flex-end;">
      <table style="width:340px;margin:0;">
        <tr><td>Item Subtotal</td><td style="text-align:right;"><?= inr_exact($order['subtotal']) ?></td></tr>
        <?php if ((float)$order['coupon_discount'] > 0): ?>
          <tr><td>Coupon / Bundle Discount (<?= e($order['coupon_code']) ?>)</td><td style="text-align:right;color:#2E6F5E;">-<?= inr_exact($order['coupon_discount']) ?></td></tr>
        <?php endif; ?>
        <?php if ((float)$order['prepaid_discount'] > 0): ?>
          <tr><td>Prepaid UPI 5% Discount</td><td style="text-align:right;color:#2E6F5E;">-<?= inr_exact($order['prepaid_discount']) ?></td></tr>
        <?php endif; ?>
        <tr><td>Taxable Value</td><td style="text-align:right;"><?= inr_exact($taxableTotal) ?></td></tr>
        <?php if ($isIntraState): ?>
          <tr><td>CGST (9%)</td><td style="text-align:right;"><?= inr_exact($halfGst) ?></td></tr>
          <tr><td>SGST (9%)</td><td style="text-align:right;"><?= inr_exact($halfGst) ?></td></tr>
        <?php else: ?>
          <tr><td>IGST (18%)</td><td style="text-align:right;"><?= inr_exact($gstTotal) ?></td></tr>
        <?php endif; ?>
        <tr style="background:#FAF7F2;font-size:15px;"><td><strong>Grand Total (Rounded)</strong></td><td style="text-align:right;"><strong><?= inr($order['grand_total']) ?></strong></td></tr>
      </table>
    </div>

    <div style="margin-top:28px;border-top:1px solid #E5DDD2;padding-top:12px;font-size:11.5px;color:#666;display:flex;justify-content:space-between;">
      <span>Certified that particulars are true and correct. Cosmetic goods packed with authentic batch QC.</span>
      <strong>Authorized Signatory — <?= e($cfg['seller_legal']) ?></strong>
    </div>
  </div>
</body>
</html>
