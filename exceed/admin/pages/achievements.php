<?php
// ============================================================
// admin/pages/achievements.php  —  Achievements actions
// ============================================================
auth_require();

if (isset($_POST['add_achievement'])) {
    $logo = upload_file($_FILES['ach_logo'] ?? [], 'tournaments', 'ach_', ['jpg','jpeg','png','gif','webp','svg']);
    achievement_insert([
        'title'       => trim($_POST['ach_title'] ?? ''),
        'tournament'  => trim($_POST['ach_tournament'] ?? ''),
        'placement'   => trim($_POST['ach_placement'] ?? ''),
        'date'        => trim($_POST['ach_date'] ?? '') ?: null,
        'logo'        => $logo,
        'description' => trim($_POST['ach_description'] ?? ''),
    ]);
    header('Location: ' . admin_url('achievements')); exit;
}

if (isset($_POST['edit_achievement'])) {
    $id   = $_POST['achievement_id'] ?? '';
    $logo = upload_file($_FILES['edit_ach_logo'] ?? [], 'tournaments', 'ach_', ['jpg','jpeg','png','gif','webp','svg']);
    if ($logo) { $old = achievement_get($id); if ($old && $old['logo']) _delete_file($old['logo']); }
    achievement_update($id, [
        'title'       => trim($_POST['ach_title'] ?? ''),
        'tournament'  => trim($_POST['ach_tournament'] ?? ''),
        'placement'   => trim($_POST['ach_placement'] ?? ''),
        'date'        => trim($_POST['ach_date'] ?? '') ?: null,
        'logo'        => $logo,
        'description' => trim($_POST['ach_description'] ?? ''),
    ]);
    header('Location: ' . admin_url('achievements')); exit;
}

if (isset($_GET['del_ach'])) {
    achievement_delete($_GET['del_ach']);
    header('Location: ' . admin_url('achievements')); exit;
}

$achievements = achievements_all();
