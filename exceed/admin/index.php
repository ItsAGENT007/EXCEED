<?php
// ============================================================
// admin/index.php  —  Admin Panel Router
// ============================================================
require_once __DIR__ . '/../core/db.php';
require_once __DIR__ . '/../core/auth.php';

auth_start();

$page    = $_GET['page'] ?? '';
$msg     = '';
$msgType = '';

// ---------- Login ----------
if (isset($_POST['admin_login'])) {
    if (auth_login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        header('Location: ' . admin_url('dashboard')); exit;
    }
    $msg = 'Username atau password salah.'; $msgType = 'error';
}

// ---------- Logout ----------
if (isset($_GET['logout'])) {
    auth_logout();
    header('Location: index.php'); exit;
}

// ---------- Login page ----------
if (!auth_check()) {
    include __DIR__ . '/pages/login.php';
    exit;
}

// ---------- AJAX: get roster ----------
if (isset($_GET['ajax']) && $_GET['ajax'] === 'get_roster') {
    header('Content-Type: application/json');
    $roster = roster_all();
    $out = [];
    foreach ($roster as $p) {
        $out[] = [
            'id'             => $p['id'],
            'division'       => $p['division'] ?? 'warfare',
            'job'            => $p['job'] ?? 'player',
            'ign'            => strtolower($p['ign']),
            'ignDisplay'     => $p['ign'],
            'realname'       => strtolower($p['real_name'] ?? ''),
            'realnameDisplay'=> $p['real_name'] ?? '',
            'photo'          => $p['photo'] ?? '',
            'country'        => $p['country'] ?? 'ID',
            'jobDisplay'     => ucfirst(str_replace('_', ' ', $p['job'] ?? 'player')),
            'divisionDisplay'=> ucfirst($p['division'] ?? 'Warfare'),
            'fullData'       => $p,
        ];
    }
    echo json_encode($out);
    exit;
}

// ---------- AJAX: update order ----------
if (isset($_POST['update_order'])) {
    $ids = json_decode($_POST['roster_order_json'] ?? '[]', true);
    roster_update_order($ids);
    echo 'success'; exit;
}

// ---------- AJAX: mass delete ----------
if (isset($_POST['mass_delete'])) {
    $ids = json_decode($_POST['delete_ids_json'] ?? '[]', true);
    foreach ($ids as $id) roster_delete($id);
    echo 'success'; exit;
}

// ---------- Page actions ----------
$handlers = [
    'roster'       => 'admin/pages/roster.php',
    'achievements' => 'admin/pages/achievements.php',
    'tournaments'  => 'admin/pages/tournaments.php',
    'news'         => 'admin/pages/news.php',
    'sponsors'     => 'admin/pages/sponsors.php',
    'admins'       => 'admin/pages/admins.php',
    'settings'     => 'admin/pages/settings.php',
    'dashboard'    => 'admin/pages/dashboard.php',
];

// Route to page handler (handles POST actions + data fetch)
$pageFile = $handlers[$page] ?? $handlers['dashboard'];
require_once __DIR__ . '/../' . $pageFile;

// ---------- Render layout ----------
require_once __DIR__ . '/pages/layout.php';
