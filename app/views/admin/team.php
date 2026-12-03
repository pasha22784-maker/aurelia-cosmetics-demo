<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-bottom:20px;">
  <div class="card">
    <h3 class="serif" style="margin:0 0 12px;font-size:21px;">+ Add Staff Member & Assign Role</h3>
    <form method="post" action="/admin/team" style="display:grid;gap:10px;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create_staff">
      <input name="name" class="input" required placeholder="Staff Full Name">
      <input name="email" type="email" class="input" required placeholder="Work Email (used to sign in)">
      <input name="phone" class="input" placeholder="Phone Number">
      <select name="role_id" class="input">
        <?php foreach ($roles as $r): ?>
          <option value="<?= (int)$r['id'] ?>"><?= e($r['name']) ?> — <?= e($r['description']) ?></option>
        <?php endforeach; ?>
      </select>
      <input name="password" type="text" class="input" value="Demo@123" placeholder="Temporary Password">
      <button type="submit" class="btn btn-primary">Create Staff Login →</button>
    </form>
  </div>

  <div class="card">
    <h3 class="serif" style="margin:0 0 12px;font-size:21px;">Role Permissions Matrix</h3>
    <div style="display:grid;gap:9px;">
      <?php foreach ($roles as $r): ?>
        <div style="background:#FAF7F2;border:1px solid #E7DFD5;border-radius:10px;padding:10px 12px;">
          <strong style="font-size:13.5px;color:#6D2E46;"><?= e($r['name']) ?></strong>
          <div style="font-size:12px;color:#6E655E;"><?= e($r['description']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="card">
  <h3 class="serif" style="margin:0 0 12px;font-size:21px;">Active Admin & Staff Accounts</h3>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Update Password</th><th>Access</th></tr></thead>
      <tbody>
        <?php foreach ($staff as $st): ?>
          <tr>
            <td><strong><?= e($st['name']) ?></strong></td>
            <td><?= e($st['email']) ?></td>
            <td><span class="badge badge-berry"><?= e($st['role_name']) ?></span></td>
            <td><span class="badge <?= (int)$st['is_active'] === 1 ? 'badge-sage' : 'badge-danger' ?>"><?= (int)$st['is_active'] === 1 ? 'Active' : 'Suspended' ?></span></td>
            <td>
              <form method="post" action="/admin/team" style="display:flex;gap:6px;align-items:center;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="user_id" value="<?= (int)$st['id'] ?>">
                <input name="new_password" type="text" class="input" style="width:120px;padding:5px 8px;font-size:12px;" placeholder="New password" required>
                <button type="submit" class="btn btn-soft btn-sm">Save</button>
              </form>
            </td>
            <td>
              <?php if ((int)$st['id'] !== (int)$adminUser['id']): ?>
                <form method="post" action="/admin/team">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="toggle_staff">
                  <input type="hidden" name="user_id" value="<?= (int)$st['id'] ?>">
                  <button type="submit" class="btn btn-soft btn-sm"><?= (int)$st['is_active'] === 1 ? 'Suspend' : 'Reactivate' ?></button>
                </form>
              <?php else: ?>
                <span style="font-size:12px;color:#6E655E;">Owner (You)</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
