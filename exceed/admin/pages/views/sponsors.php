<?php // admin/pages/views/sponsors.php ?>

<div class="form-card" style="padding:0;margin-bottom:32px">
  <div class="form-title">Add Sponsor</div>
  <form method="post" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="form-group"><label>Name *</label><input type="text" name="sponsor_name" required></div>
      <div class="form-group"><label>Website URL</label><input type="url" name="sponsor_url"></div>
      <div class="form-group full"><label>Logo * (JPG/PNG/SVG)</label><input type="file" name="sponsor_logo" accept="image/*" required></div>
    </div>
    <div style="padding:0 24px 24px">
      <button type="submit" name="add_sponsor" class="btn-submit">Add Sponsor</button>
    </div>
  </form>
</div>

<div class="form-card" style="padding:0">
  <div class="form-title">All Sponsors</div>
  <div style="overflow-x:auto">
    <table class="data-table" style="min-width:500px">
      <thead><tr><th>Logo</th><th>Name</th><th>URL</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($sponsors)): ?>
          <tr><td colspan="4" style="text-align:center;color:var(--w30);padding:40px">Belum ada sponsor.</td></tr>
        <?php else: foreach ($sponsors as $s): ?>
          <tr>
            <td><?php if ($s['logo']): ?><img src="../<?= htmlspecialchars($s['logo']) ?>" class="sponsor-thumb" alt=""><?php else: ?>—<?php endif; ?></td>
            <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
            <td style="font-size:11px;color:var(--w50)"><?= $s['url'] ? '<a href="'.htmlspecialchars($s['url']).'" target="_blank" style="color:var(--w50)">'.htmlspecialchars($s['url']).'</a>' : '—' ?></td>
            <td class="actions">
              <button type="button" class="btn-edit" onclick='openEditSponsorModal(<?= json_encode($s) ?>)'>Edit</button>
              <a href="index.php?page=sponsors&del_sponsor=<?= urlencode($s['id']) ?>" class="btn-danger" onclick="return confirm('Hapus sponsor ini?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- EDIT SPONSOR MODAL -->
<div id="editSponsorModal" class="modal">
  <div class="modal-content" style="max-width:450px">
    <div class="modal-header">
      <span>Edit Sponsor</span>
      <button class="modal-close" onclick="closeModal('editSponsorModal')">&times;</button>
    </div>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="sponsor_id" id="edit_sponsor_id">
      <div class="form-grid">
        <div class="form-group full"><label>Name</label><input type="text" name="sponsor_name" id="edit_sponsor_name" required></div>
        <div class="form-group full"><label>Website URL</label><input type="url" name="sponsor_url" id="edit_sponsor_url"></div>
        <div class="form-group full"><label>Logo Baru</label><input type="file" name="edit_sponsor_logo" accept="image/*"></div>
      </div>
      <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
        <button type="button" class="btn-sm" onclick="closeModal('editSponsorModal')">Cancel</button>
        <button type="submit" name="edit_sponsor" class="btn-submit">Save</button>
      </div>
    </form>
  </div>
</div>
