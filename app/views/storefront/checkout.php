<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Secure D2C Checkout</span>
        <h1 class="section-title">Complete Your Beauty Order</h1>
      </div>
      <a href="/shop" class="btn btn-soft btn-sm">← Continue Shopping</a>
    </div>

    <?php if (empty($cartSummary['items'])): ?>
      <div class="card" style="text-align:center;padding:48px 20px;">
        <h3 class="serif" style="margin:0 0 8px;">Your Beauty Bag is Empty</h3>
        <p style="color:#6E655E;margin-bottom:18px;">Add lipsticks, serums, or build your ₹999 routine kit first.</p>
        <a href="/shop" class="btn btn-primary">Shop Bestsellers</a>
      </div>
    <?php else: ?>
      <form method="post" action="/checkout" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(310px,1fr));gap:24px;align-items:start;">
        <?= csrf_field() ?>

        <!-- Left Delivery & Payment -->
        <div class="card" style="display:grid;gap:14px;">
          <h3 class="serif" style="margin:0;font-size:22px;">1. Delivery Address</h3>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Full Name *</label>
              <input name="customer_name" class="input" required placeholder="e.g. Ananya Verma" value="<?= e($currentUser['name'] ?? 'Priya Kapoor') ?>">
            </div>
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Mobile (WhatsApp Updates) *</label>
              <input name="customer_phone" class="input" required placeholder="10-digit mobile" value="<?= e(($currentUser['phone'] ?? '') ?: '9811223344') ?>">
            </div>
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Email (for GST Invoice)</label>
            <input name="customer_email" type="email" class="input" placeholder="you@example.com" value="<?= e($currentUser['email'] ?? 'priya@gmail.com') ?>">
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">House / Street / Landmark *</label>
            <input name="shipping_address" class="input" required value="B-14, Pali Hill, Bandra West">
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">City *</label>
              <input name="city" class="input" required value="Mumbai">
            </div>
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">State (GST Split) *</label>
              <select name="state" class="input">
                <option value="Maharashtra" selected>Maharashtra (CGST+SGST)</option>
                <option value="Delhi">Delhi (IGST)</option>
                <option value="Karnataka">Karnataka (IGST)</option>
                <option value="Gujarat">Gujarat (IGST)</option>
                <option value="Uttar Pradesh">Uttar Pradesh (IGST)</option>
                <option value="Punjab">Punjab (IGST)</option>
                <option value="Tamil Nadu">Tamil Nadu (IGST)</option>
              </select>
            </div>
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;">Pincode *</label>
              <input name="pincode" class="input" required maxlength="6" value="400050">
            </div>
          </div>

          <h3 class="serif" style="margin:12px 0 4px;font-size:22px;">2. Payment Method</h3>
          <div style="display:grid;gap:10px;">
            <label class="card" style="padding:12px;display:flex;align-items:center;gap:10px;cursor:pointer;border-color:#6D2E46;background:#F6E9E4;">
              <input type="radio" name="payment_method" value="UPI" checked onchange="updateCheckoutPay('UPI')">
              <div>
                <strong>UPI (GPay / PhonePe / Paytm)</strong>
                <span class="pill pill-sage" style="font-size:11px;margin-left:6px;">EXTRA 5% OFF</span>
                <div style="font-size:12px;color:#6E655E;">Instant confirmation + Priority dispatch</div>
              </div>
            </label>
            <label class="card" style="padding:12px;display:flex;align-items:center;gap:10px;cursor:pointer;">
              <input type="radio" name="payment_method" value="CARD" onchange="updateCheckoutPay('CARD')">
              <div>
                <strong>Credit / Debit Card / NetBanking</strong>
                <span class="pill pill-sage" style="font-size:11px;margin-left:6px;">EXTRA 5% OFF</span>
              </div>
            </label>
            <label class="card" style="padding:12px;display:flex;align-items:center;gap:10px;cursor:pointer;">
              <input type="radio" name="payment_method" value="COD" onchange="updateCheckoutPay('COD')">
              <div>
                <strong>Cash on Delivery (COD)</strong>
                <div style="font-size:12px;color:#6E655E;">Pay via cash or UPI scan on doorstep</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Right Order Summary -->
        <div class="card">
          <h3 class="serif" style="margin:0 0 14px;font-size:22px;">Order Summary</h3>
          <div style="display:grid;gap:10px;margin-bottom:14px;">
            <?php foreach ($cartSummary['items'] as $it): ?>
              <div style="display:flex;align-items:center;gap:10px;font-size:13px;">
                <img src="/<?= e($it['image_path']) ?>" style="width:48px;height:48px;border-radius:8px;object-fit:cover;">
                <div style="flex:1;">
                  <strong><?= e($it['product_name']) ?></strong>
                  <div style="font-size:11.5px;color:#6E655E;"><?= e($it['shade_name']) ?> × <?= (int)$it['qty'] ?></div>
                </div>
                <strong><?= inr($it['line_total']) ?></strong>
              </div>
            <?php endforeach; ?>
            <?php if (!empty($cartSummary['free_gift_name'])): ?>
              <div style="background:#E5F1EC;padding:8px 12px;border-radius:8px;font-size:12.5px;color:#2E6F5E;font-weight:600;">
                🎁 Free Gift Included: <?= e($cartSummary['free_gift_name']) ?> (₹0)
              </div>
            <?php endif; ?>
          </div>

          <div id="checkout-totals" style="border-top:1px solid #EAE0D5;padding-top:12px;display:grid;gap:7px;font-size:13.5px;">
            <div style="display:flex;justify-content:space-between;"><span>Subtotal</span><span><?= inr($cartSummary['subtotal']) ?></span></div>
            <div style="display:flex;justify-content:space-between;color:#2E6F5E;"><span>Coupon / Bundle Discount</span><span>-<?= inr($cartSummary['coupon_discount'] + $cartSummary['combo_discount']) ?></span></div>
            <div style="display:flex;justify-content:space-between;color:#2E6F5E;"><span>Prepaid 5% Instant Off</span><span id="co-prepaid">-<?= inr($cartSummary['prepaid_discount']) ?></span></div>
            <div style="display:flex;justify-content:space-between;"><span>Express Shipping</span><span><?= $cartSummary['shipping_fee'] == 0 ? 'FREE' : inr($cartSummary['shipping_fee']) ?></span></div>
            <div style="display:flex;justify-content:space-between;font-size:12px;color:#6E655E;"><span>Included GST (18%)</span><span id="co-gst"><?= inr_exact($cartSummary['gst_total']) ?></span></div>
            <div style="display:flex;justify-content:space-between;font-size:19px;font-weight:700;border-top:1px solid #EAE0D5;padding-top:10px;margin-top:4px;">
              <span>Payable Total</span>
              <span id="co-grand" style="color:#6D2E46;"><?= inr($cartSummary['grand_total']) ?></span>
            </div>
          </div>

          <div style="background:#FAF7F2;border-radius:10px;padding:10px 12px;font-size:12px;color:#6E655E;margin:14px 0;">
            ✨ You will earn <strong><?= (int)$cartSummary['glow_points_earn'] ?> Glow Points</strong> on this order!
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;font-size:15px;">
            Place Order Securely →
          </button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>

<script>
async function updateCheckoutPay(method) {
  const res = await fetch('/api/cart?pay=' + encodeURIComponent(method));
  const d = await res.json();
  if (!d.ok) return;
  const s = d.summary;
  document.getElementById('co-prepaid').textContent = s.prepaid_discount > 0 ? '-' + formatInr(s.prepaid_discount) : '₹0';
  document.getElementById('co-gst').textContent = '₹' + Number(s.gst_total).toFixed(2);
  document.getElementById('co-grand').textContent = formatInr(s.grand_total);
}
</script>
