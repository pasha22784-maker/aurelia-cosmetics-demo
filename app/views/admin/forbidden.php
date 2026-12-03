<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>403 Access Restricted — RBAC Protection</title>
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body style="display:grid;place-items:center;min-height:100vh;padding:20px;">
  <div class="card" style="max-width:520px;text-align:center;padding:36px;">
    <div style="font-size:44px;margin-bottom:8px;">🔒</div>
    <span class="badge badge-danger" style="margin-bottom:10px;">403 • RBAC PERMISSION GUARD</span>
    <h1 class="serif" style="margin:0 0 10px;font-size:28px;">Access Restricted for Your Role</h1>
    <p style="font-size:14px;color:#6E655E;margin:0 0 20px;">
      You are signed in as <strong><?= e($adminUser['name']) ?></strong> (<em><?= e($adminUser['role_name']) ?></em>).
      This module requires <strong><?= e($requiredPerm) ?></strong> permission, which only the Brand Owner / authorized manager holds.
    </p>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
      <a href="/admin" class="btn btn-primary">Back to Allowed Dashboard</a>
      <a href="/admin/logout" class="btn btn-soft">Switch to Owner Account</a>
    </div>
  </div>
</body>
</html>
