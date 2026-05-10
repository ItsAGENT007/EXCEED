<?php
// ============================================================
// admin/pages/roster.php  —  Roster actions handler
// ============================================================
auth_require();

// ADD PLAYER
if (isset($_POST['add_player'])) {
    $photo = upload_file($_FILES['player_photo'] ?? [], 'players', 'player_', ['jpg','jpeg','png','gif','webp']);
    $achRaw = array_filter(array_map('trim', explode("\n", $_POST['player_achievements'] ?? '')));
    $ach = [];
    foreach ($achRaw as $line) {
        $parts = explode('|', $line, 2);
        $ach[] = ['title' => trim($parts[0]), 'year' => trim($parts[1] ?? '')];
    }
    roster_insert([
        'ign'              => trim($_POST['player_ign'] ?? ''),
        'real_name'        => trim($_POST['player_realname'] ?? ''),
        'job'              => trim($_POST['player_job'] ?? 'player'),
        'division'         => trim($_POST['player_division'] ?? 'warfare'),
        'country'          => strtoupper(trim($_POST['player_country'] ?? 'ID')),
        'bio'              => trim($_POST['player_bio'] ?? ''),
        'photo'            => $photo,
        'social_instagram' => trim($_POST['player_instagram'] ?? ''),
        'social_twitter'   => trim($_POST['player_twitter'] ?? ''),
        'social_tiktok'    => trim($_POST['player_tiktok'] ?? ''),
        'social_twitch'    => trim($_POST['player_twitch'] ?? ''),
    ], $ach);
    header('Location: ' . admin_url('roster')); exit;
}

// EDIT PLAYER
if (isset($_POST['edit_player'])) {
    $id = $_POST['player_id'] ?? '';
    $photo = upload_file($_FILES['player_photo'] ?? [], 'players', 'player_', ['jpg','jpeg','png','gif','webp']);
    if ($photo) {
        $old = roster_get($id);
        if ($old && !empty($old['photo'])) _delete_file($old['photo']);
    }
    $achRaw = array_filter(array_map('trim', explode("\n", $_POST['player_achievements'] ?? '')));
    $ach = [];
    foreach ($achRaw as $line) {
        $parts = explode('|', $line, 2);
        $ach[] = ['title' => trim($parts[0]), 'year' => trim($parts[1] ?? '')];
    }
    roster_update($id, [
        'ign'              => trim($_POST['player_ign'] ?? ''),
        'real_name'        => trim($_POST['player_realname'] ?? ''),
        'job'              => trim($_POST['player_job'] ?? 'player'),
        'division'         => trim($_POST['player_division'] ?? 'warfare'),
        'country'          => strtoupper(trim($_POST['player_country'] ?? 'ID')),
        'bio'              => trim($_POST['player_bio'] ?? ''),
        'photo'            => $photo,
        'social_instagram' => trim($_POST['player_instagram'] ?? ''),
        'social_twitter'   => trim($_POST['player_twitter'] ?? ''),
        'social_tiktok'    => trim($_POST['player_tiktok'] ?? ''),
        'social_twitch'    => trim($_POST['player_twitch'] ?? ''),
    ], $ach);
    header('Location: ' . admin_url('roster')); exit;
}

// DELETE SINGLE
if (isset($_GET['del_player'])) {
    roster_delete($_GET['del_player']);
    header('Location: ' . admin_url('roster')); exit;
}

// Data for view
$roster = roster_all();
$totalPlayers = count($roster);
