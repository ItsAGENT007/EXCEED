<?php
// migrate.php — jalankan sekali, lalu hapus!
require_once 'core/db.php';

// Baca JSON lama
$roster = json_decode(file_get_contents('data/roster.json'), true) ?? [];
foreach ($roster as $p) {
    $id = $p['id'];
    $st = db()->prepare('INSERT IGNORE INTO roster (id,ign,real_name,job,division,country,bio,photo,social_instagram,social_twitter,social_tiktok,social_twitch,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $st->execute([$id, $p['ign'], $p['real_name']??'', $p['job']??'player', $p['division']??'warfare', $p['country']??'ID', $p['bio']??'', $p['photo']??'', $p['social_instagram']??'', $p['social_twitter']??'', $p['social_tiktok']??'', $p['social_twitch']??'', $p['order']??0]);
    foreach ($p['achievements'] ?? [] as $a) {
        $st2 = db()->prepare('INSERT INTO player_achievements (player_id,title,year) VALUES (?,?,?)');
        $st2->execute([$id, $a['title'], $a['year']??'']);
    }
}

$settings = json_decode(file_get_contents('data/settings.json'), true) ?? [];
foreach ($settings as $k => $v) {
    if (!is_array($v)) settings_set($k, (string)$v);
}

$sponsors = json_decode(file_get_contents('data/sponsors.json'), true) ?? [];
foreach ($sponsors as $s) {
    sponsor_insert(['name' => $s['name'], 'logo' => $s['logo'], 'url' => $s['url']??'']);
}

echo "Migrasi selesai!";