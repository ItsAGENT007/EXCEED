<?php
// ============================================================
// admin/pages/news.php  —  News actions
// ============================================================
auth_require();

if (isset($_POST['add_news'])) {
    news_insert([
        'title'    => trim($_POST['news_title'] ?? ''),
        'category' => trim($_POST['news_category'] ?? 'UPDATE'),
        'content'  => trim($_POST['news_content'] ?? ''),
        'date'     => trim($_POST['news_date'] ?? date('Y-m-d')),
    ]);
    header('Location: ' . admin_url('news')); exit;
}

if (isset($_POST['edit_news'])) {
    news_update($_POST['news_id'] ?? '', [
        'title'    => trim($_POST['news_title'] ?? ''),
        'category' => trim($_POST['news_category'] ?? 'UPDATE'),
        'content'  => trim($_POST['news_content'] ?? ''),
        'date'     => trim($_POST['news_date'] ?? date('Y-m-d')),
    ]);
    header('Location: ' . admin_url('news')); exit;
}

if (isset($_GET['toggle_news'])) {
    news_toggle($_GET['toggle_news']);
    header('Location: ' . admin_url('news')); exit;
}

if (isset($_GET['del_news'])) {
    news_delete($_GET['del_news']);
    header('Location: ' . admin_url('news')); exit;
}

$news = news_all();
