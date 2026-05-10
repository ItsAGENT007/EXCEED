-- ============================================================
-- EXCEED Esports — Database Schema
-- Engine: MySQL 5.7+ / MariaDB 10.3+
-- Run: mysql -u root -p exceed < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS exceed CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exceed;

-- ============================================================
-- ADMINS
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(80)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    is_primary  TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default primary admin: password = astaga123
INSERT INTO admins (username, password, is_primary) VALUES
('admin', '$2y$10$pFGL6UzlM183cItv4D1Lz.xA5UbdBwX7UoHJHcaGUQBG2WyRnk8De', 1);

-- ============================================================
-- SETTINGS  (single-row key/value)
-- ============================================================
CREATE TABLE IF NOT EXISTS settings (
    `key`   VARCHAR(80)  NOT NULL PRIMARY KEY,
    `value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO settings (`key`, `value`) VALUES
('site_name',        'EXCEED'),
('slogan',           'Excellence Redefined'),
('game',             'Delta Force'),
('founded',          '2026'),
('description',      'Excellence Redefined merepresentasikan standar baru dalam dedikasi, disiplin, dan ambisi.'),
('discord_url',      'https://discord.gg/gXGgqgvND'),
('discord_visible',  '1'),
('social_twitter',   ''),
('social_instagram', 'https://instagram.com/exceed.df'),
('social_youtube',   'https://youtube.com'),
('social_tiktok',    'https://tiktok.com/@exceed.df'),
('social_twitch',    ''),
('marquee_text',     'EXCELLENCE REDEFINED · EXCEED ·'),
('email',            'test@test.com'),
('contact_phone',    ''),
('topup_url',        ''),
('show_tournaments', '1'),
('show_topup',       '0'),
('show_sponsors',    '1');

-- ============================================================
-- ROSTER
-- ============================================================
CREATE TABLE IF NOT EXISTS roster (
    id                VARCHAR(20)  NOT NULL PRIMARY KEY,
    ign               VARCHAR(80)  NOT NULL,
    real_name         VARCHAR(120) DEFAULT '',
    job               VARCHAR(30)  NOT NULL DEFAULT 'player',
    division          VARCHAR(30)  NOT NULL DEFAULT 'warfare',
    country           VARCHAR(4)   DEFAULT 'ID',
    bio               TEXT,
    photo             VARCHAR(255) DEFAULT '',
    social_instagram  VARCHAR(255) DEFAULT '',
    social_twitter    VARCHAR(255) DEFAULT '',
    social_tiktok     VARCHAR(255) DEFAULT '',
    social_twitch     VARCHAR(255) DEFAULT '',
    sort_order        INT UNSIGNED NOT NULL DEFAULT 0,
    created_at        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- PLAYER ACHIEVEMENTS (personal, per player)
-- ============================================================
CREATE TABLE IF NOT EXISTS player_achievements (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    player_id   VARCHAR(20)  NOT NULL,
    title       VARCHAR(255) NOT NULL,
    year        VARCHAR(10)  DEFAULT '',
    FOREIGN KEY (player_id) REFERENCES roster(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TEAM ACHIEVEMENTS
-- ============================================================
CREATE TABLE IF NOT EXISTS achievements (
    id          VARCHAR(20)  NOT NULL PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    tournament  VARCHAR(255) DEFAULT '',
    placement   VARCHAR(80)  DEFAULT '',
    date        DATE,
    logo        VARCHAR(255) DEFAULT '',
    description TEXT,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TOURNAMENT HIGHLIGHTS
-- ============================================================
CREATE TABLE IF NOT EXISTS tournaments (
    id          VARCHAR(20)  NOT NULL PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    date        DATE,
    video       VARCHAR(500) DEFAULT '',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- NEWS
-- ============================================================
CREATE TABLE IF NOT EXISTS news (
    id          VARCHAR(20)  NOT NULL PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    category    VARCHAR(50)  NOT NULL DEFAULT 'UPDATE',
    content     TEXT,
    date        DATE,
    visible     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SPONSORS
-- ============================================================
CREATE TABLE IF NOT EXISTS sponsors (
    id          VARCHAR(20)  NOT NULL PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    logo        VARCHAR(255) DEFAULT '',
    url         VARCHAR(255) DEFAULT '',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
