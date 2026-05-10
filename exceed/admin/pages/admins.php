<?php
// ============================================================
// admin/pages/admins.php  —  Admin user management
// ============================================================
auth_require_primary();

if (isset($_POST['add_admin'])) {
    $username = trim($_POST['new_admin_username'] ?? '');
    $password = $_POST['new_admin_password'] ?? '';
    if ($username && strlen($password) >= 6) {
        if (admin_insert($username, $password)) { $msg = 'Admin baru ditambahkan.'; $msgType = 'success'; }
        else { $msg = 'Username sudah ada.'; $msgType = 'error'; }
    } else { $msg = 'Username wajib diisi dan password minimal 6 karakter.'; $msgType = 'error'; }
}

if (isset($_POST['reset_admin_password'])) {
    $username    = $_POST['reset_username'] ?? '';
    $newPassword = $_POST['reset_password'] ?? '';
    if ($username && strlen($newPassword) >= 6) {
        admin_update_password($username, $newPassword);
        $msg = "Password untuk $username berhasil direset."; $msgType = 'success';
    } else { $msg = 'Password minimal 6 karakter.'; $msgType = 'error'; }
}

if (isset($_GET['del_admin'])) {
    admin_delete($_GET['del_admin']);
    header('Location: ' . admin_url('admins')); exit;
}

$admins = admins_all();
