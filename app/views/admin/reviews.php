<div class="card">
  <div style="margin-bottom:16px;">
    <h3 class="serif" style="margin:0 0 4px;font-size:21px;">Customer Reviews & Anti-Spam Moderation</h3>
    <p style="font-size:13px;color:#6E655E;margin:0;">New storefront reviews sit in Pending until approved by your team. Spam links can be rejected in 1 click.</p>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Product</th>
          <th>Reviewer</th>
          <th>Review Content</th>
          <th>Status</th>
          <th>Moderate</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reviews as $rv): ?>
          <tr>
            <td><strong><?= e($rv['product_name']) ?></strong><br><span style="font-size:11.5px;color:#6E655E;"><?= e($rv['shade_purchased']) ?></span></td>
            <td>
              <strong><?= e($rv['reviewer_name']) ?></strong><br>
              <span style="font-size:11.5px;color:#6E655E;"><?= e($rv['skin_type']) ?></span><br>
              <?php if ((int)$rv['is_verified_buyer'] === 1): ?>
                <span class="badge badge-sage" style="font-size:10px;margin-top:3px;">✓ Verified Buyer</span>
              <?php endif; ?>
            </td>
            <td style="max-width:340px;">
              <div style="color:#B68A4A;font-weight:700;"><?= str_repeat('★', (int)$rv['rating']) ?></div>
              <strong><?= e($rv['title']) ?></strong>
              <div style="font-size:12.5px;color:#6E655E;"><?= e($rv['comment']) ?></div>
            </td>
            <td>
              <?php $cls = $rv['status'] === 'approved' ? 'badge-sage' : ($rv['status'] === 'pending' ? 'badge-amber' : 'badge-danger'); ?>
              <span class="badge <?= $cls ?>"><?= strtoupper(e($rv['status'])) ?></span>
            </td>
            <td>
              <form method="post" action="/admin/reviews" style="display:flex;gap:6px;">
                <?= csrf_field() ?>
                <input type="hidden" name="review_id" value="<?= (int)$rv['id'] ?>">
                <button name="status" value="approved" class="btn btn-sage btn-sm">Approve</button>
                <button name="status" value="rejected" class="btn btn-danger btn-sm">Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
