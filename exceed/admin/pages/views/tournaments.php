<?php // admin/pages/views/tournaments.php ?>

<div class="form-card" style="padding:0;margin-bottom:32px">
  <div class="form-title">Add Highlight</div>
  <form method="post" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="form-group"><label>Title *</label><input type="text" name="tournament_title" required></div>
      <div class="form-group"><label>Date</label><input type="date" name="tournament_date"></div>
      <div class="form-group"><label>YouTube URL</label><input type="url" name="tournament_video_url" placeholder="https://youtube.com/watch?v=..."></div>
      <div class="form-group"><label>Upload Video (mp4/webm)</label><input type="file" name="tournament_video_file" accept="video/*"></div>
    </div>
    <div style="padding:0 24px 24px">
      <button type="submit" name="add_tournament" class="btn-submit">Add Highlight</button>
    </div>
  </form>
</div>

<div class="form-card" style="padding:0">
  <div class="form-title">All Highlights</div>
  <div style="overflow-x:auto">
    <table class="data-table" style="min-width:600px">
      <thead><tr><th>Title</th><th>Date</th><th>Video</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($tournaments)): ?>
          <tr><td colspan="4" style="text-align:center;color:var(--w30);padding:40px">No highlights yet.</td></tr>
        <?php else: foreach ($tournaments as $t): ?>
          <tr>
            <td><strong><?= htmlspecialchars($t['title']) ?></strong></td>
            <td style="font-family:var(--mono);font-size:11px"><?= htmlspecialchars($t['date'] ?? '—') ?></td>
            <td style="font-size:11px;color:var(--w50)"><?= $t['video'] ? '✓ Video set' : '—' ?></td>
            <td class="actions">
              <button type="button" class="btn-edit" onclick='openEditTournamentModal(<?= json_encode($t) ?>)'>Edit</button>
              <a href="index.php?page=tournaments&del_tournament=<?= urlencode($t['id']) ?>" class="btn-danger" onclick="return confirm('Hapus highlight ini?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- EDIT TOURNAMENT MODAL -->
<div id="editTournamentModal" class="modal">
  <div class="modal-content" style="max-width:500px">
    <div class="modal-header">
      <span>Edit Highlight</span>
      <button class="modal-close" onclick="closeModal('editTournamentModal')">&times;</button>
    </div>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="tournament_id" id="edit_tournament_id">
      <div class="form-grid">
        <div class="form-group full"><label>Title</label><input type="text" name="tournament_title" id="edit_tournament_title" required></div>
        <div class="form-group"><label>Date</label><input type="date" name="tournament_date" id="edit_tournament_date"></div>
        <div class="form-group"><label>YouTube URL</label><input type="url" name="tournament_video_url" id="edit_tournament_video_url"></div>
        <div class="form-group full"><label>Upload Video Baru</label><input type="file" name="edit_tournament_video" accept="video/*"></div>
      </div>
      <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
        <button type="button" class="btn-sm" onclick="closeModal('editTournamentModal')">Cancel</button>
        <button type="submit" name="edit_tournament" class="btn-submit">Save</button>
      </div>
    </form>
  </div>
</div>
