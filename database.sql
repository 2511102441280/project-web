-- Database: Sistem Manajemen Inventaris Barang
CREATE DATABASE IF NOT EXISTS db_inventaris
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_inventaris;

-- Hapus tabel lama (urutan terbalik karena ada foreign key)
DROP TABLE IF EXISTS transaksi_stok;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

-- Struktur tabel (yang dirujuk dibuat lebih dulu)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    nama VARCHAR(150) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    satuan VARCHAR(20) NOT NULL DEFAULT 'pcs',
    harga INT NOT NULL DEFAULT 0,
    foto VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_barang_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE transaksi_stok (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barang_id INT NOT NULL,
    user_id INT NOT NULL,
    jenis ENUM('masuk','keluar') NOT NULL,
    jumlah INT NOT NULL,
    keterangan VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_trx_barang FOREIGN KEY (barang_id)
        REFERENCES barang(id) ON DELETE CASCADE,
    CONSTRAINT fk_trx_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data contoh
INSERT INTO kategori (nama) VALUES
('Alat Tulis'),
('Elektronik'),
('Perabot');

INSERT INTO barang (kategori_id, nama, stok, satuan, harga) VALUES
(1, 'Pulpen Hitam', 120, 'pcs', 3000),
(1, 'Buku Tulis A5', 4, 'pcs', 7500),
(2, 'Mouse Wireless', 15, 'unit', 85000),
(2, 'Kabel HDMI 2m', 0, 'pcs', 45000),
(3, 'Kursi Kantor', 8, 'unit', 450000);