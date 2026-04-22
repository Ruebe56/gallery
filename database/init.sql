-- IqbalMedia Photography Portfolio
-- Run: import this file via phpMyAdmin

DROP DATABASE IF EXISTS iqbalmedia;
CREATE DATABASE iqbalmedia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE iqbalmedia;

-- ─── Admin ───────────────────────────────────────────────────────────────────
CREATE TABLE admin (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── Categories ──────────────────────────────────────────────────────────────
CREATE TABLE categories (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    name              VARCHAR(100) NOT NULL,
    slug              VARCHAR(100) UNIQUE NOT NULL,
    cover_imgur_url   VARCHAR(500) DEFAULT NULL,
    cover_delete_hash VARCHAR(100) DEFAULT NULL,
    sort_order        INT DEFAULT 0,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── Photos ──────────────────────────────────────────────────────────────────
CREATE TABLE photos (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    category_id       INT NOT NULL,
    title             VARCHAR(200) DEFAULT NULL,
    caption           TEXT DEFAULT NULL,
    imgur_url         VARCHAR(500) NOT NULL,
    imgur_delete_hash VARCHAR(100) NOT NULL,
    is_featured       TINYINT(1) DEFAULT 0,
    sort_order        INT DEFAULT 0,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- ─── Site Settings ───────────────────────────────────────────────────────────
CREATE TABLE site_settings (
    `key`   VARCHAR(100) PRIMARY KEY,
    `value` TEXT DEFAULT NULL
);

-- ─── Seed: Admin (password: admin123) ────────────────────────────────────────
-- Generate your own hash by running admin/setup.php then deleting it
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ─── Seed: Site Settings ─────────────────────────────────────────────────────
INSERT INTO site_settings (`key`, `value`) VALUES
('photographer_name', 'IqbalMedia'),
('tagline',           'Capturing Moments That Last Forever'),
('bio',               'Professional photographer specializing in weddings, events, and scenery photography. Every photo tells a story.'),
('whatsapp',          '601XXXXXXXX'),
('instagram',         ''),
('hero_imgur_url',    ''),
('hero_delete_hash',  '');

-- ─── Seed: Default Categories ────────────────────────────────────────────────
INSERT INTO categories (name, slug, sort_order) VALUES
('Wedding',   'wedding',  1),
('Events',    'events',   2),
('Scenery',   'scenery',  3),
('Portrait',  'portrait', 4);
