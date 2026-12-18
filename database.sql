CREATE DATABASE IF NOT EXISTS perpustakaan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  edisi INT NOT NULL DEFAULT 1,
  stok INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS pengguna (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO buku (judul, penulis, edisi, stok)
SELECT 'Laskar Pelangi', 'Andrea Hirata', 1, 5
WHERE NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Laskar Pelangi' AND penulis = 'Andrea Hirata');

INSERT INTO buku (judul, penulis, edisi, stok)
SELECT 'Bumi Manusia', 'Pramoedya Ananta Toer', 1, 3
WHERE NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Bumi Manusia' AND penulis = 'Pramoedya Ananta Toer');
