<?php
// ============================================================
// core/db.php  —  MySQL PDO connection + helper functions
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'exceed');
define('DB_USER', 'root');          // ← ganti sesuai server Anda
define('DB_PASS', '');              // ← ganti sesuai server Anda
define('DB_CHARSET', 'utf8mb4');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ---------- settings ----------

function settings_get_all(): array {
    $rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
    $out  = [];
    foreach ($rows as $r) $out[$r['key']] = $r['value'];
    return $out;
}

function settings_get(string $key, $default = ''): string {
    $st = db()->prepare('SELECT `value` FROM settings WHERE `key` = ?');
    $st->execute([$key]);
    $v = $st->fetchColumn();
    return $v !== false ? $v : $default;
}

function settings_set(string $key, $value): void {
    $st = db()->prepare('INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)');
    $st->execute([$key, $value]);
}

function settings_save(array $data): void {
    foreach ($data as $k => $v) settings_set($k, $v);
}

// ---------- roster ----------

function roster_all(): array {
    $players = db()->query('SELECT * FROM roster ORDER BY sort_order ASC')->fetchAll();
    foreach ($players as &$p) {
        $st = db()->prepare('SELECT title, year FROM player_achievements WHERE player_id = ?');
        $st->execute([$p['id']]);
        $p['achievements'] = $st->fetchAll();
    }
    return $players;
}

function roster_get(string $id): ?array {
    $st = db()->prepare('SELECT * FROM roster WHERE id = ?');
    $st->execute([$id]);
    $p = $st->fetch();
    if (!$p) return null;
    $st2 = db()->prepare('SELECT title, year FROM player_achievements WHERE player_id = ?');
    $st2->execute([$id]);
    $p['achievements'] = $st2->fetchAll();
    return $p;
}

function roster_insert(array $data, array $achievements = []): void {
    $id = uniqid();
    $maxOrder = db()->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM roster')->fetchColumn();
    $st = db()->prepare('INSERT INTO roster (id,ign,real_name,job,division,country,bio,photo,social_instagram,social_twitter,social_tiktok,social_twitch,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $st->execute([$id, $data['ign'], $data['real_name']??'', $data['job']??'player', $data['division']??'warfare', strtoupper($data['country']??'ID'), $data['bio']??'', $data['photo']??'', $data['social_instagram']??'', $data['social_twitter']??'', $data['social_tiktok']??'', $data['social_twitch']??'', $maxOrder]);
    _roster_save_achievements($id, $achievements);
}

function roster_update(string $id, array $data, array $achievements = []): void {
    $st = db()->prepare('UPDATE roster SET ign=?,real_name=?,job=?,division=?,country=?,bio=?,social_instagram=?,social_twitter=?,social_tiktok=?,social_twitch=? WHERE id=?');
    $st->execute([$data['ign'], $data['real_name']??'', $data['job']??'player', $data['division']??'warfare', strtoupper($data['country']??'ID'), $data['bio']??'', $data['social_instagram']??'', $data['social_twitter']??'', $data['social_tiktok']??'', $data['social_twitch']??'', $id]);
    if (isset($data['photo']) && $data['photo'] !== '') {
        db()->prepare('UPDATE roster SET photo=? WHERE id=?')->execute([$data['photo'], $id]);
    }
    _roster_save_achievements($id, $achievements);
}

function roster_delete(string $id): void {
    $p = roster_get($id);
    if ($p && !empty($p['photo'])) _delete_file($p['photo']);
    db()->prepare('DELETE FROM roster WHERE id=?')->execute([$id]);
}

function roster_update_order(array $orderedIds): void {
    $st = db()->prepare('UPDATE roster SET sort_order=? WHERE id=?');
    foreach ($orderedIds as $i => $id) $st->execute([$i, $id]);
}

function _roster_save_achievements(string $playerId, array $achievements): void {
    db()->prepare('DELETE FROM player_achievements WHERE player_id=?')->execute([$playerId]);
    $st = db()->prepare('INSERT INTO player_achievements (player_id,title,year) VALUES (?,?,?)');
    foreach ($achievements as $a) {
        if (!empty(trim($a['title']??'')))
            $st->execute([$playerId, trim($a['title']), trim($a['year']??'')]);
    }
}

// ---------- achievements ----------

function achievements_all(): array {
    return db()->query('SELECT * FROM achievements ORDER BY date DESC, created_at DESC')->fetchAll();
}

function achievement_get(string $id): ?array {
    $st = db()->prepare('SELECT * FROM achievements WHERE id=?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function achievement_insert(array $data): void {
    $id = uniqid();
    $st = db()->prepare('INSERT INTO achievements (id,title,tournament,placement,date,logo,description) VALUES (?,?,?,?,?,?,?)');
    $st->execute([$id, $data['title'], $data['tournament']??'', $data['placement']??'', $data['date']??null, $data['logo']??'', $data['description']??'']);
}

function achievement_update(string $id, array $data): void {
    $st = db()->prepare('UPDATE achievements SET title=?,tournament=?,placement=?,date=?,description=? WHERE id=?');
    $st->execute([$data['title'], $data['tournament']??'', $data['placement']??'', $data['date']??null, $data['description']??'', $id]);
    if (!empty($data['logo'])) {
        db()->prepare('UPDATE achievements SET logo=? WHERE id=?')->execute([$data['logo'], $id]);
    }
}

function achievement_delete(string $id): void {
    $a = achievement_get($id);
    if ($a && !empty($a['logo'])) _delete_file($a['logo']);
    db()->prepare('DELETE FROM achievements WHERE id=?')->execute([$id]);
}

// ---------- tournaments ----------

function tournaments_all(): array {
    return db()->query('SELECT * FROM tournaments ORDER BY date DESC, created_at DESC')->fetchAll();
}

function tournament_get(string $id): ?array {
    $st = db()->prepare('SELECT * FROM tournaments WHERE id=?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function tournament_insert(array $data): void {
    $id = uniqid();
    $st = db()->prepare('INSERT INTO tournaments (id,title,date,video) VALUES (?,?,?,?)');
    $st->execute([$id, $data['title'], $data['date']??null, $data['video']??'']);
}

function tournament_update(string $id, array $data): void {
    $sets = 'title=?, date=?';
    $params = [$data['title'], $data['date']??null];
    if (!empty($data['video'])) { $sets .= ', video=?'; $params[] = $data['video']; }
    $params[] = $id;
    db()->prepare("UPDATE tournaments SET $sets WHERE id=?")->execute($params);
}

function tournament_delete(string $id): void {
    $t = tournament_get($id);
    if ($t && !empty($t['video']) && !filter_var($t['video'], FILTER_VALIDATE_URL)) _delete_file($t['video']);
    db()->prepare('DELETE FROM tournaments WHERE id=?')->execute([$id]);
}

// ---------- news ----------

function news_all(): array {
    return db()->query('SELECT * FROM news ORDER BY date DESC, created_at DESC')->fetchAll();
}

function news_get(string $id): ?array {
    $st = db()->prepare('SELECT * FROM news WHERE id=?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function news_insert(array $data): void {
    $id = uniqid();
    $st = db()->prepare('INSERT INTO news (id,title,category,content,date,visible) VALUES (?,?,?,?,?,1)');
    $st->execute([$id, $data['title'], strtoupper($data['category']??'UPDATE'), $data['content']??'', $data['date']??date('Y-m-d')]);
}

function news_update(string $id, array $data): void {
    $st = db()->prepare('UPDATE news SET title=?,category=?,content=?,date=? WHERE id=?');
    $st->execute([$data['title'], strtoupper($data['category']??'UPDATE'), $data['content']??'', $data['date']??date('Y-m-d'), $id]);
}

function news_toggle(string $id): void {
    db()->prepare('UPDATE news SET visible = 1 - visible WHERE id=?')->execute([$id]);
}

function news_delete(string $id): void {
    db()->prepare('DELETE FROM news WHERE id=?')->execute([$id]);
}

// ---------- sponsors ----------

function sponsors_all(): array {
    return db()->query('SELECT * FROM sponsors ORDER BY created_at ASC')->fetchAll();
}

function sponsor_get(string $id): ?array {
    $st = db()->prepare('SELECT * FROM sponsors WHERE id=?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function sponsor_insert(array $data): void {
    $id = uniqid();
    $st = db()->prepare('INSERT INTO sponsors (id,name,logo,url) VALUES (?,?,?,?)');
    $st->execute([$id, $data['name'], $data['logo']??'', $data['url']??'']);
}

function sponsor_update(string $id, array $data): void {
    $sets = 'name=?, url=?';
    $params = [$data['name'], $data['url']??''];
    if (!empty($data['logo'])) { $sets .= ', logo=?'; $params[] = $data['logo']; }
    $params[] = $id;
    db()->prepare("UPDATE sponsors SET $sets WHERE id=?")->execute($params);
}

function sponsor_delete(string $id): void {
    $s = sponsor_get($id);
    if ($s && !empty($s['logo'])) _delete_file($s['logo']);
    db()->prepare('DELETE FROM sponsors WHERE id=?')->execute([$id]);
}

// ---------- admins ----------

function admins_all(): array {
    return db()->query('SELECT id,username,is_primary,created_at FROM admins ORDER BY is_primary DESC, created_at ASC')->fetchAll();
}

function admin_find(string $username): ?array {
    $st = db()->prepare('SELECT * FROM admins WHERE username=?');
    $st->execute([$username]);
    return $st->fetch() ?: null;
}

function admin_insert(string $username, string $password): bool {
    if (admin_find($username)) return false;
    $st = db()->prepare('INSERT INTO admins (username,password,is_primary) VALUES (?,?,0)');
    $st->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    return true;
}

function admin_update_password(string $username, string $newPassword): void {
    $st = db()->prepare('UPDATE admins SET password=? WHERE username=?');
    $st->execute([password_hash($newPassword, PASSWORD_DEFAULT), $username]);
}

function admin_delete(string $username): void {
    db()->prepare('DELETE FROM admins WHERE username=? AND is_primary=0')->execute([$username]);
}

// ---------- helpers ----------

function _delete_file(string $relativePath): void {
    $full = dirname(__DIR__) . '/' . ltrim($relativePath, '/');
    if (file_exists($full)) @unlink($full);
}

function upload_file(array $fileInput, string $dest_dir, string $prefix, array $allowed_ext): string {
    if (empty($fileInput['name'])) return '';
    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext)) return '';
    $fn   = $prefix . uniqid() . '.' . $ext;
    $dest = dirname(__DIR__) . '/assets/uploads/' . trim($dest_dir, '/') . '/' . $fn;
    @mkdir(dirname($dest), 0755, true);
    if (move_uploaded_file($fileInput['tmp_name'], $dest))
        return 'assets/uploads/' . trim($dest_dir, '/') . '/' . $fn;
    return '';
}

function youtube_embed(string $url): string {
    if (preg_match('/youtube\.com\/watch\?v=([^\&\?]+)/', $url, $m))
        return 'https://www.youtube.com/embed/' . $m[1];
    if (preg_match('/youtu\.be\/([^\?\&]+)/', $url, $m))
        return 'https://www.youtube.com/embed/' . $m[1];
    return $url;
}
