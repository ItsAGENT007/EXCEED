<?php
// ============================================================
// core/auth.php  —  Session auth helpers
// ============================================================

function auth_start(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function auth_check(): bool {
    return !empty($_SESSION['exceed_admin']);
}

function auth_is_primary(): bool {
    return !empty($_SESSION['is_primary']);
}

function auth_username(): string {
    return $_SESSION['admin_username'] ?? '';
}

function auth_login(string $username, string $password): bool {
    require_once __DIR__ . '/db.php';
    $admin = admin_find($username);
    if (!$admin) return false;
    if (!password_verify($password, $admin['password'])) return false;

    $_SESSION['exceed_admin']    = true;
    $_SESSION['admin_username']  = $admin['username'];
    $_SESSION['is_primary']      = (bool)$admin['is_primary'];
    return true;
}

function auth_logout(): void {
    session_destroy();
}

function auth_require(): void {
    if (!auth_check()) {
        header('Location: ' . admin_url(''));
        exit;
    }
}

function auth_require_primary(): void {
    auth_require();
    if (!auth_is_primary()) {
        header('Location: ' . admin_url('dashboard'));
        exit;
    }
}

function admin_url(string $page = 'dashboard'): string {
    return 'index.php' . ($page !== '' ? '?page=' . urlencode($page) : '');
}
