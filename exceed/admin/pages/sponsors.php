<?php
// ============================================================
// admin/pages/sponsors.php  —  Sponsors actions
// ============================================================
auth_require();

if (isset($_POST['add_sponsor'])) {
    $logo = upload_file($_FILES['sponsor_logo'] ?? [], 'sponsors', 'sponsor_', ['jpg','jpeg','png','gif','webp','svg']);
    if (!$logo) { $msg = 'Logo wajib diupload.'; $msgType = 'error'; }
    else {
        sponsor_insert(['name' => trim($_POST['sponsor_name'] ?? ''), 'logo' => $logo, 'url' => trim($_POST['sponsor_url'] ?? '')]);
        header('Location: ' . admin_url('sponsors')); exit;
    }
}

if (isset($_POST['edit_sponsor'])) {
    $id   = $_POST['sponsor_id'] ?? '';
    $logo = upload_file($_FILES['edit_sponsor_logo'] ?? [], 'sponsors', 'sponsor_', ['jpg','jpeg','png','gif','webp','svg']);
    if ($logo) { $old = sponsor_get($id); if ($old && $old['logo']) _delete_file($old['logo']); }
    sponsor_update($id, ['name' => trim($_POST['sponsor_name'] ?? ''), 'logo' => $logo, 'url' => trim($_POST['sponsor_url'] ?? '')]);
    header('Location: ' . admin_url('sponsors')); exit;
}

if (isset($_GET['del_sponsor'])) {
    sponsor_delete($_GET['del_sponsor']);
    header('Location: ' . admin_url('sponsors')); exit;
}

$sponsors = sponsors_all();
