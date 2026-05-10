<?php // admin/pages/views/achievements.php ?>

<div class="form-card" style="padding:0;margin-bottom:32px">
  <div class="form-title">Add Achievement</div>
  <form method="post" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="form-group"><label>Title *</label><input type="text" name="ach_title" required></div>
      <div class="form-group"><label>Tournament</label><input type="text" name="ach_tournament"></div>
      <div class="form-group"><label>Placement</label><input type="text" name="ach_placement" placeholder="1st, 2nd, Top 8..."></div>
      <div class="form-group"><label>Date</label><input type="date" name="ach_date"></div>
      <div class="form-group"><label>Logo/Image</label><input type="file" name="ach_logo" accept="image/*"></div>
      <div class="form-group full"><label>Description</label><textarea name="ach_description" rows="3"></textarea></div>
    </div>
    <div style="padding:0 24px 24px">
      <button type="submit" name="add_achievement" class="btn-submit">Add Achievement</button>
    </div>
  </form>
</div>

<div class="form-card" style="padding:0">
  <div class="form-title">All Achievements</div>
  <div style="overflow-x:auto">
    <table class="data-table" style="min-width:700px">
      <thead><tr><th>Logo</th><th>Title</th><th>Tournament</th><th>Placement</th><th>Date</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($achievements)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--w30);padding:40px">No achievements yet.</td></tr>
        <?php else: foreach ($achievements as $a): ?>
          <tr>
            <td><?php if ($a['logo']): ?><img src="../<?= htmlspecialchars($a['logo']) ?>" class="thumb" alt=""><?php else: ?>—<?php endif; ?></td>
            <td><strong><?= htmlspecialchars($a['title']) ?></strong></td>
            <td><?= htmlspecialchars($a['tournament'] ?? '—') ?></td>
            <td><?= htmlspecialchars($a['placement'] ?? '—') ?></td>
            <td style="font-family:var(--mono);font-size:11px"><?= htmlspecialchars($a['date'] ?? '—') ?></td>
            <td class="actions">
              <button type="button" class="btn-edit" onclick='openEditAchievementModal(<?= json_encode($a) ?>)'>Edit</button>
              <a href="index.php?page=achievements&del_ach=<?= urlencode($a['id']) ?>" class="btn-danger" onclick="return confirm('Hapus achievement ini?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- EDIT ACHIEVEMENT MODAL -->
<div id="editAchievementModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <span>Edit Achievement</span>
      <button class="modal-close" onclick="closeModal('editAchievementModal')">&times;</button>
    </div>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="achievement_id" id="edit_ach_id">
      <div class="form-grid">
        <div class="form-group"><label>Title</label><input type="text" name="ach_title" id="edit_ach_title" required></div>
        <div class="form-group"><label>Tournament</label><input type="text" name="ach_tournament" id="edit_ach_tournament"></div>
        <div class="form-group"><label>Placement</label><input type="text" name="ach_placement" id="edit_ach_placement"></div>
        <div class="form-group"><label>Date</label><input type="date" name="ach_date" id="edit_ach_date"></div>
        <div class="form-group"><label>New Logo</label><input type="file" name="edit_ach_logo" accept="image/*"></div>
        <div class="form-group full"><label>Description</label><textarea name="ach_description" id="edit_ach_description" rows="3"></textarea></div>
      </div>
      <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
        <button type="button" class="btn-sm" onclick="closeModal('editAchievementModal')">Cancel</button>
        <button type="submit" name="edit_achievement" class="btn-submit">Save</button>
      </div>
    </form>
  </div>
</div>
