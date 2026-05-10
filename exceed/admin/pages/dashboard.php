<?php
// ============================================================
// admin/pages/dashboard.php  —  Dashboard data
// ============================================================
auth_require();

$totalRoster       = db()->query('SELECT COUNT(*) FROM roster')->fetchColumn();
$totalAchievements = db()->query('SELECT COUNT(*) FROM achievements')->fetchColumn();
$totalTournaments  = db()->query('SELECT COUNT(*) FROM tournaments')->fetchColumn();
$totalNews         = db()->query('SELECT COUNT(*) FROM news')->fetchColumn();
$totalSponsors     = db()->query('SELECT COUNT(*) FROM sponsors')->fetchColumn();
