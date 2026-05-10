<?php // admin/pages/views/admins.php ?>

<?php if (auth_is_primary()): ?>
<div class="form-card" style="padding:0;margin-bottom:32px">
  <div class="form-title">Add New Admin</div>
  <form method="post">
    <div class="form-grid">
      <div class="form-group"><label>Username *</label><input type="text" name="new_admin_username" required></div>
      <div class="form-group"><label>Password * (min 6)</label><input type="password" name="new_admin_password" required minlength="6"></div>
    </div>
    <div style="padding:0 24px 24px">
      <button type="submit" name="add_admin" class="btn-submit">Add Admin</button>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="form-card" style="padding:0">
  <div class="form-title">Admin Accounts</div>
  <div style="overflow-x:auto">
    <table class="data-table" style="min-width:500px">
      <thead><tr><th>Username</th><th>Role</th><th>Created At</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($admins as $a): ?>
          <tr>
            <td><strong><?= htmlspecialchars($a['username']) ?></strong></td>
            <td>
              <?php if ($a['is_primary']): ?>
                <span class="badge" style="background:rgba(255,215,0,0.15);border-color:rgba(255,215,0,0.3);color:#ffd700">PRIMARY ADMIN</span>
              <?php else: ?>
                <span class="badge" style="background:var(--w10);border-color:var(--border);color:var(--w70)">ADMIN</span>
              <?php endif; ?>
            </td>
            <td style="font-family:var(--mono);font-size:11px"><?= htmlspecialchars($a['created_at'] ?? '—') ?></td>
            <td class="actions">
              <?php if (!$a['is_primary']): ?>
                <button type="button" class="btn-edit" onclick="openResetPasswordModal('<?= htmlspecialchars($a['username']) ?>')">Reset PW</button>
                <a href="index.php?page=admins&del_admin=<?= urlencode($a['username']) ?>" class="btn-danger" onclick="return confirm('Hapus admin ini?')">Delete</a>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div style="padding:16px 24px;border-top:1px solid var(--border);background:var(--dark3);font-family:var(--mono);font-size:11px;color:var(--w30)">
    Primary admin tidak bisa dihapus.
  </div>
</div>

<!-- RESET PASSWORD MODAL -->
<div id="resetPasswordModal" class="modal">
  <div class="modal-content" style="max-width:450px">
    <div class="modal-header">
      <span>Reset Admin Password</span>
      <button class="modal-close" onclick="closeModal('resetPasswordModal')">&times;</button>
    </div>
    <form method="post">
      <input type="hidden" name="reset_username" id="reset_username">
      <div class="form-group"><label>New Password (min 6)</label><input type="password" name="reset_password" required minlength="6"></div>
      <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
        <button type="button" class="btn-sm" onclick="closeModal('resetPasswordModal')">Cancel</button>
        <button type="submit" name="reset_admin_password" class="btn-submit">Reset Password</button>
      </div>
    </form>
  </div>
</div>
