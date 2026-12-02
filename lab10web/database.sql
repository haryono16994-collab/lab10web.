CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori_id INT NULL,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    tag VARCHAR(100) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE SET NULL
);

INSERT IGNORE INTO kategori (id, nama) VALUES (1,'Teknologi'),(2,'Pendidikan'),(3,'Umum');
INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Belajar PHP OOP', 1, 'publish', 'php,oop', 'Class adalah cetak biru dari object.'),
('Routing dengan .htaccess', 1, 'draft', 'apache,routing', 'Front controller menerima semua request.');
