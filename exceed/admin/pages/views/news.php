<?php // admin/pages/views/news.php ?>

<div class="form-card" style="padding:0;margin-bottom:32px">
  <div class="form-title">Add News</div>
  <form method="post">
    <div class="form-grid">
      <div class="form-group"><label>Title *</label><input type="text" name="news_title" required></div>
      <div class="form-group"><label>Category</label>
        <select name="news_category">
          <option value="UPDATE">Update</option>
          <option value="ANNOUNCEMENT">Announcement</option>
          <option value="RESULT">Result</option>
          <option value="ROSTER">Roster</option>
        </select>
      </div>
      <div class="form-group"><label>Date</label><input type="date" name="news_date" value="<?= date('Y-m-d') ?>"></div>
      <div class="form-group full"><label>Content</label><textarea name="news_content" rows="5"></textarea></div>
    </div>
    <div style="padding:0 24px 24px">
      <button type="submit" name="add_news" class="btn-submit">Publish News</button>
    </div>
  </form>
</div>

<div class="form-card" style="padding:0">
  <div class="form-title">All News</div>
  <div style="overflow-x:auto">
    <table class="data-table" style="min-width:600px">
      <thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($news)): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--w30);padding:40px">Belum ada news.</td></tr>
        <?php else: foreach ($news as $n): ?>
          <tr>
            <td><strong><?= htmlspecialchars($n['title']) ?></strong></td>
            <td><span class="badge" style="background:var(--w10);border-color:var(--border)"><?= htmlspecialchars($n['category']) ?></span></td>
            <td style="font-family:var(--mono);font-size:11px"><?= htmlspecialchars($n['date'] ?? '—') ?></td>
            <td>
              <span class="badge" style="background:<?= $n['visible'] ? 'rgba(100,255,100,0.1)' : 'rgba(255,100,100,0.1)' ?>;border-color:<?= $n['visible'] ? 'rgba(100,255,100,0.3)' : 'rgba(255,100,100,0.3)' ?>;color:<?= $n['visible'] ? '#8aff8a' : '#ff8a8a' ?>">
                <?= $n['visible'] ? 'VISIBLE' : 'HIDDEN' ?>
              </span>
            </td>
            <td class="actions">
              <button type="button" class="btn-edit" onclick='openEditNewsModal(<?= json_encode($n) ?>)'>Edit</button>
              <a href="index.php?page=news&toggle_news=<?= urlencode($n['id']) ?>" class="btn-sm"><?= $n['visible'] ? 'Hide' : 'Show' ?></a>
              <a href="index.php?page=news&del_news=<?= urlencode($n['id']) ?>" class="btn-danger" onclick="return confirm('Hapus news ini?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- EDIT NEWS MODAL -->
<div id="editNewsModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <span>Edit News</span>
      <button class="modal-close" onclick="closeModal('editNewsModal')">&times;</button>
    </div>
    <form method="post">
      <input type="hidden" name="news_id" id="edit_news_id">
      <div class="form-grid">
        <div class="form-group full"><label>Title</label><input type="text" name="news_title" id="edit_news_title" required></div>
        <div class="form-group"><label>Category</label>
          <select name="news_category" id="edit_news_category">
            <option value="UPDATE">Update</option>
            <option value="ANNOUNCEMENT">Announcement</option>
            <option value="RESULT">Result</option>
            <option value="ROSTER">Roster</option>
          </select>
        </div>
        <div class="form-group"><label>Date</label><input type="date" name="news_date" id="edit_news_date"></div>
        <div class="form-group full"><label>Content</label><textarea name="news_content" id="edit_news_content" rows="5"></textarea></div>
      </div>
      <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
        <button type="button" class="btn-sm" onclick="closeModal('editNewsModal')">Cancel</button>
        <button type="submit" name="edit_news" class="btn-submit">Save</button>
      </div>
    </form>
  </div>
</div>
