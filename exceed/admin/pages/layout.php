<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>EXCEED Admin — <?= ucfirst($page) ?></title>
<link rel="icon" type="image/png" href="../assets/logo.png">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<!-- Mobile sidebar toggle -->
<button class="mobile-menu-toggle" id="mobileMenuToggle">
  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
    <line x1="3" y1="12" x2="21" y2="12"/>
    <line x1="3" y1="6" x2="21" y2="6"/>
    <line x1="3" y1="18" x2="21" y2="18"/>
  </svg>
</button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <img src="../assets/logo.png" alt="EXCEED">
    <div>
      <span class="sidebar-logo-text">EXCEED</span>
      <span class="sidebar-logo-sub">Admin Panel</span>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-sec">Main</div>
    <?php $nav_link = fn($p, $label, $icon) => '<a href="index.php?page='.$p.'" class="sidebar-link '.($page===$p?'active':'').'">'.$icon.$label.'</a>'; ?>
    <?= $nav_link('dashboard', 'Dashboard', '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>') ?>

    <div class="nav-sec">Content</div>
    <?= $nav_link('roster',       'Roster',       '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>') ?>
    <?= $nav_link('achievements', 'Achievements', '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>') ?>
    <?= $nav_link('tournaments',  'Highlights',   '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>') ?>
    <?= $nav_link('news',         'News',         '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>') ?>
    <?= $nav_link('sponsors',     'Sponsors',     '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/><circle cx="12" cy="12" r="4"/></svg>') ?>

    <?php if (auth_is_primary()): ?>
    <div class="nav-sec">System</div>
    <?= $nav_link('admins',   'Admins',   '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>') ?>
    <?php endif; ?>
    <?= $nav_link('settings', 'Settings', '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>') ?>
  </nav>
  <div class="sidebar-footer">
    <a href="index.php?logout=1">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Logout
    </a>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div>
      <div class="topbar-title"><?= strtoupper($page ?: 'Dashboard') ?></div>
      <div class="topbar-sub">// EXCEED ADMIN · <?= htmlspecialchars(auth_username()) ?></div>
    </div>
    <div class="topbar-right">
      <a href="../index.php" target="_blank">View Site &rarr;</a>
    </div>
  </div>
  <div class="content">
    <?php if ($msg): ?>
      <div class="msg <?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php
    // Each page file sets $pageContent (via output buffering in its own include)
    // OR includes its own HTML directly here
    include __DIR__ . '/views/' . ($page ?: 'dashboard') . '.php';
    ?>
  </div>
</div>

<script src="assets/js/admin.js"></script>
</body>
</html>
