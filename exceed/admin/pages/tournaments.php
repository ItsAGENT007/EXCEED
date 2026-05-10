<?php
// ============================================================
// admin/pages/tournaments.php  —  Tournament highlights actions
// ============================================================
auth_require();

if (isset($_POST['add_tournament'])) {
    $video = upload_file($_FILES['tournament_video_file'] ?? [], 'videos', 'video_', ['mp4','webm','ogg']);
    if (!$video && !empty($_POST['tournament_video_url']))
        $video = youtube_embed(trim($_POST['tournament_video_url']));
    tournament_insert([
        'title' => trim($_POST['tournament_title'] ?? ''),
        'date'  => trim($_POST['tournament_date'] ?? '') ?: null,
        'video' => $video,
    ]);
    header('Location: ' . admin_url('tournaments')); exit;
}

if (isset($_POST['edit_tournament'])) {
    $id    = $_POST['tournament_id'] ?? '';
    $video = upload_file($_FILES['edit_tournament_video'] ?? [], 'videos', 'video_', ['mp4','webm','ogg']);
    if (!$video && !empty($_POST['tournament_video_url']))
        $video = youtube_embed(trim($_POST['tournament_video_url']));
    if ($video) {
        $old = tournament_get($id);
        if ($old && $old['video'] && !filter_var($old['video'], FILTER_VALIDATE_URL)) _delete_file($old['video']);
    }
    tournament_update($id, [
        'title' => trim($_POST['tournament_title'] ?? ''),
        'date'  => trim($_POST['tournament_date'] ?? '') ?: null,
        'video' => $video,
    ]);
    header('Location: ' . admin_url('tournaments')); exit;
}

if (isset($_GET['del_tournament'])) {
    tournament_delete($_GET['del_tournament']);
    header('Location: ' . admin_url('tournaments')); exit;
}

$tournaments = tournaments_all();
