# EXCEED Esports — Refactored Project Structure

## Setup

### 1. Database
```bash
mysql -u root -p < schema.sql
```
Edit kredensial DB di `core/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'exceed');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
```

### 2. Default Admin
- Username: `admin`
- Password: `astaga123`
- Ganti password segera setelah login pertama!

---

## Struktur File

```
exceed/
├── schema.sql                    ← Import ke MySQL (jalankan sekali)
│
├── core/
│   ├── db.php                    ← Koneksi PDO + semua fungsi database
│   └── auth.php                  ← Session, login, logout, helper auth
│
├── admin/
│   ├── index.php                 ← Router utama admin panel
│   │
│   ├── pages/                    ← Action handlers (POST/GET processing)
│   │   ├── login.php             ← Template halaman login
│   │   ├── layout.php            ← Shell HTML + sidebar
│   │   ├── dashboard.php         ← Data untuk dashboard
│   │   ├── roster.php            ← CRUD roster (add/edit/delete player)
│   │   ├── achievements.php      ← CRUD achievements tim
│   │   ├── tournaments.php       ← CRUD tournament highlights
│   │   ├── news.php              ← CRUD news & toggle visibility
│   │   ├── sponsors.php          ← CRUD sponsors
│   │   ├── admins.php            ← Manajemen admin user
│   │   └── settings.php          ← Pengaturan situs + ganti password
│   │
│   │   └── views/                ← Pure HTML/PHP view templates
│   │       ├── dashboard.php
│   │       ├── roster.php
│   │       ├── achievements.php
│   │       ├── tournaments.php
│   │       ├── news.php
│   │       ├── sponsors.php
│   │       ├── admins.php
│   │       └── settings.php
│   │
│   └── assets/
│       ├── css/
│       │   └── admin.css         ← Styling admin panel
│       └── js/
│           ├── admin.js          ← JS admin panel (roster AJAX, drag-drop, modals)
│           └── main.js           ← JS frontend publik
│
└── assets/
    ├── logo.png
    └── uploads/
        ├── players/              ← Foto player
        ├── sponsors/             ← Logo sponsor
        ├── tournaments/          ← Logo/gambar achievement
        └── videos/               ← Video highlight
```

---

## Arsitektur

### Alur Request Admin
```
Browser → admin/index.php
           ├── core/db.php      (koneksi + helper DB)
           ├── core/auth.php    (cek session)
           ├── pages/{page}.php (proses POST/GET, redirect jika perlu)
           └── pages/layout.php → pages/views/{page}.php (render HTML)
```

### Pemisahan Tanggung Jawab

| File | Fungsi |
|------|--------|
| `core/db.php` | MySQL PDO + semua fungsi CRUD |
| `core/auth.php` | Login, logout, session check |
| `admin/pages/*.php` | Action handler — proses form, redirect |
| `admin/pages/views/*.php` | Template HTML murni |
| `admin/assets/js/admin.js` | Semua JavaScript admin (tidak ada inline JS) |
| `admin/assets/css/admin.css` | Semua CSS admin |

### Perbedaan dari Versi Lama

| Versi Lama (JSON) | Versi Baru (MySQL) |
|-------------------|--------------------|
| 1 file `index.php` ~1100 baris | Banyak file kecil, terstruktur |
| Data di file JSON | Data di MySQL dengan relasi |
| PHP, HTML, JS, CSS campur | Dipisah per layer |
| Tidak ada foreign key | `player_achievements` → `roster` (CASCADE DELETE) |
| `uniqid()` sebagai ID | `VARCHAR(20)` konsisten |

---

## Migrasi Data dari JSON

Jalankan script migrasi ini sekali untuk pindahkan data lama:

```php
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
```
