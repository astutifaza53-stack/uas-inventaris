-- Project UAS: Inventaris Barang
-- Import: mysql -u root -p < database.sql   (atau lewat phpMyAdmin > Import)
-- Untuk mengulang dari awal, jalankan dulu: DROP DATABASE uas_inventaris;

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS uas_inventaris
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE uas_inventaris;

-- ---------------------------------------------------------------------------
-- Struktur tabel
-- ---------------------------------------------------------------------------

CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kategori (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kategori_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE barang (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kategori_id INT UNSIGNED NOT NULL,
    created_by INT UNSIGNED NULL,
    kode VARCHAR(20) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    status ENUM('tersedia', 'dipinjam', 'perbaikan') NOT NULL DEFAULT 'tersedia',
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    harga BIGINT UNSIGNED NOT NULL DEFAULT 0,
    lokasi VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_barang_kode (kode),
    KEY idx_barang_nama (nama),
    KEY idx_barang_status (status),
    KEY idx_barang_stok (stok),
    KEY idx_barang_harga (harga),
    KEY idx_barang_created_at (created_at),
    KEY idx_barang_kategori (kategori_id),
    KEY idx_barang_created_by (created_by),
    CONSTRAINT fk_barang_kategori FOREIGN KEY (kategori_id) REFERENCES kategori (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_barang_user FOREIGN KEY (created_by) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Data awal
-- ---------------------------------------------------------------------------

-- Akun uji coba (ganti sebelum dipakai di luar development):
--   admin@uas.test / Admin123!
--   user@uas.test  / User123!
INSERT INTO users (id, nama, email, password, role) VALUES
    (1, 'Administrator', 'admin@uas.test', '$2y$10$PHkzF8QZItUFwdTD8sa99eftHrxlqTLz/HUSwqj8ZDaj1gIg0bv6G', 'admin'),
    (2, 'Pengguna Demo', 'user@uas.test', '$2y$10$eO3ZK1zTagatar5NXyU0Ke.bk2vYyfJDPU7TLDov7wSUrbTQUasWq', 'user');

INSERT INTO kategori (id, nama) VALUES
    (1, 'Elektronik'),
    (2, 'Furnitur'),
    (3, 'Alat Tulis'),
    (4, 'Peralatan Lab'),
    (5, 'Olahraga');

INSERT INTO barang (kategori_id, created_by, kode, nama, status, stok, harga, lokasi, deskripsi, created_at) VALUES
    (1, 1, 'ELK-001', 'Laptop 14 inci', 'tersedia', 12, 8500000, 'Ruang IT', 'Laptop untuk kegiatan praktikum pemrograman.', '2026-09-01 08:00:00'),
    (1, 1, 'ELK-002', 'Proyektor LCD', 'dipinjam', 4, 6200000, 'Ruang Multimedia', 'Dilengkapi kabel HDMI dan remote.', '2026-09-02 09:15:00'),
    (1, 1, 'ELK-003', 'Printer Laser', 'perbaikan', 2, 3100000, 'Ruang Administrasi', 'Roller penarik kertas sedang diganti.', '2026-09-03 10:30:00'),
    (1, 1, 'ELK-004', 'Monitor 24 inci', 'tersedia', 20, 1950000, 'Lab Komputer 1', 'Resolusi Full HD.', '2026-09-05 08:45:00'),
    (1, 1, 'ELK-005', 'Keyboard USB', 'tersedia', 35, 125000, 'Lab Komputer 1', NULL, '2026-09-06 13:00:00'),
    (1, 1, 'ELK-006', 'Router WiFi', 'tersedia', 6, 750000, 'Ruang IT', 'Dual band 2,4 GHz dan 5 GHz.', '2026-09-08 11:20:00'),
    (2, 1, 'FRN-001', 'Meja Kerja', 'tersedia', 15, 1200000, 'Gudang A', 'Ukuran 120 x 60 cm.', '2026-09-10 08:10:00'),
    (2, 1, 'FRN-002', 'Kursi Lipat', 'dipinjam', 80, 175000, 'Gudang A', 'Dipinjam untuk acara seminar.', '2026-09-11 14:25:00'),
    (2, 1, 'FRN-003', 'Lemari Arsip', 'tersedia', 5, 2300000, 'Ruang Administrasi', 'Empat laci dengan kunci.', '2026-09-12 09:40:00'),
    (2, 1, 'FRN-004', 'Rak Buku', 'tersedia', 8, 950000, 'Perpustakaan', NULL, '2026-09-15 10:05:00'),
    (2, 1, 'FRN-005', 'Papan Tulis Putih', 'perbaikan', 3, 650000, 'Gudang B', 'Kaki penyangga perlu dilas ulang.', '2026-09-16 15:30:00'),
    (3, 1, 'ATK-001', 'Spidol Papan Tulis', 'tersedia', 120, 9500, 'Ruang Administrasi', 'Warna hitam, dapat diisi ulang.', '2026-09-18 08:00:00'),
    (3, 1, 'ATK-002', 'Kertas A4 80 gsm', 'tersedia', 60, 58000, 'Ruang Administrasi', 'Satuan rim, isi 500 lembar.', '2026-09-19 08:30:00'),
    (3, 1, 'ATK-003', 'Stapler Besar', 'tersedia', 7, 145000, 'Ruang Administrasi', NULL, '2026-09-20 09:00:00'),
    (3, 1, 'ATK-004', 'Tinta Printer Hitam', 'tersedia', 0, 95000, 'Ruang IT', 'Stok habis, menunggu pengadaan.', '2026-09-22 10:45:00'),
    (4, 1, 'LAB-001', 'Mikroskop Binokuler', 'tersedia', 10, 4750000, 'Lab Biologi', 'Perbesaran hingga 1000 kali.', '2026-09-24 08:20:00'),
    (4, 1, 'LAB-002', 'Gelas Ukur 100 ml', 'tersedia', 45, 65000, 'Lab Kimia', 'Bahan kaca borosilikat.', '2026-09-25 09:35:00'),
    (4, 1, 'LAB-003', 'Multimeter Digital', 'dipinjam', 14, 210000, 'Lab Fisika', 'Dipakai kelompok praktikum listrik.', '2026-09-26 13:10:00'),
    (4, 1, 'LAB-004', 'Timbangan Digital', 'perbaikan', 2, 1350000, 'Lab Kimia', 'Menunggu kalibrasi ulang.', '2026-09-29 11:00:00'),
    (4, 1, 'LAB-005', 'Solder Listrik', 'tersedia', 18, 85000, 'Lab Fisika', NULL, '2026-10-01 14:00:00'),
    (5, 1, 'OLR-001', 'Bola Basket', 'tersedia', 9, 320000, 'Gudang Olahraga', 'Ukuran 7.', '2026-10-03 07:45:00'),
    (5, 1, 'OLR-002', 'Bola Voli', 'dipinjam', 6, 275000, 'Gudang Olahraga', 'Dipinjam UKM voli.', '2026-10-04 07:50:00'),
    (5, 1, 'OLR-003', 'Raket Bulu Tangkis', 'tersedia', 16, 230000, 'Gudang Olahraga', NULL, '2026-10-06 08:15:00'),
    (5, 1, 'OLR-004', 'Matras Senam', 'tersedia', 11, 540000, 'Gudang Olahraga', 'Tebal 5 cm.', '2026-10-08 09:25:00');
