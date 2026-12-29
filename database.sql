-- Database Aplikasi Perpustakaan Sederhana
CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan;

DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','anggota') NOT NULL DEFAULT 'anggota',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  tahun SMALLINT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  sampul VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_buku_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  buku_id INT NOT NULL,
  tgl_pinjam DATE NOT NULL,
  tgl_kembali DATE DEFAULT NULL,
  status ENUM('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam',
  CONSTRAINT fk_pinjam_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pinjam_buku FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Akun demo: admin / admin123 dan anggota1 / anggota123
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$kO7JN4fZ4eMErmYF5HQKRulOvMDJ/UHnNbVaEjFxEqLefzAa80Xiy', 'admin'),
('Anggota Demo', 'anggota1', '$2y$10$p6qVksL4uvZ5Mh4WAMsbtO2.Ly/LyshEPjLkTYBuldikQpuSLmNHu', 'anggota');

INSERT INTO kategori (nama_kategori) VALUES ('Pemrograman'), ('Basis Data'), ('Jaringan'), ('Novel');

INSERT INTO buku (kategori_id, judul, penulis, tahun, stok) VALUES
(1, 'Belajar PHP dan MySQL', 'Budi Raharjo', 2021, 5),
(1, 'Dasar-Dasar HTML dan CSS', 'Andi Prasetyo', 2020, 3),
(2, 'Desain Basis Data Relasional', 'Siti Aminah', 2019, 2),
(3, 'Pengantar Jaringan Komputer', 'Rudi Hartono', 2018, 4),
(4, 'Laskar Pelangi', 'Andrea Hirata', 2005, 3),
(4, 'Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 2);
