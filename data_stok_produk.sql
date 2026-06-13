CREATE DATABASE IF NOT EXISTS data_stok_produk;
USE data_stok_produk;

CREATE TABLE IF NOT EXISTS user (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

INSERT INTO user (username, password) VALUES ('admin', 'admin123')
ON DUPLICATE KEY UPDATE password = 'admin123';

CREATE TABLE IF NOT EXISTS produk (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  kategori   VARCHAR(50) NOT NULL,
  ukuran     VARCHAR(50),
  warna      VARCHAR(50),
  harga      DECIMAL(10,0) NOT NULL,
  stok       INT NOT NULL DEFAULT 0,
  foto       VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transaksi (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  produk_id   INT NOT NULL,
  nama_produk VARCHAR(100) NOT NULL,
  pelanggan   VARCHAR(100) DEFAULT 'Umum',
  qty         INT NOT NULL,
  harga       DECIMAL(10,0) NOT NULL,
  total       DECIMAL(10,0) NOT NULL,
  tanggal     DATE NOT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);
