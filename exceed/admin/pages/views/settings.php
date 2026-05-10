<?php // admin/pages/views/settings.php ?>

<div class="form-card" style="padding:0;margin-bottom:24px">
  <div class="form-title">Site Settings</div>
  <form method="post">
    <div class="form-grid">
      <div class="form-group"><label>Team Name</label><input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? 'EXCEED') ?>"></div>
      <div class="form-group"><label>Slogan</label><input type="text" name="slogan" value="<?= htmlspecialchars($settings['slogan'] ?? '') ?>"></div>
      <div class="form-group"><label>Game</label><input type="text" name="game" value="<?= htmlspecialchars($settings['game'] ?? 'Delta Force') ?>"></div>
      <div class="form-group"><label>Founded Year</label><input type="text" name="founded" value="<?= htmlspecialchars($settings['founded'] ?? '2026') ?>"></div>
      <div class="form-group full"><label>Team Description</label><textarea name="description" rows="5"><?= htmlspecialchars($settings['description'] ?? '') ?></textarea></div>
      <div class="form-group full"><label>Marquee Text</label><input type="text" name="marquee_text" value="<?= htmlspecialchars($settings['marquee_text'] ?? '') ?>"></div>
    </div>

    <hr style="margin:0 24px;border-color:var(--border)">
    <div class="form-grid">
      <div class="form-group"><label>Contact Phone</label><input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>"></div>
      <div class="form-group"><label>Contact Email</label><input type="email" name="email" value="<?= htmlspecialchars($settings['email'] ?? '') ?>"></div>
    </div>

    <hr style="margin:0 24px;border-color:var(--border)">
    <div class="form-grid">
      <div class="form-group"><label>Topup URL</label><input type="url" name="topup_url" value="<?= htmlspecialchars($settings['topup_url'] ?? '') ?>"></div>
      <div class="form-group"><div class="checkbox-row"><input type="checkbox" name="show_topup" <?= ($settings['show_topup'] ?? '0') === '1' ? 'checked' : '' ?>><label>Show Topup Button</label></div></div>
      <div class="form-group"><div class="checkbox-row"><input type="checkbox" name="show_sponsors" <?= ($settings['show_sponsors'] ?? '1') === '1' ? 'checked' : '' ?>><label>Show Sponsors Section</label></div></div>
      <div class="form-group"><div class="checkbox-row"><input type="checkbox" name="show_tournaments" <?= ($settings['show_tournaments'] ?? '1') === '1' ? 'checked' : '' ?>><label>Show Tournament Highlights</label></div></div>
    </div>

    <hr style="margin:0 24px;border-color:var(--border)">
    <div class="form-grid">
      <div class="form-group"><label>Discord URL</label><input type="url" name="discord_url" value="<?= htmlspecialchars($settings['discord_url'] ?? '') ?>"></div>
      <div class="form-group"><div class="checkbox-row"><input type="checkbox" name="discord_visible" <?= ($settings['discord_visible'] ?? '0') === '1' ? 'checked' : '' ?>><label>Show Discord Button</label></div></div>
      <div class="form-group"><label>Twitter</label><input type="url" name="social_twitter" value="<?= htmlspecialchars($settings['social_twitter'] ?? '') ?>"></div>
      <div class="form-group"><label>Instagram</label><input type="url" name="social_instagram" value="<?= htmlspecialchars($settings['social_instagram'] ?? '') ?>"></div>
      <div class="form-group"><label>YouTube</label><input type="url" name="social_youtube" value="<?= htmlspecialchars($settings['social_youtube'] ?? '') ?>"></div>
      <div class="form-group"><label>TikTok</label><input type="url" name="social_tiktok" value="<?= htmlspecialchars($settings['social_tiktok'] ?? '') ?>"></div>
      <div class="form-group"><label>Twitch</label><input type="url" name="social_twitch" value="<?= htmlspecialchars($settings['social_twitch'] ?? '') ?>"></div>
    </div>

    <div style="padding:24px">
      <button type="submit" name="save_settings" class="btn-submit">Save All Settings</button>
    </div>
  </form>
</div>

<div class="form-card" style="padding:0">
  <div class="form-title">Change Your Password</div>
  <form method="post">
    <div class="form-grid">
      <div class="form-group"><label>Current Password</label><input type="password" name="old_password" required></div>
      <div class="form-group"><label>New Password (min 6)</label><input type="password" name="new_password" required minlength="6"></div>
    </div>
    <div style="padding:24px">
      <button type="submit" name="change_password" class="btn-submit">Change Password</button>
    </div>
  </form>
</div>
