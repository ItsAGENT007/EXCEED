<?php // admin/pages/views/dashboard.php ?>
<div class="cards-row">
  <div class="stat-card"><div class="stat-card-num"><?= $totalRoster ?></div><div class="stat-card-label">Members</div></div>
  <div class="stat-card"><div class="stat-card-num"><?= $totalAchievements ?></div><div class="stat-card-label">Achievements</div></div>
  <div class="stat-card"><div class="stat-card-num"><?= $totalTournaments ?></div><div class="stat-card-label">Highlights</div></div>
  <div class="stat-card"><div class="stat-card-num"><?= $totalNews ?></div><div class="stat-card-label">News Posts</div></div>
  <div class="stat-card"><div class="stat-card-num"><?= $totalSponsors ?></div><div class="stat-card-label">Sponsors</div></div>
</div>
<div class="form-card" style="padding:36px">
  <p style="font-family:var(--mono);font-size:12px;letter-spacing:.1em;color:var(--w50);line-height:2">
    Welcome to EXCEED admin panel.<br>
    Manage roster (drag to reorder), achievements, tournament highlights, news, sponsors, and site settings.
  </p>
</div>
