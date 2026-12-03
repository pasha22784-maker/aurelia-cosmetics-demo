<div class="card">
  <div style="margin-bottom:14px;">
    <h3 class="serif" style="margin:0 0 4px;font-size:21px;">Owner Watchtower — Security Audit Trail</h3>
    <p style="font-size:13px;color:#6E655E;margin:0;">Every price edit, product listing, banner toggle, and order status change is logged automatically with old vs. new values.</p>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Timestamp</th>
          <th>Staff / Owner</th>
          <th>Action</th>
          <th>Details</th>
          <th>Change (Before → After)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $lg): ?>
          <tr>
            <td style="font-size:12px;color:#6E655E;white-space:nowrap;"><?= date('d M, h:i A', strtotime($lg['created_at'])) ?></td>
            <td><strong><?= e($lg['user_name']) ?></strong><br><span style="font-size:11px;color:#6D2E46;"><?= e($lg['role_name']) ?></span></td>
            <td><span class="badge badge-berry"><?= e($lg['action']) ?></span></td>
            <td><?= e($lg['summary']) ?></td>
            <td style="font-size:12px;">
              <?php if ($lg['old_val'] !== '' || $lg['new_val'] !== ''): ?>
                <span style="color:#9F2222;"><?= e($lg['old_val'] ?: '—') ?></span> → <strong style="color:#2E6F5E;"><?= e($lg['new_val'] ?: '—') ?></strong>
              <?php else: ?>
                <span style="color:#6E655E;">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
