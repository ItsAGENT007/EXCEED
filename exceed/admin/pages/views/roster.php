<?php // admin/pages/views/roster.php ?>

<div style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
  <div style="position:relative">
    <input type="text" id="searchInput" placeholder="Search IGN / Real Name..."
      style="background:var(--dark3);border:1px solid var(--border2);color:var(--white);padding:10px 16px 10px 36px;border-radius:8px;width:260px;font-family:var(--body);font-size:13px">
    <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:var(--w50)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
  </div>
  <button type="button" id="openAddPlayerModalBtn" class="btn-submit" style="display:flex;align-items:center;gap:8px">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
    Add New Player
  </button>
</div>

<div class="form-card" style="padding:0">
  <div style="padding:20px 24px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
    <div class="form-title" style="padding:0;border:none">
      Current Roster <span style="font-family:var(--mono);font-size:12px;color:var(--w30)" id="rosterCount">(<?= $totalPlayers ?> players)</span>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <button type="button" class="filter-btn active" data-filter="all">ALL</button>
      <button type="button" class="filter-btn" data-filter="warfare">WARFARE</button>
      <button type="button" class="filter-btn" data-filter="operation">OPERATION</button>
      <button type="button" class="filter-btn" data-filter="staff">STAFF</button>
    </div>
  </div>
  <div style="overflow-x:auto">
    <table class="data-table" style="width:100%;min-width:800px">
      <thead>
        <tr>
          <th style="width:40px;text-align:center"><input type="checkbox" id="selectAllCheckbox" style="width:16px;height:16px;cursor:pointer;margin:0"></th>
          <th style="width:50px"></th>
          <th style="width:80px">Photo</th>
          <th>IGN / Real Name</th>
          <th style="width:120px">Position</th>
          <th style="width:100px">Division</th>
          <th style="width:80px">Country</th>
          <th style="width:140px">Actions</th>
        </tr>
      </thead>
      <tbody id="rosterSortable"></tbody>
    </table>
  </div>
  <div style="padding:20px 24px;border-top:1px solid var(--border);display:flex;justify-content:center">
    <div class="pagination" id="paginationContainer"></div>
  </div>
  <div style="padding:16px 24px;border-top:1px solid var(--border);background:var(--dark3);display:flex;gap:12px;align-items:center;flex-wrap:wrap">
    <button type="button" id="saveOrderBtn" class="btn-submit" style="padding:8px 20px">Save Order</button>
    <button type="button" id="deleteSelectedBtn" class="btn-danger" style="padding:8px 20px">Delete Selected</button>
    <button type="button" id="selectAllBtn" class="btn-sm" style="padding:8px 20px">Select All</button>
    <span style="font-family:var(--mono);font-size:11px;color:var(--w30);margin-left:auto">Drag ⋮⋮ to reorder</span>
  </div>
</div>

<!-- ADD PLAYER MODAL -->
<div id="addPlayerModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <span>Add New Player</span>
      <button class="modal-close" onclick="closeModal('addPlayerModal')">&times;</button>
    </div>
    <form method="post" enctype="multipart/form-data" action="index.php?page=roster">
      <div class="form-grid">
        <div class="form-group"><label>IGN *</label><input type="text" name="player_ign" required></div>
        <div class="form-group"><label>Real Name</label><input type="text" name="player_realname"></div>
        <div class="form-group"><label>Position *</label>
          <select name="player_job" required>
            <option value="player">Player</option>
            <option value="squad_leader">Squad Leader</option>
            <option value="commander">Commander</option>
            <option value="analyst">Analyst</option>
            <option value="coach">Coach</option>
            <option value="manager">Manager</option>
          </select>
        </div>
        <div class="form-group"><label>Division</label>
          <select name="player_division">
            <option value="warfare">Warfare</option>
            <option value="operation">Operation</option>
          </select>
        </div>
        <div class="form-group"><label>Country (e.g. ID)</label><input type="text" name="player_country" maxlength="4"></div>
        <div class="form-group"><label>Photo</label><input type="file" name="player_photo" accept="image/*"></div>
        <div class="form-group"><label>Instagram</label><input type="url" name="player_instagram"></div>
        <div class="form-group"><label>Twitter</label><input type="url" name="player_twitter"></div>
        <div class="form-group"><label>TikTok</label><input type="url" name="player_tiktok"></div>
        <div class="form-group"><label>Twitch</label><input type="url" name="player_twitch"></div>
        <div class="form-group full"><label>Bio</label><textarea name="player_bio" rows="3"></textarea></div>
        <div class="form-group full">
          <label>Personal Achievements (satu per baris, format: Title|Tahun)</label>
          <textarea name="player_achievements" rows="4" placeholder="3rd - DF National Championship|2026"></textarea>
        </div>
      </div>
      <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
        <button type="button" class="btn-sm" onclick="closeModal('addPlayerModal')">Cancel</button>
        <button type="submit" name="add_player" class="btn-submit">Add Player</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT PLAYER MODAL -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <span>Edit Player</span>
      <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
    </div>
    <form method="post" enctype="multipart/form-data" action="index.php?page=roster">
      <input type="hidden" name="player_id" id="edit_id">
      <div class="form-grid">
        <div class="form-group"><label>IGN</label><input type="text" name="player_ign" id="edit_ign"></div>
        <div class="form-group"><label>Real Name</label><input type="text" name="player_realname" id="edit_realname"></div>
        <div class="form-group"><label>Position</label>
          <select name="player_job" id="edit_job">
            <option value="player">Player</option>
            <option value="squad_leader">Squad Leader</option>
            <option value="commander">Commander</option>
            <option value="analyst">Analyst</option>
            <option value="coach">Coach</option>
            <option value="manager">Manager</option>
          </select>
        </div>
        <div class="form-group"><label>Division</label>
          <select name="player_division" id="edit_division">
            <option value="warfare">Warfare</option>
            <option value="operation">Operation</option>
          </select>
        </div>
        <div class="form-group"><label>Country</label><input type="text" name="player_country" id="edit_country" maxlength="4"></div>
        <div class="form-group"><label>New Photo</label><input type="file" name="player_photo" accept="image/*"></div>
        <div class="form-group"><label>Instagram</label><input type="url" name="player_instagram" id="edit_instagram"></div>
        <div class="form-group"><label>Twitter</label><input type="url" name="player_twitter" id="edit_twitter"></div>
        <div class="form-group"><label>TikTok</label><input type="url" name="player_tiktok" id="edit_tiktok"></div>
        <div class="form-group"><label>Twitch</label><input type="url" name="player_twitch" id="edit_twitch"></div>
        <div class="form-group full"><label>Bio</label><textarea name="player_bio" id="edit_bio" rows="3"></textarea></div>
        <div class="form-group full">
          <label>Personal Achievements (satu per baris, format: Title|Tahun)</label>
          <textarea name="player_achievements" id="edit_achievements" rows="4"></textarea>
        </div>
      </div>
      <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
        <button type="button" class="btn-sm" onclick="closeModal('editModal')">Cancel</button>
        <button type="submit" name="edit_player" class="btn-submit">Save Changes</button>
      </div>
    </form>
  </div>
</div>
